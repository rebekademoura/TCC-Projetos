{{-- resources/views/layouts/base_menu.blade.php --}}
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','Mais Projetos')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
  <!-- Bootstrap Icons -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    rel="stylesheet"
  >
  <!-- Seu CSS customizado -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

  <nav class="navbar navbar-expand-md navbar-dark bg-dark">
    <div class="container">
      {{-- Brand --}}
      <a class="navbar-brand" href="{{route('index')}}">+ Projetos</a>

      {{-- Toggler para mobile --}}
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarMenu"
        aria-controls="navbarMenu"
        aria-expanded="false"
        aria-label="Alternar navegação"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      {{-- Itens do menu --}}
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav align-items-center">
          {{-- “Cidade” em branco e sem sublinhado --}}
          <li class="nav-item dropdown">
            <a
              class="nav-link dropdown-toggle text-white text-decoration-none d-flex align-items-center"
              href="#"
              id="cityDropdown"
              role="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <i class="bi bi-building me-1"></i>
              {{ session('city','Cidade') }}
            </a>
            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="cityDropdown">
              {{-- sem itens por enquanto --}}
            </ul>
          </li>

          {{-- “+ Ver mais projetos” em branco e sem sublinhado --}}
          <li class="nav-item">
            <a
              class="nav-link text-white text-decoration-none"
              href="#"
            >
              + Ver mais projetos
            </a>
          </li>
        </ul>

        {{-- Botões à direita --}}
        <div class="d-flex ms-auto mt-3 mt-md-0">
          @guest
            <a href="{{route('login_cadastro')}}"    class="btn btn-outline-light me-2">Entrar</a>
            <a href="{{route('login_cadastro')}}" class="btn btn-primary">Cadastrar-se</a>
          @else
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-outline-light">Sair</button>
            </form>
          @endguest
        </div>
      </div>
    </div>
  </nav>

  <main class="conteiner">
    @yield('content')
  </main>

    {{-- Rodapé --}}
    @include('layouts.rodape')

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
