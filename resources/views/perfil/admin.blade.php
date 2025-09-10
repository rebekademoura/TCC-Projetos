@extends('layouts.menu_perfis')

@section('title', 'Perfil Admin Geral')

@section('content')
<div class="container-fluid px-3 px-sm-5 py-5">
  <div class="row">
    <div class="col ps-4">

      {{-- ===================== Seção: Projetos para homologar ===================== --}}
      <div class="border rounded p-3 mb-5 bg-white">
        <h4 class="text-center mb-4 border-bottom pb-2">Projetos para homologar</h4>

        {{-- ===== Mobile: botão para abrir filtros ===== --}}
        <div class="d-md-none mb-2">
          <button class="btn btn-outline-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#phFiltersMobile" aria-expanded="false" aria-controls="phFiltersMobile">
            <i class="bi bi-funnel me-2"></i>Filtros
          </button>

          <div class="collapse mt-2" id="phFiltersMobile">
            <form method="GET" class="row g-2">
              <div class="col-12">
                <label for="ph_projeto_sm" class="form-label">Projeto</label>
                <input id="ph_projeto_sm" name="ph_projeto" type="text" value="{{ request('ph_projeto') }}" class="form-control" placeholder="Nome do projeto">
              </div>
              <div class="col-12">
                <label for="ph_categoria_sm" class="form-label">Categoria</label>
                <select id="ph_categoria_sm" name="ph_categoria" class="form-select">
                  <option value="" {{ request('ph_categoria')==='' ? 'selected' : '' }}>Todas as categorias</option>
                  <option value="saude"     {{ request('ph_categoria')==='saude'     ? 'selected' : '' }}>Saúde</option>
                  <option value="educacao"  {{ request('ph_categoria')==='educacao'  ? 'selected' : '' }}>Educação</option>
                  <option value="ambiental" {{ request('ph_categoria')==='ambiental' ? 'selected' : '' }}>Ambiental</option>
                </select>
              </div>
              <div class="col-12">
                <label for="ph_status_sm" class="form-label">Status</label>
                <select id="ph_status_sm" name="ph_status" class="form-select">
                  <option value="" {{ request('ph_status')==='' ? 'selected' : '' }}>Todos</option>
                  <option value="aguardando" {{ request('ph_status')==='aguardando' ? 'selected' : '' }}>Aguardando homologação</option>
                  <option value="aprovado"   {{ request('ph_status')==='aprovado'   ? 'selected' : '' }}>Aprovado</option>
                  <option value="reprovado"  {{ request('ph_status')==='reprovado'  ? 'selected' : '' }}>Reprovado</option>
                  <option value="correcao"   {{ request('ph_status')==='correcao'   ? 'selected' : '' }}>Necessária correção</option>
                </select>
              </div>
              <div class="col-6 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i> Filtrar</button>
              </div>
              <div class="col-6 d-grid">
                <a href="{{ url()->current() }}" class="btn btn-outline-secondary">Limpar</a>
              </div>
            </form>
          </div>
        </div>

        {{-- ===== Desktop: filtros em linha ===== --}}
        <form method="GET" class="row g-2 mb-3 align-items-end d-none d-md-flex">
          <div class="col-md-4">
            <label for="ph_projeto_md" class="form-label">Projeto</label>
            <input id="ph_projeto_md" name="ph_projeto" type="text" value="{{ request('ph_projeto') }}" class="form-control" placeholder="Nome do projeto">
          </div>
          <div class="col-md-4">
            <label for="ph_categoria_md" class="form-label">Categoria</label>
            <select id="ph_categoria_md" name="ph_categoria" class="form-select">
              <option value="" {{ request('ph_categoria')==='' ? 'selected' : '' }}>Todas as categorias</option>
              <option value="saude"     {{ request('ph_categoria')==='saude'     ? 'selected' : '' }}>Saúde</option>
              <option value="educacao"  {{ request('ph_categoria')==='educacao'  ? 'selected' : '' }}>Educação</option>
              <option value="ambiental" {{ request('ph_categoria')==='ambiental' ? 'selected' : '' }}>Ambiental</option>
            </select>
          </div>
          <div class="col-md-2">
            <label for="ph_status_md" class="form-label">Status</label>
            <select id="ph_status_md" name="ph_status" class="form-select">
              <option value="" {{ request('ph_status')==='' ? 'selected' : '' }}>Todos</option>
              <option value="aguardando" {{ request('ph_status')==='aguardando' ? 'selected' : '' }}>Aguardando</option>
              <option value="aprovado"   {{ request('ph_status')==='aprovado'   ? 'selected' : '' }}>Aprovado</option>
              <option value="reprovado"  {{ request('ph_status')==='reprovado'  ? 'selected' : '' }}>Reprovado</option>
              <option value="correcao"   {{ request('ph_status')==='correcao'   ? 'selected' : '' }}>Correção</option>
            </select>
          </div>
          <div class="col-md-2 d-grid">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i> Filtrar</button>
          </div>
        </form>

        {{-- ===== Cabeçalho Desktop ===== --}}
        <div class="d-none d-md-block">
          <div class="row fw-bold border-bottom pb-2 mb-3 text-center">
            <div class="col-md-3">Nome do Projeto</div>
            <div class="col-md-2">Status</div>
            <div class="col-md-5">Descrição</div>
            <div class="col-md-2">Opção</div>
          </div>

          {{-- Linha de edição (exemplo) --}}
          <div class="row align-items-start gy-2 py-2 border-top">
            <div class="col-md-3">
              <input type="text" class="form-control" placeholder="Nome do Projeto">
            </div>
            <div class="col-md-2">
              <input type="text" class="form-control" value="Aguardando homologação" readonly>
            </div>
            <div class="col-md-5">
              <textarea class="form-control" rows="2" placeholder="Escreva aqui sua observação..."></textarea>
            </div>
            <div class="col-md-2">
              <select class="form-select">
                <option selected>Escolha uma opção</option>
                <option value="aprovado">Aprovado</option>
                <option value="reprovado">Reprovado</option>
                <option value="correcao">Necessária correção</option>
              </select>
            </div>
          </div>
        </div>

        {{-- ===== Listagem Mobile: cartões ===== --}}
        <div class="d-md-none">
          <div class="border rounded p-3 mb-2 bg-white">
            <div class="fw-semibold mb-1">Projeto (nome)</div>

            <div class="mb-2">
              <span class="fw-semibold">Status:</span>
              <span class="badge bg-warning text-dark align-middle ms-1">Aguardando homologação</span>
            </div>

            <div class="mb-2">
              <label class="form-label mb-1">Observação</label>
              <textarea class="form-control" rows="2" placeholder="Escreva aqui sua observação..."></textarea>
            </div>

            <div>
              <label class="form-label mb-1">Opção</label>
              <select class="form-select">
                <option selected>Escolha uma opção</option>
                <option value="aprovado">Aprovado</option>
                <option value="reprovado">Reprovado</option>
                <option value="correcao">Necessária correção</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      {{-- ===================== /Projetos para homologar ===================== --}}

      {{-- ===================== Seção: Buscar Projetos ===================== --}}
      <div class="border rounded p-3 bg-white">
        <h4 class="text-center mb-4 border-bottom pb-2">Buscar Projetos</h4>

        {{-- ===== Mobile: botão para abrir filtros ===== --}}
        <div class="d-md-none mb-2">
          <button class="btn btn-outline-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#bpFiltersMobile" aria-expanded="false" aria-controls="bpFiltersMobile">
            <i class="bi bi-funnel me-2"></i>Filtros
          </button>

          <div class="collapse mt-2" id="bpFiltersMobile">
            <form method="GET" class="row g-2">
              <div class="col-12">
                <label for="bp_de_sm" class="form-label">De</label>
                <input id="bp_de_sm" type="date" name="de" value="{{ request('de') }}" class="form-control">
              </div>
              <div class="col-12">
                <label for="bp_ate_sm" class="form-label">Até</label>
                <input id="bp_ate_sm" type="date" name="ate" value="{{ request('ate') }}" class="form-control">
              </div>
              <div class="col-12">
                <label for="bp_status_sm" class="form-label">Status</label>
                <select id="bp_status_sm" name="status" class="form-select">
                  <option value="" {{ request('status')==='' ? 'selected' : '' }}>Todos</option>
                  <option value="aprovado"  {{ request('status')==='aprovado'  ? 'selected' : '' }}>Aprovado</option>
                  <option value="reprovado" {{ request('status')==='reprovado' ? 'selected' : '' }}>Reprovado</option>
                  <option value="atualizado" {{ request('status')==='atualizado' ? 'selected' : '' }}>Atualizado</option>
                </select>
              </div>
              <div class="col-12">
                <label for="bp_busca_sm" class="form-label">Projeto</label>
                <input id="bp_busca_sm" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar pelo nome do projeto...">
              </div>
              <div class="col-6 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i> Filtrar</button>
              </div>
              <div class="col-6 d-grid">
                <a href="{{ url()->current() }}" class="btn btn-outline-secondary">Limpar</a>
              </div>
            </form>
          </div>
        </div>

        {{-- ===== Desktop: filtros em linha ===== --}}
        <form method="GET" class="row g-2 mb-3 align-items-end d-none d-md-flex">
          <div class="col-md-2">
            <label for="bp_de_md" class="form-label">De</label>
            <input id="bp_de_md" type="date" name="de" value="{{ request('de') }}" class="form-control">
          </div>
          <div class="col-md-2">
            <label for="bp_ate_md" class="form-label">Até</label>
            <input id="bp_ate_md" type="date" name="ate" value="{{ request('ate') }}" class="form-control">
          </div>
          <div class="col-md-3">
            <label for="bp_status_md" class="form-label">Status</label>
            <select id="bp_status_md" name="status" class="form-select">
              <option value="" {{ request('status')==='' ? 'selected' : '' }}>Todos</option>
              <option value="aprovado"  {{ request('status')==='aprovado'  ? 'selected' : '' }}>Aprovado</option>
              <option value="reprovado" {{ request('status')==='reprovado' ? 'selected' : '' }}>Reprovado</option>
              <option value="atualizado" {{ request('status')==='atualizado' ? 'selected' : '' }}>Atualizado</option>
            </select>
          </div>
          <div class="col-md-3">
            <label for="bp_busca_md" class="form-label">Projeto</label>
            <input id="bp_busca_md" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar pelo nome do projeto...">
          </div>
          <div class="col-md-2 d-grid">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i> Filtrar</button>
          </div>
        </form>

        {{-- ===== Cabeçalho dos resultados (desktop) ===== --}}
        <div class="d-none d-md-block">
          <div class="row fw-bold border-bottom pb-2 mb-3 text-center">
            <div class="col-md-4">Projeto</div>
            <div class="col-md-2">Status</div>
            <div class="col-md-4">Descrição</div>
            <div class="col-md-2">Ações</div>
          </div>

          {{-- Exemplo de linha de resultado (substitua por loop @foreach) --}}
          <div class="row align-items-center py-2 border-top">
            <div class="col-md-4">Projeto X</div>
            <div class="col-md-2">Aprovado</div>
            <div class="col-md-4">Resumo/observação do projeto…</div>
            <div class="col-md-2 d-flex gap-2 justify-content-md-end">
              <button class="btn btn-outline-secondary btn-sm">Ver</button>
              <button class="btn btn-outline-primary btn-sm">Editar</button>
            </div>
          </div>
        </div>

        {{-- ===== Resultados em cards (mobile) ===== --}}
        <div class="d-md-none">
          <div class="border rounded p-3 mb-2 bg-white">
            <div class="fw-semibold mb-1">Projeto X</div>
            <div class="mb-2">
              <span class="fw-semibold">Status:</span>
              <span class="badge bg-success align-middle ms-1">Aprovado</span>
            </div>
            <p class="mb-3 text-muted">Resumo/observação do projeto…</p>
            <div class="d-flex gap-2">
              <button class="btn btn-outline-secondary btn-sm flex-fill">Ver</button>
              <button class="btn btn-outline-primary btn-sm flex-fill">Editar</button>
            </div>
          </div>
        </div>
      </div>
      {{-- ===================== /Buscar Projetos ===================== --}}

    </div>
  </div>
</div>
@endsection
