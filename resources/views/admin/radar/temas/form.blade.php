@extends('layouts.admin')
@section('pageTitle', 'Radar | Editar tema')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-tags"></i> Editar tema</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.radar.temas') }}">Temas</a></li>
                <li class="breadcrumb-item active">{{ $tema->sg_tema_rat }}</li>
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

                <form method="POST" action="{{ route('admin.radar.temas.atualizar', $tema->id_radar_tema_rat) }}">
                    @csrf
                    <div class="mb-3">
                        <label>Código</label>
                        <input type="text" class="form-control" value="{{ $tema->sg_tema_rat }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="nm_tema_rat">Nome</label>
                        <input type="text" name="nm_tema_rat" id="nm_tema_rat" class="form-control" required value="{{ old('nm_tema_rat', $tema->nm_tema_rat) }}">
                    </div>
                    <div class="mb-3">
                        <label for="ds_tema_rat">Descrição</label>
                        <input type="text" name="ds_tema_rat" id="ds_tema_rat" class="form-control" value="{{ old('ds_tema_rat', $tema->ds_tema_rat) }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nu_peso_rat">Peso</label>
                            <input type="number" name="nu_peso_rat" id="nu_peso_rat" class="form-control" min="1" max="99" value="{{ old('nu_peso_rat', $tema->nu_peso_rat) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fl_ativo_rat">Ativo</label>
                            <select name="fl_ativo_rat" id="fl_ativo_rat" class="form-control">
                                <option value="S" {{ old('fl_ativo_rat', $tema->fl_ativo_rat) === 'S' ? 'selected' : '' }}>Sim</option>
                                <option value="N" {{ old('fl_ativo_rat', $tema->fl_ativo_rat) === 'N' ? 'selected' : '' }}>Não</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="ds_palavras">Palavras-chave (uma por linha)</label>
                        <textarea name="ds_palavras" id="ds_palavras" class="form-control" rows="8">{{ old('ds_palavras', $tema->palavrasTexto()) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('admin.radar.temas') }}" class="btn btn-outline-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
