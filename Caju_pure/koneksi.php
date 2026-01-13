<?php
$koneksi = new mysqli("localhost", "root", "", "db_cajupure");

if ($koneksi->connect_error) {
    die("Koneksi gagal");
}
