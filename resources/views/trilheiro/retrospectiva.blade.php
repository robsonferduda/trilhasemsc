@extends('layouts.admin')
@section('pageTitle', 'Retrospectiva | Trilhas em SC')

@section('content')
    <div class="block-header">
        <div class="row">
            <div class="col-lg-8">
                <h2>Retrospectiva {{ $historia['ano'] }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item">Trilheiro</li>
                    <li class="breadcrumb-item">Retrospectiva</li>
                </ul>
            </div>
        </div>
    </div>

    @include('layouts.mensagens')

    <p class="text-muted">Passe os slides no formato de story. Publique para gerar um link que qualquer pessoa abre. Você pode tirar do ar quando quiser.</p>

    @include('trilheiro.partes.retrospectiva-story', ['historia' => $historia, 'publico' => false, 'publicacao' => $publicacao])

    <div class="retro-acoes">
        @if($publicacao->estaPublicada())
            <form action="{{ route('trilheiro.retrospectiva.despublicar') }}" method="post" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">Tirar do ar</button>
            </form>
            <a class="btn btn-outline-primary" href="{{ $publicacao->urlPublica() }}" target="_blank" rel="noopener">Abrir página pública</a>
            <a class="btn btn-success" href="https://wa.me/?text={{ rawurlencode('Minha retrospectiva '.$historia['ano'].' no Trilhas em SC '.$publicacao->urlPublica()) }}" target="_blank" rel="noopener">WhatsApp</a>
            <button type="button" class="btn btn-primary" id="retro-share" hidden data-title="Retrospectiva {{ $historia['ano'] }}" data-text="Minha retrospectiva {{ $historia['ano'] }} no Trilhas em SC" data-url="{{ $publicacao->urlPublica() }}">Compartilhar</button>
        @else
            <form action="{{ route('trilheiro.retrospectiva.publicar') }}" method="post" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary">Publicar retrospectiva</button>
            </form>
        @endif
        <a class="btn btn-default" href="{{ route('trilheiro.retrospectiva.galeria') }}">Galeria para baixar</a>
    </div>

    @if($publicacao->estaPublicada())
        <div class="retro-link">
            <input id="retro-url" type="text" value="{{ $publicacao->urlPublica() }}" readonly>
            <button type="button" class="btn btn-sm btn-primary" id="retro-copiar">Copiar</button>
        </div>
    @endif
@endsection

@section('script')
    @include('trilheiro.partes.retrospectiva-estilos')
@endsection
