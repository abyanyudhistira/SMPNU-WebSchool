<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Terkirim</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .success-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background-color: #4CAF50;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
        }

        .success-icon::before {
            content: '✓';
            font-size: 40px;
            color: white;
        }

        h2 {
            color: #333;
            margin-bottom: 15px;
        }

        .message {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: left;
        }

        .details p {
            margin-bottom: 10px;
            color: #555;
        }

        .details p:last-child {
            margin-bottom: 0;
        }

        .back-button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #45a049;
        }

        @media (max-width: 480px) {
            .success-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon"></div>
        <h2>Pesan Berhasil Terkirim!</h2>
        <p class="message">Terima kasih telah menghubungi kami. Kami akan segera merespon pesan Anda.</p>
        
        <div class="details">
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Pesan:</strong> <?php echo htmlspecialchars($pesan); ?></p>
        </div>

        <a href="index.php" class="back-button">Kembali ke Beranda</a>
    </div>
</body>
</html>