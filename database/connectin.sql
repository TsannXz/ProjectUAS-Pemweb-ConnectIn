-- =========================================================
-- Connectin — skema database
-- Import lewat phpMyAdmin, atau jalankan:
--   mysql -u root -p < database/connectin.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS connectin_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE connectin_db;

-- Akun admin untuk login ke halaman pengelolaan pengajuan
CREATE TABLE IF NOT EXISTS admin (
  id_admin   INT AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,   -- disimpan dengan password_hash()
  role       VARCHAR(20)  NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Data pengajuan pemasangan dari form daftar.html
CREATE TABLE IF NOT EXISTS pengajuan (
  id_pengajuan      INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan    VARCHAR(100) NOT NULL,
  no_hp             VARCHAR(20)  NOT NULL,
  email             VARCHAR(100) NOT NULL,
  alamat_pemasangan TEXT         NOT NULL,
  id_paket          VARCHAR(20)  NOT NULL,   -- basic | standard | premium
  id_promo          VARCHAR(30)  DEFAULT NULL,
  catatan           TEXT         DEFAULT NULL,
  status            VARCHAR(20)  NOT NULL DEFAULT 'Menunggu', -- Menunggu | Diproses | Selesai
  tanggal_pengajuan DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

/*
|--------------------------------------------------------------------------
| TABEL PAKET INTERNET CONNECTIN
|--------------------------------------------------------------------------
| Menyimpan informasi paket internet yang dapat dikelola admin.
| Data paket nantinya ditampilkan secara dinamis pada website pelanggan.
*/

CREATE TABLE IF NOT EXISTS paket_internet (
    id_paket VARCHAR(20) PRIMARY KEY,
    nama_paket VARCHAR(60) NOT NULL,
    kecepatan VARCHAR(30) NOT NULL,
    harga INT UNSIGNED NOT NULL,
    deskripsi TEXT NOT NULL,
    fasilitas TEXT NOT NULL,
    unggulan TINYINT(1) NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    urutan INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

/*
|--------------------------------------------------------------------------
| DATA AWAL PAKET INTERNET
|--------------------------------------------------------------------------
| Memasukkan tiga paket awal ConnectIn.
| INSERT IGNORE mencegah duplikasi ID paket.
*/

INSERT IGNORE INTO paket_internet
(id_paket, nama_paket, kecepatan, harga, deskripsi, fasilitas, unggulan, aktif, urutan)
VALUES
(
    'basic',
    'Basic',
    '20 Mbps',
    150000,
    'Cocok untuk 1-2 perangkat',
    'Browsing dan media sosial\nInstalasi standar',
    0, 1, 1
),
(
    'standard',
    'Standard',
    '50 Mbps',
    250000,
    'Cocok untuk 3-5 perangkat',
    'Streaming HD dan video call\nKerja dan belajar dari rumah',
    1, 1, 2
),
(
    'premium',
    'Premium',
    '100 Mbps',
    400000,
    'Cocok untuk 6+ perangkat',
    'Streaming 4K dan gaming online\nPrioritas penanganan gangguan',
    0, 1, 3
);