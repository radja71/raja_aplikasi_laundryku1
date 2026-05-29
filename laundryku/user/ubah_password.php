<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';
requireUser();
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $u=$pdo->prepare("SELECT password FROM users WHERE id=?"); $u->execute([$_SESSION['user_id']]); $u=$u->fetch();
    if(!password_verify($_POST['lama'],$u['password'])) $msg='Password lama salah';
    elseif($_POST['baru']!==$_POST['konfirmasi']) $msg='Konfirmasi tidak sama';
    else {
        $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($_POST['baru'],PASSWORD_DEFAULT),$_SESSION['user_id']]);
        $msg='Password berhasil diubah';
    }
}
$pageTitle='Ubah Password'; include __DIR__.'/../includes/header.php'; ?>
<div class="mobile-wrap">
  <header class="topbar"><a href="profil.php">←</a><b>Ubah Password</b><span></span></header>
  <?php if($msg): ?><div class="alert"><?=$msg?></div><?php endif; ?>
  <form method="POST" class="card">
    <label>Password Lama</label><input type="password" name="lama" required>
    <label>Password Baru</label><input type="password" name="baru" required minlength="6">
    <label>Konfirmasi Password Baru</label><input type="password" name="konfirmasi" required>
    <button class="btn-primary block">Simpan Perubahan</button>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
