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
    $nim   = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama_anggota = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $jurusan    = mysqli_real_escape_string($conn, $_POST['jurusan']);

    // Query Insert
    $query = mysqli_query($conn, "INSERT INTO anggota (nim, nama_anggota, jurusan) VALUES ('$nim', '$nama_anggota', '$jurusan')");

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
    <h2>Tambah Anggota</h2>
</div>

<div style="max-width: 600px; margin: 20px 0;">
    <form action="" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">NIM</label>
            <input type="text" name="nim" placeholder="Masukan NIM..." 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Anggota</label>
            <input type="text" name="nama_anggota" placeholder="Nama anggota..." 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Jurusan</label>
            <input type="text" name="jurusan"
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