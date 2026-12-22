<?php
/**
 * Jalankan SEKALI untuk membuat akun admin default, lalu hapus/pindahkan
 * file ini agar tidak bisa dipanggil ulang dari browser.
 *
 * Cara pakai (lewat XAMPP):
 *   1. Pastikan database sudah diimpor dari database/connectin.sql
 *   2. Buka http://localhost/connectin-site/database/seed_admin.php
 *   3. Login admin: username "admin", password "admin123"
 *   4. Segera ganti password lewat phpMyAdmin setelah login pertama
 */

require __DIR__ . '/../config/db.php';

$username = 'admin';
$password = 'admin123';
$nama     = 'Administrator Connectin';

$cek = $koneksi->prepare('SELECT id_admin FROM admin WHERE username = ?');
$cek->bind_param('s', $username);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo 'Akun admin sudah ada. Tidak ada perubahan.';
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $koneksi->prepare('INSERT INTO admin (nama, username, password) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $nama, $username, $hash);

if ($stmt->execute()) {
    echo 'Akun admin berhasil dibuat. Username: admin — Password: admin123. '
       . 'Silakan hapus file seed_admin.php ini setelah selesai.';
} else {
    echo 'Gagal membuat akun admin: ' . htmlspecialchars($koneksi->error);
}
