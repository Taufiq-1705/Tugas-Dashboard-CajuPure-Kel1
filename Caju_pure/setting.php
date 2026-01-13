<?php
session_start();
require_once 'koneksi.php';


if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}



$id = $_SESSION['id'];

$user = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT username, nama, role FROM users WHERE id='$id'"
));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Settings Page</title>
<link rel="stylesheet" href="setting.css">
</head>
<body>

<!-- HEADER -->
<div class="top-bar">
    <span>Settings Page</span>
    <a href="dashboard.php">Kembali ke Dashboard</a>
</div>

<!-- LOGO -->
<div class="logo-bar">
    <img src="assets/logo.png" class="logo">
</div>

<!-- PROFILE -->
<div class="section-title">Profile</div>

<div class="profile-box">
    <div class="profile-left">
        <div class="avatar"></div>
        <h3><?= htmlspecialchars($user['nama'] ?? '-'); ?></h3>
        <p><?= ucfirst($user['role'] ?? '-'); ?></p>
    </div>

    <div class="profile-right">
        <form action="proses_setting.php" method="POST">
            <input type="hidden" name="type" value="profil">

            <label>Username</label>
            <input type="text" name="username"
                   value="<?= htmlspecialchars($user['username'] ?? ''); ?>"
                   required>

            <label>Password</label>
            <input type="password" name="password"  value="<?= htmlspecialchars($user['password'] ?? ''); ?>"
                   placeholder="Kosongkan jika tidak diubah">

            <label>Role</label>
            <input type="text"
                   value="<?= htmlspecialchars($user['role'] ?? ''); ?>"
                   disabled>

            <button class="btn-save" type="submit">Simpan</button>
        </form>
    </div>
</div>


<!-- GENERAL SETTINGS -->
<div class="section-title">General Settings</div>

<div class="general-box">

    <!-- UBAH NAMA -->
    <form action="proses_setting.php" method="POST">
        <input type="hidden" name="type" value="nama">
        <input type="text" name="nama" placeholder="Ubah Nama Lengkap" required>
        <button>Ubah Nama</button>
    </form>

    <!-- UBAH ROLE (ADMIN SAJA) -->
    <?php if ($_SESSION['role'] === 'admin') : ?>
    <form action="proses_setting.php" method="POST">
        <input type="hidden" name="type" value="role">

        <select name="role" required>
            <option value="">Pilih Role</option>
            <option value="admin">Admin</option>
            <option value="pegawai">Pegawai</option>
        </select>

        <button>Ubah Role</button>
    </form>
    <?php endif; ?>

</div>

</body>
</html>
