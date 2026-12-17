<?php
$nama = $_POST["nama"];
$email = $_POST["email"];
$telepon = $_POST["telepon"];
$jenis = $_POST["jenis"];
$jumlah = $_POST["jumlah"];
$tanggal = $_POST["tanggal"];
$garansi = $_POST["garansi"];
$keluhan = $_POST["keluhan"];

// Pengembangan: checkbox yang tidak dicentang tidak dikirim oleh browser
$layanan = "Tidak ada layanan tambahan";
if (isset($_POST["layanan"])) {
    $layanan = implode(", ", $_POST["layanan"]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ringkasan Pengajuan Servis</title>
</head>
<body>
    <h1>Ringkasan Pengajuan Servis</h1>
    <p>Nama pelanggan: <?php echo htmlspecialchars($nama); ?></p>
    <p>Email: <?php echo htmlspecialchars($email); ?></p>
    <p>Nomor telepon: <?php echo htmlspecialchars($telepon); ?></p>
    <p>Jenis perangkat: <?php echo htmlspecialchars($jenis); ?></p>
    <p>Jumlah perangkat: <?php echo htmlspecialchars($jumlah); ?></p>
    <p>Tanggal pengajuan: <?php echo htmlspecialchars($tanggal); ?></p>
    <p>Status garansi: <?php echo htmlspecialchars($garansi); ?></p>
    <p>Keluhan kerusakan: <?php echo htmlspecialchars($keluhan); ?></p>
    <p>Layanan tambahan: <?php echo htmlspecialchars($layanan); ?></p>
    <p><a href="index.html">Kembali ke Form</a></p>
</body>
</html>