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
}

// Update berita jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    // Cek apakah ada gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $target = "images/" . basename($gambar);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
    } else {
        $gambar = $row['gambar']; // Gunakan gambar lama jika tidak diubah
    }

    $query = "UPDATE berita SET judul=?, isi=?, gambar=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $judul, $isi, $gambar, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Berita berhasil diperbarui!'); window.location='edit_berita.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita</title>
    <style>
        :root {
    --primary-color: #00721d;
    --danger-color: #dc3545;
    --success-color: #28a745;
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
    margin-left: 200px;
    padding: 2rem;
    line-height: 1.6;
}

h2 {
    color: var(--primary-color);
    margin-bottom: 2rem;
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

form {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: var(--card-shadow);
    margin: 0 auto;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--primary-color);
    font-weight: 500;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    margin-bottom: 1.5rem;
    transition: border-color 0.3s, box-shadow 0.3s;
}

input[type="text"]:focus,
textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(0, 114, 29, 0.1);
}

textarea {
    height: 120px;
    resize: vertical;
}

input[type="file"] {
    padding: 0.5rem;
    border: 2px dashed #ddd;
    border-radius: 8px;
    width: 100%;
    margin-bottom: 1rem;
    cursor: pointer;
}

img {
    max-width: 100px;
    border-radius: 8px;
    margin: 1rem 0;
    box-shadow: var(--card-shadow);
}

button {
    background: var(--primary-color);
    color: white;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: transform 0.2s, box-shadow 0.2s;
    margin-bottom: 1rem;
}

button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

a {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    color: var(--primary-color);
    text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
}


/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 1rem;
    }

    form {
        padding: 1rem;
    }

    button, 
    a {
        width: 100%;
        text-align: center;
    }
}
    </style>
</head>
<body>
    <h2>Edit Berita</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Judul Berita:</label>
        <input type="text" name="judul" value="<?= $row['judul']; ?>" required><br>

        <label>Isi Berita:</label>
        <textarea name="isi" rows="5" required><?= $row['isi']; ?></textarea><br>

        <label>Gambar:</label>
        <input type="file" name="gambar">
        <img src="../images/<?= $row['gambar']; ?>" width="100"><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
    <a href="index.php?page=berita">Kembali</a>
</body>
</html>
