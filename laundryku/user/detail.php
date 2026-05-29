<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireUser();
$id=(int)$_GET['id'];
$s=$pdo->prepare("SELECT p.*,l.nama_layanan,l.harga_per_kg FROM pesanan p JOIN layanan l ON l.id=p.layanan_id WHERE p.id=? AND user_id=?");
$s->execute([$id,$_SESSION['user_id']]); $p=$s->fetch();
if(!$p){ die('Pesanan tidak ditemukan'); }
$pageTitle='Detail Pesanan'; include __DIR__.'/../includes/header.php'; ?>
<div class="mobile-wrap">
  <header class="topbar"><a href="pesanan.php">←</a><b>Detail Pesanan</b><span></span></header>
  <div class="card">
    <div class="row"><b><?=$p['no_invoice']?></b> <?=badge($p['status'])?></div>
    <div class="row"><span>Tanggal Pesan</span><span><?=tgl($p['tanggal_pesan'])?></span></div>
    <div class="row"><span>Estimasi Selesai</span><span><?=tgl($p['tanggal_selesai'])?></span></div>
  </div>
  <div class="card">
    <b>Detail Pesanan</b>
    <div class="row"><span>Layanan</span><span><?=htmlspecialchars($p['nama_layanan'])?></span></div>
    <div class="row"><span>Berat</span><span><?=$p['berat']?> Kg</span></div>
    <div class="row"><span>Harga / Kg</span><span><?=rupiah($p['harga_per_kg'])?></span></div>
    <div class="row total"><b>Total</b><b><?=rupiah($p['total'])?></b></div>
    <div class="row"><span>Catatan</span><span><?=htmlspecialchars($p['catatan']?:'-')?></span></div>
  </div>
  <div class="card">
    <b>Status Pesanan</b>
    <div class="timeline">
      <div class="ti done">● Proses <span class="muted small"><?=tgl($p['tanggal_pesan'])?></span></div>
      <div class="ti <?=$p['tanggal_selesai']?'done':''?>">● Selesai <span class="muted small"><?=tgl($p['tanggal_selesai'])?></span></div>
      <div class="ti <?=$p['tanggal_diambil']?'done':''?>">● Diambil <span class="muted small"><?=tgl($p['tanggal_diambil'])?></span></div>
    </div>
  </div>
  <a href="https://wa.me/" class="btn-outline block">Hubungi Kami</a>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
