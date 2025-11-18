<?php
// KONFIGURASI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "siswa_db";

// KONEKSI
$koneksi = mysqli_connect($host, $user, $pass, $dbname);

// CEK KONEKSI
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}