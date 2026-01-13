<?php
require_once 'koneksi.php';
header('Content-Type: application/json');

$gudang = $_GET['gudang'] ?? '';

$sql = "SELECT * FROM barang";
if ($gudang !== '') {
    $sql .= " WHERE gudang = '".mysqli_real_escape_string($koneksi, $gudang)."'";
}

$query = mysqli_query($koneksi, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
