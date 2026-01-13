<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

/* TOTAL PRODUK */
$qProduk = mysqli_query(
    $koneksi,
    "SELECT COUNT(DISTINCT produk) AS total_produk FROM penjualan"
);
$total_produk = mysqli_fetch_assoc($qProduk)['total_produk'] ?? 0;

/* TOTAL BARANG TERJUAL */
$qTerjual = mysqli_query(
    $koneksi,
    "SELECT SUM(qty) AS barang_terjual FROM penjualan"
);
$barang_terjual = mysqli_fetch_assoc($qTerjual)['barang_terjual'] ?? 0;

/* TOTAL PENDAPATAN */
$qPendapatan = mysqli_query(
    $koneksi,
    "SELECT SUM(total) AS pendapatan FROM penjualan"
);
$pendapatan = mysqli_fetch_assoc($qPendapatan)['pendapatan'] ?? 0;

/* DATA GRAFIK */
$produk = [];
$qty = [];

$qGrafik = mysqli_query(
    $koneksi,
    "SELECT produk, SUM(qty) AS total_qty
     FROM penjualan
     GROUP BY produk"
);

while ($row = mysqli_fetch_assoc($qGrafik)) {
    $produk[] = $row['produk'];
    $qty[] = (int)$row['total_qty'];
}

/* RESPONSE */
echo json_encode([
    'total_produk' => (int)$total_produk,
    'barang_terjual' => (int)$barang_terjual,
    'pendapatan' => (int)$pendapatan,
    'produk' => $produk,
    'qty' => $qty
]);
