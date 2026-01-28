<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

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
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h3><?= htmlspecialchars($_SESSION['username']); ?></h3>
                <p><?= htmlspecialchars($_SESSION['position']); ?></p>
            </div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-item active">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <a href="manage_users.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    Users
                </a>
                <a href="lihat_data.php" class="menu-item">
                    <i class="fas fa-chart-bar"></i>
                    Laporan
                </a>
            </div>
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="welcome-text">
                    <h3>Dashboard Overview</h3>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="dashboard-cards">
                <div class="card">
                    <i class="fas fa-users card-icon"></i>
                    <h3>Sejarah</h3>
                    <a href="edit_sejarah.php" class="card-button">Edit</a>
                </div>
                <div class="card">
                    <i class="fas fa-users card-icon"></i>
                    <h3>Program Sekolah</h3>
                    <a href="edit_ekstrakurikuler.php" class="card-button">Edit</a>
                </div>
                <div class="card">
                    <i class="fas fa-users card-icon"></i>
                    <h3>Kesiswaan</h3>
                    <a href="edit_kesiswaan.php" class="card-button">Edit</a>
                </div>
                <div class="card">
                    <i class="fas fa-users card-icon"></i>
                    <h3>Sarpras</h3>
                    <a href="edit_sarpras.php" class="card-button">Edit</a>
                </div>
                <div class="card">
                    <i class="fas fa-users card-icon"></i>
                    <h3>Prestasi</h3>
                    <a href="edit_prestasi.php" class="card-button">Edit</a>
                </div>
                <div class="card">
                    <i class="fas fa-users card-icon"></i>
                    <h3>Berita</h3>
                    <a href="edit_berita.php" class="card-button">Edit</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>