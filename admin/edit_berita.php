<?php
include 'db_connection.php'; // Koneksi database

// Hapus berita jika ada permintaan
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM berita WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "<script>alert('Berita berhasil dihapus!'); window.location='index.php?page=berita';</script>";
}

// Ambil semua berita
$query = "SELECT * FROM berita ORDER BY created_at DESC";
$result = $conn->query($query);

// Paginasi
$limit = 5;

// Ambil halaman dari URL, jika tidak ada default ke halaman 1
$page = isset($_GET['halaman']) && $_GET['halaman'] > 0 ? (int)$_GET['halaman'] : 1;

// Hitung posisi awal data
$start = ($page - 1) * $limit;

// Ambil data dengan paginasi
$sql = "SELECT * FROM berita ORDER BY judul ASC LIMIT $start, $limit";
$result = $conn->query($sql);

// Hitung total data
$total_sql = "SELECT COUNT(*) FROM berita";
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
    <title>Admin - Kelola Berita</title>
    <style>
        :root {
    --primary-color: #00721d;
    --primary-hover: #005716;
    --danger-color: #dc3545;
    --danger-hover: #c82333;
    --success-color: #28a745;
    --info-color: #17a2b8;
    --info-hover: #138496;
    --background-color: #f8f9fa;
    --border-color: #dee2e6;
    --text-primary: #2c3e50;
    --text-secondary: #6c757d;
    --card-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
    --table-border-color: #e0e0e0;
}

/* Base Styles */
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
    color: var(--text-primary);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
}

/* Typography */
h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 2rem;
    font-weight: 600;
    position: relative;
    padding-bottom: 0.75rem;
}

h2::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 60px;
    height: 3px;
    background: var(--primary-color);
    border-radius: 3px;
}

/* Form Container */
.form-container {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    margin-top: 1.5rem;
    box-shadow: var(--card-shadow);
}

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.5rem;
    background: white;
    border: 1px solid var(--table-border-color);
}

th, td {
    padding: 1rem;
    text-align: left;
    border: 1px solid var(--table-border-color);
}

th {
    background: var(--background-color);
    font-weight: 600;
    color: var(--text-primary);
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
}

tr:hover {
    background-color: rgba(0, 114, 29, 0.02);
}

td img {
    max-width: 100px;
    border-radius: 6px;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
}

td img:hover {
    transform: scale(1.05);
}

/* Button Styles */
.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--transition);
    margin-bottom: 1rem;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 114, 29, 0.2);
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.action-btn {
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-weight: 500;
    transition: var(--transition);
    color: white;
    text-decoration: none;
    font-size: 0.9rem;
    min-width: 80px;
    text-align: center;
}

.edit-btn {
    background-color: var(--primary-color);
}

.edit-btn:hover {
    background-color: var(--primary-hover);
    box-shadow: 0 2px 4px rgba(0, 114, 29, 0.2);
}

.delete-btn {
    background-color: var(--danger-color);
}

.delete-btn:hover {
    background-color: var(--danger-hover);
    box-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 2rem;
    padding: 1rem 0;
}

.pagination a {
    background-color: var(--primary-color);
    color: white;
    padding: 0.75rem 1.25rem;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: var(--transition);
}

.pagination a:hover {
    background-color: var(--primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 114, 29, 0.2);
}

.pagination a.active {
    background-color: var(--primary-hover);
    font-weight: 600;
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 1rem;
    }

    .container {
        padding: 1rem;
    }

    table {
        display: block;
        overflow-x: auto;
    }

    td, th {
        min-width: 150px;
    }

    .action-buttons {
        flex-direction: column;
        gap: 0.5rem;
    }

    .action-btn {
        width: 100%;
    }

    .pagination {
        flex-wrap: wrap;
    }

    .pagination a {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0.75rem;
    }

    h2 {
        font-size: 1.5rem;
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
        <h2>Kelola Berita</h2>
        <a href="index.php?page=tambahberita" class="btn btn-primary">Tambah Berita</a>

        <div class="form-container">
            <table border="1" width="100%">
                <tr>
                    <th>Judul</th>
                    <th>Isi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['judul']; ?></td>
                        <td><?= substr($row['isi'], 0, 100) . '...'; ?></td>
                        <td><img src="../images/<?= $row['gambar']; ?>" width="100"></td>
                        <td>
                            <div class="action-buttons">
                                <a href="index.php?page=editberita&id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Edit</a>
                                <a href="index.php?page=detailberita&id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Baca</a>
                                <a href="index.php?page=berita&delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="action-btn delete-btn">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
            <div class="pagination" id="tableContainer">
                <?php if ($page > 1): ?>
                    <a href="index.php?page=berita&halaman=<?= $page - 1 ?>">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="index.php?page=berita&halaman=<?= $i ?>"
                        class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="index.php?page=berita&halaman=<?= $page + 1 ?>">Next</a>
                <?php endif; ?>
            </div>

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