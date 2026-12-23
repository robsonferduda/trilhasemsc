@extends('layouts.admin')
@section('content')
    <div class="block-header">
        <div class="row">
            <div class="col-lg-5 col-md-8 col-sm-12">
                <h2>Trilheiros</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa fa-map"></i> Trilheiros</li>
                    <li class="breadcrumb-item">Atualizar Cadastro</li>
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
                            <h2>Dados do Trilheiro</h2>
                        </div>
                    </div>
                </div>
               
                <div class="body">
                    @include('layouts.mensagens')
                    <form action="{{ url('trilheiro/privado/atualizar-cadastro') }}" enctype="multipart/form-data" method="post" id="form-trilheiro">
                        @csrf
                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="nome">Nome</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="nome" id="nome" value="{{ $trilheiro->nm_trilheiro_tri }}" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="email">E-mail</label>
                                    <input type="text" name="email" id="email" value="{{ $usuario->email }}" class="form-control" required readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label for="email">Sexo</label><span class="text-danger"> Obrigatório</span>
                                    <select name="sexo" id="sexo" class="form-control select2" data-parsley-errors-container="#error-sexo" required>
                                        <option value="">Selecione uma opção</option>
                                        <option value="F" {!! $trilheiro->cd_sexo_sex == 'F' ? 'selected' : '' !!}>Feminino</option>
                                        <option value="M" {!! $trilheiro->cd_sexo_sex == 'M' ? 'selected' : '' !!}>Masculino</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label for="estado_origem">Estado de Origem</label><span class="text-danger"> Obrigatório</span>
                                    <select name="estado_origem" id="estado_origem" class="form-control select2" data-parsley-errors-container="#error-estado-origem" required>
                                        <option value="">Selecione um estado</option>
                                        @foreach($estados as $estado)
                                            <option {!! $trilheiro->cd_estado_est == $estado->cd_estado_est ? 'selected' : '' !!}  value="{{ $estado->cd_estado_est }}">{{ $estado->nm_estado_est }}</option>
                                        @endforeach
                                    </select>
                                    <span id="error-estado-origem"></span>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label for="cidade_origem">Cidade de Origem</label><span class="text-danger"> Obrigatório</span>
                                    <select name="cidade_origem" id="cidade_origem" class="form-control select2" data-parsley-errors-container="#error-cidade-origem" required>
                                        <option value="">Selecione uma cidade</option>
                                        @foreach($cidades as $cidade)
                                            <option {!! $trilheiro->cd_cidade_tri == $cidade->cd_cidade_cde ? 'selected' : '' !!}  value="{{ $cidade->cd_cidade_cde }}">{{ $cidade->nm_cidade_cde }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="cidade_selecionada" id="cidade_selecionada" value="{{ ($trilheiro and $trilheiro->cd_cidade_tri) ? $trilheiro->cd_cidade_tri : '' }}"/>
                                    <span id="error-cidade-origem"></span>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label for="dt_nascimento">Data de Nascimento</label><span class="text-danger"> Obrigatório</span>
                                    <input type="text" name="dt_nascimento" id="dt_nascimento" value="{{ ($trilheiro && $trilheiro->dt_nascimento) ? \Carbon\Carbon::parse($trilheiro->dt_nascimento)->format('d/m/Y') : old('dt_nascimento') }}" class="form-control data" placeholder="__/__/____" required>
                                </div>
                            </div>                            
                        </div>
                        <div class="row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="biografia">Objetivos e Interesses</label><span class="text-info"> Opcional</span>
                                    <textarea name="objetivos" id="objetivos" rows="5" style="width: 100%;" data-parsley-minlength="20">{{ ($trilheiro) ? $trilheiro->ds_objetivos_tri : old('objetivos') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <input type="hidden" id="cropped-image" name="cropped_image" />
                                    <label>Foto de Perfil</label><span class="text-info"> Preferencialmente quadrada</span>

                                    <!-- Área de upload (visível quando não há recorte em andamento) -->
                                    <div id="upload-area" style="border: 2px dashed #ccc; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; background: #fafafa; position: relative;">
                                        <img id="foto-preview"
                                            src="{{ $trilheiro->nm_path_foto_tri ? asset('img/trilheiros/'.$trilheiro->nm_path_foto_tri).'?v='.(@filemtime(public_path('img/trilheiros/'.$trilheiro->nm_path_foto_tri)) ?: time()) : asset('img/trilheiros/default.png') }}"
                                            style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto 12px;">
                                        <p class="mb-1" style="color: #555;"><i class="fa fa-camera"></i> Toque ou clique para selecionar uma foto</p>
                                        <p class="text-muted" style="font-size: 12px;">JPG, PNG — máx. 5 MB</p>
                                        <input name="imagem" type="file" id="input-imagem" accept="image/*" style="position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;">
                                    </div>

                                    <!-- Cropper inline (oculto por padrão) -->
                                    <div id="cropper-container" style="display: none; margin-top: 12px;">
                                        <div style="max-height: 400px; overflow: hidden; background: #000; border-radius: 8px;">
                                            <img id="image-to-crop" src="" style="max-width: 100%; display: block;">
                                        </div>
                                        <div class="mt-2 d-flex gap-2" style="gap: 8px;">
                                            <button type="button" class="btn btn-success btn-sm" id="btn-confirmar-recorte">
                                                <i class="fa fa-check"></i> Confirmar recorte
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm" id="btn-cancelar-recorte">
                                                <i class="fa fa-times"></i> Cancelar
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mt-2" id="btn-remover-foto" style="{{ $trilheiro->nm_path_foto_tri ? '' : 'display:none;' }}">
                                        <button type="button" class="btn btn-sm btn-outline-danger" id="remover-foto">
                                            <i class="fa fa-trash"></i> Remover foto atual
                                        </button>
                                    </div>
                                    <input name="imagem_deletada" id="imagem_deletada" type="hidden" value="false">
                                </div>
                            </div>
                        </div>
                        <div style="text-align: center; margin-top:15px; ">
                            <button type="submit" id="btn-salvar" class="btn btn-success"><i class="fa fa-save"></i> Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay de carregamento -->
    <div id="loading-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; flex-direction:column; align-items:center; justify-content:center; gap:16px;">
        <div style="width:56px; height:56px; border:5px solid rgba(255,255,255,0.3); border-top-color:#fff; border-radius:50%; animation:spin 0.8s linear infinite;"></div>
        <span style="color:#fff; font-size:1rem; font-weight:500;">Salvando seus dados...</span>
    </div>
    <style>
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>

@endsection
@section('script')
    <script>
        $(function() {

            var host = $('meta[name="base-url"]').attr('content') || '{{ url('/') }}';

            $('#form-trilheiro').parsley();

            // Exibe loading ao submeter o formulário
            $('#form-trilheiro').on('submit', function() {
                if ($(this).parsley().isValid()) {
                    $('#loading-overlay').css('display', 'flex');
                    $('#btn-salvar').prop('disabled', true);
                }
            });

            $('.phone').mask('(99) 999-999999');
            $('.data').mask('99/99/9999');

            var cropper = null;
            var imageToCrop = document.getElementById('image-to-crop');

            function abrirCropper(dataUrl) {
                // Destrói instância anterior se existir
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                imageToCrop.src = dataUrl;
                $('#cropper-container').show();
                $('#upload-area').hide();
                $('#btn-remover-foto').hide();

                // Pequeno delay para garantir que a imagem carregou no DOM
                setTimeout(function() {
                    cropper = new Cropper(imageToCrop, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 0.9,
                        responsive: true,
                        movable: true,
                        zoomable: true,
                    });
                }, 100);
            }

            function fecharCropper() {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                $('#cropper-container').hide();
                $('#upload-area').show();
            }

            // Selecionar foto
            $('#input-imagem').on('change', function() {
                var file = this.files[0];
                if (!file) return;

                if (file.size > 5 * 1024 * 1024) {
                    alert('A imagem deve ter no máximo 5 MB.');
                    this.value = '';
                    return;
                }

                var reader = new FileReader();
                reader.onload = function(e) {
                    abrirCropper(e.target.result);
                };
                reader.readAsDataURL(file);
            });

            // Confirmar recorte
            $('#btn-confirmar-recorte').on('click', function() {
                if (!cropper) return;

                try {
                    var canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
                    var croppedDataUrl = canvas.toDataURL('image/jpeg', 0.9);

                    // Atualiza preview circular
                    $('#foto-preview').attr('src', croppedDataUrl);

                    // Armazena para envio com o formulário
                    $('#cropped-image').val(croppedDataUrl);
                    $('#imagem_deletada').val('false');

                    fecharCropper();
                    $('#btn-remover-foto').show();
                } catch (e) {
                    alert('Erro ao recortar a imagem. Tente novamente.');
                    console.error(e);
                }
            });

            // Cancelar recorte
            $('#btn-cancelar-recorte').on('click', function() {
                fecharCropper();
                $('#input-imagem').val('');
                // Mostra botão remover só se há foto existente confirmada
                if ($('#cropped-image').val() || '{{ $trilheiro->nm_path_foto_tri }}') {
                    $('#btn-remover-foto').show();
                }
            });

            // Remover foto
            $('#remover-foto').on('click', function() {
                $('#foto-preview').attr('src', '{{ asset("img/trilheiros/default.png") }}');
                $('#cropped-image').val('');
                $('#input-imagem').val('');
                $('#imagem_deletada').val('true');
                $('#btn-remover-foto').hide();
            });

            // Cidades por estado
            $(document).ready(function(){
                $("#estado_origem").trigger('change');
            });

            $(document).on('change', '#estado_origem', function() {
                var estado = $(this).val();
                var cidade_selecionada = $("#cidade_selecionada").val();

                $('#cidade_origem').find('option').remove().end();

                if ($(this).val() == '') {
                    $('#cidade_origem').attr('disabled', true);
                    $('#cidade_origem').append('<option value="">Selecione</option>').val('');
                    $('#cidade_origem').trigger('change.select2');
                    return;
                }

                $('#cidade_origem').append('<option value="">Carregando...</option>').val('');
                $('#cidade_origem').trigger('change.select2');

                $.ajax({
                    url: host+'/estado/'+estado+'/cidades',
                    type: 'POST',
                    data: {
                        "_token": $('meta[name="csrf-token"]').attr('content'),
                        "estado": $(this).val(),
                    },
                    success: function(data) {
                        $('#cidade_origem').attr('disabled', false);
                        $('#cidade_origem').find('option').remove().end();
                        $('#cidade_origem').append('<option value="" selected>Selecione uma cidade</option>').val('');

                        data.forEach(function(element) {
                            let option = new Option(element.nm_cidade_cde, element.cd_cidade_cde);
                            $('#cidade_origem').append(option);
                            if (cidade_selecionada == element.cd_cidade_cde)
                                $('#cidade_origem').val(cidade_selecionada);
                        });
                        $('#cidade_origem').trigger('change.select2');
                    },
                    error: function() {
                        $('#cidade_origem').attr('disabled', false);
                        $('#cidade_origem').find('option').remove().end();
                        $('#cidade_origem').append('<option value="">Selecione uma cidade</option>').val('');
                        $('#cidade_origem').trigger('change.select2');
                        alert('Erro ao carregar cidades. Tente novamente.');
                    }
                });
            });
        });
    </script>
@endsection