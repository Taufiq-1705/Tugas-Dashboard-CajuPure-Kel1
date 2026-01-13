<?php
include 'koneksi.php';

$sql = "
SELECT 
  produk,
  SUM(total) AS total_pendapatan
FROM penjualan
WHERE status = 'Paid'
GROUP BY produk
ORDER BY total_pendapatan DESC
";

$result = $koneksi->query($sql);

$labels = [];
$data   = [];

while ($row = $result->fetch_assoc()) {
    $labels[] = $row['produk'];
    $data[]   = (int)$row['total_pendapatan'];
}

echo json_encode([
    'labels' => $labels,
    'data' => $data
]);
