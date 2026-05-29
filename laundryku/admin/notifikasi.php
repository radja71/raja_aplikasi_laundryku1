<?php
$page_title = 'Notifikasi';
require_once __DIR__ . '/../includes/header.php';
if (empty($_SESSION['user_id']) || $_SESSION['role']!=='admin') { header('Location:'.BASE_URL.'/auth/login.php'); exit; }

if (isset($_GET['baca'])) {
    $pdo->prepare("UPDATE notifikasi SET dibaca=1 WHERE id=?")->execute([(int)$_GET['baca']]);
    header('Location:'.BASE_URL.'/admin/notifikasi.php'); exit;
}
if (isset($_GET['baca_semua'])) {
    $pdo->exec("UPDATE notifikasi SET dibaca=1");
    header('Location:'.BASE_URL.'/admin/notifikasi.php'); exit;
}

require_once __DIR__ . '/../includes/navbar_admin.php';

$rows = $pdo->query("SELECT n.*, u.nama AS user_nama FROM notifikasi n
  JOIN users u ON u.id=n.user_id ORDER BY n.dibaca ASC, n.created_at DESC")->fetchAll();
?>
<div class="container">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
      <h2>📬 Notifikasi</h2>
      <a href="?baca_semua=1" class="btn btn-secondary btn-sm">Tandai Semua Dibaca</a>
    </div>
    <?php if (!$rows): ?>
      <p>Belum ada notifikasi.</p>
    <?php else: foreach ($rows as $n): ?>
      <div class="notif-item <?= $n['dibaca']?'':'unread' ?>">
        <div>
          <span class="badge badge-<?= $n['tipe']==='batal'?'batal':'proses' ?>"><?= $n['tipe'] ?></span>
          <strong> <?= htmlspecialchars($n['user_nama']) ?></strong>
          <p style="margin:.4rem 0"><?= htmlspecialchars($n['pesan']) ?></p>
          <span class="notif-time"><?= date('d M Y H:i', strtotime($n['created_at'])) ?></span>
        </div>
        <?php if (!$n['dibaca']): ?>
          <a href="?baca=<?= $n['id'] ?>" class="btn btn-primary btn-sm">Tandai Dibaca</a>
        <?php endif; ?>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
