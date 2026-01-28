<?php
// Include file koneksi database
include 'db_connection.php';

// Proses tambah ekstrakurikuler baru
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_ekskul'])) {
    $nama = $_POST['nama'];

    // Proses upload gambar
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = "../images/" . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);

        // Simpan ke database
        $stmt = $conn->prepare("INSERT INTO ekstrakurikuler (nama, gambar) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $gambar);
        $stmt->execute();
        $stmt->close();
    }
}

// Proses update data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_ekskul'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $gambar = $_POST['gambar_lama'];

    // Jika ada file baru diunggah
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = "../images/" . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }

    // Update data
    $stmt = $conn->prepare("UPDATE ekstrakurikuler SET nama = ?, gambar = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama, $gambar, $id);
    $stmt->execute();
    $stmt->close();
}

// Proses hapus data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_ekskul'])) {
    $id = $_POST['id'];

    // Ambil nama file gambar sebelum dihapus
    $stmt = $conn->prepare("SELECT gambar FROM ekstrakurikuler WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($gambar);
    $stmt->fetch();
    $stmt->close();

    // Hapus file gambar dari folder
    if (!empty($gambar)) {
        $file_path = "../images/" . $gambar; // Pastikan path file benar
        
        if (file_exists($file_path)) {
            unlink($file_path);
        } else {
            echo "File tidak ditemukan: " . $file_path;
        }
    }
    

    // Hapus data dari database
    $stmt = $conn->prepare("DELETE FROM ekstrakurikuler WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Ambil data ekstrakurikuler dari database
$sql = "SELECT * FROM ekstrakurikuler ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit & Upload Ekstrakurikuler</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function hideFileInput(id) {
            document.getElementById('fileInput-' + id).style.display = 'none';
        }
    </script>
    <style>
        /* General styles and variables */
:root {
    --primary-color: #2c3e50;
    --secondary-color: #34495e;
    --accent-color: #3498db;
    --success-color: #2ecc71;
    --danger-color: #e74c3c;
    --warning-color: #f1c40f;
    --light-gray: #ecf0f1;
    --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
}

body {
    background-color: #f5f6fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
}

/* Container styling */
.container {
    max-width: 1200px;
    padding: 2rem;
}

/* Card styling */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: var(--box-shadow);
    margin-bottom: 2rem;
    transition: var(--transition);
}

.card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}

.card-body {
    padding: 2rem;
}

.card-title {
    color: var(--primary-color);
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--light-gray);
}

/* Form styling */
.form-control {
    border: 2px solid var(--light-gray);
    border-radius: 6px;
    padding: 0.7rem 1rem;
    transition: var(--transition);
}

.form-control:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.form-label {
    font-weight: 500;
    color: var(--secondary-color);
}

/* Button styling */
.btn {
    padding: 0.5rem 1.2rem;
    border-radius: 6px;
    font-weight: 500;
    transition: var(--transition);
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

.btn-success {
    background-color: var(--success-color);
    border: none;
}

.btn-success:hover {
    background-color: #27ae60;
    transform: translateY(-1px);
}

.btn-danger {
    background-color: var(--danger-color);
    border: none;
}

.btn-danger:hover {
    background-color: #c0392b;
    transform: translateY(-1px);
}

.btn-warning {
    background-color: var(--warning-color);
    border: none;
    color: #2c3e50;
}

.btn-warning:hover {
    background-color: #f39c12;
    transform: translateY(-1px);
}

.btn-primary {
    background-color: var(--accent-color);
    border: none;
}

.btn-primary:hover {
    background-color: #2980b9;
    transform: translateY(-1px);
}

/* Table styling */
.table {
    margin-bottom: 0;
}

.table th {
    background-color: #28a745;
    color: white;
    font-weight: 500;
    padding: 1rem;
    border: none;
}

.table td {
    padding: 1rem;
    vertical-align: middle;
}

/* Image styling */
img {
    border-radius: 6px;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
}

img:hover {
    transform: scale(1.05);
}

/* File input styling */
input[type="file"] {
    padding: 0.5rem;
    background-color: var(--light-gray);
    border-radius: 6px;
}

/* Page title styling */
h2.text-center {
    color: var(--primary-color);
    font-weight: 700;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 1rem;
}

h2.text-center::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    background-color: var(--accent-color);
    border-radius: 2px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container {
        padding: 1rem;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .table td, .table th {
        padding: 0.75rem;
    }
    
    .btn {
        padding: 0.4rem 1rem;
    }
}
    </style>
</head>

<body>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Halaman Admin - Edit, Upload, & Hapus Ekstrakurikuler</h2>
        <div>
            <a href="dashboard.php" class="btn back-btn">Kembali</a>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title">Tambah Ekstrakurikuler Baru</h4>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Ekstrakurikuler</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Gambar</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>
                    <button type="submit" name="tambah_ekskul" class="btn btn-success">Tambah</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit & Hapus Data Ekstrakurikuler</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Ekstrakurikuler</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <form method="post" enctype="multipart/form-data">
                                    <td>
                                        <img src="<?php echo htmlspecialchars($row['gambar']); ?>" width="100" alt="Gambar Ekskul">
                                        <input type="file" name="gambar" class="form-control mt-2" style="display: none;">
                                    </td>
                                    <td>
                                        <input type="text" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" class="form-control">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm edit-btn">Edit</button>
                                        <button type="submit" name="update_ekskul" class="btn btn-primary btn-sm" style="display: none;">Update</button>
                                        <button type="submit" name="delete_ekskul" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?');">Hapus</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endwhile; ?>

                        <script>
                            document.querySelectorAll('.edit-btn').forEach(button => {
                                button.addEventListener('click', function() {
                                    let row = this.closest('tr');
                                    row.querySelector('input[type="file"]').style.display = 'block';
                                    row.querySelector('button[name="update_ekskul"]').style.display = 'inline-block';
                                    this.style.display = 'none';
                                });
                            });
                        </script>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php $conn->close(); ?>

</body>

</html>