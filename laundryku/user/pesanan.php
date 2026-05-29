<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireUser();
$rows=$pdo->prepare("SELECT p.*,l.nama_layanan FROM pesanan p JOIN layanan l ON l.id=p.layanan_id WHERE user_id=? ORDER BY p.id DESC");
$rows->execute([$_SESSION['user_id']]);
$pageTitle='Pesanan Saya'; include __DIR__.'/../includes/header.php'; ?>
<div class="mobile-wrap">
  <header class="topbar"><a href="dashboard.php">←</a><b>Pesanan Saya</b><span></span></header>
  <?php foreach($rows as $r): ?>
    <a href="detail.php?id=<?=$r['id']?>" class="order-item">
      <div><b><?=$r['no_invoice']?></b> <?=badge($r['status'])?>
        <div class="muted small"><?=htmlspecialchars($r['nama_layanan'])?> · <?=$r['berat']?> Kg · <?=date('d M Y',strtotime($r['tanggal_pesan']))?></div>
        <div class="small"><b><?=rupiah($r['total'])?></b></div>
      </div>
    </a>
  <?php endforeach; ?>
  <?php if(!count($rows)) echo '<p class="muted center">Belum ada pesanan.</p>'; ?>
</div>
<?php include __DIR__.'/../includes/nav_user.php'; include __DIR__.'/../includes/footer.php'; ?>
