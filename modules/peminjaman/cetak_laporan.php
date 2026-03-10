<?php
require '../../dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include '../../config/koneksi.php';

$dompdf = new Dompdf();

$html = "<h2 style='text-align:center;'>Laporan Peminjaman Buku</h2>";
$html .= "<table border='1' width='100%' cellpadding='8'>
<tr>
<th>No</th>
<th>Anggota</th>
<th>Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
</tr>";

$query = mysqli_query($conn,"SELECT * FROM peminjaman");
$no=1;

while($row=mysqli_fetch_array($query)){

$html .= "<tr>
<td>$no</td>
<td>".$row['anggota']."</td>
<td>".$row['buku']."</td>
<td>".$row['tgl_pinjam']."</td>
<td>".$row['tgl_kembali']."</td>
<td>".$row['status']."</td>
</tr>";

$no++;
}

$html .= "</table>";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();

$filename = "laporan_".date("Y-m-d_H-i-s").".pdf";

$output = $dompdf->output();
file_put_contents("../../laporan_pdf/".$filename, $output);

header("Location: ../../modules/laporan/index.php");
?>