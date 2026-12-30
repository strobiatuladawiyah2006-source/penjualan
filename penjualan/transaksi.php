<?php
include_once __DIR__ . "/koneksi.php";
$pesan = "";

if (isset($_POST["simpan"])) {
    $id_pelanggan = (int) $_POST["id_pelanggan"];
    $id_produk    = (int) $_POST["id_produk"];
    $jumlah       = (int) $_POST["jumlah"];

    $pel   = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan = $id_pelanggan");
    $hasil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $id_produk");
    $p     = $hasil ? mysqli_fetch_assoc($hasil) : null;

    if (!$p || !$pel || mysqli_num_rows($pel) === 0 || $jumlah < 1) {
        $pesan = "Data transaksi tidak valid!";
    } elseif ($jumlah > (int) $p["stok"]) {
        $pesan = "Stok produk tidak mencukupi!";
    } else {
        $total = (int) $p["harga"] * $jumlah;
        mysqli_begin_transaction($koneksi);

        $stok = mysqli_query(
            $koneksi,
            "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = $id_produk AND stok >= $jumlah"
        );
        $affected_stok = mysqli_affected_rows($koneksi);

        $simpan = mysqli_query(
            $koneksi,
            "INSERT INTO transaksi (id_pelanggan, id_produk, jumlah, total_harga, status)
             VALUES ($id_pelanggan, $id_produk, $jumlah, $total, 'selesai')"
        );

        if ($stok && $affected_stok === 1 && $simpan) {
            mysqli_commit($koneksi);
            header("Location: transaksi.php");
            exit;
        } else {
            mysqli_rollback($koneksi);
            $pesan = "Transaksi gagal disimpan!";
        }
    }
}

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan");
$produk    = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk");
$riwayat   = mysqli_query(
    $koneksi,
    "SELECT t.*, p.nama_pelanggan, r.nama_produk AS nama_barang
     FROM transaksi t
     JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
     JOIN produk r ON t.id_produk = r.id_produk
     ORDER BY t.id_transaksi DESC"
);

include "header.php";
?>

<h2>Transaksi & Laporan</h2>

<?php if ($pesan !== "") { ?>
    <p><?= aman($pesan) ?></p>
<?php } ?>

<form method="post" class="form-transaksi">
    <div>
        <label>Pelanggan</label>
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while ($pel = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?= (int) $pel['id_pelanggan'] ?>">
                    <?= aman($pel['nama_pelanggan']) ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div>
        <label>Produk</label>
        <select name="id_produk" required>
            <option value="">-- Pilih Produk --</option>
            <?php while ($brg = mysqli_fetch_assoc($produk)) { ?>
                <option value="<?= (int) $brg['id_produk'] ?>">
                    <?= aman($brg['nama_produk']) ?> - <?= rupiah($brg['harga']) ?> (stok <?= (int) $brg['stok'] ?>)
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="penuh">
        <label>Jumlah</label>
        <input type="number" name="jumlah" min="1" required>
    </div>

    <button class="tombol" name="simpan">Simpan Transaksi</button>
</form>

<h2>Riwayat Transaksi</h2>

<div class="geser">
<table>
    <tr>
        <th>No</th>
        <th>Pelanggan</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Status</th>
    </tr>

    <?php
    $no = 1;
    while ($t = mysqli_fetch_assoc($riwayat)) {
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= aman($t['nama_pelanggan']) ?></td>
            <td><?= aman($t['nama_barang']) ?></td>
            <td><?= (int) $t['jumlah'] ?></td>
            <td><?= rupiah($t['total_harga']) ?></td>
            <td><?= aman($t['status']) ?></td>
        </tr>
    <?php } ?>
</table>
</div>

<?php include "footer.php"; ?>
