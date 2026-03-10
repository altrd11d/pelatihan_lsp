<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbpelatihanlsp"; // sesuaikan dengan nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// echo "Koneksi berhasil"; // aktifkan jika ingin test
?>