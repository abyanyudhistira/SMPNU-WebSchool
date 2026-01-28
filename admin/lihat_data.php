<?php
include 'db_connection.php';

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
$query = "SELECT * FROM report ORDER BY tanggal_submit DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
      
.btn {
  display: inline-block;
  padding: 0.5rem 1rem;
  background-color: #00712d;
  color: #fff;
  text-decoration: none;
  border-radius: 4px;
  transition: background-color 0.3s;
}

.btn:hover {
background-color: #00bf4c;
}

/* Table Styles */
.table {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  width: 100%;
  height: 100%;
  border-collapse: collapse;
}

.table thead th {
  background-color: #00712d;
  color: #fff;
  font-weight: 600;
  padding: 1rem;
  text-align: left;
}

.table tbody td {
  padding: 1rem;
  vertical-align: middle;
  border-bottom: 1px solid #f1f1f1;
}

.table tbody tr:nth-child(even) {
  background-color: #f5f5f5;
}

.table tbody tr:hover {
  background-color: #e9ecef;
}

/* Responsive Styles */
@media (max-width: 767px) {
  .container {
    padding: 1rem;
  }

  .header {
    flex-direction: column;
    align-items: flex-start;
    margin-bottom: 1rem;
  }

  .btn {
    margin-top: 1rem;
  }

  .table thead {
    display: none;
  }

  .table tbody td {
    display: block;
    text-align: right;
    padding: 0.5rem 1rem;
  }

  .table tbody td:before {
    content: attr(data-label);
    float: left;
    font-weight: bold;
  }
}
    </style>
    <link rel="stylesheet" href="styledb.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container">

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="welcome-text">
                <h3>Data Customer Service</h3>
                </div>
            </div>

            <div class="container">
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Pesan</th>
        <th>Tanggal Kirim</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td data-label='ID'>" . $row['id'] . "</td>";
          echo "<td data-label='Nama'>" . $row['nama'] . "</td>";
          echo "<td data-label='Email'>" . $row['email'] . "</td>";
          echo "<td data-label='Pesan'>" . $row['pesan'] . "</td>";
          echo "<td data-label='Tanggal Kirim'>" . $row['tanggal_submit'] . "</td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='5' class='text-center'>Tidak ada data ditemukan</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

            </div>
        </div>
    </div>
</body>

</html>