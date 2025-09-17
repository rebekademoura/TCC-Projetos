@extends('layouts.menu_principal')

@section('title', 'Perfil Instituição')

@section('content')

<style>
  /* Fundo de herói com imagem pública (Pexels) */
  .hero-bg{
    background: var(--hero-img) center/cover no-repeat;
  }
  /* (opcional) se quiser um leve zoom estático, descomente:
  .hero-bg{ transform: scale(1.02); }
  */

  /* Garantir leitura do texto em telas muito claras (fallback) */
  .hero-overlay{
    background-color: rgba(0,0,0,.40);
  }
</style>

  {{-- Seção “+ Projetos” --}}
<section class="mb-5" style="min-height: 100vh;">
  <div class="position-relative text-center text-white overflow-hidden" style="height: 400px;">
    <!-- Fundo com imagem pública -->
    <div class="hero-bg position-absolute top-0 start-0 w-100 h-100"
         style="--hero-img: url('https://images.pexels.com/photos/5029929/pexels-photo-5029929.jpeg?auto=compress&cs=tinysrgb&w=1920&h=800'); z-index:0;">
    </div>

    <!-- Overlay escura -->
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay" style="z-index:1;"></div>

    <!-- Conteúdo -->
    <div class="position-relative d-flex flex-column justify-content-center align-items-center h-100" style="z-index:2;">
      <h1 class="fw-bold display-4">+ Projetos</h1>
      <p class="lead mt-2">Junte-se ao +Projetos e transforme sonhos em ações que impactam vidas.</p>
    </div>
  </div>

  <!-- Faixa com chamada e botões -->
  <div class="bg-white text-center py-4">
    <p class="mb-3 fw-medium">Pronto para fazer parte dessa mudança?</p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a href="{{route('login_cadastro')}}" class="btn btn-dark px-4">Quero participar</a>
      <a href="{{ route('projetos.busca') }}" class="btn btn-danger d-flex align-items-center gap-2 px-4">
        <i class="bi bi-search"></i> Buscar Projetos
      </a>
    </div>
  </div>
</section>

{{-- Seção “Categorias” --}}
<section class="py-5" style="background-color: #422a00ff; min-height: 100vh;">
  <div class="container px-3 px-md-5 d-flex flex-column justify-content-center h-100">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <h2 class="fw-bold mb-3 text-light">Categorias</h2>
        <p class="lead text-700 text-light">
          Desafie-se, faça amigos e aprenda enquanto faz a diferença!<br>
          Escolha um projeto e transforme seu tempo livre em oportunidade de crescimento e diversão.
        </p>
      </div>
    </div>

    <!-- Cards das categorias -->
    <div class="row mt-4 gy-4">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow position-relative">
          <div class="card-body">
            <h5 class="card-title d-flex align-items-center gap-2">
              <i class="bi bi-dribbble text-primary"></i> Esportes
            </h5>
            <p class="card-text">Projetos esportivos que promovem integração, disciplina e bem-estar para jovens.</p>
            <a href="{{ route('projetos.busca', ['categoria' => 'esportes']) }}" class="btn btn-outline-primary w-100 stretched-link">
              <i class="bi bi-arrow-right-circle"></i> Clique para saber mais
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow">
          <div class="card-body">
            <h5 class="card-title d-flex align-items-center gap-2">
              <i class="bi bi-book text-success"></i> Ensino
            </h5>
            <p class="card-text">Envolva-se em projetos educacionais e ajude a transformar o futuro de outras pessoas.</p>
            <a href="{{ route('projetos.busca', ['categoria' => 'ensino']) }}" class="btn btn-outline-primary w-100 stretched-link">
              <i class="bi bi-arrow-right-circle"></i> Clique para saber mais
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow">
          <div class="card-body">
            <h5 class="card-title d-flex align-items-center gap-2">
              <i class="bi bi-grid-3x3-gap text-warning"></i> Outras Categorias
            </h5>
            <p class="card-text">
              Projetos nas áreas de arte, saúde, tecnologia, espiritualidade, negócios e mais.
            </p>
            <a href="{{ route('projetos.busca') }}" class="btn btn-warning d-flex align-items-center justify-content-center gap-2 text-dark w-100">
              <i class="bi bi-search"></i> Buscar Projetos
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Sessão de Projetos --}}
<section class="py-5 bg-white">
  <div class="container px-3 px-md-5">
    <div class="text-center mb-5">
      <h1>Projetos</h1>
      <p class="text-muted">
        Descubra os projetos que estão transformando vidas hoje e escolha o melhor para você.
      </p>
    </div>
    <div class="row gy-4">
      @for ($i = 0; $i < 3; $i++)
        <div class="col-md-4">
          @include('componentes.card_projeto')
        </div>
      @endfor
    </div>
  </div>
</section>

@endsection
