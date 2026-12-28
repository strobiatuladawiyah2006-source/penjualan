<?php
include_once __DIR__ . "/koneksi.php";

// DATA DASHBOARD
$qBarang = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM barang");
$totalBarang = mysqli_fetch_assoc($qBarang)['total'];

$qStok = mysqli_query($koneksi, "SELECT SUM(stok) AS total FROM barang");
$totalStok = mysqli_fetch_assoc($qStok)['total'] ?? 0;

$qKategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori");
$totalKategori = mysqli_fetch_assoc($qKategori)['total'];

// DELETE: hapus barang
if (isset($_POST["hapus"])) {
    $id = (int) $_POST["hapus"];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id = $id");
    header("Location: index.php");
    exit;
}

// READ: ambil semua barang
$data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama");
include "header.php";
?>
<h2>DASHBOARD</h2>
<div class="dashboard">
    <div class="kartu">
        <div class="ikon">📦</div>
        <h3>Total Barang</h3>
    </div>

    <div class="kartu">
        div class="ikon">📊</div>
        <h3>Total Stok</h3>
        <p><?= $totalStok?></p>
    </div>

    <div class="kartu">
        <div class="ikon">🏷️</div>
        <h3>Total Kategori</h3>
        <p><?= $totalKategori ?></p>
    </div>

</div>

<h2>Data Barang</h2>
<a class="tombol" href="form.php">+ Tambah Barang</a>
<table>
    <tr><th>No</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php $no = 1; while ($b = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= aman($b["nama"]) ?></td>
        <td><?= rupiah($b["harga"]) ?></td>
        <td><?= $b["stok"] ?></td>
        <td class="aksi">
            <a class="tombol" href="form.php?id=<?= $b["id"] ?>">Ubah</a>
            <form method="post" onsubmit="return confirm('Yakin hapus barang ini?')">
                <button class="hapus" name="hapus" value="<?= $b["id"] ?>">Hapus</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<?php include "footer.php"; ?>
