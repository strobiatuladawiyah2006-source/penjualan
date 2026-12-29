<?php
include_once __DIR__ . "/koneksi.php";

// Jika ada id berarti mengubah, jika tidak berarti menambah
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$barang = ["nama_produk" => "", "harga" => "", "stok" => ""];
$pesan = "";

if ($id > 0) {
   $stmt = mysqli_prepare($koneksi, "SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;

    if (!$row) {
        header("Location: barang.php");
        exit;
    }
    $barang = $row;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"]);
    $harga = (int) $_POST["harga"];
    $stok  = (int) $_POST["stok"];

    if ($nama === "" || $harga < 1 || $stok < 0) {
        $pesan = "Isi data dengan benar.";
    } else {
        if ($id > 0) {
            $stmt = mysqli_prepare($koneksi, "UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
            mysqli_stmt_bind_param($stmt, "siii", $nama, $harga, $stok, $id);
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sii", $nama, $harga, $stok);
        }

        if ($stmt && mysqli_stmt_execute($stmt)) {
            header("Location: barang.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan data produk.";
        }
    }
    $barang["nama_produk"] = $nama;
    $barang["harga"] = $harga;
    $barang["stok"] = $stok;        
}
include "header.php";
?>

<h2><?= $id ? "Ubah" : "Tambah" ?> Barang</h2>

<?php if ($pesan !== "") { ?>
    <p class="pesan"><?= aman($pesan) ?></p>
<?php } ?>

<form method="post">
    <label>Nama Barang</label>
    <input type="text" name="nama" maxlength="100" value="<?= aman($barang["nama_produk"]) ?>" required>

    <label>Harga (Rp)</label>
    <input type="number" name="harga" min="1" value="<?= aman($barang["harga"]) ?>" required>

    <label>Stok</label>
    <input type="number" name="stok" min="0" value="<?= aman($barang["stok"]) ?>" required>

    <button class="tombol" type="submit">Simpan</button>
    <a class="tombol" href="barang.php">Batal</a>
</form>

<?php include "footer.php"; ?>