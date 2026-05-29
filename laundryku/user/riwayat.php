<?php
$page_title = 'Riwayat';
require_once __DIR__ . '/../includes/header.php';
if (empty($_SESSION['user_id']) || $_SESSION['role']!=='user') { header('Location:'.BASE_URL.'/auth/login.php'); exit; }
require_once __DIR__ . '/../includes/navbar_user.php';
$stmt = $pdo->prepare("SELECT p.*, l.nama_layanan FROM pesanan p JOIN layanan l ON l.id=p.layanan_id
  WHERE p.user_id=? AND p.status IN ('selesai','diambil','dibatalkan') ORDER BY p.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll();
?>
<div class="container">
  <div class="card">
    <h2>Riwayat Pesanan</h2>
    <table class="table">
      <thead><tr><th>ID</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $p): ?>
        <tr>
          <td>#<?= $p['id'] ?></td><td><?= htmlspecialchars($p['nama_layanan']) ?></td>
          <td><?= $p['berat'] ?> kg</td><td>Rp <?= number_format($p['total_harga'],0,',','.') ?></td>
          <td><span class="badge badge-<?= $p['status'] ?>"><?= $p['status'] ?></span></td>
          <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
