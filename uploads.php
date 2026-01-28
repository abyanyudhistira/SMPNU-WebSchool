<?php
// Konfigurasi folder untuk menyimpan file yang diunggah
$uploadDir = "uploads/";

// Cek apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Cek apakah file telah diunggah
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['avatar']['tmp_name'];
        $fileName = $_FILES['avatar']['name'];
        $fileSize = $_FILES['avatar']['size'];
        $fileType = $_FILES['avatar']['type'];

        // Ekstensi file yang diizinkan
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validasi ekstensi file
        if (in_array($fileExtension, $allowedExtensions)) {
            // Beri nama unik pada file untuk mencegah konflik
            $newFileName = uniqid('profile_', true) . '.' . $fileExtension;

            // Path lengkap tempat file akan disimpan
            $destPath = $uploadDir . $newFileName;

            // Pindahkan file ke folder tujuan
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                echo "File berhasil diunggah: <a href='$destPath'>$newFileName</a>";
            } else {
                echo "Terjadi kesalahan saat menyimpan file.";
            }
        } else {
            echo "Format file tidak didukung. Hanya file dengan ekstensi " . implode(", ", $allowedExtensions) . " yang diizinkan.";
        }
    } else {
        echo "Tidak ada file yang diunggah atau terjadi kesalahan.";
    }
} else {
    echo "Metode pengiriman tidak valid.";
}
?>
