<?php
// Tambahkan koneksi database di awal file
include 'db_connection.php';

// Tambahkan query untuk mengambil data kepala sekolah
$kepsekResult = $conn->query("SELECT * FROM kepala_sekolah ORDER BY nomor_urut ASC");

// Cek apakah query berhasil
if (!$kepsekResult) {
    die("Error in query: " . $conn->error);
}
?> 
    <style>
      section p {
    font-family: 'Open Sans', sans-serif;
    }
    #sejarah2 {
        margin-top: 50px;
    }
    </style>
    <div id="sejarah">
        <!-- tes -->
    </div>
    <section class="py-5">
        <div class="container">
            <!-- School History -->
            <section class="mb-5">
                <h1 class="mb-5 text-center navbar-custom" style="color: #00712d;" id="sejarah2">Sejarah</h1>
                <div class="row">
                    <div class="col-lg-6 mb-4 text-center">
                        <img src="./images/gedung-sekolah-lama-2-10.png" alt="Gedung Sekolah" class="img-fluid rounded">
                    </div>
                    <div class="col-lg-6">
                        <p class="mb-4">SMP NU Bululawang adalah sekolah swasta tertua yang terletak di tengah tengah kota Bululawang, tepatnya sebelah utara stadion Bululawang.</p>
                        <p class="mb-4">SMP NU Bululawang berdiri di saat Bangsa Indonesia baru merasakan kemerdekaan yang belum genap 20 tahun, yaitu pada tanggal 01 Agustus 1963.</p>
                        <p>Berdirinya SMP NU Bululawang di latar belakangi karena banyak warga Nahdiyin yang putra putrinya tidak mau di pondokkan, sehingga tokoh masyarakat setempat pada waktu itu mempunyai gagasan mendirikan sekolah umum. </p>
                        <p>Dengan latar belakang tersebut SMP NU Bululawang di dirikan untuk mewadahi putra putri warga nahdiyin agar sekolah di SMP NU Bululawang. </p>
                        <p>Adapun kurikulum SMP NU Bululawang menggabungkan antara kurikulum Nasional dan kurikulum Pondok Pesantren, dengan tujuan agar supaya lulusan lulusan SMP NU Bululawang mampu bersaing dan juga mempunyai akhlaq yang baik seperti santri (sopan santun)</p>
                        <p>Selain itu banyak tokoh masyarakat yang juga ikut membantu mendirikan sekolah, diantaranya adalah Djazuli Bahrudin, Madani, Abdul Manan Ibrohim, Yasin Ibrohim, Muhammad, Kholiq Azis, H.Baidowi, Masykur, H.Kamrun, Bp. Pramu, Abdul Azis, Mahmud, Bapak Syafiudin, Bapak Syaruji.</p>
                    </div>
                </div>
            </section>
        
            <section class="mb-5">
                <h1 class="mb-5 text-center navbar-custom" style="color: #00712d;">Daftar Kepala Sekolah</h1>
                
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
                    <?php if($kepsekResult && $kepsekResult->num_rows > 0): ?>
                        <?php while($kepala = $kepsekResult->fetch_assoc()): ?>
                            <div class="col">
                                <div class="h-100 bg-light rounded p-3 founder-card">
                                    <div class="text-center">
                                        <img src="images/<?php echo htmlspecialchars($kepala['image']); ?>" 
                                             class="img-fluid rounded mx-auto d-block founder-image" 
                                             alt="Kepala Sekolah ke-<?php echo htmlspecialchars($kepala['nomor_urut']); ?>">
                                    </div>
                                    <div class="text-center mt-3">
                                        <p class="mb-0" style="color: #00712d;">
                                            <b><?php echo htmlspecialchars($kepala['nama']); ?></b>
                                        </p>
                                        <p class="mb-0" style="color: #00712d;">
                                            <b>Kepala Sekolah ke-<?php echo htmlspecialchars($kepala['nomor_urut']); ?></b>
                                        </p>
                                        <p class="mb-0" style="color: #00712d;">
                                            <small><?php echo htmlspecialchars($kepala['periode']); ?></small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <p>Belum ada data kepala sekolah.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
        </section>