<?php

namespace App\Http\Controllers;

use DB;
use URL;
use Auth;
use App\Praia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;

class PraiaController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index()
    {
        if (Auth::guest() or trim(Auth::user()->id_role) != 'ADMIN') {
            return redirect('login');
        }

        $trilhas = Trilha::all();
        return view('admin/trilha/index', ['trilhas' => $trilhas]);
    }

    public function getPraia($url)
    {
        $praia = Praia::where('ds_url_pra', $url)->first();
        return view('praias/detalhes', ['praia' => $praia]);
    }

    public function serie()
    {
        $praias = Praia::with('regiao')
            ->whereNotNull('nu_ordem_pra')
            ->orderBy('nu_ordem_pra')
            ->get();

        $rotulos = [
            'norte' => 'Norte da Ilha',
            'leste' => 'Leste da Ilha',
            'sul' => 'Sul da Ilha',
            'oeste' => 'Oeste da Ilha e Centro',
            'continente' => 'Continente',
        ];

        $grupos = [];
        foreach (['norte', 'leste', 'sul', 'oeste', 'continente'] as $apelido) {
            $grupos[$apelido] = [
                'titulo' => $rotulos[$apelido],
                'praias' => $praias->filter(function ($praia) use ($apelido) {
                    return optional($praia->regiao)->ds_apelido_regiao_reg === $apelido;
                })->values(),
            ];
        }

        return view('praias.serie', [
            'grupos' => $grupos,
            'total' => $praias->count(),
            'mapeadas' => $praias->filter(function ($praia) {
                return $praia->mapeada();
            })->count(),
        ]);
    }

    public function seriePraia($slug)
    {
        if ($slug === 'joaquina') {
            return redirect()->route('praias.serie.praia', 'praia-da-joaquina', 301);
        }

        $praia = Praia::with(['regiao', 'balneabilidadePontos'])
            ->where('ds_url_pra', $slug)
            ->where('fl_mapeada_pra', 1)
            ->first();

        if (!$praia) {
            abort(404);
        }

        $paginas = [
            'praia-da-joaquina' => [
                'titulo' => 'Praia da Joaquina vista de cima: dunas, mar verde e a faixa de areia que se perde até o Campeche',
                'seoTitulo' => 'Praia da Joaquina Vista de Cima | Praias de Floripa em Drone',
                'seoDescricao' => 'A Praia da Joaquina, em Florianópolis, fotografada e filmada de drone: 3 km de orla, dunas, mar verde e ondas fortes no Leste da Ilha. Primeira praia da série Praias de Floripa Vistas de Cima.',
                'seoPalavras' => 'Praia da Joaquina, Joaquina Florianópolis, dunas da Joaquina, praias de Florianópolis, Joaquina drone',
            ],
            'praia-da-daniela' => [
                'titulo' => 'Praia da Daniela vista de cima: mar de baía, areia clara e o pontal que avança sobre a água',
                'seoTitulo' => 'Praia da Daniela Vista de Cima | Praias de Floripa em Drone',
                'seoDescricao' => 'A Praia da Daniela, em Florianópolis, fotografada e filmada de drone: mar calmo de baía, faixa estreita de areia e o Pontal da Daniela no Norte da Ilha. Segunda praia da série Praias de Floripa Vistas de Cima.',
                'seoPalavras' => 'Praia da Daniela, Daniela Florianópolis, Pontal da Daniela, praias de Florianópolis, Daniela drone',
            ],
        ];

        $pagina = isset($paginas[$praia->ds_url_pra]) ? $paginas[$praia->ds_url_pra] : [];
        $conteudo = 'praias.conteudo.' . $praia->ds_url_pra;

        return view('praias.serie-praia', [
            'praia' => $praia,
            'conteudo' => view()->exists($conteudo) ? $conteudo : null,
            'titulo' => isset($pagina['titulo']) ? $pagina['titulo'] : $praia->nm_praia_pra,
            'seoTitulo' => isset($pagina['seoTitulo']) ? $pagina['seoTitulo'] : $praia->nm_praia_pra . ' vista de cima | Praias de Floripa',
            'seoDescricao' => isset($pagina['seoDescricao']) ? $pagina['seoDescricao'] : $praia->nm_praia_pra . ' fotografada de drone na série Praias de Floripa Vistas de Cima, do Trilhas em SC.',
            'seoPalavras' => isset($pagina['seoPalavras']) ? $pagina['seoPalavras'] : $praia->nm_praia_pra . ', praias de Florianópolis, praias de Floripa vistas de cima, drone Florianópolis',
        ]);
    }
}
