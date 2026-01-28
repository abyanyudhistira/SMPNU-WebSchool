<?php
// Include file koneksi database
include 'db_connection.php';

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Update status pengguna menjadi 'rejected'
    $sql = "UPDATE user SET is_approved = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('Akun telah ditolak!'); window.location.href='index.php?page=user';</script>";
    } else {
        echo "<script>alert('Gagal menolak akun.'); window.location.href='index.php?page=user';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('ID pengguna tidak ditemukan.'); window.location.href='index.php?page=user';</script>";
}

$conn->close();
?>
