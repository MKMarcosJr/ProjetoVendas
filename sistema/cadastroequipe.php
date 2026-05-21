<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$error = $success = '';
$pdo = getPDO();
$projetos = $pdo->query("SELECT id, nome FROM projetos ORDER BY nome")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome       = trim($_POST['nome']       ?? '');
    $email      = trim($_POST['email']      ?? '');
    $funcao     = trim($_POST['funcao']     ?? '');
    $depto      = trim($_POST['departamento'] ?? '');
    $projeto_id = $_POST['projeto_id']      ?? null;

    if (!$nome) { $error = 'O nome do membro é obrigatório.'; }
    else {
        $stmt = $pdo->prepare("INSERT INTO equipe (nome, email_corporativo, funcao, departamento, projeto_id) VALUES (?,?,?,?,?)");
        $stmt->execute([$nome, $email, $funcao, $depto, $projeto_id ?: null]);
        $success = 'Membro da equipe cadastrado com sucesso!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Gestão de Equipe</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <div class="page-hero anim-up">
      <div class="page-hero-img">
        <img src="https://cdn-icons-png.flaticon.com/512/9455/9455423.png"
             onerror="this.src='https://cdn-icons-png.flaticon.com/512/1110/1110925.png'" alt="Equipe">
      </div>
      <div class="page-hero-content">
        <div class="page-hero-badge">👥 CADASTROS</div>
        <h1>Gestão de Equipe</h1>
        <p style="color:var(--text-muted);font-size:0.875rem;margin-top:6px;">
          Adicione membros, defina funções e atribua projetos.
        </p>
      </div>
    </div>

    <div class="card anim-up-2">
      <div class="card-header">
        <span class="card-title">📝 Novo Membro</span>
        <a href="paginainicial.php" class="btn btn-secondary btn-sm">← Voltar</a>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div style="display:flex; gap:32px; align-items:flex-start;">
            <div style="flex:1;">
              <div class="form-group">
                <label class="form-label-light">Nome do Membro *</label>
                <input type="text" name="nome" class="form-control-light"
                       placeholder="Nome completo" required>
              </div>

              <div class="form-group">
                <label class="form-label-light">E-mail Corporativo</label>
                <input type="email" name="email" class="form-control-light"
                       placeholder="colaborador@empresa.com">
              </div>

              <div class="form-grid form-grid-2">
                <div class="form-group">
                  <label class="form-label-light">Função</label>
                  <input type="text" name="funcao" class="form-control-light"
                         placeholder="Ex: Desenvolvedor">
                </div>
                <div class="form-group">
                  <label class="form-label-light">Departamento</label>
                  <input type="text" name="departamento" class="form-control-light"
                         placeholder="Ex: TI">
                </div>
              </div>
            </div>

            <div style="flex: 0 0 200px;">
              <div class="form-group">
                <label class="form-label-light">Atribuir Projeto</label>
                <select name="projeto_id" class="form-select">
                  <option value="">Sem projeto</option>
                  <?php foreach ($projetos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Mini info -->
              <div style="background:#f9fafb; border-radius:var(--radius-md); padding:16px; margin-top:8px; border:1px solid var(--border-light);">
                <p style="font-size:0.78rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:10px;">Projetos disponíveis</p>
                <?php foreach ($projetos as $p): ?>
                  <div style="display:flex; align-items:center; gap:8px; padding:5px 0; border-bottom:1px solid #f3f4f6;">
                    <span style="width:8px; height:8px; background:var(--green-500); border-radius:50%;"></span>
                    <span style="font-size:0.82rem; color:var(--text-mid);"><?= htmlspecialchars($p['nome']) ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div style="display:flex; justify-content:flex-end; margin-top:20px;">
            <button type="submit" class="btn btn-primary">💾 Salvar na Equipe</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
