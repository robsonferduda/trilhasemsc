@extends('layouts.admin')
@section('pageTitle', 'Trilhas | Trilhas em SC')

@section('content')
    <div class="block-header">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12">
                <h2>Trilhas</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('guia-e-condutores/privado/painel') }}">Painel</a></li>
                    <li class="breadcrumb-item active">Trilhas</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="header">
            <h2>Escolha as trilhas em que você conduz</h2>
            <span class="text-muted">Seu perfil aparece nessas trilhas para quem está planejando o passeio.</span>
        </div>
        <div class="body">
            @include('layouts.mensagens')
            @if($guia->fl_ativo_gui)
                <form action="{{ url('guia-e-condutores/privado/trilhas') }}" method="post" id="form-guia">
                    @csrf
                    @foreach($cidades as $cidade)
                        <h5 class="mt-3 mb-2">{{ $cidade->nm_cidade_cde }}</h5>
                        @foreach($cidade->trilhas as $trilha)
                            @php
                                $outros = is_array($qtdGuiasPorTrilha) ? ($qtdGuiasPorTrilha[$trilha->id_trilha_tri] ?? 0) : 0;
                            @endphp
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="trilhas[]" id="trilha-{{ $trilha->id_trilha_tri }}" value="{{ $trilha->id_trilha_tri }}" {{ in_array($trilha->id_trilha_tri, $trilhasGuia) ? 'checked' : '' }}>
                                <label class="form-check-label" for="trilha-{{ $trilha->id_trilha_tri }}">
                                    {{ $trilha->nm_trilha_tri }}
                                    <span class="d-block small text-muted">
                                        {{ $outros === 0 ? 'Nenhum outro guia nesta trilha.' : $outros.' '.($outros === 1 ? 'outro guia nesta trilha.' : 'outros guias nesta trilha.') }}
                                    </span>
                                </label>
                            </div>
                        @endforeach
                    @endforeach
                    <div class="mt-4">
                        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Salvar</button>
                    </div>
                </form>
            @else
                <p class="text-danger mb-0">Seu perfil está desativado. Marque o campo Ativo na edição do cadastro para escolher trilhas.</p>
            @endif
        </div>
    </div>
@endsection
