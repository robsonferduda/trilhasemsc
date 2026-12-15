<?php

namespace App\Http\Controllers;

use App\Retrospectiva;
use App\Services\RetrospectivaTrilheiro;

class RetrospectivaPublicaController extends Controller
{
    public function show($token)
    {
        $publicacao = Retrospectiva::publicadaPorToken($token);
        $trilheiro = $publicacao->trilheiro;
        if (!$trilheiro) {
            abort(404);
        }
        $historia = app(RetrospectivaTrilheiro::class)->apresentar($trilheiro, $publicacao->nu_ano_rtr);
        $urlPublica = $publicacao->urlPublica();
        $imagemCapa = route('retrospectiva.publica.imagem', [$publicacao->ds_token_rtr, 'capa']);

        return view('trilheiro.retrospectiva-publica', compact('historia', 'publicacao', 'urlPublica', 'imagemCapa'));
    }

    public function imagem($token, $slide)
    {
        $publicacao = Retrospectiva::publicadaPorToken($token);
        $trilheiro = $publicacao->trilheiro;
        if (!$trilheiro) {
            abort(404);
        }
        $imagem = app(RetrospectivaTrilheiro::class)->imagem($trilheiro, $slide, $publicacao->nu_ano_rtr);

        if (!$imagem) {
            abort(404);
        }

        $nome = 'retrospectiva-'.$publicacao->nu_ano_rtr.'-'.$slide.'.jpg';
        $cabecalhos = [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=3600',
        ];

        if (request()->query('download')) {
            $cabecalhos['Content-Disposition'] = 'attachment; filename="'.$nome.'"';
        }

        return response((string) $imagem, 200, $cabecalhos);
    }
}
