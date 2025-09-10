@extends('layouts.menu_perfis')

@section('title', 'Login / Cadastro')

@section('content')
<form method="POST" action="">
  @csrf
  <h3 class="mb-4">Pré-visualização do projeto - Edição do projeto</h3>

  <div class="row g-4">
    <div class="col-12">

      {{-- Módulo 1 --}}
        <div class="row g-3 mb-3 align-items-center">
            <label for="nome" class="col-sm-3 col-form-label text-muted">Nome do projeto</label>
            <div class="col-sm-9">
                <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome do Projeto" required>
            </div>
        </div>

        <div class="row g-3 mb-3 align-items-center">
            <label for="categoria" class="col-sm-3 col-form-label text-muted">Categoria</label>
            <div class="col-sm-9">
                <input type="text" id="categoria" name="categoria" class="form-control" placeholder="Categoria" required>
            </div>
        </div>

        <div class="row g-3 mb-3 align-items-center">
            <label for="responsavel" class="col-sm-3 col-form-label text-muted">Responsável</label>
            <div class="col-sm-9">
                <input type="text" id="responsavel" name="responsavel" class="form-control" placeholder="Nome do Responsável" required>
            </div>
        </div>

        <div class="row g-3 mb-3 align-items-center">
            <label for="tel_responsavel" class="col-sm-3 col-form-label text-muted">Telefone</label>
            <div class="col-sm-9">
                <input type="tel" id="tel_responsavel" name="tel_responsavel" class="form-control" placeholder="Telefone do Responsável" required>
            </div>
        </div>

        <div class="row g-3 mb-3 align-items-center">
            <label for="email_responsavel" class="col-sm-3 col-form-label text-muted">Email</label>
            <div class="col-sm-9">
                <input type="email" id="email_responsavel" name="email_responsavel" class="form-control" placeholder="Email do Responsável" required>
            </div>
        </div>

      {{-- Módulo 2 --}}
      <hr>
      <div class="mb-3">
        <div class="row g-3 mb-3 align-items-center">
            <label for="email_responsavel" class="col-sm-3 col-form-label text-muted">Documentação extra</label>
            <div class="col-sm-9">
                <input type="text" name="endereco" class="form-control mb-2" placeholder="Documentação extra" required>
            </div>
        </div>
        <div class="row g-3 mb-3 align-items-center">
            <label for="email_responsavel" class="col-sm-3 col-form-label text-muted">Custo do projeto</label>
            <div class="col-sm-9">
                <input type="text" name="cidade" class="form-control mt-2" placeholder="Custo do projeto" required>
            </div>
        </div>
      </div>

    {{-- Módulo 3 --}}
      <hr>
      <div class="mb-3">
        <input type="text" name="endereco" class="form-control mb-2" placeholder="Endereço" required>
        <div class="row g-2">
          <div class="col-6">
            <div class="row g-3 mb-3 align-items-center">
                <label for="email_responsavel" class="col-sm-3 col-form-label text-muted">Número</label>
                <div class="col-sm-9">
                    <input type="text" name="numero" class="form-control" placeholder="Número" required>
                </div>
            </div>
          </div>
          <div class="col-6">
            <div class="row g-3 mb-3 align-items-center">
                <label for="email_responsavel" class="col-sm-3 col-form-label text-muted">Bairro</label>
                <div class="col-sm-9">
                    <input type="text" name="bairro" class="form-control" placeholder="Bairro" required>
                </div>
            </div>
          </div>
        </div>

        {{-- Módulo 4 --}}
        <div class="row g-2">
          <div class="col-6">
            <div class="row g-3 mb-3 align-items-center">
                <label for="email_responsavel" class="col-sm-2 col-form-label text-muted">Cidade</label>
                <div class="col-sm-10">
                    <input type="text" name="numero" class="form-control" placeholder="Cidade" required>
                </div>
            </div>
          </div>
          <div class="col-6">
            <div class="row g-3 mb-3 align-items-center">
                <label for="email_responsavel" class="col-sm-3 col-form-label text-muted">Complemento</label>
                <div class="col-sm-9">
                    <input type="text" name="complemento" class="form-control" placeholder="Complemento">
                </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Módulo 5 Período de inscrição --}}
      <div class="mb-3">
        <div class="row g-2 align-items-center">
          <div class="col-auto text-muted">Inscrições de</div>
          <div class="col">
            <input type="date" name="insc_inicio" class="form-control" required>
          </div>
          <div class="col-auto text-muted">até</div>
          <div class="col">
            <input type="date" name="insc_fim" class="form-control" required>
          </div>
        </div>
      </div>

      {{-- Módulo 6 - Datas e Horários --}}
      <div class="mb-3">
        <div class="row g-2 align-items-center">
          <div class="col-auto text-muted">Do dia</div>
          <div class="col">
            <input type="date" name="insc_inicio" class="form-control" required>
          </div>
          <div class="col-auto text-muted">até</div>
          <div class="col">
            <input type="date" name="insc_fim" class="form-control" required>
          </div>
        </div>
      </div>
      <div class="mb-3">
        <div class="row g-2 align-items-center">
          <div class="col-auto text-muted">Das</div>
          <div class="col">
            <input type="time" name="insc_inicio" class="form-control" required>
          </div>
          <div class="col-auto text-muted">ás</div>
          <div class="col">
            <input type="time" name="insc_fim" class="form-control" required>
          </div>
          <div class="col-auto text-muted">horas</div>
        </div>
      </div>

      {{-- Módulo 7 - Participantes e Idade --}}
      <hr>
      <div class="col-12">
            <div class="row g-3 mb-3 align-items-center">
                <label for="email_responsavel" class="col-sm-3 col-form-label text-muted">Quantidade participantes</label>
                <div class="col-sm-9">
                    <input type="text" name="complemento" class="form-control" placeholder="Participantes">
                </div>
            </div>
          </div>
        <div class="mb-3">
        <div class="row g-2 align-items-center">
          <div class="col-auto text-muted">Idade</div>
          <div class="col">
            <input type="number" name="insc_inicio" class="form-control" required>
          </div>
          <div class="col-auto text-muted">até</div>
          <div class="col">
            <input type="number" name="insc_fim" class="form-control" required>
          </div>
        </div>
        </div>

      {{-- Checkboxes --}}
      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="aceito_insc" name="aceito_insc">
        <label class="form-check-label" for="aceito_insc">
          Aceito inscrição de novos participantes após início do projeto
        </label>
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="certificacao" name="certificacao">
        <label class="form-check-label" for="certificacao">
          Projeto terá certificação
        </label>
      </div>

      {{-- Textareas --}}
      <div class="mb-3">
        <label class="form-label">Requisitos</label>
        <textarea name="requisitos" class="form-control" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Observações</label>
        <textarea name="observacoes" class="form-control" rows="3"></textarea>
      </div>
    </div>
  </div>

  {{-- Botão de confirmação --}}
  <div class="mt-4 text-center">
    <button type="submit" class="btn btn-primary">
      Confirmar cadastro do projeto
    </button>
  </div>
</form>

@endsection
