<?php
// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'sekolah_db');

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$title = $_POST['title'];
$content = $_POST['content'];

// Hindari SQL Injection
$title = $conn->real_escape_string($title);
$content = $conn->real_escape_string($content);

// Query untuk menambahkan data ke database
$sql = "INSERT INTO home_content (title, content) VALUES ('$title', '$content')";

if ($conn->query($sql) === TRUE) {
    echo "Konten berhasil ditambahkan! <a href='index.php'>Lihat Beranda</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Tutup koneksi
$conn->close();
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tambah Konten</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        label,
        input,
        textarea,
        button {
            display: block;
            width: 100%;
            margin-top: 10px;
        }

        textarea {
            height: 100px;
        }

        button {
            background: blue;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Tambah Konten Beranda</h1>
        <form action="add_home_content.php" method="POST">
            <label for="title">Judul Konten:</label>
            <input type="text" name="title" id="title" required>

            <label for="content">Konten:</label>
            <textarea name="content" id="content" required></textarea>

            <button type="submit">Tambah Konten</button>
        </form>
    </div>
</body>

</html>