<?php

namespace App\Http\Controllers\Admin\Radar;

use App\RadarTema;
use Flash;
use Illuminate\Http\Request;

class TemaController extends RadarAdminController
{
    public function index()
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $temas = RadarTema::withCount('noticias')->orderBy('nu_peso_rat', 'desc')->get();

        return view('admin.radar.temas.index', compact('temas'));
    }

    public function editar($id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $tema = RadarTema::findOrFail($id);

        return view('admin.radar.temas.form', compact('tema'));
    }

    public function atualizar(Request $request, $id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $tema = RadarTema::findOrFail($id);
        $dados = $request->validate([
            'nm_tema_rat' => 'required|string|max:80',
            'ds_tema_rat' => 'nullable|string|max:255',
            'nu_peso_rat' => 'required|integer|min:1|max:99',
            'fl_ativo_rat' => 'required|in:S,N',
            'ds_palavras' => 'nullable|string',
        ]);

        $tema->nm_tema_rat = $dados['nm_tema_rat'];
        $tema->ds_tema_rat = isset($dados['ds_tema_rat']) ? $dados['ds_tema_rat'] : null;
        $tema->nu_peso_rat = $dados['nu_peso_rat'];
        $tema->fl_ativo_rat = $dados['fl_ativo_rat'];
        $tema->definirPalavras(isset($dados['ds_palavras']) ? $dados['ds_palavras'] : '');
        $tema->save();

        Flash::success('Tema atualizado. A classificação por regra usa estas palavras.');

        return redirect()->route('admin.radar.temas.editar', $tema->id_radar_tema_rat);
    }
}
