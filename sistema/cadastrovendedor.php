<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$error = $success = '';
$pdo = getPDO();
$regioes = $pdo->query("SELECT id, nome FROM regioes ORDER BY nome")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome   = trim($_POST['nome']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $tel    = trim($_POST['telefone'] ?? '');
    $cnpj   = trim($_POST['cnpj']   ?? '');
    $rgs    = $_POST['regioes']     ?? [];

    if (!$nome) { $error = 'O nome do vendedor é obrigatório.'; }
    else {
        $stmt = $pdo->prepare("INSERT INTO vendedores (nome_completo, email_comercial, telefone, cnpj) VALUES (?,?,?,?)");
        $stmt->execute([$nome, $email, $tel, $cnpj]);
        $vid = $pdo->lastInsertId();

        if ($rgs) {
            $ins = $pdo->prepare("INSERT INTO vendedor_regiao (vendedor_id, regiao_id) VALUES (?,?)");
            foreach ($rgs as $rid) $ins->execute([$vid, $rid]);
        }
        $success = 'Vendedor cadastrado com sucesso!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Cadastro de Vendedor</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <div class="page-hero anim-up">
      <div class="page-hero-img">
        <img src="https://cdn-icons-png.flaticon.com/512/9455/9455463.png"
             onerror="this.src='https://cdn-icons-png.flaticon.com/512/2910/2910791.png'" alt="Vendedor">
      </div>
      <div class="page-hero-content">
        <div class="page-hero-badge">🤝 CADASTROS</div>
        <h1>Cadastro: Vendedor</h1>
        <p style="color:var(--text-muted);font-size:0.875rem;margin-top:6px;">
          Registre vendedores e defina as regiões de atuação.
        </p>
      </div>
    </div>

    <div class="card anim-up-2">
      <div class="card-header">
        <span class="card-title">📝 Dados do Vendedor</span>
        <a href="paginainicial.php" class="btn btn-secondary btn-sm">← Voltar</a>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" id="form-vendedor">
          <div style="display:flex; gap:32px; align-items:flex-start;">
            <div style="flex:1;">
              <div class="form-group">
                <label class="form-label-light">Nome Completo *</label>
                <input type="text" name="nome" class="form-control-light"
                       placeholder="Nome do vendedor" required>
              </div>

              <div class="form-group">
                <label class="form-label-light">E-mail Comercial</label>
                <input type="email" name="email" class="form-control-light"
                       placeholder="vendedor@empresa.com">
              </div>

              <div class="form-grid form-grid-2">
                <div class="form-group">
                  <label class="form-label-light">Telefone</label>
                  <input type="text" name="telefone" class="form-control-light"
                         placeholder="(11) 99999-9999" id="tel-v">
                </div>
                <div class="form-group">
                  <label class="form-label-light">CNPJ</label>
                  <input type="text" name="cnpj" class="form-control-light"
                         placeholder="00.000.000/0001-00" id="cnpj-v">
                </div>
              </div>
            </div>

            <!-- Regiões -->
            <div style="flex: 0 0 220px;">
              <label class="form-label-light">Regiões de Atuação</label>
              <div style="margin-bottom:12px;">
                <select id="regiao-select" class="form-select">
                  <option value="">Selecione uma região...</option>
                  <?php foreach ($regioes as $r): ?>
                    <option value="<?= $r['id'] ?>" data-nome="<?= htmlspecialchars($r['nome']) ?>">
                      <?= htmlspecialchars($r['nome']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button type="button" class="btn btn-outline-green btn-sm" style="margin-top:8px; width:100%;"
                        onclick="addRegiao()">+ Add Região</button>
              </div>

              <div class="tags-container" id="regioes-tags"></div>
              <div id="regioes-hidden"></div>
            </div>
          </div>

          <div style="display:flex; justify-content:flex-end; margin-top:20px;">
            <button type="submit" class="btn btn-primary">💾 Salvar Vendedor</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    const addedRegioes = new Set();

    function addRegiao() {
      const sel = document.getElementById('regiao-select');
      const id  = sel.value;
      const nm  = sel.options[sel.selectedIndex]?.getAttribute('data-nome');
      if (!id || addedRegioes.has(id)) return;

      addedRegioes.add(id);

      // Tag visual
      const tag = document.createElement('div');
      tag.className = 'tag';
      tag.dataset.id = id;
      tag.innerHTML = `📍 ${nm} <span class="tag-remove" onclick="removeRegiao('${id}', this)">✕</span>`;
      document.getElementById('regioes-tags').appendChild(tag);

      // Hidden input
      const inp = document.createElement('input');
      inp.type  = 'hidden';
      inp.name  = 'regioes[]';
      inp.value = id;
      inp.id    = 'reg-' + id;
      document.getElementById('regioes-hidden').appendChild(inp);

      sel.value = '';
    }

    function removeRegiao(id, el) {
      addedRegioes.delete(id);
      el.closest('.tag').remove();
      const inp = document.getElementById('reg-' + id);
      if (inp) inp.remove();
    }

    document.getElementById('tel-v').addEventListener('input', function() {
      let v = this.value.replace(/\D/g,'');
      v = v.replace(/^(\d{2})(\d)/,'($1) $2').replace(/(\d{5})(\d)/,'$1-$2');
      this.value = v.substring(0,15);
    });
    document.getElementById('cnpj-v').addEventListener('input', function() {
      let v = this.value.replace(/\D/g,'');
      v = v.replace(/^(\d{2})(\d)/,'$1.$2').replace(/^(\d{2})\.(\d{3})(\d)/,'$1.$2.$3')
          .replace(/\.(\d{3})(\d)/,'.$1/$2').replace(/(\d{4})(\d)/,'$1-$2');
      this.value = v.substring(0,18);
    });
  </script>
</body>
</html>
