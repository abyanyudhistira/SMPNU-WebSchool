<?php
include 'db_connection.php';

$id = $_GET['id'];
$kepsek = $conn->query("SELECT * FROM kepala_sekolah WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $nomor_urut = $_POST['nomor_urut'];
    $periode = $_POST['periode'];
    
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../images/" . basename($image);
        
        $old_image = "../images/" . $kepsek['image'];
        if (file_exists($old_image)) {
            unlink($old_image);
        }
        
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $query = "UPDATE kepala_sekolah SET 
        nama='$nama', 
        nomor_urut='$nomor_urut', 
         periode='$periode', 
                  image='$image' 
                  WHERE id=$id";
    } else {
        $query = "UPDATE kepala_sekolah SET 
                  nama='$nama', 
                  nomor_urut='$nomor_urut', 
                  periode='$periode' 
                  WHERE id=$id";
    }
    
    if ($conn->query($query)) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href = 'index.php?page=sejarah';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui data!');
                window.location.href = 'index.php?page=sejarah';
              </script>";
    }
}
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kepala Sekolah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .preview-image {
            max-width: 200px;
            margin: 10px 0;
            border-radius: 4px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .update-btn {
            background: #00721D;
        }

        .back-btn {
            background: #6c757d;
            margin-right: 10px;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Kepala Sekolah</h2>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Kepala Sekolah</label>
                <input type="text" name="nama" value="<?php echo $kepsek['nama']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Nomor Urut</label>
                <input type="number" name="nomor_urut" value="<?php echo $kepsek['nomor_urut']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Periode</label>
                <input type="text" name="periode" value="<?php echo $kepsek['periode']; ?>" placeholder="Contoh: 2020-2024">
            </div>
            
            <div class="form-group">
                <label>Foto Saat Ini</label>
                <br>
                <img src="../images/<?php echo $kepsek['image']; ?>" class="preview-image">
                <br>
                <label>Upload Foto Baru (Kosongkan jika tidak ingin mengubah)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            
            <a href="index.php?page=sejarah" class="btn back-btn">Kembali</a>
            <button type="submit" name="update" class="btn update-btn">Update</button>
        </form>
    </div>
</body>
