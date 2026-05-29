<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireAdmin();
if(isset($_GET['hapus'])){ $pdo->prepare("DELETE FROM users WHERE id=? AND role='user'")->execute([(int)$_GET['hapus']]); header('Location: pengguna.php'); exit; }
$q=trim($_GET['q']??'');
$sql="SELECT * FROM users WHERE role='user'";
$par=[]; if($q){ $sql.=" AND (nama LIKE ? OR email LIKE ?)"; $par[]="%$q%"; $par[]="%$q%"; }
$sql.=" ORDER BY id DESC";
$s=$pdo->prepare($sql); $s->execute($par); $rows=$s->fetchAll();
$pageTitle='Manajemen Pengguna'; include __DIR__.'/../includes/header.php'; ?>
<div class="admin-layout"><?php include __DIR__.'/../includes/sidebar_admin.php'; ?>
<main class="content">
  <h2>Manajemen Pengguna</h2>
  <form class="filter-bar"><input name="q" value="<?=htmlspecialchars($q)?>" placeholder="🔍 Cari nama, email..."><button class="btn-primary">Cari</button></form>
  <table class="tbl">
    <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>No HP</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach($rows as $i=>$r): ?>
      <tr><td><?=$i+1?></td><td><?=htmlspecialchars($r['nama'])?></td><td><?=htmlspecialchars($r['email'])?></td>
      <td><?=htmlspecialchars($r['no_hp']?:'-')?></td>
      <td><a href="?hapus=<?=$r['id']?>" onclick="return confirm('Hapus pengguna?')" class="btn-danger-sm">🗑</a></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
