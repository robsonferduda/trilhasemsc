<?php

namespace App\Services\Balneabilidade;

use App\Praia;
use App\PraiaBalneabilidade;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BalneabilidadeSyncService
{
    /** @var ImaBalneabilidadeClient */
    private $client;

    public function __construct(ImaBalneabilidadeClient $client = null)
    {
        $this->client = $client ?: new ImaBalneabilidadeClient();
    }

    /**
     * @param string|null $slug
     * @param callable|null $onProgress
     * @return array{sucesso:int,erro:int,total:int,pontos:int}
     */
    public function sync($slug = null, callable $onProgress = null)
    {
        $praias = $this->praias($slug);
        $pontosIma = $this->client->pontos();
        $sucesso = 0;
        $erro = 0;
        $totalPontos = 0;

        foreach ($praias as $praia) {
            try {
                $gravados = $this->syncPraia($praia, $pontosIma);
                $sucesso++;
                $totalPontos += $gravados;
                $this->progress($onProgress, sprintf(
                    '%s: %d ponto(s)',
                    $praia->nm_praia_pra,
                    $gravados
                ));
            } catch (\Exception $e) {
                $erro++;
                $this->progress($onProgress, $praia->nm_praia_pra . ': ' . $e->getMessage());
            }
        }

        return [
            'sucesso' => $sucesso,
            'erro' => $erro,
            'total' => $praias->count(),
            'pontos' => $totalPontos,
        ];
    }

    /**
     * @param string|null $slug
     * @return \Illuminate\Support\Collection
     */
    public function praias($slug = null)
    {
        $consulta = Praia::query()->orderBy('nu_ordem_pra')->orderBy('nm_praia_pra');

        if ($slug) {
            return $consulta->where('ds_url_pra', $slug)->get();
        }

        return $consulta->where(function ($query) {
            $query->whereNotNull('nu_ordem_pra')
                ->orWhere('fl_mapeada_pra', 1);
        })->get();
    }

    /**
     * @param Praia $praia
     * @param array $pontosIma
     * @return int
     */
    public function syncPraia(Praia $praia, array $pontosIma)
    {
        $nomes = $this->nomesIma($praia);
        $municipio = $this->municipio($praia);
        $encontrados = [];

        foreach ($pontosIma as $ponto) {
            if (!$this->mesmoMunicipio($ponto, $municipio)) {
                continue;
            }
            if (!$this->nomeCombina($ponto, $nomes)) {
                continue;
            }
            $encontrados[] = $ponto;
        }

        DB::transaction(function () use ($praia, $encontrados, $nomes, $municipio) {
            $codigos = [];
            foreach ($encontrados as $ponto) {
                $codigo = isset($ponto['CODIGO']) ? (string) $ponto['CODIGO'] : '';
                if ($codigo === '') {
                    continue;
                }
                $codigos[] = $codigo;
                PraiaBalneabilidade::updateOrCreate(
                    [
                        'cd_praia_pra' => $praia->cd_praia_pra,
                        'ds_codigo_ima_pba' => $codigo,
                    ],
                    [
                        'nm_balneario_pba' => isset($ponto['BALNEARIO']) ? $ponto['BALNEARIO'] : $praia->nm_praia_pra,
                        'nm_ponto_pba' => isset($ponto['PONTO_NOME']) ? $ponto['PONTO_NOME'] : '',
                        'ds_localizacao_pba' => isset($ponto['LOCALIZACAO']) ? $ponto['LOCALIZACAO'] : null,
                        'dt_coleta_pba' => $this->dataColeta(isset($ponto['ULTIMA_COLETA']) ? $ponto['ULTIMA_COLETA'] : null),
                        'ds_condicao_pba' => $this->condicao(isset($ponto['CONDICAO']) ? $ponto['CONDICAO'] : ''),
                    ]
                );
            }

            $apagar = PraiaBalneabilidade::where('cd_praia_pra', $praia->cd_praia_pra);
            if ($codigos) {
                $apagar->whereNotIn('ds_codigo_ima_pba', $codigos);
            }
            $apagar->delete();

            if (!$praia->ds_ima_balneario_pra && $nomes) {
                $praia->ds_ima_balneario_pra = implode("\n", $nomes);
            }
            if (!$praia->nm_ima_municipio_pra) {
                $praia->nm_ima_municipio_pra = $municipio;
            }
            $praia->dh_balneabilidade_pra = Carbon::now();
            $praia->save();
        });

        return count($encontrados);
    }

    public function nomesIma(Praia $praia)
    {
        $gravados = $this->listaNomes($praia->ds_ima_balneario_pra);
        if ($gravados) {
            return $gravados;
        }

        $mapa = config('balneabilidade.praias', []);
        if (is_array($mapa) && array_key_exists($praia->ds_url_pra, $mapa) && is_array($mapa[$praia->ds_url_pra])) {
            return $mapa[$praia->ds_url_pra];
        }

        return $this->nomesAutomaticos($praia->nm_praia_pra);
    }

    public function municipio(Praia $praia)
    {
        $municipio = trim((string) $praia->nm_ima_municipio_pra);
        if ($municipio !== '') {
            return $municipio;
        }

        return config('balneabilidade.municipio_padrao', 'Florianópolis');
    }

    public static function normalizar($texto)
    {
        $texto = mb_strtolower(trim((string) $texto), 'UTF-8');
        $texto = preg_replace('/\s+/', ' ', $texto);
        $de = ['á','à','ã','â','ä','é','è','ê','ë','í','ì','î','ï','ó','ò','õ','ô','ö','ú','ù','û','ü','ç'];
        $para = ['a','a','a','a','a','e','e','e','e','i','i','i','i','o','o','o','o','o','u','u','u','u','c'];

        return str_replace($de, $para, $texto);
    }

    private function listaNomes($valor)
    {
        $linhas = preg_split('/\r\n|\r|\n|,/', (string) $valor);
        $nomes = [];
        foreach ($linhas as $linha) {
            $linha = trim($linha);
            if ($linha !== '') {
                $nomes[] = $linha;
            }
        }

        return $nomes;
    }

    private function nomesAutomaticos($nome)
    {
        $nome = trim((string) $nome);
        if ($nome === '') {
            return [];
        }

        $candidatos = [$nome];
        if (!preg_match('/^praia\b/i', $nome)) {
            $candidatos[] = 'Praia da ' . $nome;
            $candidatos[] = 'Praia do ' . $nome;
            $candidatos[] = 'Praia de ' . $nome;
            $candidatos[] = 'Praia das ' . $nome;
            $candidatos[] = 'Praia dos ' . $nome;
        }

        return $candidatos;
    }

    private function mesmoMunicipio(array $ponto, $municipio)
    {
        return self::normalizar(isset($ponto['MUNICIPIO']) ? $ponto['MUNICIPIO'] : '') === self::normalizar($municipio);
    }

    private function nomeCombina(array $ponto, array $nomes)
    {
        $balneario = self::normalizar(isset($ponto['BALNEARIO']) ? $ponto['BALNEARIO'] : '');
        if ($balneario === '') {
            return false;
        }

        foreach ($nomes as $nome) {
            if ($balneario === self::normalizar($nome)) {
                return true;
            }
        }

        return false;
    }

    private function dataColeta($valor)
    {
        $valor = trim((string) $valor);
        if ($valor === '') {
            return null;
        }

        try {
            return Carbon::parse($valor)->toDateString();
        } catch (\Exception $e) {
            return null;
        }
    }

    private function condicao($valor)
    {
        $normal = self::normalizar($valor);
        if (strpos($normal, 'impropri') !== false) {
            return 'IMPROPRIO';
        }
        if (strpos($normal, 'propri') !== false) {
            return 'PROPRIO';
        }
        if (strpos($normal, 'suspens') !== false) {
            return 'SUSPENSO';
        }

        return strtoupper(trim((string) $valor)) ?: 'DESCONHECIDO';
    }

    private function progress(callable $onProgress = null, $message)
    {
        if ($onProgress) {
            $onProgress($message);
        }
    }
}
