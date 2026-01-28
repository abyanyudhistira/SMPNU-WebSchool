<?php
session_start();

include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) { // Tidak menggunakan password hash
            if ($user['is_approved'] == 1) {
                $_SESSION['id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['position'] = $user['position'];
                header("Location: index.php");
                exit;
            } else {
                echo "<p>Akun Anda belum disetujui oleh admin.</p>";
            }
        } else {
            echo "<p>Password salah.</p>";
        }
    } else {
        echo "<p>Username tidak ditemukan.</p>";
}
}
?>