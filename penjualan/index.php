<?php
include_once __DIR__ . "/koneksi.php";

// DATA DASHBOARD
$qBarang = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk");
$totalBarang = mysqli_fetch_assoc($qBarang)['total'];

$qStok = mysqli_query($koneksi, "SELECT SUM(stok) AS total FROM produk");
$totalStok = mysqli_fetch_assoc($qStok)['total'] ?? 0;

$qKategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori");
$totalKategori = (int)(mysqli_fetch_assoc($qKategori)['total'] ?? 0);

$qListBarang = mysqli_query($koneksi, "SELECT nama_produk, stok FROM produk ORDER BY stok ASC, nama_produk ASC LIMIT 5");
$daftarBarang = [];

if ($qListBarang) {
    while ($row = mysqli_fetch_assoc($qListBarang)) {
        $daftarBarang[] = $row;
    }
}

$qAman = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk WHERE stok > 5");
$jumlahAman = (int)(mysqli_fetch_assoc($qAman)['total'] ?? 0);
$persenAman = $totalBarang > 0 ? round(($jumlahAman / $totalBarang) * 100) : 0;

include "header.php";
?>

<h2>DASHBOARD</h2>

<div class="dash-wrapper">
    <!-- 3 Kartu KPI -->
    <div class="dash-cards-row">
        <div class="dash-kpi-card">
            <div class="kpi-text">
                <small>Total Barang</small>
                <h4><?= $totalBarang ?></h4>
                <span>Jenis barang terdaftar</span>
            </div>
            <div class="kpi-icon-box">📦</div>
        </div>

        <div class="dash-kpi-card amber">
            <div class="kpi-text">
                <small>Total Stok</small>
                <h4><?= $totalStok ?></h4>
                <span>Unit tersedia</span>
            </div>
            <div class="kpi-icon-box">📊</div>
        </div>

        <div class="dash-kpi-card light-brown">
            <div class="kpi-text">
                <small>Total Kategori</small>
                <h4><?= $totalKategori ?></h4>
                <span>Kelompok produk</span>
            </div>
            <div class="kpi-icon-box">🏷️</div>
        </div>
    </div>

    <!-- Baris 2: Aksi Cepat + Donut -->
    <div class="dash-grid-two">
        <div class="dash-panel">
            <h3>Aksi Cepat <small>Pintasan menu</small></h3>
            <div class="action-buttons">
                <a href="barang.php" class="btn-dash">Kelola Barang</a>
                <a href="kategori.php" class="btn-dash secondary">Kelola Kategori</a>
                <a href="transaksi.php" class="btn-dash secondary">Transaksi &amp; Laporan</a>
            </div>
            <div class="chart-container">
                <div class="chart-axis">
                    <span>Barang: <?= $totalBarang ?></span>
                    <span>Stok: <?= $totalStok ?></span>
                    <span>Kategori: <?= $totalKategori ?></span>
                </div>
            </div>
        </div>

        <div class="dash-panel">
            <h3>Kesiapan Stok <small>Stok &gt; 5</small></h3>
            <div class="donut-container">
                <div class="donut-chart" style="--percent: <?= $persenAman ?>%;">
                    <div class="donut-inner"><?= $persenAman ?>%</div>
                </div>
                <small><?= $jumlahAman ?> dari <?= $totalBarang ?> barang aman</small>
            </div>
        </div>
    </div>

    <!-- Baris 3: Status Barang -->
    <div class="dash-panel">
        <h3>Status Barang <small>Pantauan stok</small></h3>
        <div class="status-list">
            <?php if (!empty($daftarBarang)): ?>
                <?php foreach ($daftarBarang as $item): ?>
                    <?php $isMenipis = (int)$item['stok'] <= 5; ?>
                    <div class="status-item">
                        <span class="status-name">
                            <?= htmlspecialchars($item['nama_produk']) ?> (<?= (int)$item['stok'] ?>)
                        </span>
                        <span class="badge-status <?= $isMenipis ? 'menipis' : 'aman' ?>">
                            <?= $isMenipis ? 'Menipis' : 'Aman' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="status-item">
                    <span class="status-name">Belum ada data barang.</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>