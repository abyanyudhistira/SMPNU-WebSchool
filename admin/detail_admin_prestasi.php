<?php 
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM prestasi WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
} else {
    echo "<script>alert('prestasi tidak ditemukan!'); window.location='index.php?page=prestasi';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Prestasi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .detail-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .prestasi-title {
            color: #2c3e50;
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e9ecef;
        }

        .prestasi-image {
            width: 100%;
            max-width: 800px;
            height: auto;
            border-radius: 12px;
            margin: 1.5rem auto;
            display: block;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .prestasi-image:hover {
            transform: scale(1.02);
        }

        .prestasi-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #4a4a4a;
            margin: 2rem 0;
            padding: 0 1rem;
        }

        .btn-back {
            background-color: #00712D;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
            border: none;
            font-size: 1rem;
            margin-top: 1rem;
        }

        .btn-back:hover {
            background-color:rgb(29, 181, 42);
            color: white;
            text-decoration: none;
        }

        .navigation-container {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e9ecef;
        }

        @media (max-width: 768px) {
            .detail-container {
                margin: 1rem;
                padding: 1rem;
            }

            .prestasi-title {
                font-size: 1.8rem;
            }

            .prestasi-content {
                font-size: 1rem;
                padding: 0;
            }

            .prestasi-image {
                width: 100%;
                margin: 1rem 0;
            }
        }
    </style>
</head>
<body>
    <div class="detail-container">
        <h1 class="prestasi-title">
            <?php echo htmlspecialchars($row['judul']); ?>
        </h1>

        <img src="../images/<?php echo htmlspecialchars($row['image']); ?>" 
             alt="<?php echo htmlspecialchars($row['judul']); ?>"
             class="prestasi-image">

        <div class="prestasi-content">
            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
        </div>

        <div class="navigation-container">
            <a href="index.php?page=prestasi" class="btn-back">
                ← Kembali ke Daftar Prestasi
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>