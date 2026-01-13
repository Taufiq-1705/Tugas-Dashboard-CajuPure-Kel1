<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

$data = [];

$query = mysqli_query(
    $koneksi,
    "SELECT 
        tanggal,
        negara,
        produk,
        qty,
        harga_satuan,
        total,
        metode
     FROM penjualan
     ORDER BY tanggal DESC"
);

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
