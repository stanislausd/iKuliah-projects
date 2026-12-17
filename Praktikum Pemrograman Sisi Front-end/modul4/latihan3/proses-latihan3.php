<?php
$nama = $_POST["nama"];
$email = $_POST["email"];
$pengalaman = $_POST["pengalaman"];
$jadwal = $_POST["jadwal"];
$alasan = $_POST["alasan"];

$topik = "Tidak ada topik dipilih";
if (isset($_POST["topik"])) {
    $topik = implode(", ", $_POST["topik"]);
}

echo "<h1>Hasil Survei Minat Pelatihan</h1>";
echo "<p>Nama: " . htmlspecialchars($nama) . "</p>";
echo "<p>Email: " . htmlspecialchars($email) . "</p>";
echo "<p>Pengalaman: " . htmlspecialchars($pengalaman) . "</p>";
echo "<p>Topik: " . htmlspecialchars($topik) . "</p>";
echo "<p>Jadwal: " . htmlspecialchars($jadwal) . "</p>";
echo "<p>Alasan: " . htmlspecialchars($alasan) . "</p>";
echo "<p><a href='index-latihan3.html'>Kembali ke Form</a></p>";
?>