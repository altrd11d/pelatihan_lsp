<?php 
session_start();

if($_SESSION['status'] != "login"){
    header("location:../../index.php?pesan=belum_login");
    exit;
}

include '../../config/koneksi.php';
include '../../layout/header.php';

$error = "";

// ==========================
// PROSES SIMPAN
// ==========================
if(isset($_POST['simpan'])){

    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $id_buku    = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali= $_POST['tgl_kembali'];
    $id_petugas = $_SESSION['id_petugas'];

    // 1️⃣ Validasi tanggal
    if($tgl_kembali < $tgl_pinjam){
        $error = "Tanggal kembali tidak boleh sebelum tanggal pinjam!";
    }

    // 2️⃣ Maksimal 7 hari peminjaman
    $selisih = (strtotime($tgl_kembali) - strtotime($tgl_pinjam)) / (60*60*24);
    if($selisih > 7){
        $error = "Maksimal peminjaman hanya 7 hari!";
    }

    // 3️⃣ Cek buku masih tersedia
    $cek_buku = mysqli_query($conn, 
        "SELECT * FROM buku WHERE id_buku='$id_buku' AND st_buku='Tersedia'");
    if(mysqli_num_rows($cek_buku) == 0){
        $error = "Buku sedang tidak tersedia!";
    }

    // 4️⃣ Cek anggota masih punya pinjaman aktif
    $cek_anggota = mysqli_query($conn,
        "SELECT * FROM peminjaman 
         WHERE id_anggota='$id_anggota' 
         AND status='Dipinjam'");
    if(mysqli_num_rows($cek_anggota) > 0){
        $error = "Anggota masih memiliki pinjaman aktif!";
    }

    // Jika tidak ada error
    if($error == ""){

        mysqli_query($conn, "
            INSERT INTO peminjaman 
            (id_anggota,id_buku,id_petugas,tgl_pinjam,tgl_kembali,status)
            VALUES
            ('$id_anggota','$id_buku','$id_petugas','$tgl_pinjam','$tgl_kembali','Dipinjam')
        ");

        mysqli_query($conn, "
            UPDATE buku 
            SET st_buku='Dipinjam'
            WHERE id_buku='$id_buku'
        ");

        echo "<script>
                alert('Peminjaman berhasil!');
                window.location='index.php?alert=tambah';
              </script>";
        exit;
    }
}

// Ambil data dropdown
$anggota = mysqli_query($conn,"SELECT * FROM anggota ORDER BY nama_anggota ASC");
$buku = mysqli_query($conn,"SELECT * FROM buku WHERE st_buku='Tersedia' ORDER BY judul_buku ASC");
?>

<h2>📚 Tambah Peminjaman</h2>

<?php if($error != ""){ ?>
    <div style="color:red; margin-bottom:15px;">
        <strong>Error:</strong> <?= $error; ?>
    </div>
<?php } ?>

<form method="POST">

    <label>Anggota</label>
    <select name="id_anggota" required style="width:100%; padding:8px;">
        <option value="">-- Pilih Anggota --</option>
        <?php while($a = mysqli_fetch_assoc($anggota)){ ?>
            <option value="<?= $a['id_anggota']; ?>">
                <?= $a['nama_anggota']; ?> (<?= $a['nim']; ?>)
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Buku</label>
    <select name="id_buku" required style="width:100%; padding:8px;">
        <option value="">-- Pilih Buku --</option>
        <?php while($b = mysqli_fetch_assoc($buku)){ ?>
            <option value="<?= $b['id_buku']; ?>">
                <?= $b['judul_buku']; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Tanggal Pinjam</label>
    <input type="date" name="tgl_pinjam" required 
           value="<?= date('Y-m-d'); ?>"
           style="width:100%; padding:8px;">

    <br><br>

    <label>Tanggal Kembali (Maks 7 Hari)</label>
    <input type="date" name="tgl_kembali" required 
           style="width:100%; padding:8px;">

    <br><br>

    <button type="submit" name="simpan" class="btn btn-success">
        Simpan Peminjaman
    </button>

    <a href="index.php" class="btn" 
       style="background:#95a5a6; color:white;">
       Batal
    </a>

</form>

<?php include '../../layout/footer.php'; ?>