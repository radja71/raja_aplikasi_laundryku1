<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) { header('Location: /laundryku/login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit; }

$user_id    = (int) $_SESSION['user_id'];
$pesanan_id = (int) ($_POST['pesanan_id'] ?? 0);
$alasan     = trim($_POST['alasan'] ?? '');

if ($pesanan_id <= 0 || $alasan === '') {
    $_SESSION['error'] = 'Alasan pembatalan wajib diisi.';
    header('Location: dashboard.php'); exit;
}

// Pastikan pesanan milik user & masih bisa dibatalkan
$stmt = $pdo->prepare("SELECT id, status FROM pesanan WHERE id=? AND user_id=?");
$stmt->execute([$pesanan_id, $user_id]);
$pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pesanan) { $_SESSION['error']='Pesanan tidak ditemukan.'; header('Location: dashboard.php'); exit; }
if (!in_array($pesanan['status'], ['pending','proses'])) {
    $_SESSION['error']='Pesanan tidak dapat dibatalkan.'; header('Location: dashboard.php'); exit;
}

$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE pesanan SET status='dibatalkan', alasan_batal=?, dibatalkan_at=NOW() WHERE id=?")
        ->execute([$alasan, $pesanan_id]);

    $pdo->prepare("INSERT INTO notifikasi (user_id, pesanan_id, tipe, pesan) VALUES (?, ?, 'batal', ?)")
        ->execute([$user_id, $pesanan_id, "Pesanan #$pesanan_id dibatalkan. Alasan: $alasan"]);

    $pdo->commit();
    $_SESSION['success'] = 'Pesanan berhasil dibatalkan.';
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['error'] = 'Gagal membatalkan: '.$e->getMessage();
}
header('Location: dashboard.php'); exit;
