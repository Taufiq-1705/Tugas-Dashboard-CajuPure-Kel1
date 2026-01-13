<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$id   = $_SESSION['id'];
$type = $_POST['type'] ?? '';

/* =========================
   UPDATE PROFIL LENGKAP
========================= */
if ($type === 'profil') {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $password = $_POST['password'];

    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($koneksi, "
            UPDATE users 
            SET username='$username',
                nama='$nama',
                password='$password_hash'
            WHERE id='$id'
        ");
    } else {
        mysqli_query($koneksi, "
            UPDATE users 
            SET username='$username',
                nama='$nama'
            WHERE id='$id'
        ");
    }

    $_SESSION['username'] = $username;
    $_SESSION['nama']     = $nama;
}

/* =========================
   UPDATE NAMA SAJA
========================= */
elseif ($type === 'nama') {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);

    mysqli_query($koneksi, "
        UPDATE users 
        SET nama='$nama'
        WHERE id='$id'
    ");

    $_SESSION['nama'] = $nama;
}

/* =========================
   UPDATE ROLE (ADMIN ONLY)
========================= */
elseif ($type === 'role') {

    if ($_SESSION['role'] !== 'admin') {
        die('Akses ditolak');
    }

    $role = $_POST['role'];

    if (!in_array($role, ['admin', 'pegawai'])) {
        die('Role tidak valid');
    }

    mysqli_query($koneksi, "
        UPDATE users 
        SET role='$role'
        WHERE id='$id'
    ");

    $_SESSION['role'] = $role;
}

header("Location: setting.php");
exit;
