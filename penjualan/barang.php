<?php
include_once __DIR__ . "/koneksi.php";
$pesan = "";

// DELETE: hapus produk
if (isset($_POST["hapus"])) {
    $id = (int) $_POST["hapus"];
    if ($id > 0) {
        $stmtHapus = mysqli_prepare($koneksi, "DELETE FROM produk WHERE id_produk = ?");
        mysqli_stmt_bind_param($stmtHapus, "i", $id);
        $ok = mysqli_stmt_execute($stmtHapus);
        mysqli_stmt_close($stmtHapus);
    
    if ($ok) {
        header("Location: barang.php");
        exit;
    } else {
        // Biasanya gagal kalau produk sudah dipakai di tabel transaksi (FK RESTRICT)
        $pesan = "Produk tidak bisa dihapus karena sudah tercatat di transaksi.";
        }
    }
}

// Parameter cari & filter kategori
$search   = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$kategori = isset($_GET["kategori"]) ? trim($_GET["kategori"]) : "";

// Cek apakah kolom kategori ada di tabel produk (biar aman kalau belum ada)
$adaKategori = false;
$cekKolom = mysqli_query($koneksi, "SHOW COLUMNS FROM produk LIKE 'kategori'");
if ($cekKolom && mysqli_num_rows($cekKolom) > 0) {
    $adaKategori = true;
}

// Ringkasan seluruh produk (3 kartu atas)
$qStat = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_item,
            COALESCE(SUM(stok), 0) AS total_stok,
            COALESCE(SUM(harga * stok), 0) AS nilai_inventaris
     FROM produk"
);
$stat = mysqli_fetch_assoc($qStat);

// READ: ambil produk sesuai filter
$sql    = "SELECT * FROM produk WHERE 1=1";
$params = [];
$types  = "";

if ($search !== "") {
    $sql .= " AND nama_produk LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}
if ($adaKategori && $kategori !== "") {
    $sql .= " AND kategori = ?";
    $params[] = $kategori;
    $types .= "s";
}
$sql .= " ORDER BY nama_produk ASC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$data         = mysqli_stmt_get_result($stmt);
$jumlahTampil = mysqli_num_rows($data);

// Daftar kategori untuk dropdown (hanya jika kolom kategori ada)
$daftarKategori = [];
if ($adaKategori) {
    $qKat = mysqli_query(
        $koneksi,
        "SELECT DISTINCT kategori FROM produk
         WHERE kategori IS NOT NULL AND kategori != ''
         ORDER BY kategori ASC"
    );
    while ($k = mysqli_fetch_assoc($qKat)) {
        $daftarKategori[] = $k["kategori"];
    }
}

include "header.php";
?>

<div class="card-container">
    <h2 class="page-title">Data Barang</h2>

    <?php if ($pesan !== "") { ?>
        <div class="alert-error"><?= aman($pesan) ?></div>
    <?php } ?>

    <!-- 3 Kartu Ringkasan -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div>
                <div class="stat-label">Total Produk</div>
                <div class="stat-value"><?= (int) $stat["total_item"] ?> Item</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div>
                <div class="stat-label">Total Stok</div>
                <div class="stat-value"><?= (int) $stat["total_stok"] ?> Pcs</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div>
                <div class="stat-label">Nilai Inventaris</div>
                <div class="stat-value"><?= rupiah((float) $stat["nilai_inventaris"]) ?></div>
            </div>
        </div>
    </div>

    <!-- Toolbar: Cari, Filter, Tambah -->
    <form method="GET" action="barang.php" class="toolbar">
        <div class="toolbar-left">
            <input
                type="text"
                name="q"
                class="search-input"
                placeholder="Cari barang..."
                value="<?= aman($search) ?>"
            >
            <?php if ($adaKategori) { ?>
                <select name="kategori" class="filter-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($daftarKategori as $kat) { ?>
                        <option value="<?= aman($kat) ?>" <?= $kategori === $kat ? "selected" : "" ?>>
                            <?= aman($kat) ?>
                        </option>
                    <?php } ?>
                </select>
            <?php } ?>
        </div>
        <a class="btn-add" href="form.php">+ Tambah Barang</a>
    </form>

    <!-- Tabel Modern -->
    <div class="table-responsive">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang / Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($jumlahTampil > 0) { ?>
                    <?php $no = 1; ?>
                    <?php while ($b = mysqli_fetch_assoc($data)) { ?>
                        <?php
                        $stok = (int) $b["stok"];
                        if ($stok === 0) {
                            $badgeClass = "badge-habis";
                            $badgeText  = "Habis";
                        } elseif ($stok <= 5) {
                            $badgeClass = "badge-menipis";
                            $badgeText  = "Stok Menipis";
                        } else {
                            $badgeClass = "badge-tersedia";
                            $badgeText  = "Tersedia";
                        }
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="item-name"><?= aman($b["nama_produk"]) ?></div>
                                <?php if ($adaKategori) { ?>
                                    <div class="item-cat"><?= aman($b["kategori"] ?? "-") ?></div>
                                <?php } ?>
                            </td>
                            <td><?= rupiah((float) $b["harga"]) ?></td>
                            <td><?= $stok ?></td>
                            <td><span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span></td>
                            <td class="aksi-col">
                                <a class="btn-ubah" href="form.php?id=<?= (int) $b["id_produk"] ?>">Ubah</a>
                                <form method="post" class="inline-form" onsubmit="return confirm('Yakin hapus produk ini?')">
                                    <button class="btn-hapus" type="submit" name="hapus" value="<?= (int) $b["id_produk"] ?>">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:24px; color:#888;">
                            Data barang tidak ditemukan.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        Menampilkan <?= $jumlahTampil ?> dari <?= (int) $stat["total_item"] ?> barang
    </div>
</div>

<?php
mysqli_stmt_close($stmt);
include "footer.php"; 
?>