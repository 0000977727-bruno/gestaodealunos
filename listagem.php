<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastro de Aluno – Sistema de Gestão</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      background: #f0f4ff;
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      padding: 2rem 0;
    }
    .card-form {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(31,78,121,0.10);
      padding: 2.2rem 2.5rem;
      max-width: 560px;
      margin: 0 auto;
    }
    .page-header {
      display: flex; align-items: center; gap: 0.75rem;
      margin-bottom: 1.75rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid #e8eef8;
    }
    .page-header .icon {
      width: 44px; height: 44px;
      background: #1F4E79; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .page-header .icon svg { width: 22px; height: 22px; fill: #fff; }
    .page-header h1 { font-size: 1.15rem; font-weight: 700; color: #1F4E79; margin: 0; }
    .page-header p  { font-size: 0.80rem; color: #888; margin: 0; }
    .form-label { font-size: 0.85rem; font-weight: 600; color: #334; }
    .form-control, .form-select {
      border: 1.5px solid #d0d8e8;
      border-radius: 8px;
      padding: 0.55rem 0.85rem;
      font-size: 0.92rem;
      transition: border-color .2s;
    }
    .form-control:focus, .form-select:focus {
      border-color: #1F4E79;
      box-shadow: 0 0 0 3px rgba(31,78,121,0.10);
    }
    .form-text { font-size: 0.78rem; color: #888; }
    .btn-cadastrar {
      background: #1F4E79; color: #fff;
      border: none; border-radius: 8px;
      padding: 0.6rem 1.5rem; font-weight: 600;
      font-size: 0.95rem; transition: background .2s;
    }
    .btn-cadastrar:hover { background: #163d61; color: #fff; }
    .btn-voltar {
      border: 1.5px solid #1F4E79; color: #1F4E79;
      border-radius: 8px; background: transparent;
      padding: 0.6rem 1.2rem; font-weight: 600;
      font-size: 0.92rem; text-decoration: none;
      transition: all .2s;
    }
    .btn-voltar:hover { background: #1F4E79; color: #fff; }
    .alert { border-radius: 8px; font-size: 0.88rem; }
    .required-star { color: #e74c3c; }
  </style>
</head>
<body>
  <div class="card-form">
    <div class="page-header">
      <div class="icon">
        <svg viewBox="0 0 24 24"><path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
      </div>
      <div>
        <h1>Cadastro de Aluno</h1>
        <p>Preencha todos os campos obrigatórios (<span class="required-star">*</span>)</p>
      </div>
    </div>

    <?php if (!empty($_GET['erro'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['msg'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <form action="../backend/processa_cadastro.php" method="POST" novalidate>
      <div class="mb-3">
        <label for="nome" class="form-label">Nome completo <span class="required-star">*</span></label>
        <input type="text" id="nome" name="nome" class="form-control"
               placeholder="Ex.: Ana Souza" />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail <span class="required-star">*</span></label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="Ex.: ana@email.com" />
        <div class="form-text">Use um e-mail válido com @</div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-7">
          <label for="curso" class="form-label">Curso <span class="required-star">*</span></label>
          <select id="curso" name="curso" class="form-select">
            <option value="">Selecione...</option>
            <option value="Informática para Internet">Informática para Internet</option>
            <option value="Administração">Administração</option>
            <option value="Logística">Logística</option>
            <option value="Contabilidade">Contabilidade</option>
          </select>
        </div>
        <div class="col-5">
          <label for="turma" class="form-label">Turma <span class="required-star">*</span></label>
          <input type="text" id="turma" name="turma" class="form-control"
                 placeholder="Ex.: TI-01" />
        </div>
      </div>

      <div class="mb-4">
        <label for="telefone" class="form-label">Telefone</label>
        <input type="tel" id="telefone" name="telefone" class="form-control"
               placeholder="(31) 99999-0000" />
        <div class="form-text">Opcional</div>
      </div>

      <div class="d-flex gap-2 justify-content-end">
        <a href="index.html" class="btn-voltar">Voltar</a>
        <button type="submit" class="btn btn-cadastrar">Cadastrar Aluno</button>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
