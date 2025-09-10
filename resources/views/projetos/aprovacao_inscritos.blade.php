@extends('layouts.menu_perfis')

@section('title','Inscritos no Projeto')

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
      <i class="bi bi-people me-1"></i> Inscritos no projeto
    </li>
  </ol>
</nav>

<div class="card bg-white border rounded shadow-sm">
  <div class="card-header bg-white border-0 pt-4 pb-2">
    <h5 class="mb-1 fw-semibold">Inscritos no projeto <span class="text-danger">Nome do Projeto</span></h5>
    <small class="text-muted">Gerencie os inscritos e aprove/reprove cada participante.</small>
  </div>

  <div class="card-body">
    {{-- Barra de filtros --}}
    <form method="GET" class="row g-2 align-items-end bg-light rounded p-3 mb-4">
      <div class="col-12 col-md-5">
        <label class="form-label fw-semibold">Nome do inscrito</label>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nome...">
      </div>
      <div class="col-12 col-md-5">
        <label class="form-label fw-semibold">Selecionar outro projeto</label>
        <select name="projeto_id" class="form-select">
          <option value="" {{ request('projeto_id')==='' ? 'selected' : '' }}>— Todos —</option>
          <option value="1" {{ request('projeto_id')=='1' ? 'selected' : '' }}>Projeto A</option>
          <option value="2" {{ request('projeto_id')=='2' ? 'selected' : '' }}>Projeto B</option>
        </select>
      </div>
      <div class="col-6 col-md-1 d-grid">
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-search me-1"></i> Buscar
        </button>
      </div>
      <div class="col-6 col-md-1 d-grid">
        <a href="{{ url()->current() }}" class="btn btn-outline-secondary">Limpar</a>
      </div>
    </form>

    {{-- Resumo numérico (UI) --}}
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="bg-white border rounded text-center p-3">
          <div class="text-muted small">Total inscritos</div>
          <div class="fs-4 fw-bold">128</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="bg-white border rounded text-center p-3">
          <div class="text-muted small">Pendentes</div>
          <div class="fs-4 fw-bold">64</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="bg-white border rounded text-center p-3">
          <div class="text-muted small">Aceitos</div>
          <div class="fs-4 fw-bold text-success">52</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="bg-white border rounded text-center p-3">
          <div class="text-muted small">Recusados</div>
          <div class="fs-4 fw-bold text-danger">12</div>
        </div>
      </div>
    </div>

    {{-- Lista Desktop (tabela) --}}
    <div class="d-none d-md-block bg-white border rounded mb-3">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr class="text-center">
              <th class="text-start">Inscrito</th>
              <th style="width: 180px;">Telefone</th>
              <th style="width: 260px;">Email</th>
              <th style="width: 220px;">Ações</th>
            </tr>
          </thead>
          <tbody>
            {{-- Linha exemplo --}}
            <tr>
              <td class="text-start fw-semibold">João da Silva</td>
              <td class="text-center">(99) 99999-9999</td>
              <td class="text-center">joao@email.com</td>
              <td class="text-center">
                <div class="btn-group" role="group">
                  <button type="button" class="btn btn-success btn-sm"><i class="bi bi-check2 me-1"></i>Aceitar</button>
                  <button type="button" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg me-1"></i>Recusar</button>
                </div>
              </td>
            </tr>
            <tr>
              <td class="text-start fw-semibold">Maria Souza</td>
              <td class="text-center">(88) 88888-8888</td>
              <td class="text-center">maria@email.com</td>
              <td class="text-center">
                <div class="btn-group" role="group">
                  <button type="button" class="btn btn-success btn-sm"><i class="bi bi-check2 me-1"></i>Aceitar</button>
                  <button type="button" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg me-1"></i>Recusar</button>
                </div>
              </td>
            </tr>
            {{-- ...@foreach --}}
          </tbody>
        </table>
      </div>
    </div>

    {{-- Lista Mobile (cartões) --}}
    <div class="d-md-none">
      <div class="border rounded p-3 mb-2 bg-white shadow-sm">
        <div class="fw-bold">João da Silva</div>
        <div class="text-muted small"><i class="bi bi-telephone me-1"></i>(99) 99999-9999</div>
        <div class="text-muted small mb-2"><i class="bi bi-envelope me-1"></i>joao@email.com</div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-success btn-sm flex-fill"><i class="bi bi-check2 me-1"></i> Aceitar</button>
          <button type="button" class="btn btn-outline-danger btn-sm flex-fill"><i class="bi bi-x-lg me-1"></i> Recusar</button>
        </div>
      </div>

      <div class="border rounded p-3 mb-2 bg-white shadow-sm">
        <div class="fw-bold">Maria Souza</div>
        <div class="text-muted small"><i class="bi bi-telephone me-1"></i>(88) 88888-8888</div>
        <div class="text-muted small mb-2"><i class="bi bi-envelope me-1"></i>maria@email.com</div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-success btn-sm flex-fill"><i class="bi bi-check2 me-1"></i> Aceitar</button>
          <button type="button" class="btn btn-outline-danger btn-sm flex-fill"><i class="bi bi-x-lg me-1"></i> Recusar</button>
        </div>
      </div>
    </div>

    {{-- Botão Gravar --}}
    <div class="text-center pt-3">
      <button class="btn btn-primary fw-semibold px-4"><i class="bi bi-save me-1"></i> Gravar Informações</button>
    </div>
  </div>

  {{-- Footer opcional --}}
  <div class="card-footer bg-white border-0 py-3 text-muted small">
    Última atualização: 26/08/2025
  </div>
</div>

@endsection
