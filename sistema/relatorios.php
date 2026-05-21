<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$pdo = getPDO();

// Totais
$total_vendas    = $pdo->query("SELECT COALESCE(SUM(total),0) FROM vendas WHERE status='finalizada'")->fetchColumn();
$qtd_vendas      = $pdo->query("SELECT COUNT(*) FROM vendas")->fetchColumn();
$qtd_clientes    = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$qtd_produtos    = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();

// Top produtos
$top_prods = $pdo->query("
  SELECT p.nome, SUM(iv.quantidade) as total_qty, SUM(iv.total) as total_val
  FROM itens_venda iv
  JOIN produtos p ON p.id = iv.produto_id
  GROUP BY iv.produto_id
  ORDER BY total_val DESC
  LIMIT 5
")->fetchAll();

// Últimas vendas
$ultimas = $pdo->query("
  SELECT v.id, c.nome as cliente, vd.nome_completo as vendedor, v.data_venda, v.total, v.status
  FROM vendas v
  LEFT JOIN clientes c ON c.id = v.cliente_id
  LEFT JOIN vendedores vd ON vd.id = v.vendedor_id
  ORDER BY v.created_at DESC
  LIMIT 10
")->fetchAll();

// Clientes mais ativos
$top_cli = $pdo->query("
  SELECT c.nome, COUNT(v.id) as total_compras, COALESCE(SUM(v.total),0) as total_gasto
  FROM clientes c
  LEFT JOIN vendas v ON v.cliente_id = c.id
  GROUP BY c.id
  ORDER BY total_gasto DESC
  LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Relatórios</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .report-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
    .kpi-grid    { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
    .kpi-card {
      background: #fff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-lg);
      padding: 22px 20px;
      box-shadow: var(--shadow-sm);
    }
    .kpi-card-val {
      font-family: 'Syne', sans-serif;
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--text-dark);
    }
    .kpi-card-label { font-size: 0.78rem; color: var(--text-muted); margin-top: 4px; }
    .kpi-card-icon  { font-size: 1.4rem; margin-bottom: 10px; }
    .bar-wrap { display:flex; align-items:center; gap:12px; margin-bottom:10px; }
    .bar-label { font-size:0.82rem; color:var(--text-mid); flex: 0 0 120px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .bar-track { flex:1; height:8px; background:#f3f4f6; border-radius:4px; overflow:hidden; }
    .bar-fill  { height:100%; background: linear-gradient(90deg, var(--green-500), var(--green-400)); border-radius:4px; transition:width .6s ease; }
    .bar-val   { font-size:0.8rem; font-weight:600; color:var(--green-600); flex: 0 0 80px; text-align:right; }
    .status-chip {
      display:inline-flex; align-items:center; gap:4px;
      padding:3px 10px; border-radius:999px; font-size:0.75rem; font-weight:600;
    }
    .status-chip.finalizada { background:#dcfce7; color:#166534; }
    .status-chip.pendente   { background:#fef9c3; color:#854d0e; }
    .status-chip.cancelada  { background:#fee2e2; color:#991b1b; }
    @media(max-width:768px) { .report-grid { grid-template-columns:1fr; } .kpi-grid { grid-template-columns:repeat(2,1fr); } }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <!-- Hero -->
    <div class="page-hero anim-up" style="margin-bottom:28px;">
      <div class="page-hero-img">
        <img src="https://cdn-icons-png.flaticon.com/512/9455/9455487.png"
             onerror="this.src='https://cdn-icons-png.flaticon.com/512/2910/2910825.png'" alt="Relatórios">
      </div>
      <div class="page-hero-content">
        <div class="page-hero-badge">📊 ANÁLISE</div>
        <h1>Relatórios</h1>
        <p style="color:var(--text-muted);font-size:0.875rem;margin-top:6px;">
          Visão geral do desempenho comercial do sistema.
        </p>
      </div>
    </div>

    <!-- KPIs -->
    <div class="kpi-grid anim-up">
      <div class="kpi-card">
        <div class="kpi-card-icon">💰</div>
        <div class="kpi-card-val">R$ <?= number_format($total_vendas, 2, ',', '.') ?></div>
        <div class="kpi-card-label">Faturamento Total</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-card-icon">🛒</div>
        <div class="kpi-card-val"><?= $qtd_vendas ?></div>
        <div class="kpi-card-label">Vendas Realizadas</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-card-icon">👤</div>
        <div class="kpi-card-val"><?= $qtd_clientes ?></div>
        <div class="kpi-card-label">Clientes Cadastrados</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-card-icon">📦</div>
        <div class="kpi-card-val"><?= $qtd_produtos ?></div>
        <div class="kpi-card-label">Produtos no Catálogo</div>
      </div>
    </div>

    <!-- Charts row -->
    <div class="report-grid anim-up-2">
      <!-- Top Produtos -->
      <div class="card">
        <div class="card-header">
          <span class="card-title">🏆 Top Produtos</span>
        </div>
        <div class="card-body">
          <?php if (empty($top_prods)): ?>
            <p style="color:var(--text-muted); font-size:0.875rem; text-align:center; padding:24px 0;">Nenhuma venda registrada ainda.</p>
          <?php else:
            $max_val = max(array_column($top_prods, 'total_val')) ?: 1;
            foreach ($top_prods as $p): ?>
              <div class="bar-wrap">
                <span class="bar-label" title="<?= htmlspecialchars($p['nome']) ?>"><?= htmlspecialchars($p['nome']) ?></span>
                <div class="bar-track">
                  <div class="bar-fill" style="width:<?= ($p['total_val']/$max_val*100) ?>%"></div>
                </div>
                <span class="bar-val">R$ <?= number_format($p['total_val'],2,',','.') ?></span>
              </div>
          <?php endforeach; endif; ?>
        </div>
      </div>

      <!-- Top Clientes -->
      <div class="card">
        <div class="card-header">
          <span class="card-title">⭐ Clientes Destaque</span>
        </div>
        <div class="card-body">
          <?php if (empty($top_cli)): ?>
            <p style="color:var(--text-muted); font-size:0.875rem; text-align:center; padding:24px 0;">Nenhum cliente ainda.</p>
          <?php else:
            $max_c = max(array_column($top_cli, 'total_gasto')) ?: 1;
            foreach ($top_cli as $c): ?>
              <div class="bar-wrap">
                <span class="bar-label"><?= htmlspecialchars($c['nome']) ?></span>
                <div class="bar-track">
                  <div class="bar-fill" style="width:<?= ($c['total_gasto']/$max_c*100) ?>%; background: linear-gradient(90deg, #3b82f6, #60a5fa);"></div>
                </div>
                <span class="bar-val" style="color:#3b82f6;">R$ <?= number_format($c['total_gasto'],2,',','.') ?></span>
              </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>

    <!-- Últimas Vendas -->
    <div class="card" style="margin-top:24px;" class="anim-up-3">
      <div class="card-header">
        <span class="card-title">🕒 Últimas Vendas</span>
      </div>
      <div class="table-container" style="border:none;">
        <table class="data-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Cliente</th>
              <th>Vendedor</th>
              <th>Data</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($ultimas)): ?>
              <tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:32px;">Nenhuma venda registrada.</td></tr>
            <?php else: foreach ($ultimas as $v): ?>
              <tr>
                <td style="color:var(--text-muted);">#<?= $v['id'] ?></td>
                <td style="font-weight:500;"><?= htmlspecialchars($v['cliente'] ?? '—') ?></td>
                <td><?= htmlspecialchars($v['vendedor'] ?? '—') ?></td>
                <td><?= $v['data_venda'] ? date('d/m/Y', strtotime($v['data_venda'])) : '—' ?></td>
                <td style="font-weight:600; color:var(--green-600);">R$ <?= number_format($v['total'],2,',','.') ?></td>
                <td><span class="status-chip <?= $v['status'] ?>"><?= ucfirst($v['status']) ?></span></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
