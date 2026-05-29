<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireAdmin();
$total=$pdo->query("SELECT COUNT(*) c FROM pesanan")->fetch()['c'];
$proses=$pdo->query("SELECT COUNT(*) c FROM pesanan WHERE status='Proses'")->fetch()['c'];
$selesai=$pdo->query("SELECT COUNT(*) c FROM pesanan WHERE status IN('Selesai','Diambil')")->fetch()['c'];
$pendapatan=$pdo->query("SELECT COALESCE(SUM(total),0) s FROM pesanan WHERE status='Diambil'")->fetch()['s'];
$chart=$pdo->query("SELECT DATE(tanggal_pesan) tgl, SUM(total) total FROM pesanan WHERE tanggal_pesan>=DATE_SUB(CURDATE(),INTERVAL 7 DAY) GROUP BY DATE(tanggal_pesan) ORDER BY tgl")->fetchAll();
$pageTitle='Dashboard Admin'; include __DIR__.'/../includes/header.php'; ?>
<div class="admin-layout">
<?php include __DIR__.'/../includes/sidebar_admin.php'; ?>
<main class="content">
  <header class="adm-top"><h2>Dashboard Admin</h2><div>👤 <?=htmlspecialchars($_SESSION['nama'])?></div></header>
  <div class="grid-4">
    <div class="stat-card"><div class="muted small">📦 Total Pesanan</div><div class="stat-num"><?=$total?></div><div class="muted small">Semua waktu</div></div>
    <div class="stat-card warn"><div class="muted small">⏳ Sedang Diproses</div><div class="stat-num"><?=$proses?></div><div class="muted small">Pesanan</div></div>
    <div class="stat-card ok"><div class="muted small">✅ Selesai</div><div class="stat-num"><?=$selesai?></div><div class="muted small">Pesanan</div></div>
    <div class="stat-card info"><div class="muted small">💰 Total Pendapatan</div><div class="stat-num"><?=rupiah($pendapatan)?></div><div class="muted small">Semua waktu</div></div>
  </div>
  <div class="card">
    <b>Pendapatan (7 Hari Terakhir)</b>
    <canvas id="chart" height="80"></canvas>
  </div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const data = <?=json_encode($chart)?>;
new Chart(document.getElementById('chart'),{type:'line',data:{labels:data.map(d=>d.tgl),datasets:[{label:'Pendapatan',data:data.map(d=>d.total),borderColor:'#2563eb',backgroundColor:'rgba(37,99,235,.1)',tension:.3,fill:true}]},options:{responsive:true,plugins:{legend:{display:false}}}});
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
