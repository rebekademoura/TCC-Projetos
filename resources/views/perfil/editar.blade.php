@extends('layouts.menu_perfis')

@section('title', 'Login / Cadastro')

@section('content')
<div class="container">

  {{-- Bloco 1: Informações Principais --}}
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title text-primary">Informações Principais</h5>
      <form action="" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Foto de Perfil --}}
        <div class="mb-3">
          <label for="foto_perfil" class="form-label">Foto de Perfil</label><br>
          <input type="file" name="foto_perfil" id="foto_perfil" class="form-control">
        </div>

        {{-- Nome --}}
        <div class="mb-3">
          <label for="nome" class="form-label">Nome</label>
          <input type="text" name="nome" id="nome" class="form-control" value="" required>
        </div>

        {{-- Telefone --}}
        <div class="mb-3">
          <label for="telefone" class="form-label">Telefone</label>
          <input type="text" name="telefone" id="telefone" class="form-control" value="">
        </div>

        {{-- Email --}}
        <div class="mb-3">
          <label for="email" class="form-label">E-mail</label>
          <input type="email" name="email" id="email" class="form-control" value="" required>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Informações</button>
      </form>
    </div>
  </div>

  {{-- Bloco 2: Alterar Senha --}}
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title text-primary">Alterar Senha</h5>
      <form action="" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="senha" class="form-label">Nova Senha</label>
          <input type="password" name="senha" id="senha" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="confirmacao_senha" class="form-label">Confirmar Nova Senha</label>
          <input type="password" name="confirmacao_senha" id="confirmacao_senha" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-secondary">Salvar Nova Senha</button>
      </form>
    </div>
  </div>

</div>



@endsection