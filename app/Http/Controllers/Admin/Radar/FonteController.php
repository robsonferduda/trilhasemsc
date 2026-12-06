<?php

namespace App\Http\Controllers\Admin\Radar;

use App\RadarFonte;
use Flash;
use Illuminate\Http\Request;

class FonteController extends RadarAdminController
{
    public function index()
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $fontes = RadarFonte::ordenadas()->withCount('noticias')->get();

        return view('admin.radar.fontes.index', compact('fontes'));
    }

    public function novo()
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $fonte = new RadarFonte([
            'ds_tipo_raf' => 'rss',
            'nu_periodicidade_min_raf' => 1440,
            'fl_ativo_raf' => 'S',
            'fl_filtro_raf' => 'S',
            'nu_prioridade_raf' => 5,
        ]);

        return view('admin.radar.fontes.form', compact('fonte'));
    }

    public function criar(Request $request)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $fonte = new RadarFonte();
        $this->preencher($fonte, $request);
        $fonte->save();

        Flash::success('Fonte cadastrada.');

        return redirect()->route('admin.radar.fontes');
    }

    public function editar($id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $fonte = RadarFonte::findOrFail($id);
        $coletas = $fonte->coletas()->orderBy('id_radar_coleta_rdc', 'desc')->limit(8)->get();

        return view('admin.radar.fontes.form', compact('fonte', 'coletas'));
    }

    public function atualizar(Request $request, $id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $fonte = RadarFonte::findOrFail($id);
        $this->preencher($fonte, $request);
        $fonte->save();

        Flash::success('Fonte atualizada.');

        return redirect()->route('admin.radar.fontes.editar', $fonte->id_radar_fonte_raf);
    }

    /**
     * @param RadarFonte $fonte
     * @param Request $request
     * @return void
     */
    private function preencher(RadarFonte $fonte, Request $request)
    {
        $dados = $request->validate([
            'nm_fonte_raf' => 'required|string|max:150',
            'ds_url_raf' => 'nullable|string|max:500',
            'ds_url_coleta_raf' => 'required|string|max:2048',
            'ds_tipo_raf' => 'required|in:rss,html,sitemap,api,institucional',
            'nu_periodicidade_min_raf' => 'required|integer|min:30|max:10080',
            'nu_prioridade_raf' => 'required|integer|min:1|max:99',
            'fl_ativo_raf' => 'required|in:S,N',
            'fl_filtro_raf' => 'required|in:S,N',
        ]);

        $fonte->fill($dados);
    }
}
