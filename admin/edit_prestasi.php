<?php
include 'db_connection.php';

// Check if connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $description = $_POST['description'];
    
    // Check if file was uploaded
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image']['name'];
        $target = "../images/" . basename($image);
        
        // Create images directory if it doesn't exist
        if (!file_exists('../images')) {
            mkdir('../images', 0777, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // Gunakan prepared statement untuk keamanan
            $stmt = $conn->prepare("INSERT INTO prestasi (judul, description, image) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $judul, $description, $image);

            if ($stmt->execute()) {
                echo "<script>
                    alert('Data berhasil ditambahkan!');
                    window.location.href = 'index.php?page=prestasi';
                </script>";
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "<script>alert('Gagal mengunggah gambar.');</script>";
        }
    } else {
        echo "<script>alert('Error uploading file: " . $_FILES['image']['error'] . "');</script>";
    }
}

// Delete facility
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Ambil nama gambar sebelum menghapus data
    $result = $conn->query("SELECT image FROM prestasi WHERE id=$id");
    $row = $result->fetch_assoc();

    if (!empty($row['image'])) {
        // Update database untuk menghapus referensi gambar tanpa menghapus file
        $conn->query("UPDATE prestasi SET image = NULL WHERE id=$id");
    }

    // Hapus data prestasi dari database
    $conn->query("DELETE FROM prestasi WHERE id=$id");

    // Redirect ke halaman edit
    echo "<script>window.location.href = 'index.php?page=prestasi';</script>";
    exit();
}
// Fetch all prestasi
$result = $conn->query("SELECT * FROM prestasi ORDER BY id");

// Paginasi
$limit = 5;

// Ambil halaman dari URL, jika tidak ada default ke halaman 1
$page = isset($_GET['halaman']) && $_GET['halaman'] > 0 ? (int)$_GET['halaman'] : 1;

// Hitung posisi awal data
$start = ($page - 1) * $limit;

// Ambil data dengan paginasi
$sql = "SELECT * FROM prestasi ORDER BY judul ASC LIMIT $start, $limit";
$result = $conn->query($sql);

// Hitung total data
$total_sql = "SELECT COUNT(*) FROM prestasi";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_array();
$total = $total_row[0];

// Hitung total halaman
$total_pages = ceil($total / $limit);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Fasilitas</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            color: #00721d;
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

        .form-container {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #00721d;
            font-weight: 500;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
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
            cursor: pointer;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-1px);
            background-color: #28a745;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        .preview-image {
            max-width: 120px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .preview-image:hover {
            transform: scale(1.05);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .back-btn {
        background:#00721d;
        color: white;
        padding: 0.875rem 1.75rem;
        border-radius: 8px;
        margin-bottom: 10px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: var(--transition);
        }

        .back-btn:hover {
        background: green;
        transform: translateX(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }

        .pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

.pagination a {
    background-color: #00712D;
    color: white;
    padding: 10px 20px; /* Increased padding */
    text-decoration: none;
    margin: 0 5px;
    border-radius: 4px;
    font-size: 16px;
}

.pagination a:hover {
    background-color: #005F24;
}

.pagination a.active {
    background-color: #005F24;
    font-weight: bold;
}

.pagination a:disabled {
    background-color: #ddd;
    color: #888;
    pointer-events: none;
}


        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1rem;
            }

            .form-container {
                padding: 1rem;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kelola Prestasi</h2>
        <div>
            <a href="index.php?page=dashboard" class="btn back-btn">Kembali</a>
        </div>

        <div class="form-container">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-building"></i> Judul Prestasi</label>
                    <input type="text" name="judul" required placeholder="Masukkan judul prestasi">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Deskripsi</label>
                    <textarea name="description" required placeholder="Masukkan deskripsi fasilitas"></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-image"></i> Gambar</label>
                    <input type="file" name="image" required accept="image/*">
                </div>

                <button type="submit" name="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Prestasi
                </button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="../images/<?php echo htmlspecialchars($row['image']); ?>" 
                                 class="preview-image" 
                                 alt="<?php echo htmlspecialchars($row['judul']); ?>">
                        </td>
                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td class="action-buttons">
                        <a href="index.php?page=editprestasi&id=<?= $row['id']; ?>" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="index.php?page=detailprestasi&id=<?= $row['id']; ?>" class="btn btn-primary">
                            <i class="fas fa-edit"></i>Lihat</a>
                                <a href="index.php?page=prestasi&delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger">Hapus</a>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty-state">
                            <i class="fas fa-inbox fa-3x"></i>
                            <p>Tidak ada data</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="pagination" id="tableContainer">
                <?php if ($page > 1): ?>
                    <a href="index.php?page=prestasi&halaman=<?= $page - 1 ?>">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="index.php?page=prestasi&halaman=<?= $i ?>"
                        class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="index.php?page=prestasi&halaman=<?= $page + 1 ?>">Next</a>
                <?php endif; ?>
            </div>

    </div>
    <script>
    // Fungsi untuk menggulir ke elemen dengan ID tertentu
    function scrollToBottom() {
        // Menemukan elemen dengan ID 'tableContainer' dan menggulir ke sana
        var element = document.getElementById("tableContainer");
        element.scrollIntoView({ behavior: "smooth", block: "end" });
    }

    // Jika ada query parameter 'halaman', jalankan fungsi scrollToBottom
    window.onload = function() {
        var urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('halaman')) {
            scrollToBottom();
        }
    };
</script>

</body>
</html>