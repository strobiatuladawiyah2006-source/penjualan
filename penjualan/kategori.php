<?php
include_once __DIR__ . "/koneksi.php";
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus"])) {
    $id = (int) $_POST["hapus"];
    try {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM kategori WHERE id_kategori = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("Location: kategori.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1451) {
            $pesan = "Kategori tidak bisa dihapus karena masih dipakai produk.";
        } else {
            $pesan = "Gagal menghapus kategori.";
        }
    }
}

// menampilkan data kategori
$data = mysqli_query($koneksi, "SELECT * FROM kategori");

include "header.php";
?>

<h2>Data Kategori</h2>
<?php if ($pesan !== "") { ?>
    <p class="pesan"><?= aman($pesan) ?></p>
<?php } ?>
<a href="form_kategori.php" class="tombol">+ Tambah Kategori</a>
<table>
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($k = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= aman($k["nama_kategori"]) ?></td>
            <td class="aksi">
                <form method="post" onsubmit="return confirm('Yakin hapus kategori ini?')">
                    <button class="hapus" name="hapus" value="<?= (int) $k['id_kategori'] ?>">Hapus</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
<?php include "footer.php"; ?>
<?php include "footer.php"; ?>