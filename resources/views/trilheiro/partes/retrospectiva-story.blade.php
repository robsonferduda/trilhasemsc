@php
    $publico = !empty($publico);
    $token = $publico && !empty($publicacao) ? $publicacao->ds_token_rtr : null;
@endphp
<div class="retro-palco">
    <div class="retro-story" id="retro-story">
        <div class="retro-progresso" id="retro-progresso">
            @foreach($historia['slides'] as $slide)
                <span></span>
            @endforeach
        </div>
        @foreach($historia['slides'] as $indice => $slide)
            @php
                $src = $publico
                    ? route('retrospectiva.publica.imagem', [$token, $slide['id']])
                    : route('trilheiro.retrospectiva.imagem', $slide['id']);
            @endphp
            <article class="retro-slide {{ $indice === 0 ? 'is-active' : '' }}" data-src="{{ $src }}" data-rotulo="{{ $slide['rotulo'] }}">
                <img @if($indice === 0) src="{{ $src }}" @else data-src="{{ $src }}" @endif alt="{{ $slide['rotulo'] }}">
            </article>
        @endforeach
        <button type="button" class="retro-zona retro-anterior" id="retro-anterior" aria-label="Slide anterior"></button>
        <button type="button" class="retro-zona retro-proximo" id="retro-proximo" aria-label="Próximo slide"></button>
    </div>
</div>
