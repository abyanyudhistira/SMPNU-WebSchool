<?php
// Include file koneksi database
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password']; // Tidak menggunakan password hash
    $position = $_POST['position'];

    // Query untuk menambahkan pengguna baru
    $sql = "INSERT INTO user (first_name, last_name, email, username, password, position) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssss", $first_name, $last_name, $email, $username, $password, $position);

        if ($stmt->execute()) {
            echo "<script>alert('Pengguna berhasil ditambahkan'); window.location.href='index.php?page=user';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan pengguna: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Terjadi kesalahan dalam persiapan query');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - Web Sekolah</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap">
    <style>
        /* Gaya untuk form tambah pengguna */
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        .form-container h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            width: 100%;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #00712d;
            box-shadow: 0 0 5px rgba(0, 113, 45, 0.5);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #00712d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-submit:hover {
            background-color: #00b81f;
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h1>Tambah Pengguna Baru</h1>
        <form action="add_user.php" method="POST">
            <div class="form-group">
                <label for="first_name">Nama Depan</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>
            <div class="form-group">
                <label for="last_name">Nama Belakang</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="position">Posisi</label>
                <select id="position" name="position" required>
                    <option value="">Pilih Posisi</option>
                    <option value="Kepala Sekolah">Kepala Sekolah</option>
                    <option value="Wakil Kepala Sekolah">Wakil Kepala Sekolah</option>
                    <option value="Staff TU">Staff TU</option>
                    <option value="Guru">Guru</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn-submit">Tambah Pengguna</button>
        </form>
    </div>

</body>

</html>