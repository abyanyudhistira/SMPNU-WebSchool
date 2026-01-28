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
    $gambar = isset($_POST['gambar_lama']) ? $_POST['gambar_lama'] : ''; // Mencegah error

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


    // Hapus data dari database
    $stmt = $conn->prepare("DELETE FROM ekstrakurikuler WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Ambil data ekstrakurikuler dari database
$sql = "SELECT * FROM ekstrakurikuler ORDER BY id ASC";
$result = $conn->query($sql);
// Paginasi
$limit = 5;

// Ambil halaman dari URL, jika tidak ada default ke halaman 1
$page = isset($_GET['halaman']) && $_GET['halaman'] > 0 ? (int)$_GET['halaman'] : 1;

// Hitung posisi awal data
$start = ($page - 1) * $limit;

// Ambil data dengan paginasi
$sql = "SELECT * FROM ekstrakurikuler ORDER BY nama ASC LIMIT $start, $limit";
$result = $conn->query($sql);

// Hitung total data
$total_sql = "SELECT COUNT(*) FROM ekstrakurikuler";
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
    <title>Admin - Edit & Upload Ekstrakurikuler</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function hideFileInput(id) {
            document.getElementById('fileInput-' + id).style.display = 'none';
        }
    </script>
    <style>
        /* General styles and variables */

body {
    background-color: #f5f6fa;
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
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}

.card-body {
    padding: 2rem;
}

.card-title {
    color: #00721d;
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #ecf0f1;
}

/* Form styling */
.form-control {
    border: 2px solid #ecf0f1;
    border-radius: 6px;
    padding: 0.7rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.form-label {
    font-weight: 500;
    color: #34495e;
}

/* Button styling */
.btn {
    padding: 0.5rem 1.2rem;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-success {
    background-color: #00721D;
    border: none;
}

.btn-success:hover {
    background-color: #27ae60;
    transform: translateY(-1px);
}

.btn-danger {
    background-color: #e74c3c;
    border: none;
}

.btn-danger:hover {
    background-color: #c0392b;
    transform: translateY(-1px);
}

.btn-warning {
    background-color:  #f1c40f;
    border: none;
    color: #2c3e50;
}

.btn-warning:hover {
    background-color: #f39c12;
    transform: translateY(-1px);
}

.btn-primary {
    background-color: #3498db;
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
    background-color: #00721D;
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
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

img:hover {
    transform: scale(1.05);
}

/* File input styling */
input[type="file"] {
    padding: 0.5rem;
    background-color: #ecf0f1;
    border-radius: 6px;
}

/* Page title styling */
h2.text-center {
    color: #00721d;
    font-weight: 700;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 1rem;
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
                <div class="pagination" id="tableContainer">
                <?php if ($page > 1): ?>
                    <a href="index.php?page=programsekolah&halaman=<?= $page - 1 ?>">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="index.php?page=programsekolah&halaman=<?= $i ?>"
                        class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="index.php?page=programsekolah&halaman=<?= $page + 1 ?>">Next</a>
                <?php endif; ?>
            </div>

            </div>
        </div>
    </div>

    <?php $conn->close(); ?>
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