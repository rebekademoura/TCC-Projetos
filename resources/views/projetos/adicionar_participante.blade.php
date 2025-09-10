@extends('layouts.menu_perfis')
@section('title', 'Cadastro de Participante')

@section('content')

<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb bg-light px-3 py-2 rounded">
    <li class="breadcrumb-item">
      <a href="{{ route('perfil.instituicao') }}" class="text-decoration-none fw-semibold">
        <i class="bi bi-folder-fill me-1"></i> Meus Projetos
      </a>
    </li>
    <li class="breadcrumb-item active fw-semibold" aria-current="page">
      <i class="bi bi-person-plus-fill me-1"></i> Adicionar participante ao projeto
    </li>
  </ol>
</nav>

<div class="container px-3 px-md-4 py-4">
  <form action="#" method="POST" novalidate>
    @csrf

    <div class="card bg-white border rounded shadow-sm">
      {{-- Cabeçalho --}}
      <div class="card-header bg-white border-0 pt-4 pb-3">
        <h5 class="mb-1 fw-semibold">Dados do Participante</h5>
        <small class="text-muted">Preencha os campos abaixo. Campos marcados com <span class="text-danger">*</span> são obrigatórios.</small>
      </div>

      {{-- Corpo --}}
      <div class="card-body pt-0">
        <div class="row g-3 g-md-4">

          {{-- Nome --}}
          <div class="col-12">
            <label class="form-label fw-semibold">Nome do participante <span class="text-danger">*</span></label>
            <input
              type="text"
              name="nome_participante"
              class="form-control @error('nome_participante') is-invalid @enderror"
              placeholder="Ex.: Maria Silva"
              value="{{ old('nome_participante') }}"
              required
            >
            @error('nome_participante') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Telefone participante --}}
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Telefone do participante</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-telephone"></i></span>
              <input
                type="tel"
                name="telefone_participante"
                class="form-control @error('telefone_participante') is-invalid @enderror"
                placeholder="(00) 90000-0000"
                inputmode="numeric"
                value="{{ old('telefone_participante') }}"
              >
              @error('telefone_participante') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
          </div>

          {{-- Idade --}}
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Idade do participante <span class="text-danger">*</span></label>
            <input
              type="number"
              name="idade_participante"
              class="form-control @error('idade_participante') is-invalid @enderror"
              placeholder="Ex.: 16"
              min="0" max="120"
              value="{{ old('idade_participante') }}"
              required
            >
            @error('idade_participante') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Email --}}
          <div class="col-12">
            <label class="form-label fw-semibold">Email do participante</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input
                type="email"
                name="email_participante"
                class="form-control @error('email_participante') is-invalid @enderror"
                placeholder="nome@email.com"
                value="{{ old('email_participante') }}"
              >
              @error('email_participante') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
          </div>

          <hr class="my-2">

          {{-- Responsável --}}
          <div class="col-12">
            <label class="form-label fw-semibold">Responsável</label>
            <input
              type="text"
              name="responsavel"
              class="form-control @error('responsavel') is-invalid @enderror"
              placeholder="Ex.: João Souza"
              value="{{ old('responsavel') }}"
            >
            @error('responsavel') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Telefone responsável --}}
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Telefone do responsável</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-telephone"></i></span>
              <input
                type="tel"
                name="telefone_responsavel"
                class="form-control @error('telefone_responsavel') is-invalid @enderror"
                placeholder="(00) 90000-0000"
                inputmode="numeric"
                value="{{ old('telefone_responsavel') }}"
              >
              @error('telefone_responsavel') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
          </div>

          {{-- Observações (mantido, só UI) --}}
          <div class="col-12">
            <label class="form-label fw-semibold">Observações</label>
            <textarea
              name="observacoes"
              rows="3"
              class="form-control @error('observacoes') is-invalid @enderror"
              placeholder="Informações adicionais, restrições, preferências, etc."
            >{{ old('observacoes') }}</textarea>
            @error('observacoes') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Senha (somente leitura, visual) --}}
          <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Senha de acesso do participante</label>
            <small class="text-danger d-block mb-1">*Repassar senha ao participante</small>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-key"></i></span>
              <input
                type="text"
                name="senha_participante"
                class="form-control @error('senha_participante') is-invalid @enderror"
                placeholder="Gerada automaticamente"
                value="{{ old('senha_participante','AKNio90asn(nO8') }}"
                readonly
              >
              @error('senha_participante') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
          </div>

          {{-- Vínculo a projeto (UI) --}}
          <div class="col-12">
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" id="checkVincular" checked>
              <label class="form-check-label fw-semibold" for="checkVincular">
                Vincular a um projeto
              </label>
            </div>

            <div class="row g-2">
              <div class="col-12 col-md-8">
                <label class="form-label">Projeto</label>
                <select id="selectProjeto" name="projeto" class="form-select">
                  <option value="" selected>Selecionar um projeto</option>
                  <option>Projeto Esportes — Turma A</option>
                  <option>Reforço Escolar — Turma 1</option>
                  <option>Horta Comunitária</option>
                  <option>Música & Cidadania</option>
                </select>
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label">Categoria (opcional)</label>
                <select id="selectCategoria" name="categoria" class="form-select">
                  <option value="" selected>Todas</option>
                  <option>Esportes</option>
                  <option>Educação</option>
                  <option>Meio Ambiente</option>
                  <option>Cultura</option>
                </select>
              </div>
            </div>
          </div>

        </div>
      </div>

      {{-- Rodapé --}}
      <div class="card-footer bg-white border-0 py-3">
        <div class="d-flex gap-2 justify-content-end">
          <a href="#" class="btn btn-light">
            <i class="bi bi-arrow-left-short me-1"></i>Cancelar
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check2-circle me-1"></i>Salvar cadastro
          </button>
        </div>
      </div>
    </div>
  </form>
</div>

{{-- JS opcional só para UI: desabilitar selects quando desmarcar "Vincular a um projeto" --}}
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const check = document.getElementById('checkVincular');
    const proj  = document.getElementById('selectProjeto');
    const cat   = document.getElementById('selectCategoria');
    const toggle = () => {
      const off = !check.checked;
      proj.disabled = off;
      cat.disabled  = off;
    };
    check.addEventListener('change', toggle);
    toggle();
  });
</script>
@endsection
