<?php
session_start();
require_once 'config/database.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha']      ?? '';
    $conf  = $_POST['confirma']   ?? '';

    if (!$nome || !$email || !$senha || !$conf) {
        $error = 'Preencha todos os campos.';
    } elseif ($senha !== $conf) {
        $error = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $error = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        try {
            $pdo = getPDO();
            $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'Este e-mail já está cadastrado.';
            } else {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome_completo, email, senha) VALUES (?,?,?)");
                $stmt->execute([$nome, $email, $hash]);
                $success = 'Cadastro realizado com sucesso! Faça login.';
            }
        } catch (PDOException $e) {
            $error = 'Erro ao cadastrar: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Cadastro</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { background: var(--bg-page); display:flex; align-items:center; justify-content:center; min-height:100vh; }
    .register-wrapper { width: 100%; max-width: 520px; padding: 24px; animation: fadeUp 0.5s ease both; }
    .register-card {
      background: #fff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-xl);
      padding: 44px 40px;
      box-shadow: var(--shadow-lg);
    }
    .register-header { text-align: center; margin-bottom: 32px; }
    .register-header .logo-icon {
      width: 56px; height: 56px;
      background: linear-gradient(135deg, var(--green-500), var(--green-600));
      border-radius: var(--radius-lg);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      margin: 0 auto 14px;
      box-shadow: var(--shadow-green);
    }
    .register-header h1 {
      font-family: 'Syne', sans-serif;
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 6px;
    }
    .register-header p { font-size: 0.875rem; color: var(--text-muted); }
    .password-strength { height: 4px; border-radius: 2px; background: #e5e7eb; margin-top: 8px; overflow: hidden; }
    .password-strength-bar { height: 100%; border-radius: 2px; width: 0%; transition: all 0.3s; background: var(--green-500); }
    .form-footer { text-align: center; margin-top: 24px; font-size: 0.875rem; color: var(--text-muted); }
    .form-footer a { color: var(--green-600); font-weight: 600; text-decoration: none; }
    .form-footer a:hover { text-decoration: underline; }
    .btn-row { display: flex; gap: 12px; margin-top: 24px; }
  </style>
</head>
<body>
  <div class="register-wrapper">
    <div class="register-card">
      <div class="register-header">
        <div class="logo-icon">🏪</div>
        <h1>Criar Conta</h1>
        <p>Preencha os dados para se cadastrar</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label class="form-label-light">Nome Completo</label>
          <input type="text" name="nome" class="form-control-light"
                 placeholder="Seu nome completo" required
                 value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label-light">E-mail</label>
          <input type="email" name="email" class="form-control-light"
                 placeholder="seu@email.com" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label-light">Senha</label>
          <input type="password" name="senha" class="form-control-light"
                 placeholder="Mínimo 6 caracteres" required id="senha-input"
                 oninput="checkStrength(this.value)">
          <div class="password-strength"><div class="password-strength-bar" id="strength-bar"></div></div>
        </div>

        <div class="form-group">
          <label class="form-label-light">Repita a Senha</label>
          <input type="password" name="confirma" class="form-control-light"
                 placeholder="Confirme sua senha" required>
        </div>

        <div class="btn-row">
          <button type="submit" class="btn btn-primary" style="flex:1;">
            Finalizar Cadastro
          </button>
          <a href="index.php" class="btn btn-danger">Cancelar</a>
        </div>
      </form>

      <div class="form-footer">
        Já tem cadastro? <a href="index.php">clique aqui</a>
      </div>
    </div>

    <div style="text-align:center; margin-top:16px;">
      <a href="#" class="btn btn-secondary btn-sm">❓ Ajuda | Suporte</a>
    </div>
  </div>

  <script>
    function checkStrength(val) {
      const bar = document.getElementById('strength-bar');
      let score = 0;
      if (val.length >= 6)  score += 25;
      if (val.length >= 10) score += 25;
      if (/[A-Z]/.test(val)) score += 25;
      if (/[^a-zA-Z0-9]/.test(val)) score += 25;
      bar.style.width = score + '%';
      bar.style.background = score < 50 ? '#ef4444' : score < 75 ? '#f59e0b' : '#22c55e';
    }
  </script>
</body>
</html>
