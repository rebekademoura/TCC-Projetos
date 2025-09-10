@extends('layouts.menu_principal')

@section('title', 'Pesquisa de Projetos')

@section('content')
  {{-- Título e subtítulo --}}
  <div class="text-center py-5 px-3 px-md-5">
    <h1 class="fw-bold">Pesquise por um Projeto</h1>
    <p class="lead text-muted">
      Aqui você descobre as melhores oportunidades em projetos incríveis para transformar seu tempo livre em impacto real.
    </p>
  </div>

  {{-- Filtros + Busca centralizados e seguros --}}
  <form
    method="POST"
    action=""
    class="d-flex justify-content-center flex-wrap align-items-center gap-3 px-3 px-md-5 mb-5"
  >
    @csrf

    {{-- Categoria --}}
    <select name="categoria" class="form-select w-auto">
      <option value="">Selecione uma Categoria</option>
      <option value="esportes">Artístico</option>
      <option value="ensino">Empresarial</option>
      <option value="ensino">Ensino</option>
      <option value="esportes">Esportes</option>
      <option value="religioso">Religioso</option>  
      <option value="saude">Saúde</option>
      <option value="tecnologia">Tecnologia</option>
    </select>

    {{-- Período --}}
    <select name="periodo" class="form-select w-auto">
      <option value="">Selecione um Período</option>
      <option value="semana">Manhã</option>
      <option value="mes">Tarde</option>
      <option value="ano">Noite</option>
      {{-- … --}}
    </select>

    {{-- Campo de busca --}}
    <input
      type="text"
      name="busca"
      class="form-control flex-grow-1"
      style="min-width:200px; max-width:400px;"
      placeholder="Busque por um projeto"
      required
    >

    {{-- Botão Buscar --}}
    <button type="submit" class="btn btn-dark">
      Buscar <i class="bi bi-search"></i>
    </button>
  </form>


  <section class="py-5">
    <div class="container px-3 px-md-5">
      <div class="row gy-4">
        @for ($i = 0; $i < 9; $i++)
          <div class="col-md-4">
            @include('componentes.card_projeto')
          </div>
        @endfor
      </div>
    </div>
  </section>
@endsection
