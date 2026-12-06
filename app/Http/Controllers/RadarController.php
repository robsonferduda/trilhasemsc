<?php

namespace App\Http\Controllers;

use App\RadarEntidade;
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
            'entidade' => $request->get('entidade'),
            'tipo' => trim((string) $request->get('tipo', '')),
        ];

        $total = RadarNoticia::visiveis()->count();
        $hoje = RadarNoticia::visiveis()->whereDate('dt_publicacao_ran', date('Y-m-d'))->count();
        $comLugar = RadarNoticia::visiveis()->whereHas('entidades')->count();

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

        $lugares = RadarNoticia::visiveis()
            ->join('radar_noticia_entidade_rne', 'radar_noticia_entidade_rne.id_radar_noticia_ran', '=', 'radar_noticia_ran.id_radar_noticia_ran')
            ->join('radar_entidade_rae', 'radar_entidade_rae.id_radar_entidade_rae', '=', 'radar_noticia_entidade_rne.id_radar_entidade_rae')
            ->where('radar_entidade_rae.fl_ativo_rae', 'S')
            ->select(
                'radar_entidade_rae.id_radar_entidade_rae',
                'radar_entidade_rae.nm_entidade_rae',
                'radar_entidade_rae.ds_tipo_rae',
                DB::raw('COUNT(DISTINCT radar_noticia_ran.id_radar_noticia_ran) as total')
            )
            ->groupBy(
                'radar_entidade_rae.id_radar_entidade_rae',
                'radar_entidade_rae.nm_entidade_rae',
                'radar_entidade_rae.ds_tipo_rae'
            )
            ->orderBy('total', 'desc')
            ->orderBy('radar_entidade_rae.nm_entidade_rae')
            ->get();

        $contagemEventos = RadarNoticia::visiveis()
            ->selectRaw("COALESCE(ds_tipo_evento_ran, 'reportagem') as ds_tipo_evento_ran, COUNT(*) as total")
            ->groupBy(DB::raw("COALESCE(ds_tipo_evento_ran, 'reportagem')"))
            ->orderBy('total', 'desc')
            ->get();

        $noticias = RadarNoticia::visiveis()
            ->with(['fonte', 'temas', 'cidades', 'entidades.trilha', 'entidades.unidade'])
            ->filtrar($filtros)
            ->orderByRaw('COALESCE(dt_publicacao_ran, created_at) DESC')
            ->paginate(16)
            ->appends($request->query());

        $fontes = RadarFonte::ativas()->ordenadas()->get();
        $alertas = $this->alertas();
        $entidadeFiltro = null;
        if (!empty($filtros['entidade'])) {
            $entidadeFiltro = RadarEntidade::ativas()->find($filtros['entidade']);
        }

        $ultima = RadarNoticia::visiveis()
            ->orderByRaw('COALESCE(dt_publicacao_ran, created_at) DESC')
            ->first(['dt_publicacao_ran', 'created_at']);
        $atualizado = $ultima && $ultima->dt_publicacao_ran ? $ultima->dt_publicacao_ran : ($ultima ? $ultima->created_at : null);

        $maxEvento = $this->maximo($contagemEventos);
        $maxLugar = $this->maximo($lugares);
        $maxTema = $this->maximo($contagemTemas);
        $maxCidade = $this->maximo($cidades);

        return view('radar.index', compact(
            'noticias',
            'temas',
            'contagemTemas',
            'contagemEventos',
            'cidades',
            'lugares',
            'fontes',
            'filtros',
            'total',
            'hoje',
            'comLugar',
            'alertas',
            'entidadeFiltro',
            'atualizado',
            'maxEvento',
            'maxLugar',
            'maxTema',
            'maxCidade'
        ));
    }

    /**
     * @param \Illuminate\Support\Collection $itens
     * @return int
     */
    private function maximo($itens)
    {
        $max = 0;
        foreach ($itens as $item) {
            if ((int) $item->total > $max) {
                $max = (int) $item->total;
            }
        }

        return $max;
    }

    /**
     * @return array
     */
    private function alertas()
    {
        $dias = (int) config('radar.alertas_dias', 14);
        $desde = date('Y-m-d H:i:s', strtotime('-' . $dias . ' days'));
        $noticias = RadarNoticia::visiveis()
            ->with(['fonte', 'cidades', 'entidades'])
            ->whereRaw('COALESCE(dt_publicacao_ran, created_at) >= ?', [$desde])
            ->orderByRaw('COALESCE(dt_publicacao_ran, created_at) DESC')
            ->limit(80)
            ->get();

        $clima = [];
        $impacto = [];
        foreach ($noticias as $noticia) {
            if (!$this->relacionadaAEstado($noticia)) {
                continue;
            }
            if ($noticia->ehBoletimClima()) {
                $clima[] = $noticia;
                continue;
            }
            if ($noticia->afetaAtividade() || in_array($noticia->ds_tipo_evento_ran, ['interdicao', 'deslizamento', 'resgate', 'queimada', 'temporal'], true)) {
                $impacto[] = $noticia;
            }
        }

        $cards = [];
        if ($clima) {
            $ultima = $clima[0];
            $cards[] = [
                'tipo' => 'clima',
                'nome' => 'Clima em SC',
                'badge' => 'info',
                'titulo' => $ultima->nm_titulo_ran,
                'resumo' => $ultima->ds_resumo_ran,
                'url' => $ultima->ds_url_ran,
                'fonte' => optional($ultima->fonte)->nm_fonte_raf,
                'quando' => $ultima->dt_publicacao_ran,
                'total' => count($clima),
                'cidades' => $ultima->cidades->pluck('nm_cidade_cde')->all(),
                'entidades' => $ultima->entidades->pluck('nm_entidade_rae')->all(),
                'agrupado' => true,
            ];
        }

        foreach ($impacto as $noticia) {
            if (count($cards) >= 6) {
                break;
            }
            $cards[] = [
                'tipo' => $noticia->ds_tipo_evento_ran,
                'nome' => $noticia->tipoEventoNome(),
                'badge' => $noticia->tipoEventoBadge(),
                'titulo' => $noticia->nm_titulo_ran,
                'resumo' => $noticia->ds_resumo_ran,
                'url' => $noticia->ds_url_ran,
                'fonte' => optional($noticia->fonte)->nm_fonte_raf,
                'quando' => $noticia->dt_publicacao_ran,
                'total' => 1,
                'cidades' => $noticia->cidades->pluck('nm_cidade_cde')->all(),
                'entidades' => $noticia->entidades->pluck('nm_entidade_rae')->all(),
                'agrupado' => false,
            ];
        }

        return $cards;
    }

    /**
     * @param RadarNoticia $noticia
     * @return bool
     */
    private function relacionadaAEstado(RadarNoticia $noticia)
    {
        if ($noticia->cidades->count() > 0 || $noticia->entidades->count() > 0) {
            return true;
        }

        $fonte = optional($noticia->fonte)->nm_fonte_raf;

        return $fonte && stripos($fonte, 'Defesa Civil') !== false;
    }
}
