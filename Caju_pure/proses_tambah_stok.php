<?php
require_once 'koneksi.php';

// Ambil data dari form
$nama_oil = $_POST['nama_oil'];
$gudang   = $_POST['gudang'];
$stokBaru = (int) $_POST['stok'];

// CEK DATA EXIST
$cek = mysqli_query($koneksi, 
    "SELECT id, stok FROM barang 
     WHERE nama_oil='$nama_oil' AND gudang='$gudang'"
);

if (mysqli_num_rows($cek) > 0) {
    // UPDATE STOK
    $row = mysqli_fetch_assoc($cek);
    $stokTotal = $row['stok'] + $stokBaru;

    mysqli_query($koneksi, 
        "UPDATE barang 
         SET stok='$stokTotal'
         WHERE id='{$row['id']}'"
    );
} else {
    // INSERT BARU
    mysqli_query($koneksi, 
        "INSERT INTO barang (nama_oil, stok, satuan, gudang, tanggal_masuk)
         VALUES ('$nama_oil','$stokBaru','botol','$gudang',CURDATE())"
    );
}

// Setelah selesai, langsung redirect ke dashboard
header("Location: dashboard.php");
exit;
?>
