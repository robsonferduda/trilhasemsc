<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::get('/', 'HomeController@index')->name('index');
Route::get('ig', 'InstagramBioController@redirect')->name('instagram.bio');
Route::get('home', 'HomeController@index')->name('home');
Route::get('novo', 'HomeController@novo')->name('novo');
Route::get('perfil/{id}', 'HomeController@perfil')->name('perfil');

Route::get('camping', 'HomeController@camping');
Route::get('campings', 'CampingController@campings');
Route::get('{cidade}/camping/{nivel}/{url}', 'CampingController@detalhes');

Route::get('aventuras/peru-2026/hospedagem', 'AventuraController@peruHospedagem')->name('aventura.peru.hospedagem');
Route::get('aventuras/peru-2026', 'AventuraController@peru');

//Route::get('laguna/campings/selvagem/camping-mirante-anita-garibaldi', 'CampingController@anitaGaribaldi');
//Route::get('bom-jardim-da-serra/campings/selvagem/camping-pico-do-rinoceronte', 'CampingController@picoRinoceronte');
//Route::get('grao-para/campings/estruturado/camping-mirante','CampingController@campingMirante');
//Route::get('garuva/campings/selvagem/camping-monte-crista', 'CampingController@monteCrista');
//Route::get('rancho-queimado/campings/estruturado/camping-mirante-do-alto-da-boa-vista','CampingController@altoBoaVista');

Route::get('rastreio/mostra-dados', 'PublicidadeController@localizacao');
Route::get('rastreio/{codigo}', 'QRCodeController@rastreio');
Route::get('rastreio/publicidade/{codigo}', 'PublicidadeController@rastreio');

Route::get('login/{provider}', 'Auth\LoginController@redirectToProvider')->name('social.redirect');
Route::get('login/{provider}/callback', 'Auth\LoginController@handleProviderCallback')->name('social.callback');

// Newsletter - Descadastro
Route::get('newsletter/descadastrar/{trilheiro}/{token}', 'NewsletterController@showUnsubscribe')->name('newsletter.show-unsubscribe');
Route::post('newsletter/descadastrar/{trilheiro}/{token}', 'NewsletterController@unsubscribe')->name('newsletter.unsubscribe');
Route::get('newsletter/reinscrever/{trilheiro}/{token}', 'NewsletterController@resubscribe')->name('newsletter.resubscribe');

Route::post('comentario/novo', 'ComentarioController@store');

Route::post('estado/{estado}/cidades', 'HomeController@getCidades');

Route::get('mapa', 'TrilhaController@mapa')->name('mapa');
Route::get('radar', 'RadarController@index')->name('radar');
Route::get('retrospectiva/{token}', 'RetrospectivaPublicaController@show')
    ->where('token', '[A-Za-z0-9]{20,64}')
    ->name('retrospectiva.publica');
Route::get('retrospectiva/{token}/imagem/{slide}', 'RetrospectivaPublicaController@imagem')
    ->where(['token' => '[A-Za-z0-9]{20,64}', 'slide' => 'capa|numeros|percurso|guia|fim|trilha-[0-9]+'])
    ->name('retrospectiva.publica.imagem');
Route::get('trilhas/brasil', 'TrilhaController@brasil');
Route::get('trilhas/regioes', 'TrilhaController@regioes');
Route::get('trilha/add-tags', 'TrilhaController@addTags');
Route::get('trilhas', 'TrilhaController@searchTrilhas');
Route::get('{cidade}/trilhas', 'TrilhaController@searchTrilhasCidade');
Route::get('trilhas/{nivel}', 'TrilhaController@searchTrilhasNivel');
Route::get('{cidade}/trilhas/{nivel}', 'TrilhaController@searchTrilhasCidadeNivel');
Route::get('{cidade}/trilhas/{nivel}/{trilha}', 'TrilhaController@searchTrilha');
Route::get('trilhas/tag/{tag}', 'TrilhaController@searchTrilhasTag');
Route::get('trilhas-em-{cidade}', 'TrilhaController@searchTrilhasCidadeDetalhes');

Route::get('eventos', 'EventoController@index');
// Nova rota com slug (aceita tanto slug quanto ID)
Route::get('eventos/{slugOrId}', 'EventoController@detalhes')
    ->where('slugOrId', '[a-zA-Z0-9\-]+')
    ->name('evento.detalhes');
// Rota antiga mantida para compatibilidade
Route::get('eventos/detalhes/{id}', 'EventoController@detalhes')->where('id', '[0-9]+');
Route::get('eventos/confirmacao/{id}', 'EventoController@confirmacao');
Route::post('eventos/confirmacao/{id}/reenviar-email', 'EventoController@reenviarEmailInscricao');
Route::get('eventos/cancelamento/{id}', 'EventoController@confirmacaoCancelamento');

Route::get('guia/{id}/ativar', 'GuiaController@ativar');
Route::get('guia/{id}/recusar', 'GuiaController@recusar');
Route::get('guia/trilhas-realizadas/{identificador}', 'GuiaController@trilhasRealizadas');
Route::get('guia/perfil/interacao/{tipo}/{id}', 'GuiaController@registrarInteracao');
Route::get('guia/perfil/{id}', 'GuiaController@perfil');
Route::get('guia/perfil/estatistica/{tipo}/{id}', 'GuiaController@estatisticas');
Route::match(['GET', 'POST'],'guias-e-condutores', 'GuiaController@index');
Route::match(['GET', 'POST'],'guias-e-condutores/cadastro', 'GuiaController@cadastro');

Route::get('guia-de-dificuldade-em-trilhas', 'DificuldadeController@index');
Route::get('guia-de-dificuldade-em-trilhas/abnt', 'DificuldadeController@abnt');
Route::get('guia-de-dificuldade-em-trilhas/femerj', 'DificuldadeController@femerj');

Route::get('galerias', 'GaleriaController@index');
Route::get('galerias/{nome}', 'GaleriaController@buscar');
Route::get('contato', 'HomeController@contato');

Route::get('guia', 'HomeController@guia');
Route::get('sobre-nos', 'HomeController@sobre');

Route::get('grupos', 'GrupoController@index');

Route::get('nacional/{regiao}/estado/{estado}/{trilha}', 'NacionalController@trilha');

Route::get('praias-de-floripa-vistas-de-cima', 'PraiaController@serie')->name('praias.serie');
Route::get('praias-de-floripa-vistas-de-cima/{slug}', 'PraiaController@seriePraia')
    ->where('slug', '[a-z0-9\-]+')
    ->name('praias.serie.praia');
Route::get('praias', 'PraiaController@index');
Route::get('praias/florianopolis', 'PraiaController@index');
Route::get('praias/florianopolis/sul', 'PraiaController@index');
Route::get('praias/florianopolis/sul/{nome}', 'PraiaController@getPraia');

Route::get('trilhas/florianopolis/regioes/leste', 'TrilhaController@trilhasLeste');
Route::get('trilhas/florianopolis/regioes/norte', 'TrilhaController@trilhasNorte');
Route::get('trilhas/florianopolis/regioes/sul', 'TrilhaController@trilhasSul');
Route::get('trilhas/santa-catarina/regioes','TrilhaController@regioesSC');
Route::get('trilhas/santa-catarina/regioes/serra-catarinense','TrilhaController@serraCatarinense');

Route::get('trilhas/brasil/regioes/nordeste/chapada', 'TrilhaController@chapada');

Route::get('unidades-de-conservacao', 'UCController@index');
Route::get('unidades-de-conservacao/detalhes/{id}', 'UCController@detalhes');

Route::get('sitemap', 'SiteMapController@gerar');
Route::get('sitemap/visualizar/{tipo}', 'SiteMapController@visualizar');
Route::get('sitemap/visualizar/{tipo}', 'SiteMapController@visualizar');

Route::get('dicas-de-seguranca', function () {
    return view('dicas-de-seguranca');
})->name('dicas-de-seguranca');

Route::get('indice-experiencia-trilhas', function () {
    $indices = \App\Indice::whereNotNull('ds_sigla_ind')
        ->orderBy('id_indice_ind')
        ->get();

    return view('indice', compact('indices'));
})->name('indice');

Route::get('politica-de-privacidade', function () {
    return view('politica-de-privacidade');
})->name('politica-de-privacidade');

Route::get('termos-de-uso', function () {
    return view('termos-de-uso');
})->name('termos-de-uso');

Route::get('caneca', function () {
    return view('caneca');
})->name('caneca');

Route::group(['middleware' => ['web']], function () {

    Route::get('usuario/add', 'UserController@store');
    Route::get('usuario/update', 'UserController@update');
    Route::get('usuarios', 'UserController@index');

    Route::get('tag/add', 'TagController@store');
    Route::get('tags', 'TagController@index');

    Route::get('tags', 'TagController@index');

    Route::get('login/facebook', 'FacebookController@redirectToProvider');
    Route::get('login/facebook/callback', 'FacebookController@handleProviderCallback');

    Route::get('login/google', 'GoogleController@redirectToProvider');
    Route::get('login/google/callback', 'GoogleController@handleProviderCallback');

    Route::prefix('admin')->group(function () {

        Route::get('dashboard', 'HomeController@dashboard');
        Route::get('instagram/metricas', 'Admin\\InstagramMetricsController@index')->name('admin.instagram.metricas');

        Route::get('praias', 'Admin\\PraiaAdminController@index')->name('admin.praias');
        Route::get('praias/nova', 'Admin\\PraiaAdminController@novo')->name('admin.praias.nova');
        Route::post('praias', 'Admin\\PraiaAdminController@criar')->name('admin.praias.criar');
        Route::get('praias/{id}/editar', 'Admin\\PraiaAdminController@editar')->name('admin.praias.editar');
        Route::post('praias/{id}', 'Admin\\PraiaAdminController@atualizar')->name('admin.praias.atualizar');

        Route::get('radar/noticias', 'Admin\\Radar\\NoticiaController@index')->name('admin.radar.noticias');
        Route::get('radar/noticias/{id}/editar', 'Admin\\Radar\\NoticiaController@editar')->name('admin.radar.noticias.editar');
        Route::post('radar/noticias/{id}', 'Admin\\Radar\\NoticiaController@atualizar')->name('admin.radar.noticias.atualizar');
        Route::get('radar/fontes', 'Admin\\Radar\\FonteController@index')->name('admin.radar.fontes');
        Route::get('radar/fontes/nova', 'Admin\\Radar\\FonteController@novo')->name('admin.radar.fontes.novo');
        Route::post('radar/fontes', 'Admin\\Radar\\FonteController@criar')->name('admin.radar.fontes.criar');
        Route::get('radar/fontes/{id}/editar', 'Admin\\Radar\\FonteController@editar')->name('admin.radar.fontes.editar');
        Route::post('radar/fontes/{id}', 'Admin\\Radar\\FonteController@atualizar')->name('admin.radar.fontes.atualizar');
        Route::get('radar/temas', 'Admin\\Radar\\TemaController@index')->name('admin.radar.temas');
        Route::get('radar/temas/{id}/editar', 'Admin\\Radar\\TemaController@editar')->name('admin.radar.temas.editar');
        Route::post('radar/temas/{id}', 'Admin\\Radar\\TemaController@atualizar')->name('admin.radar.temas.atualizar');
        Route::get('radar/entidades', 'Admin\\Radar\\EntidadeController@index')->name('admin.radar.entidades');
        Route::get('radar/entidades/nova', 'Admin\\Radar\\EntidadeController@novo')->name('admin.radar.entidades.novo');
        Route::post('radar/entidades', 'Admin\\Radar\\EntidadeController@criar')->name('admin.radar.entidades.criar');
        Route::get('radar/entidades/{id}/editar', 'Admin\\Radar\\EntidadeController@editar')->name('admin.radar.entidades.editar');
        Route::post('radar/entidades/{id}', 'Admin\\Radar\\EntidadeController@atualizar')->name('admin.radar.entidades.atualizar');

        Route::post('trilheiros/recalcular-score', 'TrilheiroController@recalcularScoreTodos')->name('admin.trilheiros.recalcular-score');

        Route::get('eventos/listar', 'EventoController@listar');
        Route::get('eventos/{id}/visualizacoes', 'EventoController@visualizacoesPorDia')->name('admin.evento.visualizacoes');

        Route::get('guias', 'GuiaController@listar');
        Route::get('guias/aprovar', 'GuiaController@aprovar');
        Route::get('guias/listar', 'GuiaController@listar');
        Route::get('guias/estatisticas', 'GuiaController@estatisticasAdmin')->name('admin.guias.estatisticas');
        Route::post('guias/estatisticas/email', 'GuiaController@enviarAcaoEmail')->name('admin.guias.acao-email');
        Route::post('guia/{id}/cadastur', 'GuiaController@conferirCadastur')->name('admin.guia.cadastur');
        Route::post('guia/{id}/story', 'GuiaController@salvarStory')->name('admin.guia.story');

        Route::get('trilheiros/listar', 'TrilheiroController@listar')->name('admin.trilheiros.listar');
        Route::get('trilheiros/ajax', 'TrilheiroController@listarAjax')->name('admin.trilheiros.ajax');
        Route::get('trilheiro/perfil/{id}', 'TrilheiroController@show');
        Route::get('trilheiro/{id}/questionario', 'TrilheiroController@verQuestionario')->name('admin.trilheiro.questionario');
        Route::post('trilheiro/{id}/enviar-email-boas-vindas', 'TrilheiroController@enviarEmailBoasVindas')->name('admin.trilheiro.enviar-email');
        Route::post('trilheiro/{id}/enviar-email-questionario', 'TrilheiroController@enviarEmailQuestionario')->name('admin.trilheiro.enviar-email-questionario');
        Route::post('trilheiros/enviar-email-questionario-massa', 'TrilheiroController@enviarEmailQuestionarioEmMassa')->name('admin.trilheiros.enviar-email-questionario-massa');

        Route::get('listar-trilhas', 'TrilhaController@index');
        Route::get('detalhes-trilha/{id}', 'TrilhaController@detalhes')->name('admin.trilha.detalhes');
        Route::get('editar-trilha/{id}', 'TrilhaController@editar');
        Route::get('nova-trilha', 'TrilhaController@novo');
        Route::post('update-trilha', 'TrilhaController@update');
        Route::post('create-trilha', 'TrilhaController@create');
        Route::post('insert-foto', 'TrilhaController@insertFoto');
        Route::post('trilha/{id}/email-teste-convite', 'TrilhaController@enviarEmailTesteConvite')->name('admin.trilha.email-teste-convite');
        Route::post('trilha/{id}/email-convite-trilheiros', 'TrilhaController@enviarEmailConviteTrilheiros')->name('admin.trilha.email-convite-trilheiros');
        Route::post('trilha/{id}/email-convite-guias', 'TrilhaController@enviarEmailConviteGuias')->name('admin.trilha.email-convite-guias');
    });    
    Route::prefix('guia-e-condutores/privado')->group(function () {
        Route::match(['GET', 'POST'], 'atualizar-cadastro', 'GuiaController@atualizarCadastro');
        Route::get('painel', 'GuiaController@painel')->name('guia.painel');
        Route::get('estatisticas', 'GuiaController@minhasEstatisticas');
        Route::get('acessos', 'GuiaController@acessos')->name('guia.acessos');
        Route::get('perfil', 'GuiaController@previaPerfil');
        Route::get('eventos', 'EventoController@eventos');
        Route::post('eventos/{id}/publicar', 'EventoController@publicar')->name('evento.publicar');
        Route::post('eventos/{id}/despublicar', 'EventoController@despublicar')->name('evento.despublicar');
        Route::get('eventos/participantes/{id}', 'EventoController@participantes');
        Route::post('eventos/participantes/{id}/aceitar/{inscricao}', 'EventoController@aceitarInscricao')->name('evento.inscricao.aceitar');
        Route::post('eventos/participantes/{id}/recusar/{inscricao}', 'EventoController@recusarInscricao')->name('evento.inscricao.recusar');
        Route::post('eventos/participantes/{id}/pagamento/{inscricao}', 'EventoController@confirmarPagamento')->name('evento.inscricao.pagamento');
        Route::post('eventos/participantes/{id}/desfazer-pagamento/{inscricao}', 'EventoController@desfazerPagamento')->name('evento.inscricao.desfazer-pagamento');
        Route::get('eventos/gastos/{id}', 'EventoController@gastos')->name('evento.gastos');
        Route::post('eventos/gastos/{id}', 'EventoController@salvarGasto')->name('evento.gastos.salvar');
        Route::post('eventos/gastos/{id}/excluir/{gasto}', 'EventoController@excluirGasto')->name('evento.gastos.excluir');
        Route::post('evento/descricao-imagem', 'EventoController@imagemDescricao')->name('evento.descricao.imagem');
        Route::get('evento/novo', 'EventoController@cadastro');
        Route::get('evento/editar/{id}', 'EventoController@editar');
        Route::post('evento/update', 'EventoController@update');
        Route::post('evento/cadastrar', 'EventoController@cadastrar');
        Route::post('evento/clonar/{id}', 'EventoController@clonar')->name('evento.clonar');
        Route::get('trilhas', 'GuiaController@trilhas');
        Route::post('trilhas/vincular', 'GuiaController@vincularTrilha')->name('guia.trilhas.vincular');
    });

    Route::prefix('trilheiro/privado')->middleware('trilheiro.perfil')->group(function () {
        Route::get('perfil', 'TrilheiroController@perfil');
        Route::get('favoritos', 'GuiaReputacaoController@meus');
        Route::match(['GET', 'POST'], 'favoritar/{guia}', 'GuiaReputacaoController@favoritar');
        Route::post('avaliar/{guia}', 'GuiaReputacaoController@avaliar');
        Route::get('eventos', 'TrilheiroController@eventos');
        Route::get('meu-nivel', 'TrilheiroController@score');
        Route::match(['GET', 'POST'], 'eventos/participar/{evento}', 'EventoController@participar');
        Route::get('eventos/eu-fui/{evento}', 'EventoController@euFui');
        Route::get('eventos/cancelar/{evento}', 'EventoController@cancelarParticipacao');
        Route::post('score', 'TrilheiroController@calcularScore');
        Route::match(['GET', 'POST'], 'atualizar-cadastro', 'TrilheiroController@atualizarCadastro');      
        Route::match(['GET', 'POST'],'trilhas', 'TrilheiroController@trilhas');
        Route::get('retrospectiva/galeria', 'TrilheiroController@retrospectivaGaleria')->name('trilheiro.retrospectiva.galeria');
        Route::get('retrospectiva/imagem/{slide}', 'TrilheiroController@retrospectivaImagem')->where('slide', 'capa|numeros|percurso|guia|fim|trilha-[0-9]+')->name('trilheiro.retrospectiva.imagem');
        Route::post('retrospectiva/publicar', 'TrilheiroController@retrospectivaPublicar')->name('trilheiro.retrospectiva.publicar');
        Route::post('retrospectiva/despublicar', 'TrilheiroController@retrospectivaDespublicar')->name('trilheiro.retrospectiva.despublicar');
        Route::get('retrospectiva', 'TrilheiroController@retrospectiva')->name('trilheiro.retrospectiva'); 
    });

    Route::prefix('cadastro/privado')->group(function () {
        Route::match(['GET', 'POST'], 'escolher-perfil', 'CadastroController@selecionarPerfil');
    });
});