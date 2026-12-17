<?php
$nama = $_POST["nama"];
$email = $_POST["email"];
$telepon = $_POST["telepon"];
$tanggal = $_POST["tanggal"];
$status = $_POST["status"];

echo "<h1>Data Anggota Komunitas</h1>";
echo "<p>Nama: " . htmlspecialchars($nama) . "</p>";
echo "<p>Email: " . htmlspecialchars($email) . "</p>";
echo "<p>Telepon: " . htmlspecialchars($telepon) . "</p>";
echo "<p>Tanggal bergabung: " . htmlspecialchars($tanggal) . "</p>";
echo "<p>Status anggota: " . htmlspecialchars($status) . "</p>";
echo "<p><a href='index.html'>Kembali ke Form</a></p>";
?>