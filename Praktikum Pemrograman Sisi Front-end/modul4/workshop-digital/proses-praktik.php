<?php
$nama = $_POST["nama"];
$email = $_POST["email"];
$jumlah = $_POST["jumlah"];
$tanggal = $_POST["tanggal"];
$kategori = $_POST["kategori"];
$kota = $_POST["kota"];
$catatan = $_POST["catatan"];
$persetujuan = $_POST["persetujuan"];

$topik = "Tidak ada topik dipilih";
if (isset($_POST["topik"])) {
    $topik = implode(", ", $_POST["topik"]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pendaftaran</title>
</head>
<body>
    <h1>Hasil Pendaftaran Workshop</h1>
    <p>Nama: <?php echo htmlspecialchars($nama); ?></p>
    <p>Email: <?php echo htmlspecialchars($email); ?></p>
    <p>Jumlah peserta: <?php echo htmlspecialchars($jumlah); ?></p>
    <p>Tanggal workshop: <?php echo htmlspecialchars($tanggal); ?></p>
    <p>Kategori: <?php echo htmlspecialchars($kategori); ?></p>
    <p>Topik: <?php echo htmlspecialchars($topik); ?></p>
    <p>Domisili: <?php echo htmlspecialchars($kota); ?></p>
    <p>Catatan: <?php echo htmlspecialchars($catatan); ?></p>
    <p>Persetujuan: <?php echo htmlspecialchars($persetujuan); ?></p>
    <p><a href="index.html">Kembali ke Form</a></p>
</body>
</html>