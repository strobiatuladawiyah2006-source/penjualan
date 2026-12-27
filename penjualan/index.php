<?php
include_once __DIR__ . "/koneksi.php";

// DATA DASHBOARD
$qBarang = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM barang");
$totalBarang = mysqli_fetch_assoc($qBarang)['total'];

$qStok = mysqli_query($koneksi, "SELECT SUM(stok) AS total FROM barang");
$totalStok = mysqli_fetch_assoc($qStok)['total'] ?? 0;

$qKategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori");
$totalKategori = mysqli_fetch_assoc($qKategori)['total'];

include "header.php";
?>

<h2>DASHBOARD</h2>

<div class="dashboard">

    <!-- Kartu Total Barang -->
    <div class="kartu">
        <div class="ikon">📦</div>
        <h3>Total Barang</h3>
        <p><?= $totalBarang ?></p>
    </div>

    <!-- Kartu Total Stok -->
    <div class="kartu">
        <div class="ikon">📊</div>
        <h3>Total Stok</h3>
        <p><?= $totalStok ?></p>
    </div>

    <!-- Kartu Total Kategori -->
    <div class="kartu">
        <div class="ikon">🏷️</div>
        <h3>Total Kategori</h3>
        <p><?= $totalKategori ?></p>
    </div>

</div>
<?php include "footer.php"; ?>