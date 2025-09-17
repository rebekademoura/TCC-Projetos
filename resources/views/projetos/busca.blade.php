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

  @php
    $categoriaSel = request('categoria');
    $periodoSel   = request('periodo');
  @endphp

  {{-- Filtros + Busca centralizados e seguros --}}
  <form
    method="GET"
    action="{{ route('projetos.busca') }}"
    class="d-flex justify-content-center flex-wrap align-items-center gap-3 px-3 px-md-5 mb-5"
  >
    {{-- Categoria --}}
    <select name="categoria" class="form-select w-auto">
      <option value="">Selecione uma Categoria</option>
      <option value="artistico"   {{ $categoriaSel === 'artistico'   ? 'selected' : '' }}>Artístico</option>
      <option value="empresarial" {{ $categoriaSel === 'empresarial' ? 'selected' : '' }}>Empresarial</option>
      <option value="ensino"      {{ $categoriaSel === 'ensino'      ? 'selected' : '' }}>Ensino</option>
      <option value="esportes"    {{ $categoriaSel === 'esportes'    ? 'selected' : '' }}>Esportes</option>
      <option value="religioso"   {{ $categoriaSel === 'religioso'   ? 'selected' : '' }}>Religioso</option>
      <option value="saude"       {{ $categoriaSel === 'saude'       ? 'selected' : '' }}>Saúde</option>
      <option value="tecnologia"  {{ $categoriaSel === 'tecnologia'  ? 'selected' : '' }}>Tecnologia</option>
    </select>

    {{-- Período --}}
    <select name="periodo" class="form-select w-auto">
      <option value="">Selecione um Período</option>
      <option value="manha" {{ $periodoSel === 'manha' ? 'selected' : '' }}>Manhã</option>
      <option value="tarde" {{ $periodoSel === 'tarde' ? 'selected' : '' }}>Tarde</option>
      <option value="noite" {{ $periodoSel === 'noite' ? 'selected' : '' }}>Noite</option>
    </select>

    {{-- Campo de busca --}}
    <input
      type="text"
      name="busca"
      class="form-control flex-grow-1"
      style="min-width:200px; max-width:400px;"
      placeholder="Busque por um projeto"
      value="{{ request('busca') }}"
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
