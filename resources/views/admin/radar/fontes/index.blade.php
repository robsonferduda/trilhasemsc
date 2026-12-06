@extends('layouts.admin')
@section('pageTitle', 'Radar | Fontes')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-rss"></i> Fontes do Radar</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item">Radar</li>
                <li class="breadcrumb-item active">Fontes</li>
            </ul>
        </div>
        <div class="col-lg-4 text-md-end">
            <a href="{{ route('admin.radar.fontes.novo') }}" class="btn btn-primary mt-2"><i class="fa fa-plus"></i> Nova fonte</a>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="body">
                @include('layouts.mensagens')
                @include('admin.radar.partes.nav')
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Fonte</th>
                                <th>Tipo</th>
                                <th>Ativa</th>
                                <th>Filtro</th>
                                <th>Notícias</th>
                                <th>Última coleta</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fontes as $fonte)
                                <tr>
                                    <td>
                                        <strong>{{ $fonte->nm_fonte_raf }}</strong><br>
                                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($fonte->ds_url_coleta_raf, 80) }}</small>
                                    </td>
                                    <td>{{ $fonte->ds_tipo_raf }}</td>
                                    <td>{{ $fonte->fl_ativo_raf === 'S' ? 'Sim' : 'Não' }}</td>
                                    <td>{{ $fonte->fl_filtro_raf === 'S' ? 'Sim' : 'Não' }}</td>
                                    <td>{{ $fonte->noticias_count }}</td>
                                    <td>
                                        {{ $fonte->dt_ultima_coleta_raf ? $fonte->dt_ultima_coleta_raf->format('d/m/Y H:i') : '—' }}
                                        @if($fonte->ds_ultimo_status_raf)
                                            <br><small>{{ $fonte->ds_ultimo_status_raf }}</small>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.radar.fontes.editar', $fonte->id_radar_fonte_raf) }}" class="btn btn-sm btn-primary">Editar</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
