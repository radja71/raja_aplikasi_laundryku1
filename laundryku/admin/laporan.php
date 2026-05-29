<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireAdmin();
$dari=$_GET['dari']??date('Y-m-01');
$sampai=$_GET['sampai']??date('Y-m-d');
$s=$pdo->prepare("SELECT p.*,u.nama,l.nama_layanan FROM pesanan p JOIN users u ON u.id=p.user_id JOIN layanan l ON l.id=p.layanan_id WHERE DATE(p.tanggal_pesan) BETWEEN ? AND ? ORDER BY p.tanggal_pesan");
$s->execute([$dari,$sampai]); $rows=$s->fetchAll();
$totalPesanan=count($rows); $totalPendapatan=array_sum(array_column($rows,'total'));
if(isset($_GET['export'])) {
    header('Content-Type: text/csv'); header('Content-Disposition: attachment;filename=laporan_'.$dari.'_'.$sampai.'.csv');
    $f=fopen('php://output','w'); fputcsv($f,['No','Tanggal','Invoice','Pelanggan','Layanan','Berat','Total','Status']);
    foreach($rows as $i=>$r) fputcsv($f,[$i+1,$r['tanggal_pesan'],$r['no_invoice'],$r['nama'],$r['nama_layanan'],$r['berat'],$r['total'],$r['status']]);
    exit;
}
$pageTitle='Laporan Transaksi'; include __DIR__.'/../includes/header.php'; ?>
<div class="admin-layout"><?php include __DIR__.'/../includes/sidebar_admin.php'; ?>
<main class="content">
  <h2>Laporan Transaksi</h2>
  <form class="filter-bar">
    <label>Dari <input type="date" name="dari" value="<?=$dari?>"></label>
    <label>Sampai <input type="date" name="sampai" value="<?=$sampai?>"></label>
    <button class="btn-primary">Generate Laporan</button>
    <a href="?dari=<?=$dari?>&sampai=<?=$sampai?>&export=1" class="btn-outline">⬇ Export CSV</a>
  </form>
  <div class="grid-2">
    <div class="stat-card"><div class="muted small">Total Pesanan</div><div class="stat-num"><?=$totalPesanan?></div></div>
    <div class="stat-card ok"><div class="muted small">Total Pendapatan</div><div class="stat-num"><?=rupiah($totalPendapatan)?></div></div>
  </div>
  <div class="card">
    <b>Detail Transaksi</b>
    <table class="tbl">
      <thead><tr><th>No</th><th>Tanggal</th><th>ID</th><th>Pelanggan</th><th>Layanan</th><th>Total</th></tr></thead>
      <tbody>
      <?php foreach($rows as $i=>$r): ?>
        <tr><td><?=$i+1?></td><td><?=date('d/m/Y',strtotime($r['tanggal_pesan']))?></td><td><?=$r['no_invoice']?></td>
        <td><?=htmlspecialchars($r['nama'])?></td><td><?=htmlspecialchars($r['nama_layanan'])?></td><td><?=rupiah($r['total'])?></td></tr>
      <?php endforeach; ?>
      <tr class="total-row"><td colspan="5"><b>Total Pendapatan</b></td><td><b><?=rupiah($totalPendapatan)?></b></td></tr>
      </tbody>
    </table>
  </div>
</main></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
