<?php
// Pengaturan bawaan XAMPP: user "root", password kosong
$koneksi = mysqli_connect("localhost", "root", "", "db_penjualan");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mencegah teks dari pengguna dibaca sebagai kode HTML
function aman($teks)
{
    return htmlspecialchars((string) $teks);
}
function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}
