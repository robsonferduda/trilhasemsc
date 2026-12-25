@extends('layouts.admin')
@section('pageTitle', 'Praias')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-umbrella"></i> Praias</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item active">Praias</li>
            </ul>
        </div>
        <div class="col-lg-4 text-md-end">
            <a href="{{ route('admin.praias.nova') }}" class="btn btn-primary mt-2"><i class="fa fa-plus"></i> Nova praia</a>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="body">
                @include('layouts.mensagens')
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Ordem</th>
                                <th>Praia</th>
                                <th>Região</th>
                                <th>Na série</th>
                                <th>Vídeo</th>
                                <th>Imagem</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($praias as $praia)
                                <tr>
                                    <td>{{ $praia->nu_ordem_pra ?: '—' }}</td>
                                    <td>
                                        <strong>{{ $praia->nm_praia_pra }}</strong><br>
                                        <small class="text-muted">{{ $praia->ds_url_pra }}</small>
                                    </td>
                                    <td>{{ optional($praia->regiao)->nm_regiao_reg ?: '—' }}</td>
                                    <td>{{ $praia->mapeada() ? 'Sim' : 'Não' }}</td>
                                    <td>{{ $praia->youtubeId() ? 'Sim' : 'Não' }}</td>
                                    <td>{{ $praia->nm_imagem_pra ? 'Sim' : 'Não' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.praias.editar', $praia->cd_praia_pra) }}" class="btn btn-sm btn-outline-success">Editar</a>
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
