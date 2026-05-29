<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireUser();
$layanan = $pdo->query("SELECT * FROM layanan ORDER BY nama_layanan")->fetchAll();
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $lid=(int)$_POST['layanan_id']; $berat=(float)$_POST['berat'];
    $catatan=trim($_POST['catatan']);
    $l=$pdo->prepare("SELECT * FROM layanan WHERE id=?"); $l->execute([$lid]); $l=$l->fetch();
    if($l && $berat>0) {
        $total=$berat * $l['harga_per_kg'];
        $inv=generateInvoice($pdo);
        $pdo->prepare("INSERT INTO pesanan(no_invoice,user_id,layanan_id,berat,total,catatan) VALUES(?,?,?,?,?,?)")
            ->execute([$inv,$_SESSION['user_id'],$lid,$berat,$total,$catatan]);
        header('Location: dashboard.php'); exit;
    } else $msg='Data tidak valid';
}
$pageTitle='Buat Pesanan'; include __DIR__.'/../includes/header.php'; ?>
<div class="mobile-wrap">
  <header class="topbar"><a href="dashboard.php">←</a><b>Buat Pesanan Baru</b><span></span></header>
  <?php if($msg): ?><div class="alert"><?=$msg?></div><?php endif; ?>
  <form method="POST">
    <label>Pilih Layanan</label>
    <select name="layanan_id" id="lay" required>
      <option value="">-- Pilih --</option>
      <?php foreach($layanan as $l): ?>
        <option value="<?=$l['id']?>" data-harga="<?=$l['harga_per_kg']?>" data-nama="<?=htmlspecialchars($l['nama_layanan'])?>">
          <?=htmlspecialchars($l['nama_layanan'])?> - <?=rupiah($l['harga_per_kg'])?> / Kg
        </option>
      <?php endforeach; ?>
    </select>
    <label>Berat Cucian (Kg)</label>
    <input type="number" step="0.1" min="0.1" name="berat" id="berat" required>
    <label>Catatan (Opsional)</label>
    <textarea name="catatan" placeholder="Contoh: Pakaian mudah luntur"></textarea>
    <div class="summary">
      <b>Ringkasan</b>
      <div class="row"><span>Layanan</span><span id="sLay">-</span></div>
      <div class="row"><span>Berat</span><span id="sBerat">- Kg</span></div>
      <div class="row"><span>Harga / Kg</span><span id="sHarga">-</span></div>
      <div class="row total"><b>Total</b><b id="sTotal">Rp 0</b></div>
    </div>
    <button class="btn-primary block">Buat Pesanan</button>
  </form>
</div>
<script>
function fmt(n){return 'Rp '+n.toLocaleString('id-ID');}
function update(){const o=document.getElementById('lay').selectedOptions[0];const b=parseFloat(document.getElementById('berat').value)||0;const h=o?parseFloat(o.dataset.harga||0):0;document.getElementById('sLay').textContent=o&&o.dataset.nama?o.dataset.nama:'-';document.getElementById('sBerat').textContent=b+' Kg';document.getElementById('sHarga').textContent=h?fmt(h):'-';document.getElementById('sTotal').textContent=fmt(b*h);}
document.getElementById('lay').onchange=update;document.getElementById('berat').oninput=update;
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
