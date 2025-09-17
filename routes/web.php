<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

/*
?ROTAS DE CONTROLLERS
*/
Route::post('/projects', [ProjectController::class, 'criar'])->name('projects.criar');



Route::middleware(['auth', 'not.participante'])->group(function () {
/*
    ! FAZER UM MIDDLEWARE PARA BLOQUEAR PARTICIPANTES
*/
});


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

