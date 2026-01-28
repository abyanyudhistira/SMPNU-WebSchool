<?php
// Informasi koneksi ke database
$servername = "localhost";
$username = "root";
$password = ""; // Sesuaikan jika perlu, kosongkan jika di XAMPP lokal
$database = "sekolah_db";

// Membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek apakah data dikirimkan dengan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pastikan data form ada
    if (isset($_POST['nama'], $_POST['email'], $_POST['pesan'])) {
        $nama = $conn->real_escape_string($_POST['nama']);
        $email = $conn->real_escape_string($_POST['email']);
        $pesan = $conn->real_escape_string($_POST['pesan']);

        // Validasi data
        if (empty($nama) || empty($email) || empty($pesan)) {
            echo "Semua kolom harus diisi.";
        } else {
            // Query untuk memasukkan data ke tabel
            $sql = "INSERT INTO report (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

            if ($conn->query($sql) === TRUE) {
                // Jika berhasil, tampilkan halaman sukses
                include 'success.php';
                exit;
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    } else {
        echo "Data tidak lengkap.";
    }
} else {
    // Jika bukan POST request, tampilkan form
    include 'form.html';
}

// Tutup koneksi
$conn->close();
?>
