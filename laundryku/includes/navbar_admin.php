<?php
$unread = 0;
try {
  $stmt = $pdo->query("SELECT COUNT(*) c FROM notifikasi WHERE dibaca = 0");
  $unread = (int)$stmt->fetch()['c'];
} catch (Exception $e) {}
?>
<nav class="navbar navbar-admin">
  <div class="nav-brand">🛠️ LaundryKu Admin</div>
  <ul class="nav-menu">
    <li><a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a></li>
    <li><a href="<?= BASE_URL ?>/admin/pesanan.php">Kelola Pesanan</a></li>
    <li><a href="<?= BASE_URL ?>/admin/layanan.php">Layanan</a></li>
    <li>
      <a href="<?= BASE_URL ?>/admin/notifikasi.php">
        Notifikasi
        <?php if ($unread > 0): ?><span class="badge-notif"><?= $unread ?></span><?php endif; ?>
      </a>
    </li>
    <li><a href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
  </ul>
</nav>
