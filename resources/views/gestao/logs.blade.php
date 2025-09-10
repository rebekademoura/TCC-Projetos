@extends('layouts.menu_perfis')
@section('title', 'Perfil Admin Geral')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb bg-light px-3 py-2 rounded">
    <li class="breadcrumb-item">
      <a href="{{ route('perfil.instituicao') }}" class="text-decoration-none fw-semibold">
        <i class="bi bi-folder-fill me-1"></i> Meus Projetos
      </a>
    </li>
    <li class="breadcrumb-item active fw-semibold" aria-current="page">
      <i class="bi bi-journal-text me-1"></i> Controle de logs
    </li>
  </ol>
</nav>

<div class="border rounded p-3 mb-5 bg-white shadow-sm">

  {{-- Cabeçalho --}}
  <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Controle de logs</h4>
  </div>

  {{-- Barra de filtros --}}
  <div class="bg-light rounded p-3 mb-4">
    {{-- Mobile: colapsável --}}
    <div class="d-md-none">
      <button class="btn btn-outline-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#mobileLogFilters" aria-expanded="false" aria-controls="mobileLogFilters">
        <i class="bi bi-funnel me-2"></i>Filtros
      </button>

      <div class="collapse mt-3" id="mobileLogFilters">
        <form method="GET" class="row g-2">
          <div class="col-12">
            <label class="form-label fw-semibold">Usuário</label>
            <select class="form-select" name="usuario">
              <option value="">Todos</option>
              <option value="user1">User 1</option>
              <option value="user2">User 2</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Projeto</label>
            <input name="projeto" type="text" class="form-control" placeholder="Nome do projeto...">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Status</label>
            <select class="form-select" name="status">
              <option value="">Todos</option>
              <option value="aprovado">Aprovado</option>
              <option value="reprovado">Reprovado</option>
              <option value="atualizado">Atualizado</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Categoria</label>
            <select class="form-select" name="categoria">
              <option value="">Todas</option>
              <option value="interno">Interno</option>
              <option value="externo">Externo</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Data</label>
            <input type="date" name="data" class="form-control">
          </div>
          <div class="col-12 d-grid">
            <button class="btn btn-primary" type="submit">
              <i class="bi bi-search me-1"></i> Filtrar
            </button>
          </div>
        </form>
      </div>
    </div>

    {{-- Desktop --}}
    <form method="GET" class="row g-2 align-items-end d-none d-md-flex">
      <div class="col-md-2">
        <label class="form-label fw-semibold">Usuário</label>
        <select class="form-select" name="usuario">
          <option value="">Todos</option>
          <option value="user1">User 1</option>
          <option value="user2">User 2</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Projeto</label>
        <input name="projeto" type="text" class="form-control" placeholder="Nome do projeto...">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold">Status</label>
        <select class="form-select" name="status">
          <option value="">Todos</option>
          <option value="aprovado">Aprovado</option>
          <option value="reprovado">Reprovado</option>
          <option value="atualizado">Atualizado</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold">Categoria</label>
        <select class="form-select" name="categoria">
          <option value="">Todas</option>
          <option value="interno">Interno</option>
          <option value="externo">Externo</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold">Data</label>
        <input type="date" name="data" class="form-control">
      </div>
      <div class="col-md-1 d-grid">
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-search me-1"></i> Buscar
        </button>
      </div>
    </form>

    {{-- Legenda de status --}}
    <div class="mt-3">
      <span class="badge bg-success me-2"><i class="bi bi-check-circle me-1"></i>Aprovado</span>
      <span class="badge bg-danger me-2"><i class="bi bi-x-circle me-1"></i>Reprovado</span>
      <span class="badge bg-warning text-dark"><i class="bi bi-pencil-square me-1"></i>Atualizado</span>
    </div>
  </div>

  {{-- Resumo fictício --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Total logs</div>
        <div class="fs-4 fw-bold">342</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Aprovados</div>
        <div class="fs-4 fw-bold text-success">215</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Reprovados</div>
        <div class="fs-4 fw-bold text-danger">72</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Atualizados</div>
        <div class="fs-4 fw-bold text-warning">55</div>
      </div>
    </div>
  </div>

  {{-- Tabela desktop --}}
  <div class="d-none d-md-block bg-white border rounded">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr class="text-center">
            <th>Usuário</th>
            <th>Projeto</th>
            <th>Status</th>
            <th>Comentário</th>
            <th>Data/Hora</th>
          </tr>
        </thead>
        <tbody>
          <tr class="text-center">
            <td>Fulano</td>
            <td class="text-start">Projeto X</td>
            <td><span class="badge bg-success">Aprovado</span></td>
            <td class="text-start">Tudo certo</td>
            <td>2025-07-10 19:00</td>
          </tr>
          <tr class="text-center">
            <td>Ciclano</td>
            <td class="text-start">Projeto Y</td>
            <td><span class="badge bg-danger">Reprovado</span></td>
            <td class="text-start">Documentação incompleta</td>
            <td>2025-07-12 15:30</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  {{-- Cartões mobile --}}
  <div class="d-md-none">
    <div class="border rounded p-3 mb-2 bg-white shadow-sm">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="fw-semibold">Fulano</div>
          <div class="small text-muted">Projeto X</div>
        </div>
        <span class="badge bg-success">Aprovado</span>
      </div>
      <div class="small mb-2"><span class="fw-semibold">Comentário:</span> Tudo certo</div>
      <div class="small text-muted"><i class="bi bi-clock me-1"></i>2025-07-10 19:00</div>
    </div>

    <div class="border rounded p-3 mb-2 bg-white shadow-sm">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="fw-semibold">Ciclano</div>
          <div class="small text-muted">Projeto Y</div>
        </div>
        <span class="badge bg-danger">Reprovado</span>
      </div>
      <div class="small mb-2"><span class="fw-semibold">Comentário:</span> Documentação incompleta</div>
      <div class="small text-muted"><i class="bi bi-clock me-1"></i>2025-07-12 15:30</div>
    </div>
  </div>

</div>

@endsection
