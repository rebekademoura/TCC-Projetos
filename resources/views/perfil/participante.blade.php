@extends('layouts.menu_perfis')

@section('title', 'Perfil Instituição')

@section('content')
<div class="container-fluid px-3 px-sm-5 py-5">

  {{-- Filtro por nome e categoria --}}
  <div class="row mb-4">
    <div class="col-12 col-md-8 offset-md-2">
      <div class="input-group">
        <input id="filtroProjetos" type="text" class="form-control" placeholder="Filtrar por nome do projeto...">

        <select id="filtroCategoria" class="form-select">
          <option value="" selected>Todas as categorias</option>
          <option value="ambiental">Ambiental</option>
          <option value="inclusao">Inclusão Digital</option>
          <option value="saude">Saúde Comunitária</option>
          <option value="cultural">Cultura Local</option>
        </select>

        <button class="btn btn-primary" type="button" id="btnFiltrar">
          <i class="bi bi-search me-1"></i> Filtrar
        </button>
      </div>
    </div>
  </div>

  {{-- Seção: Meus Projetos --}}
  <div class="border rounded p-3 mb-5 bg-white">
    <h4 class="text-center mb-4 border-bottom pb-2">Meus Projetos Inscritos</h4>

    {{-- Projeto Exemplo --}}
    <div class="row align-items-center py-2 border-bottom">
      <div class="col">
        Projeto Educação Ambiental
      </div>

      {{-- Ações - Desktop --}}
      <div class="col-auto d-none d-sm-flex">
        <a href="#" class="btn btn-primary btn-sm me-1">
          <i class="bi bi-eye me-1"></i> Ver mais
        </a>
        <a href="" class="btn btn-outline-primary btn-sm me-1">
          <i class="bi bi-people me-1"></i> Cancelar Inscrição
        </a>
        <a href="" class="btn btn-outline-primary btn-sm me-1">
          <i class="bi bi-person-lines-fill me-1"></i> Minhas Presenças
        </a>
      </div>

      {{-- Ações - Mobile --}}
      <div class="col-auto d-flex d-sm-none">
        <div class="dropdown">
          <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-three-dots-vertical"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-1"></i> Ver mais</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-person-lines-fill me-1"></i>Cancelar Inscrição</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-text me-1"></i> Minhas Presenças</a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>

  {{-- Seção: Aguardando Análise --}}
  <div class="border rounded p-3 bg-white">
    <h4 class="text-center mb-4 border-bottom pb-2">Aguardando Aprovação da Inscrição</h4>

    {{-- Projeto Exemplo --}}
    <div class="row align-items-center py-2 border-bottom">
      <div class="col">
        Projeto Saúde Comunitária
      </div>

      {{-- Ações - Desktop --}}
      <div class="col-auto d-none d-sm-flex">
        <a href="#" class="btn btn-outline-primary btn-sm me-1">
          <i class="bi bi-eye me-1"></i> Ver mais
        </a>
      </div>

      {{-- Ações - Mobile --}}
      <div class="col-auto d-flex d-sm-none">
        <div class="dropdown">
          <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="dropdown">
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-1"></i> Ver mais</a></li>
          </ul>
        </div>
      </div>
    </div>

    {{-- Repita este bloco acima para outros projetos aguardando análise --}}
  </div>

</div>
@endsection
