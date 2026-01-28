<style>
    .contact-title {
        text-align: center;
        color: #0d8042;
        border: 2px #0d8042;
        display: inline-block;
        padding: 8px 30px;
        margin-bottom: 40px;
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background-color: #0d8042;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }

    .contact-icon i {
        color: white;
        font-size: 24px;
    }

    .contact-card {
        background-color: #f5f5f5;
        padding: 20px;
        text-align: center;
        margin-bottom: 20px;
        border-radius: 8px;
        min-height: 120px;
    }

    .social-card {
        background-color: #f5f5f5;
        padding: 20px;
        text-align: center;
        margin-bottom: 20px;
        border-radius: 8px;
    }

    .contact-info {
        color: #333;
        font-size: 14px;
    }

    .contain {
        max-width: 1000px;
        margin: 40px auto;
    }

    .map-title {
        text-align: center;
        color: #0d8042;
        border: 2px #0d8042;
        display: inline-block;
        padding: 8px 30px;
        margin-bottom: 40px;
    }

    .map-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
    }

    .map-frame {
        width: 100%;
        height: 450px;
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .cs-container {
        background-color: #2e8b57;
        border-radius: 15px;
        padding: 40px 20px;
        max-width: 800px;
        margin: 40px auto;
    }

    .cs-title {
        color: white;
        text-align: center;
        font-size: 28px;
        margin-bottom: 30px;
    }

    .form-container {
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        margin: 0 auto;
    }

    .form-label {
        color: #333;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        padding: 10px 15px;
    }

    .form-control:focus {
        border-color: #2e8b57;
        box-shadow: none;
    }

    textarea.form-control {
        min-height: 120px;
    }

    .text-end {
        text-align: right;
    }

    .btn-kirim {
        background-color: #2e8b57;
        color: white;
        padding: 8px 25px;
        border-radius: 5px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-kirim:hover {
        background-color: #246b44;
        color: white;
    }

    .arrow-icon {
        display: inline-block;
        width: 0;
        height: 0;
        border-left: 8px solid white;
        border-top: 6px solid transparent;
        border-bottom: 6px solid transparent;
    }
</style>

<!-- Contact Information -->
<section class="py-5">
    <div class="contain">
        <div class="text-center mb-5">
            <h2 class="contact-title navbar-custom">Kontak Kami</h2>
        </div>

        <div class="row mb-5">
            <!-- Address -->
            <div class="col-md-3">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-info">
                        Jl. Raya Bululawang no.22 Kec. Bululawang, Kab. Malang, Jawa Timur, 65171
                    </div>
                </div>
            </div>

            <!-- Phone -->
            <div class="col-md-3">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-info">
                        (0341) 833088 <br> <br> <br>
                    </div>
                </div>
            </div>

            <!-- WhatsApp -->
            <div class="col-md-3">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="contact-info">
                        0813-3550-0063 <br> <br> <br>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="col-md-3">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-info">
                        smpnubu@gmail.com <br> <br> <br>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Section -->
        <div class="row">
            <!-- Facebook -->
            <div class="col-md-4">
                <div class="social-card">
                    <div class="contact-icon">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <div class="contact-info">
                        Smpnu Bululawang <br> <br> <br>
                    </div>
                </div>
            </div>

            <!-- YouTube -->
            <div class="col-md-4">
                <div class="social-card">
                    <div class="contact-icon">
                        <i class="fab fa-youtube"></i>
                    </div>
                    <div class="contact-info">
                        @nubululawang45 <br> <br> <br>
                    </div>
                </div>
            </div>

            <!-- Instagram -->
            <div class="col-md-4">
                <div class="social-card">
                    <div class="contact-icon">
                        <i class="fab fa-instagram"></i>
                    </div>
                    <div class="contact-info">
                        @smpnubululawang <br> <br> <br>
                    </div>
                </div>
            </div>
            <!-- Map Section -->
            <div class="text-center mb-5 mt-5">
                <h2 class="map-title navbar-custom">Map Sekolah</h2>
            </div>

            <div class="map-container">
                <iframe class="map-frame"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3950.2659927228306!2d112.6413692!3d-8.0743305!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd627d2e91a35af%3A0x58c15152d562ad93!2sSMP%20NU%20BULULAWANG%20KAB.%20MALANG!5e0!3m2!1sid!2sid!4v1719557903730!5m2!1sid!2sid"
                    allowfullscreen="" loading="lazy">
                </iframe>
            </div>
            <div class="cs-container">
                <h2 class="cs-title">Customer Service</h2>

                <div class="form-container">
                    <form method="post" action="submit.php">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    placeholder="Masukkan Nama">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Masukkan Email">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control" id="pesan" name="pesan" placeholder="Tulis Pesan"></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn-kirim">
                                Kirim
                                <span class="arrow-icon"></span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>