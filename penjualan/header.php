<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Penjualan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="aplikasi">
    <header>
        <h1>SISTEM INFORMASI PENJUALAN</h1>
    </header>
    <nav>
        <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'aktif' : '' ?>">Dashboard</a>
        <a href="barang.php" class="<?= basename($_SERVER['PHP_SELF']) == 'barang.php' ? 'aktif' : '' ?>">Data barang</a>
        <a href="kategori.php" class="<?= basename($_SERVER['PHP_SELF']) == 'kategori.php' ? 'aktif' : '' ?>">Data Kategori</a>
        <a href="transaksi.php" class="<?= basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'aktif' : '' ?>">Transaksi &amp; Laporan</a>
    </nav>
    <main>