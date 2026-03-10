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
$query_data = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id'");
$data = mysqli_fetch_array($query_data);

// Jika ID tidak ditemukan
if(mysqli_num_rows($query_data) < 1){
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
}

// 3. PROSES UPDATE DATA (Jika tombol update diklik)
if(isset($_POST['update'])){
    $judul   = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $stok    = mysqli_real_escape_string($conn, $_POST['st_buku']);

    // Query Update
    $update = mysqli_query($conn, "UPDATE buku SET 
                                    judul_buku = '$judul', 
                                    penulis = '$penulis', 
                                    st_buku = '$stok' 
                                    WHERE id_buku = '$id'");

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
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Judul Buku</label>
            <input type="text" name="judul_buku" value="<?php echo $data['judul_buku']; ?>" 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Penulis / Pengarang</label>
            <input type="text" name="penulis" value="<?php echo $data['penulis']; ?>" 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Jumlah Stok</label>
            <input type="number" name="st_buku" min="0" value="<?php echo $data['st_buku']; ?>" 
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