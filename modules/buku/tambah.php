<?php 
session_start();
// Cek login
if($_SESSION['status'] != "login"){
    header("location:../../index.php?pesan=belum_login");
}

// Panggil Koneksi dan Header
include '../../config/koneksi.php';
include '../../layout/header.php'; 

// PROSES SIMPAN DATA (Jika tombol simpan diklik)
if(isset($_POST['simpan'])){
    $judul   = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $stok    = mysqli_real_escape_string($conn, $_POST['st_buku']);

    // Query Insert
    $query = mysqli_query($conn, "INSERT INTO buku (judul_buku, penulis, st_buku) VALUES ('$judul', '$penulis', '$stok')");

    if($query){
        // Jika berhasil, alihkan ke index.php dengan pesan sukses
        // echo "<script>window.location.href='index.php?alert=tambah';</script>"; (sebelumnya)
        echo "<script>window.location.href='index.php';</script>";
    } else {
        echo "<div class='alert alert-error'>Gagal menyimpan data: " . mysqli_error($conn) . "</div>";
    }
}
?>
<link rel="stylesheet" href="/pelatihan_lsp/assets/css/style.css">
<div class="content-header">
    <h2>Tambah Koleksi Buku Baru</h2>
</div>

<div style="max-width: 600px; margin: 20px 0;">
    <form action="" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Judul Buku</label>
            <input type="text" name="judul_buku" placeholder="Masukkan judul buku..." 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Penulis / Pengarang</label>
            <input type="text" name="penulis" placeholder="Nama penulis..." 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Jumlah Stok</label>
            <input type="number" name="st_buku" min="1" value="1" 
                   style="width: 100px; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="border-top: 1px solid #eee; padding-top: 20px;">
            <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
            <a href="index.php" class="btn" style="background: #95a5a6; color: white;">Kembali</a>
        </div>
    </form>
</div>

<?php 
// Panggil Layout Footer
include '../../layout/footer.php'; 
?>