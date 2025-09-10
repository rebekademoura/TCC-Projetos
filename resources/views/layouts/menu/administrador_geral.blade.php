<style>
  .menuInstituicao .nav-link { margin-bottom: .5rem; }
</style>

<div class="menuInstituicao d-flex flex-column h-100">
  {{-- user --}}
  <a href="{{route('perfil.editar')}}" class="nav-link text-start text-white d-flex align-items-center">
    <i class="bi bi-person-circle"></i>
    <span class="link-text">Usuario</span>
  </a>

  <a href="{{route('index')}}" class="nav-link text-start d-flex align-items-center @if(request()->routeIs('home')) active @endif">
    <i class="bi bi-house-door-fill"></i>
    <span class="link-text">Página inicial</span>
  </a>

  <a href="{{route('perfil.admin_geral')}}" class="nav-link text-start d-flex align-items-center">
    <i class="bi bi-folder"></i>
    <span class="link-text">Meus Projetos</span>
  </a>

  <a href="{{route('projetos.cadastrar')}}" class="nav-link text-start d-flex align-items-center">
    <i class="bi bi-calendar-plus"></i>
    <span class="link-text">Adicionar projeto</span>
  </a>

  <a href="{{route('gestao.permissoes')}}" class="nav-link text-start d-flex align-items-center">
    <i class="bi bi-shield-lock"></i>
  <span class="link-text">Permissões</span>
  </a>

  <a href="{{route('gestao.logs')}}" class="nav-link text-start d-flex align-items-center">
    <i class="bi bi-journal-text"></i>
    <span class="link-text">Logs</span>
  </a>

  <a href="#" class="nav-link mt-auto text-start d-flex align-items-center">
    <i class="bi bi-box-arrow-left"></i>
    <span class="link-text">Sair</span>
  </a>
</div>