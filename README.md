<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login – Sistema de Gestão de Alunos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      background: #f0f4ff;
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-login {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(31,78,121,0.10);
      padding: 2.5rem 2.5rem 2rem;
      width: 100%;
      max-width: 400px;
    }
    .logo-area { text-align: center; margin-bottom: 1.5rem; }
    .logo-area .icon {
      width: 56px; height: 56px;
      background: #1F4E79;
      border-radius: 14px;
      display: inline-flex; align-items: center; justify-content: center;
      margin-bottom: 0.75rem;
    }
    .logo-area .icon svg { width: 28px; height: 28px; fill: #fff; }
    .logo-area h1 { font-size: 1.2rem; font-weight: 700; color: #1F4E79; margin: 0; }
    .logo-area p  { font-size: 0.82rem; color: #888; margin: 0; }
    .form-label { font-size: 0.85rem; font-weight: 600; color: #334; }
    .form-control {
      border: 1.5px solid #d0d8e8;
      border-radius: 8px;
      padding: 0.55rem 0.85rem;
      font-size: 0.92rem;
      transition: border-color .2s;
    }
    .form-control:focus { border-color: #1F4E79; box-shadow: 0 0 0 3px rgba(31,78,121,0.10); }
    .btn-login {
      background: #1F4E79; color: #fff;
      border: none; border-radius: 8px;
      padding: 0.6rem 0; font-weight: 600;
      font-size: 0.95rem; width: 100%;
      transition: background .2s;
    }
    .btn-login:hover { background: #163d61; }
    .link-cadastro { text-align: center; margin-top: 1rem; font-size: 0.85rem; color: #666; }
    .link-cadastro a { color: #1F4E79; font-weight: 600; text-decoration: none; }
    .link-cadastro a:hover { text-decoration: underline; }
    .alert { border-radius: 8px; font-size: 0.88rem; }
  </style>
</head>
<body>
  <div class="card-login">
    <div class="logo-area">
      <div class="icon">
        <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
      </div>
      <h1>Gestão de Alunos</h1>
      <p>Curso Técnico em Informática para Internet</p>
    </div>

    <!-- Mensagem de erro/sucesso vinda do PHP via GET -->
    <?php if (!empty($_GET['erro'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['msg'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <form action="../backend/processa_login.php" method="POST" novalidate>
      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="admin@teste.com" autocomplete="email" />
      </div>
      <div class="mb-4">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" id="senha" name="senha" class="form-control"
               placeholder="••••••" autocomplete="current-password" />
      </div>
      <button type="submit" class="btn-login">Entrar</button>
    </form>

    <div class="link-cadastro">
      Não tem conta? <a href="cadastro.html">Cadastre-se</a>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
