{{-- resources/views/layouts/base_menu.blade.php --}}
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','Mais Projetos')</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  <style>
    :root {
      --sidebar-width: 240px;
      --sidebar-collapsed-width: 72px;
      --sidebar-bg: #1e293b;
      --toggle-bg: #3b82f6;
      --item-hover: rgba(255,255,255,0.1);
    }
    aside.sidebar { position: fixed; top:0; left:0; height:100vh; width:var(--sidebar-width); background:var(--sidebar-bg); color:#fff; display:flex; flex-direction:column; transition:width .2s; z-index:1000; }
    aside.sidebar.sidebar-collapsed { width:var(--sidebar-collapsed-width); }
    aside.sidebar .link-text { white-space:nowrap; }
    aside.sidebar.sidebar-collapsed .link-text { display:none; }
    .sidebar-header { display:flex; align-items:center; padding:1rem; gap:.75rem; }
    .app-icon { width:40px; height:40px; background:var(--toggle-bg); border-radius:.5rem; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:1.3rem; }
    .app-name { font-size:1.1rem; font-weight:600; }
    .sidebar-nav a { display:flex; align-items:center; gap:.75rem; padding:.75rem 1rem; color:#cbd5e1; text-decoration:none; transition:background .2s,color .2s; }
    .sidebar-nav a:hover { background:var(--item-hover); color:#fff; }
    .sidebar-nav a.active { background:var(--toggle-bg); color:#fff; }
    .sidebar-nav i { font-size:1.25rem; flex-shrink:0; }
    #sidebarToggle { margin:.5rem; background:var(--toggle-bg); border:none; color:#fff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:transform .2s; align-self:flex-end; }
    #sidebarToggle:hover { transform:scale(1.1); }
    @media (min-width:768px){ main{ margin-left:var(--sidebar-width); transition:margin-left .2s; padding:2rem; } aside.sidebar.sidebar-collapsed ~ main{ margin-left:var(--sidebar-collapsed-width); } }
    @media (max-width:767.98px){ main{ margin-left:0; padding:2rem; } }
    .offcanvas-custom{ --bs-offcanvas-width:var(--sidebar-width); background:var(--sidebar-bg); color:#fff; }
    .offcanvas-custom .offcanvas-header{ border-bottom:1px solid rgba(255,255,255,0.1); }
    .offcanvas-custom .offcanvas-body{ padding:0; }
    .offcanvas-custom .sidebar-nav a{ color:#cbd5e1; }
    .offcanvas-custom .sidebar-nav a:hover, .offcanvas-custom .sidebar-nav a.active{ background:var(--item-hover); color:#fff; }
  </style>
</head>
<body class="bg-light">

  @php $tipoUsuario = 'usuarioAdminGeral'; @endphp
  {{-- tipos: participante | usuarioNormal | usuarioAdministrador | usuarioAdminGeral --}}

  {{-- Mobile: botão para abrir offcanvas --}}
  <div class="d-md-none position-fixed top-0 start-0 m-3" style="z-index:1100;">
    <button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
      <i class="bi bi-list"></i>
    </button>
  </div>

  {{-- Mobile Offcanvas --}}
  <div class="offcanvas offcanvas-start offcanvas-custom d-md-none" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title text-white">Mais Projetos</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <aside class="sidebar">
        <div class="sidebar-header">
          <div class="app-icon"><i class="bi bi-folder"></i></div>
          <div class="app-name link-text">Mais Projetos</div>
        </div>
        <nav class="sidebar-nav flex-grow-1">
          @if ($tipoUsuario === 'usuarioNormal')
            @include('layouts.menu.instituicao')
          @elseif ($tipoUsuario === 'usuarioAdministrador')
            @include('layouts.menu.administrador')
          @elseif ($tipoUsuario === 'usuarioAdminGeral')
            @include('layouts.menu.administrador_geral')
          @else
            @include('layouts.menu.participante')
          @endif
        </nav>
      </aside>
    </div>
  </div>

  {{-- Desktop Sidebar --}}
  <aside class="sidebar d-none d-md-flex sidebar-open">
    <div class="sidebar-header">
      <div class="app-icon"><i class="bi bi-folder"></i></div>
      <div class="app-name link-text">Mais Projetos</div>
    </div>
    <button id="sidebarToggle"><i class="bi bi-chevron-left"></i></button>
    <nav class="sidebar-nav flex-grow-1">
      @if ($tipoUsuario === 'usuarioNormal')
        @include('layouts.menu.instituicao')
      @elseif ($tipoUsuario === 'usuarioAdministrador')
        @include('layouts.menu.administrador')
      @elseif ($tipoUsuario === 'usuarioAdminGeral')
        @include('layouts.menu.administrador_geral')
      @else
        @include('layouts.menu.participante')
      @endif
    </nav>
  </aside>

  <main>
    @yield('content')
  </main>

  <script>
    // Toggle desktop sidebar
    const aside = document.querySelector('aside.sidebar.d-none.d-md-flex');
    const toggle = document.getElementById('sidebarToggle');
    toggle.addEventListener('click', () => {
      aside.classList.toggle('sidebar-collapsed');
      toggle.innerHTML = aside.classList.contains('sidebar-collapsed')
        ? '<i class="bi bi-chevron-right"></i>'
        : '<i class="bi bi-chevron-left"></i>';
    });
  </script>

</body>
</html>
