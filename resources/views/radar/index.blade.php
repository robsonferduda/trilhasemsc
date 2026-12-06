@extends('layouts.site')
@section('pageTitle', 'Radar de Trilhas em Santa Catarina')
@section('description', 'Alertas, interdições e lugares citados em notícias sobre trilhas e turismo de natureza em Santa Catarina.')
@section('keywords', 'radar trilhas sc, interdição trilha, defesa civil sc, notícias trilhas santa catarina')

@section('content')
@include('layouts.partes.header-radar')
<section class="pt-4 pb-5 mb-4">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8">
                <h3 class="text-success mb-1">Radar de Trilhas em SC</h3>
                @if($entidadeFiltro)
                    <p class="lead mb-0">O que está sendo citado sobre <strong>{{ $entidadeFiltro->nm_entidade_rae }}</strong>.</p>
                    <p class="mt-2 mb-0"><a href="{{ route('radar') }}">Ver todo o Radar</a></p>
                @else
                    <p class="lead mb-0">O que muda a decisão de ir a uma trilha agora: interdições, ocorrências, clima e os lugares citados nas notícias.</p>
                @endif
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-sm text-uppercase text-muted mb-1">Alertas ({{ config('radar.alertas_dias', 14) }} dias)</p>
                        <h3 class="mb-0 text-success">{{ count($alertas) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-sm text-uppercase text-muted mb-1">Lugares citados</p>
                        <h3 class="mb-0">{{ $lugares->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-sm text-uppercase text-muted mb-1">Publicadas hoje</p>
                        <h3 class="mb-0">{{ $hoje }}</h3>
                    </div>
                </div>
            </div>
        </div>

        @if(count($alertas) && empty($filtros['q']) && empty($filtros['tema']) && empty($filtros['cidade']) && empty($filtros['entidade']) && empty($filtros['tipo']))
            <div class="mb-5">
                <h5 class="mb-3">Agora no estado</h5>
                <div class="row">
                    @foreach($alertas as $alerta)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <article class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <span class="badge bg-gradient-{{ $alerta['badge'] }} mb-2">{{ $alerta['nome'] }}</span>
                                    @if(!empty($alerta['agrupado']) && $alerta['total'] > 1)
                                        <span class="badge bg-gradient-secondary mb-2">{{ $alerta['total'] }} boletins</span>
                                    @endif
                                    <h6 class="mb-2">
                                        <a href="{{ $alerta['url'] }}" class="text-dark" target="_blank" rel="noopener noreferrer">{{ $alerta['titulo'] }}</a>
                                    </h6>
                                    @if($alerta['resumo'])
                                        <p class="text-sm mb-2">{{ \Illuminate\Support\Str::limit($alerta['resumo'], 140) }}</p>
                                    @endif
                                    <p class="text-sm text-muted mb-0">
                                        {{ $alerta['fonte'] }}
                                        @if($alerta['quando'])
                                            · {{ $alerta['quando']->format('d/m H:i') }}
                                        @endif
                                        @if($alerta['entidades'])
                                            · {{ implode(', ', array_slice($alerta['entidades'], 0, 3)) }}
                                        @elseif($alerta['cidades'])
                                            · {{ implode(', ', array_slice($alerta['cidades'], 0, 3)) }}
                                        @endif
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($lugares->count())
            <div class="mb-4">
                <h6 class="text-uppercase text-muted mb-2">Lugares citados</h6>
                <div class="d-flex flex-wrap">
                    @foreach($lugares as $lugar)
                        <a href="{{ route('radar', ['entidade' => $lugar->id_radar_entidade_rae]) }}"
                           class="badge {{ (string) $filtros['entidade'] === (string) $lugar->id_radar_entidade_rae ? 'bg-gradient-success' : 'bg-gradient-secondary' }} me-1 mb-1">
                            {{ $lugar->nm_entidade_rae }}
                            <span class="opacity-8">{{ $lugar->total }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <h5 class="mb-3">Notícias</h5>
                <p class="text-muted text-sm">{{ $total }} matérias monitoradas. A lista abaixo é a evidência dos alertas e lugares.</p>
                @forelse($noticias as $noticia)
                    <article class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex flex-wrap mb-2">
                                @if($noticia->ds_tipo_evento_ran)
                                    <span class="badge bg-gradient-{{ $noticia->tipoEventoBadge() }} me-1 mb-1">{{ $noticia->tipoEventoNome() }}</span>
                                @endif
                                @foreach($noticia->temas as $tema)
                                    <span class="badge bg-gradient-{{ config('radar.tema_badges.'.$tema->sg_tema_rat, 'secondary') }} me-1 mb-1">{{ $tema->nm_tema_rat }}</span>
                                @endforeach
                            </div>
                            <h5 class="mb-2">
                                <a href="{{ $noticia->ds_url_ran }}" class="text-dark" target="_blank" rel="noopener noreferrer">{{ $noticia->nm_titulo_ran }}</a>
                            </h5>
                            @if($noticia->ds_resumo_ran)
                                <p class="mb-2">{{ \Illuminate\Support\Str::limit($noticia->ds_resumo_ran, 280) }}</p>
                            @endif
                            @if($noticia->entidades->count())
                                <p class="mb-2">
                                    @foreach($noticia->entidades as $entidade)
                                        @if($entidade->fl_ativo_rae === 'S')
                                            @php $urlLugar = $entidade->urlCatalogo(); @endphp
                                            <a href="{{ $urlLugar ?: route('radar', ['entidade' => $entidade->id_radar_entidade_rae]) }}"
                                               class="badge bg-gradient-success me-1 mb-1">{{ $entidade->nm_entidade_rae }}</a>
                                        @endif
                                    @endforeach
                                </p>
                            @endif
                            <p class="text-sm text-muted mb-0">
                                {{ optional($noticia->fonte)->nm_fonte_raf }}
                                @if($noticia->dt_publicacao_ran)
                                    · {{ $noticia->dt_publicacao_ran->format('d/m/Y H:i') }}
                                @endif
                                @if($noticia->cidades->count())
                                    · {{ $noticia->cidades->pluck('nm_cidade_cde')->implode(', ') }}
                                @endif
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="mb-0">Nenhuma notícia encontrada para este filtro.</p>
                        </div>
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $noticias->links() }}
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted">Por tema</h6>
                        @forelse($contagemTemas as $item)
                            <a href="{{ route('radar', ['tema' => $item->sg_tema_rat]) }}" class="d-flex justify-content-between align-items-center py-1 text-dark">
                                <span>{{ $item->nm_tema_rat }}</span>
                                <strong>{{ $item->total }}</strong>
                            </a>
                        @empty
                            <p class="mb-0 text-muted">Sem classificação ainda.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted">Por município</h6>
                        @forelse($cidades as $cidade)
                            <a href="{{ route('radar', ['cidade' => $cidade->cd_cidade_cde]) }}" class="d-flex justify-content-between align-items-center py-1 text-dark">
                                <span>{{ $cidade->nm_cidade_cde }}</span>
                                <strong>{{ $cidade->total }}</strong>
                            </a>
                        @empty
                            <p class="mb-0 text-muted">Nenhum município associado.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted">Fontes monitoradas</h6>
                        <ul class="mb-0 ps-3">
                            @foreach($fontes as $fonte)
                                <li class="mb-1">
                                    @if($fonte->ds_url_raf)
                                        <a href="{{ $fonte->ds_url_raf }}" target="_blank" rel="noopener noreferrer">{{ $fonte->nm_fonte_raf }}</a>
                                    @else
                                        {{ $fonte->nm_fonte_raf }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
