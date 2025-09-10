@extends('layouts.menu_principal')

@section('title', 'Login / Cadastro')

@section('content')
<div class="bg-page min-vh-100 d-flex align-items-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-10">
        <div class="bg-white rounded shadow p-4">

          {{-- Nav Pills --}}
          <ul class="nav nav-pills mb-4 justify-content-center" id="authTab" role="tablist">
            <li class="nav-item" role="presentation">
              <button
                class="nav-link active"
                id="login-tab"
                data-bs-toggle="pill"
                data-bs-target="#login-pane"
                type="button"
                role="tab"
                aria-controls="login-pane"
                aria-selected="true"
              >
                Login
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button
                class="nav-link"
                id="register-tab"
                data-bs-toggle="pill"
                data-bs-target="#register-pane"
                type="button"
                role="tab"
                aria-controls="register-pane"
                aria-selected="false"
              >
                Cadastro
              </button>
            </li>
          </ul>

          {{-- Tab Content --}}
          <div class="tab-content" id="authTabContent">
            {{-- LOGIN --}}
            <div
              class="tab-pane fade show active"
              id="login-pane"
              role="tabpanel"
              aria-labelledby="login-tab"
            >
              <div class="row g-4">
                <div class="col-12 col-md-6">
                  <h2 class="text-primary mb-2">Login</h2>
                  <p class="text-body">
                    Bem-vindo de volta! Explore novos projetos ou dê vida à sua ideia cadastrando seu próprio projeto.
                    <a href="{{ route('index') }}">voltar a página inicial</a>  
                </p>
                </div>
                <div class="col-12 col-md-6">
                  <form method="POST" action="">
                    @csrf
                    <div class="mb-3">
                      <input type="text" name="documento" class="form-control" placeholder="CPF ou CNPJ" required>
                    </div>
                    <div class="mb-3">
                      <input type="password" name="senha" class="form-control" placeholder="Senha" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                  </form>
                </div>
              </div>
            </div>

            {{-- CADASTRO --}}
            <div
              class="tab-pane fade"
              id="register-pane"
              role="tabpanel"
              aria-labelledby="register-tab"
            >
              <h2 class="text-primary mb-3">Cadastro</h2>
              <p class="text-body mb-4">
                +Projetos, mais impacto: crie sua conta e faça parte de algo incrível! Tem uma ideia? Cadastre seu projeto e transforme sonhos em realidade.
                <a href="{{ route('index') }}">voltar a página inicial</a>
              </p>
              <form method="POST" action="">
                @csrf

                <div class="mb-3">
                    <select name="participacao" class="form-select" required>
                        <option value="" disabled selected>Participação</option>
                        <option value="cadastro_projeto">Quero cadastrar projeto</option>
                        <option value="participar_projeto">Quero participar de projeto</option>
                    </select>
                </div>

                <div class="row g-3">
                  {{-- CPF/CNPJ e Nome --}}
                  <div class="col-12 col-md-6">
                    <input type="text" name="documento" class="form-control" placeholder="CPF ou CNPJ" required>
                  </div>
                  <div class="col-12 col-md-6">
                    <input type="text" name="nome" class="form-control" placeholder="Nome completo" required>
                  </div>

                  {{-- Telefone e Email --}}
                  <div class="col-12 col-md-6">
                    <input type="tel" name="telefone" class="form-control" placeholder="Telefone para contato" required>
                  </div>
                  <div class="col-12 col-md-6">
                    <input type="email" name="email" class="form-control" placeholder="Email para contato" required>
                  </div>

                  {{-- Senha e Confirmação --}}
                  <div class="col-12 col-md-6">
                    <input type="password" name="senha" class="form-control" placeholder="Senha" required>
                  </div>
                  <div class="col-12 col-md-6">
                    <input type="password" name="confirmacao" class="form-control" placeholder="Confirmação de senha" required>
                  </div>
                </div>

                <div class="mt-4 mb-3">
                  <a href="#" class="btn btn-secondary w-100">
                    Termos e Políticas de Privacidade
                  </a>
                </div>

                <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
              </form>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
