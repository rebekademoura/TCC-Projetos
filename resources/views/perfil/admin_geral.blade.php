@extends('layouts.menu_perfis')

@section('title', 'Perfil Admin Geral')

@section('content')

{{-- Breadcrumb simples --}}
<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb bg-light px-3 py-2 rounded">
    <li class="breadcrumb-item">
      <a href="{{ route('perfil.instituicao') }}" class="text-decoration-none fw-semibold">
        <i class="bi bi-folder-fill me-1"></i> Meus Projetos
      </a>
    </li>
    <li class="breadcrumb-item active fw-semibold" aria-current="page">
      <i class="bi bi-grid me-1"></i> Painel geral
    </li>
  </ol>
</nav>

<div class="container px-3 px-md-4">

  {{-- ===================== Meus Projetos (simplificado) ===================== --}}
  <div class="border rounded p-3 mb-4 bg-white shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
      <h4 class="mb-0">Meus Projetos</h4>
      <a href="#" class="btn btn-primary d-none d-md-inline-flex">
        <i class="bi bi-plus-lg me-1"></i> Novo projeto
      </a>
    </div>
    <a href="#" class="btn btn-primary w-100 mb-3 d-md-none">
      <i class="bi bi-plus-lg me-1"></i> Novo projeto
    </a>

    {{-- Filtro único e leve --}}
    <form class="row g-2 mb-3">
      <div class="col-12 col-md-9">
        <input type="text" class="form-control" name="projeto" placeholder="Buscar projeto por nome...">
      </div>
      <div class="col-12 col-md-3 d-grid">
        <button class="btn btn-outline-primary"><i class="bi bi-search me-1"></i> Buscar</button>
      </div>
    </form>

    {{-- Lista desktop enxuta --}}
    <div class="d-none d-md-block bg-white border rounded">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr class="text-center">
              <th class="text-start">Projeto</th>
              <th style="width: 420px;">Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-start">Projeto Educação Ambiental</td>
              <td class="text-center">
                <div class="btn-group" role="group" aria-label="Ações Projeto Educação Ambiental">
                  <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye me-1"></i>Ver</a>
                  <a href="{{ route('projetos.aprovacoes') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people me-1"></i>Inscritos</a>
                  <a href="{{ route('projetos.chamada') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-lines-fill me-1"></i>Chamada</a>
                  <a href="{{ route('projetos.participantes.adicionar') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-plus me-1"></i>Adicionar</a>
                  <a href="#" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-text me-1"></i>Relatório</a>
                </div>
              </td>
            </tr>
            {{-- ...@foreach --}} 
          </tbody>
        </table>
      </div>
    </div>

    {{-- Lista mobile (cartão único e limpo) --}}
    <div class="d-md-none">
      <div class="border rounded p-3 mb-2 bg-white shadow-sm">
        <div class="fw-semibold mb-2">Projeto Educação Ambiental</div>
        <div class="d-flex gap-2 flex-wrap">
          <a href="#" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-eye me-1"></i> Ver</a>
          <a href="{{ route('projetos.aprovacoes') }}" class="btn btn-outline-primary btn-sm flex-fill"><i class="bi bi-people me-1"></i> Inscritos</a>
          <a href="{{ route('projetos.chamada') }}" class="btn btn-outline-primary btn-sm flex-fill"><i class="bi bi-person-lines-fill me-1"></i> Chamada</a>
          <a href="{{ route('projetos.participantes.adicionar') }}" class="btn btn-outline-primary btn-sm flex-fill"><i class="bi bi-person-plus me-1"></i> Adicionar</a>
          <a href="#" class="btn btn-outline-primary btn-sm flex-fill"><i class="bi bi-file-earmark-text me-1"></i> Relatório</a>
        </div>
      </div>
    </div>
  </div>
  {{-- /Meus Projetos --}}

  {{-- ===================== Projetos para homologar (simplificado + GRAVAR) ===================== --}}
  <div class="border rounded p-3 mb-5 bg-white shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
      <h4 class="mb-0">Projetos para homologar</h4>
    </div>

    {{-- Filtros mínimos --}}
    <form class="row g-2 align-items-end bg-light rounded p-3 mb-3">
      <div class="col-12 col-md-7">
        <label class="form-label fw-semibold">Projeto</label>
        <input type="text" class="form-control" name="ph_projeto" placeholder="Nome do projeto">
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label fw-semibold">Status</label>
        <select class="form-select" name="ph_status">
          <option value="">Todos</option>
          <option value="aguardando">Aguardando</option>
          <option value="aprovado">Aprovado</option>
          <option value="reprovado">Reprovado</option>
          <option value="correcao">Correção</option>
        </select>
      </div>
      <div class="col-6 col-md-2 d-grid">
        <button class="btn btn-outline-primary"><i class="bi bi-search me-1"></i> Filtrar</button>
      </div>
    </form>

    {{-- Legenda compacta --}}
    <div class="mb-3">
      <span class="badge bg-warning text-dark me-2"><i class="bi bi-hourglass-split me-1"></i>Aguardando</span>
      <span class="badge bg-success me-2"><i class="bi bi-check2-circle me-1"></i>Aprovado</span>
      <span class="badge bg-danger me-2"><i class="bi bi-x-circle me-1"></i>Reprovado</span>
      <span class="badge bg-info text-dark"><i class="bi bi-pencil-square me-1"></i>Correção</span>
    </div>

    {{-- Desktop: tabela simples com botão GRAVAR --}}
    <div class="d-none d-md-block bg-white border rounded">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr class="text-center">
              <th class="text-start">Projeto</th>
              <th style="width: 170px;">Status</th>
              <th>Observação</th>
              <th style="width: 300px;">Ações</th>
            </tr>
          </thead>
          <tbody>
            {{-- Linha exemplo (trocar por @foreach) --}}
            <tr>
              <td class="text-start">Projeto (nome)</td>
              <td class="text-center">
                <select class="form-select form-select-sm">
                  <option selected>Aguardando</option>
                  <option>Aprovado</option>
                  <option>Reprovado</option>
                  <option>Correção</option>
                </select>
              </td>
              <td>
                <input type="text" class="form-control form-control-sm" placeholder="Observação (opcional)">
              </td>
              <td class="text-center">
                <div class="btn-group" role="group" aria-label="Ações de homologação">
                  <button type="button" class="btn btn-outline-success btn-sm"><i class="bi bi-check2 me-1"></i>Aprovar</button>
                  <button type="button" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg me-1"></i>Reprovar</button>
                  <button type="button" class="btn btn-outline-info btn-sm"><i class="bi bi-pencil-square me-1"></i>Correção</button>
                  {{-- NOVO: Gravar (após inserir infos) --}}
                  <button type="button" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Gravar</button>
                </div>
              </td>
            </tr>
            {{-- ...@foreach --}}
          </tbody>
        </table>
      </div>
    </div>

    {{-- Mobile: cartão simples com botão GRAVAR --}}
    <div class="d-md-none">
      <div class="border rounded p-3 mb-2 bg-white shadow-sm">
        <div class="fw-semibold">Projeto (nome)</div>
        <div class="mt-2">
          <label class="form-label fw-semibold small mb-1">Status</label>
          <select class="form-select form-select-sm">
            <option selected>Aguardando</option>
            <option>Aprovado</option>
            <option>Reprovado</option>
            <option>Correção</option>
          </select>
        </div>
        <div class="mt-2">
          <label class="form-label fw-semibold small mb-1">Observação</label>
          <input type="text" class="form-control form-control-sm" placeholder="Observação (opcional)">
        </div>
        <div class="d-flex gap-2 flex-wrap mt-3">
          <button type="button" class="btn btn-outline-success btn-sm flex-fill"><i class="bi bi-check2 me-1"></i> Aprovar</button>
          <button type="button" class="btn btn-outline-danger btn-sm flex-fill"><i class="bi bi-x-lg me-1"></i> Reprovar</button>
          <button type="button" class="btn btn-outline-info btn-sm flex-fill"><i class="bi bi-pencil-square me-1"></i> Correção</button>
          {{-- NOVO: Gravar --}}
          <button type="button" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-save me-1"></i> Gravar</button>
        </div>
      </div>
    </div>
  </div>
  {{-- /Projetos para homologar --}}

</div>
@endsection
