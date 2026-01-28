<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}


$_SESSION['last_activity'] = time();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMPNU Bululawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap">
    <style>
:root {
    --primary-color: #00712d;
    --secondary-color: #237fcf;
    --background-light: #f5f7fa;
    --text-dark: #2c3e50;
    --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    background-color: var(--background-light);
    line-height: 1.6;
    color: var(--text-dark);
}

.container-wrapper {
    display: flex;
    min-height: 100vh;
}

/* Sidebar Styles */
.sidebar {
    width: 280px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: #fff;
    transition: all 0.3s ease;
    box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
}

/* Main Content */
.main-content {
    flex: 1;
    margin-left: 100px; /* Sesuai dengan lebar sidebar */
    padding: 20px;
    background-color: var(--background-light);
}

.sidebar-header {
    padding: 25px;
    text-align: center;
    background: rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
}

.user-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
}

.user-avatar i {
    font-size: 40px;
    color: #fff;
}

.sidebar-header h3 {
    color: #fff;
    font-size: 1.3em;
    font-weight: 600;
    letter-spacing: -0.5px;
    margin-bottom: 5px;
}

.sidebar-header p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9em;
}

.sidebar-menu {
    flex-grow: 1;
    padding: 20px 0;
}

.menu-item {
    padding: 15px 25px;
    display: flex;
    align-items: center;
    color: #fff;
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.menu-item:hover,
.menu-item.active {
    background: rgba(255, 255, 255, 0.1);
    border-left-color: #fff;
}

.menu-item i {
    margin-right: 15px;
    font-size: 1.2em;
    opacity: 0.8;
}

.sidebar-footer {
    padding: 20px;
    background: rgba(0, 0, 0, 0.1);
    text-align: center;
}

.logout-btn {
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    padding: 12px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.logout-btn:hover {
    background: rgba(255, 255, 255, 0.2);
}

.logout-btn i {
    margin-right: 10px;
}

/* Main Content Styles */
.main-content {
    flex: 1;
    padding: 30px;
    background-color: var(--background-light);
    overflow-y: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(0, 0, 0, 0.05);
}

.welcome-text {
    font-size: 1.5em;
    font-weight: 600;
    color: var(--text-dark);
}

.logout-btn {
    background: linear-gradient(to right, #ff6b6b, #ff4757);
    color: #fff;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: transform 0.3s ease;
    box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
}

.logout-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 20px rgba(255, 71, 87, 0.5);
}

/* Dashboard Cards */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.card-button {
    background-color: #00712d;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.card-button:hover {
    background-color: #02a342;
}

a {
    text-decoration: none;
}

.card {
    background: white;
    border-radius: 15px;
    width: 95%;
    padding: 20px;
    box-shadow: var(--card-shadow);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: var(--primary-color);
}

.card h3 {
    font-size: 1.2em;
    margin-bottom: 15px;
    color: var(--text-dark);
    font-weight: 600;
}

.card p {
    font-size: 1.8em;
    font-weight: 700;
    color: var(--primary-color);
}

.card-icon {
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 2.5em;
    opacity: 0.1;
    color: var(--primary-color);
}

.card-button {
    margin-top: 10px;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
    }
}
    </style>
</head>
<?php
// Menentukan halaman yang aktif
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<body>
    <div class="container-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
<div class="user-avatar">
    <img src="../images/nu-10.png" alt="Logo Sekolah" width="80" height="100">
</div>
                <h3><?= htmlspecialchars($_SESSION['username']); ?></h3>
                <p><?= htmlspecialchars($_SESSION['position']); ?></p>
            </div>
            <div class="sidebar-menu">
                <a href="index.php?page=dashboard" class="menu-item">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="index.php?page=halaman" class="menu-item">
                    <i class="fas fa-book"></i> Halaman
                </a>
                <a href="index.php?page=user" class="menu-item">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="index.php?page=laporan" class="menu-item">
                    <i class="fas fa-chart-bar"></i> Laporan
                </a>
            </div>
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="main-content">
            <?php
            if ($page == "dashboard") {
                require_once "dashboard.php";
            } elseif ($page == "halaman") {
                require_once "halaman.php";
            } elseif ($page == "user") {
                require_once "manage_users.php";
            } elseif ($page == "adduser") {
                require_once "add_user.php";
            } elseif ($page == "edituser") {
                require_once "edit_user.php";
            } elseif ($page == "laporan") {
                require_once "lihat_data.php";
            } elseif ($page == "sejarah") {
                require_once "edit_sejarah.php";
            } elseif ($page == "infosejarah") {
                require_once "editinfo_sejarah.php";
            } elseif ($page == "programsekolah") {
                require_once "edit_prosek.php";
            } elseif ($page == "kesiswaan") {
                require_once "edit_kesiswaan.php";
            } elseif ($page == "sarpras") {
                require_once "edit_sarpras.php";
            } elseif ($page == "infosarpras") {
                require_once "editinfo_sarpras.php";
            } elseif ($page == "prestasi") {
                require_once "edit_prestasi.php";
            } elseif ($page == "editprestasi") {
                require_once "editinfo_prestasi.php";
            } elseif ($page == "detailprestasi") {
                require_once "detail_admin_prestasi.php";
            } elseif ($page == "berita") {
                require_once "edit_berita.php";
            } elseif ($page == "tambahberita") {
                require_once "tambah_berita.php";
            } elseif ($page == "editberita") {
                require_once "edit_judul_berita.php";
            } elseif ($page == "detailberita") {
                require_once "detail_admin_berita.php";
            } else {
                require_once "dashboard.php";
            }
            ?>
        </div>
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let menuItems = document.querySelectorAll(".menu-item");
            let currentPage = window.location.href.split("?page=")[1] || "dashboard";

            menuItems.forEach(item => {
                if (item.getAttribute("href").includes(currentPage)) {
                    item.classList.add("active");
                }
            });

            menuItems.forEach(item => {
                item.addEventListener("click", function () {
                    menuItems.forEach(i => i.classList.remove("active"));
                    this.classList.add("active");
                });
            });
        });
        
    </script>
</body>

</html>
