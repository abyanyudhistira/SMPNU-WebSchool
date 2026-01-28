    <?php
    // Include koneksi database
    include 'db_connection.php';

    // Tambah data organisasi
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_organisasi'])) {
        $jabatan = $_POST['jabatan'];
        $nama_guru = $_POST['nama_guru'];

        $stmt = $conn->prepare("INSERT INTO organisasi_sekolah (jabatan, nama_guru) VALUES (?, ?)");
        $stmt->bind_param("ss", $jabatan, $nama_guru);
        $stmt->execute();
        $stmt->close();
    }

    // Tambah data wali kelas
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_wali_kelas'])) {
        $kelas = $_POST['kelas'];
        $nama_guru = $_POST['nama_guru'];

        $stmt = $conn->prepare("INSERT INTO wali_kelas (kelas, nama_guru) VALUES (?, ?)");
        $stmt->bind_param("ss", $kelas, $nama_guru);
        $stmt->execute();
        $stmt->close();
    }

    // Update dan delete tetap sama...
    // Update data organisasi
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_organisasi'])) {
        $id = $_POST['id'];
        $nama_guru = $_POST['nama_guru'];

        $stmt = $conn->prepare("UPDATE organisasi_sekolah SET nama_guru = ? WHERE id = ?");
        $stmt->bind_param("si", $nama_guru, $id);
        $stmt->execute();
        $stmt->close();
    }

    // Update data wali kelas
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_wali_kelas'])) {
        $id = $_POST['id'];
        $nama_guru = $_POST['nama_guru'];

        $stmt = $conn->prepare("UPDATE wali_kelas SET nama_guru = ? WHERE id = ?");
        $stmt->bind_param("si", $nama_guru, $id);
        $stmt->execute();
        $stmt->close();
    }
    if (isset($_POST['delete_organisasi'])) {
        $id = $_POST['id'];

        // Pastikan ID valid sebelum menghapus
        $stmt = $conn->prepare("DELETE FROM organisasi_sekolah WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Data organisasi berhasil dihapus!');
                    window.location.href = 'index.php?page=kesiswaan';
                </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data organisasi!');
                    window.location.href = 'index.php?page=kesiswaan';
                </script>";
        }

        $stmt->close();
    }

    if (isset($_POST['delete_wali_kelas'])) {
        $id = $_POST['id'];

        // Pastikan ID valid sebelum menghapus
        $stmt = $conn->prepare("DELETE FROM wali_kelas WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Data wali kelas berhasil dihapus!');
                    window.location.href = 'index.php?page=kesiswaan';
                </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data wali kelas!');
                    window.location.href = 'index.php?page=kesiswaan';
                </script>";
        }

        $stmt->close();
    }
    // Ambil data dari database
    $sql_organisasi = "SELECT * FROM organisasi_sekolah ORDER BY id ASC";
    $result_organisasi = $conn->query($sql_organisasi);

    $sql_wali_kelas = "SELECT * FROM wali_kelas ORDER BY kelas ASC";
    $result_wali_kelas = $conn->query($sql_wali_kelas);
    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin - Edit Organisasi & Wali Kelas</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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

h2, h4 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-weight: 600;
    position: relative;
}

h2 {
    font-size: 2rem;
    padding-bottom: 0.5rem;
    text-align: center;
}

h2::after {
    content: '';
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    bottom: 0;
    width: 50px;
    height: 3px;
    background: var(--primary-color);
}

.card {
    background: white;
    border-radius: 10px;
    box-shadow: var(--card-shadow);
    margin-bottom: 2rem;
    overflow: hidden;
}

.card-body {
    padding: 2rem;
}

.card-title {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s, box-shadow 0.3s;
    margin-bottom: 1rem;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(0, 114, 29, 0.1);
}

.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    margin-left: 20px;
    margin-right: -40px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.btn-success {
    background: var(--success-color);
    color: white;
}   

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background-color: #28a745;
}

.btn-danger {
    background: var(--danger-color);
    color: white;
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
    background: white;
}

th, td {
    padding: 1rem;
    text-align: left;
    border: 1px solid #dee2e6;
}

th {
    background: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 0, 0, 0.02);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.04);
}

.text-center {
    text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 1rem;
    }

    .container {
        padding: 1rem;
    }

    .card-body {
        padding: 1rem;
    }

    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }

    table {
        display: block;
        overflow-x: auto;
    }

    td, th {
        min-width: 120px;
    }
}
        </style>
    </head>

    <body>
        <div class="container mt-5">
            <h2 class="text-center mb-4">Halaman Admin - Edit Data</h2>

            <!-- Tambah Data Organisasi -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Tambah Data Organisasi Sekolah</h4>
                    <form method="post">
                        <div class="mb-3">
                            <input type="text" name="jabatan" class="form-control" placeholder="Jabatan" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="nama_guru" class="form-control" placeholder="Nama Guru" required>
                        </div>
                        <button type="submit" name="add_organisasi" class="btn btn-success">Tambah</button>
                    </form>
                </div>
            </div>

            <!-- Edit Data Organisasi -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Edit Data Organisasi Sekolah</h4>
                    <table class="table table-bordered table-striped table-hover text-center">
                        <thead>
                            <tr>
                                <th>Jabatan</th>
                                <th>Nama Guru</th>
                                <th colspan="2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result_organisasi->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['jabatan']); ?></td>
                                    <td>
                                        <form method="post">
                                            <input type="text" name="nama_guru" value="<?php echo htmlspecialchars($row['nama_guru']); ?>" class="form-control">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    </td>
                                    <td>
                                        <button type="submit" name="update_organisasi" class="btn btn-primary btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="delete_organisasi" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tambah Data Wali Kelas -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Tambah Data Wali Kelas</h4>
                    <form method="post">
                        <div class="mb-3">
                            <input type="text" name="kelas" class="form-control" placeholder="Kelas" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="nama_guru" class="form-control" placeholder="Nama Guru" required>
                        </div>
                        <button type="submit" name="add_wali_kelas" class="btn btn-success">Tambah</button>
                    </form>
                </div>
            </div>

            <!-- Edit Data Wali Kelas -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Edit Data Wali Kelas</h4>
                    <table class="table table-bordered table-striped table-hover text-center">
                        <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Nama Guru</th>
                                <th colspan="2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result_wali_kelas->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                    <td>
                                        <form method="post">
                                            <input type="text" name="nama_guru" value="<?php echo htmlspecialchars($row['nama_guru']); ?>" class="form-control">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    </td>
                                    <td>
                                        <button type="submit" name="update_wali_kelas" class="btn btn-primary btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="delete_wali_kelas" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>

    </html>
