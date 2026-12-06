<?php

namespace App\Http\Controllers\Admin\Radar;

use App\RadarEntidade;
use App\Services\Radar\RadarTexto;
use App\Trilha;
use App\UnidadeConservacao;
use Flash;
use Illuminate\Http\Request;

class EntidadeController extends RadarAdminController
{
    public function index()
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $entidades = RadarEntidade::withCount('noticias')
            ->orderBy('ds_tipo_rae')
            ->orderBy('nm_entidade_rae')
            ->get();

        return view('admin.radar.entidades.index', compact('entidades'));
    }

    public function novo()
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $entidade = new RadarEntidade([
            'ds_tipo_rae' => 'localidade',
            'fl_ativo_rae' => 'S',
        ]);

        return view('admin.radar.entidades.form', $this->formulario($entidade));
    }

    public function criar(Request $request)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $entidade = new RadarEntidade();
        $this->preencher($entidade, $request);
        $entidade->save();

        Flash::success('Lugar criado. A classificação e a tela pública passam a reconhecê-lo.');

        return redirect()->route('admin.radar.entidades.editar', $entidade->id_radar_entidade_rae);
    }

    public function editar($id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $entidade = RadarEntidade::findOrFail($id);

        return view('admin.radar.entidades.form', $this->formulario($entidade));
    }

    public function atualizar(Request $request, $id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $entidade = RadarEntidade::findOrFail($id);
        $this->preencher($entidade, $request);
        $entidade->save();

        Flash::success('Lugar atualizado.');

        return redirect()->route('admin.radar.entidades.editar', $entidade->id_radar_entidade_rae);
    }

    /**
     * @param RadarEntidade $entidade
     * @return array
     */
    private function formulario(RadarEntidade $entidade)
    {
        $trilhas = Trilha::orderBy('nm_trilha_tri')->get(['id_trilha_tri', 'nm_trilha_tri']);
        $unidades = UnidadeConservacao::orderBy('nome_unc')->get(['id_unidade_conservacao_unc', 'nome_unc', 'sigla_unc']);

        return compact('entidade', 'trilhas', 'unidades');
    }

    /**
     * @param RadarEntidade $entidade
     * @param Request $request
     * @return void
     */
    private function preencher(RadarEntidade $entidade, Request $request)
    {
        $tipos = implode(',', array_keys(config('radar.entidades_tipos', [])));
        $dados = $request->validate([
            'nm_entidade_rae' => 'required|string|max:180',
            'ds_tipo_rae' => 'required|in:' . $tipos,
            'id_trilha_tri' => 'nullable|integer',
            'id_unidade_conservacao_unc' => 'nullable|integer',
            'fl_ativo_rae' => 'required|in:S,N',
        ]);

        $entidade->nm_entidade_rae = $dados['nm_entidade_rae'];
        $entidade->ds_nome_fold_rae = RadarTexto::fold($dados['nm_entidade_rae']);
        $entidade->ds_tipo_rae = $dados['ds_tipo_rae'];
        $entidade->fl_ativo_rae = $dados['fl_ativo_rae'];
        $entidade->id_trilha_tri = $dados['ds_tipo_rae'] === 'trilha' && !empty($dados['id_trilha_tri'])
            ? (int) $dados['id_trilha_tri']
            : null;
        $entidade->id_unidade_conservacao_unc = $dados['ds_tipo_rae'] === 'uc' && !empty($dados['id_unidade_conservacao_unc'])
            ? (int) $dados['id_unidade_conservacao_unc']
            : null;
    }
}
