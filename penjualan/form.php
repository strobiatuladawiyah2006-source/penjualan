<?php
include_once __DIR__ . "/koneksi.php";

// Jika ada id berarti mengubah, jika tidak berarti menambah
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$barang = ["nama" => "", "harga" => "", "stok" => ""];
if ($id) {
    $hasil = mysqli_query($koneksi, "SELECT * FROM barang WHERE id = $id");
    $barang = mysqli_fetch_assoc($hasil);
    if (!$barang) {
        header("Location: barang.php");
        exit;
    }
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"]);
    $harga = (int) $_POST["harga"];
    $stok  = (int) $_POST["stok"];

    if ($nama === "" || $harga < 1 || $stok < 0) {
        $pesan = "Isi data dengan benar.";
    } else {
        if ($id) {   // UPDATE
            $sql = mysqli_prepare($koneksi, "UPDATE barang SET nama=?, harga=?, stok=? WHERE id=?");
            mysqli_stmt_bind_param($sql, "siii", $nama, $harga, $stok, $id);
        } else {     // CREATE
            $sql = mysqli_prepare($koneksi, "INSERT INTO barang (nama, harga, stok) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($sql, "sii", $nama, $harga, $stok);
        }
        mysqli_stmt_execute($sql);
        header("Location: barang.php");
        exit;
    }
}
include "header.php";
?>
<h2><?= $id ? "Ubah" : "Tambah" ?> Barang</h2>
<p class="pesan"><?= aman($pesan) ?></p>
<form method="post">
    <label>Nama Barang</label>
    <input type="text" name="nama" maxlength="100" value="<?= aman($barang["nama"]) ?>" required>
    <label>Harga (Rp)</label>
    <input type="number" name="harga" min="1" value="<?= aman($barang["harga"]) ?>" required>
    <label>Stok</label>
    <input type="number" name="stok" min="0" value="<?= aman($barang["stok"]) ?>" required>
    <button>Simpan</button>
    <a href="barang.php">Batal</a>
</form>
<?php include "footer.php"; ?>