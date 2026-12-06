@extends('layouts.admin')
@section('pageTitle', 'Radar | Temas')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-tags"></i> Temas do Radar</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item">Radar</li>
                <li class="breadcrumb-item active">Temas</li>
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
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tema</th>
                                <th>Palavras</th>
                                <th>Peso</th>
                                <th>Ativo</th>
                                <th>Notícias</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($temas as $tema)
                                <tr>
                                    <td>
                                        <strong>{{ $tema->nm_tema_rat }}</strong><br>
                                        <small>{{ $tema->sg_tema_rat }}</small>
                                    </td>
                                    <td>{{ implode(', ', array_slice($tema->palavras(), 0, 6)) }}</td>
                                    <td>{{ $tema->nu_peso_rat }}</td>
                                    <td>{{ $tema->fl_ativo_rat === 'S' ? 'Sim' : 'Não' }}</td>
                                    <td>{{ $tema->noticias_count }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.radar.temas.editar', $tema->id_radar_tema_rat) }}" class="btn btn-sm btn-primary">Editar</a>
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
