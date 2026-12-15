@extends('layouts.retrospectiva')
@section('pageTitle', 'Retrospectiva '.$historia['ano'].' de '.$historia['nome'].' | Trilhas em SC')
@section('description', 'A retrospectiva '.$historia['ano'].' de '.$historia['nome'].' no Trilhas em SC.')
@section('canonical', $urlPublica)
@section('metaImage', $imagemCapa)

@section('content')
    <h1>Retrospectiva {{ $historia['ano'] }}</h1>
    <p class="lead">{{ $historia['nome'] }} no Trilhas em SC</p>

    @include('trilheiro.partes.retrospectiva-story', ['historia' => $historia, 'publico' => true, 'publicacao' => $publicacao])

    <div class="retro-acoes">
        <a class="btn btn-success" href="https://wa.me/?text={{ rawurlencode('Retrospectiva '.$historia['ano'].' de '.$historia['nome'].' no Trilhas em SC '.$urlPublica) }}" target="_blank" rel="noopener">WhatsApp</a>
        <a class="btn btn-primary" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($urlPublica) }}" target="_blank" rel="noopener">Facebook</a>
        <button type="button" class="btn btn-outline-light" id="retro-share" hidden data-title="Retrospectiva {{ $historia['ano'] }}" data-text="Retrospectiva {{ $historia['ano'] }} de {{ $historia['nome'] }} no Trilhas em SC" data-url="{{ $urlPublica }}">Compartilhar</button>
        <a class="btn btn-outline-light" href="{{ url('guias-e-condutores/cadastro') }}">Fazer a minha</a>
    </div>

    <div class="retro-link">
        <input id="retro-url" type="text" value="{{ $urlPublica }}" readonly>
        <button type="button" class="btn btn-sm btn-primary" id="retro-copiar">Copiar</button>
    </div>
@endsection

@section('script')
    @include('trilheiro.partes.retrospectiva-estilos')
@endsection
