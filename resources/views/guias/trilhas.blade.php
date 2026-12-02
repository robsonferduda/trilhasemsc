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
            <span class="text-muted">Marcar vincula na hora. Seu perfil aparece nessas trilhas para quem está planejando o passeio.</span>
        </div>
        <div class="body">
            @include('layouts.mensagens')
            @if($guia->fl_ativo_gui)
                @php
                    $totalCadastradas = 0;
                    foreach ($cidades as $cidadeContagem) {
                        $totalCadastradas += count($cidadeContagem->trilhas);
                    }
                @endphp
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="filtro-cidade">Cidade</label>
                        <select id="filtro-cidade" class="form-select">
                            <option value="">Todas as cidades</option>
                            @foreach($cidades as $cidade)
                                <option value="{{ $cidade->cd_cidade_cde }}">{{ $cidade->nm_cidade_cde }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label" for="filtro-nome">Nome da trilha</label>
                        <input id="filtro-nome" type="search" class="form-control" placeholder="Digite o nome da trilha" autocomplete="off">
                    </div>
                </div>
                <p class="text-muted"><span id="trilhas-vinculadas">{{ count($trilhasGuia) }}</span> no seu perfil. {{ $totalCadastradas }} {{ $totalCadastradas === 1 ? 'cadastrada' : 'cadastradas' }}.</p>

                @foreach($cidades as $cidade)
                    <section class="trilha-cidade mb-3">
                        <h5 class="mb-2">{{ $cidade->nm_cidade_cde }}</h5>
                        @foreach($cidade->trilhas as $trilha)
                            @php
                                $vinculada = in_array($trilha->id_trilha_tri, $trilhasGuia);
                                $outros = is_array($qtdGuiasPorTrilha) ? ($qtdGuiasPorTrilha[$trilha->id_trilha_tri] ?? 0) : 0;
                            @endphp
                            <div class="trilha-item form-check py-2 px-3 rounded {{ $vinculada ? 'is-vinculada' : '' }}" data-cidade="{{ $cidade->cd_cidade_cde }}" data-nome="{{ $trilha->nm_trilha_tri }}">
                                <input class="form-check-input js-vincular-trilha" type="checkbox" id="trilha-{{ $trilha->id_trilha_tri }}" value="{{ $trilha->id_trilha_tri }}" data-url="{{ route('guia.trilhas.vincular') }}" {{ $vinculada ? 'checked' : '' }}>
                                <label class="form-check-label" for="trilha-{{ $trilha->id_trilha_tri }}">
                                    {{ $trilha->nm_trilha_tri }}
                                    <span class="d-block small text-muted">
                                        {{ $outros === 0 ? 'Nenhum outro guia nesta trilha.' : $outros.' '.($outros === 1 ? 'outro guia nesta trilha.' : 'outros guias nesta trilha.') }}
                                    </span>
                                </label>
                            </div>
                        @endforeach
                    </section>
                @endforeach
                <p id="trilha-vazia" class="text-muted d-none mb-0">Nenhuma trilha com esse filtro.</p>
            @else
                <p class="text-danger mb-0">Seu perfil está desativado. Marque o campo Ativo na edição do cadastro para escolher trilhas.</p>
            @endif
        </div>
    </div>
@endsection

@section('script')
<style>
    .trilha-item.is-vinculada { background: #f0fdf4; }
    .trilha-item.is-salvando { opacity: 0.6; }
</style>
@if($guia->fl_ativo_gui)
<script>
    function textoSimples(valor) {
        return (valor || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    function mostrarAviso(texto, ok) {
        Swal.fire({
            icon: ok ? 'success' : 'error',
            title: texto,
            timer: ok ? 1800 : undefined,
            timerProgressBar: !!ok,
            showConfirmButton: !ok
        });
    }

    function filtrarTrilhas() {
        var cidade = document.getElementById('filtro-cidade').value;
        var nome = textoSimples(document.getElementById('filtro-nome').value);
        var visiveis = 0;

        document.querySelectorAll('.trilha-cidade').forEach(function (grupo) {
            var noGrupo = 0;
            grupo.querySelectorAll('.trilha-item').forEach(function (item) {
                var mesmaCidade = !cidade || item.getAttribute('data-cidade') === cidade;
                var mesmoNome = !nome || textoSimples(item.getAttribute('data-nome')).indexOf(nome) !== -1;
                var mostra = mesmaCidade && mesmoNome;
                item.classList.toggle('d-none', !mostra);
                if (mostra) {
                    noGrupo += 1;
                    visiveis += 1;
                }
            });
            grupo.classList.toggle('d-none', noGrupo === 0);
        });

        document.getElementById('trilha-vazia').classList.toggle('d-none', visiveis !== 0);
    }

    document.getElementById('filtro-cidade').addEventListener('change', filtrarTrilhas);
    document.getElementById('filtro-nome').addEventListener('input', filtrarTrilhas);
    filtrarTrilhas();

    document.querySelectorAll('.js-vincular-trilha').forEach(function (input) {
        input.addEventListener('change', function () {
            var marcada = input.checked;
            var item = input.closest('.trilha-item');
            input.disabled = true;
            item.classList.add('is-salvando');

            $.ajax({
                url: input.getAttribute('data-url'),
                method: 'POST',
                data: { trilha: input.value, vinculada: marcada ? 1 : 0 }
            }).done(function (resposta) {
                item.classList.toggle('is-vinculada', !!resposta.vinculada);
                var total = document.querySelectorAll('.js-vincular-trilha:checked').length;
                document.getElementById('trilhas-vinculadas').textContent = total;
                mostrarAviso(resposta.mensagem, true);
            }).fail(function (xhr) {
                input.checked = !marcada;
                var mensagem = xhr.responseJSON && xhr.responseJSON.mensagem
                    ? xhr.responseJSON.mensagem
                    : 'Não foi possível atualizar a trilha.';
                mostrarAviso(mensagem, false);
            }).always(function () {
                input.disabled = false;
                item.classList.remove('is-salvando');
            });
        });
    });
</script>
@endif
@endsection
