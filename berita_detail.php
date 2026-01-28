<?php
include 'db_connection.php';

// Ambil berita berdasarkan ID
$id = $_GET['id'];
$query = "SELECT * FROM berita WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $row['judul']; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .containerr {
            display: flex;
            max-width: 1500px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin-bottom: 50px;
            margin-left: 95px;
        }

        .judul {
            color: #00712d;
            margin-bottom: 30px;
            text-align: center;
        }

        .content {
            width: 100%;
            padding: 20px;
        }

        .sidebar {
            width: 30%;
            height: 430px;
            background-color: #f8f9fa;
            padding: 20px;
            border-left: 1px solid #ddd;
            border-radius: 20px;
            margin-left: 20px;
            margin-right: 40px;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .post-header img {
            width: 60%;
            border-radius: 8px;
            margin-top: 10px;
        }

        .post-title {
            font-size: 28px;
            color: #00712d;
            margin-top: 20px;
        }

        .post-meta {
            color: #777;
            margin: 10px 0 20px;
        }

        .post-meta span {
            margin-right: 10px;
        }

        .post-content {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
        }

        .sidebar h3 {
            font-size: 20px;
            font-weight: bold;
            color: #00712d;
            margin-bottom: 15px;
        }

        .recent-post {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .recent-post img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            margin-right: 10px;
        }

        .recent-post-title {
            color: #000000;
            /* Warna teks normal */
            text-decoration: none;
            /* Tidak ada garis bawah */
            font-size: 14px;
            transition: color 0.3s ease, text-decoration 0.3s ease;
            /* Animasi saat hover */
        }

        .recent-post-title:hover {
            color: #00712d;
            /* Warna teks saat hover */
        }
    </style>
</head>

<body>
    <div class="containerr">
        <div class="content">
            <h1 class="post-title navbar-custom"><?= $row['judul']; ?></h1>
            <div class="post-header">
                <img src="images/<?= $row['gambar']; ?>" class="img-fluid mb-3">
            </div>
            <div class="post-content">
                <p><?= nl2br($row['isi']); ?></p>
                <a href="index.php?page=berita" class="btn btn-orange">Kembali</a>
            </div>
        </div>
        <div class="sidebar">
            <h3>Recent Post</h3>
            <?php
            // Ambil berita terbaru untuk sidebar, kecuali berita yang sedang dibuka
            $query_recent = "SELECT id, judul, gambar FROM berita WHERE id != ? ORDER BY created_at DESC LIMIT 5";
            $stmt_recent = $conn->prepare($query_recent);
            $stmt_recent->bind_param("i", $id);
            $stmt_recent->execute();
            $result_recent = $stmt_recent->get_result();

            while ($recent = $result_recent->fetch_assoc()) : ?>
                <div class="recent-post">
                    <img src="images/<?php echo htmlspecialchars($recent['gambar']); ?>" alt="Post Thumbnail">
                    <a href="index.php?page=berita_detail&id=<?php echo $recent['id']; ?>" class="recent-post-title">
                        <?php echo htmlspecialchars($recent['judul']); ?>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    </div>

</body>

</html>