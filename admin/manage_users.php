<?php
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
// Include file koneksi database
include 'db_connection.php';

// Ambil data pengguna dari database
$query = "SELECT * FROM user";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        table,
        th,
        td {
            border: none;
        }

        th,
        td {
            padding: 16px;
            text-align: left;
        }

        th {
            background-color: #00712d;
            color: #fff;
            font-weight: 600;
        }

        td {
            border-bottom: 1px solid #f4f4f4;
        }

        .btn {
            padding: 10px 20px;
            margin: 5px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            transition: filter 0.3s ease-in-out;
            display: inline-block;
        }

        .btn-add {
            background-color: #00712d;
            margin-left: 1px;
            margin-bottom: 20px;
        }

        .btn-edit {
            background-color: #f39c12;
        }

        .btn-delete {
            background-color: #e74c3c;
        }

        .btn-approve {
            background-color: #2ecc71;
        }

        .btn-reject {
            background-color: #e74c3c;
        }

        .btn:hover {
            filter: brightness(0.85);
            transition: filter 0.3s ease-in-out;
            color: white;
            /* Pastikan teks tetap putih saat hover */
        }

        /* Hover efek untuk tombol spesifik */
        .btn-add:hover {
            background-color: #005922;
            /* Lebih gelap dari hijau utama */
            color: white;
        }

        .btn-edit:hover {
            background-color: #d68910;
            /* Lebih gelap dari oranye */
            color: white;
        }

        .btn-delete:hover,
        .btn-reject:hover {
            background-color: #c0392b;
            /* Lebih gelap dari merah */
            color: white;
        }

        .btn-approve:hover {
            background-color: #27ae60;
            /* Lebih gelap dari hijau muda */
            color: white;
        }

        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }

            th,
            td {
                padding: 12px;
            }

            .btn {
                padding: 8px 16px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="welcome-text">
                    <h3>Manage Users</h3>
                </div>
            </div>

            <!-- Dashboard Content -->
            <a href="index.php?page=adduser" class="btn btn-add">Tambah Pengguna</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Posisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        $no = 1;
                        while ($user = $result->fetch_assoc()) {
                            echo "<tr>
                        <td>{$no}</td>
                        <td>{$user['first_name']} {$user['last_name']}</td>
                        <td>{$user['email']}</td>
                        <td>{$user['username']}</td>
                        <td>{$user['position']}</td>
                        <td>" . ($user['is_approved'] ? 'Aktif' : 'Tidak Aktif') . "</td>
                        <td>";

                            // Jika akun belum disetujui, tampilkan tombol approve dan reject
                            if (!$user['is_approved']) {
                                echo "<a href='approve_user.php?id={$user['id']}' class='btn btn-approve' onclick='return confirm(\"Apakah Anda yakin ingin menyetujui akun ini?\")'>Approve</a> 
                              <a href='reject_user.php?id={$user['id']}' class='btn btn-reject' onclick='return confirm(\"Apakah Anda yakin ingin menolak akun ini?\")'>Reject</a> ";
                            } else {
                                // Jika sudah disetujui, tampilkan tombol edit dan delete
                                echo "<a href='index.php?page=edituser&id={$user['id']}' class='btn btn-edit'>Edit</a>
                              <a href='delete_user.php?id={$user['id']}' class='btn btn-delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus pengguna ini?\")'>Hapus</a>";
                            }

                            echo "</td>
                    </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='7'>Tidak ada data pengguna.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

        </div>
    </div>
</body>

</html>