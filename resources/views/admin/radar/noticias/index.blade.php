@extends('layouts.admin')
@section('pageTitle', 'Radar | Notícias')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8 col-md-8 col-sm-12">
            <h2 class="mb-2"><i class="fa fa-rss"></i> Radar de Trilhas</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item">Radar</li>
                <li class="breadcrumb-item active">Notícias</li>
            </ul>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="body">
                @include('layouts.mensagens')
                @include('admin.radar.partes.nav')

                <form method="GET" action="{{ route('admin.radar.noticias') }}" class="mb-4">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-2">
                            <input type="text" name="q" class="form-control" placeholder="Buscar título" value="{{ $filtros['q'] }}">
                        </div>
                        <div class="col-lg-2 col-md-6 mb-2">
                            <select name="status" class="form-control">
                                <option value="">Todos os status</option>
                                @foreach(config('radar.status') as $codigo => $nome)
                                    <option value="{{ $codigo }}" {{ $filtros['status'] === $codigo ? 'selected' : '' }}>{{ $nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-2">
                            <select name="tema" class="form-control">
                                <option value="">Tema</option>
                                @foreach($temas as $tema)
                                    <option value="{{ $tema->sg_tema_rat }}" {{ $filtros['tema'] === $tema->sg_tema_rat ? 'selected' : '' }}>{{ $tema->nm_tema_rat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-2">
                            <select name="fonte" class="form-control">
                                <option value="">Fonte</option>
                                @foreach($fontes as $fonte)
                                    <option value="{{ $fonte->id_radar_fonte_raf }}" {{ (string) $filtros['fonte'] === (string) $fonte->id_radar_fonte_raf ? 'selected' : '' }}>{{ $fonte->nm_fonte_raf }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-2">
                            <button class="btn btn-success w-100" type="submit">Filtrar</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Notícia</th>
                                <th>Temas</th>
                                <th>Municípios</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($noticias as $noticia)
                                <tr>
                                    <td>
                                        <strong>{{ \Illuminate\Support\Str::limit($noticia->nm_titulo_ran, 90) }}</strong><br>
                                        <small class="text-muted">
                                            {{ optional($noticia->fonte)->nm_fonte_raf }}
                                            @if($noticia->dt_publicacao_ran)
                                                · {{ $noticia->dt_publicacao_ran->format('d/m/Y') }}
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                        @foreach($noticia->temas as $tema)
                                            <span class="badge bg-{{ config('radar.tema_badges.'.$tema->sg_tema_rat, 'secondary') }}">{{ $tema->sg_tema_rat }}</span>
                                        @endforeach
                                    </td>
                                    <td>{{ $noticia->cidades->pluck('nm_cidade_cde')->implode(', ') ?: '—' }}</td>
                                    <td>{{ config('radar.status.'.$noticia->ds_status_ran, $noticia->ds_status_ran) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.radar.noticias.editar', $noticia->id_radar_noticia_ran) }}" class="btn btn-sm btn-primary">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">Nenhuma notícia cadastrada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $noticias->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
