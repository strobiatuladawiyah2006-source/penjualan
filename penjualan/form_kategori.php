<?php
include_once __DIR__. "/koneksi.php";

if (isset($_POST["simpan"])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST["nama_kategori"]);

    mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");

    header("Location: kategori.php");
    exit;
}

include "header.php";
?>

<h2>Tambah Kategori</h2>

<form method="POST">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" required>

    <br><br>
    <button type="submit" name="simpan">Simpan</button>
    <a href="kategori.php" class="tombol">Kembali</a>
</form>

<?php include "footer.php"; ?>