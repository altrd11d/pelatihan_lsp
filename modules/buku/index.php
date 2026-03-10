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
    <h2 style="margin: 0;">📚 Data Koleksi Buku</h2>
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
            <th>Judul Buku</th>
            <th>Penulis / Pengarang</th>
            <th width="10%" style="text-align: center;">Stok</th>
            <th width="18%" style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        // Mengambil data buku terbaru di posisi atas
        $query = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
        
        if(mysqli_num_rows($query) > 0){
            while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td style="text-align: center;"><?php echo $no++; ?></td>
            <td><strong><?php echo $data['judul_buku']; ?></strong></td>
            <td><?php echo $data['penulis']; ?></td>
            <td style="text-align: center;">
                <?php 
                // Logika warna stok jika sedikit
                $stok = $data['st_buku'];
                $warna_stok = ($stok <= 2) ? 'background: #f8d7da; color: #721c24;' : 'background: #e2e3e5; color: #383d41;';
                ?>
                <span style="padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; <?php echo $warna_stok; ?>">
                    <?php echo $stok; ?>
                </span>
            </td>
            <td style="text-align: center;">
                <a href="edit.php?id=<?php echo $data['id_buku']; ?>" class="btn btn-primary" title="Edit Data">Edit</a>
                <a href="hapus.php?id=<?php echo $data['id_buku']; ?>" class="btn btn-danger" title="Hapus Data" 
                   onclick="return confirm('Apakah Anda yakin ingin menghapus buku [<?php echo $data['judul_buku']; ?>]?')">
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