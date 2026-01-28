<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
 // Mengunggah foto profil
 if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = "uploads/";
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
    $fileName = $_FILES['profile_pic']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (in_array($fileExtension, $allowedExtensions)) {
        $newFileName = uniqid('profile_', true) . '.' . $fileExtension;
        $destPath = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $message = "Foto profil berhasil diperbarui!";
            $profilePicPath = $destPath;
        } else {
            $message = "Terjadi kesalahan saat mengunggah file.";
        }
    } else {
        $message = "Format file tidak didukung.";
    }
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
    <style>
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="file"], button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .profile-pic {
            display: block;
            margin: 0 auto 20px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background-color: #ddd;
            background-size: cover;
            background-position: center;
        }
        .message {
            margin-top: 15px;
            padding: 10px;
            background: #e7f3e7;
            border: 1px solid #a7d7a7;
            color: #2e7d32;
            border-radius: 4px;
        }
    </style>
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
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    Settings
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
                    <h3>Settings</h3>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="container">

            <form action="settings.php" method="post" enctype="multipart/form-data">
            <!-- Menampilkan Foto Profil -->
            <div class="form-group">
                <div class="profile-pic" style="background-image: url('<?php echo isset($profilePicPath) ? $profilePicPath : 'default-avatar.png'; ?>');"></div>
                <label for="profile_pic">Ganti Foto Profil</label>
                <input type="file" name="profile_pic" id="profile_pic">
            </div>
            <!-- Tombol Simpan -->
            <button type="submit">Simpan Perubahan</button>
        </form>
    </div>
        </div>
    </div>
</body>

</html>