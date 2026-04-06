<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sekolah_db";

// Membuat koneksii
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
