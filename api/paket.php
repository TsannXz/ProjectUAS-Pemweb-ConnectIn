<?php
/*
 * API PAKET CONNECTIN
 * Mengambil seluruh paket aktif dari database dan mengirimkannya sebagai JSON.
 */
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Metode tidak diizinkan.']);
    exit;
}

$sql = "SELECT id_paket,nama_paket,kecepatan,harga,deskripsi,fasilitas,unggulan
        FROM paket_internet
        WHERE aktif=1
        ORDER BY urutan ASC,nama_paket ASC";
$result = $koneksi->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'Gagal mengambil data paket.']);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $fasilitas = preg_split('/\r\n|\r|\n/',$row['fasilitas'] ?? '');
    $fasilitas = array_values(array_filter(array_map('trim',$fasilitas)));
    $data[] = [
        'id_paket'=>$row['id_paket'],
        'nama_paket'=>$row['nama_paket'],
        'kecepatan'=>$row['kecepatan'],
        'harga'=>(int)$row['harga'],
        'deskripsi'=>$row['deskripsi'],
        'fasilitas'=>$fasilitas,
        'unggulan'=>(bool)$row['unggulan']
    ];
}

echo json_encode(['status'=>'success','data'=>$data],JSON_UNESCAPED_UNICODE);
