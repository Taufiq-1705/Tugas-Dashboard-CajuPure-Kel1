<?php
include 'koneksi.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];

    $delete = mysqli_query($koneksi, "DELETE FROM barang WHERE id='$id'");

    if($delete){
        header("Location: dashboard.php?msg=hapus_sukses");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location='dashboard.php';</script>";
    }
}
?>
