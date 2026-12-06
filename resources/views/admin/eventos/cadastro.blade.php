@extends('layouts.admin')
@section('pageTitle', ($evento ? 'Editar evento' : 'Novo evento') . ' | Trilhas em SC')

@section('content')
    <div class="block-header">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12">
                <h2>{{ $evento ? 'Editar evento' : 'Novo evento' }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item">Guias e Condutores</li>
                    <li class="breadcrumb-item">Eventos</li>
                    <li class="breadcrumb-item">{{ $evento ? 'Editar' : 'Cadastrar' }}</li>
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
                            <h2>{{ $evento ? $evento->nm_evento_eve : 'Cadastro de eventos' }}</h2>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 d-flex justify-content-md-end">
                            <a href="{{ url('guia-e-condutores/privado/eventos') }}" class="btn btn-primary"><i class="fa fa-tags"></i> Meus eventos</a>
                        </div> 
                    </div>
                </div>
                
                <div class="body no-padding-top pt-0">
                    @include('layouts.mensagens')
                    @if($evento)
                        <form action="{{ url('guia-e-condutores/privado/evento/update') }}" enctype="multipart/form-data" method="post" id="form-guia">
                        <input type="hidden" name="id_evento_eve" value="{{ $evento->id_evento_eve }}"/>
                    @else
                        <form action="{{ url('guia-e-condutores/privado/evento/cadastrar') }}" enctype="multipart/form-data" method="post" id="form-guia">
                    @endif
                        @csrf
                        <div class="row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="nome">Nome do Evento</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="nm_evento_eve" id="nm_evento_eve" value="{{ ($evento) ? $evento->nm_evento_eve : old('nm_evento_eve') }}" class="form-control" placeholder="Nome do evento. Ex.: Trilha do Cambierela" required>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="cidade_origem">Cidade de Origem</label><span class="text-info"> Somente eventos em Santa Catarina</span><span class="text-danger"> Obrigatório</span>
                                    <select name="cd_cidade_cde" id="cd_cidade_cde" class="form-control select2" data-parsley-errors-container="#error-cidade-origem" required>
                                        <option value="">Selecione uma cidade</option>
                                        @foreach($cidades as $cidade)
                                            <option value="{{ $cidade->cd_cidade_cde }}" {{ ($evento and $evento->cd_cidade_cde == $cidade->cd_cidade_cde) ? 'selected' : '' }}>{{ $cidade->nm_cidade_cde }}</option>
                                        @endforeach
                                    </select>
                                    <span id="error-cidade-origem"></span>
                                </div>

                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="dt_realizacao_eve">Data de Realização</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="dt_realizacao_eve" id="dt_realizacao_eve" value="{{ ($evento) ? \Carbon\Carbon::parse($evento->dt_realizacao_eve)->format('d/m/Y') : old('dt_realizacao_eve') }}" placeholder="DD/MM/AAAA" class="form-control data" >
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="hora_inicio_eve">Horário de Início</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="hora_inicio_eve" id="hora_inicio_eve" value="{{ ($evento) ? $evento->hora_inicio_eve : old('hora_inicio_eve') }}" placeholder="00:00" class="form-control hora" >
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="dt_termino_eve">Data de Término</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="dt_termino_eve" id="dt_termino_eve" value="{{ ($evento) ? \Carbon\Carbon::parse($evento->dt_termino_eve)->format('d/m/Y') : old('dt_termino_eve') }}" placeholder="DD/MM/AAAA" class="form-control data" >
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="hora_fim_eve">Horário de Término</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="hora_fim_eve" id="hora_fim_eve" value="{{ ($evento) ? $evento->hora_fim_eve : old('hora_fim_eve') }}" placeholder="00:00" class="form-control hora" >
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="valor_eve">Valor</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="valor_eve" id="valor_eve" value="{{ ($evento) ? $evento->valor_eve : old('valor_eve') }}" placeholder="0.00" class="form-control" >
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="ds_fone_contato_eve">Contato</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="ds_fone_contato_eve" id="ds_fone_contato_eve" value="{{ ($evento) ? $evento->ds_fone_contato_eve : old('ds_fone_contato_eve') }}" placeholder="(99) 99999-9999" class="form-control phone" >
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="total_participantes_eve">Máximo de vagas</label><span class="text-primary"> Opcional</span>
                                    <small class="text-muted d-block mb-1">A vaga só é ocupada quando o pagamento é confirmado. Em branco, o evento fica sem limite.</small>
                                    <input type="text" name="total_participantes_eve" id="total_participantes_eve" value="{{ ($evento) ? $evento->total_participantes_eve : old('total_participantes_eve') }}" placeholder="" class="form-control" >
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="fl_privado_eve">Visibilidade</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="fl_privado_eve" id="fl_privado_eve" value="1" {{ ($evento and $evento->fl_privado_eve) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="fl_privado_eve">Evento privado</label>
                                    </div>
                                    <small class="form-text text-muted">Se marcado, o evento não será exibido publicamente</small>
                                </div>
                            </div>
                            @if($evento)
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="fl_cancelado_eve">Cancelamento</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="fl_cancelado_eve" id="fl_cancelado_eve" value="1" {{ $evento->fl_cancelado_eve ? 'checked' : '' }}>
                                        <label class="form-check-label" for="fl_cancelado_eve">Evento cancelado</label>
                                    </div>
                                    <small class="form-text text-muted">Se marcado, o evento deixa de entrar nas estatísticas</small>
                                </div>
                            </div>
                            @endif
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="id_trilha_tri">Trilha Vinculada</label><span class="text-primary"> Opcional</span>
                                    <select name="id_trilha_tri" id="id_trilha_tri" class="form-control select2">
                                        <option value="">Nenhuma trilha vinculada</option>
                                        @foreach($trilhas as $trilha)
                                            <option value="{{ $trilha->id_trilha_tri }}" {{ ($evento and $evento->id_trilha_tri == $trilha->id_trilha_tri) ? 'selected' : '' }}>{{ $trilha->nm_trilha_tri }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Vincule uma trilha cadastrada a este evento</small>
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="descricao-evento">Descrição do Evento</label><span class="text-danger"> Obrigatório</span>
                                    <textarea name="descricao" id="descricao-evento" rows="10" data-parsley-minlength="100" required>{{ ($evento) ? $evento->descricao : old('descricao') }}</textarea>
                                    <small class="form-text text-muted">Pelo menos 100 caracteres. Use negrito, listas e links quando ajudar a explicar o passeio.</small>
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label class="mb-0" for="img_instagram">Faça aqui o upload da imagem de divulgação no Instagram</label> <span class="text-danger">Obrigatório</span>
                                    <p class="mt-0 mb-0 text-info">Imagem em formato vertical, para ser postada nos storys do Instagram</p>
                                    <input name="img_instagram" type="file" id="img_instagram"  data-default-file="{{  ($evento and $evento->ds_imagem_vertical_eve) ? asset('img/eventos/'.$evento->ds_imagem_vertical_eve) : asset('img/eventos/evento_story.png') }}">
                                    <input name="img_deletada_instagram" id="img_deletada_instagram" type="hidden" value='false' >
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label class="mb-0" for="img_evento">Faça aqui o upload da imagem de divulgação do evento</label> <span class="text-danger">Obrigatório</span>
                                    <p class="mt-0 mb-0 text-info">Imagem em formato horizontal, para ser postada na página do evento.</p>
                                    <input name="img_evento" type="file" id="img_evento"  data-default-file="{{  ($evento and $evento->ds_imagem_horizontal_eve)? asset('img/eventos/'.$evento->ds_imagem_horizontal_eve) : asset('img/eventos/fundo_evento.jpg') }}">
                                    <input name="img_deletada_evento" id="img_deletada_evento" type="hidden" value='false' >
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label class="mb-0" for="img_grupo">Faça aqui o upload da imagem do grupo</label> <span class="text-primary">Opcional</span>
                                    <p class="mt-0 mb-0 text-info">Foto com todas as pessoas que fizeram a trilha. Ela aparece na página de trilhas realizadas.</p>
                                    <input name="img_grupo" type="file" id="img_grupo" accept="image/*" @if($evento and $evento->ds_imagem_grupo_eve) data-default-file="{{ asset('img/eventos/'.$evento->ds_imagem_grupo_eve) }}" @endif>
                                    <input name="img_deletada_grupo" id="img_deletada_grupo" type="hidden" value="false">
                                </div>
                            </div>
                        </div>
                        <div style="text-align: center; margin-top:15px; ">
                            <a href="{{ url('guia-e-condutores/privado/eventos') }}" class="btn btn-danger"><i class="fa fa-times"></i> Cancelar</a>
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script src="{{ asset('js/jquery.maskMoney.js') }}"></script>
<script>
    $(function() {
        if (window.CKEDITOR) {
            CKEDITOR.replace('descricao-evento', {
                height: 320,
                language: 'pt-br',
                versionCheck: false,
                removePlugins: 'elementspath',
                allowedContent: true,
                contentsCss: [
                    'https://fonts.googleapis.com/css?family=Montserrat:400,500,700,200',
                    'https://cdn.ckeditor.com/4.22.1/standard/contents.css',
                    "{{ asset('css/evento-descricao-editor.css') }}?v={{ filemtime(public_path('css/evento-descricao-editor.css')) }}"
                ],
                filebrowserImageUploadUrl: "{{ route('evento.descricao.imagem') }}?_token={{ csrf_token() }}",
                filebrowserUploadMethod: 'form',
                toolbar: [
                    { name: 'styles', items: ['Format'] },
                    { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'RemoveFormat'] },
                    { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
                    { name: 'links', items: ['Link', 'Unlink'] },
                    { name: 'insert', items: ['Image'] },
                    { name: 'clipboard', items: ['Undo', 'Redo'] }
                ],
                format_tags: 'p;h2;h3',
                enterMode: CKEDITOR.ENTER_P,
                shiftEnterMode: CKEDITOR.ENTER_BR
            });
        }

        $('#form-guia').on('submit', function (event) {
            if (window.CKEDITOR && CKEDITOR.instances['descricao-evento']) {
                CKEDITOR.instances['descricao-evento'].updateElement();
            }
            var texto = $('<div>').html($('#descricao-evento').val() || '').text().replace(/\s+/g, ' ').trim();
            if (texto.length < 100) {
                event.preventDefault();
                window.alert('A descrição precisa ter pelo menos 100 caracteres.');
            }
        });

        $('#form-guia').parsley();

        $('.phone').mask('(99) 99999-9999');
        $('.hora').mask('99:99');
        $('.data').mask('99/99/9999');
        $('#valor_eve').maskMoney({thousands:'', decimal:'.'});

        var drEvent = $('#img_instagram').dropify();

        drEvent.on('dropify.afterClear', function(event, element) {
            $('#img_deletada_instagram').val(true);
        });

        var drEvent = $('#img_evento').dropify();

        drEvent.on('dropify.afterClear', function(event, element) {
            $('#img_deletada_evento').val(true);
        });

        var drGrupo = $('#img_grupo').dropify();

        drGrupo.on('dropify.afterClear', function(event, element) {
            $('#img_deletada_grupo').val(true);
        });
    });
</script>
@endsection