@extends(request()->is('admin/*') || request()->is('guia-e-condutores/privado/*') ? 'layouts.admin' : 'layouts.template')
@section('pageTitle', request()->is('admin/*') ? 'Eventos | Trilhas em SC' : 'Meus eventos | Trilhas em SC')

@section('content')
    <div class="block-header">
        <div class="row">
            <div class="col-lg-5 col-md-8 col-sm-12">
                <h2>Guias e Condutores</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa fa-id-card"></i> Guias e Condutores</li>
                    <li class="breadcrumb-item">Eventos</li>
                    <li class="breadcrumb-item">Meus Eventos</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12">
            <div class="card planned_task">
                <div class="header no-padding-bottom">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <h2><i class="fa fa-tags"></i> Meus Eventos</h2>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <a href="{{ url('guia-e-condutores/privado/evento/novo') }}" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Novo Evento</a>
                        </div> 
                    </div>
                </div>
                
                <div class="body mt-0 pt-0">
                    @include('layouts.mensagens')

                    @isset($filtros)
                        <form method="get" action="{{ url('guia-e-condutores/privado/eventos') }}" class="row align-items-end mb-3 pa-filtro-eventos">
                            <div class="col-12 col-md-3 mb-2">
                                <label for="q" class="mb-1">Nome</label>
                                <input type="text" name="q" id="q" value="{{ $filtros['q'] }}" class="form-control" placeholder="Nome do evento">
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label for="quando" class="mb-1">Data</label>
                                <select name="quando" id="quando" class="form-control">
                                    <option value="todos" {{ $filtros['quando'] === 'todos' ? 'selected' : '' }}>Qualquer data</option>
                                    <option value="proximos" {{ $filtros['quando'] === 'proximos' ? 'selected' : '' }}>Próximos</option>
                                    <option value="realizados" {{ $filtros['quando'] === 'realizados' ? 'selected' : '' }}>Já realizados</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label for="situacao" class="mb-1">Situação</label>
                                <select name="situacao" id="situacao" class="form-control">
                                    <option value="ativos" {{ $filtros['situacao'] === 'ativos' ? 'selected' : '' }}>Não cancelados</option>
                                    <option value="cancelados" {{ $filtros['situacao'] === 'cancelados' ? 'selected' : '' }}>Somente cancelados</option>
                                    <option value="todos" {{ $filtros['situacao'] === 'todos' ? 'selected' : '' }}>Todos</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filtrar</button>
                                    @if($filtros['q'] !== '' || $filtros['quando'] !== 'todos' || $filtros['situacao'] !== 'ativos')
                                        <a href="{{ url('guia-e-condutores/privado/eventos') }}" class="btn btn-outline-secondary">Limpar</a>
                                    @endif
                                </div>
                            </div>
                        </form>
                        <p class="text-muted mb-3">{{ $eventos->count() }} {{ $eventos->count() === 1 ? 'evento' : 'eventos' }}</p>
                    @endisset

                    @forelse($eventos as $key => $evento)
                        <div class="card rounded shadow">
                            <div class="body">
                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="title">@if($evento->urlTrilhaVinculada())<a href="{{ $evento->urlTrilhaVinculada() }}" target="_blank" rel="noopener">{{ $evento->nm_evento_eve }}</a>@else{{ $evento->nm_evento_eve }}@endif @if($evento->fl_cancelado_eve)<span class="badge badge-danger">Cancelado</span>@elseif($evento->fl_ativo_eve && $evento->fl_privado_eve)<span class="badge badge-secondary">Privado</span>@elseif($evento->fl_ativo_eve)<span class="badge badge-success">No ar</span>@else<span class="badge badge-secondary">Não publicado</span>@endif <small class="float-right text-muted">{{ \Carbon\Carbon::parse($evento->hora_inicio_eve)->format('H:i') }} - {{ \Carbon\Carbon::parse($evento->hora_fim_eve )->format('H:i') }} </small></h6>
                                    </div>
                                    <div class="col-12">
                                        @if(trim(Auth::user()->id_role) == 'ADMIN')
                                        <p class="mb-1"><strong>Guia</strong>: {{ $evento->guia->nm_guia_gui ?? '—' }}</p>
                                        @endif
                                        <p class="mb-1"><strong>Local</strong>: {{ optional($evento->local)->nm_cidade_cde }}</p>
                                        @include('eventos.partes.percurso', ['evento' => $evento, 'classe' => 'text-muted mb-1'])
                                        <p class="mb-1"><strong>Data</strong>: {{ \Carbon\Carbon::parse($evento->dt_realizacao_eve)->format('d/m/Y') }}</p>
                                        <p class="mb-1"><strong>Valor</strong>: {{ ($evento->valor_eve) ? "R$ ".$evento->valor_eve : 'Gratuita' }}</p>
                                        <p class="mb-1">
                                            <strong>Vagas</strong>:
                                            <span class="badge badge-success">{{ $evento->vagasOcupadas() }}@if($evento->limiteVagas()) / {{ $evento->limiteVagas() }}@endif</span>
                                            &nbsp;|&nbsp;
                                            <strong>Interessados</strong>:
                                            <span class="badge badge-warning">{{ $evento->inscricoesCarregadas()->where('st_inscricao_evt', \App\EventoTrilheiro::INTERESSADO)->count() }}</span>
                                            &nbsp;|&nbsp;
                                            <strong>Aguardando pagamento</strong>:
                                            <span class="badge badge-info">{{ $evento->inscricoesCarregadas()->where('st_inscricao_evt', \App\EventoTrilheiro::ACEITO)->count() }}</span>
                                            &nbsp;|&nbsp;
                                            <strong>Vezes oferecido</strong>: 
                                            <span class="badge badge-success">{{ $evento->vezes_oferecido ?? 1 }}x</span>
                                            &nbsp;|&nbsp;
                                            <strong>Visualizações</strong>: 
                                            <span class="badge badge-warning badge-visualizacoes" style="cursor:pointer;" data-id="{{ $evento->id_evento_eve }}" data-nome="{{ $evento->nm_evento_eve }}">{{ $evento->visualizacoes_count ?? 0 }}</span>
                                            &nbsp;|&nbsp;
                                            <strong>Resultado</strong>:
                                            <span class="badge {{ $evento->resumoFinanceiro()['sobra'] < 0 ? 'badge-danger' : 'badge-success' }}">{{ \App\EventoGasto::reais($evento->resumoFinanceiro()['sobra']) }}</span>
                                        </p>
                                        <div class="d-flex flex-wrap gap-2 mt-3">
                                            @include('eventos.partes.publicar', ['evento' => $evento])
                                            <a href="{{ url('guia-e-condutores/privado/eventos/participantes', $evento->id_evento_eve) }}" class="btn btn-outline-danger btn-sm"><i class="fa fa-users"></i> Participantes</a>
                                            <a href="{{ url('guia-e-condutores/privado/eventos/gastos', $evento->id_evento_eve) }}" class="btn btn-outline-success btn-sm"><i class="fa fa-money"></i> Gastos</a>
                                            <a href="{{ url('eventos/' . ($evento->slug_eve ?: $evento->id_evento_eve)) }}" class="btn btn-outline-info btn-sm"><i class="fa fa-eye"></i> Ver</a>
                                            <a href="{{ url('guia-e-condutores/privado/evento/editar', $evento->id_evento_eve) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i> Editar</a>
                                            <form id="form-clonar-{{ $evento->id_evento_eve }}" action="{{ route('evento.clonar', $evento->id_evento_eve) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="button" class="btn btn-outline-success btn-sm btn-clonar" data-evento-id="{{ $evento->id_evento_eve }}" data-evento-nome="{{ $evento->nm_evento_eve }}" title="Clonar este evento">
                                                    <i class="fa fa-copy"></i> Clonar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card rounded shadow">
                            <div class="body">
                                <div class="row">
                                    <div class="col-12">
                                        @isset($filtros)
                                            <h6>Nenhum evento encontrado</h6>
                                            <p class="mb-1">Não há eventos com os filtros atuais. Os cancelados ficam de fora até a situação incluir essa opção.</p>
                                        @else
                                            <h6>Nenhum evento cadastrado</h6>
                                            <p class="mb-1">Cadastre novos eventos na opção <a href="{{ url('guia-e-condutores/privado/evento/novo') }}"><strong>Novo Evento</strong></a> e torne-se visível para quem procura aventura</p>
                                        @endisset
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforelse 
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalVisualizacoes" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-eye"></i> Visualizações por dia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" id="modal-evento-nome"></p>
                    <div id="modal-visualizacoes-body">
                        <div class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(function() {
            $(document).on('click', '.badge-visualizacoes', function () {
                var id   = $(this).data('id');
                var nome = $(this).data('nome');
                $('#modal-evento-nome').text(nome);
                $('#modal-visualizacoes-body').html('<div class="text-center py-4"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');
                $('#modalVisualizacoes').modal('show');

                $.getJSON('{{ url("admin/eventos") }}/' + id + '/visualizacoes', function (dados) {
                    if (!dados.length) {
                        $('#modal-visualizacoes-body').html('<p class="text-muted text-center">Nenhuma visualização registrada.</p>');
                        return;
                    }
                    var html = '<table class="table table-sm table-hover mb-0">';
                    html += '<thead><tr><th>Data</th><th class="text-right">Visualizações</th></tr></thead><tbody>';
                    dados.forEach(function (row) {
                        var partes = row.dia.split('-');
                        var dataFmt = partes[2] + '/' + partes[1] + '/' + partes[0];
                        html += '<tr><td>' + dataFmt + '</td><td class="text-right"><span class="badge badge-warning">' + row.total + '</span></td></tr>';
                    });
                    html += '</tbody></table>';
                    $('#modal-visualizacoes-body').html(html);
                });
            });
        });
        
        // SweetAlert para clonar eventos
        $('.btn-clonar').on('click', function(e) {
            e.preventDefault();
            const eventoId = $(this).data('evento-id');
            const eventoNome = $(this).data('evento-nome');
            
            Swal.fire({
                title: 'Clonar Evento',
                html: `Deseja realmente clonar o evento:<br><strong>"${eventoNome}"</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-copy"></i> Sim, clonar!',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#form-clonar-' + eventoId).submit();
                }
            });
        });
    </script>
@endsection