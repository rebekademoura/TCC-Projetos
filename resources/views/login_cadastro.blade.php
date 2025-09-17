<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>+Projetos — Login / Cadastro</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons (opcional) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background: #f5f7fb; }
    .auth-card { border: 0; box-shadow: 0 1rem 2rem rgba(0,0,0,.08); overflow: hidden; }
    .brand-side {
      background: linear-gradient(135deg, #C2185B 0%, #d64d84 100%);
      color: #fff;
    }
    .brand-side .logo { font-weight: 800; letter-spacing: .5px; }
    .nav-pills .nav-link { border-radius: 999px; padding-inline: 1rem; }
    .nav-pills .nav-link.active { box-shadow: 0 0 0 .15rem rgba(13,110,253,.25); }
    .form-text { color: #6c757d; }

    /* Compacta o painel de cadastro */
    .compact-pane .h4 { font-size: 1.1rem; }
    .compact-pane .form-label { margin-bottom: .25rem; font-size: .95rem; }
    .compact-pane .input-group > .btn { padding: .375rem .6rem; }
    .compact-pane .row.g-2 > [class^="col-"] { margin-bottom: .25rem; }
  </style>
</head>
<body>

<div class="min-vh-100 d-flex align-items-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <div class="card auth-card">
          <div class="row g-0">

            <!-- Lado esquerdo (branding) -->
            <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center brand-side p-5">
              <div class="text-center">
                <div class="display-6 logo mb-2">+Projetos</div>
                <p class="opacity-75 mb-4">Conecte pessoas, ideias e impacto social.</p>
                <svg width="180" height="180" viewBox="0 0 24 24" fill="none" class="opacity-75">
                  <path d="M12 3l2.2 4.46L19 8.27l-3.5 3.41.83 4.86L12 14.77l-4.33 1.77.83-4.86L5 8.27l4.8-.81L12 3z"
                        stroke="currentColor" stroke-width="1.2"/>
                </svg>
              </div>
            </div>

            <!-- Lado direito (forms) -->
            <div class="col-lg-7 p-4 p-lg-4 bg-white position-relative">

              <!-- Link Voltar ao início (desktop) -->
              <a href="/" class="btn btn-outline-secondary btn-sm position-absolute top-0 end-0 m-3 d-none d-lg-inline-flex">
                <i class="bi bi-house-door me-1"></i> Início
              </a>

              <!-- Link Voltar ao início (mobile) -->
              <div class="d-flex justify-content-end d-lg-none mb-2">
                <a href="/" class="btn btn-link btn-sm text-decoration-none">
                  <i class="bi bi-house-door me-1"></i> Início
                </a>
              </div>

              <!-- Nav Pills -->
              <ul class="nav nav-pills justify-content-center mb-3" id="authTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-pane"
                          type="button" role="tab" aria-controls="login-pane" aria-selected="true">
                    Login
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-pane"
                          type="button" role="tab" aria-controls="register-pane" aria-selected="false">
                    Cadastro
                  </button>
                </li>
              </ul>

              <div class="tab-content" id="authTabContent">
                <!-- LOGIN -->
                <div class="tab-pane fade show active" id="login-pane" role="tabpanel" aria-labelledby="login-tab">
                  <div class="mb-3 text-center">
                    <h2 class="h5 mb-1">Bem-vindo de volta</h2>
                    <p class="text-muted mb-0">Acesse sua conta para continuar.</p>
                  </div>

                  <form method="POST" action="/login" novalidate autocomplete="off">
                    <div class="mb-2">
                      <label for="documentoLogin" class="form-label">CPF ou CNPJ</label>
                      <input
                        type="text"
                        id="documentoLogin"
                        name="documento"
                        class="form-control"
                        placeholder="Digite seu CPF ou CNPJ"
                        required
                        inputmode="numeric"
                        autocomplete="username"
                        maxlength="18"
                      >
                    </div>

                    <div class="mb-2">
                      <label for="senhaLogin" class="form-label">Senha</label>
                      <div class="input-group">
                        <input
                          type="password"
                          id="senhaLogin"
                          name="senha"
                          class="form-control"
                          placeholder="Sua senha"
                          required
                          autocomplete="current-password"
                        >
                        <button class="btn btn-outline-secondary" type="button" data-toggle-visibility="#senhaLogin">
                          <i class="bi bi-eye"></i>
                        </button>
                      </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="lembrar">
                        <label class="form-check-label" for="lembrar">Lembrar-me</label>
                      </div>
                      <a href="#" class="small">Esqueci minha senha</a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                  </form>
                </div>

                <!-- CADASTRO (compacto) -->
                <div class="tab-pane fade compact-pane" id="register-pane" role="tabpanel" aria-labelledby="register-tab">
                  <div class="mb-2 text-center">
                    <h2 class="h4 mb-0">Crie sua conta</h2>
                  </div>

                  <form method="POST" action="/register" id="formCadastro" novalidate autocomplete="off">
                    <!-- Participação + botão para abrir modal com as duas opções -->
                    <div class="mb-2">
                      <div class="d-flex align-items-center justify-content-between">
                        <label for="participacao" class="form-label mb-0">Participação (tipo de conta)</label>
                        <button type="button" class="btn btn-outline-secondary btn-sm ms-2"
                                data-bs-toggle="modal" data-bs-target="#modalParticipacao">
                          <i class="bi bi-question-circle me-1"></i> Entenda os tipos
                        </button>
                      </div>
                      <select id="participacao" name="participacao" class="form-select form-select-sm mt-1" required>
                        <option value="" disabled selected>Escolha o tipo de conta</option>
                        <option value="cadastro_projeto">Quero cadastrar projeto</option>
                        <option value="participar_projeto">Quero participar de projeto</option>
                      </select>
                    </div>

                    <div class="row g-2">
                      <!-- Nome -->
                      <div class="col-12">
                        <label for="nome" class="form-label">Nome completo</label>
                        <input type="text" id="nome" name="nome" class="form-control" placeholder="Seu nome completo" required>
                      </div>

                      <!-- Documento (CPF ou CNPJ) -->
                      <div class="col-12 col-md-6">
                        <label for="docRegisterMask" class="form-label">CPF ou CNPJ</label>
                        <input
                          type="text"
                          id="docRegisterMask"
                          class="form-control"
                          placeholder="CPF ou CNPJ"
                          inputmode="numeric"
                          maxlength="18"
                          required
                        >
                        <!-- este hidden envia só números para o servidor -->
                        <input type="hidden" name="documento" id="docRegisterReal">
                      </div>

                      <!-- Senha -->
                      <div class="col-12 col-md-6">
                        <label for="senhaCadastro" class="form-label">Senha</label>
                        <div class="input-group">
                          <input
                            type="password"
                            id="senhaCadastro"
                            name="senha"
                            class="form-control"
                            placeholder="Crie uma senha"
                            required
                            autocomplete="new-password"
                            minlength="6"
                          >
                          <button class="btn btn-outline-secondary" type="button" data-toggle-visibility="#senhaCadastro">
                            <i class="bi bi-eye"></i>
                          </button>
                        </div>
                      </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Cadastrar</button>
                  </form>
                </div>
              </div>
            </div> <!-- /col-lg-7 -->

          </div> <!-- /row -->
        </div> <!-- /card -->
      </div>
    </div>
  </div>
</div>

<!-- Modal explicativo: mostra as DUAS opções (conteúdo estático) -->
<div class="modal fade" id="modalParticipacao" tabindex="-1" aria-hidden="true" aria-labelledby="modalParticipacaoTitle">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalParticipacaoTitle">Tipos de conta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <h6 class="mb-1"><i class="bi bi-clipboard-plus me-1"></i> Cadastrar projetos</h6>
          <p class="mb-2">Crie e gerencie projetos, publique chamadas, aprove inscritos e acompanhe relatórios.</p>
          <ul class="mb-0">
            <li>Criar páginas de projeto com fotos e detalhes</li>
            <li>Receber e gerenciar inscrições</li>
            <li>Emitir comunicados e ver estatísticas</li>
          </ul>
        </div>
        <hr>
        <div>
          <h6 class="mb-1"><i class="bi bi-person-check me-1"></i> Participar de projetos</h6>
          <p class="mb-2">Busque projetos, inscreva-se nas chamadas e acompanhe seu histórico de participação.</p>
          <ul class="mb-0">
            <li>Explorar por categoria e cidade</li>
            <li>Inscrever-se em oportunidades</li>
            <li>Acompanhar status das inscrições</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" data-bs-dismiss="modal">Entendi</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS (bundle já inclui Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  (function () {
    // ===== Toggle ver/ocultar senha (login e cadastro)
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('[data-toggle-visibility]');
      if (!btn) return;
      const target = document.querySelector(btn.getAttribute('data-toggle-visibility'));
      if (!target) return;
      const isPwd = target.type === 'password';
      target.type = isPwd ? 'text' : 'password';
      const icon = btn.querySelector('i');
      if (icon) icon.className = isPwd ? 'bi bi-eye-slash' : 'bi bi-eye';
      btn.setAttribute('aria-label', isPwd ? 'Ocultar senha' : 'Mostrar senha');
    });

    // ===== Utilitários de máscara
    const onlyDigits = (s) => (s || '').replace(/\D/g, '');

    // Formatação dinâmica CPF/CNPJ
    const formatDoc = (v) => {
      v = onlyDigits(v).slice(0, 14);
      if (v.length <= 11) {
        // CPF
        if (v.length > 9) return v.replace(/^(\d{3})(\d{3})(\d{3})(\d{0,2}).*/, '$1.$2.$3-$4');
        if (v.length > 6) return v.replace(/^(\d{3})(\d{3})(\d{0,3}).*/, '$1.$2.$3');
        if (v.length > 3) return v.replace(/^(\d{3})(\d{0,3}).*/, '$1.$2');
        return v;
      } else {
        // CNPJ
        if (v.length > 12) return v.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{0,2}).*/, '$1.$2.$3/$4-$5');
        if (v.length > 8)  return v.replace(/^(\d{2})(\d{3})(\d{3})(\d{0,4}).*/, '$1.$2.$3/$4');
        if (v.length > 5)  return v.replace(/^(\d{2})(\d{3})(\d{0,3}).*/, '$1.$2.$3');
        if (v.length > 2)  return v.replace(/^(\d{2})(\d{0,3}).*/, '$1.$2');
        return v;
      }
    };

    // ===== Login: máscara no input (envia com pontuação; back normaliza)
    const docLogin = document.getElementById('documentoLogin');
    if (docLogin) {
      docLogin.addEventListener('input', function(){
        this.value = formatDoc(this.value);
      });
    }

    // ===== Cadastro: máscara + hidden só dígitos
    const docRegisterMask = document.getElementById('docRegisterMask');
    const docRegisterReal = document.getElementById('docRegisterReal');
    if (docRegisterMask && docRegisterReal) {
      const syncRegister = () => { docRegisterReal.value = onlyDigits(docRegisterMask.value); };
      docRegisterMask.addEventListener('input', function(){
        this.value = formatDoc(this.value);
        syncRegister();
      });
      document.getElementById('formCadastro')?.addEventListener('submit', syncRegister);
    }

    // (Removido: lógica antiga que trocava o conteúdo do modal ao mudar o select)
  })();
</script>
</body>
</html>
