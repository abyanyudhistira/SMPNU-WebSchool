<?php
include 'db_connection.php';

// Tambah Kepala Sekolah
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nomor_urut = $_POST['nomor_urut'];
    $periode = $_POST['periode'];

    $image = $_FILES['image']['name'];
    $target = "../images/" . basename($image); // Simpan gambar dalam folder '../images/'

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO kepala_sekolah (nama, nomor_urut, image, periode) 
                VALUES ('$nama', '$nomor_urut', '$image', '$periode')";
        $conn->query($sql);
    }
}

// Hapus Kepala Sekolah
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Ambil nama gambar sebelum menghapus
    $result = $conn->query("SELECT image FROM kepala_sekolah WHERE id=$id");
    $row = $result->fetch_assoc();

    if ($row) {
        $imagePath = "../images/" . $row['image'];

        // Hapus data dari database
        $deleteQuery = "DELETE FROM kepala_sekolah WHERE id=$id";
        if ($conn->query($deleteQuery)) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.href='index.php?page=sejarah';</script>";
        } else {
            echo "Gagal menghapus data: " . $conn->error;
        }
    } else {
        echo "Data tidak ditemukan!";
    }
}
// Paginasi
$limit = 5;

// Ambil halaman dari URL, jika tidak ada default ke halaman 1
$page = isset($_GET['halaman']) && $_GET['halaman'] > 0 ? (int)$_GET['halaman'] : 1;

// Hitung posisi awal data
$start = ($page - 1) * $limit;

// Ambil data dengan paginasi
$sql = "SELECT * FROM kepala_sekolah ORDER BY nomor_urut ASC LIMIT $start, $limit";
$result = $conn->query($sql);

// Hitung total data
$total_sql = "SELECT COUNT(*) FROM kepala_sekolah";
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
    <title>Admin - Kelola Kepala Sekolah</title>
    <style>

body {
    background-color: #f5f5f5;
    padding: 20px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    margin-left: 600px;
    margin-right: 550px;
    color: #00712D;
}

.form-container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    color: #00712D;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    color: #333;
}

.form-group input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.submit-btn {
    background: #00721D;
    color: white;
    padding: 12px 25px; /* Increased padding for larger button */
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px; /* Increased font size */
}

.submit-btn:hover {
    background: #00500F;
}

.table-container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    overflow-x: auto; /* Allow horizontal scroll */
}

table {
    width: 100%;
    border-collapse: collapse;
}
h3 {
    color: #00712D;

}

th,
td {
    padding: 15px; /* Increased padding for larger cells */
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f8f9fa;
}

.action-btn {
    padding: 8px 15px; /* Increased padding for buttons */
    border-radius: 4px;
    color: white;
    text-decoration: none;
    font-size: 16px; /* Increased font size */
}

.edit-btn {
    background: #28a745;
}

.delete-btn {
    background: #dc3545;
}

.preview-image {
    max-width: 100px;
    border-radius: 4px;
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
    </style>
</head>

<body>
<div class="header">
            <h2><b>Kelola Kepala Sekolah</b></h2>
        </div>

    <div class="container">

        <div class="form-container">
            <h3>Tambah Kepala Sekolah Baru</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Kepala Sekolah</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="form-group">
                    <label>Nomor Urut</label>
                    <input type="number" name="nomor_urut" required>
                </div>

                <div class="form-group">
                    <label>Periode</label>
                    <input type="text" name="periode" placeholder="Contoh: 2020-2024">
                </div>

                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="image" required accept="image/*">
                </div>

                <button type="submit" name="submit" class="submit-btn">Tambah</button>
            </form>
        </div>

        <div class="table-container" id="tableContainer">
            <h3>Daftar Kepala Sekolah</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Periode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['nomor_urut']; ?></td>
                            <td><img src="../images/<?= $row['image']; ?>" class="preview-image"></td>
                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['periode']; ?></td>
                            <td><a href="index.php?page=infosejarah&id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Edit</a></td>
                            <td><a href="index.php?page=sejarah&delete=<?= $row['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <!-- Paginasi -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="index.php?page=sejarah&halaman=<?= $page - 1 ?>">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="index.php?page=sejarah&halaman=<?= $i ?>"
                        class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="index.php?page=sejarah&halaman=<?= $page + 1 ?>">Next</a>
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