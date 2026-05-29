<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireAdmin();
if(isset($_GET['ubah_status'],$_GET['id'])) {
    $st=$_GET['ubah_status']; $id=(int)$_GET['id'];
    if(in_array($st,['Proses','Selesai','Diambil'])) {
        $extra='';
        if($st==='Selesai') $extra=', tanggal_selesai=NOW()';
        if($st==='Diambil') $extra=', tanggal_diambil=NOW()';
        $pdo->prepare("UPDATE pesanan SET status=? $extra WHERE id=?")->execute([$st,$id]);
    }
    header('Location: pesanan.php'); exit;
}
if(isset($_GET['hapus'])) { $pdo->prepare("DELETE FROM pesanan WHERE id=?")->execute([(int)$_GET['hapus']]); header('Location: pesanan.php'); exit; }
$q=trim($_GET['q']??''); $f=$_GET['status']??'';
$sql="SELECT p.*,u.nama,l.nama_layanan FROM pesanan p JOIN users u ON u.id=p.user_id JOIN layanan l ON l.id=p.layanan_id WHERE 1=1";
$par=[];
if($q){ $sql.=" AND (p.no_invoice LIKE ? OR u.nama LIKE ?)"; $par[]="%$q%"; $par[]="%$q%"; }
if($f){ $sql.=" AND p.status=?"; $par[]=$f; }
$sql.=" ORDER BY p.id DESC";
$st=$pdo->prepare($sql); $st->execute($par); $rows=$st->fetchAll();
$pageTitle='Manajemen Pesanan'; include __DIR__.'/../includes/header.php'; ?>
<div class="admin-layout"><?php include __DIR__.'/../includes/sidebar_admin.php'; ?>
<main class="content">
  <h2>Manajemen Pesanan</h2>
  <form class="filter-bar">
    <input name="q" value="<?=htmlspecialchars($q)?>" placeholder="🔍 Cari pesanan, nama, no invoice...">
    <select name="status"><option value="">Semua Status</option>
      <?php foreach(['Proses','Selesai','Diambil'] as $s): ?>
      <option <?=$f===$s?'selected':''?>><?=$s?></option><?php endforeach; ?>
    </select>
    <button class="btn-primary">Filter</button>
  </form>
  <table class="tbl">
    <thead><tr><th>No</th><th>ID</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach($rows as $i=>$r): ?>
      <tr>
        <td><?=$i+1?></td><td><?=$r['no_invoice']?></td><td><?=htmlspecialchars($r['nama'])?></td>
        <td><?=htmlspecialchars($r['nama_layanan'])?></td><td><?=$r['berat']?> Kg</td>
        <td><?=rupiah($r['total'])?></td><td><?=badge($r['status'])?></td>
        <td>
          <select onchange="if(this.value)location='?ubah_status='+this.value+'&id=<?=$r['id']?>'">
            <option value="">Ubah</option><option>Proses</option><option>Selesai</option><option>Diambil</option>
          </select>
          <a href="?hapus=<?=$r['id']?>" onclick="return confirm('Hapus?')" class="btn-danger-sm">🗑</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
