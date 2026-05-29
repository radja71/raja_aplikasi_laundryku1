<?php
session_start();
require __DIR__.'/../config/database.php';
$err = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if($u && password_verify($pass, $u['password'])) {
        $_SESSION['user_id']=$u['id']; $_SESSION['nama']=$u['nama']; $_SESSION['role']=$u['role'];
        header('Location: '.($u['role']==='admin'?'../admin/dashboard.php':'../user/dashboard.php')); exit;
    } else $err = 'Email atau password salah';
}
$pageTitle='Login - LaundryKu'; include __DIR__.'/../includes/header.php'; ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="logo">🧺 <b>LaundryKu</b></div>
    <h2>Selamat Datang 👋</h2>
    <p class="muted">Silakan login untuk melanjutkan</p>
    <?php if($err): ?><div class="alert"><?=$err?></div><?php endif; ?>
    <form method="POST">
      <label>Email</label>
      <input type="email" name="email" required placeholder="Masukkan email">
      <label>Password</label>
      <input type="password" name="password" required placeholder="Masukkan password">
      <button class="btn-primary">Login</button>
    </form>
    <p class="center">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
