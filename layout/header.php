<?php
$base_url = "http://localhost/pelatihan_lsp/";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan Digital</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="/pelatihan_lsp/assets/css/style.css">
</head>
<body>
    <nav>
        <div class="logo">SIPERPUS</div>
        <ul>
<li><a href="<?= $base_url ?>dashboard.php">Dashboard</a></li>
<li><a href="<?= $base_url ?>modules/buku/index.php">Data Buku</a></li>
<li><a href="<?= $base_url ?>modules/anggota/index.php">Data Anggota</a></li>
<li><a href="<?= $base_url ?>modules/peminjaman/index.php">Peminjaman</a></li>
        <li><a href="<?= $base_url ?>modules/laporan/index.php">Laporan</a></li>
        <li><a href="<?= $base_url ?>logout.php" style="color:#e74c3c; font-weight:bold;">Logout</a></li>
    </ul>
        </ul>
    </nav>

    <div class="content">