<nav class="navbar">
  <div class="nav-brand">🧺 LaundryKu</div>
  <ul class="nav-menu">
    <li><a href="<?= BASE_URL ?>/user/dashboard.php">Dashboard</a></li>
    <li><a href="<?= BASE_URL ?>/user/pesan.php">Pesan Laundry</a></li>
    <li><a href="<?= BASE_URL ?>/user/riwayat.php">Riwayat</a></li>
    <li><a href="<?= BASE_URL ?>/auth/logout.php">Logout (<?= htmlspecialchars($_SESSION['nama'] ?? '') ?>)</a></li>
  </ul>
</nav>
