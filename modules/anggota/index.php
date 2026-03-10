<?php 
session_start();
// Cek login
if($_SESSION['status'] != "login"){
    header("location:../../index.php?pesan=belum_login");
    exit;
}

// 1. Koneksi ke Database
include '../../config/koneksi.php';

// 2. Panggil Layout Header
include '../../layout/header.php'; 
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0;">Data Anggota</h2>
    <a href="tambah.php" class="btn btn-success">+ Tambah Buku Baru</a>
</div>

<?php 
if(isset($_GET['alert'])){
    if($_GET['alert'] == "tambah"){
        echo "<div class='alert alert-success'><strong>Sukses!</strong> Buku baru berhasil ditambahkan ke rak.</div>";
    } else if($_GET['alert'] == "update"){
        echo "<div class='alert alert-success'><strong>Berhasil!</strong> Perubahan data buku telah disimpan.</div>";
    } else if($_GET['alert'] == "hapus"){
        echo "<div class='alert alert-error'><strong>Dihapus!</strong> Buku telah dikeluarkan dari sistem.</div>";
    }
}
?>

<table>
    <thead>
        <tr>
            <th width="5%" style="text-align: center;">No</th>
            <th>NIM</th>
            <th>Nama Anggota</th>
            <th>jurusan</th>
            <th width="18%" style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        // Mengambil data buku terbaru di posisi atas
        $query = mysqli_query($conn, "SELECT * FROM anggota ORDER BY id_anggota DESC");
        
        if(mysqli_num_rows($query) > 0){
            while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td style="text-align: center;"><?php echo $no++; ?></td>
            <td><strong><?php echo $data['nim']; ?></strong></td>
            <td><?php echo $data['nama_anggota']; ?></td>
            <td><?php echo $data['jurusan']; ?></td>

            <td style="text-align: center;">
                <a href="edit.php?id=<?php echo $data['id_anggota']; ?>" class="btn btn-primary" title="Edit Data">Edit</a>
                <a href="hapus.php?id=<?php echo $data['id_anggota']; ?>" class="btn btn-danger" title="Hapus Data" 
                   onclick="return confirm('Apakah Anda yakin ingin menghapus buku [<?php echo $data['nim']; ?>]?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #999;'>Belum ada koleksi buku yang terdaftar.</td></tr>";
        }
        ?>
    </tbody>
</table>

<div style="margin-top: 20px; font-size: 13px; color: #666;">
    * Stok berwarna merah menandakan buku hampir habis (tersisa 2 atau kurang).
</div>

<?php 
// 3. Panggil Layout Footer
include '../../layout/footer.php'; 
?>