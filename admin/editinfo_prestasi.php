<?php
include 'db_connection.php';

// Check if connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if ID exists in URL
if (!isset($_GET['id'])) {
    echo "<script>window.location.href = 'index.php?page=prestasi';</script>";
    exit();
}

$id = $_GET['id'];

// Use prepared statement for fetching data
$stmt = $conn->prepare("SELECT * FROM prestasi WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>window.location.href = 'index.php?page=prestasi';</script>";
    exit();
}

$prestasi = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $description = $_POST['description'];
    
    // Initialize update query
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // New image is uploaded
        $image = $_FILES['image']['name'];
        $target = "../images/" . basename($image);
        
        // Create images directory if it doesn't exist
        if (!file_exists('images')) {
            mkdir('images', 0777, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // Delete old image if exists
            if ($prestasi['image'] && file_exists("../images/" . $prestasi['image'])) {
                unlink("../images/" . $prestasi['image']);
            }
            
            // Update with new image
            $stmt = $conn->prepare("UPDATE prestasi SET judul = ?, description = ?, image = ? WHERE id = ?");
            $stmt->bind_param("sssi", $judul, $description, $image, $id);
        } else {
            echo "<script>alert('Gagal mengunggah gambar baru.');</script>";
            exit();
        }
    } else {
        // Update without changing image
        $stmt = $conn->prepare("UPDATE prestasi SET judul = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $description, $id);
    }

    if ($stmt->execute()) {
        echo "<script>
            alert('Data berhasil diupdate!');
            window.location.href = 'index.php?page=prestasi';
        </script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit prestasi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        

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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 2rem;
            font-size: 1.8rem;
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

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: 500;
        }

        .form-group input[type="text"],
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input[type="text"]:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(0, 114, 29, 0.1);
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .preview-image {
            max-width: 200px;
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            margin: 1rem 0;
            transition: transform 0.2s;
        }

        .preview-image:hover {
            transform: scale(1.05);
        }

        .file-input-container {
            margin-top: 1rem;
        }

        input[type="file"] {
            padding: 0.5rem;
            border: 2px dashed #ddd;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
        }

        .btn-container {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .update-btn {
            background: var(--primary-color);
        }

        .back-btn {
            background: var(--secondary-color);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1rem;
            }

            .btn-container {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-edit"></i> Edit Prestasi</h2>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label><i class="fas fa-building"></i> Judul Prestasi</label>
                <input type="text" name="judul" value="<?php echo htmlspecialchars($prestasi['judul']); ?>" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Deskripsi</label>
                <textarea name="description" required><?php echo htmlspecialchars($prestasi['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-image"></i> Foto Saat Ini</label>
                <br>
                <img src="../images/<?php echo htmlspecialchars($prestasi['image']); ?>" class="preview-image" alt="Current Image">
                
                <div class="file-input-container">
                    <label><i class="fas fa-upload"></i> Upload Foto Baru (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="file" name="image" accept="image/*">
                </div>
            </div>
            
            <div class="btn-container">
                <a href="index.php?page=prestasi" class="btn back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" name="update" class="btn update-btn">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</body>
</html>