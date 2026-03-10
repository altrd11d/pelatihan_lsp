<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:index.php?pesan=belum_login");
}

// 1. Panggil Header
include 'layout/header.php'; 
?>

<h2>Dashboard Utama</h2>
<p>Selamat Datang, <strong><?php echo $_SESSION['nama']; ?></strong>.</p>
<p>Gunakan menu di atas untuk mengelola data perpustakaan.</p>

<?php 
// 2. Panggil Footer
include 'layout/footer.php'; 
?>