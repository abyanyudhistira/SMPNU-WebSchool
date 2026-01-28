<?php
// Include file koneksi database
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Update status pengguna menjadi 'approved'
    $sql = "UPDATE user SET is_approved = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Akun telah disetujui!'); window.location.href='index.php?page=user';</script>";
    } else {
        echo "<script>alert('Gagal menyetujui akun.'); window.location.href='index.php?page=user';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('ID pengguna tidak ditemukan.'); window.location.href='index.php?page=user';</script>";
}

$conn->close();
?>  