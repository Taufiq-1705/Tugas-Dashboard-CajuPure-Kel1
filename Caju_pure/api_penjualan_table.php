<?php
include 'koneksi.php';

$tanggal = $_GET['tanggal'] ?? '';
$produk  = $_GET['produk'] ?? '';
$negara  = $_GET['negara'] ?? '';

$where = "WHERE status = 'Paid'";

if ($tanggal !== '') {
    $where .= " AND DATE_FORMAT(tanggal, '%Y-%m') = '$tanggal'";
}
if ($produk !== '') {
    $where .= " AND produk = '$produk'";
}
if ($negara !== '') {
    $where .= " AND negara = '$negara'";
}

$sql = "
SELECT 
  tanggal,
  SUM(qty) AS terjual,
  SUM(total) AS pendapatan
FROM penjualan
$where
GROUP BY tanggal
ORDER BY tanggal DESC
";

$result = $koneksi->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'tanggal'    => date('d M Y', strtotime($row['tanggal'])),
        'terjual'    => number_format($row['terjual'], 0, ',', '.'),
        'pendapatan' => number_format($row['pendapatan'], 0, ',', '.')
    ];
}

echo json_encode($data);
