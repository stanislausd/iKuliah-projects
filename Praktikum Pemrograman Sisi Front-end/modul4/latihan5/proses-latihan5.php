<?php
$nama = $_POST["nama"];
$email = $_POST["email"];

echo "Nama: " . htmlspecialchars($nama);
echo "<br>";
echo "Email: " . htmlspecialchars($email);
?>