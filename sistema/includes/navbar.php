<?php
// includes/navbar.php
if (session_status() === PHP_SESSION_NONE) session_start();

$current = basename($_SERVER['PHP_SELF']);
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Usuário';
$initials  = strtoupper(implode('', array_map(fn($w) => $w[0], array_slice(explode(' ', $user_name), 0, 2))));
?>
<nav class="navbar">
  <a href="paginainicial.php" class="navbar-brand">
    <div class="navbar-brand-icon">🏪</div>
    <span class="navbar-brand-text">GestãoPro</span>
  </a>

  <ul class="navbar-nav">
    <li>
      <a href="paginainicial.php" class="<?= in_array($current, ['paginainicial.php']) ? 'active' : '' ?>">
        <span>🏠</span><span>Página Inicial</span>
      </a>
    </li>
    <li>
      <a href="#" onclick="toggleDropdown(event)" class="<?= strpos($current, 'cadastro') !== false ? 'active' : '' ?>" id="cadastros-nav">
        <span>📋</span><span>Cadastros</span><span>▾</span>
      </a>
      <div class="nav-dropdown" id="cadastros-dropdown" style="display:none;">
        <a href="cadastroproduto.php">📦 Produto</a>
        <a href="cadastrocliente.php">👤 Cliente</a>
        <a href="cadastroequipe.php">👥 Equipe</a>
        <a href="cadastrovendedor.php">🤝 Vendedor</a>
        <a href="cadastrovenda.php">🛒 Venda</a>
      </div>
    </li>
    <li>
      <a href="relatorios.php" class="<?= $current === 'relatorios.php' ? 'active' : '' ?>">
        <span>📊</span><span>Relatórios</span>
      </a>
    </li>
  </ul>

  <div class="navbar-actions">
    <div class="user-badge">
      <div class="user-avatar"><?= htmlspecialchars($initials) ?></div>
      <span class="user-name"><?= htmlspecialchars($user_name) ?></span>
    </div>
    <a href="logout.php" class="btn btn-sm btn-secondary" style="padding: 7px 14px; font-size:0.8rem;">Sair</a>
  </div>
</nav>

<style>
.nav-dropdown {
  position: absolute;
  top: 100%;
  background: #0f1215;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 8px;
  min-width: 180px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.4);
  z-index: 200;
}
.nav-dropdown a {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 14px;
  border-radius: 8px;
  color: #9ca3af !important;
  text-decoration: none;
  font-size: 0.875rem;
  transition: all 0.18s;
}
.nav-dropdown a:hover {
  color: #fff !important;
  background: rgba(255,255,255,0.06);
}
#cadastros-nav { position: relative; }
</style>

<script>
function toggleDropdown(e) {
  e.preventDefault();
  const dd = document.getElementById('cadastros-dropdown');
  dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
}
document.addEventListener('click', function(e) {
  if (!document.getElementById('cadastros-nav').contains(e.target)) {
    document.getElementById('cadastros-dropdown').style.display = 'none';
  }
});
</script>
