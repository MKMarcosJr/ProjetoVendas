<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: paginainicial.php');
    exit;
}
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    require_once 'config/database.php';
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email && $senha) {
        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT id, nome_completo, senha FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['nome_completo'];
            header('Location: paginainicial.php');
            exit;
        } else {
            $error = 'E-mail ou senha inválidos.';
        }
    } else {
        $error = 'Preencha todos os campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Login</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { background: var(--bg-dark); }
    .login-link { color: var(--green-400); text-decoration: none; font-weight: 600; }
    .login-link:hover { color: var(--green-500); text-decoration: underline; }
    .login-hint { font-size: 0.82rem; color: var(--text-muted); text-align: center; margin-top: 20px; }
    .divider { height: 1px; background: rgba(255,255,255,0.06); margin: 24px 0; }
    .input-wrapper { position: relative; }
    .input-icon {
      position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
      color: var(--text-muted); font-size: 1rem; pointer-events: none;
    }
    .input-wrapper .form-control { padding-left: 44px; }
  </style>
</head>
<body class="login-body">
  <div class="login-bg-glow"></div>
  <div class="login-bg-glow-2"></div>

  <div class="login-wrapper">
    <!-- Ilustração -->
    <div class="login-illustration">
      <img src="https://cdn-icons-png.flaticon.com/512/9455/9455455.png" 
           onerror="this.src='https://cdn-icons-png.flaticon.com/512/2910/2910756.png'"
           alt="Segurança">
    </div>

    <!-- Card Login -->
    <div class="login-card">
      <div class="login-logo">
        <div class="login-logo-icon">🏪</div>
        <span>GestãoPro</span>
      </div>

      <h1 class="login-title">Bem-vindo de volta</h1>
      <p class="login-subtitle">Acesse sua conta para continuar gerenciando</p>

      <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST">
        <input type="hidden" name="action" value="login">

        <div class="form-group">
          <label class="form-label">E-mail</label>
          <div class="input-wrapper">
            <span class="input-icon">✉️</span>
            <input type="email" name="email" class="form-control"
                   placeholder="seu@email.com" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Senha</label>
          <div class="input-wrapper">
            <span class="input-icon">🔒</span>
            <input type="password" name="senha" class="form-control"
                   placeholder="••••••••" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
          Entrar no Sistema →
        </button>
      </form>

      <div class="divider"></div>

      <p class="login-hint">
        Ainda não tem uma conta? 
        <a href="cadastrousuario.php" class="login-link">clique aqui</a>
      </p>
    </div>
  </div>
</body>
</html>
