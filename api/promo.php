<?php
/*
 * API PROMO CONNECTIN
 * Mengambil promo aktif berdasarkan paket dan tanggal berlakunya.
 */
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../config/db.php';

function respond($status,$message,$data=[]){
    echo json_encode([
        'status'=>$status,
        'message'=>$message,
        'data'=>$data
    ],JSON_UNESCAPED_UNICODE);
    exit;
}

if($_SERVER['REQUEST_METHOD']!=='GET'){
    http_response_code(405);
    respond('error','Metode tidak diizinkan.');
}

$idPaket=trim($_GET['id_paket']??'');

if($idPaket===''||mb_strlen($idPaket)>20){
    http_response_code(400);
    respond('error','Paket belum dipilih.');
}

$sql="
    SELECT
        p.kode_promo,
        p.nama_promo,
        p.deskripsi,
        p.jenis_diskon,
        p.nilai_diskon
    FROM promo p
    INNER JOIN promo_paket pp ON pp.id_promo=p.id_promo
    INNER JOIN paket_internet pi ON pi.id_paket=pp.id_paket
    WHERE pp.id_paket=?
      AND p.aktif=1
      AND pi.aktif=1
      AND CURDATE() BETWEEN p.tanggal_mulai AND p.tanggal_berakhir
    ORDER BY p.nama_promo ASC
";

$stmt=$koneksi->prepare($sql);

if(!$stmt){
    http_response_code(500);
    respond('error','Gagal menyiapkan data promo.');
}

$stmt->bind_param('s',$idPaket);
$stmt->execute();
$result=$stmt->get_result();

$data=[];

while($row=$result->fetch_assoc()){
    $nilai=(float)$row['nilai_diskon'];

    if($row['jenis_diskon']==='persentase'){
        $diskon=rtrim(rtrim(number_format($nilai,2,'.',''),'0'),'.').'%';
    }elseif($row['jenis_diskon']==='nominal'){
        $diskon='Rp'.number_format($nilai,0,',','.');
    }else{
        $diskon='Gratis instalasi';
    }

    $data[]=[
        'kode_promo'=>$row['kode_promo'],
        'nama_promo'=>$row['nama_promo'],
        'deskripsi'=>$row['deskripsi'],
        'jenis_diskon'=>$row['jenis_diskon'],
        'nilai_diskon'=>$nilai,
        'label_diskon'=>$diskon
    ];
}

$stmt->close();

respond('success','Data promo berhasil diambil.',$data);
