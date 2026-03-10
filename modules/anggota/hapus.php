<?php
session_start();

// Cek login
if($_SESSION['status'] != "login"){
    header("location:../../index.php?pesan=belum_login");
    exit;
}

// Panggil koneksi
include '../../config/koneksi.php';

// Ambil ID dari URL
if(isset($_GET['id'])){
    
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Cek dulu apakah data ada
    $cek = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$id'");
    
    if(mysqli_num_rows($cek) > 0){

        // Hapus data
        $hapus = mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota='$id'");

        if($hapus){
            header("location:index.php?alert=hapus_berhasil");
        } else {
            header("location:index.php?alert=hapus_gagal");
        }

    } else {
        header("location:index.php?alert=data_tidak_ada");
    }

} else {
    header("location:index.php");
}
?>