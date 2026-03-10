<?php 
session_start();
// Cek login
if($_SESSION['status'] != "login"){
    header("location:../../index.php?pesan=belum_login");
}

include '../../config/koneksi.php';
include '../../layout/header.php'; 

// 1. Ambil ID dari URL
$id = $_GET['id'];

// 2. Ambil data lama berdasarkan ID
$query_data = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota = '$id'");
$data = mysqli_fetch_array($query_data);

// Jika ID tidak ditemukan
if(mysqli_num_rows($query_data) < 1){
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
}

// 3. PROSES UPDATE DATA (Jika tombol update diklik)
if(isset($_POST['update'])){
    $nim   = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama_anggota = mysqli_real_escape_string($conn, $_POST['nama_anggota']);
    $jurusan    = mysqli_real_escape_string($conn, $_POST['jurusan']);

    // Query Update
    $update = mysqli_query($conn, "UPDATE anggota SET 
                                    nim = '$nim', 
                                    nama_anggota = '$nama_anggota', 
                                    jurusan = '$jurusan' 
                                    WHERE id_anggota = '$id'");

    if($update){
        //echo "<script>window.location.href='index.php?alert=update';</script>";
        echo "<script>window.location.href='index.php?';</script>";
    } else {
        echo "<div class='alert alert-error'>Gagal memperbarui data: " . mysqli_error($conn) . "</div>";
    }
}
?>
<link rel="stylesheet" href="/pelatihan_lsp/assets/css/style.css">
<div class="content-header">
    <h2>Edit Data Buku</h2>
</div>

<div style="max-width: 600px; margin: 20px 0;">
    <form action="" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">NIM</label>
            <input type="text" name="nim" value="<?php echo $data['nim']; ?>" 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Anggota</label>
            <input type="text" name="nama_anggota" value="<?php echo $data['nama_anggota']; ?>" 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">jurusan</label>
            <input type="text" name="jurusan" value="<?php echo $data['jurusan']; ?>" 
                   style="width: 100px; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="border-top: 1px solid #eee; padding-top: 20px;">
            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn" style="background: #95a5a6; color: white;">Batal</a>
        </div>
    </form>
</div>

<?php 
include '../../layout/footer.php'; 
?>