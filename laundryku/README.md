# 🧺 LaundryKu - Sistem Manajemen Laundry

Aplikasi manajemen laundry dengan 2 role: **User (Pelanggan)** & **Admin**.

## 🛠 Teknologi
- **PHP 7.4+** (native, tanpa framework)
- **MySQL** / MariaDB (via phpMyAdmin)
- **HTML/CSS/JS** vanilla + Chart.js (CDN)
- **XAMPP** sebagai web server lokal

## 📁 Struktur Folder
```
laundryku/
├── config/
│   └── database.php          # Koneksi PDO ke MySQL
├── includes/
│   ├── functions.php         # Helper (auth, format, badge)
│   ├── header.php            # Header HTML
│   ├── footer.php            # Footer HTML
│   ├── nav_user.php          # Bottom nav untuk user
│   └── sidebar_admin.php     # Sidebar untuk admin
├── auth/
│   ├── login.php             # Halaman login
│   ├── register.php          # Halaman daftar
│   └── logout.php
├── user/                     # Halaman pelanggan (mobile-style)
│   ├── dashboard.php         # 03. Dashboard
│   ├── pesan.php             # 04. Form pemesanan
│   ├── pesanan.php           # Daftar pesanan
│   ├── detail.php            # 05. Detail pesanan
│   ├── profil.php            # 06. Profil
│   └── ubah_password.php
├── admin/                    # Halaman admin (desktop)
│   ├── dashboard.php         # A1. Dashboard + chart
│   ├── pesanan.php           # A2. Manajemen pesanan
│   ├── layanan.php           # A3. Manajemen layanan
│   ├── pengguna.php          # A4. Manajemen pengguna
│   └── laporan.php           # A5. Laporan transaksi (+ export CSV)
├── assets/css/style.css      # Design system (warna biru #2563eb)
├── database.sql              # Skema + data awal
├── installer.php             # Set password admin (hapus setelah jalan)
├── index.php                 # Entry point (redirect)
└── README.md
```

## 🚀 Cara Install (XAMPP)

### 1. Letakkan project
Copy folder `laundryku` ke:
```
C:\xampp\htdocs\laundryku
```

### 2. Jalankan XAMPP
Buka **XAMPP Control Panel** → Start **Apache** dan **MySQL**.

### 3. Import database
1. Buka `http://localhost/phpmyadmin`
2. Klik **New** → ketik nama database `laundryku` → **Create**
3. Pilih database `laundryku` → tab **Import** → pilih file `database.sql` → **Go**

### 4. Set password admin
Buka di browser: `http://localhost/laundryku/installer.php`
→ Lalu **HAPUS** file `installer.php` (untuk keamanan).

### 5. Akses aplikasi
- **User**: `http://localhost/laundryku/` → Daftar akun baru
- **Admin**: Login dengan
  - Email: `admin@laundryku.com`
  - Password: `admin123`

## ✨ Fitur

### 👤 User
- Login & Register
- Dashboard (statistik pesanan)
- Buat pesanan baru (pilih layanan, berat, catatan + ringkasan otomatis)
- Riwayat & detail pesanan dengan timeline status
- Profil & ubah password

### 🛠 Admin
- Dashboard dengan 4 statistik + grafik pendapatan 7 hari
- CRUD Pesanan (ubah status: Proses → Selesai → Diambil)
- CRUD Layanan (nama + harga/kg)
- CRUD Pengguna
- Laporan transaksi per periode + **export CSV**

## 🔧 Tools yang Direkomendasikan
- **VS Code** + ekstensi: PHP Intelephense, PHP Server
- **XAMPP** (Apache + MySQL + PHP sudah jadi satu)
- **phpMyAdmin** (sudah include di XAMPP)
- Browser modern (Chrome/Edge/Firefox)
