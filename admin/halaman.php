<?php
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styledb.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="welcome-text">
                    <h3>Edit Halaman</h3>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-history card-icon"></i>
                            Sejarah
                        </h3>
                    </div>
                    <a href="index.php?page=sejarah" class="card-button">Lihat Detail</a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-graduation-cap card-icon"></i>
                            Program Sekolah
                        </h3>
                    </div>
                    <a href="index.php?page=programsekolah" class="card-button">Lihat Detail</a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-users card-icon"></i>
                            Kesiswaan
                        </h3>
                    </div>
                    <a href="index.php?page=kesiswaan" class="card-button">Lihat Detail</a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-building card-icon"></i>
                            Sarpras
                        </h3>
                    </div>
                    <a href="index.php?page=sarpras" class="card-button">Lihat Detail</a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-trophy card-icon"></i>
                            Prestasi
                        </h3>
                    </div>
                    <a href="index.php?page=prestasi" class="card-button">Lihat Detail</a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-newspaper card-icon"></i>
                            Berita
                        </h3>
                    </div>
                    <a href="index.php?page=berita" class="card-button">Lihat Detail</a>
                </div>
            </div>            
        </div>
    </div>
</body>
