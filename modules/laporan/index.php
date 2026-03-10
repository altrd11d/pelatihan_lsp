<?php
include '../../layout/header.php';
?>

<h2>Arsip Laporan PDF</h2>

<table border="1" cellpadding="10">
<tr>
<th>No</th>
<th>Nama File</th>
<th>Download</th>
</tr>

<?php

$folder = "../../laporan_pdf/";

if(!is_dir($folder)){
    mkdir($folder,0777,true);
}

$files = scandir($folder);

$no = 1;

foreach($files as $file){

if($file != "." && $file != ".."){

echo "<tr>
<td>$no</td>
<td>$file</td>
<td>
<a href='../../laporan_pdf/$file' download>Download</a>
</td>
</tr>";

$no++;
}

}
?>

</table>