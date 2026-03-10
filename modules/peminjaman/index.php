<?php 
session_start();

// Cek login
if($_SESSION['status'] != "login"){
    header("location:../../index.php?pesan=belum_login");
    exit;
}

include '../../config/koneksi.php';
include '../../layout/header.php'; 
?>

<div style="display:flex; justify-content:space-between; align-items:center;">
<div>
    <h2 style="margin:0;">📚 Data Peminjaman Buku</h2>
</div>
<div style="display:flex; gap:10px;">";
    <a href="tambah.php" class="btn btn-success">+ Tambah Peminjaman</a>
    <a href="cetak_laporan.php" class="btn btn-primary">+ Cetak Laporan</a>
</div>
</div>

<?php 
if(isset($_GET['alert'])){
    if($_GET['alert'] == "tambah"){
        echo "<div class='alert alert-success'>Peminjaman berhasil ditambahkan.</div>";
    } else if($_GET['alert'] == "kembali"){
        echo "<div class='alert alert-success'>Buku berhasil dikembalikan.</div>";
    }
}
?>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th width="12%">Status</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;

        $query = mysqli_query($conn, "
            SELECT p.*, a.nama_anggota, b.judul_buku
            FROM peminjaman p
            JOIN anggota a ON p.id_anggota = a.id_anggota
            JOIN buku b ON p.id_buku = b.id_buku
            ORDER BY p.id_pinjam DESC
        ");

        if(mysqli_num_rows($query) > 0){
            while($d = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td style="text-align:center;"><?= $no++; ?></td>
            <td><?= $d['nama_anggota']; ?></td>
            <td><?= $d['judul_buku']; ?></td>
            <td><?= $d['tgl_pinjam']; ?></td>
            <td><?= $d['tgl_kembali']; ?></td>
            <td style="text-align:center;">
                <?php if($d['status'] == "Dipinjam"){ ?>
                    <span style="color:red; font-weight:bold;">Dipinjam</span>
                <?php } else { ?>
                    <span style="color:green; font-weight:bold;">Dikembalikan</span>
                <?php } ?>
            </td>
            <td style="text-align: center;">
            <a href="edit.php?id=<?php echo $data['id_anggota']; ?>" class="btn btn-primary" title="Edit Data">Edit</a>
            <a href="hapus.php?id=<?php echo $data['id_anggota']; ?>" class="btn btn-danger" title="Hapus Data" 
                   onclick="return confirm('Apakah Anda yakin ingin menghapus buku [<?php echo $data['judul_buku']; ?>]?')">
                   Hapus
            </a>
            </td>
        </tr>
        <?php 
            }
        } else {
            echo "<tr>
                    <td colspan='7' style='text-align:center; padding:20px; color:#999;'>
                        Belum ada data peminjaman.
                    </td>
                  </tr>";
        }
        ?>
    </tbody>
</table>

<?php 
include '../../layout/footer.php'; 
?>