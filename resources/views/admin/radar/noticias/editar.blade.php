@extends('layouts.admin')
@section('pageTitle', 'Radar | Editar notícia')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fa fa-pencil"></i> Editar notícia</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.radar.noticias') }}">Radar</a></li>
                <li class="breadcrumb-item active">Editar</li>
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

                <p class="text-muted">Fonte: {{ optional($noticia->fonte)->nm_fonte_raf }} · origem da classificação atual:
                    {{ $noticia->temas->pluck('pivot.ds_origem_rnt')->filter()->unique()->implode(', ') ?: '—' }}
                </p>

                <form method="POST" action="{{ route('admin.radar.noticias.atualizar', $noticia->id_radar_noticia_ran) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nm_titulo_ran">Título</label>
                        <input type="text" name="nm_titulo_ran" id="nm_titulo_ran" class="form-control" required maxlength="500" value="{{ old('nm_titulo_ran', $noticia->nm_titulo_ran) }}">
                    </div>
                    <div class="mb-3">
                        <label for="ds_resumo_ran">Resumo</label>
                        <textarea name="ds_resumo_ran" id="ds_resumo_ran" class="form-control" rows="4">{{ old('ds_resumo_ran', $noticia->ds_resumo_ran) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="ds_url_ran">URL</label>
                        <input type="text" name="ds_url_ran" id="ds_url_ran" class="form-control" required value="{{ old('ds_url_ran', $noticia->ds_url_ran) }}">
                        <small><a href="{{ $noticia->ds_url_ran }}" target="_blank" rel="noopener noreferrer">Abrir original</a></small>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="dt_publicacao_ran">Data de publicação</label>
                            <input type="datetime-local" name="dt_publicacao_ran" id="dt_publicacao_ran" class="form-control"
                                   value="{{ old('dt_publicacao_ran', $noticia->dt_publicacao_ran ? $noticia->dt_publicacao_ran->format('Y-m-d\TH:i') : '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="ds_status_ran">Visibilidade na tela pública</label>
                            <select name="ds_status_ran" id="ds_status_ran" class="form-control" required>
                                @foreach(config('radar.status') as $codigo => $nome)
                                    <option value="{{ $codigo }}" {{ old('ds_status_ran', $noticia->ds_status_ran) === $codigo ? 'selected' : '' }}>{{ $nome }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Oculta some do Radar público.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="ds_tipo_evento_ran">Tipo de evento</label>
                            <select name="ds_tipo_evento_ran" id="ds_tipo_evento_ran" class="form-control" required>
                                @foreach(config('radar.tipos_evento') as $codigo => $meta)
                                    <option value="{{ $codigo }}" {{ old('ds_tipo_evento_ran', $noticia->ds_tipo_evento_ran ?: 'reportagem') === $codigo ? 'selected' : '' }}>{{ $meta['nome'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="fl_afeta_atividade_ran">Afeta ir a uma trilha agora?</label>
                        <select name="fl_afeta_atividade_ran" id="fl_afeta_atividade_ran" class="form-control" style="max-width: 240px;">
                            <option value="N" {{ old('fl_afeta_atividade_ran', $noticia->fl_afeta_atividade_ran) === 'N' ? 'selected' : '' }}>Não</option>
                            <option value="S" {{ old('fl_afeta_atividade_ran', $noticia->fl_afeta_atividade_ran) === 'S' ? 'selected' : '' }}>Sim</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Temas</label>
                        <div class="row">
                            @foreach($temas as $tema)
                                <div class="col-md-4">
                                    <label class="d-block">
                                        <input type="checkbox" name="temas[]" value="{{ $tema->id_radar_tema_rat }}"
                                            {{ in_array($tema->id_radar_tema_rat, old('temas', $noticia->temas->pluck('id_radar_tema_rat')->all())) ? 'checked' : '' }}>
                                        {{ $tema->nm_tema_rat }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="cidades">Municípios de SC</label>
                        <select name="cidades[]" id="cidades" class="form-control select2" multiple>
                            @foreach($cidades as $cidade)
                                <option value="{{ $cidade->cd_cidade_cde }}"
                                    {{ in_array($cidade->cd_cidade_cde, old('cidades', $noticia->cidades->pluck('cd_cidade_cde')->all())) ? 'selected' : '' }}>
                                    {{ $cidade->nm_cidade_cde }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="entidades">Lugares citados (trilha, parque, localidade)</label>
                        <select name="entidades[]" id="entidades" class="form-control select2" multiple>
                            @foreach($entidades as $entidade)
                                <option value="{{ $entidade->id_radar_entidade_rae }}"
                                    {{ in_array($entidade->id_radar_entidade_rae, old('entidades', $noticia->entidades->pluck('id_radar_entidade_rae')->all())) ? 'selected' : '' }}>
                                    {{ $entidade->nm_entidade_rae }} ({{ $entidade->tipoNome() }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('admin.radar.noticias') }}" class="btn btn-outline-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
