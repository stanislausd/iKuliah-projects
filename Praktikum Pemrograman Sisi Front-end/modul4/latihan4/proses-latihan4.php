<?php
$nama = $_POST["nama"];
$email = $_POST["email"];
$jenis = $_POST["jenis"];
$tanggal = $_POST["tanggal"];
$urgensi = $_POST["urgensi"];
$masalah = $_POST["masalah"];

echo "<h1>Ringkasan Permintaan Konsultasi</h1>";
echo "<p>Nama pemohon: " . htmlspecialchars($nama) . "</p>";
echo "<p>Email: " . htmlspecialchars($email) . "</p>";
echo "<p>Jenis konsultasi: " . htmlspecialchars($jenis) . "</p>";
echo "<p>Tanggal diinginkan: " . htmlspecialchars($tanggal) . "</p>";
echo "<p>Tingkat urgensi: " . htmlspecialchars($urgensi) . "</p>";
echo "<p>Uraian masalah: " . htmlspecialchars($masalah) . "</p>";
echo "<p><a href='index-latihan4.html'>Kembali ke Form</a></p>";
?>