<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$error = $success = '';
$pdo = getPDO();

$clientes   = $pdo->query("SELECT id, nome FROM clientes ORDER BY nome")->fetchAll();
$vendedores = $pdo->query("SELECT id, nome_completo FROM vendedores ORDER BY nome_completo")->fetchAll();
$produtos   = $pdo->query("SELECT id, nome, preco_venda FROM produtos ORDER BY nome")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cli_id  = $_POST['cliente_id']   ?? null;
    $ven_id  = $_POST['vendedor_id']  ?? null;
    $data    = $_POST['data_venda']   ?? date('Y-m-d');
    $prods   = $_POST['produto_id']   ?? [];
    $qtds    = $_POST['quantidade']   ?? [];
    $precos  = $_POST['preco_unit']   ?? [];

    if (!$cli_id || !$ven_id || empty($prods)) {
        $error = 'Preencha cliente, vendedor e ao menos um item.';
    } else {
        $total = 0;
        foreach ($prods as $i => $pid) {
            if ($pid) $total += ($precos[$i] ?? 0) * ($qtds[$i] ?? 1);
        }
        $stmt = $pdo->prepare("INSERT INTO vendas (cliente_id, vendedor_id, data_venda, total, status) VALUES (?,?,?,?,'finalizada')");
        $stmt->execute([$cli_id, $ven_id, $data, $total]);
        $vid = $pdo->lastInsertId();

        $ins = $pdo->prepare("INSERT INTO itens_venda (venda_id, produto_id, quantidade, preco_unitario, total) VALUES (?,?,?,?,?)");
        foreach ($prods as $i => $pid) {
            if ($pid) {
                $q = $qtds[$i] ?? 1;
                $p = $precos[$i] ?? 0;
                $ins->execute([$vid, $pid, $q, $p, $q * $p]);
            }
        }
        $success = "Venda #{$vid} registrada com sucesso! Total: R$ " . number_format($total, 2, ',', '.');
    }
}

// Produtos JSON para JS
$prods_json = json_encode(array_map(fn($p) => ['id'=>$p['id'],'nome'=>$p['nome'],'preco'=>$p['preco_venda']], $produtos));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Registro de Venda</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .venda-total {
      background: linear-gradient(135deg, var(--green-500), var(--green-600));
      color: #fff;
      border-radius: var(--radius-lg);
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 20px;
    }
    .venda-total-label { font-size: 0.875rem; font-weight: 600; opacity: 0.85; }
    .venda-total-value { font-family: 'Syne', sans-serif; font-size: 1.8rem; font-weight: 800; }
    .item-row { display: contents; }
    .item-row td { vertical-align: middle; }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <div class="page-hero anim-up">
      <div class="page-hero-img">
        <img src="https://cdn-icons-png.flaticon.com/512/9455/9455470.png"
             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3144/3144456.png'" alt="Venda">
      </div>
      <div class="page-hero-content">
        <div class="page-hero-badge">🛒 VENDAS</div>
        <h1>Registro de Venda</h1>
        <p style="color:var(--text-muted);font-size:0.875rem;margin-top:6px;">
          Registre vendas com clientes, vendedores e produtos.
        </p>
      </div>
    </div>

    <div class="card anim-up-2">
      <div class="card-header">
        <span class="card-title">📝 Nova Venda</span>
        <a href="paginainicial.php" class="btn btn-secondary btn-sm">← Voltar</a>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" id="form-venda">
          <!-- Cabeçalho -->
          <div class="form-grid form-grid-2" style="margin-bottom:20px;">
            <div class="form-group">
              <label class="form-label-light">Cliente *</label>
              <select name="cliente_id" class="form-select" required>
                <option value="">Selecione o cliente...</option>
                <?php foreach ($clientes as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label-light">Data da Venda *</label>
              <input type="date" name="data_venda" class="form-control-light"
                     value="<?= date('Y-m-d') ?>" required>
            </div>
          </div>

          <div class="form-group" style="margin-bottom:24px;">
            <label class="form-label-light">Vendedor Responsável *</label>
            <select name="vendedor_id" class="form-select" required>
              <option value="">Selecione o vendedor...</option>
              <?php foreach ($vendedores as $v): ?>
                <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['nome_completo']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Itens -->
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
            <p class="form-label-light" style="margin:0;">Itens da Venda</p>
            <button type="button" class="btn btn-outline-green btn-sm" onclick="addItem()">
              + Add Item
            </button>
          </div>

          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Produto</th>
                  <th style="width:90px;">Qtd</th>
                  <th style="width:130px;">Preço Unit. (R$)</th>
                  <th style="width:120px;">Total (R$)</th>
                  <th style="width:50px;"></th>
                </tr>
              </thead>
              <tbody id="items-tbody">
                <tr id="item-template" class="item-row">
                  <td>
                    <select name="produto_id[]" class="form-select" style="border-radius:8px;"
                            onchange="fillPreco(this)">
                      <option value="">Selecione...</option>
                      <?php foreach ($produtos as $p): ?>
                        <option value="<?= $p['id'] ?>" data-preco="<?= $p['preco_venda'] ?>">
                          <?= htmlspecialchars($p['nome']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                  <td><input type="number" name="quantidade[]" value="1" min="1" class="form-control-light" style="border-radius:8px;" oninput="calcRow(this)"></td>
                  <td><input type="number" name="preco_unit[]" step="0.01" min="0" class="form-control-light" style="border-radius:8px;" oninput="calcRow(this)"></td>
                  <td><span class="row-total" style="font-weight:600; color:var(--green-600);">R$ 0,00</span></td>
                  <td>
                    <button type="button" class="btn btn-icon" style="background:#fee2e2; color:#ef4444; font-size:0.85rem;"
                            onclick="removeItem(this)">✕</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Total -->
          <div class="venda-total">
            <div class="venda-total-label">Total da Venda</div>
            <div class="venda-total-value" id="grand-total">R$ 0,00</div>
          </div>

          <div style="display:flex; justify-content:flex-end; margin-top:20px;">
            <button type="submit" class="btn btn-primary" style="font-size:1rem; padding:14px 36px;">
              ✅ Finalizar a Venda
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    const produtos = <?= $prods_json ?>;

    function fillPreco(sel) {
      const opt  = sel.options[sel.selectedIndex];
      const preco = opt?.dataset.preco || 0;
      const row  = sel.closest('tr');
      row.querySelector('[name="preco_unit[]"]').value = parseFloat(preco).toFixed(2);
      calcRow(row.querySelector('[name="quantidade[]"]'));
    }

    function calcRow(inp) {
      const row   = inp.closest('tr');
      const qtd   = parseFloat(row.querySelector('[name="quantidade[]"]').value) || 0;
      const preco = parseFloat(row.querySelector('[name="preco_unit[]"]').value) || 0;
      const tot   = qtd * preco;
      row.querySelector('.row-total').textContent = 'R$ ' + tot.toFixed(2).replace('.',',');
      calcTotal();
    }

    function calcTotal() {
      let total = 0;
      document.querySelectorAll('.row-total').forEach(el => {
        total += parseFloat(el.textContent.replace('R$ ','').replace(',','.')) || 0;
      });
      document.getElementById('grand-total').textContent = 'R$ ' + total.toFixed(2).replace('.',',');
    }

    function addItem() {
      const tpl = document.getElementById('item-template');
      const clone = tpl.cloneNode(true);
      clone.removeAttribute('id');
      clone.querySelectorAll('input').forEach(i => { i.value = i.defaultValue || ''; });
      clone.querySelector('select').selectedIndex = 0;
      clone.querySelector('.row-total').textContent = 'R$ 0,00';
      document.getElementById('items-tbody').appendChild(clone);
    }

    function removeItem(btn) {
      const rows = document.querySelectorAll('#items-tbody tr');
      if (rows.length <= 1) return;
      btn.closest('tr').remove();
      calcTotal();
    }
  </script>
</body>
</html>
