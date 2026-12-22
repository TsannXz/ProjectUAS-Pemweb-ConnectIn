<?php
/**
 * Konfigurasi koneksi database.
 * Default ini sesuai pengaturan default XAMPP (user root, tanpa password).
 * Sesuaikan jika environment Anda berbeda.
 */

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'connectin_db';

$koneksi = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$koneksi) {
    http_response_code(500);
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');
