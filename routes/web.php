<?php

use Illuminate\Support\Facades\Route;
/* ROTAS ANTIGAS
Route::get('/', function () {return view('welcome');})->name('index');
Route::get('/cadastro', function () {return view('formularios.cadastro');})->name('cadastro_login');
Route::get('/pre', function () {return view('pre_visualizacao_projeto');})->name('pre');
Route::get('/perfil_instituicao', function () {return view('perfil.perfil_instituicao');})->name('perfil_instituicao');
Route::get('/perfil_admin_geral', function () {return view('perfil.perfil_admin_geral');})->name('perfil_admin_geral');
Route::get('/edicaoPerfil', function () {return view('perfil.edicao_perfil');})->name('edicao');
Route::get('/cadastroProjeto', function () {return view('formularios.cadastro_projetos');})->name('cadastroProjeto');
Route::view('/chamada', 'modal.modal_chamada')->name('chamada');
Route::view('/inscritos', 'modal.modal_inscritos')->name('inscritos');
Route::view('/addParticipante', 'modal.addParticipante')->name('addParticipante');
Route::view('/cardPrincipal', 'cards.cardPrincipal')->name('cardPrincipal');
Route::view('/telaIndex', 'telas.telaIndex')->name('telaIndex');
Route::view('/menuPrincipal', 'layouts.menu_principal')->name('menuPrincipal');
Route::view('/pesquisaProjeto', 'telas.pesquisaProjetos')->name('pesquisaProjeto');
Route::view('/visualizacaoProjeto', 'telas.visualizacaoProjeto')->name('visualizacaoProjeto');*/



/* NOVAS ROTAS */
/* Rotas Públicas */
Route::view('/', 'index')->name('index');
Route::view('/login_cadastro', 'login_cadastro')->name('login_cadastro');
//Route::view('/cadastro', 'cadastro')->name('cadastro');
Route::view('/projetos', 'projetos.index')->name('projetos.index');
Route::view('/projetos/busca', 'projetos.busca')->name('projetos.busca');

/* Componentes - cards */
Route::view('/projetos/card', 'componentes.card_projeto')->name('projetos.card');

/* Menus */
Route::view('/menu/principal', 'layouts.menu_principal')->name('menu.principal');
Route::view('/menu/perfis', 'layouts.menu_perfis')->name('menu.perfis');

/* Telas - perfis */
Route::view('/perfil/participante', 'perfil.participante')->name('perfil.participante');
Route::view('/perfil/instituicao', 'perfil.instituicao')->name('perfil.instituicao');
Route::view('/perfil/admin', 'perfil.admin')->name('perfil.admin');
Route::view('/perfil/admin-geral', 'perfil.admin_geral')->name('perfil.admin_geral');
Route::view('/perfil/editar', 'perfil.editar')->name('perfil.editar');

/* Gestão de projetos */
Route::view('/projetos/homologacao', 'projetos.homologacao')->name('projetos.homologacao');
Route::view('/projetos/aprovacoes', 'projetos.aprovacao_inscritos')->name('projetos.aprovacoes');
Route::view('/projetos/chamada', 'projetos.chamada_inscritos')->name('projetos.chamada');
Route::view('/projetos/participantes/adicionar', 'projetos.adicionar_participante')->name('projetos.participantes.adicionar');
Route::view('/projetos/relatorios', 'projetos.relatorios')->name('projetos.relatorios');
Route::view('/projetos/relatorios', 'projetos.relatorios')->name('projetos.relatorios');
Route::view('/projetos/cadastrar', 'projetos.cadastrar')->name('projetos.cadastrar');
Route::view('/projetos/editar', 'projetos.editar')->name('projetos.editar');
Route::view('/projetos/pre-visualizar', 'projetos.pre_visualizar')->name('projetos.pre_visualizar');

/* Gestão de usuários */
Route::view('/usuarios/adicionar', 'usuarios.adicionar')->name('usuarios.adicionar');

/* Gestão de administrador geral*/
Route::view('/gestao/logs', 'gestao.logs')->name('gestao.logs');
Route::view('/gestao/permissoes', 'gestao.permissoes')->name('gestao.permissoes');

