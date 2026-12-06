<?php

namespace App\Services\Radar;

use App\Cidade;
use App\RadarEntidade;
use App\Trilha;
use App\UnidadeConservacao;

class RadarGazetteer
{
    /** @var array|null */
    private $entradas = null;

    /**
     * @param string $texto já em fold
     * @return array
     */
    public function encontrar($texto)
    {
        $encontradas = [];
        foreach ($this->entradas() as $entrada) {
            if (!RadarTexto::contemTermo($texto, $entrada['fold'])) {
                continue;
            }
            $encontradas[] = $entrada;
        }

        usort($encontradas, function ($a, $b) {
            return strlen($b['fold']) - strlen($a['fold']);
        });

        $aceitas = [];
        foreach ($encontradas as $candidato) {
            $sobreposto = false;
            foreach ($aceitas as $aceita) {
                if ($candidato['id_trilha'] && (int) $aceita['id_trilha'] === (int) $candidato['id_trilha']) {
                    $sobreposto = true;
                    break;
                }
                if ($candidato['id_uc'] && (int) $aceita['id_uc'] === (int) $candidato['id_uc']) {
                    $sobreposto = true;
                    break;
                }
                if (strpos($aceita['fold'], $candidato['fold']) !== false || strpos($candidato['fold'], $aceita['fold']) !== false) {
                    $sobreposto = true;
                    break;
                }
            }
            if ($sobreposto) {
                continue;
            }
            $aceitas[] = $candidato;
        }

        return $aceitas;
    }

    /**
     * @param string $nome
     * @param string|null $tipo
     * @return array|null
     */
    public function resolver($nome, $tipo = null)
    {
        $fold = RadarTexto::fold($nome);
        if ($fold === '') {
            return null;
        }

        $tipo = $tipo ? strtolower($tipo) : null;
        foreach ($this->entradas() as $entrada) {
            if ($entrada['fold'] !== $fold && RadarTexto::semPrefixoLugar($entrada['fold']) !== $fold) {
                continue;
            }
            if ($tipo && $tipo !== 'localidade' && $entrada['tipo'] !== $tipo) {
                continue;
            }
            return $entrada;
        }

        if ($tipo && $tipo !== 'localidade') {
            return $this->resolver($nome, 'localidade');
        }

        if ($tipo === 'localidade' || $tipo === null) {
            $min = (int) config('radar.entidades_min_chars', 6);
            if (strlen($fold) < $min || $this->deveIgnorar($fold)) {
                return null;
            }

            return [
                'nome' => trim($nome),
                'fold' => $fold,
                'tipo' => 'localidade',
                'id_trilha' => null,
                'id_uc' => null,
                'confianca' => 60,
            ];
        }

        return null;
    }

    /**
     * @param array $candidato
     * @return RadarEntidade
     */
    public function persistir(array $candidato)
    {
        if ($candidato['tipo'] === 'trilha' && !empty($candidato['id_trilha'])) {
            $entidade = RadarEntidade::firstOrNew([
                'ds_tipo_rae' => 'trilha',
                'id_trilha_tri' => (int) $candidato['id_trilha'],
            ]);
        } elseif ($candidato['tipo'] === 'uc' && !empty($candidato['id_uc'])) {
            $entidade = RadarEntidade::firstOrNew([
                'ds_tipo_rae' => 'uc',
                'id_unidade_conservacao_unc' => (int) $candidato['id_uc'],
            ]);
        } else {
            $entidade = RadarEntidade::firstOrNew([
                'ds_tipo_rae' => 'localidade',
                'ds_nome_fold_rae' => $candidato['fold'],
            ]);
        }

        if (!$entidade->exists) {
            $entidade->nm_entidade_rae = $candidato['nome'];
            $entidade->ds_nome_fold_rae = $candidato['fold'];
            $entidade->id_trilha_tri = !empty($candidato['id_trilha']) ? (int) $candidato['id_trilha'] : null;
            $entidade->id_unidade_conservacao_unc = !empty($candidato['id_uc']) ? (int) $candidato['id_uc'] : null;
            $entidade->fl_ativo_rae = 'S';
            $entidade->save();
        }

        return $entidade;
    }

    /**
     * @return array
     */
    private function entradas()
    {
        if ($this->entradas !== null) {
            return $this->entradas;
        }

        $porFold = [];
        $cidades = $this->cidadesFold();

        foreach ((array) config('radar.localidades', []) as $nome) {
            $this->registrar($porFold, $nome, 'localidade', null, null, 70, $cidades);
        }

        $ucs = UnidadeConservacao::with('instancia')->get([
            'id_unidade_conservacao_unc',
            'nome_unc',
            'sigla_unc',
            'id_unidade_conservacao_instancia_uci',
        ]);
        foreach ($ucs as $uc) {
            $nome = trim((string) $uc->nome_unc);
            if ($nome === '' && $uc->instancia) {
                $nome = trim((string) $uc->instancia->nm_unidade_conservacao_instancia_uci);
            }
            if ($nome !== '') {
                $this->registrar($porFold, $nome, 'uc', null, $uc->id_unidade_conservacao_unc, 85, $cidades, false);
            }
            $sigla = trim((string) $uc->sigla_unc);
            if ($sigla !== '' && strlen(RadarTexto::fold($sigla)) >= 3) {
                $this->registrar($porFold, $sigla, 'uc', null, $uc->id_unidade_conservacao_unc, 80, $cidades, false);
            }
        }

        $trilhas = Trilha::query()->get(['id_trilha_tri', 'nm_trilha_tri']);
        foreach ($trilhas as $trilha) {
            $this->registrar($porFold, $trilha->nm_trilha_tri, 'trilha', $trilha->id_trilha_tri, null, 88, $cidades, true);
        }

        $this->entradas = array_values($porFold);
        usort($this->entradas, function ($a, $b) {
            return strlen($b['fold']) - strlen($a['fold']);
        });

        return $this->entradas;
    }

    /**
     * @param array $porFold
     * @param string $nome
     * @param string $tipo
     * @param int|null $idTrilha
     * @param int|null $idUc
     * @param int $confianca
     * @param array $cidades
     * @param bool $gerarAlias
     * @return void
     */
    private function registrar(&$porFold, $nome, $tipo, $idTrilha, $idUc, $confianca, array $cidades, $gerarAlias = true)
    {
        $fold = RadarTexto::fold($nome);
        if ($fold === '' || $this->deveIgnorar($fold)) {
            return;
        }

        $min = (int) config('radar.entidades_min_chars', 6);
        $this->guardar($porFold, $nome, $fold, $tipo, $idTrilha, $idUc, $confianca, $min);

        if (!$gerarAlias) {
            return;
        }

        $alias = RadarTexto::semPrefixoLugar($fold);
        if ($alias === $fold || $this->deveIgnorar($alias) || isset($cidades[$alias])) {
            return;
        }

        $this->guardar($porFold, $nome, $alias, $tipo, $idTrilha, $idUc, max(60, $confianca - 10), $min);
    }

    /**
     * @param array $porFold
     * @param string $nome
     * @param string $fold
     * @param string $tipo
     * @param int|null $idTrilha
     * @param int|null $idUc
     * @param int $confianca
     * @param int $min
     * @return void
     */
    private function guardar(&$porFold, $nome, $fold, $tipo, $idTrilha, $idUc, $confianca, $min)
    {
        if (strlen($fold) < $min) {
            return;
        }

        $prioridade = ['localidade' => 1, 'uc' => 2, 'trilha' => 3];
        if (isset($porFold[$fold]) && $prioridade[$porFold[$fold]['tipo']] > $prioridade[$tipo]) {
            return;
        }

        $porFold[$fold] = [
            'nome' => $nome,
            'fold' => $fold,
            'tipo' => $tipo,
            'id_trilha' => $idTrilha,
            'id_uc' => $idUc,
            'confianca' => $confianca,
        ];
    }

    /**
     * @param string $fold
     * @return bool
     */
    private function deveIgnorar($fold)
    {
        $ignorar = [];
        foreach ((array) config('radar.entidades_ignorar', []) as $nome) {
            $ignorar[] = RadarTexto::fold($nome);
        }

        return in_array($fold, $ignorar, true);
    }

    /**
     * @return array
     */
    private function cidadesFold()
    {
        $folds = [];
        $rows = Cidade::where('cd_estado_est', (int) config('radar.estado_sc_id', 42))
            ->get(['nm_cidade_cde']);
        foreach ($rows as $row) {
            $folds[RadarTexto::fold($row->nm_cidade_cde)] = true;
        }

        return $folds;
    }
}
