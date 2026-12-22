<?php
session_start();
require __DIR__ . '/../config/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$id     = (int) ($_POST['id_pengajuan'] ?? 0);
$status = $_POST['status'] ?? '';

if ($id > 0 && in_array($status, ['Menunggu', 'Diproses', 'Selesai'], true)) {
    $stmt = $koneksi->prepare('UPDATE pengajuan SET status = ? WHERE id_pengajuan = ?');
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
}

header('Location: dashboard.php');
exit;
