<?php
include 'db_connection.php';

// Ambil data ekstrakurikuler dari database
$sql = "SELECT * FROM ekstrakurikuler ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekstrakurikuler & Kegiatan Sekolah</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
        }

        .ekstrakurikuler-title,
        .section-title {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            color: #00712d;
            margin-bottom: 40px;
        }

        .extracurricular-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .extracurricular-card:hover {
            transform: translateY(-8px);
        }

        .card-title {
            color: #00712d !important;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        .card-img-top {
            height: 250px;
            object-fit: cover;
        }

        .card-body {
            text-align: center;
            padding: 15px;
            background: #fff;
        }

        .school-activities {
            background-color: white;
            padding: 3rem 0;
        }

        .activities-list {
            max-width: 800px;
            margin: 0 auto;
            background: #e8f5e9;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .activity-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid rgba(0, 113, 45, 0.1);
            transition: background-color 0.3s ease;
        }

        .activity-item:hover {
            background-color: #c8e6c9;
        }

        .activity-item:last-child {
            border-bottom: none;
        }
    </style>
</head>

<body>

    <!-- Extracurricular Activities -->
    <section class="py-5">
        <div class="container">
            <h2 class="ekstrakurikuler-title">Ekstrakurikuler</h2>
            <div class="row g-4">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card extracurricular-card">
                            <img src="images/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nama']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['nama']); ?></h5>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- School Activities -->
    <section class="school-activities">
        <div class="container">
            <h2 class="section-title">Kegiatan Sekolah</h2>
            <div class="activities-list">
                <div class="activity-item">Madrasah Diniyah Pagi (06.30)</div>
                <div class="activity-item">Khotmil Qur'an Bersama Peserta Didik Di Sekolah (Setiap Bulan)</div>
                <div class="activity-item">Khotmil Qur'an Bersama Peserta Didik Keliling Ke Rumah Peserta Didik</div>
                <div class="activity-item">Sholat Dhuha Berjamaah (Setiap Hari)</div>
                <div class="activity-item">Sholat Dhuhur Berjamaah Sebelum Pulang Sekolah (Setiap Hari)</div>
                <div class="activity-item">Istighotsah Rutin Bersama Orang Tua/Wali Murid (Setiap Awal Bulan)</div>
                <div class="activity-item">Pembacaan Yaasin Dan Tahlil (Setiap Hari Jumat Pagi)</div>
                <div class="activity-item">Menyambut Dan Menyapa Datang Dan Pulangnya Siswa (Setiap Hari)</div>
                <div class="activity-item">Outing Class (Setiap Tahun)</div>
                <div class="activity-item">Latihan Dasar Kepemimpinan (Setiap Tahun)</div>
            </div>
        </div>
    </section>

    <?php $conn->close(); ?>
</body>

</html>