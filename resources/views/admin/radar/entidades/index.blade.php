@extends('layouts.admin')
@section('pageTitle', 'Radar | Lugares')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-map-marker"></i> Lugares do Radar</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item">Radar</li>
                <li class="breadcrumb-item active">Lugares</li>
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
                <p class="mb-3">
                    <a href="{{ route('admin.radar.entidades.novo') }}" class="btn btn-success btn-sm">Novo lugar</a>
                </p>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Lugar</th>
                                <th>Tipo</th>
                                <th>Vínculo</th>
                                <th>Ativo</th>
                                <th>Notícias</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entidades as $entidade)
                                <tr>
                                    <td><strong>{{ $entidade->nm_entidade_rae }}</strong></td>
                                    <td>{{ $entidade->tipoNome() }}</td>
                                    <td>
                                        @if($entidade->id_trilha_tri)
                                            trilha #{{ $entidade->id_trilha_tri }}
                                        @elseif($entidade->id_unidade_conservacao_unc)
                                            UC #{{ $entidade->id_unidade_conservacao_unc }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $entidade->fl_ativo_rae === 'S' ? 'Sim' : 'Não' }}</td>
                                    <td>{{ $entidade->noticias_count }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.radar.entidades.editar', $entidade->id_radar_entidade_rae) }}" class="btn btn-sm btn-primary">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Nenhum lugar extraído ainda. Rode a classificação das notícias.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
