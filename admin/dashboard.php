<?php
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();

    
}

// Include file koneksi database
include 'db_connection.php';

// Ambil nama admin dari session
$admin_name = $_SESSION['username'] ?? 'Admin';

// Ambil jumlah berita dari database
$query_berita = "SELECT COUNT(*) AS total_berita FROM berita";
$result_berita = $conn->query($query_berita);
$total_berita = $result_berita->fetch_assoc()['total_berita'] ?? 0;

// Ambil jumlah prestasi dari database
$query_prestasi = "SELECT COUNT(*) AS total_prestasi FROM prestasi";
$result_prestasi = $conn->query($query_prestasi);
$total_prestasi = $result_prestasi->fetch_assoc()['total_prestasi'] ?? 0;

// Ambil jumlah kepala sekolah
$query_kepsek = "SELECT COUNT(*) AS total_kepsek FROM kepala_sekolah";
$result_kepsek = $conn->query($query_kepsek);
$total_kepsek = $result_kepsek->fetch_assoc()['total_kepsek'] ?? 0;

// Ambil jumlah ekstrakurikuler
$query_ekskul = "SELECT COUNT(*) AS total_ekskul FROM ekstrakurikuler";
$result_ekskul = $conn->query($query_ekskul);
$total_ekskul = $result_ekskul->fetch_assoc()['total_ekskul'] ?? 0;

// Ambil jumlah organisasi
$query_organisasi = "SELECT COUNT(*) AS total_organisasi FROM organisasi_sekolah";
$result_organisasi = $conn->query($query_organisasi);
$total_organisasi = $result_organisasi->fetch_assoc()['total_organisasi'] ?? 0;

// Ambil jumlah wali kelas
$query_walikelas = "SELECT COUNT(*) AS total_walikelas FROM wali_kelas";
$result_walikelas = $conn->query($query_walikelas);
$total_walikelas = $result_walikelas->fetch_assoc()['total_walikelas'] ?? 0;

// Ambil jumlah sarana prasarana
$query_sarpras = "SELECT COUNT(*) AS total_sarpras FROM sarpras";
$result_sarpras = $conn->query($query_sarpras);
$total_sarpras = $result_sarpras->fetch_assoc()['total_sarpras'] ?? 0;

// Ambil berita terbaru
$query_recent_berita = "SELECT judul, created_at FROM berita ORDER BY created_at DESC LIMIT 5";
$result_recent_berita = $conn->query($query_recent_berita);

// Ambil prestasi terbaru
$query_recent_prestasi = "SELECT judul, created_at FROM prestasi ORDER BY created_at DESC LIMIT 5";
$result_recent_prestasi = $conn->query($query_recent_prestasi);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styledb.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .stat-card h3 {
            margin: 0;
            color: #666;
            font-size: 14px;
        }

        .stat-card .number {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin: 10px 0;
        }

        .stat-card .icon {
            float: right;
            font-size: 24px;
            color: #4CAF50;
        }

        .recent-activity {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
        }

        .activity-list {
            list-style: none;
            padding: 0;
        }

        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item .time {
            font-size: 12px;
            color: #666;
        }

        .tanggal {
            margin-left: 200px;
        }

        .judulchart {
            margin-left: 470px;
            margin-top: 50px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-content">
            <div class="header">
                <div class="welcome-text">
                    <h3>Halaman Admin SMPNU Bululawang</h3>
                </div>
                <div class="tanggal">
                    <h5><?php echo date('l, d F Y'); ?></h5>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="stat-card">
                    <i class="fas fa-newspaper icon"></i>
                    <h3>Total Berita</h3>
                    <div class="number"><?php echo $total_berita; ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-trophy icon"></i>
                    <h3>Total Prestasi</h3>
                    <div class="number"><?php echo $total_prestasi; ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-user-tie icon"></i>
                    <h3>Kepala Sekolah</h3>
                    <div class="number"><?php echo $total_kepsek; ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-volleyball-ball icon"></i>
                    <h3>Ekstrakurikuler</h3>
                    <div class="number"><?php echo $total_ekskul; ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-sitemap icon"></i>
                    <h3>Organisasi Sekolah</h3>
                    <div class="number"><?php echo $total_organisasi; ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chalkboard-teacher icon"></i>
                    <h3>Wali Kelas</h3>
                    <div class="number"><?php echo $total_walikelas; ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-building icon"></i>
                    <h3>Sarana Prasarana</h3>
                    <div class="number"><?php echo $total_sarpras; ?></div>
                </div>
            </div>
            <div class="judulchart">
                <h3>Data Sekolah</h3>
            </div>
            <div style="width: 100%; max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);">
                <canvas id="enhancedChart" height="400"></canvas>
            </div>
        </div>
    </div>
    <script>
        const ctx = document.getElementById('enhancedChart').getContext('2d');

        // Create sophisticated gradient
        const gradient = ctx.createLinearGradient(0, 0, 0, 450);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.25)');
        gradient.addColorStop(0.5, 'rgba(99, 102, 241, 0.15)');
        gradient.addColorStop(1, 'rgba(129, 140, 248, 0.05)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Berita', 'Prestasi', 'Kepala Sekolah', 'Ekstrakurikuler', 'Organisasi', 'Wali Kelas', 'Sarana Prasarana'],
                datasets: [{
                    label: 'Total Data',
                    data: [
                        <?php echo $total_berita; ?>,
                        <?php echo $total_prestasi; ?>,
                        <?php echo $total_kepsek; ?>,
                        <?php echo $total_ekskul; ?>,
                        <?php echo $total_organisasi; ?>,
                        <?php echo $total_walikelas; ?>,
                        <?php echo $total_sarpras; ?>
                    ],
                    borderColor: '#4F46E5',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#4F46E5',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 10,
                    pointHoverBackgroundColor: '#4F46E5',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 4,
                    cubicInterpolationMode: 'monotone'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#111827',
                            font: {
                                size: 14,
                                family: "'Inter', -apple-system, sans-serif",
                                weight: '500'
                            },
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#111827',
                        titleFont: {
                            size: 16,
                            family: "'Inter', -apple-system, sans-serif",
                            weight: '600'
                        },
                        bodyColor: '#4B5563',
                        bodyFont: {
                            size: 14,
                            family: "'Inter', -apple-system, sans-serif"
                        },
                        padding: 16,
                        borderColor: 'rgba(229, 231, 235, 1)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return `📊 Total: ${context.parsed.y} data`;
                            }
                        },
                        animation: {
                            duration: 150
                        }
                    }
                },
                scales: {
                    x: {
    grid: {
        display: false
    },
    border: {
        display: false
    },
    ticks: {
        color: '#4B5563',
        font: {
            size: 12,
            family: "'Poppins'",
            weight: 'bold' // Buat teks lebih tebal
        },
        maxRotation: 0, // Agar tidak miring
        minRotation: 0,
        autoSkip: true,
        padding: 12
    }
},
y: {
    beginAtZero: true,
    grid: {
        color: 'rgba(243, 244, 246, 0.8)',
        drawBorder: false,
        tickLength: 8
    },
    border: {
        display: false
    },
    ticks: {
        color: '#4B5563',
        font: {
            size: 12,
            family: "'Poppins'",
            weight: 'bold' // Buat teks lebih tebal
        },
        padding: 12
    },
    title: {
        display: true,
        text: 'Jumlah Data',
        color: '#111827',
        font: {
            size: 14,
            family: "'Poppins'",
            weight: 'bold' // Tebalkan judul sumbu Y
        },
        padding: {
            top: 20,
            bottom: 20
        }
    }
}
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animations: {
                    tension: {
                        duration: 1000,
                        easing: 'easeInOutCubic',
                        from: 1,
                        to: 0.4,
                        loop: false
                    },
                    radius: {
                        duration: 400,
                        easing: 'linear'
                    },
                    backgroundColor: {
                        duration: 700,
                        easing: 'linear'
                    }
                },
                transitions: {
                    active: {
                        animation: {
                            duration: 300
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 20,
                        right: 20,
                        bottom: 20,
                        left: 20
                    }
                }
            }
        });
    </script>
</body>

</html>