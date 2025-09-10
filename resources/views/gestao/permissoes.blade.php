@extends('layouts.menu_perfis')

@section('title', 'Perfil Admin Geral')

@section('content')

{{-- Breadcrumb opcional (mesmo estilo da chamada) --}}
<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb bg-light px-3 py-2 rounded">
    <li class="breadcrumb-item">
      <a href="{{ route('perfil.instituicao') }}" class="text-decoration-none fw-semibold">
        <i class="bi bi-folder-fill me-1"></i> Meus Projetos
      </a>
    </li>
    <li class="breadcrumb-item active fw-semibold" aria-current="page">
      <i class="bi bi-people me-1"></i> Controle de usuários
    </li>
  </ol>
</nav>

<div class="border rounded p-3 mb-5 bg-white shadow-sm">

  {{-- Cabeçalho + ação --}}
  <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Controle de usuários</h4>

    {{-- Desktop: botão à direita --}}
    <a href="{{route('projetos.participantes.adicionar')}}" class="btn btn-primary d-none d-md-inline-flex">
      <i class="bi bi-person-plus me-1"></i> Adicionar usuário
    </a>
  </div>

  {{-- Mobile: botão full width --}}
  <a href="{{route('projetos.participantes.adicionar')}}" class="btn btn-primary w-100 mb-3 d-md-none">
    <i class="bi bi-person-plus me-1"></i> Adicionar usuário
  </a>

  {{-- Barra de filtros (UI) --}}
  <div class="bg-light rounded p-3 mb-4">
    {{-- Mobile: colapsável --}}
    <div class="d-md-none">
      <button class="btn btn-outline-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#mobileUserFilters" aria-expanded="false" aria-controls="mobileUserFilters">
        <i class="bi bi-funnel me-2"></i>Filtros
      </button>

      <div class="collapse mt-3" id="mobileUserFilters">
        <form method="GET" class="row g-2">
          <div class="col-12">
            <label for="filtroUsuarioSm" class="form-label fw-semibold">Usuário</label>
            <input type="text" id="filtroUsuarioSm" name="usuario" value="{{ request('usuario') }}" class="form-control" placeholder="Digite o nome do usuário">
          </div>
          <div class="col-12">
            <label for="filtroCategoriaSm" class="form-label fw-semibold">Categoria</label>
            <select id="filtroCategoriaSm" name="categoria" class="form-select">
              <option value="" {{ request('categoria')==='' ? 'selected' : '' }}>Todas</option>
              <option value="participante"  {{ request('categoria')==='participante'  ? 'selected' : '' }}>Participante</option>
              <option value="instituicao"   {{ request('categoria')==='instituicao'   ? 'selected' : '' }}>Instituição</option>
              <option value="administrador" {{ request('categoria')==='administrador' ? 'selected' : '' }}>Administrador</option>
              <option value="admin_geral"   {{ request('categoria')==='admin_geral'   ? 'selected' : '' }}>Admin Geral</option>
            </select>
          </div>
          <div class="col-12 d-grid">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-search me-1"></i> Filtrar
            </button>
          </div>
        </form>
      </div>
    </div>

    {{-- Desktop: filtros em linha --}}
    <form method="GET" class="row g-2 align-items-end d-none d-md-flex">
      <div class="col-md-6">
        <label for="filtroUsuarioMd" class="form-label fw-semibold">Usuário</label>
        <input type="text" id="filtroUsuarioMd" name="usuario" value="{{ request('usuario') }}" class="form-control" placeholder="Digite o nome do usuário">
      </div>
      <div class="col-md-4">
        <label for="filtroCategoriaMd" class="form-label fw-semibold">Categoria</label>
        <select id="filtroCategoriaMd" name="categoria" class="form-select">
          <option value="" {{ request('categoria')==='' ? 'selected' : '' }}>Todas</option>
          <option value="participante"  {{ request('categoria')==='participante'  ? 'selected' : '' }}>Participante</option>
          <option value="instituicao"   {{ request('categoria')==='instituicao'   ? 'selected' : '' }}>Instituição</option>
          <option value="administrador" {{ request('categoria')==='administrador' ? 'selected' : '' }}>Administrador</option>
          <option value="admin_geral"   {{ request('categoria')==='admin_geral'   ? 'selected' : '' }}>Admin Geral</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search me-1"></i> Filtrar
        </button>
      </div>
    </form>

    {{-- Legenda de papéis (UI) --}}
    <div class="mt-3">
      <span class="badge bg-secondary me-2"><i class="bi bi-person me-1"></i> Participante</span>
      <span class="badge bg-info text-dark me-2"><i class="bi bi-building me-1"></i> Instituição</span>
      <span class="badge bg-warning text-dark me-2"><i class="bi bi-shield-lock me-1"></i> Administrador</span>
      <span class="badge bg-dark"><i class="bi bi-stars me-1"></i> Admin Geral</span>
    </div>
  </div>

  {{-- Resumo (UI, números fictícios) --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Total usuários</div>
        <div class="fs-4 fw-bold">126</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Participantes</div>
        <div class="fs-4 fw-bold">82</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Instituições</div>
        <div class="fs-4 fw-bold">21</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Admins</div>
        <div class="fs-4 fw-bold">23</div>
      </div>
    </div>
  </div>

  {{-- Tabela (desktop) no estilo “caderneta” --}}
  <div class="d-none d-md-block bg-white border rounded">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr class="text-center">
            <th class="text-start">Usuário</th>
            <th style="width: 260px;">Email</th>
            <th style="width: 180px;">Categoria</th>
            <th style="width: 200px;">Responsável</th>
            <th style="width: 220px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          {{-- Exemplo 1 (substitua por @foreach) --}}
          <tr>
            <td class="text-start">
              <div class="fw-semibold">Fulano</div>
              <div class="small text-muted">ID 001</div>
            </td>
            <td class="text-center">email@email.com</td>
            <td class="text-center">
              <span class="badge bg-warning text-dark"><i class="bi bi-shield-lock me-1"></i>Administrador</span>
            </td>
            <td class="text-center">João Silva</td>
            <td class="text-center">
              <div class="btn-group" role="group" aria-label="Ações Fulano">
                <button class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Editar</button>
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Deletar</button>
              </div>
            </td>
          </tr>

          {{-- Exemplo 2 --}}
          <tr>
            <td class="text-start">
              <div class="fw-semibold">Ciclana</div>
              <div class="small text-muted">ID 002</div>
            </td>
            <td class="text-center">ciclana@email.com</td>
            <td class="text-center">
              <span class="badge bg-secondary"><i class="bi bi-person me-1"></i>Participante</span>
            </td>
            <td class="text-center">—</td>
            <td class="text-center">
              <div class="btn-group" role="group" aria-label="Ações Ciclana">
                <button class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Editar</button>
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Deletar</button>
              </div>
            </td>
          </tr>

          {{-- Exemplo 3 --}}
          <tr>
            <td class="text-start">
              <div class="fw-semibold">Instituto ABC</div>
              <div class="small text-muted">ID 003</div>
            </td>
            <td class="text-center">contato@institutoabc.org</td>
            <td class="text-center">
              <span class="badge bg-info text-dark"><i class="bi bi-building me-1"></i>Instituição</span>
            </td>
            <td class="text-center">Maria Souza</td>
            <td class="text-center">
              <div class="btn-group" role="group" aria-label="Ações Instituto ABC">
                <button class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Editar</button>
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Deletar</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  {{-- Cartões (mobile) --}}
  <div class="d-md-none">
    {{-- Cartão exemplo 1 --}}
    <div class="border rounded p-3 mb-2 bg-white shadow-sm">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="fw-semibold">Fulano <span class="small text-muted">• ID 001</span></div>
          <div class="small text-muted"><i class="bi bi-envelope me-1"></i>email@email.com</div>
          <div class="small"><span class="fw-semibold">Responsável:</span> João Silva</div>
        </div>
        <span class="badge bg-warning text-dark"><i class="bi bi-shield-lock me-1"></i>Administrador</span>
      </div>
      <div class="d-flex gap-2 mt-3">
        <button class="btn btn-outline-primary btn-sm flex-fill"><i class="bi bi-pencil me-1"></i>Editar</button>
        <button class="btn btn-outline-danger btn-sm flex-fill"><i class="bi bi-trash me-1"></i>Deletar</button>
      </div>
    </div>

    {{-- Cartão exemplo 2 --}}
    <div class="border rounded p-3 mb-2 bg-white shadow-sm">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="fw-semibold">Ciclana <span class="small text-muted">• ID 002</span></div>
          <div class="small text-muted"><i class="bi bi-envelope me-1"></i>ciclana@email.com</div>
          <div class="small"><span class="fw-semibold">Responsável:</span> —</div>
        </div>
        <span class="badge bg-secondary"><i class="bi bi-person me-1"></i>Participante</span>
      </div>
      <div class="d-flex gap-2 mt-3">
        <button class="btn btn-outline-primary btn-sm flex-fill"><i class="bi bi-pencil me-1"></i>Editar</button>
        <button class="btn btn-outline-danger btn-sm flex-fill"><i class="bi bi-trash me-1"></i>Deletar</button>
      </div>
    </div>
  </div>

  {{-- Paginação (opcional) --}}
  {{-- <div class="mt-3">
    {{ $usuarios->withQueryString()->links() }}
  </div> --}}
</div>




@endsection
