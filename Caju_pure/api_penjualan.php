<?php
include 'koneksi.php';

$sql = "
SELECT 
  produk,
  SUM(qty) AS total_qty
FROM penjualan
WHERE status = 'Paid'
GROUP BY produk
ORDER BY total_qty DESC
";

$result = $koneksi->query($sql);

$labels = [];
$data   = [];

while ($row = $result->fetch_assoc()) {
    $labels[] = $row['produk'];
    $data[]   = (int)$row['total_qty'];
}

echo json_encode([
    'labels' => $labels,
    'data' => $data
]);
