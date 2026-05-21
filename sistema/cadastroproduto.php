<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$error = $success = '';
$pdo = getPDO();
$cats = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome']      ?? '');
    $preco_c   = $_POST['preco_custo']    ?? 0;
    $preco_v   = $_POST['preco_venda']    ?? 0;
    $sku       = trim($_POST['sku']       ?? '');
    $cat_id    = $_POST['categoria_id']   ?? null;
    $imagem    = null;

    if (!$nome) { $error = 'O nome do produto é obrigatório.'; }
    else {
        // Upload imagem
        if (!empty($_FILES['imagem']['name'])) {
            $ext  = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $name = 'prod_' . time() . '_' . rand(1000,9999) . '.' . $ext;
            $dir  = 'uploads/produtos/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $dir . $name)) {
                $imagem = $dir . $name;
            }
        }
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco_custo, preco_venda, codigo_sku, categoria_id, imagem) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$nome, $preco_c, $preco_v, $sku, $cat_id ?: null, $imagem]);
        $success = 'Produto cadastrado com sucesso!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Cadastro de Produto</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <!-- Hero -->
    <div class="page-hero anim-up">
      <div class="page-hero-img">
        <img src="https://cdn-icons-png.flaticon.com/512/4341/4341160.png"
             onerror="this.src='https://cdn-icons-png.flaticon.com/512/1523/1523969.png'" alt="Produto">
      </div>
      <div class="page-hero-content">
        <div class="page-hero-badge">📦 CADASTROS</div>
        <h1>Novo Cadastro: Produto</h1>
        <p style="color:var(--text-muted);font-size:0.875rem;margin-top:6px;">
          Adicione produtos ao catálogo com preços e categorias.
        </p>
      </div>
    </div>

    <!-- Form Card -->
    <div class="card anim-up-2">
      <div class="card-header">
        <span class="card-title">📝 Informações do Produto</span>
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
              <div class="form-grid" style="margin-bottom:20px;">
                <div class="form-group">
                  <label class="form-label-light">Nome do Produto *</label>
                  <input type="text" name="nome" class="form-control-light"
                         placeholder="Ex: Camiseta Polo" required>
                </div>
              </div>

              <div class="form-grid form-grid-2">
                <div class="form-group">
                  <label class="form-label-light">Preço de Custo (R$)</label>
                  <input type="number" name="preco_custo" step="0.01" min="0"
                         class="form-control-light" placeholder="0,00">
                </div>
                <div class="form-group">
                  <label class="form-label-light">Preço de Venda (R$)</label>
                  <input type="number" name="preco_venda" step="0.01" min="0"
                         class="form-control-light" placeholder="0,00">
                </div>
              </div>

              <div class="form-grid form-grid-2">
                <div class="form-group">
                  <label class="form-label-light">Código (SKU)</label>
                  <input type="text" name="sku" class="form-control-light"
                         placeholder="Ex: PROD-001">
                </div>
                <div class="form-group">
                  <label class="form-label-light">Categoria</label>
                  <select name="categoria_id" class="form-select">
                    <option value="">Selecione...</option>
                    <?php foreach ($cats as $c): ?>
                      <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>

            <!-- Image Upload -->
            <div style="flex: 0 0 140px; text-align:center;">
              <p class="form-label-light" style="margin-bottom:10px;">Imagem do Produto</p>
              <div class="img-upload" id="img-upload-box" onclick="document.getElementById('img-input').click()">
                <input type="file" name="imagem" id="img-input" accept="image/*"
                       style="display:none;" onchange="previewImg(event)">
                <img id="img-preview" src="" alt="">
                <div id="img-placeholder">
                  <div class="img-upload-icon">🖼️</div>
                  <div class="img-upload-text">Clique para<br>adicionar</div>
                </div>
              </div>
            </div>
          </div>

          <div style="display:flex; justify-content:flex-end; margin-top:8px;">
            <button type="submit" class="btn btn-primary">
              💾 Salvar Produto
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    function previewImg(e) {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function(ev) {
        const img = document.getElementById('img-preview');
        img.src = ev.target.result;
        img.style.display = 'block';
        document.getElementById('img-placeholder').style.display = 'none';
      };
      reader.readAsDataURL(file);
    }
  </script>
</body>
</html>
