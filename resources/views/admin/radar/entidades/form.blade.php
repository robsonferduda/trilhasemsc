@extends('layouts.admin')
@section('pageTitle', $entidade->exists ? 'Radar | Editar lugar' : 'Radar | Novo lugar')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-map-marker"></i> {{ $entidade->exists ? 'Editar lugar' : 'Novo lugar' }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.radar.entidades') }}">Lugares</a></li>
                <li class="breadcrumb-item active">{{ $entidade->exists ? $entidade->nm_entidade_rae : 'Novo' }}</li>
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

                <form method="POST" action="{{ $entidade->exists ? route('admin.radar.entidades.atualizar', $entidade->id_radar_entidade_rae) : route('admin.radar.entidades.criar') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nm_entidade_rae">Nome</label>
                        <input type="text" name="nm_entidade_rae" id="nm_entidade_rae" class="form-control" required maxlength="180" value="{{ old('nm_entidade_rae', $entidade->nm_entidade_rae) }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ds_tipo_rae">Tipo</label>
                            <select name="ds_tipo_rae" id="ds_tipo_rae" class="form-control" required>
                                @foreach(config('radar.entidades_tipos') as $codigo => $nome)
                                    <option value="{{ $codigo }}" {{ old('ds_tipo_rae', $entidade->ds_tipo_rae) === $codigo ? 'selected' : '' }}>{{ $nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fl_ativo_rae">Ativo na tela pública</label>
                            <select name="fl_ativo_rae" id="fl_ativo_rae" class="form-control">
                                <option value="S" {{ old('fl_ativo_rae', $entidade->fl_ativo_rae) === 'S' ? 'selected' : '' }}>Sim</option>
                                <option value="N" {{ old('fl_ativo_rae', $entidade->fl_ativo_rae) === 'N' ? 'selected' : '' }}>Não</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="id_trilha_tri">Trilha do catálogo</label>
                        <select name="id_trilha_tri" id="id_trilha_tri" class="form-control select2">
                            <option value="">Nenhuma</option>
                            @foreach($trilhas as $trilha)
                                <option value="{{ $trilha->id_trilha_tri }}" {{ (string) old('id_trilha_tri', $entidade->id_trilha_tri) === (string) $trilha->id_trilha_tri ? 'selected' : '' }}>
                                    {{ $trilha->nm_trilha_tri }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Use quando o tipo for trilha.</small>
                    </div>
                    <div class="mb-4">
                        <label for="id_unidade_conservacao_unc">Unidade de conservação</label>
                        <select name="id_unidade_conservacao_unc" id="id_unidade_conservacao_unc" class="form-control select2">
                            <option value="">Nenhuma</option>
                            @foreach($unidades as $unidade)
                                <option value="{{ $unidade->id_unidade_conservacao_unc }}" {{ (string) old('id_unidade_conservacao_unc', $entidade->id_unidade_conservacao_unc) === (string) $unidade->id_unidade_conservacao_unc ? 'selected' : '' }}>
                                    {{ $unidade->nome_unc ?: $unidade->sigla_unc }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Use quando o tipo for unidade de conservação.</small>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('admin.radar.entidades') }}" class="btn btn-outline-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
