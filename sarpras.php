<?php
include 'db_connection.php';

// Fetch all facilities from database
$result = $conn->query("SELECT * FROM sarpras ORDER BY id");
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5" style="color: #00712d;"><b>Fasilitas Akademik</b></h2>

        <?php
        if ($result && $result->num_rows > 0) {
            $count = 0;
            $total_items = $result->num_rows;
            
            // Loop through facilities in pairs
            while ($count < $total_items) {
                echo '<div class="row g-4 mb-4">';
                
                // Display up to 2 items per row
                for ($i = 0; $i < 2 && $count < $total_items; $i++) {
                    $facility = $result->fetch_assoc();
                    
                    // Calculate column class based on items remaining
                    $colClass = ($total_items - $count == 1) ? 'col-lg-6 offset-lg-3' : 'col-lg-6';
                    ?>
                    
                    <div class="<?php echo $colClass; ?>">
                        <div class="card facility-card shadow h-100">
                            <img src="images/<?php echo htmlspecialchars($facility['image']); ?>" 
                                 class="card-img-top" 
                                 style="height: 250px; object-fit: cover;" 
                                 alt="<?php echo htmlspecialchars($facility['nama']); ?>">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?php echo htmlspecialchars($facility['nama']); ?></h5>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($facility['description'])); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <?php
                    $count++;
                }
                echo '</div>';
            }
        } else {
            // Display a message if no facilities are found
            echo '<div class="alert alert-info text-center">Belum ada fasilitas yang ditambahkan.</div>';
        }
        ?>
    </div>

    <style>
        .facility-card {
            transition: transform 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .facility-card:hover {
            transform: translateY(-5px);
        }
        
        .card-title {
            color: #00712d;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .card-text {
            color: #666;
            line-height: 1.6;
        }
        
        .card-img-top {
            transition: transform 0.3s ease;
        }
        
        .facility-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .shadow {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
        }
        
        .section-title {
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background-color: #00712d;
        }

        @media (max-width: 768px) {
            .facility-card {
                margin-bottom: 20px;
            }
            
            .col-lg-6 {
                padding: 0 15px;
            }
        }
    </style>
</section>