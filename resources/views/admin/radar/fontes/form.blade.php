@extends('layouts.admin')
@section('pageTitle', $fonte->exists ? 'Radar | Editar fonte' : 'Radar | Nova fonte')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-rss"></i> {{ $fonte->exists ? 'Editar fonte' : 'Nova fonte' }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.radar.fontes') }}">Fontes</a></li>
                <li class="breadcrumb-item active">{{ $fonte->exists ? 'Editar' : 'Nova' }}</li>
            </ul>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-8">
        <div class="card">
            <div class="body">
                @include('layouts.mensagens')
                @include('admin.radar.partes.nav')

                <form method="POST" action="{{ $fonte->exists ? route('admin.radar.fontes.atualizar', $fonte->id_radar_fonte_raf) : route('admin.radar.fontes.criar') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nm_fonte_raf">Nome</label>
                        <input type="text" name="nm_fonte_raf" id="nm_fonte_raf" class="form-control" required value="{{ old('nm_fonte_raf', $fonte->nm_fonte_raf) }}">
                    </div>
                    <div class="mb-3">
                        <label for="ds_url_raf">Site</label>
                        <input type="text" name="ds_url_raf" id="ds_url_raf" class="form-control" value="{{ old('ds_url_raf', $fonte->ds_url_raf) }}">
                    </div>
                    <div class="mb-3">
                        <label for="ds_url_coleta_raf">URL de coleta (RSS)</label>
                        <input type="text" name="ds_url_coleta_raf" id="ds_url_coleta_raf" class="form-control" required value="{{ old('ds_url_coleta_raf', $fonte->ds_url_coleta_raf) }}">
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="ds_tipo_raf">Tipo</label>
                            <select name="ds_tipo_raf" id="ds_tipo_raf" class="form-control">
                                @foreach(['rss','html','sitemap','api','institucional'] as $tipo)
                                    <option value="{{ $tipo }}" {{ old('ds_tipo_raf', $fonte->ds_tipo_raf) === $tipo ? 'selected' : '' }}>{{ strtoupper($tipo) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="nu_periodicidade_min_raf">Periodicidade (min)</label>
                            <input type="number" name="nu_periodicidade_min_raf" id="nu_periodicidade_min_raf" class="form-control" min="30" max="10080" value="{{ old('nu_periodicidade_min_raf', $fonte->nu_periodicidade_min_raf ?: 1440) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="nu_prioridade_raf">Prioridade</label>
                            <input type="number" name="nu_prioridade_raf" id="nu_prioridade_raf" class="form-control" min="1" max="99" value="{{ old('nu_prioridade_raf', $fonte->nu_prioridade_raf ?: 5) }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fl_ativo_raf">Ativa</label>
                            <select name="fl_ativo_raf" id="fl_ativo_raf" class="form-control">
                                <option value="S" {{ old('fl_ativo_raf', $fonte->fl_ativo_raf) === 'S' ? 'selected' : '' }}>Sim</option>
                                <option value="N" {{ old('fl_ativo_raf', $fonte->fl_ativo_raf) === 'N' ? 'selected' : '' }}>Não</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fl_filtro_raf">Filtro de palavras</label>
                            <select name="fl_filtro_raf" id="fl_filtro_raf" class="form-control">
                                <option value="S" {{ old('fl_filtro_raf', $fonte->fl_filtro_raf) === 'S' ? 'selected' : '' }}>Sim</option>
                                <option value="N" {{ old('fl_filtro_raf', $fonte->fl_filtro_raf) === 'N' ? 'selected' : '' }}>Não</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('admin.radar.fontes') }}" class="btn btn-outline-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>
    @if($fonte->exists)
        <div class="col-lg-4">
            <div class="card">
                <div class="body">
                    <h6>Últimas coletas</h6>
                    @forelse($coletas ?? [] as $coleta)
                        <p class="mb-2">
                            <strong>{{ $coleta->ds_status_rdc }}</strong>
                            · {{ $coleta->dt_fim_rdc ? $coleta->dt_fim_rdc->format('d/m/Y H:i') : '' }}<br>
                            <small>{{ $coleta->ds_mensagem_rdc }}</small>
                        </p>
                    @empty
                        <p class="mb-0 text-muted">Nenhuma coleta registrada.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
