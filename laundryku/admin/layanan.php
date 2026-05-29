<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireAdmin();
if($_SERVER['REQUEST_METHOD']==='POST') {
    $id=$_POST['id']??''; $n=trim($_POST['nama']); $h=(float)$_POST['harga'];
    if($id) $pdo->prepare("UPDATE layanan SET nama_layanan=?,harga_per_kg=? WHERE id=?")->execute([$n,$h,$id]);
    else $pdo->prepare("INSERT INTO layanan(nama_layanan,harga_per_kg) VALUES(?,?)")->execute([$n,$h]);
    header('Location: layanan.php'); exit;
}
if(isset($_GET['hapus'])){ $pdo->prepare("DELETE FROM layanan WHERE id=?")->execute([(int)$_GET['hapus']]); header('Location: layanan.php'); exit; }
$edit=null;
if(isset($_GET['edit'])){ $s=$pdo->prepare("SELECT * FROM layanan WHERE id=?"); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
$rows=$pdo->query("SELECT * FROM layanan ORDER BY id")->fetchAll();
$pageTitle='Manajemen Layanan'; include __DIR__.'/../includes/header.php'; ?>
<div class="admin-layout"><?php include __DIR__.'/../includes/sidebar_admin.php'; ?>
<main class="content">
  <div class="adm-top"><h2>Manajemen Layanan</h2></div>
  <table class="tbl">
    <thead><tr><th>No</th><th>Nama Layanan</th><th>Harga / Kg</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach($rows as $i=>$r): ?>
      <tr><td><?=$i+1?></td><td><?=htmlspecialchars($r['nama_layanan'])?></td><td><?=rupiah($r['harga_per_kg'])?></td>
      <td><a href="?edit=<?=$r['id']?>">✏️</a> <a href="?hapus=<?=$r['id']?>" onclick="return confirm('Hapus?')">🗑</a></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="card">
    <b><?=$edit?'Edit Layanan':'Tambah Layanan'?></b>
    <form method="POST">
      <?php if($edit): ?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif; ?>
      <label>Nama Layanan</label><input name="nama" required value="<?=htmlspecialchars($edit['nama_layanan']??'')?>">
      <label>Harga per Kg (Rp)</label><input type="number" name="harga" required value="<?=$edit['harga_per_kg']??''?>">
      <div style="display:flex;gap:8px;margin-top:8px"><a href="layanan.php" class="btn-outline">Batal</a><button class="btn-primary">Simpan</button></div>
    </form>
  </div>
</main></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
