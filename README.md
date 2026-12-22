# 🌐 ConnectIn — Sistem Layanan Internet

<p align="center">
  <strong>ConnectIn</strong><br>
  <em>Layanan Internet Terpercaya</em>
</p>

---

## 📖 Deskripsi Project

**ConnectIn** merupakan website sistem layanan internet yang dikembangkan untuk memberikan kemudahan kepada calon pelanggan dalam memperoleh informasi mengenai layanan internet, memilih paket sesuai kebutuhan, serta melakukan pengajuan pemasangan internet secara online.

Project ini merupakan pengembangan dari project Ujian Tengah Semester (UTS) mata kuliah Pemrograman Web. Pada pengembangan UAS, ConnectIn mendapatkan pembaruan identitas visual, penyempurnaan tampilan antarmuka, serta pengembangan fungsionalitas sistem.

Selain menyediakan layanan informasi bagi pelanggan, ConnectIn juga memiliki halaman administrator yang digunakan untuk mengelola dan memantau pengajuan pemasangan internet.

### Tujuan Project

- Mempermudah calon pelanggan mendapatkan informasi layanan internet.
- Menyediakan informasi paket internet beserta harga dan kecepatannya.
- Membantu pelanggan menentukan paket internet sesuai kebutuhan.
- Mempermudah proses pengajuan pemasangan internet.
- Membantu administrator mengelola data pengajuan pelanggan.
- Mengembangkan penerapan teknologi pemrograman web menggunakan PHP dan MySQL.

---

## ✨ Fitur Aplikasi

### 1. Website Pelanggan

| No. | Fitur | Deskripsi |
|---|---|---|
| 1 | Beranda | Menampilkan informasi utama dan pengenalan layanan ConnectIn. |
| 2 | Tentang Kami | Menampilkan informasi mengenai ConnectIn. |
| 3 | Paket Internet | Menampilkan pilihan paket Basic, Standard, dan Premium. |
| 4 | Perbandingan Paket | Membandingkan harga dan kecepatan paket internet. |
| 5 | Kalkulator Paket | Memberikan rekomendasi paket berdasarkan jumlah perangkat dan kebutuhan pengguna. |
| 6 | Promo | Menampilkan informasi promosi layanan internet. |
| 7 | Cek Wilayah | Menyediakan simulasi pengecekan ketersediaan layanan berdasarkan wilayah. |
| 8 | Kontak | Menampilkan informasi kontak ConnectIn. |
| 9 | Pendaftaran Internet | Memungkinkan calon pelanggan mengajukan pemasangan internet secara online. |

### 2. Dashboard Administrator

| No. | Fitur | Deskripsi |
|---|---|---|
| 1 | Login Admin | Autentikasi administrator menggunakan username dan password. |
| 2 | Dashboard | Menampilkan data pengajuan pemasangan internet. |
| 3 | Data Pengajuan | Menampilkan informasi pengajuan pelanggan. |
| 4 | Update Status | Memperbarui status pengajuan pelanggan. |
| 5 | Logout | Mengakhiri sesi administrator. |

### Status Pengajuan

- **Menunggu:** Pengajuan baru diterima dan belum diproses.
- **Diproses:** Pengajuan sedang ditindaklanjuti administrator.
- **Selesai:** Pengajuan telah selesai diproses.

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| HTML5 | Membuat struktur halaman website. |
| CSS3 | Mengatur desain, tata letak, dan tampilan website. |
| JavaScript | Mengelola interaksi dan validasi pengguna. |
| jQuery | Membantu pengelolaan interaksi dan AJAX. |
| PHP Native | Mengelola proses backend aplikasi. |
| MySQL | Menyimpan data administrator dan pengajuan pelanggan. |
| XAMPP | Menjalankan server lokal Apache dan MySQL. |
| SVG | Membuat logo dan elemen grafis website. |

**Catatan:** Project ini dikembangkan tanpa menggunakan framework PHP seperti Laravel atau CodeIgniter. Penerapan OOP PHP dan Composer menjadi bagian pengembangan lanjutan untuk memenuhi keseluruhan ketentuan UAS.

---

## 🎨 Identitas Visual

ConnectIn menggunakan konsep desain modern, minimalis, dan profesional dengan dominasi warna biru dan navy.

### Palet Warna

| Nama Warna | Kode Warna |
|---|---|
| Primary Blue | `#2563EB` |
| Accent Blue | `#38BDF8` |
| Secondary Navy | `#0F172A` |
| Background | `#F8FAFC` |
| Success | `#16A34A` |
| Warning | `#F59E0B` |
| Danger | `#DC2626` |

**Tipografi:** Inter

**Tagline:** Layanan Internet Terpercaya.

### Konsep Desain

- Tampilan modern dan minimalis.
- Navigasi yang mudah digunakan.
- Kombinasi warna biru, putih, dan navy.
- Komponen antarmuka yang konsisten.
- Tampilan responsif untuk berbagai ukuran layar.

---

## 📁 Struktur Project

```text
ProjectUAS-Pemweb-ConnectIn/
│
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── update_status.php
│   ├── logout.php
│   └── admin.css
│
├── api/
│   └── submit_pengajuan.php
│
├── config/
│   └── db.php
│
├── database/
│   ├── connectin.sql
│   └── seed_admin.php
│
├── css/
│   ├── style.css
│   └── brand-refresh.css
│
├── js/
│   └── main.js
│
├── images/
│   ├── logo-connectin.svg
│   ├── logo-connectin-dark.svg
│   ├── favicon.svg
│   ├── hero-illustration.svg
│   └── paket-illustration.svg
│
├── index.html
├── paket.html
├── daftar.html
└── README.md
```

### Penjelasan Direktori

| Direktori/File | Keterangan |
|---|---|
| `admin/` | Menyimpan halaman administrator. |
| `api/` | Menyimpan endpoint untuk pemrosesan data pengajuan. |
| `config/` | Menyimpan konfigurasi koneksi database. |
| `database/` | Menyimpan file SQL dan script pembuatan akun admin. |
| `css/` | Menyimpan stylesheet website. |
| `js/` | Menyimpan script JavaScript. |
| `images/` | Menyimpan logo, favicon, dan ilustrasi. |
| `index.html` | Halaman utama website. |
| `paket.html` | Konten informasi paket internet. |
| `daftar.html` | Konten formulir pendaftaran internet. |
| `README.md` | Dokumentasi project. |

---

## 💻 Cara Instalasi dan Menjalankan Project

### A. Persyaratan Sistem

Sebelum menjalankan ConnectIn, pastikan perangkat telah memiliki:

1. XAMPP.
2. PHP yang tersedia melalui XAMPP.
3. MySQL atau MariaDB.
4. Browser seperti Google Chrome, Microsoft Edge, atau Mozilla Firefox.
5. Aplikasi Git (opsional).

### B. Clone Repository

Buka terminal atau Git Bash, kemudian jalankan:

```bash
git clone https://github.com/USERNAME/ProjectUAS-Pemweb-ConnectIn.git
```

Ganti `USERNAME` dengan username GitHub pemilik repository.

### C. Pindahkan Project ke htdocs

Setelah repository berhasil di-clone, pindahkan folder project ke direktori:

```text
C:\xampp\htdocs\
```

Pastikan struktur direktori menjadi:

```text
C:\xampp\htdocs\ProjectUAS-Pemweb-ConnectIn\
```

Pastikan file `index.html` berada langsung di dalam folder tersebut.

### D. Jalankan XAMPP

1. Buka aplikasi XAMPP Control Panel.
2. Klik tombol **Start** pada Apache.
3. Klik tombol **Start** pada MySQL.
4. Pastikan kedua layanan berhasil dijalankan.

### E. Import Database

1. Buka browser.
2. Akses alamat:

```text
http://localhost/phpmyadmin
```

3. Pilih menu **Import**.
4. Klik **Choose File**.
5. Pilih file:

```text
database/connectin.sql
```

6. Klik tombol **Import** atau **Go**.
7. Pastikan database `connectin_db` berhasil dibuat.

Database digunakan untuk menyimpan informasi administrator dan data pengajuan pemasangan internet.

> Jika database sudah tersedia dan berisi data yang ingin dipertahankan, lakukan backup sebelum mengimpor ulang file SQL.

### F. Konfigurasi Database

Buka file:

```text
config/db.php
```

Sesuaikan konfigurasi database dengan pengaturan MySQL lokal.

Contoh konfigurasi XAMPP standar:

```php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'connectin_db';
```

Simpan perubahan konfigurasi apabila diperlukan.

### G. Membuat Akun Administrator

Untuk membuat akun administrator awal, buka:

```text
http://localhost/ProjectUAS-Pemweb-ConnectIn/database/seed_admin.php
```

Kredensial awal:

| Keterangan | Informasi |
|---|---|
| Username | admin |
| Password | admin123 |

Setelah akun berhasil dibuat, hapus file `database/seed_admin.php` agar tidak dapat diakses kembali secara bebas.

Password administrator disimpan menggunakan mekanisme hash, bukan sebagai teks biasa.

### H. Membuka Website

Setelah seluruh konfigurasi selesai, buka halaman utama:

```text
http://localhost/ProjectUAS-Pemweb-ConnectIn/
```

Untuk masuk ke halaman administrator:

```text
http://localhost/ProjectUAS-Pemweb-ConnectIn/admin/login.php
```

**Penting:** Jalankan website melalui localhost, bukan dengan membuka file HTML secara langsung dari File Explorer, karena fitur PHP dan AJAX membutuhkan server lokal.

---

## 🧪 Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fungsi utama aplikasi berjalan sesuai kebutuhan.

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Membuka halaman utama | Website berhasil ditampilkan. |
| 2 | Melihat informasi paket | Informasi paket berhasil ditampilkan. |
| 3 | Menggunakan kalkulator paket | Rekomendasi paket berhasil ditampilkan. |
| 4 | Melakukan cek wilayah | Hasil simulasi pengecekan berhasil ditampilkan. |
| 5 | Mengirim formulir pendaftaran | Data pengajuan berhasil dikirim. |
| 6 | Login administrator | Admin berhasil masuk ke dashboard. |
| 7 | Melihat data pengajuan | Data pelanggan berhasil ditampilkan. |
| 8 | Mengubah status pengajuan | Status berhasil diperbarui. |
| 9 | Logout administrator | Sesi administrator berhasil diakhiri. |

---

## 🔧 Troubleshooting

### 1. Apache Tidak Bisa Berjalan

- Periksa apakah port Apache sedang digunakan aplikasi lain.
- Periksa konfigurasi port Apache pada XAMPP.
- Pastikan tidak ada service lain yang menggunakan port yang sama.

### 2. MySQL Tidak Bisa Berjalan

- Periksa pesan error pada XAMPP Control Panel.
- Pastikan tidak ada service MySQL lain yang menggunakan port yang sama.
- Jangan menghapus folder data MySQL secara manual.

### 3. Koneksi Database Gagal

- Pastikan MySQL sudah aktif.
- Pastikan database `connectin_db` sudah dibuat.
- Periksa username dan password pada `config/db.php`.

### 4. Website Tidak Bisa Dibuka

Pastikan alamat yang digunakan sudah benar:

```text
http://localhost/ProjectUAS-Pemweb-ConnectIn/
```

Pastikan folder project berada di dalam `htdocs`.

### 5. Tampilan Website Tidak Berubah

Lakukan hard refresh menggunakan:

```text
Ctrl + Shift + R
```

Pastikan file CSS dan gambar yang diperbarui berada di repository dan folder project yang benar.

---

## 🚀 Rencana Pengembangan

Pengembangan ConnectIn untuk memenuhi kebutuhan UAS diarahkan pada beberapa peningkatan:

- Penyempurnaan tampilan website pelanggan.
- Pengembangan dashboard administrator.
- Pengembangan manajemen data pelanggan.
- Pengembangan manajemen paket internet.
- Pengembangan manajemen promo.
- Implementasi konsep Object-Oriented Programming (OOP) pada PHP.
- Penggunaan Composer sebagai package manager dan autoloading class PHP.
- Peningkatan keamanan aplikasi.
- Pengujian seluruh fitur sistem.

---

<p align="center">
  <strong>ConnectIn — Layanan Internet Terpercaya.</strong>
  <br>
  <em>Connecting People, Connecting Possibilities.</em>
</p>
