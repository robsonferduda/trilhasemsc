@extends('layouts.radar')
@section('pageTitle', 'Radar de Trilhas em Santa Catarina')
@section('description', 'Painel de alertas, interdições e lugares citados em notícias sobre trilhas e turismo de natureza em Santa Catarina.')
@section('keywords', 'radar trilhas sc, interdição trilha, defesa civil sc, notícias trilhas santa catarina')

@php
    $temFiltro = $filtros['q'] !== '' || $filtros['tema'] !== '' || !empty($filtros['cidade']) || !empty($filtros['entidade']) || $filtros['tipo'] !== '';
    $destaque = !empty($alertas) ? $alertas[0] : null;
    $outrosAlertas = $destaque ? array_slice($alertas, 1) : array();
@endphp

@section('content')
<header class="radar-top">
    <a class="radar-brand" href="{{ route('radar') }}">
        <img src="{{ asset('img/logo/logo_circular.png') }}" alt="Trilhas em SC">
        <div>
            <strong>Radar</strong>
            <span>Trilhas em SC</span>
        </div>
    </a>
    <div class="radar-live">
        <span class="radar-dot" aria-hidden="true"></span>
        @if($atualizado)
            Atualizado {{ $atualizado->format('d/m H:i') }}
        @else
            Monitoramento ativo
        @endif
    </div>
    <form class="radar-filters" action="{{ route('radar') }}" method="GET">
        @if(!empty($filtros['entidade']))
            <input type="hidden" name="entidade" value="{{ $filtros['entidade'] }}">
        @endif
        <input type="search" name="q" value="{{ $filtros['q'] }}" placeholder="Trilha, parque, interdição">
        <select name="tipo" aria-label="Situação">
            <option value="">Situação</option>
            @foreach(config('radar.tipos_evento') as $codigo => $meta)
                <option value="{{ $codigo }}" {{ $filtros['tipo'] === $codigo ? 'selected' : '' }}>{{ $meta['nome'] }}</option>
            @endforeach
        </select>
        <select name="tema" aria-label="Tema">
            <option value="">Tema</option>
            @foreach($temas as $tema)
                <option value="{{ $tema->sg_tema_rat }}" {{ $filtros['tema'] === $tema->sg_tema_rat ? 'selected' : '' }}>{{ $tema->nm_tema_rat }}</option>
            @endforeach
        </select>
        <select name="cidade" aria-label="Município">
            <option value="">Município</option>
            @foreach($cidades as $cidade)
                <option value="{{ $cidade->cd_cidade_cde }}" {{ (string) $filtros['cidade'] === (string) $cidade->cd_cidade_cde ? 'selected' : '' }}>{{ $cidade->nm_cidade_cde }}</option>
            @endforeach
        </select>
        <button type="submit">Filtrar</button>
        @if($temFiltro)
            <a class="radar-link" href="{{ route('radar') }}">Limpar</a>
        @endif
        <a class="radar-link" href="{{ url('/') }}">Site</a>
    </form>
</header>

@if($destaque)
<section class="radar-spotlight" style="background-image: url('{{ asset('img/bg/lagoinha-do-leste.jpg') }}')">
    <div>
        <p class="radar-kicker">Agora no estado</p>
        <div class="radar-alert-meta">
            <span class="radar-chip radar-tone-{{ $destaque['badge'] }}">{{ $destaque['nome'] }}</span>
            @if(!empty($destaque['agrupado']) && $destaque['total'] > 1)
                <span class="radar-chip">{{ $destaque['total'] }} boletins</span>
            @endif
        </div>
        <h1>
            <a href="{{ $destaque['url'] }}" target="_blank" rel="noopener noreferrer">{{ $destaque['titulo'] }}</a>
        </h1>
        <p class="radar-spotlight-copy">
            {{ $destaque['fonte'] }}
            @if($destaque['quando'])
                · {{ $destaque['quando']->format('d/m H:i') }}
            @endif
            @if($destaque['entidades'])
                · {{ implode(', ', array_slice($destaque['entidades'], 0, 3)) }}
            @elseif($destaque['cidades'])
                · {{ implode(', ', array_slice($destaque['cidades'], 0, 3)) }}
            @endif
        </p>
    </div>
    <div class="radar-kpis">
        <div class="radar-kpi">
            <b>{{ count($alertas) }}</b>
            <span>Alertas · {{ config('radar.alertas_dias', 14) }}d</span>
        </div>
        <div class="radar-kpi">
            <b>{{ $lugares->count() }}</b>
            <span>Lugares</span>
        </div>
        <div class="radar-kpi">
            <b>{{ $hoje }}</b>
            <span>Hoje</span>
        </div>
        <div class="radar-kpi">
            <b>{{ $total }}</b>
            <span>Matérias</span>
        </div>
    </div>
</section>
@endif

<div class="radar-board">
    <aside class="radar-ops">
        @unless($destaque)
        <div class="radar-kpis">
            <div class="radar-kpi">
                <b>{{ count($alertas) }}</b>
                <span>Alertas · {{ config('radar.alertas_dias', 14) }}d</span>
            </div>
            <div class="radar-kpi">
                <b>{{ $lugares->count() }}</b>
                <span>Lugares</span>
            </div>
            <div class="radar-kpi">
                <b>{{ $hoje }}</b>
                <span>Hoje</span>
            </div>
            <div class="radar-kpi">
                <b>{{ $total }}</b>
                <span>Matérias</span>
            </div>
        </div>
        @endunless
        @if(!$destaque || count($outrosAlertas))
        <section class="radar-block">
            <h2>{{ $destaque ? 'Mais alertas' : 'Agora no estado' }}</h2>
            @forelse($destaque ? $outrosAlertas : $alertas as $alerta)
                <a class="radar-alert" href="{{ $alerta['url'] }}" target="_blank" rel="noopener noreferrer">
                    <div class="radar-alert-meta">
                        <span class="radar-chip radar-tone-{{ $alerta['badge'] }}">{{ $alerta['nome'] }}</span>
                        @if(!empty($alerta['agrupado']) && $alerta['total'] > 1)
                            <span class="radar-chip">{{ $alerta['total'] }} boletins</span>
                        @endif
                    </div>
                    <h3>{{ $alerta['titulo'] }}</h3>
                    <p>
                        {{ $alerta['fonte'] }}
                        @if($alerta['quando'])
                            · {{ $alerta['quando']->format('d/m H:i') }}
                        @endif
                        @if($alerta['entidades'])
                            · {{ implode(', ', array_slice($alerta['entidades'], 0, 2)) }}
                        @elseif($alerta['cidades'])
                            · {{ implode(', ', array_slice($alerta['cidades'], 0, 2)) }}
                        @endif
                    </p>
                </a>
            @empty
                <p class="radar-note">Nenhum alerta que mude ir a uma trilha nos últimos {{ config('radar.alertas_dias', 14) }} dias.</p>
            @endforelse
        </section>
        @endif

        <section class="radar-block">
            <h2>Situação</h2>
            @forelse($contagemEventos as $item)
                @php
                    $meta = config('radar.tipos_evento.'.$item->ds_tipo_evento_ran, ['nome' => $item->ds_tipo_evento_ran, 'badge' => 'secondary']);
                    $pct = $maxEvento > 0 ? max(6, round(100 * $item->total / $maxEvento)) : 0;
                @endphp
                <a class="radar-row" href="{{ route('radar', ['tipo' => $item->ds_tipo_evento_ran]) }}">
                    <span>{{ $meta['nome'] }}</span>
                    <b>{{ $item->total }}</b>
                    <div class="radar-bar"><i class="radar-tone-{{ $meta['badge'] }}" style="width: {{ $pct }}%"></i></div>
                </a>
            @empty
                <p class="radar-note">Sem classificação de evento ainda.</p>
            @endforelse
        </section>

        <section class="radar-block">
            <h2>Lugares citados</h2>
            @forelse($lugares as $lugar)
                @php $pct = $maxLugar > 0 ? max(6, round(100 * $lugar->total / $maxLugar)) : 0; @endphp
                <a class="radar-row" href="{{ route('radar', ['entidade' => $lugar->id_radar_entidade_rae]) }}">
                    <span>{{ $lugar->nm_entidade_rae }}</span>
                    <b>{{ $lugar->total }}</b>
                    <div class="radar-bar"><i style="width: {{ $pct }}%"></i></div>
                </a>
            @empty
                <p class="radar-note">Nenhum lugar extraído ainda.</p>
            @endforelse
        </section>

        <section class="radar-block">
            <h2>Temas</h2>
            @foreach($contagemTemas as $item)
                @php $pct = $maxTema > 0 ? max(6, round(100 * $item->total / $maxTema)) : 0; @endphp
                <a class="radar-row" href="{{ route('radar', ['tema' => $item->sg_tema_rat]) }}">
                    <span>{{ $item->nm_tema_rat }}</span>
                    <b>{{ $item->total }}</b>
                    <div class="radar-bar"><i style="width: {{ $pct }}%"></i></div>
                </a>
            @endforeach
        </section>

        <section class="radar-block">
            <h2>Municípios</h2>
            @foreach($cidades->take(12) as $cidade)
                @php $pct = $maxCidade > 0 ? max(6, round(100 * $cidade->total / $maxCidade)) : 0; @endphp
                <a class="radar-row" href="{{ route('radar', ['cidade' => $cidade->cd_cidade_cde]) }}">
                    <span>{{ $cidade->nm_cidade_cde }}</span>
                    <b>{{ $cidade->total }}</b>
                    <div class="radar-bar"><i style="width: {{ $pct }}%"></i></div>
                </a>
            @endforeach
        </section>

        <section class="radar-block">
            <h2>Fontes</h2>
            @foreach($fontes as $fonte)
                <p class="radar-note radar-source">
                    @if($fonte->ds_url_raf)
                        <a href="{{ $fonte->ds_url_raf }}" target="_blank" rel="noopener noreferrer">{{ $fonte->nm_fonte_raf }}</a>
                    @else
                        {{ $fonte->nm_fonte_raf }}
                    @endif
                </p>
            @endforeach
        </section>
    </aside>

    <section class="radar-feed">
        <div class="radar-feed-head">
            <h2>
                @if($entidadeFiltro)
                    {{ $entidadeFiltro->nm_entidade_rae }}
                @elseif($filtros['tipo'] && config('radar.tipos_evento.'.$filtros['tipo'].'.nome'))
                    {{ config('radar.tipos_evento.'.$filtros['tipo'].'.nome') }}
                @else
                    Evidências
                @endif
            </h2>
            <span class="radar-note">{{ $noticias->total() }} nesta vista · {{ $comLugar }} com lugar citado</span>
        </div>

        @forelse($noticias as $noticia)
            <article class="radar-item">
                <div class="radar-tags">
                    @if($noticia->ds_tipo_evento_ran)
                        <span class="radar-chip radar-tone-{{ $noticia->tipoEventoBadge() }}">{{ $noticia->tipoEventoNome() }}</span>
                    @endif
                    @foreach($noticia->temas as $tema)
                        <span class="radar-chip">{{ $tema->nm_tema_rat }}</span>
                    @endforeach
                    @foreach($noticia->entidades as $entidade)
                        @if($entidade->fl_ativo_rae === 'S')
                            <a class="radar-chip radar-tone-success" href="{{ $entidade->urlCatalogo() ?: route('radar', ['entidade' => $entidade->id_radar_entidade_rae]) }}">{{ $entidade->nm_entidade_rae }}</a>
                        @endif
                    @endforeach
                </div>
                <h3>
                    <a href="{{ $noticia->ds_url_ran }}" target="_blank" rel="noopener noreferrer">{{ $noticia->nm_titulo_ran }}</a>
                </h3>
                @if($noticia->ds_resumo_ran)
                    <p>{{ \Illuminate\Support\Str::limit($noticia->ds_resumo_ran, 220) }}</p>
                @endif
                <p class="radar-note">
                    {{ optional($noticia->fonte)->nm_fonte_raf }}
                    @if($noticia->dt_publicacao_ran)
                        · {{ $noticia->dt_publicacao_ran->format('d/m/Y H:i') }}
                    @endif
                    @if($noticia->cidades->count())
                        · {{ $noticia->cidades->pluck('nm_cidade_cde')->implode(', ') }}
                    @endif
                </p>
            </article>
        @empty
            <p class="radar-empty">Nenhuma notícia para este recorte.</p>
        @endforelse

        {{ $noticias->links() }}
    </section>
</div>
@endsection
