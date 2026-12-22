<?php
/*
 * API SUBMIT PENGAJUAN
 * Memvalidasi pelanggan, paket, dan promo sebelum menyimpan pengajuan.
 */
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../config/db.php';

function respond($status,$message,$extra=[]){
    echo json_encode(array_merge([
        'status'=>$status,
        'message'=>$message
    ],$extra),JSON_UNESCAPED_UNICODE);
    exit;
}

if($_SERVER['REQUEST_METHOD']!=='POST'){
    http_response_code(405);
    respond('error','Metode tidak diizinkan.');
}

$input=json_decode(file_get_contents('php://input'),true);
if(!is_array($input))$input=$_POST;

$nama=trim($input['nama_pelanggan']??'');
$hp=trim($input['no_hp']??'');
$email=trim($input['email']??'');
$alamat=trim($input['alamat_pemasangan']??'');
$paket=trim($input['id_paket']??'');
$promo=trim($input['id_promo']??'');
$catatan=trim($input['catatan']??'');

// Validasi data pelanggan.
$errors=[];

if(mb_strlen($nama)<3||mb_strlen($nama)>100){
    $errors[]='Nama harus terdiri dari 3–100 karakter.';
}

if(!preg_match('/^(08|\+628)[0-9]{8,11}$/',$hp)){
    $errors[]='Format nomor HP tidak valid.';
}

if(!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($email)>100){
    $errors[]='Format email tidak valid.';
}

if(mb_strlen($alamat)<10){
    $errors[]='Alamat pemasangan minimal 10 karakter.';
}

if($paket===''||mb_strlen($paket)>20){
    $errors[]='Paket tidak valid.';
}

if(mb_strlen($promo)>30){
    $errors[]='Kode promo terlalu panjang.';
}

if(mb_strlen($catatan)>5000){
    $errors[]='Catatan terlalu panjang.';
}

if(!empty($errors)){
    http_response_code(422);
    respond('error',implode(' ',$errors));
}

// Memastikan paket masih aktif.
$cek=$koneksi->prepare("
    SELECT id_paket
    FROM paket_internet
    WHERE id_paket=? AND aktif=1
    LIMIT 1
");

if(!$cek){
    http_response_code(500);
    respond('error','Gagal memeriksa paket.');
}

$cek->bind_param('s',$paket);
$cek->execute();
$cek->store_result();

$paketAda=$cek->num_rows===1;
$cek->close();

if(!$paketAda){
    http_response_code(422);
    respond('error','Paket tidak ditemukan atau sedang tidak tersedia.');
}

// Validasi kode promo berdasarkan paket dan tanggal berlaku.
$promoValue=null;

if($promo!==''){
    $cekPromo=$koneksi->prepare("
        SELECT p.kode_promo
        FROM promo p
        INNER JOIN promo_paket pp ON pp.id_promo=p.id_promo
        WHERE p.kode_promo=?
          AND pp.id_paket=?
          AND p.aktif=1
          AND CURDATE() BETWEEN p.tanggal_mulai AND p.tanggal_berakhir
        LIMIT 1
    ");

    if(!$cekPromo){
        http_response_code(500);
        respond('error','Gagal memeriksa kode promo.');
    }

    $cekPromo->bind_param('ss',$promo,$paket);
    $cekPromo->execute();
    $cekPromo->store_result();

    $promoValid=$cekPromo->num_rows===1;
    $cekPromo->close();

    if(!$promoValid){
        http_response_code(422);
        respond('error','Kode promo tidak valid, sudah tidak berlaku, atau tidak sesuai dengan paket yang dipilih.');
    }

    $promoValue=$promo;
}

// Menyimpan pengajuan pelanggan.
$catatanValue=$catatan!==''?$catatan:null;

$stmt=$koneksi->prepare("
    INSERT INTO pengajuan (
        nama_pelanggan,
        no_hp,
        email,
        alamat_pemasangan,
        id_paket,
        id_promo,
        catatan
    ) VALUES (?,?,?,?,?,?,?)
");

if(!$stmt){
    http_response_code(500);
    respond('error','Gagal menyiapkan penyimpanan pengajuan.');
}

$stmt->bind_param(
    'sssssss',
    $nama,
    $hp,
    $email,
    $alamat,
    $paket,
    $promoValue,
    $catatanValue
);

if($stmt->execute()){
    $idPengajuan=$stmt->insert_id;
    $stmt->close();

    respond(
        'success',
        'Pengajuan berhasil disimpan.',
        ['id_pengajuan'=>$idPengajuan]
    );
}

$stmt->close();

http_response_code(500);
respond('error','Gagal menyimpan pengajuan ke database.');
