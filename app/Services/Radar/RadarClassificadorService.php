<?php

namespace App\Services\Radar;

use App\Cidade;
use App\RadarNoticia;
use App\RadarNoticiaCidade;
use App\RadarNoticiaTema;
use App\RadarTema;
use Exception;
use Illuminate\Support\Facades\Log;

class RadarClassificadorService
{
    /** @var array|null */
    private $cidades = null;

    /** @var OpenAiRadarClient */
    private $openai;

    public function __construct(OpenAiRadarClient $openai = null)
    {
        $this->openai = $openai ?: new OpenAiRadarClient();
    }

    /**
     * @param RadarNoticia $noticia
     * @param bool|null $usarIa
     * @return array{temas:int,cidades:int,ia:bool}
     */
    public function classificar(RadarNoticia $noticia, $usarIa = null)
    {
        $texto = RadarTexto::fold(
            $noticia->nm_titulo_ran . ' ' . (string) $noticia->ds_resumo_ran
        );

        $temas = $this->gravarTemas($noticia, $texto);
        $cidades = $this->gravarCidades($noticia, $texto);
        $ia = false;

        if ($usarIa === null) {
            $usarIa = $this->openai->disponivel();
        }

        if ($usarIa && $this->openai->disponivel()) {
            try {
                $refino = $this->aplicarIa($noticia);
                if ($refino) {
                    $temas = $refino['temas'];
                    $cidades = $refino['cidades'];
                    $ia = true;
                }
            } catch (Exception $e) {
                Log::warning('OpenAI falhou na notícia #' . $noticia->id_radar_noticia_ran . ': ' . $e->getMessage());
            }
        }

        return ['temas' => $temas, 'cidades' => $cidades, 'ia' => $ia];
    }

    /**
     * @param callable|null $onProgress
     * @param int|null $noticiaId
     * @param bool|null $usarIa
     * @return array{total:int,com_tema:int,com_cidade:int,ia:int}
     */
    public function classificarPendentes(callable $onProgress = null, $noticiaId = null, $usarIa = null)
    {
        $query = RadarNoticia::query()->orderBy('id_radar_noticia_ran');
        if ($noticiaId) {
            $query->where('id_radar_noticia_ran', (int) $noticiaId);
        }

        $total = 0;
        $comTema = 0;
        $comCidade = 0;
        $iaOk = 0;

        foreach ($query->cursor() as $noticia) {
            $resultado = $this->classificar($noticia, $usarIa);
            $total++;
            if ($resultado['temas'] > 0) {
                $comTema++;
            }
            if ($resultado['cidades'] > 0) {
                $comCidade++;
            }
            if (!empty($resultado['ia'])) {
                $iaOk++;
            }
            if ($onProgress && ($usarIa ? ($total % 10 === 0) : ($total % 50 === 0))) {
                $onProgress(sprintf('Classificadas %d notícias...', $total));
            }
        }

        return ['total' => $total, 'com_tema' => $comTema, 'com_cidade' => $comCidade, 'ia' => $iaOk];
    }

    /**
     * @param RadarNoticia $noticia
     * @param string $texto
     * @return int
     */
    private function gravarTemas(RadarNoticia $noticia, $texto)
    {
        RadarNoticiaTema::where('id_radar_noticia_ran', $noticia->id_radar_noticia_ran)
            ->where('ds_origem_rnt', 'regra')
            ->delete();

        $gravados = 0;
        foreach (RadarTema::ativos()->get() as $tema) {
            $hits = 0;
            foreach ($tema->palavras() as $palavra) {
                if (RadarTexto::contemTermo($texto, RadarTexto::fold($palavra))) {
                    $hits++;
                }
            }
            if ($hits === 0) {
                continue;
            }

            $confianca = min(90, 55 + ($hits * 10));
            RadarNoticiaTema::firstOrCreate(
                [
                    'id_radar_noticia_ran' => $noticia->id_radar_noticia_ran,
                    'id_radar_tema_rat' => $tema->id_radar_tema_rat,
                ],
                [
                    'nu_confianca_rnt' => $confianca,
                    'ds_origem_rnt' => 'regra',
                ]
            );
            $gravados++;
        }

        return $gravados;
    }

    /**
     * @param RadarNoticia $noticia
     * @param string $texto
     * @return int
     */
    private function gravarCidades(RadarNoticia $noticia, $texto)
    {
        RadarNoticiaCidade::where('id_radar_noticia_ran', $noticia->id_radar_noticia_ran)
            ->where('ds_origem_rnc', 'regra')
            ->delete();

        $aceitas = [];
        foreach ($this->candidatosCidade($texto) as $candidato) {
            $nome = $candidato['fold'];
            $sobreposto = false;
            foreach ($aceitas as $aceita) {
                if (strpos($aceita['fold'], $nome) !== false || strpos($nome, $aceita['fold']) !== false) {
                    $sobreposto = true;
                    break;
                }
            }
            if ($sobreposto) {
                continue;
            }
            $aceitas[] = $candidato;
        }

        foreach ($aceitas as $cidade) {
            RadarNoticiaCidade::firstOrCreate(
                [
                    'id_radar_noticia_ran' => $noticia->id_radar_noticia_ran,
                    'cd_cidade_cde' => $cidade['id'],
                ],
                [
                    'nu_confianca_rnc' => $cidade['confianca'],
                    'ds_origem_rnc' => 'regra',
                ]
            );
        }

        return count($aceitas);
    }

    /**
     * @param string $texto
     * @return array
     */
    private function candidatosCidade($texto)
    {
        $encontradas = [];
        foreach ($this->cidadesSc() as $cidade) {
            if (!RadarTexto::contemTermo($texto, $cidade['fold'])) {
                continue;
            }
            $encontradas[] = $cidade;
        }

        usort($encontradas, function ($a, $b) {
            return strlen($b['fold']) - strlen($a['fold']);
        });

        return $encontradas;
    }

    /**
     * @return array
     */
    private function cidadesSc()
    {
        if ($this->cidades !== null) {
            return $this->cidades;
        }

        $min = (int) config('radar.cidades_min_chars', 6);
        $permitidas = [];
        foreach ((array) config('radar.cidades_permitidas', []) as $nome) {
            $permitidas[] = RadarTexto::fold($nome);
        }
        $ignorar = [];
        foreach ((array) config('radar.cidades_ignorar', []) as $nome) {
            $ignorar[] = RadarTexto::fold($nome);
        }
        $estadoId = (int) config('radar.estado_sc_id', 42);

        $this->cidades = [];
        $rows = Cidade::where('cd_estado_est', $estadoId)->get(['cd_cidade_cde', 'nm_cidade_cde']);

        foreach ($rows as $row) {
            $fold = RadarTexto::fold($row->nm_cidade_cde);
            if (in_array($fold, $ignorar, true)) {
                continue;
            }
            if (strlen($fold) < $min && !in_array($fold, $permitidas, true)) {
                continue;
            }

            $this->cidades[] = [
                'id' => $row->cd_cidade_cde,
                'nome' => $row->nm_cidade_cde,
                'fold' => $fold,
                'confianca' => 80,
            ];
        }

        foreach ((array) config('radar.cidades_apelidos', []) as $apelido => $oficial) {
            $oficialFold = RadarTexto::fold($oficial);
            $id = null;
            foreach ($this->cidades as $cidade) {
                if ($cidade['fold'] === $oficialFold) {
                    $id = $cidade['id'];
                    break;
                }
            }
            if (!$id) {
                continue;
            }
            $this->cidades[] = [
                'id' => $id,
                'nome' => $oficial,
                'fold' => RadarTexto::fold($apelido),
                'confianca' => 70,
            ];
        }

        usort($this->cidades, function ($a, $b) {
            return strlen($b['fold']) - strlen($a['fold']);
        });

        return $this->cidades;
    }

    /**
     * Aplica o JSON da OpenAI só depois de validar tema e município no cadastro local.
     *
     * @param RadarNoticia $noticia
     * @return array{temas:int,cidades:int}|null
     */
    private function aplicarIa(RadarNoticia $noticia)
    {
        $temasAtivos = RadarTema::ativos()->get();
        $siglas = [];
        $porSigla = [];
        foreach ($temasAtivos as $tema) {
            $siglas[] = $tema->sg_tema_rat;
            $porSigla[$tema->sg_tema_rat] = $tema;
        }

        $resposta = $this->openai->classificar(
            $noticia->nm_titulo_ran,
            (string) $noticia->ds_resumo_ran,
            $siglas
        );

        $temasValidos = [];
        foreach ($resposta['temas'] as $codigo) {
            $codigo = strtoupper(trim($codigo));
            if (isset($porSigla[$codigo]) && !isset($temasValidos[$codigo])) {
                $temasValidos[$codigo] = $porSigla[$codigo];
            }
        }

        $cidadesValidas = [];
        $vistos = [];
        foreach ($resposta['cidades'] as $nome) {
            $cidade = $this->resolverCidade($nome);
            if (!$cidade || isset($vistos[$cidade['id']])) {
                continue;
            }
            $vistos[$cidade['id']] = true;
            $cidadesValidas[] = $cidade;
        }

        if (!$temasValidos) {
            return null;
        }

        RadarNoticiaTema::where('id_radar_noticia_ran', $noticia->id_radar_noticia_ran)
            ->whereIn('ds_origem_rnt', ['regra', 'ia'])
            ->delete();
        RadarNoticiaCidade::where('id_radar_noticia_ran', $noticia->id_radar_noticia_ran)
            ->whereIn('ds_origem_rnc', ['regra', 'ia'])
            ->delete();

        foreach ($temasValidos as $tema) {
            RadarNoticiaTema::firstOrCreate(
                [
                    'id_radar_noticia_ran' => $noticia->id_radar_noticia_ran,
                    'id_radar_tema_rat' => $tema->id_radar_tema_rat,
                ],
                [
                    'nu_confianca_rnt' => 85,
                    'ds_origem_rnt' => 'ia',
                ]
            );
        }

        foreach ($cidadesValidas as $cidade) {
            RadarNoticiaCidade::firstOrCreate(
                [
                    'id_radar_noticia_ran' => $noticia->id_radar_noticia_ran,
                    'cd_cidade_cde' => $cidade['id'],
                ],
                [
                    'nu_confianca_rnc' => 85,
                    'ds_origem_rnc' => 'ia',
                ]
            );
        }

        return ['temas' => count($temasValidos), 'cidades' => count($cidadesValidas)];
    }

    /**
     * @param string $nome
     * @return array|null
     */
    private function resolverCidade($nome)
    {
        $fold = RadarTexto::fold($nome);
        if ($fold === '' || in_array($fold, ['sc', 'santa catarina', 'catarinense'], true)) {
            return null;
        }

        foreach ($this->cidadesSc() as $cidade) {
            if ($cidade['fold'] === $fold) {
                return $cidade;
            }
        }

        return null;
    }
}
