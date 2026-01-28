<?php
include 'db_connection.php'; // Koneksi ke database

// Proses ketika formulir dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $gambar = $_FILES['gambar']['name'];
    $target = "../images/" . basename($gambar);

    // Simpan gambar ke folder "images"
    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
        // Masukkan data ke database
        $query = "INSERT INTO berita (judul, isi, gambar, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $judul, $isi, $gambar);

        if ($stmt->execute()) {
            echo "<script>alert('Berita berhasil ditambahkan!'); window.location='index.php?page=berita';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan berita!');</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita</title>
<style>
:root {
    --primary-color: #00721d;
    --danger-color: #dc3545;
    --success-color: #28a745;
    --info-color: #17a2b8;
    --background-color: #f8f9fa;
    --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
}

body {
    background-color: var(--background-color);
    padding: 2rem;
    line-height: 1.6;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: var(--card-shadow);
}

h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 2rem;
    font-weight: 600;
    position: relative;
    padding-bottom: 0.5rem;
}

h2::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 3px;
    background: var(--primary-color);
}

/* Form Styles */
form {
    margin: 2rem auto;
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: var(--card-shadow);
}

label {
    display: block;
    margin-bottom: 0.5rem;
    color: #2c3e50;
    font-weight: 500;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 0.75rem;
    margin-bottom: 1.5rem;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

input[type="text"]:focus,
textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(0, 114, 29, 0.1);
}

textarea {
    resize: vertical;
    min-height: 120px;
}

input[type="file"] {
    width: 100%;
    padding: 0.75rem;
    margin-bottom: 1.5rem;
    background: #f8f9fa;
    border: 2px dashed #ddd;
    border-radius: 6px;
    cursor: pointer;
    transition: border-color 0.2s ease;
}

input[type="file"]:hover {
    border-color: var(--primary-color);
}

button[type="submit"] {
    background: var(--primary-color);
    color: white;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

button[type="submit"]:hover {
    background: #005c17;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Back Link Style */
a[href*="edit_berita.php"] {
    display: inline-block;
    margin-top: 1rem;
    padding: 0.75rem 1.5rem;
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    border: 1px solid var(--primary-color);
    border-radius: 6px;
    transition: all 0.2s ease;
}

a[href*="edit_berita.php"]:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 1rem;
    }

    form {
        padding: 1rem;
        margin: 1rem auto;
    }

    h2 {
        font-size: 1.5rem;
    }

    button[type="submit"],
    a[href*="edit_berita.php"] {
        width: 100%;
        text-align: center;
    }
}
</style>
</head>
<body>
    <div class="container">
        <h2>Tambah Berita</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Judul Berita:</label>
            <input type="text" name="judul" required>
            
            <label>Isi Berita:</label>
            <textarea name="isi" rows="5" required></textarea>
            
            <label>Gambar:</label>
            <input type="file" name="gambar" required>
            
            <button type="submit">Tambahkan Berita</button>
        </form>
        <a href="index.php?page=berita">Kembali</a>
    </div>
</body>
</html>