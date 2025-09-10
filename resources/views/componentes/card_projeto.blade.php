<style>
  .project-card {
    transition: transform .3s, box-shadow .3s;
  }
  .project-card:hover {
    transform: scale(1.05);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);
    z-index: 10;
  }
</style>

<div class="card project-card shadow-sm border-0 rounded-3" style="width: 18rem;">
  <!-- Imagem / placeholder -->
  <div class="bg-secondary d-flex justify-content-center align-items-center" style="height: 150px;">
    <i class="bi bi-image" style="font-size: 2rem; color: rgba(0,0,0,.3);"></i>
  </div>

  <!-- Conteúdo -->
  <div class="card-body">
    <h5 class="card-title fw-bold">Título do projeto</h5>
    <p class="card-text text-muted small mb-0">
      Descrição, descrição, descrição, descrição,<br>
      descrição, descrição, descrição, descrição
    </p>
  </div>

  <!-- Lista de ícones e infos -->
  <ul class="list-group list-group-flush">
    <li class="list-group-item d-flex align-items-center py-2">
      <i class="bi bi-calendar-event me-2 text-muted"></i>
      <small class="text-muted">00/00/0000 – 00:00</small>
    </li>
    <li class="list-group-item d-flex align-items-center py-2">
      <i class="bi bi-person-circle me-2 text-muted"></i>
      <small class="text-muted">Nome do Responsável</small>
    </li>
  </ul>

  <!-- Botão -->
  <div class="card-footer bg-light border-0 py-2 text-center">
    <a href="{{ route('projetos.index') }}" class="btn btn-dark w-100 d-block text-white text-center">Ver Detalhes</a>  
  </div>
</div>
