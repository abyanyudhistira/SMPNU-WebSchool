<?php
include 'db_connection.php'; // File koneksi database

// Ambil semua berita dari database
$sql = "SELECT * FROM berita ORDER BY created_at DESC LIMIT 4";
$result = $conn->query($sql);?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<style>
        section p {
            font-family: 'Open Sans', sans-serif;
        }

        .logo {
            width: 180px;
            /* Slightly larger logo */
            height: auto;
        }

        .header-text {
            color: white;
            font-size: 3rem;
            /* Larger text */
            font-weight: bold;
            margin-top: 2rem;
        }

        .subheader-text {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            /* Larger text */
            margin-top: 1rem;
            line-height: 1.8;
        }

        .custom-btn {
            background-color: #FF8C00;
            border: none;
            color: white;
            padding: 0.7rem 2rem;
            border-radius: 5px;
            text-decoration: none;
            margin-right: 1rem;
            margin-bottom: 1rem;
            margin-top: 5rem;
            display: inline-block;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.2);
            z-index: 1;
        }

        .custom-btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background-color: #FF6B00;
            transition: all 0.5s ease;
            z-index: -1;
        }

        .custom-btn:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.4);
        }

        .custom-btn:hover:before {
            width: 100%;
        }

        .custom-btn:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease-out, height 0.6s ease-out;
        }

        .custom-btn:active:after {
            width: 200px;
            height: 200px;
            opacity: 0;
        }

        .custom-btn:active {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(255, 140, 0, 0.3);
        }

        .content-wrapper {
            padding-top: 3rem;
        }

        .profile-section {
            display: flex;
            gap: 2rem;
            align-items: stretch;
        }

        .profile-content {
            flex: 1;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 40px rgba(0, 0, 0, 0.5);
        }

        .icon {
            color: #15803d;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .profile-title {
            color: #15803d;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .read-more {
            display: inline-block;
            background: #FF8C00;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 1rem;
            transition: background-color 0.3s;
        }

        .read-more:hover {
            background: #b45309;
        }

        .image-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 450px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 40px rgba(0, 0, 0, 0.5);
        }

        .image-container img {
            box-shadow: 0 1px 10px rgba(0, 0, 0, 0.3);
        }

        .profile-image {
            max-width: 70%;
            height: 350px;
            object-fit: cover;
        }

    </style>

    <section class="py-5">
        <div class="container">
            <div class="profile-section">
                <div class="profile-content">
                    <div class="icon"></div>
                    <h1 class="profile-title navbar-custom">Profil</h1>
                    <p>
                        SMP NU Bululawang adalah sekolah swasta tertua yang terletak di tengah tengah kota Bululawang,
                        tepatnya sebelah utara stadion Bululawang.
                    </p>
                    <p>
                        SMP NU Bululawang berdiri di saat Bangsa Indonesia baru merasakan kemerdekaan yang belum genap
                        20 tahun, yaitu pada tanggal 01 Agustus 1963.
                    </p>
                    <p>
                        SMP NU Bululawang di dirikan oleh para alim ulama’ dan juga tokoh Jamiyah Nahdlatul Ulama’ yang ada di kecamatan Bululawang (MWCNU) serta tokoh tokoh yang ada di bululawang.
                    </p>
                    <a href="index.php?page=sejarah#sejarah" class="mt-5 read-more">Baca Selengkapnya →</a>
                </div>
                <div class="image-container">
                    <img src="images/image-100.png" alt="SMP NU Bululawang" class="profile-image">
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 card-spacing">
                    <div class="card h-100 card-shadow" style="min-height: 300px;">
                        <div class="card-body d-flex align-items-center justify-content-center text-center"
                            style="padding: 1.5rem;">
                            <div>
                                <h4 class="card-title" style="color: #00712d;"><i
                                        class="fas fa-book me-2"></i><b>Visi</b></h4>
                                <p class="card-text">Terwujudnya Peserta Didik Yang Cerdas, Berprestasi, Berakhlaqul
                                    Karimah</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 card-spacing">
                    <div class="card h-100 card-shadow" style="min-height: 300px;">
                        <div class="card-body d-flex align-items-center justify-content-center text-center"
                            style="padding: 1.5rem;">
                            <div>
                                <h4 class="card-title" style="color: #00712d;"><i
                                        class="fas fa-book me-2"></i><b>Misi</b></h4>
                                <p class="card-text">
                                    Meningkatkan Iman Dan Taqwa Kepada Allah Swt<br>
                                    Membentuk Peserta Didik Yang Cerdas, Berprestasi,<br>
                                    Terampil Dan Mandiri
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5" style="color: #00712d;"><b>Berita & Prestasi</b></h2>
        <div class="row">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="col-md-3 mb-4">
                    <div class="card feature-card shadow">
                        <img src="images/<?php echo $row['gambar']; ?>" class="card-img-top" alt="<?php echo $row['judul']; ?>">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #00712d;"><b><?php echo $row['judul']; ?></b></h5>
                            <p class="card-text"><?php echo substr($row['isi'], 0, 100) . '...'; ?></p>
                            <a href="index.php?page=berita_detail&id=<?= $row['id']; ?>" class="btn btn-orange">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>    
</body>
</html>
