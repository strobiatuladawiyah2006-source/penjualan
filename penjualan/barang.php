<?php
include_once __DIR__ . "/koneksi.php";
$pesan = "";

// DELETE: hapus produk
if (isset($_POST["hapus"])) {
    $id = (int) $_POST["hapus"];
    $hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk = $id");

    if ($hapus) {
        header("Location: barang.php");
        exit;
    } else {
        // Biasanya gagal kalau produk sudah dipakai di tabel transaksi (FK RESTRICT)
        $pesan = "Produk tidak bisa dihapus karena sudah tercatat di transaksi.";
    }
}

// READ: ambil semua produk
$data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk");
include "header.php";
?>

<h2>Data Barang</h2>

<?php if ($pesan !== "") { ?>
    <p><?= aman($pesan) ?></p>
<?php } ?>

<a class="tombol" href="form.php">+ Tambah Barang</a>

<table>
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while ($b = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= aman($b["nama_produk"]) ?></td>
            <td><?= rupiah($b["harga"]) ?></td>
            <td><?= (int) $b["stok"] ?></td>
            <td class="aksi">
                <a class="tombol" href="form.php?id=<?= (int) $b["id_produk"] ?>">Ubah</a>
                <form method="post" onsubmit="return confirm('Yakin hapus produk ini?')">
                    <button class="hapus" name="hapus" value="<?= (int) $b["id_produk"] ?>">Hapus</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include "footer.php"; ?>