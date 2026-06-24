<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listagem de Alunos – Sistema de Gestão</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body { background: #f0f4ff; font-family: 'Inter', sans-serif; padding: 2rem 1rem; }
    .topbar {
      background: #1F4E79; border-radius: 12px;
      padding: 1rem 1.5rem; margin-bottom: 1.5rem;
      display: flex; align-items: center; justify-content: space-between;
    }
    .topbar h1 { color: #fff; font-size: 1.1rem; font-weight: 700; margin: 0; }
    .topbar span { color: #a8c4e0; font-size: 0.82rem; }
    .btn-add {
      background: #fff; color: #1F4E79;
      border: none; border-radius: 8px;
      padding: 0.4rem 1rem; font-weight: 700;
      font-size: 0.88rem; text-decoration: none;
      transition: background .2s;
    }
    .btn-add:hover { background: #e8eef8; color: #1F4E79; }
    .card-table {
      background: #fff; border-radius: 16px;
      box-shadow: 0 4px 20px rgba(31,78,121,0.08);
      overflow: hidden;
    }
    .table { margin: 0; font-size: 0.90rem; }
    .table thead th {
      background: #1F4E79; color: #fff;
      font-weight: 600; font-size: 0.80rem;
      text-transform: uppercase; letter-spacing: .04em;
      border: none; padding: 0.85rem 1rem;
    }
    .table tbody tr:hover { background: #f5f8ff; }
    .table td { padding: 0.8rem 1rem; vertical-align: middle; border-color: #eef1f8; color: #334; }
    .badge-turma {
      background: #e8eef8; color: #1F4E79;
      border-radius: 6px; padding: 2px 8px;
      font-size: 0.78rem; font-weight: 600;
    }
    .empty-state { text-align: center; padding: 3rem; color: #aaa; }
    .empty-state svg { width: 48px; opacity: .3; margin-bottom: 1rem; display: block; margin: 0 auto 1rem; }
    .empty-state p { font-size: 0.92rem; }
    .sair-link { color: #a8c4e0; font-size: 0.82rem; text-decoration: none; }
    .sair-link:hover { color: #fff; }
  </style>
</head>
<body>
  <?php
    session_start();
    // Verificação simples de sessão
    if (!isset($_SESSION['usuario_logado'])) {
      header("Location: ../frontend/index.html?erro=Acesso+restrito.+Faca+login.");
      exit;
    }
  ?>

  <div class="container-fluid" style="max-width:900px; margin:0 auto;">
    <div class="topbar">
      <div>
        <h1>Gestão de Alunos</h1>
        <span>Bem-vindo, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Administrador') ?></span>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a href="cadastro.html" class="btn-add">+ Novo Aluno</a>
        <a href="../backend/logout.php" class="sair-link">Sair</a>
      </div>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
      <div class="alert alert-success mb-3 rounded-3"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="card-table">
      <?php
        require_once '../backend/conexao.php';
        $alunos = [];
        if ($conn) {
          $result = $conn->query("SELECT * FROM alunos ORDER BY nome ASC");
          if ($result) $alunos = $result->fetch_all(MYSQLI_ASSOC);
        }
      ?>

      <?php if (empty($alunos)): ?>
        <div class="empty-state">
          <svg viewBox="0 0 24 24" fill="#1F4E79"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
          <p>Nenhum aluno cadastrado ainda.<br>Clique em <strong>+ Novo Aluno</strong> para começar.</p>
        </div>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Nome</th>
              <th>E-mail</th>
              <th>Curso</th>
              <th>Turma</th>
              <th>Telefone</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($alunos as $i => $a): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><strong><?= htmlspecialchars($a['nome']) ?></strong></td>
              <td><?= htmlspecialchars($a['email']) ?></td>
              <td><?= htmlspecialchars($a['curso']) ?></td>
              <td><span class="badge-turma"><?= htmlspecialchars($a['turma']) ?></span></td>
              <td><?= htmlspecialchars($a['telefone'] ?? '–') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
