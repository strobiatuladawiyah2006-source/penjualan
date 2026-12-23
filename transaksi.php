<?php
include "koneksi.php";
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = (int) $_POST["id_barang"];
    $jumlah = (int) $_POST["jumlah"];
    $hasil  = mysqli_query($koneksi, "SELECT * FROM barang WHERE id = $id");
    $b      = mysqli_fetch_assoc($hasil);

    if (!$b || $jumlah < 1) {
        $pesan = "Pilih barang dan isi jumlahnya.";
    } elseif ($jumlah > $b["stok"]) {
        $pesan = "Stok tidak cukup.";
    } else {
        $total = $b["harga"] * $jumlah;
        $sql = mysqli_prepare($koneksi, "INSERT INTO transaksi (nama_barang, harga, jumlah, total) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($sql, "siii", $b["nama"], $b["harga"], $jumlah, $total);
        mysqli_stmt_execute($sql);
        // Kurangi stok barang
        mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah WHERE id = $id");
        header("Location: transaksi.php");
        exit;
    }
}

$barang  = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama");
$riwayat = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY id DESC");
$pendapatan = 0;
include "header.php";
?>
<h2>Transaksi Baru</h2>
<p class="pesan"><?= $pesan ?></p>
<form method="post">
    <label>Barang</label>
    <select name="id_barang" required>
        <option value="">-- Pilih Barang --</option>
        <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
        <option value="<?= $b["id"] ?>"><?= aman($b["nama"]) ?> - <?= rupiah($b["harga"]) ?> (stok <?= $b["stok"] ?>)</option>
        <?php } ?>
    </select>
    <label>Jumlah</label>
    <input type="number" name="jumlah" min="1" value="1" required>
    <button>Simpan Transaksi</button>
</form>

<h2>Laporan Penjualan</h2>
<table>
    <tr><th>Tanggal</th><th>Barang</th><th>Harga</th><th>Jumlah</th><th>Total</th></tr>
    <?php while ($t = mysqli_fetch_assoc($riwayat)) { $pendapatan += $t["total"]; ?>
    <tr>
        <td><?= $t["tanggal"] ?></td>
        <td><?= aman($t["nama_barang"]) ?></td>
        <td><?= rupiah($t["harga"]) ?></td>
        <td><?= $t["jumlah"] ?></td>
        <td><?= rupiah($t["total"]) ?></td>
    </tr>
    <?php } ?>
    <tr><th colspan="4">Total Pendapatan</th><th><?= rupiah($pendapatan) ?></th></tr>
</table>
<?php include "footer.php"; ?>
