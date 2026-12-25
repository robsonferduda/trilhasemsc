@extends('layouts.site')
@section('pageTitle', $seoTitulo)
@section('description', $seoDescricao)
@section('keywords', $seoPalavras)
@section('canonical', $praia->urlSerie())
@if($praia->urlImagem())
@section('metaImage', $praia->urlImagem())
@endif
@section('content')
<header class="position-relative">
    <div class="container">
        <div class="row bg-white shadow mt-n5 border-radius-lg pb-4 p-3 mx-sm-0 mx-1 position-relative">
            <div class="col-md-12 z-index-2 position-relative px-md-2 px-sm-4 mt-sm-0 mt-3 text-center">
                <p class="text-success text-uppercase mb-1" style="letter-spacing: .08em; font-size: .8rem;">Praias de Floripa Vistas de Cima</p>
                <h1 class="h3 mt-1 mb-2">{{ $titulo }}</h1>
                <p class="mb-0 text-secondary">
                    {{ optional($praia->regiao)->nm_regiao_reg ? optional($praia->regiao)->nm_regiao_reg . ' · ' : '' }}Florianópolis
                    @if($praia->nu_ordem_pra)
                        · praia {{ $praia->nu_ordem_pra }} da série
                    @endif
                </p>
            </div>
        </div>
    </div>
</header>
<section class="pt-1 pb-0 mt-3 mb-5">
    <div class="container">
        <div class="row mx-sm-0 mx-1">
            <div class="col-12 px-0">
                <div class="conteudo">
                    @if($praia->youtubeId())
                        <div class="praia-video">
                            <iframe src="https://www.youtube.com/embed/{{ $praia->youtubeId() }}" title="Sobrevoo de {{ $praia->nm_praia_pra }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @endif
                    @if($praia->urlImagem())
                        <p class="praia-imagem">
                            <img src="{{ $praia->urlImagem() }}" alt="{{ $praia->nm_praia_pra }} vista de cima">
                        </p>
                    @endif
                    <p><a href="{{ route('praias.serie') }}">Voltar para as 42 praias</a></p>
                    @if($conteudo)
                        @include($conteudo)
                    @elseif($praia->txt_descricao_pra)
                        {!! $praia->txt_descricao_pra !!}
                    @else
                        <p>{{ $praia->nm_praia_pra }} já entrou na série Praias de Floripa Vistas de Cima. As imagens de drone, o caminho até a praia e as dicas de mar ficam nesta página conforme o registro da visita é publicado.</p>
                        <p>Acompanhe o dia da visita no Instagram <a href="https://www.instagram.com/trilhasemsc/" target="_blank" rel="noopener">@trilhasemsc</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .praia-video { position: relative; width: 100%; padding-top: 56.25%; margin: 0 0 1.4rem; background: #0f172a; border-radius: .75rem; overflow: hidden; }
    .praia-video iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .praia-imagem { margin: 0 0 1.4rem; }
    .praia-imagem img { display: block; width: 100%; height: auto; border-radius: .75rem; }
    .praia-ficha { margin: 0 0 1.4rem; }
    .praia-ficha div { display: grid; grid-template-columns: minmax(140px, 240px) 1fr; gap: .35rem 1rem; padding: .55rem 0; border-bottom: 1px solid #e9ecef; }
    .praia-ficha dt { margin: 0; color: #344767; font-weight: 700; }
    .praia-ficha dd { margin: 0; color: #383838; }
    @media (max-width: 575px) {
        .praia-ficha div { grid-template-columns: 1fr; gap: .15rem; }
    }
</style>
@endsection
