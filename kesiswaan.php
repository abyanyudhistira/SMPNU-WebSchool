<?php
// Include file koneksi database
include 'db_connection.php';

// Ambil data dari tabel organisasi_sekolah
$sql_organisasi = "SELECT * FROM organisasi_sekolah ORDER BY id ASC";
$result_organisasi = $conn->query($sql_organisasi);

// Ambil data dari tabel wali_kelas
$sql_wali_kelas = "SELECT * FROM wali_kelas ORDER BY kelas ASC";
$result_wali_kelas = $conn->query($sql_wali_kelas);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi & Wali Kelas</title>
    <style>
        section p {
            font-family: 'Open Sans', sans-serif;
        }
    </style>
    <!-- Tambahkan Bootstrap atau CSS tambahan jika diperlukan -->
</head>
<body>

<section class="organization-section">
    <div class="container">
        <!-- Add an image before the content -->
        <div class="text-center mb-5 mt-5">
            <img src="./images/kesiswaan.png" alt="Organizational Image" class="img-fluid" />
        </div>
        
        <div class="row">
            <!-- School Management (Organisasi Sekolah) -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title h4 mb-5"><b>Nama-Nama Guru Pada Organisasi di SMPNU Bululawang:</b></h2>
                        <ul class="list-unstyled">
                            <?php while ($row = $result_organisasi->fetch_assoc()): ?>
                                <li class="mb-2"><?php echo htmlspecialchars($row['jabatan']); ?>: <?php echo htmlspecialchars($row['nama_guru']); ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Class Teachers (Wali Kelas) -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title h4 mb-5"><b>Wali Kelas</b></h2>
                        <ul class="list-unstyled">
                            <?php while ($row = $result_wali_kelas->fetch_assoc()): ?>
                                <li class="mb-2">Wali Kelas <?php echo htmlspecialchars($row['kelas']); ?>: <?php echo htmlspecialchars($row['nama_guru']); ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Tutup koneksi database
$conn->close();
?>

</body>
</html>
