-- Upgrade database ConnectIn untuk fitur promo.
USE connectin_db;

-- 1. Membuat tabel promo.
CREATE TABLE IF NOT EXISTS promo (
    id_promo INT(11) NOT NULL AUTO_INCREMENT,
    kode_promo VARCHAR(30) NOT NULL,
    nama_promo VARCHAR(100) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    jenis_diskon ENUM('persentase','nominal','gratis_instalasi') NOT NULL,
    nilai_diskon DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    tanggal_mulai DATE NOT NULL,
    tanggal_berakhir DATE NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_promo),
    UNIQUE KEY uk_promo_kode (kode_promo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Membuat tabel relasi promo dan paket.
CREATE TABLE IF NOT EXISTS promo_paket (
    id_promo INT(11) NOT NULL,
    id_paket VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (id_promo, id_paket),
    CONSTRAINT fk_promo_paket_promo
        FOREIGN KEY (id_promo)
        REFERENCES promo(id_promo)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_promo_paket_paket
        FOREIGN KEY (id_paket)
        REFERENCES paket_internet(id_paket)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
