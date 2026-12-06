<?php

namespace App\Http\Controllers\Admin\Radar;

use App\Cidade;
use App\RadarFonte;
use App\RadarNoticia;
use App\RadarTema;
use Flash;
use Illuminate\Http\Request;

class NoticiaController extends RadarAdminController
{
    public function index(Request $request)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $filtros = [
            'q' => trim((string) $request->get('q', '')),
            'tema' => trim((string) $request->get('tema', '')),
            'cidade' => $request->get('cidade'),
            'fonte' => $request->get('fonte'),
            'status' => trim((string) $request->get('status', '')),
        ];

        $noticias = RadarNoticia::with(['fonte', 'temas', 'cidades'])
            ->filtrar($filtros)
            ->orderByRaw('COALESCE(dt_publicacao_ran, created_at) DESC')
            ->paginate(20)
            ->appends($request->query());

        $temas = RadarTema::orderBy('nm_tema_rat')->get();
        $fontes = RadarFonte::ordenadas()->get();
        $cidades = Cidade::where('cd_estado_est', config('radar.estado_sc_id', 42))
            ->orderBy('nm_cidade_cde')
            ->get(['cd_cidade_cde', 'nm_cidade_cde']);

        return view('admin.radar.noticias.index', compact('noticias', 'temas', 'fontes', 'cidades', 'filtros'));
    }

    public function editar($id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $noticia = RadarNoticia::with(['fonte', 'temas', 'cidades'])->findOrFail($id);
        $temas = RadarTema::orderBy('nu_peso_rat', 'desc')->get();
        $cidades = Cidade::where('cd_estado_est', config('radar.estado_sc_id', 42))
            ->orderBy('nm_cidade_cde')
            ->get(['cd_cidade_cde', 'nm_cidade_cde']);

        return view('admin.radar.noticias.editar', compact('noticia', 'temas', 'cidades'));
    }

    public function atualizar(Request $request, $id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $noticia = RadarNoticia::findOrFail($id);
        $status = array_keys(config('radar.status', []));

        $dados = $request->validate([
            'nm_titulo_ran' => 'required|string|max:500',
            'ds_resumo_ran' => 'nullable|string|max:5000',
            'ds_url_ran' => 'required|string|max:2048',
            'dt_publicacao_ran' => 'nullable|date',
            'ds_status_ran' => 'required|in:' . implode(',', $status),
            'temas' => 'nullable|array',
            'temas.*' => 'integer',
            'cidades' => 'nullable|array',
            'cidades.*' => 'integer',
        ]);

        $noticia->nm_titulo_ran = $dados['nm_titulo_ran'];
        $noticia->ds_resumo_ran = isset($dados['ds_resumo_ran']) ? $dados['ds_resumo_ran'] : null;
        $noticia->ds_url_ran = $dados['ds_url_ran'];
        $noticia->dt_publicacao_ran = !empty($dados['dt_publicacao_ran']) ? $dados['dt_publicacao_ran'] : null;
        $noticia->ds_status_ran = $dados['ds_status_ran'];
        $noticia->save();

        $temasSync = [];
        foreach ((array) $request->input('temas', []) as $temaId) {
            $temasSync[(int) $temaId] = [
                'nu_confianca_rnt' => 100,
                'ds_origem_rnt' => 'revisao',
            ];
        }
        $noticia->temas()->sync($temasSync);

        $cidadesSync = [];
        foreach ((array) $request->input('cidades', []) as $cidadeId) {
            $cidadesSync[(int) $cidadeId] = [
                'nu_confianca_rnc' => 100,
                'ds_origem_rnc' => 'revisao',
            ];
        }
        $noticia->cidades()->sync($cidadesSync);

        Flash::success('Notícia atualizada. A tela pública do Radar usa estes dados.');

        return redirect()->route('admin.radar.noticias.editar', $noticia->id_radar_noticia_ran);
    }
}
