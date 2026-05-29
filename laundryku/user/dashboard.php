<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireUser();
$uid=$_SESSION['user_id'];
$total=$pdo->prepare("SELECT COUNT(*) c FROM pesanan WHERE user_id=?"); $total->execute([$uid]);
$total=$total->fetch()['c'];
$proses=$pdo->prepare("SELECT COUNT(*) c FROM pesanan WHERE user_id=? AND status='Proses'"); $proses->execute([$uid]);
$proses=$proses->fetch()['c'];
$selesai=$pdo->prepare("SELECT COUNT(*) c FROM pesanan WHERE user_id=? AND status IN('Selesai','Diambil')"); $selesai->execute([$uid]);
$selesai=$selesai->fetch()['c'];
$riwayat=$pdo->prepare("SELECT p.*,l.nama_layanan FROM pesanan p JOIN layanan l ON l.id=p.layanan_id WHERE user_id=? ORDER BY p.id DESC LIMIT 5");
$riwayat->execute([$uid]);
$pageTitle='Dashboard'; include __DIR__.'/../includes/header.php'; ?>
<div class="mobile-wrap">
  <header class="topbar"><div><b>Dashboard</b><div class="muted small">Halo, <?=htmlspecialchars($_SESSION['nama'])?> 👋</div></div><a href="../auth/logout.php" title="Logout">🚪</a></header>
  <div class="stats">
    <div class="stat-card"><div class="muted small">Total Pesanan</div><div class="stat-num"><?=$total?></div><div class="muted small">Semua waktu</div></div>
    <div class="stat-card warn"><div class="muted small">Sedang Proses</div><div class="stat-num"><?=$proses?></div><div class="muted small">Dalam proses</div></div>
    <div class="stat-card ok"><div class="muted small">Selesai</div><div class="stat-num"><?=$selesai?></div><div class="muted small">Siap diambil</div></div>
  </div>
  <a href="pesan.php" class="btn-primary block">+ Buat Pesanan Baru</a>
  <div class="section-head"><b>Riwayat Pesanan</b><a href="pesanan.php">Lihat Semua</a></div>
  <?php foreach($riwayat as $r): ?>
    <a href="detail.php?id=<?=$r['id']?>" class="order-item">
      <div><b><?=$r['no_invoice']?></b> <?=badge($r['status'])?><div class="muted small"><?=htmlspecialchars($r['nama_layanan'])?> · <?=$r['berat']?> Kg · <?=date('d M Y',strtotime($r['tanggal_pesan']))?></div></div>
    </a>
  <?php endforeach; ?>
</div>
<?php include __DIR__.'/../includes/nav_user.php'; include __DIR__.'/../includes/footer.php'; ?>
