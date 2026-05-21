<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$error = $success = '';
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome   = trim($_POST['nome']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $tel    = trim($_POST['telefone'] ?? '');
    $cpf    = trim($_POST['cpf']    ?? '');
    $tipo   = $_POST['tipo']        ?? 'pessoa_fisica';
    $status = $_POST['status']      ?? 'novo';
    $foto   = null;

    if (!$nome) { $error = 'O nome do cliente é obrigatório.'; }
    else {
        if (!empty($_FILES['foto']['name'])) {
            $ext  = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $name = 'cli_' . time() . '.' . $ext;
            $dir  = 'uploads/clientes/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $dir . $name))
                $foto = $dir . $name;
        }
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, email, telefone, cpf, tipo_cliente, status, foto) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$nome, $email, $tel, $cpf, $tipo, $status, $foto]);
        $success = 'Cliente cadastrado com sucesso!';
    }
}

$status_options = ['novo'=>'Novo','ativo'=>'Ativo','inativo'=>'Inativo','bloqueado'=>'Bloqueado'];
$tipo_options   = ['pessoa_fisica'=>'Pessoa Física','pessoa_juridica'=>'Pessoa Jurídica','vip'=>'VIP','revendedor'=>'Revendedor'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Cadastro de Cliente</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <div class="page-hero anim-up">
      <div class="page-hero-img">
        <img src="https://cdn-icons-png.flaticon.com/512/9455/9455441.png"
             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'" alt="Cliente">
      </div>
      <div class="page-hero-content">
        <div class="page-hero-badge">👤 CADASTROS</div>
        <h1>Novo Cadastro: Cliente</h1>
        <p style="color:var(--text-muted);font-size:0.875rem;margin-top:6px;">
          Registre clientes com contatos e categorização.
        </p>
      </div>
    </div>

    <div class="card anim-up-2">
      <div class="card-header">
        <span class="card-title">📝 Dados do Cliente</span>
        <a href="paginainicial.php" class="btn btn-secondary btn-sm">← Voltar</a>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div style="display:flex; gap:32px; align-items:flex-start;">
            <div style="flex:1;">
              <div class="form-group">
                <label class="form-label-light">Nome Cliente *</label>
                <input type="text" name="nome" class="form-control-light" placeholder="Nome completo" required>
              </div>

              <div class="form-group">
                <label class="form-label-light">E-mail</label>
                <input type="email" name="email" class="form-control-light" placeholder="cliente@email.com">
              </div>

              <div class="form-grid form-grid-2">
                <div class="form-group">
                  <label class="form-label-light">Telefone</label>
                  <input type="text" name="telefone" class="form-control-light"
                         placeholder="(11) 99999-9999" id="tel-input">
                </div>
                <div class="form-group">
                  <label class="form-label-light">CPF</label>
                  <input type="text" name="cpf" class="form-control-light"
                         placeholder="000.000.000-00" id="cpf-input">
                </div>
              </div>
            </div>

            <!-- Sidebar: foto + status + tipo -->
            <div style="flex: 0 0 180px;">
              <p class="form-label-light" style="margin-bottom:10px;text-align:center;">Foto</p>
              <div class="img-upload" style="width:100%;height:120px;margin:0 auto 16px;" onclick="document.getElementById('foto-input').click()">
                <input type="file" name="foto" id="foto-input" accept="image/*"
                       style="display:none;" onchange="previewFoto(event)">
                <img id="foto-preview" src="" alt="">
                <div id="foto-placeholder">
                  <div class="img-upload-icon">📷</div>
                  <div class="img-upload-text">Clique para<br>adicionar</div>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label-light">Status</label>
                <select name="status" class="form-select" id="status-select" onchange="updateStatusDot()">
                  <?php foreach ($status_options as $val => $label): ?>
                    <option value="<?= $val ?>"><?= $label ?></option>
                  <?php endforeach; ?>
                </select>
                <div style="margin-top:8px;">
                  <span class="status-dot novo" id="status-dot"> <span id="status-text">Novo</span></span>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label-light">Tipo de Cliente</label>
                <select name="tipo" class="form-select">
                  <?php foreach ($tipo_options as $val => $label): ?>
                    <option value="<?= $val ?>"><?= $label ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>

          <div style="display:flex; justify-content:flex-end; margin-top:16px;">
            <button type="submit" class="btn btn-primary">💾 Salvar Cliente</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    function previewFoto(e) {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => {
        document.getElementById('foto-preview').src = ev.target.result;
        document.getElementById('foto-preview').style.display = 'block';
        document.getElementById('foto-placeholder').style.display = 'none';
      };
      reader.readAsDataURL(file);
    }

    function updateStatusDot() {
      const sel = document.getElementById('status-select');
      const dot = document.getElementById('status-dot');
      const txt = document.getElementById('status-text');
      dot.className = 'status-dot ' + sel.value;
      txt.textContent = sel.options[sel.selectedIndex].text;
    }

    // Máscaras
    document.getElementById('tel-input').addEventListener('input', function() {
      let v = this.value.replace(/\D/g,'');
      v = v.replace(/^(\d{2})(\d)/,'($1) $2');
      v = v.replace(/(\d{5})(\d)/,'$1-$2');
      this.value = v.substring(0,15);
    });
    document.getElementById('cpf-input').addEventListener('input', function() {
      let v = this.value.replace(/\D/g,'');
      v = v.replace(/(\d{3})(\d)/,'$1.$2');
      v = v.replace(/(\d{3})(\d)/,'$1.$2');
      v = v.replace(/(\d{3})(\d{1,2})$/,'$1-$2');
      this.value = v.substring(0,14);
    });
  </script>
</body>
</html>
