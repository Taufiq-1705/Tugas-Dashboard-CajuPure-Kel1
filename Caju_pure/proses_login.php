<?php
session_start();
require_once 'koneksi.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Query cek username DAN password langsung
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM users 
     WHERE username='$username' 
     AND password='$password'"
);

$user = mysqli_fetch_assoc($query);

if ($user) {

    $_SESSION['login'] = true;
    $_SESSION['id'] = $user['id'];
    $_SESSION['nama']  = $user['nama'];
    $_SESSION['password']  = $user['password'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;

} else {
    echo "Username atau password salah";
    header("Location: login.php");
}
