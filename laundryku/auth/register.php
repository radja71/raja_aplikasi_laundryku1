<?php
session_start();
require __DIR__.'/../config/database.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $nama=trim($_POST['nama']); $email=trim($_POST['email']);
    $p=$_POST['password']; $p2=$_POST['konfirmasi'];
    if($p!==$p2) $err='Password tidak sama';
    else {
        try {
            $stmt=$pdo->prepare("INSERT INTO users(nama,email,password,role) VALUES(?,?,?,'user')");
            $stmt->execute([$nama,$email,password_hash($p,PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1'); exit;
        } catch(PDOException $e){ $err='Email sudah terdaftar'; }
    }
}
$pageTitle='Register'; include __DIR__.'/../includes/header.php'; ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="logo">🧺 <b>LaundryKu</b></div>
    <h2>Buat Akun Baru</h2>
    <p class="muted">Isi data diri untuk membuat akun</p>
    <?php if($err): ?><div class="alert"><?=$err?></div><?php endif; ?>
    <form method="POST">
      <label>Nama Lengkap</label><input name="nama" required>
      <label>Email</label><input type="email" name="email" required>
      <label>Password</label><input type="password" name="password" required minlength="6">
      <label>Konfirmasi Password</label><input type="password" name="konfirmasi" required>
      <button class="btn-primary">Daftar</button>
    </form>
    <p class="center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
