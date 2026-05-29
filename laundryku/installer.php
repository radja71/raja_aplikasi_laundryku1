<?php
// Jalankan sekali saja: http://localhost/laundryku/installer.php
require __DIR__.'/config/database.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$pdo->prepare("UPDATE users SET password=? WHERE email='admin@laundryku.com'")->execute([$hash]);
echo "Admin siap! Login: admin@laundryku.com / admin123<br>Hapus file installer.php sekarang.";
