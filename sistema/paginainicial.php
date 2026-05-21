<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$user_name = $_SESSION['user_name'];
$first_name = explode(' ', $user_name)[0];

// Stats rápidas
try {
    $pdo = getPDO();
    $stats = [];
    foreach (['produtos','clientes','vendedores','vendas'] as $t) {
        $s = $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
        $stats[$t] = $s;
    }
} catch (Exception $e) {
    $stats = ['produtos'=>0,'clientes'=>0,'vendedores'=>0,'vendas'=>0];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestãoPro — Página Inicial</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 28px;
    }
    .stat-card {
      background: #fff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-lg);
      padding: 20px 22px;
      display: flex;
      align-items: center;
      gap: 16px;
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }
    .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }
    .stat-icon {
      width: 48px; height: 48px;
      border-radius: var(--radius-md);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem;
    }
    .stat-icon.green { background: rgba(34,197,94,0.12); }
    .stat-icon.blue  { background: rgba(59,130,246,0.12); }
    .stat-icon.amber { background: rgba(245,158,11,0.12); }
    .stat-icon.rose  { background: rgba(244,63,94,0.12); }
    .stat-num {
      font-family: 'Syne', sans-serif;
      font-size: 1.7rem;
      font-weight: 800;
      color: var(--text-dark);
      line-height: 1;
    }
    .stat-label { font-size: 0.78rem; color: var(--text-muted); margin-top: 3px; }
    .section-title {
      font-family: 'Syne', sans-serif;
      font-size: 0.85rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--text-muted);
      margin-bottom: 14px;
    }
    @media (max-width: 768px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="page-wrapper">
    <!-- Welcome -->
    <div class="home-welcome anim-up">
      <div class="home-welcome-img">
        <img src="https://cdn-icons-png.flaticon.com/512/4341/4341139.png"
             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'"
             alt="Gestão">
      </div>
      <div class="home-welcome-text">
        <h2>Seja bem-vindo, <?= htmlspecialchars($first_name) ?>! 👋</h2>
        <p>Gerencie seus cadastros de forma rápida e prática.<br>
           Use o menu acima ou os atalhos abaixo para navegar.</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid anim-up-2">
      <div class="stat-card">
        <div class="stat-icon green">📦</div>
        <div>
          <div class="stat-num"><?= $stats['produtos'] ?></div>
          <div class="stat-label">Produtos</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue">👤</div>
        <div>
          <div class="stat-num"><?= $stats['clientes'] ?></div>
          <div class="stat-label">Clientes</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon amber">🤝</div>
        <div>
          <div class="stat-num"><?= $stats['vendedores'] ?></div>
          <div class="stat-label">Vendedores</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon rose">🛒</div>
        <div>
          <div class="stat-num"><?= $stats['vendas'] ?></div>
          <div class="stat-label">Vendas</div>
        </div>
      </div>
    </div>

    <!-- Quick Access -->
    <p class="section-title">Acesso Rápido</p>
    <div class="quick-actions anim-up-3">
      <a href="cadastroproduto.php" class="quick-btn">
        <div class="quick-btn-icon">📦</div>
        <div>
          <div class="quick-btn-label">Cadastrar Produto</div>
          <div class="quick-btn-desc">Adicionar novo produto</div>
        </div>
      </a>
      <a href="cadastrocliente.php" class="quick-btn">
        <div class="quick-btn-icon">👤</div>
        <div>
          <div class="quick-btn-label">Cadastrar Cliente</div>
          <div class="quick-btn-desc">Novo cliente no sistema</div>
        </div>
      </a>
      <a href="cadastroequipe.php" class="quick-btn">
        <div class="quick-btn-icon">👥</div>
        <div>
          <div class="quick-btn-label">Cadastrar Equipe</div>
          <div class="quick-btn-desc">Gerenciar membros</div>
        </div>
      </a>
      <a href="cadastrovendedor.php" class="quick-btn">
        <div class="quick-btn-icon">🤝</div>
        <div>
          <div class="quick-btn-label">Cadastrar Vendedor</div>
          <div class="quick-btn-desc">Novo vendedor</div>
        </div>
      </a>
      <a href="cadastrovenda.php" class="quick-btn">
        <div class="quick-btn-icon">🛒</div>
        <div>
          <div class="quick-btn-label">Registrar Venda</div>
          <div class="quick-btn-desc">Nova venda</div>
        </div>
      </a>
      <a href="relatorios.php" class="quick-btn">
        <div class="quick-btn-icon">📊</div>
        <div>
          <div class="quick-btn-label">Ver Relatórios</div>
          <div class="quick-btn-desc">Análise de dados</div>
        </div>
      </a>
    </div>
  </div>
</body>
</html>
