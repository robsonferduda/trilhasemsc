<?php

namespace App\Http\Controllers;

use App\RadarFonte;
use App\RadarNoticia;
use App\RadarTema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RadarController extends Controller
{
    public function index(Request $request)
    {
        $filtros = [
            'q' => trim((string) $request->get('q', '')),
            'tema' => trim((string) $request->get('tema', '')),
            'cidade' => $request->get('cidade'),
        ];

        $total = RadarNoticia::visiveis()->count();
        $comCidade = RadarNoticia::visiveis()->whereHas('cidades')->count();
        $hoje = RadarNoticia::visiveis()->whereDate('dt_publicacao_ran', date('Y-m-d'))->count();

        $temas = RadarTema::ativos()->orderBy('nu_peso_rat', 'desc')->get();
        $contagemTemas = RadarNoticia::visiveis()
            ->join('radar_noticia_tema_rnt', 'radar_noticia_tema_rnt.id_radar_noticia_ran', '=', 'radar_noticia_ran.id_radar_noticia_ran')
            ->join('radar_tema_rat', 'radar_tema_rat.id_radar_tema_rat', '=', 'radar_noticia_tema_rnt.id_radar_tema_rat')
            ->where('radar_tema_rat.fl_ativo_rat', 'S')
            ->select('radar_tema_rat.sg_tema_rat', 'radar_tema_rat.nm_tema_rat', DB::raw('COUNT(DISTINCT radar_noticia_ran.id_radar_noticia_ran) as total'))
            ->groupBy('radar_tema_rat.sg_tema_rat', 'radar_tema_rat.nm_tema_rat')
            ->orderBy('total', 'desc')
            ->get();

        $cidades = RadarNoticia::visiveis()
            ->join('radar_noticia_cidade_rnc', 'radar_noticia_cidade_rnc.id_radar_noticia_ran', '=', 'radar_noticia_ran.id_radar_noticia_ran')
            ->join('cidade_cde', 'cidade_cde.cd_cidade_cde', '=', 'radar_noticia_cidade_rnc.cd_cidade_cde')
            ->select('cidade_cde.cd_cidade_cde', 'cidade_cde.nm_cidade_cde', DB::raw('COUNT(DISTINCT radar_noticia_ran.id_radar_noticia_ran) as total'))
            ->groupBy('cidade_cde.cd_cidade_cde', 'cidade_cde.nm_cidade_cde')
            ->orderBy('total', 'desc')
            ->orderBy('cidade_cde.nm_cidade_cde')
            ->get();

        $noticias = RadarNoticia::visiveis()
            ->with(['fonte', 'temas', 'cidades'])
            ->filtrar($filtros)
            ->orderByRaw('COALESCE(dt_publicacao_ran, created_at) DESC')
            ->paginate(12)
            ->appends($request->query());

        $fontes = RadarFonte::ativas()->ordenadas()->get();

        return view('radar.index', compact(
            'noticias',
            'temas',
            'contagemTemas',
            'cidades',
            'fontes',
            'filtros',
            'total',
            'comCidade',
            'hoje'
        ));
    }
}
