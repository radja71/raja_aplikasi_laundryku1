<?php
function redirect($url) { header("Location: $url"); exit; }
function isLogin() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function requireLogin() { if(!isLogin()) redirect('/laundryku/auth/login.php'); }
function requireUser() { requireLogin(); if(isAdmin()) redirect('/laundryku/admin/dashboard.php'); }
function requireAdmin() { requireLogin(); if(!isAdmin()) redirect('/laundryku/user/dashboard.php'); }
function generateInvoice($pdo) {
    $stmt = $pdo->query("SELECT MAX(id) as last FROM pesanan");
    $next = ($stmt->fetch()['last'] ?? 0) + 1;
    return 'INV-' . str_pad($next, 5, '0', STR_PAD_LEFT);
}
function rupiah($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
function tgl($d) { return $d ? date('d M Y H:i', strtotime($d)) : '-'; }
function badge($status) {
    $cls = ['Proses'=>'badge-warning','Selesai'=>'badge-success','Diambil'=>'badge-info'];
    return '<span class="badge '.($cls[$status]??'').'">'.$status.'</span>';
}
