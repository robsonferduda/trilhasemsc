@extends('layouts.admin')
@section('pageTitle', $praia->exists ? 'Editar praia' : 'Nova praia')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-umbrella"></i> {{ $praia->exists ? 'Editar praia' : 'Nova praia' }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.praias') }}">Praias</a></li>
                <li class="breadcrumb-item active">{{ $praia->exists ? 'Editar' : 'Nova' }}</li>
            </ul>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-8">
        <div class="card">
            <div class="body">
                @include('layouts.mensagens')

                <form method="POST" action="{{ $praia->exists ? route('admin.praias.atualizar', $praia->cd_praia_pra) : route('admin.praias.criar') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="nm_praia_pra">Nome</label>
                        <input type="text" name="nm_praia_pra" id="nm_praia_pra" class="form-control" required value="{{ old('nm_praia_pra', $praia->nm_praia_pra) }}">
                    </div>
                    <div class="mb-3">
                        <label for="ds_url_pra">URL</label>
                        <input type="text" name="ds_url_pra" id="ds_url_pra" class="form-control" value="{{ old('ds_url_pra', $praia->ds_url_pra) }}" placeholder="praia-da-joaquina">
                        <small class="text-muted">Se ficar em branco, a URL sai do nome da praia.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cd_regiao_reg">Região</label>
                            <select name="cd_regiao_reg" id="cd_regiao_reg" class="form-control" required>
                                <option value="">Selecione</option>
                                @foreach($regioes as $regiao)
                                    <option value="{{ $regiao->cd_regiao_reg }}" {{ (string) old('cd_regiao_reg', $praia->cd_regiao_reg) === (string) $regiao->cd_regiao_reg ? 'selected' : '' }}>{{ $regiao->nm_regiao_reg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="nu_ordem_pra">Ordem na série</label>
                            <input type="number" name="nu_ordem_pra" id="nu_ordem_pra" class="form-control" min="1" max="99" value="{{ old('nu_ordem_pra', $praia->nu_ordem_pra) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="fl_mapeada_pra">Vista de cima</label>
                            <select name="fl_mapeada_pra" id="fl_mapeada_pra" class="form-control">
                                <option value="1" {{ (string) old('fl_mapeada_pra', (int) $praia->fl_mapeada_pra) === '1' ? 'selected' : '' }}>Sim</option>
                                <option value="0" {{ (string) old('fl_mapeada_pra', (int) $praia->fl_mapeada_pra) === '0' ? 'selected' : '' }}>Não</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="ds_youtube_pra">Vídeo do YouTube com o sobrevoo</label>
                        <input type="text" name="ds_youtube_pra" id="ds_youtube_pra" class="form-control" value="{{ old('ds_youtube_pra', $praia->ds_youtube_pra) }}" placeholder="https://www.youtube.com/watch?v=...">
                        <small class="text-muted">Quando este campo tiver valor, o vídeo aparece como primeiro elemento do texto na página pública.</small>
                    </div>
                    <div class="mb-3">
                        <label for="imagem">Imagem</label>
                        <input type="file" name="imagem" id="imagem" class="form-control" accept="image/jpeg,image/png,image/webp">
                        @if($praia->urlImagem())
                            <div class="mt-2">
                                <img src="{{ $praia->urlImagem() }}" alt="{{ $praia->nm_praia_pra }}" style="max-width: 280px; height: auto; border-radius: .5rem;">
                            </div>
                            <label class="mt-2 d-block">
                                <input type="checkbox" name="remover_imagem" value="1"> Remover imagem atual
                            </label>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="nm_ima_municipio_pra">Município no IMA-SC</label>
                        <input type="text" name="nm_ima_municipio_pra" id="nm_ima_municipio_pra" class="form-control" value="{{ old('nm_ima_municipio_pra', $praia->nm_ima_municipio_pra ?: 'Florianópolis') }}">
                    </div>
                    <div class="mb-3">
                        <label for="ds_ima_balneario_pra">Nomes da praia no IMA-SC</label>
                        <textarea name="ds_ima_balneario_pra" id="ds_ima_balneario_pra" class="form-control" rows="3" placeholder="Praia da Joaquina">{{ old('ds_ima_balneario_pra', $praia->ds_ima_balneario_pra) }}</textarea>
                        <small class="text-muted">Um nome por linha, exatamente como aparece no IMA-SC. A busca da balneabilidade usa estes nomes. Se ficar em branco, o sistema tenta o nome já conhecido da série.</small>
                    </div>
                    <div class="mb-3">
                        <label for="txt_descricao_pra">Texto</label>
                        <textarea name="txt_descricao_pra" id="txt_descricao_pra" class="form-control" rows="10">{{ old('txt_descricao_pra', $praia->txt_descricao_pra) }}</textarea>
                        <small class="text-muted">Usado na página pública quando a praia ainda não tem texto próprio da série.</small>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('admin.praias') }}" class="btn btn-outline-secondary">Voltar</a>
                    @if($praia->exists && $praia->mapeada() && $praia->ds_url_pra)
                        <a href="{{ $praia->urlSerie() }}" class="btn btn-outline-primary" target="_blank" rel="noopener">Ver página</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
