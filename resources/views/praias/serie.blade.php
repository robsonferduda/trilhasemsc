@extends('layouts.site')
@section('pageTitle', 'Praias de Floripa Vistas de Cima | As 42 praias de Florianópolis em drone')
@section('description', 'Série do Trilhas em SC com as 42 praias de Florianópolis fotografadas e filmadas de drone neste verão. Veja cada praia de cima, do Norte ao Sul da Ilha, e acompanhe a visita praia por praia.')
@section('keywords', 'praias de Florianópolis, praias de Floripa, 42 praias de Florianópolis, praias de Floripa vistas de cima, drone Florianópolis, melhores praias de Florianópolis')
@section('canonical', url('praias-de-floripa-vistas-de-cima'))
@section('content')
<header class="position-relative">
    <div class="container">
        <div class="row bg-white shadow mt-n5 border-radius-lg pb-4 p-3 mx-sm-0 mx-1 position-relative">
            <div class="col-md-12 z-index-2 position-relative px-md-2 px-sm-4 mt-sm-0 mt-3 text-center">
                <p class="text-success text-uppercase mb-1" style="letter-spacing: .08em; font-size: .8rem;">Série de verão</p>
                <h1 class="h3 mt-1 mb-2">Praias de Floripa Vistas de Cima: as 42 praias de Florianópolis em imagens de drone</h1>
                <p class="mb-0 text-secondary">{{ $mapeadas }} de {{ $total }} praias já vistas de cima</p>
            </div>
        </div>
    </div>
</header>
<section class="pt-1 pb-0 mt-3 mb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="conteudo praias-serie">
                    <h2>Quantas praias tem Florianópolis?</h2>
                    <p>Florianópolis é conhecida pelas suas 42 praias, o número que entrou para o imaginário da cidade e para o material turístico da Ilha da Magia. Na prática, o inventário municipal é ainda maior: a Lei Municipal nº 5.847/2001 catalogou 100 praias no território do município, contando enseadas pequenas, praias de lagoa, de ilha e da parte continental.</p>
                    <p>Nesta série, o Trilhas em SC vai visitar as 42 praias mais conhecidas de Florianópolis, aquelas que todo mundo reconhece de nome, e mostrar cada uma delas de um ângulo que pouca gente vê: de cima, com imagens de drone.</p>

                    <h2>Praias de Floripa vistas de cima: a série</h2>
                    <p>Sou Robson Fernando Duda, guia de turismo regional com 10 anos de trilhas em Santa Catarina. Neste verão, vou percorrer Florianópolis de praia em praia, do Norte ao Sul da Ilha, passando pelo Leste, pelo Oeste e também pelo Continente, registrando cada praia com fotos e vídeos aéreos.</p>
                    <p>A ideia é simples: mostrar o desenho que cada praia faz vista de cima. As dunas da Joaquina, o canal da Barra da Lagoa, a curva do Campeche com a Ilha em frente, o costão do Santinho, a baía calma de Jurerê. De cima, cada praia de Floripa conta uma história diferente, e é essa história que a série vai registrar, uma praia por vez.</p>
                    <p>Cada praia visitada ganha uma página própria aqui no site, com as imagens de drone, como chegar, o que esperar do mar e as dicas de quem guia trilhas na Ilha há mais de uma década. Conforme a série avança, os nomes da lista abaixo viram links clicáveis para a página de cada praia.</p>
                    <p>Acompanhe também pelo Instagram <a href="https://www.instagram.com/trilhasemsc/" target="_blank" rel="noopener">@trilhasemsc</a>, onde cada praia aparece em Reel e Stories no dia da visita.</p>

                    <h2>As 42 praias de Florianópolis da série</h2>
                    <p class="praias-serie-legenda"><span class="praias-serie-marca"></span> Praia já mapeada, com página da série</p>

                    @foreach($grupos as $grupo)
                        @if($grupo['praias']->count())
                            <h3>{{ $grupo['titulo'] }}</h3>
                            <ol class="praias-serie-lista" start="{{ $grupo['praias']->first()->nu_ordem_pra }}">
                                @foreach($grupo['praias'] as $praia)
                                    <li class="{{ $praia->mapeada() ? 'is-mapeada' : '' }}">
                                        @if($praia->mapeada())
                                            <a href="{{ $praia->urlSerie() }}">{{ $praia->nm_praia_pra }}</a>
                                            <span class="praias-serie-selo">Vista de cima</span>
                                        @else
                                            <span>{{ $praia->nm_praia_pra }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    @endforeach

                    <h2>Como acompanhar a série</h2>
                    <p>A série Praias de Floripa Vistas de Cima é atualizada a cada praia visitada, durante o verão. Salve esta página para acompanhar o progresso, siga o <a href="https://www.instagram.com/trilhasemsc/" target="_blank" rel="noopener">@trilhasemsc</a> no Instagram para ver os vídeos de drone de cada praia e, se quiser conhecer alguma delas com guia, chama no WhatsApp.</p>
                    <p>Qual praia você quer ver de cima primeiro? Conta pra gente nos comentários do Instagram.</p>
                    <p class="praias-serie-acoes">
                        <a class="btn bg-gradient-success btn-round mb-0 me-2" href="https://www.instagram.com/trilhasemsc/" target="_blank" rel="noopener">Instagram @trilhasemsc</a>
                        <a class="btn btn-success btn-round mb-0" href="https://wa.me/5548991030204" target="_blank" rel="noopener">WhatsApp</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .praias-serie-legenda { display: flex; align-items: center; gap: .5rem; color: #5e6e82; font-size: .95rem; }
    .praias-serie-marca { width: 14px; height: 14px; border-radius: 50%; background: #2dce89; display: inline-block; }
    .praias-serie-lista { padding-left: 1.4rem; margin-bottom: 1.4rem; }
    .praias-serie-lista li { margin: .35rem 0; color: #67748e; }
    .praias-serie-lista li.is-mapeada { color: #1a7f4b; font-weight: 700; background: #e8f8ef; border-radius: .5rem; padding: .35rem .6rem; margin-left: -.4rem; }
    .praias-serie-lista li.is-mapeada a { color: #1a7f4b; text-decoration: underline; }
    .praias-serie-selo { display: inline-block; margin-left: .45rem; padding: .1rem .45rem; border-radius: 999px; background: #2dce89; color: #fff; font-size: .72rem; font-weight: 700; letter-spacing: .02em; vertical-align: middle; }
    .praias-serie-acoes { margin-top: 1.2rem; }
</style>
@endsection
