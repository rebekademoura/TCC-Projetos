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

  {{-- ===== BARRA DE PROGRESSO ===== --}}
  <div class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-1">
      <small class="text-muted">Progresso</small>
      <small class="text-muted"><span id="progressLabel">0%</span></small>
    </div>
    <div class="progress" style="height: 8px;">
      <div class="progress-bar" role="progressbar" id="progressBar" style="width:0%;" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>
    </div>
    <div class="text-end small mt-1"><span id="stepLabel">Etapa 1 de 6</span></div>
    <div id="wizardMsg" class="mt-2 d-none"></div>
  </div>

  
<form method="post" action="{{ route('projects.criar') }}" id="formWizard" accept-charset="UTF-8" autocomplete="off">
  @csrf

  {{-- ======= Etapa 1 - INFORMAÇÕES PRINCIPAIS  ======== --}}
  <div class="step card border rounded p-4 mb-4" data-step="1">
    <h5 class="mb-4">Informações Principais</h5>

    <div class="mb-3">
      <label for="nomeProjeto" class="form-label">Nome do Projeto *</label>
      <input type="text" id="nomeProjeto" name="nome" class="form-control"
             required maxlength="255" data-strip-tags>
      <div class="invalid-feedback">Informe o nome do projeto.</div>
    </div>

    <div class="mb-3">
      <label for="categoriaProjeto" class="form-label">Categoria do Projeto *</label>
      <select id="categoriaProjeto" name="categoria" class="form-select" required>
        <option value="">-- selecione --</option>
        <option value="artistico">Artístico</option>
        <option value="empresarial">Empresarial</option>
        <option value="social">Social</option>
        <option value="educacional">Educacional</option>
      </select>
      <div class="invalid-feedback">Selecione uma categoria.</div>
    </div>

    <div class="mb-3">
      <label for="nome_coordenador" class="form-label">Responsável pelo projeto *</label>
      <input type="text" id="nome_coordenador" name="nome_coordenador" class="form-control"
             required maxlength="255" data-strip-tags>
      <div class="invalid-feedback">Informe o nome do responsável.</div>
    </div>

    <div class="mb-3">
      <label for="telefone_contato_mask" class="form-label">Telefone do responsável pelo projeto *</label>
      <input type="tel" id="telefone_contato_mask" class="form-control" placeholder="(11) 9 8765-4321" inputmode="numeric" autocomplete="tel" maxlength="17" required pattern="^\(\d{2}\) (?:\d \d{4}|\d{4})-\d{4}$">
      <input type="hidden" id="telefone_contato" name="telefone_contato">
      <div class="invalid-feedback">Use DDD + telefone (10 ou 11 dígitos).</div>
    </div>


    <div class="mb-3">
      <label for="email_contato" class="form-label">Email do responsável pelo projeto * </label>
      <input type="email" id="email_contato" name="email_contato" class="form-control"
             required maxlength="255" autocomplete="email" placeholder="email@email.com">
      <div class="invalid-feedback">Informe um e-mail válido.</div>
    </div>
  </div>

  {{-- ============= Etapa 2 - TEMPO ==================== --}}
  <div class="step card border rounded p-4 mb-4 d-none" data-step="2">
    <h5 class="mb-4">Tempo</h5>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-6">
        <label for="data_inicio_inscricoes" class="form-label">Início inscrições</label>
        <input type="date" id="data_inicio_inscricoes" name="data_inicio_inscricoes" class="form-control">
      </div>
      <div class="col-12 col-md-6">
        <label for="data_termino_inscricoes" class="form-label">Término inscrições</label>
        <input type="date" id="data_termino_inscricoes" name="data_termino_inscricoes" class="form-control">
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-6">
        <label for="data_inicio" class="form-label">Data de início do projeto</label>
        <input type="date" id="data_inicio" name="data_inicio" class="form-control">
      </div>
      <div class="col-12 col-md-6">
        <label for="data_termino" class="form-label">Data de término do projeto</label>
        <input type="date" id="data_termino" name="data_termino" class="form-control">
      </div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label for="horario_inicio" class="form-label">Horário de início do projeto</label>
        <input type="time" id="horario_inicio" name="horario_inicio" class="form-control" step="60">
      </div>
      <div class="col-12 col-md-6">
        <label for="horario_termino" class="form-label">Horário de término do projeto</label>
        <input type="time" id="horario_termino" name="horario_termino" class="form-control" step="60">
      </div>
    </div>
  </div>

  {{-- ============ Etapa 3 - PARTICIPANTES ============= --}}
  <div class="step d-none card p-4 mb-3" data-step="3">
    <h5 class="mb-4">Participantes</h5>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label for="qtd_vagas" class="form-label">Quantidade de vagas disponíveis *</label>
        <input type="number" id="qtd_vagas" name="qtd_vagas" class="form-control"
               required min="1" max="9999" step="1" inputmode="numeric" data-only-digits>
        <div class="invalid-feedback">Informe a quantidade de vagas (mín. 1).</div>
      </div>
      <div class="col-12 col-md-4">
        <label for="idade_min" class="form-label">Idade mínima</label>
        <input type="number" id="idade_min" name="idade_min" class="form-control"
               min="0" max="120" step="1" inputmode="numeric" data-only-digits placeholder="Ex: 18">
      </div>
      <div class="col-12 col-md-4">
        <label for="idade_max" class="form-label">Idade máxima</label>
        <input type="number" id="idade_max" name="idade_max" class="form-control"
               min="0" max="120" step="1" inputmode="numeric" data-only-digits placeholder="Ex: 65">
      </div>
    </div>

    <div class="form-check mb-2">
      <input class="form-check-input" type="checkbox" id="aceita_inscricoes_apos_prazo" name="aceita_inscricoes_apos_prazo">
      <label class="form-check-label" for="aceita_inscricoes_apos_prazo">
        Aceito inscrições e novos participantes após início do projeto
      </label>
    </div>

    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="possui_certificacao" name="possui_certificacao">
      <label class="form-check-label" for="possui_certificacao">
        Projeto terá certificação
      </label>
    </div>

    <div class="mb-3">
      <label for="requisitos" class="form-label">Requisitos de participação</label>
      <textarea id="requisitos" name="requisitos" class="form-control" rows="4"
                maxlength="2000" data-strip-tags placeholder="Descreva aqui os requisitos..."></textarea>
    </div>
  </div>

  {{-- ====== Etapa 4 - CUSTO E DOCUMENTAÇÃO ============ --}}
  <div class="step d-none card p-4 mb-3" data-step="4">
    <h5 class="mb-4">Custo e Documentação</h5>

    <div class="mb-3">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="projeto_com_custo" name="projeto_com_custo">
        <label class="form-check-label" for="projeto_com_custo">O projeto possui custo</label>
      </div>
      <input type="text" id="valor_custo" name="valor_custo"
             class="form-control mt-2 opacity-50" placeholder="Ex: 20,00"
             disabled inputmode="decimal" maxlength="12"
             pattern="^[0-9]{1,6}([\\.,][0-9]{1,2})?$">
      <div class="invalid-feedback">Informe o valor do custo (ex: 20, 20,5 ou 20,50).</div>
    </div>

    <div class="mb-3">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="necessita_documentacao" name="necessita_documentacao">
        <label class="form-check-label" for="necessita_documentacao">O projeto precisa de documentação extra</label>
      </div>
      <input type="text" id="lista_documentacao" name="lista_documentacao"
             class="form-control mt-2 opacity-50" placeholder="Ex: CPF, RG..."
             disabled maxlength="2000" data-strip-tags>
      <div class="invalid-feedback">Liste a documentação exigida.</div>
    </div>
  </div>

  {{-- ============= Etapa 5 - LOCALIZAÇÃO ============== --}}
  <div class="step d-none card p-4 mb-3" data-step="5">
    <h5 class="mb-4">Localização</h5>

    <div class="mb-3">
      <label for="loc_endereco" class="form-label">Endereço * </label>
      <input type="text" id="loc_endereco" name="loc_endereco" class="form-control"
             placeholder="Ex: Rua das Flores" required maxlength="255" data-strip-tags>
    </div>

    <div class="mb-3">
      <label for="loc_numero" class="form-label">Número *</label>
      <input type="text" id="loc_numero" name="loc_numero" class="form-control"
             placeholder="Ex: 123" required maxlength="20" data-strip-tags>
    </div>

    <div class="mb-3">
      <label for="loc_bairro" class="form-label">Bairro *</label>
      <input type="text" id="loc_bairro" name="loc_bairro" class="form-control"
             placeholder="Ex: Centro" required maxlength="255" data-strip-tags>
    </div>

    <div class="mb-3">
      <label for="loc_cidade" class="form-label">Cidade *</label>
      <input type="text" id="loc_cidade" name="loc_cidade" class="form-control"
             placeholder="Ex: São Paulo" required maxlength="255" data-strip-tags>
    </div>

    <div class="mb-3">
      <label for="loc_estado" class="form-label">Estado *</label>
      <input type="text" id="loc_estado" name="loc_estado" class="form-control"
             placeholder="Ex: SP" required maxlength="2" pattern="[A-Za-z]{2}" inputmode="text"
             style="text-transform:uppercase">
    </div>

    <div class="mb-3">
      <label for="loc_complemento" class="form-label">Complemento</label>
      <input type="text" id="loc_complemento" name="loc_complemento" class="form-control"
             placeholder="Ex: Apto 45" maxlength="255" data-strip-tags>
    </div>
  </div>

  {{-- ============= Etapa 6 - DESCRIÇÕES =============== --}}
  <div class="step card border rounded p-4 mb-4 d-none" data-step="6">
    <h5 class="mb-4">Descrições</h5>

    <div class="mb-3">
      <label for="descricao_card" class="form-label">Descrição (até 100 caracteres) *</label>
      <input type="text" id="descricao_card" name="descricao_card" class="form-control"
             maxlength="100" required data-strip-tags>
      <div class="invalid-feedback">Escreva um resumo (até 100 caracteres).</div>
    </div>

    <div class="mb-3">
      <label for="descricao" class="form-label">Descrição detalhada *</label>
      <textarea id="descricao" name="descricao" class="form-control" rows="5"
                maxlength="5000" required data-strip-tags></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Informações internas</label>
      <textarea name="informacoes_internas" class="form-control" rows="5"
                maxlength="5000" data-strip-tags></textarea>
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

<style>
  /* realce inválido extra (Bootstrap já dá borda, isso só reforça) */
  .form-control.is-invalid { border-width: 2px; }
</style>

{{-- Script do formulário wizard --}}
<script>
  (function(){
  let current = 1, total = 6;

  const qs  = (s, r=document) => r.querySelector(s);
  const qsa = (s, r=document) => Array.from(r.querySelectorAll(s));

  function setMsg(html, type='danger'){
    const box = qs('#wizardMsg');
    if (!box) return;
    if (!html) { box.className = 'd-none'; box.innerHTML=''; return; }
    box.className = `alert alert-${type}`;
    box.innerHTML = html;
  }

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

  // habilita/desabilita campos dependentes + required condicional
  function toggleField(cbSel, fieldSel, requiredWhenChecked=false){
    const cb = qs(cbSel), field = qs(fieldSel);
    if (!cb || !field) return;
    const apply = () => {
      const enabled = cb.checked;
      field.disabled = !enabled;
      field.classList.toggle('opacity-50', !enabled);
      if (!enabled) { field.value = ''; field.classList.remove('is-invalid'); }
      if (requiredWhenChecked) field.required = enabled;
    };
    cb.addEventListener('change', apply);
    apply();
  }

  function validateStep(n){
    const stepEl = qs(`.step[data-step="${n}"]`);
    if (!stepEl) return true;
    const requiredFields = qsa('input[required]:not(:disabled), select[required]:not(:disabled), textarea[required]:not(:disabled)', stepEl);
    let ok = true;
    requiredFields.forEach(input => {
      const valid = String(input.value).trim() !== '';
      input.classList.toggle('is-invalid', !valid);
      input.setAttribute('aria-invalid', !valid);
      if (!valid) ok = false;
    });
    return ok;
  }

  function show(n){
    // troca de etapa
    qsa('.step').forEach(el => el.classList.toggle('d-none', +el.dataset.step !== n));
    // botões
    qs('#btnPrev').style.visibility = n === 1 ? 'hidden' : 'visible';
    qs('#btnNext').style.display = n === total ? 'none' : 'inline-block';
    qs('#btnSubmit').classList.toggle('d-none', n !== total);
    current = n;
    setMsg('');
    updateProgress();
  }

  // Navegação
  qs('#btnNext').onclick = () => {
    if (!validateStep(current)) {
      setMsg('Preencha todos os campos obrigatórios desta etapa antes de continuar.');
      // foca no primeiro inválido
      const firstInvalid = qs('.step[data-step="'+current+'"] .is-invalid');
      if (firstInvalid) firstInvalid.focus();
      return;
    }
    if (current < total) show(current + 1);
  };

  qs('#btnPrev').onclick = () => {
    if (current > 1) show(current - 1);
  };

  // valida tudo no submit
  qs('#formWizard').addEventListener('submit', function(e){
    // valida etapa atual
    const ok = validateStep(current);
    if (!ok) {
      e.preventDefault();
      setMsg('Preencha todos os campos obrigatórios desta etapa antes de enviar.');
      const firstInvalid = qs('.step[data-step="'+current+'"] .is-invalid');
      if (firstInvalid) firstInvalid.focus();
      return;
    }
    // opcional: validar todas as etapas antes de enviar
    for (let i=1; i<=total; i++){
      if (!validateStep(i)) {
        e.preventDefault();
        show(i);
        setMsg('Há etapas anteriores com campos obrigatórios pendentes. Revise-as por favor.');
        const firstInvalid = qs('.step[data-step="'+i+'"] .is-invalid');
        if (firstInvalid) firstInvalid.focus();
        return;
      }
    }
  });

  // melhora UX: digitar remove is-invalid
  qsa('#formWizard input, #formWizard select, #formWizard textarea').forEach(el => {
    const fix = () => {
      if (String(el.value).trim() !== '') el.classList.remove('is-invalid');
    };
    el.addEventListener('input', fix);
    el.addEventListener('change', fix);
  });

  // Condicionais de custo e documentação
  toggleField('#projeto_com_custo', '#valor_custo', true);
  toggleField('#necessita_documentacao', '#lista_documentacao', true);

  // inicia na etapa 1
  show(current);
  })();
</script>

{{-- Máscara para telefone brasileiro --}}
<script>
  (function(){
  const form   = document.getElementById('formWizard');
  const maskEl = document.getElementById('telefone_contato_mask');
  const hidEl  = document.getElementById('telefone_contato');

  if (!maskEl || !hidEl || !form) return;

  const digits = v => (v || '').replace(/\D/g, '').slice(0, 11);

  function formatBRPhone(raw) {
    const d = digits(raw);
    if (!d) return '';
    if (d.length <= 2) return `(${d}`;
    if (d.length <= 6) return `(${d.slice(0,2)}) ${d.slice(2)}`;
    if (d.length <= 10) return `(${d.slice(0,2)}) ${d.slice(2,6)}-${d.slice(6)}`; // fixo (10)
    return `(${d.slice(0,2)}) ${d.slice(2,3)} ${d.slice(3,7)}-${d.slice(7)}`;      // celular (11)
  }

  function sync() {
    const d = digits(maskEl.value);
    maskEl.value = formatBRPhone(maskEl.value);
    hidEl.value  = d;
  }

  maskEl.addEventListener('input', sync);
  maskEl.addEventListener('blur',  sync);
  maskEl.addEventListener('paste', () => setTimeout(sync, 0));

  form.addEventListener('submit', function(e){
    sync();
    const d = hidEl.value;
    const ok = (d.length === 10 || d.length === 11);
    if (!ok) {
      e.preventDefault();
      maskEl.classList.add('is-invalid');
      maskEl.setCustomValidity('Use DDD + telefone (10 ou 11 dígitos).');
      maskEl.reportValidity();
    } else {
      maskEl.classList.remove('is-invalid');
      maskEl.setCustomValidity('');
    }
  });

  // inicializa
  sync();
  })();
</script>

@endsection
