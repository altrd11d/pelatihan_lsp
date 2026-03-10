<?php 
// Mengaktifkan session php
session_start();

// Menghubungkan dengan koneksi
include 'config/koneksi.php';

// Menangkap data yang dikirim dari form
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Menyeleksi data petugas dengan username dan password yang sesuai
$query = mysqli_query($conn, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");

// Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($query);

if($cek > 0){
    $data = mysqli_fetch_assoc($query);
    
    // Membuat session
    $_SESSION['username'] = $username;
    $_SESSION['nama']     = $data['nama_petugas'];
    $_SESSION['id_petugas'] = $data['id_petugas'];
    $_SESSION['status']   = "login";
    
    // Alihkan ke halaman dashboard
    header("location:dashboard.php");
} else {
    // Alihkan kembali ke halaman login dengan pesan gagal
    header("location:index.php?pesan=gagal");
}
?>