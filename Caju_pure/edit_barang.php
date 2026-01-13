<?php
include 'koneksi.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $nama_oil = $_POST['nama_oil'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];
    $gudang = $_POST['gudang'];

    $update = mysqli_query($koneksi, "UPDATE barang SET
        nama_oil='$nama_oil',
        stok='$stok',
        satuan='$satuan',
        gudang='$gudang'
        WHERE id='$id'
    ");

    if($update){
        header("Location: dashboard.php?msg=edit_sukses");
        exit;
    } else {
        echo "<script>alert('Gagal mengubah data'); window.location='dashboard.php';</script>";
    }
}
?>
