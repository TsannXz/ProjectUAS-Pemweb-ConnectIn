-- Membuat tabel paket internet dan memasukkan data paket awal.
USE connectin_db;

CREATE TABLE IF NOT EXISTS paket_internet (
    id_paket VARCHAR(20) PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    kecepatan VARCHAR(30) NOT NULL,
    harga INT UNSIGNED NOT NULL,
    deskripsi TEXT NULL,
    fasilitas TEXT NULL,
    unggulan TINYINT(1) NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    urutan INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO paket_internet
(id_paket,nama_paket,kecepatan,harga,deskripsi,fasilitas,unggulan,aktif,urutan)
VALUES
('basic','Basic','20 Mbps',150000,'Cocok untuk kebutuhan internet harian.','Cocok untuk 1–2 perangkat\nBrowsing & media sosial\nInstalasi standar',0,1,1),
('standard','Standard','50 Mbps',250000,'Cocok untuk keluarga, kerja, dan belajar.','Cocok untuk 3–5 perangkat\nStreaming HD & video call\nKerja / belajar dari rumah',1,1,2),
('premium','Premium','100 Mbps',400000,'Untuk kebutuhan internet berkecepatan tinggi.','Cocok untuk 6+ perangkat\nStreaming 4K & gaming online\nPrioritas penanganan gangguan',0,1,3)
ON DUPLICATE KEY UPDATE
nama_paket=VALUES(nama_paket),
kecepatan=VALUES(kecepatan),
harga=VALUES(harga),
deskripsi=VALUES(deskripsi),
fasilitas=VALUES(fasilitas),
unggulan=VALUES(unggulan),
aktif=VALUES(aktif),
urutan=VALUES(urutan);