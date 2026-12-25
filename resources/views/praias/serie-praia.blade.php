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
                    <p><a href="{{ route('praias.serie') }}">Voltar para as 42 praias</a></p>
                    @if($conteudo)
                        @include($conteudo)
                    @elseif($praia->txt_descricao_pra)
                        {!! $praia->txt_descricao_pra !!}
                        @include('praias.partials.balneabilidade')
                        @include('praias.partials.imagem')
                    @else
                        <p>{{ $praia->nm_praia_pra }} já entrou na série Praias de Floripa Vistas de Cima. As imagens de drone, o caminho até a praia e as dicas de mar ficam nesta página conforme o registro da visita é publicado.</p>
                        <p>Acompanhe o dia da visita no Instagram <a href="https://www.instagram.com/trilhasemsc/" target="_blank" rel="noopener">@trilhasemsc</a>.</p>
                        @include('praias.partials.balneabilidade')
                        @include('praias.partials.imagem')
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .praia-video { position: relative; width: 100%; padding-top: 56.25%; margin: 0 0 1.4rem; background: #0f172a; border-radius: .75rem; overflow: hidden; }
    .praia-video iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .praia-imagem { margin: 1.4rem 0; }
    .praia-imagem img { display: block; width: 100%; height: auto; border-radius: .75rem; }
    .praia-ficha { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin: 0 0 1.4rem; }
    .praia-ficha div { display: block; margin: 0; padding: .85rem 1rem; border: 1px solid #e9ecef; border-radius: .75rem; background: #fff; }
    .praia-ficha dt { margin: 0 0 .2rem; color: #67748e; font-size: .75rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
    .praia-ficha dd { margin: 0; color: #344767; font-weight: 600; line-height: 1.35; }
    .praia-balneabilidade { margin: 1.6rem 0; padding: 1.15rem 1.25rem 1rem; border-radius: .85rem; background: #f8f9fa; border: 1px solid #e9ecef; }
    .praia-balneabilidade-kicker { margin: 0 0 .35rem; color: #2dce89; text-transform: uppercase; letter-spacing: .08em; font-size: .78rem; font-weight: 700; }
    .praia-balneabilidade h2 { margin: 0 0 .85rem; font-size: 1.25rem; }
    .praia-balneabilidade ul { list-style: none; margin: 0 0 .9rem; padding: 0; }
    .praia-balneabilidade li { display: grid; grid-template-columns: minmax(90px, 120px) 1fr; gap: .15rem .8rem; padding: .55rem 0; border-top: 1px solid #e9ecef; }
    .praia-balneabilidade li span { font-weight: 700; }
    .praia-balneabilidade li small { grid-column: 1 / -1; color: #67748e; }
    .praia-balneabilidade-fonte, .praia-balneabilidade-nota { margin: 0 0 .4rem; color: #67748e; font-size: .92rem; }
    .praia-balneabilidade.is-propria { background: #f3fbf7; border-color: #cdeedc; }
    .praia-balneabilidade.is-propria li span, .praia-balneabilidade.is-propria h2 { color: #1f8a4c; }
    .praia-balneabilidade.is-impropria { background: #fff6f6; border-color: #f3c9c9; }
    .praia-balneabilidade.is-impropria li span, .praia-balneabilidade.is-impropria h2 { color: #c0392b; }
    .praia-balneabilidade.is-mista { background: #fffaf2; border-color: #f0ddb8; }
    .praia-balneabilidade.is-mista h2 { color: #b26a00; }
    .praia-balneabilidade.is-suspensa, .praia-balneabilidade.is-sem-ponto, .praia-balneabilidade.is-pendente { background: #f8f9fa; }
    @media (min-width: 768px) {
        .praia-ficha { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 575px) {
        .praia-ficha { grid-template-columns: 1fr 1fr; gap: .6rem; }
        .praia-ficha div { padding: .75rem .8rem; }
        .praia-balneabilidade li { grid-template-columns: 1fr; }
    }
</style>
@endsection
