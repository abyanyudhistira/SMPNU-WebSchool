<?php
// Include file koneksi database
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $position = $_POST['position'];

    // Cek apakah password baru diisi atau tidak
    $password = isset($_POST['password']) && !empty($_POST['password']) ? $_POST['password'] : null;

    // Jika ada password baru, update dengan password
    if ($password) {
        $sql = "UPDATE user SET first_name = ?, last_name = ?, email = ?, username = ?, position = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $username, $posisi, $password, $id);
    } else {
        // Jika tidak ada password baru, update tanpa password
        $sql = "UPDATE user SET first_name = ?, last_name = ?, email = ?, username = ?, position = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $first_name, $last_name, $email, $username, $position, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Pengguna berhasil diupdate'); window.location.href='index.php?page=user';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate pengguna');</script>";
    }

    $stmt->close();
} else {
    // Ambil ID pengguna dari URL
    $id = $_GET['id'];

    // Ambil data pengguna berdasarkan ID
    $sql = "SELECT * FROM user WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna - Web Sekolah</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }
        .form-container h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #00712d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #00b81f;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Edit Pengguna</h1>
        <form action="edit_user.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

            <div class="form-group">
                <label for="first_name">Nama Depan</label>
                <input type="text" id="first_name" name="first_name" value="<?php echo $user['first_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Nama Belakang</label>
                <input type="text" id="last_name" name="last_name" value="<?php echo $user['last_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo $user['username']; ?>" required>
            </div>
            <div class="form-group">
                <label for="position">Posisi</label>
                <select id="position" name="position" required>
                    
                    <option value="">Pilih Posisi</option>
                    <option value="Admin" <?php echo ($user['position'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="Kepala Sekolah" <?php echo ($user['position'] == 'Kepala Sekolah') ? 'selected' : ''; ?>>Kepala Sekolah</option>
                    <option value="Wakil Kepala Sekolah" <?php echo ($user['position'] == 'Wakil Kepala Sekolah') ? 'selected' : ''; ?>>Wakil Kepala Sekolah</option>
                    <option value="Staff TU" <?php echo ($user['position'] == 'Staff TU') ? 'selected' : ''; ?>>Staff TU</option>
                    <option value="Guru" <?php echo ($user['position'] == 'Guru') ? 'selected' : ''; ?>>Guru</option>

                </select>
            </div>
            <div class="form-group">
                <label for="password">Password (kosongkan jika tidak ingin mengubah)</label>
                <input type="password" id="password" name="password">
            </div>
            <button type="submit" class="btn-submit">Update Pengguna</button>
        </form>
    </div>

</body>
</html>

<?php
$conn->close();
?>