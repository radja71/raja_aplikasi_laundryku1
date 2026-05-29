<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireUser();
$u=$pdo->prepare("SELECT * FROM users WHERE id=?"); $u->execute([$_SESSION['user_id']]); $u=$u->fetch();
$pageTitle='Profil'; include __DIR__.'/../includes/header.php'; ?>
<div class="mobile-wrap">
  <header class="topbar"><span></span><b>Profil Saya</b><span></span></header>
  <div class="card center">
    <div style="font-size:48px">👤</div>
    <b><?=htmlspecialchars($u['nama'])?></b>
    <div class="muted"><?=htmlspecialchars($u['email'])?></div>
  </div>
  <div class="card">
    <a href="profil.php" class="menu-item">👤 Informasi Akun ›</a>
    <a href="ubah_password.php" class="menu-item">🔒 Ubah Password ›</a>
    <a href="../auth/logout.php" class="menu-item danger">🚪 Logout</a>
  </div>
</div>
<?php include __DIR__.'/../includes/nav_user.php'; include __DIR__.'/../includes/footer.php'; ?>
