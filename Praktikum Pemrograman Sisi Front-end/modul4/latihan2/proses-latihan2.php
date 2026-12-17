<?php
$nama = $_POST["nama"];
$email = $_POST["email"];
$jumlah = $_POST["jumlah"];
$kategori = $_POST["kategori"];
$tanggal = $_POST["tanggal"];
$catatan = $_POST["catatan"];

echo "<h1>Ringkasan Pemesanan Tiket</h1>";
echo "<p>Nama pemesan: " . htmlspecialchars($nama) . "</p>";
echo "<p>Email: " . htmlspecialchars($email) . "</p>";
echo "<p>Jumlah tiket: " . htmlspecialchars($jumlah) . "</p>";
echo "<p>Kategori tiket: " . htmlspecialchars($kategori) . "</p>";
echo "<p>Tanggal seminar: " . htmlspecialchars($tanggal) . "</p>";
echo "<p>Catatan: " . htmlspecialchars($catatan) . "</p>";
?>