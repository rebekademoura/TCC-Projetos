@extends('layouts.menu_perfis')

@section('title','Chamada do Projeto')

@section('content')

@php
  // Helper simples anti-array
  $rq = function (string $key, $default = '') {
      $v = request()->input($key, $default);
      return is_array($v) ? $default : $v;
  };
  $dateVal = $rq('data', now()->format('Y-m-d'));
  $projVal = $rq('projeto', '');
@endphp

<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb bg-light px-3 py-2 rounded">
    <li class="breadcrumb-item">
      <a href="{{ route('perfil.instituicao') }}" class="text-decoration-none fw-semibold">
        <i class="bi bi-folder-fill me-1"></i> Meus Projetos
      </a>
    </li>
    <li class="breadcrumb-item active fw-semibold" aria-current="page">
      <i class="bi bi-journal-check me-1"></i> Chamada do projeto
    </li>
  </ol>
</nav>

<div class="container py-4">

  {{-- Barra de filtros: Data + Projeto + Consultar --}}
  <div class="bg-white border rounded shadow-sm p-3 mb-4">
    <form class="row g-3 align-items-end" method="GET" action="#">
      <div class="col-12 col-md-4">
        <label for="filtroData" class="form-label fw-semibold">Data da chamada</label>
        <input type="date" id="filtroData" name="data" value="{{ $dateVal }}" class="form-control">
      </div>

      <div class="col-12 col-md-5">
        <label for="filtroProjeto" class="form-label fw-semibold">Projeto</label>
        {{-- apenas visual; troque por select dinâmico depois se quiser --}}
        <input type="text" id="filtroProjeto" name="projeto" value="{{ $projVal }}" class="form-control" placeholder="Ex.: Projeto Esportes — Turma A">
        {{-- Exemplo alternativo com select estático (apenas UI):
        <select id="filtroProjeto" name="projeto" class="form-select">
          <option value="">Selecione um projeto</option>
          <option {{ $projVal==='Projeto Esportes — Turma A'?'selected':'' }}>Projeto Esportes — Turma A</option>
          <option {{ $projVal==='Reforço Escolar — Turma 1'?'selected':'' }}>Reforço Escolar — Turma 1</option>
          <option {{ $projVal==='Horta Comunitária'?'selected':'' }}>Horta Comunitária</option>
        </select>
        --}}
      </div>

      <div class="col-12 col-md-3 d-grid">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search me-1"></i> Consultar chamadas
        </button>
      </div>

      {{-- Legenda (somente Presente / Falta) --}}
      <div class="col-12">
        <div class="mt-1">
          <span class="badge bg-success me-2"><i class="bi bi-check2 me-1"></i> Presente</span>
          <span class="badge bg-danger"><i class="bi bi-x-lg me-1"></i> Falta</span>
        </div>
      </div>
    </form>
  </div>

  {{-- Resumo do dia (visual, opcional) --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Matriculados</div>
        <div class="fs-4 fw-bold">24</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Presentes</div>
        <div class="fs-4 fw-bold text-success">19</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">Faltas</div>
        <div class="fs-4 fw-bold text-danger">5</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white border rounded text-center p-3">
        <div class="text-muted small">% Presença</div>
        <div class="fs-4 fw-bold">79%</div>
      </div>
    </div>
  </div>

  {{-- Tabela estilo caderneta (desktop) - sem atraso/hora/observações/assinaturas --}}
  <div class="d-none d-md-block bg-white border rounded shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr class="text-center">
            <th style="width: 70px;">Nº</th>
            <th class="text-start">Participante</th>
            <th style="width: 180px;">Telefone</th>
            <th style="width: 260px;">Situação</th>
          </tr>
        </thead>
        <tbody>
          {{-- Linha exemplo 1 --}}
          <tr>
            <td class="text-center fw-semibold">01</td>
            <td class="text-start">
              <div class="fw-semibold">Fulano de Tal</div>
              <div class="small text-muted">ID 001</div>
            </td>
            <td class="text-center">(55) 5555-5555</td>
            <td class="text-center">
              <div class="btn-group" role="group" aria-label="Situação Fulano">
                <button type="button" class="btn btn-sm btn-success">
                  <i class="bi bi-check2"></i> Presente
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger">
                  <i class="bi bi-x-lg"></i> Falta
                </button>
              </div>
            </td>
          </tr>

          {{-- Linha exemplo 2 --}}
          <tr>
            <td class="text-center fw-semibold">02</td>
            <td class="text-start">
              <div class="fw-semibold">Ciclano da Silva</div>
              <div class="small text-muted">ID 002</div>
            </td>
            <td class="text-center">(55) 9888-7777</td>
            <td class="text-center">
              <div class="btn-group" role="group" aria-label="Situação Ciclano">
                <button type="button" class="btn btn-sm btn-outline-success">
                  <i class="bi bi-check2"></i> Presente
                </button>
                <button type="button" class="btn btn-sm btn-danger">
                  <i class="bi bi-x-lg"></i> Falta
                </button>
              </div>
            </td>
          </tr>

          {{-- Linha exemplo 3 --}}
          <tr>
            <td class="text-center fw-semibold">03</td>
            <td class="text-start">
              <div class="fw-semibold">Beltrano Alves</div>
              <div class="small text-muted">ID 003</div>
            </td>
            <td class="text-center">(55) 9777-8888</td>
            <td class="text-center">
              <div class="btn-group" role="group" aria-label="Situação Beltrano">
                <button type="button" class="btn btn-sm btn-outline-success">
                  <i class="bi bi-check2"></i> Presente
                </button>
                <button type="button" class="btn btn-sm btn-danger">
                  <i class="bi bi-x-lg"></i> Falta
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  {{-- Versão mobile (cartões simples: nome/telefone + badge de status) --}}
  <div class="d-md-none mt-3">
    <div class="bg-white border rounded shadow-sm p-3 mb-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold">Fulano de Tal</div>
          <div class="small text-muted">ID 001 • (55) 5555-5555</div>
        </div>
        <span class="badge bg-success"><i class="bi bi-check2 me-1"></i>Presente</span>
      </div>
    </div>

    <div class="bg-white border rounded shadow-sm p-3 mb-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold">Ciclano da Silva</div>
          <div class="small text-muted">ID 002 • (55) 9888-7777</div>
        </div>
        <span class="badge bg-danger"><i class="bi bi-x-lg me-1"></i>Falta</span>
      </div>
    </div>

    <div class="bg-white border rounded shadow-sm p-3 mb-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold">Beltrano Alves</div>
          <div class="small text-muted">ID 003 • (55) 9777-8888</div>
        </div>
        <span class="badge bg-success"><i class="bi bi-check2 me-1"></i>Presente</span>
      </div>
    </div>
  </div>

</div>
@endsection
