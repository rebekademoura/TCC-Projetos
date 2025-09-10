@extends('layouts.menu_perfis')

@section('title', 'Login / Cadastro')

@section('content')
<div class="container py-5">
  <h1 class="mb-4 text-center">Cadastrar Novo Projeto</h1>

  {{-- Alertas --}}
  @if(!empty($mensagem_sucesso))
    <div class="alert alert-success">{{ $mensagem_sucesso }}</div>
  @endif
  @if(!empty($mensagem_erro))
    <div class="alert alert-danger">{{ $mensagem_erro }}</div>
  @endif

  @php
    $labels = [
      1 => 'Informações<br>Principais',
      2 => 'Tempo',
      3 => 'Participantes',
      4 => 'Custo e<br>Documentação',
      5 => 'Localização',
      6 => 'Descrição'
    ];
  @endphp

  {{-- ===== Progresso ===== --}}
  <div class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-1">
      <small class="text-muted">Progresso</small>
      <small class="text-muted"><span id="progressLabel">0%</span></small>
    </div>
    <div class="progress" style="height: 8px;">
      <div class="progress-bar" role="progressbar" id="progressBar" style="width: 0%;" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>
    </div>
    <div class="text-end small mt-1"><span id="stepLabel">Etapa 1 de 6</span></div>
  </div>

  {{-- ===== Passo a passo ===== --}}
  <div class="steps-wrapper d-sm-flex justify-content-center overflow-auto pb-2">
    <ul class="nav nav-pills flex-nowrap justify-content-center mb-2 mb-sm-4" id="stepsNav" style="gap: 1rem;">
      @for ($i = 1; $i <= 6; $i++)
        <li class="nav-item text-center">
          <a href="#"
             class="nav-link step-indicator rounded-circle {{ $i===1 ? 'active' : 'btn-outline-secondary' }} d-inline-flex align-items-center justify-content-center"
             data-step="{{ $i }}"
             style="width:2.5rem;height:2.5rem;padding:0;">
            {{ $i }}
          </a>
          <div class="small mt-2 text-center step-label d-none d-sm-block" style="width:4.25rem;margin:0 auto;line-height:1.2;">
            {!! $labels[$i] !!}
          </div>
        </li>
      @endfor
    </ul>
  </div>

  <form method="post" id="formWizard">
    @csrf

    {{-- ===================== Etapa 1 ===================== --}}
    <div class="step card border rounded p-4 mb-4" data-step="1">
      <h5 class="mb-4">Informações Principais</h5>

      <div class="mb-3">
        <label for="nomeProjeto" class="form-label">Nome do Projeto</label>
        <input type="text" id="nomeProjeto" name="nome" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="responsavelProjeto" class="form-label">Responsável pelo projeto</label>
        <input type="text" id="responsavelProjeto" name="responsavel" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="categoriaProjeto" class="form-label">Categoria do Projeto</label>
        <select id="categoriaProjeto" name="categoria" class="form-select" required>
          <option value="">-- selecione --</option>
          <option value="artistico">Artístico</option>
          <option value="empresarial">Empresarial</option>
          <option value="social">Social</option>
          <option value="educacional">Educacional</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="telefoneResponsavel" class="form-label">Telefone do responsável do projeto</label>
        <input type="text" id="telefoneResponsavel" name="telefone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="emailResponsavel" class="form-label">Email do responsável</label>
        <input type="email" id="emailResponsavel" name="email" class="form-control" required>
      </div>
    </div>

    {{-- ===================== Etapa 2 ===================== --}}
    <div class="step card border rounded p-4 mb-4 d-none" data-step="2">
      <h5 class="mb-4">Tempo</h5>

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Início inscrições</label>
          <input type="date" name="insc_inicio" class="form-control">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Término inscrições</label>
          <input type="date" name="insc_fim" class="form-control">
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Data de início do projeto</label>
          <input type="date" name="proj_inicio" class="form-control">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Data de término do projeto</label>
          <input type="date" name="proj_fim" class="form-control">
        </div>
      </div>

      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Horário de início do projeto</label>
          <input type="time" name="hora_inicio" class="form-control">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Horário de término do projeto</label>
          <input type="time" name="hora_fim" class="form-control">
        </div>
      </div>
    </div>

    {{-- ===================== Etapa 3 ===================== --}}
    <div class="step d-none card p-4 mb-3" data-step="3">
      <h5 class="mb-4">Participantes</h5>

      <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
          <label for="numParticipantes" class="form-label">Número de participantes</label>
          <input type="number" id="numParticipantes" name="num_part" class="form-control" min="1" placeholder="Ex: 10">
        </div>
        <div class="col-12 col-md-4">
          <label for="idadeMinima" class="form-label">Idade mínima</label>
          <input type="number" id="idadeMinima" name="idade_min" class="form-control" min="0" placeholder="Ex: 18">
        </div>
        <div class="col-12 col-md-4">
          <label for="idadeMaxima" class="form-label">Idade máxima</label>
          <input type="number" id="idadeMaxima" name="idade_max" class="form-control" min="0" placeholder="Ex: 65">
        </div>
      </div>

      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="aceitaDepois" name="aceita_depois">
        <label class="form-check-label" for="aceitaDepois">
          Aceito inscrições e novos participantes após início do projeto
        </label>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="comCertificacao" name="certificacao">
        <label class="form-check-label" for="comCertificacao">
          Projeto terá certificação
        </label>
      </div>

      <div class="mb-3">
        <label for="requisitos" class="form-label">Requisitos de participação</label>
        <textarea id="requisitos" name="requisitos" class="form-control" rows="4" placeholder="Descreva aqui os requisitos..."></textarea>
      </div>
    </div>

    {{-- ===================== Etapa 4 ===================== --}}
    <div class="step d-none card p-4 mb-3" data-step="4">
      <h5 class="mb-4">Custo e Documentação</h5>

      <div class="mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="temCusto" name="tem_custo">
          <label class="form-check-label" for="temCusto">O projeto possui custo</label>
        </div>
        <input type="text" id="campoCusto" name="custo" class="form-control mt-2 opacity-50" placeholder="Descreva o custo" disabled>
      </div>

      <div class="mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="precisaDocs" name="precisa_docs">
          <label class="form-check-label" for="precisaDocs">O projeto precisa de documentação extra</label>
        </div>
        <input type="text" id="campoDocs" name="docs" class="form-control mt-2 opacity-50" placeholder="Descreva a documentação" disabled>
      </div>
    </div>

    {{-- ===================== Etapa 5 ===================== --}}
    <div class="step d-none card p-4 mb-3" data-step="5">
      <h5 class="mb-4">Localização</h5>

      <div class="mb-3">
        <label for="enderecoNumero" class="form-label">Número</label>
        <input type="text" id="enderecoNumero" name="end_num" class="form-control" placeholder="Ex: 123">
      </div>

      <div class="mb-3">
        <label for="enderecoBairro" class="form-label">Bairro</label>
        <input type="text" id="enderecoBairro" name="bairro" class="form-control" placeholder="Ex: Centro">
      </div>

      <div class="mb-3">
        <label for="enderecoComplemento" class="form-label">Complemento</label>
        <input type="text" id="enderecoComplemento" name="complemento" class="form-control" placeholder="Ex: Apto 45">
      </div>

      <div class="mb-3">
        <label for="enderecoCidade" class="form-label">Cidade</label>
        <input type="text" id="enderecoCidade" name="cidade" class="form-control" placeholder="Ex: São Paulo">
      </div>
    </div>

    {{-- ===================== Etapa 6 ===================== --}}
    <div class="step card border rounded p-4 mb-4 d-none" data-step="6">
      <h5 class="mb-4">Descrições</h5>

      <div class="mb-3">
        <label class="form-label">Descrição (até 100 caracteres)</label>
        <input type="text" name="descricao" class="form-control" maxlength="100">
      </div>

      <div class="mb-3">
        <label class="form-label">Observações</label>
        <textarea name="observacoes" class="form-control" rows="5"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Informações internas</label>
        <textarea name="informacoes_internas" class="form-control" rows="5"></textarea>
      </div>
    </div>

    {{-- ===== Botões ===== --}}
    <div class="row g-2">
      <div class="col-12 col-md-6 d-grid">
        <button type="button" class="btn btn-secondary" id="btnPrev">Voltar</button>
      </div>
      <div class="col-12 col-md-6 d-grid">
        <button type="button" class="btn btn-primary" id="btnNext">Próximo</button>
        <button type="submit" class="btn btn-success d-none" id="btnSubmit">Cadastrar Projeto</button>
      </div>
    </div>
  </form>
</div>

{{-- ===== Ajustes só para mobile (mantém desktop igual) ===== --}}
<style>
  @media (max-width: 575.98px) {
    .steps-wrapper { -webkit-overflow-scrolling: touch; }
    #stepsNav .nav-item { min-width: 3.25rem; }
    .step-label { display: none !important; }
  }
</style>

<script>
  (function(){
    let current = 1, total = 6;

    const qs = (sel, root=document) => root.querySelector(sel);
    const qsa= (sel, root=document) => Array.from(root.querySelectorAll(sel));

    function updateProgress() {
      const pct = Math.round((current / total) * 100);
      const bar = qs('#progressBar');
      const lbl = qs('#progressLabel');
      const stepLbl = qs('#stepLabel');
      if (bar) {
        bar.style.width = pct + '%';
        bar.setAttribute('aria-valuenow', pct);
      }
      if (lbl) lbl.textContent = pct + '%';
      if (stepLbl) stepLbl.textContent = `Etapa ${current} de ${total}`;
    }

    function show(n){
      qsa('.step').forEach(el => el.classList.toggle('d-none', +el.dataset.step !== n));
      qsa('#stepsNav .nav-link').forEach(a=>{
        a.classList.toggle('active', +a.dataset.step === n);
        a.classList.toggle('btn-outline-secondary', +a.dataset.step !== n);
      });
      qs('#btnPrev').style.visibility = n === 1 ? 'hidden' : 'visible';
      qs('#btnNext').style.display     = n === total ? 'none'   : 'inline-block';
      qs('#btnSubmit').classList.toggle('d-none', n !== total);
      updateProgress();
    }

    // Navegação
    qs('#btnNext').onclick = () => { if (current < total) { current++; show(current); } };
    qs('#btnPrev').onclick = () => { if (current > 1)     { current--; show(current); } };
    qsa('#stepsNav .nav-link').forEach(a=>{
      a.onclick = e => { e.preventDefault(); current = +a.dataset.step; show(current); };
    });

    // Toggle custo/docs
    function toggleField(cbSel, fieldSel){
      const cb = qs(cbSel), field = qs(fieldSel);
      if (!cb || !field) return;
      const apply = () => {
        const enabled = cb.checked;
        field.disabled = !enabled;
        field.classList.toggle('opacity-50', !enabled);
        if (!enabled) field.value = '';
      };
      cb.addEventListener('change', apply);
      apply();
    }
    toggleField('#temCusto',   '#campoCusto');
    toggleField('#precisaDocs','#campoDocs');

    // inicia na etapa 1 com progresso
    show(current);
  })();
</script>
@endsection
