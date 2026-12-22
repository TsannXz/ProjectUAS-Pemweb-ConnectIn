<?php
/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN CONNECTIN
|--------------------------------------------------------------------------
| Mengelola paket internet, promo, dan pengajuan pelanggan.
*/

session_start();
require __DIR__ . '/../config/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrf = $_SESSION['csrf_token'];
$pesan = '';
$error = '';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Memvalidasi tanggal.
function tanggalValid($tanggal) {
    $date = DateTime::createFromFormat('!Y-m-d', $tanggal);
    return $date && $date->format('Y-m-d') === $tanggal;
}

// Memastikan promo berlaku untuk paket.
function promoBerlaku($koneksi, $kode, $paket) {
    $stmt = $koneksi->prepare(
        "SELECT p.id_promo
        FROM promo p
        INNER JOIN promo_paket pp ON pp.id_promo = p.id_promo
        WHERE p.kode_promo = ?
        AND pp.id_paket = ?
        AND p.aktif = 1
        AND CURDATE() BETWEEN p.tanggal_mulai AND p.tanggal_berakhir
        LIMIT 1"
    );

    $stmt->bind_param('ss', $kode, $paket);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}

// PROSES FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($csrf, $_POST['csrf_token'] ?? '')) {
        die('Permintaan tidak valid.');
    }

    $aksi = $_POST['aksi'] ?? '';

    // =====================================================
    // CRUD PAKET INTERNET
    // =====================================================

    if ($aksi === 'simpan_paket') {
        $id = trim($_POST['id_paket'] ?? '');
        $nama = trim($_POST['nama_paket'] ?? '');
        $kecepatan = trim($_POST['kecepatan'] ?? '');
        $harga = (int)($_POST['harga'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $fasilitas = trim($_POST['fasilitas'] ?? '');
        $unggulan = isset($_POST['unggulan']) ? 1 : 0;
        $aktif = isset($_POST['aktif']) ? 1 : 0;
        $urutan = (int)($_POST['urutan'] ?? 0);

        if (
            $id === '' || $nama === '' || $kecepatan === '' ||
            $harga <= 0 || $deskripsi === ''
        ) {
            $error = 'Lengkapi seluruh data paket.';
        } elseif (!preg_match('/^[a-zA-Z0-9_-]{1,20}$/', $id)) {
            $error = 'Format ID paket tidak valid.';
        } else {
            $stmt = $koneksi->prepare(
                "INSERT INTO paket_internet
                (id_paket,nama_paket,kecepatan,harga,deskripsi,
                fasilitas,unggulan,aktif,urutan)
                VALUES (?,?,?,?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE
                nama_paket=VALUES(nama_paket),
                kecepatan=VALUES(kecepatan),
                harga=VALUES(harga),
                deskripsi=VALUES(deskripsi),
                fasilitas=VALUES(fasilitas),
                unggulan=VALUES(unggulan),
                aktif=VALUES(aktif),
                urutan=VALUES(urutan)"
            );

            $stmt->bind_param(
                'sssissiii',
                $id,$nama,$kecepatan,$harga,$deskripsi,
                $fasilitas,$unggulan,$aktif,$urutan
            );

            if ($stmt->execute()) {
                $pesan = 'Paket berhasil disimpan.';
            } else {
                $error = 'Gagal menyimpan paket.';
            }
        }
    }

    if ($aksi === 'hapus_paket') {
        $id = trim($_POST['id_paket'] ?? '');

        $stmt = $koneksi->prepare(
            'SELECT COUNT(*) AS total FROM pengajuan WHERE id_paket=?'
        );
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $total = (int)$stmt->get_result()->fetch_assoc()['total'];

        if ($total > 0) {
            $error = 'Paket sudah digunakan. Nonaktifkan paket saja.';
        } else {
            $stmt = $koneksi->prepare(
                'DELETE FROM paket_internet WHERE id_paket=?'
            );
            $stmt->bind_param('s', $id);

            if ($stmt->execute()) {
                $pesan = 'Paket berhasil dihapus.';
            } else {
                $error = 'Gagal menghapus paket.';
            }
        }
    }

    // =====================================================
    // CRUD PROMO
    // =====================================================

    if ($aksi === 'simpan_promo') {
        $id = (int)($_POST['id_promo'] ?? 0);
        $kode = strtoupper(trim($_POST['kode_promo'] ?? ''));
        $nama = trim($_POST['nama_promo'] ?? '');
        $deskripsi = trim($_POST['deskripsi_promo'] ?? '');
        $jenis = $_POST['jenis_diskon'] ?? '';
        $nilai = (float)($_POST['nilai_diskon'] ?? 0);
        $mulai = $_POST['tanggal_mulai'] ?? '';
        $akhir = $_POST['tanggal_berakhir'] ?? '';
        $aktif = isset($_POST['promo_aktif']) ? 1 : 0;
        $paketTerpilih = $_POST['paket_promo'] ?? [];

        $jenisValid = [
            'persentase',
            'nominal',
            'gratis_instalasi'
        ];

        if (
            !preg_match('/^[A-Z0-9_-]{2,30}$/', $kode) ||
            $nama === '' ||
            !in_array($jenis, $jenisValid, true) ||
            $nilai < 0 ||
            ($jenis === 'persentase' && $nilai > 100) ||
            !tanggalValid($mulai) ||
            !tanggalValid($akhir) ||
            $akhir < $mulai ||
            empty($paketTerpilih)
        ) {
            $error = 'Data promo tidak valid. Periksa kembali formulir.';
        } else {
            $paketTerpilih = array_unique(array_map('trim', $paketTerpilih));

            $koneksi->begin_transaction();

            try {
                // Memastikan seluruh paket tersedia.
                $cekPaket = $koneksi->prepare(
                    'SELECT id_paket FROM paket_internet WHERE id_paket=?'
                );

                foreach ($paketTerpilih as $idPaket) {
                    if ($idPaket === '') {
                        throw new Exception('ID paket tidak valid.');
                    }

                    $cekPaket->bind_param('s', $idPaket);
                    $cekPaket->execute();

                    if (!$cekPaket->get_result()->num_rows) {
                        throw new Exception('Paket tidak ditemukan.');
                    }
                }

                // Memperbarui promo.
                if ($id > 0) {
                    $stmt = $koneksi->prepare(
                        "UPDATE promo SET
                        kode_promo=?,nama_promo=?,deskripsi=?,
                        jenis_diskon=?,nilai_diskon=?,
                        tanggal_mulai=?,tanggal_berakhir=?,aktif=?
                        WHERE id_promo=?"
                    );

                    $stmt->bind_param(
                        'ssssdssii',
                        $kode,$nama,$deskripsi,$jenis,$nilai,
                        $mulai,$akhir,$aktif,$id
                    );

                    $stmt->execute();
                } else {
                    // Menambahkan promo baru.
                    $stmt = $koneksi->prepare(
                        "INSERT INTO promo
                        (kode_promo,nama_promo,deskripsi,jenis_diskon,
                        nilai_diskon,tanggal_mulai,tanggal_berakhir,aktif)
                        VALUES (?,?,?,?,?,?,?,?)"
                    );

                    $stmt->bind_param(
                        'ssssdssi',
                        $kode,$nama,$deskripsi,$jenis,$nilai,
                        $mulai,$akhir,$aktif
                    );

                    $stmt->execute();
                    $id = $koneksi->insert_id;
                }

                // Menghapus relasi paket sebelumnya.
                $hapusRelasi = $koneksi->prepare(
                    'DELETE FROM promo_paket WHERE id_promo=?'
                );
                $hapusRelasi->bind_param('i', $id);
                $hapusRelasi->execute();

                // Menyimpan relasi paket baru.
                $tambahRelasi = $koneksi->prepare(
                    'INSERT INTO promo_paket (id_promo,id_paket) VALUES (?,?)'
                );

                foreach ($paketTerpilih as $idPaket) {
                    $tambahRelasi->bind_param('is', $id, $idPaket);
                    $tambahRelasi->execute();
                }

                $koneksi->commit();
                $pesan = 'Promo berhasil disimpan.';

            } catch (Throwable $e) {
                $koneksi->rollback();

                if (
                    $e instanceof mysqli_sql_exception &&
                    $e->getCode() == 1062
                ) {
                    $error = 'Kode promo sudah digunakan.';
                } else {
                    $error = 'Gagal menyimpan promo: ' . $e->getMessage();
                }
            }
        }
    }

    // MENGHAPUS PROMO
    if ($aksi === 'hapus_promo') {
        $id = (int)($_POST['id_promo'] ?? 0);

        $stmt = $koneksi->prepare(
            'SELECT kode_promo FROM promo WHERE id_promo=?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $dataPromo = $stmt->get_result()->fetch_assoc();

        if (!$dataPromo) {
            $error = 'Promo tidak ditemukan.';
        } else {
            $koneksi->begin_transaction();

            try {
                $kode = $dataPromo['kode_promo'];

                // Menghapus kode promo dari pengajuan lama.
                $stmt = $koneksi->prepare(
                    'UPDATE pengajuan SET id_promo=NULL WHERE id_promo=?'
                );
                $stmt->bind_param('s', $kode);
                $stmt->execute();

                // Menghapus promo.
                $stmt = $koneksi->prepare(
                    'DELETE FROM promo WHERE id_promo=?'
                );
                $stmt->bind_param('i', $id);
                $stmt->execute();

                $koneksi->commit();
                $pesan = 'Promo berhasil dihapus.';

            } catch (Throwable $e) {
                $koneksi->rollback();
                $error = 'Gagal menghapus promo.';
            }
        }
    }

    // =====================================================
    // CRUD PENGAJUAN
    // =====================================================

    if ($aksi === 'simpan_pengajuan') {
        $id = (int)($_POST['id_pengajuan'] ?? 0);
        $nama = trim($_POST['nama_pelanggan'] ?? '');
        $hp = trim($_POST['no_hp'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $alamat = trim($_POST['alamat_pemasangan'] ?? '');
        $paket = trim($_POST['id_paket'] ?? '');
        $promo = trim($_POST['id_promo'] ?? '');
        $catatan = trim($_POST['catatan'] ?? '');
        $status = $_POST['status'] ?? 'Menunggu';

        if (
            mb_strlen($nama) < 3 ||
            !preg_match('/^(08|\+628)[0-9]{8,11}$/', $hp) ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            mb_strlen($alamat) < 10 ||
            !in_array(
                $status,
                ['Menunggu','Diproses','Selesai','Ditolak'],
                true
            )
        ) {
            $error = 'Data pengajuan tidak valid.';
        } else {
            $cek = $koneksi->prepare(
                'SELECT id_paket FROM paket_internet WHERE id_paket=?'
            );
            $cek->bind_param('s', $paket);
            $cek->execute();

            if (!$cek->get_result()->num_rows) {
                $error = 'Paket tidak ditemukan.';
            } elseif (
                $promo !== '' &&
                !promoBerlaku($koneksi, $promo, $paket)
            ) {
                $error = 'Promo tidak aktif atau tidak berlaku untuk paket.';
            } else {
                if ($promo === '') {
                    $promo = null;
                }

                if ($id > 0) {
                    $stmt = $koneksi->prepare(
                        "UPDATE pengajuan SET
                        nama_pelanggan=?,no_hp=?,email=?,
                        alamat_pemasangan=?,id_paket=?,id_promo=?,
                        catatan=?,status=?
                        WHERE id_pengajuan=?"
                    );

                    $stmt->bind_param(
                        'ssssssssi',
                        $nama,$hp,$email,$alamat,$paket,
                        $promo,$catatan,$status,$id
                    );
                } else {
                    $stmt = $koneksi->prepare(
                        "INSERT INTO pengajuan
                        (nama_pelanggan,no_hp,email,alamat_pemasangan,
                        id_paket,id_promo,catatan,status)
                        VALUES (?,?,?,?,?,?,?,?)"
                    );

                    $stmt->bind_param(
                        'ssssssss',
                        $nama,$hp,$email,$alamat,$paket,
                        $promo,$catatan,$status
                    );
                }

                if ($stmt->execute()) {
                    $pesan = 'Pengajuan berhasil disimpan.';
                } else {
                    $error = 'Gagal menyimpan pengajuan.';
                }
            }
        }
    }

    // MENGHAPUS PENGAJUAN
    if ($aksi === 'hapus_pengajuan') {
        $id = (int)($_POST['id_pengajuan'] ?? 0);

        $stmt = $koneksi->prepare(
            'DELETE FROM pengajuan WHERE id_pengajuan=?'
        );
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            $pesan = 'Pengajuan berhasil dihapus.';
        } else {
            $error = 'Gagal menghapus pengajuan.';
        }
    }
}

// =========================================================
// DATA DASHBOARD
// =========================================================

$totalPaket = $koneksi->query(
    'SELECT COUNT(*) AS total FROM paket_internet'
)->fetch_assoc()['total'];

$totalPengajuan = $koneksi->query(
    'SELECT COUNT(*) AS total FROM pengajuan'
)->fetch_assoc()['total'];

$totalMenunggu = $koneksi->query(
    "SELECT COUNT(*) AS total FROM pengajuan WHERE status='Menunggu'"
)->fetch_assoc()['total'];

$totalPromo = $koneksi->query(
    'SELECT COUNT(*) AS total FROM promo'
)->fetch_assoc()['total'];

$paket = $koneksi->query(
    'SELECT * FROM paket_internet ORDER BY urutan ASC'
);

$promo = $koneksi->query(
    'SELECT * FROM promo ORDER BY created_at DESC'
);

$pengajuan = $koneksi->query(
    'SELECT * FROM pengajuan ORDER BY tanggal_pengajuan DESC'
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - ConnectIn</title>
<link rel="stylesheet" href="admin.css">
</head>

<body>

<header class="topbar">
    <strong>ConnectIn | Dashboard Admin</strong>
    <div>
        Halo, <?= h($_SESSION['admin_nama'] ?? 'Admin') ?>
        <a href="logout.php">Keluar</a>
    </div>
</header>

<main class="wrap">

<?php if ($pesan): ?>
    <div class="notice success"><?= h($pesan) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="notice danger"><?= h($error) ?></div>
<?php endif; ?>

<h2>Ringkasan Dashboard</h2>

<div class="stats-grid">
    <div class="stat-card">
        <span>Total Paket</span>
        <strong><?= (int)$totalPaket ?></strong>
    </div>

    <div class="stat-card">
        <span>Total Pengajuan</span>
        <strong><?= (int)$totalPengajuan ?></strong>
    </div>

    <div class="stat-card">
        <span>Menunggu</span>
        <strong><?= (int)$totalMenunggu ?></strong>
    </div>

    <div class="stat-card">
        <span>Total Promo</span>
        <strong><?= (int)$totalPromo ?></strong>
    </div>
</div>

<!-- =====================================================
     MANAJEMEN PAKET INTERNET
===================================================== -->

<section class="admin-section">
<h2>Manajemen Paket Internet</h2>

<form method="post" class="admin-form" id="formPaket">
    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
    <input type="hidden" name="aksi" value="simpan_paket">

    <h3>Tambah / Edit Paket</h3>

    <div class="form-grid">
        <label>ID Paket
            <input name="id_paket" required>
        </label>

        <label>Nama Paket
            <input name="nama_paket" required>
        </label>

        <label>Kecepatan
            <input name="kecepatan" required>
        </label>

        <label>Harga
            <input type="number" name="harga" min="1" required>
        </label>

        <label>Urutan
            <input type="number" name="urutan" value="1">
        </label>

        <label>Deskripsi
            <input name="deskripsi" required>
        </label>
    </div>

    <label>Fasilitas
        <textarea name="fasilitas" rows="3"></textarea>
    </label>

    <label class="check-label">
        <input type="checkbox" name="unggulan" value="1">
        Paket unggulan
    </label>

    <label class="check-label">
        <input type="checkbox" name="aktif" value="1" checked>
        Paket aktif
    </label>

    <button class="admin-btn">Simpan Paket</button>
</form>

<div class="table-scroll">
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Kecepatan</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php while ($row = $paket->fetch_assoc()): ?>
<tr>
    <td><?= h($row['id_paket']) ?></td>
    <td><?= h($row['nama_paket']) ?></td>
    <td><?= h($row['kecepatan']) ?></td>
    <td>Rp<?= number_format($row['harga'],0,',','.') ?></td>
    <td><?= $row['aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
    <td>
        <button type="button" class="admin-btn secondary"
            onclick='isiPaket(<?= h(json_encode($row, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP)) ?>)'>
            Edit
        </button>

        <form method="post" class="inline-form"
            onsubmit="return confirm('Hapus paket ini?')">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="aksi" value="hapus_paket">
            <input type="hidden" name="id_paket" value="<?= h($row['id_paket']) ?>">
            <button class="admin-btn danger-btn">Hapus</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</section>

<!-- =====================================================
     MANAJEMEN PROMO
===================================================== -->

<section class="admin-section">
<h2>Manajemen Promo</h2>

<form method="post" class="admin-form" id="formPromo">
    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
    <input type="hidden" name="aksi" value="simpan_promo">
    <input type="hidden" name="id_promo" id="promoId" value="0">

    <h3>Tambah / Edit Promo</h3>

    <div class="form-grid">
        <label>Kode Promo
            <input type="text" name="kode_promo" id="promoKode"
                maxlength="30" required placeholder="PROMO2026">
        </label>

        <label>Nama Promo
            <input type="text" name="nama_promo" id="promoNama" required>
        </label>

        <label>Jenis Diskon
            <select name="jenis_diskon" id="promoJenis" required>
                <option value="persentase">Persentase</option>
                <option value="nominal">Nominal</option>
                <option value="gratis_instalasi">Gratis Instalasi</option>
            </select>
        </label>

        <label>Nilai Diskon
            <input type="number" name="nilai_diskon" id="promoNilai"
                min="0" step="0.01" value="0" required>
        </label>

        <label>Tanggal Mulai
            <input type="date" name="tanggal_mulai" id="promoMulai" required>
        </label>

        <label>Tanggal Berakhir
            <input type="date" name="tanggal_berakhir" id="promoAkhir" required>
        </label>
    </div>

    <label>Deskripsi Promo
        <textarea name="deskripsi_promo" id="promoDeskripsi" rows="3"></textarea>
    </label>

    <label>Paket yang Mendapatkan Promo</label>

    <div class="form-grid">
        <?php
        $opsiPaket = $koneksi->query(
            'SELECT id_paket,nama_paket FROM paket_internet ORDER BY urutan ASC'
        );

        while ($p = $opsiPaket->fetch_assoc()):
        ?>
            <label class="check-label">
                <input type="checkbox" name="paket_promo[]"
                    value="<?= h($p['id_paket']) ?>">
                <?= h($p['nama_paket']) ?>
            </label>
        <?php endwhile; ?>
    </div>

    <label class="check-label">
        <input type="checkbox" name="promo_aktif" id="promoAktif" checked>
        Promo aktif
    </label>

    <button class="admin-btn">Simpan Promo</button>

    <button type="reset" class="admin-btn secondary"
        onclick="setTimeout(resetPromo,0)">
        Reset
    </button>
</form>

<div class="table-scroll">
<table>
<thead>
<tr>
    <th>Kode</th>
    <th>Nama Promo</th>
    <th>Diskon</th>
    <th>Periode</th>
    <th>Paket</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php while ($row = $promo->fetch_assoc()): ?>
<?php
    $stmtRelasi = $koneksi->prepare(
        'SELECT id_paket FROM promo_paket WHERE id_promo=?'
    );
    $stmtRelasi->bind_param('i', $row['id_promo']);
    $stmtRelasi->execute();

    $paketBerlaku = [];
    $hasilRelasi = $stmtRelasi->get_result();

    while ($relasi = $hasilRelasi->fetch_assoc()) {
        $paketBerlaku[] = $relasi['id_paket'];
    }

    $row['paket_berlaku'] = $paketBerlaku;

    if ($row['jenis_diskon'] === 'persentase') {
        $diskon = rtrim(rtrim((string)$row['nilai_diskon'],'0'),'.') . '%';
    } elseif ($row['jenis_diskon'] === 'nominal') {
        $diskon = 'Rp' . number_format($row['nilai_diskon'],0,',','.');
    } else {
        $diskon = 'Gratis Instalasi';
    }
?>
<tr>
    <td><?= h($row['kode_promo']) ?></td>
    <td><?= h($row['nama_promo']) ?></td>
    <td><?= h($diskon) ?></td>
    <td>
        <?= h($row['tanggal_mulai']) ?>
        s.d.
        <?= h($row['tanggal_berakhir']) ?>
    </td>
    <td><?= h(implode(', ', $paketBerlaku)) ?></td>
    <td><?= $row['aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
    <td>
        <button type="button" class="admin-btn secondary"
            onclick='isiPromo(<?= h(json_encode($row, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP)) ?>)'>
            Edit
        </button>

        <form method="post" class="inline-form"
            onsubmit="return confirm('Hapus promo ini?')">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="aksi" value="hapus_promo">
            <input type="hidden" name="id_promo" value="<?= (int)$row['id_promo'] ?>">
            <button class="admin-btn danger-btn">Hapus</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</section>

<!-- =====================================================
     MANAJEMEN PENGAJUAN
===================================================== -->

<section class="admin-section">
<h2>Manajemen Pengajuan Pelanggan</h2>

<form method="post" class="admin-form" id="formPengajuan">
    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
    <input type="hidden" name="aksi" value="simpan_pengajuan">
    <input type="hidden" name="id_pengajuan" id="editPengajuanId" value="0">

    <h3>Tambah / Edit Pengajuan</h3>

    <div class="form-grid">
        <label>Nama Pelanggan
            <input name="nama_pelanggan" required>
        </label>

        <label>Nomor HP
            <input name="no_hp" required>
        </label>

        <label>Email
            <input type="email" name="email" required>
        </label>

        <label>Paket
            <select name="id_paket" id="pengajuanPaket" required>
                <?php
                $paketOptions = $koneksi->query(
                    'SELECT id_paket,nama_paket FROM paket_internet ORDER BY urutan'
                );

                while ($p = $paketOptions->fetch_assoc()):
                ?>
                    <option value="<?= h($p['id_paket']) ?>">
                        <?= h($p['nama_paket']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </label>
    </div>

    <label>Alamat Pemasangan
        <textarea name="alamat_pemasangan" required></textarea>
    </label>

    <label>Promo
        <select name="id_promo" id="pengajuanPromo">
            <option value="">Tanpa Promo</option>
            <?php
            $promoOptions = $koneksi->query(
                "SELECT kode_promo,nama_promo FROM promo
                WHERE aktif=1
                AND CURDATE() BETWEEN tanggal_mulai AND tanggal_berakhir
                ORDER BY nama_promo"
            );

            while ($p = $promoOptions->fetch_assoc()):
            ?>
                <option value="<?= h($p['kode_promo']) ?>">
                    <?= h($p['kode_promo'] . ' - ' . $p['nama_promo']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <label>Catatan
        <textarea name="catatan"></textarea>
    </label>

    <label>Status
        <select name="status">
            <option>Menunggu</option>
            <option>Diproses</option>
            <option>Selesai</option>
            <option>Ditolak</option>
        </select>
    </label>

    <button class="admin-btn">Simpan Pengajuan</button>
</form>

<div class="table-scroll">
<table>
<thead>
<tr>
    <th>Tanggal</th>
    <th>Nama</th>
    <th>Nomor HP</th>
    <th>Email</th>
    <th>Alamat</th>
    <th>Paket</th>
    <th>Promo</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php while ($row = $pengajuan->fetch_assoc()): ?>
<tr>
    <td><?= h($row['tanggal_pengajuan']) ?></td>
    <td><?= h($row['nama_pelanggan']) ?></td>
    <td><?= h($row['no_hp']) ?></td>
    <td><?= h($row['email']) ?></td>
    <td><?= h($row['alamat_pemasangan']) ?></td>
    <td><?= h($row['id_paket']) ?></td>
    <td><?= h($row['id_promo'] ?: '—') ?></td>
    <td><?= h($row['status']) ?></td>
    <td>
        <button type="button" class="admin-btn secondary"
            onclick='isiPengajuan(<?= h(json_encode($row, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP)) ?>)'>
            Edit
        </button>

        <form method="post" class="inline-form"
            onsubmit="return confirm('Hapus pengajuan ini?')">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="aksi" value="hapus_pengajuan">
            <input type="hidden" name="id_pengajuan" value="<?= (int)$row['id_pengajuan'] ?>">
            <button class="admin-btn danger-btn">Hapus</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</section>

</main>

<script>
// Mengisi form paket untuk proses edit.
function isiPaket(data) {
    const form = document.getElementById('formPaket');

    form.querySelector('[name="id_paket"]').value = data.id_paket;
    form.querySelector('[name="nama_paket"]').value = data.nama_paket;
    form.querySelector('[name="kecepatan"]').value = data.kecepatan;
    form.querySelector('[name="harga"]').value = data.harga;
    form.querySelector('[name="deskripsi"]').value = data.deskripsi;
    form.querySelector('[name="fasilitas"]').value = data.fasilitas || '';
    form.querySelector('[name="urutan"]').value = data.urutan;
    form.querySelector('[name="unggulan"]').checked = data.unggulan == 1;
    form.querySelector('[name="aktif"]').checked = data.aktif == 1;

    form.scrollIntoView({behavior:'smooth'});
}

// Mengisi form promo untuk proses edit.
function isiPromo(data) {
    const form = document.getElementById('formPromo');

    form.querySelector('#promoId').value = data.id_promo;
    form.querySelector('#promoKode').value = data.kode_promo;
    form.querySelector('#promoNama').value = data.nama_promo;
    form.querySelector('#promoJenis').value = data.jenis_diskon;
    form.querySelector('#promoNilai').value = data.nilai_diskon;
    form.querySelector('#promoMulai').value = data.tanggal_mulai;
    form.querySelector('#promoAkhir').value = data.tanggal_berakhir;
    form.querySelector('#promoDeskripsi').value = data.deskripsi || '';
    form.querySelector('#promoAktif').checked = data.aktif == 1;

    form.querySelectorAll('[name="paket_promo[]"]').forEach(input => {
        input.checked = (data.paket_berlaku || []).includes(input.value);
    });

    form.scrollIntoView({behavior:'smooth'});
}

// Mengembalikan form promo ke kondisi awal.
function resetPromo() {
    document.getElementById('promoId').value = 0;
}

// Mengisi form pengajuan untuk proses edit.
function isiPengajuan(data) {
    const form = document.getElementById('formPengajuan');

    form.querySelector('#editPengajuanId').value = data.id_pengajuan;
    form.querySelector('[name="nama_pelanggan"]').value = data.nama_pelanggan;
    form.querySelector('[name="no_hp"]').value = data.no_hp;
    form.querySelector('[name="email"]').value = data.email;
    form.querySelector('[name="alamat_pemasangan"]').value = data.alamat_pemasangan;
    form.querySelector('[name="id_paket"]').value = data.id_paket;
    form.querySelector('[name="id_promo"]').value = data.id_promo || '';
    form.querySelector('[name="catatan"]').value = data.catatan || '';
    form.querySelector('[name="status"]').value = data.status;

    form.scrollIntoView({behavior:'smooth'});
}
</script>

</body>
</html>
