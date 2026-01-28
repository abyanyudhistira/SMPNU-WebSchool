<?php
include 'db_connection.php'; // File koneksi database

// Ambil semua berita dari database
$query = "SELECT * FROM berita ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

<style>
/* Font styling */
section p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    color: #333;
}

/* Card styling */
.card {
    max-width: 400px;
    margin: 0 auto;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); /* Shadow lebih halus */
    transition: box-shadow 0.3s ease-in-out, transform 0.2s ease-in-out;
}

.card:hover {
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
    transform: translateY(-5px);
}

/* Gambar dalam card */
.card-img-top {
    height: 340px;
    object-fit: cover; /* Pastikan gambar tidak terdistorsi */
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

/* Card body styling */
.card-body {
    padding: 1rem; /* Menyesuaikan padding */
}

/* Judul berita */
.card-title {
    font-size: 1.1rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 0.5rem;
}

/* Deskripsi berita */
.card-text {
    font-size: 0.85rem;
    color: #666;
    margin-bottom: 0.75rem;
}

/* Tombol "Baca Selengkapnya" */
.btn-orange {
    background-color: #ff7700;
    color: white;
    padding: 0.35rem 0.85rem;
    font-size: 0.85rem;
    border-radius: 6px;
    transition: background 0.3s ease;
}

.btn-orange:hover {
    background-color: #e66a00;
    color: white;
}

/* Container utama */
.containers {
    max-width: 1150px;
    margin: 2rem auto;
    padding: 0 15px;
}

/* Responsif */
@media (max-width: 768px) {
    .card {
        max-width: 100%;
    }
}

/* Kustomisasi untuk card tertentu */
#card6 {
    height: 320px;
    border-radius: 15px;
}
</style>
</head>
<body>
<section>
    <div class="containers my-5">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-2">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col mb-3">
                    <div class="card h-100">
                        <img src="images/<?php echo $row['gambar']; ?>" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title navbar-custom"><?php echo $row['judul']; ?></h5>
                            <p class="card-text"><?php echo substr($row['isi'], 0, 100) . '...'; ?></p>
                            <a href="index.php?page=berita_detail&id=<?= $row['id']; ?>" class="btn btn-orange">Baca Selengkapnya</a>
                            </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

</body>
</html>
