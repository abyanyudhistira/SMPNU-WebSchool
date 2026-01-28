<?php
include 'db_connection.php';

// Pastikan ID berita tersedia
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM berita WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
} else {
    echo "<script>alert('Berita tidak ditemukan!'); window.location='edit_berita.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Berita - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2><?= $row['judul']; ?></h2>
    <img src="images/<?= $row['gambar']; ?>" width="100%">
    <p><?= nl2br($row['isi']); ?></p>
    <a href="edit_berita.php" class="btn btn-secondary">Kembali</a>
</body>
</html>
