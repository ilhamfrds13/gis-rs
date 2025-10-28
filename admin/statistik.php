<?php
session_start();
include("../config/database.php");

// Cek login admin
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// Ambil data jumlah fasilitas kesehatan berdasarkan jenis
$faskes_data = [];
$result_faskes = $conn->query("SELECT jenis, COUNT(*) AS total FROM fasilitas_kesehatan GROUP BY jenis");
while ($row = $result_faskes->fetch_assoc()) {
  $faskes_data[$row['jenis']] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Statistik | GIS Faskes Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      margin-bottom: 25px;
      background: #fff;
    }
    .chart-container {
      position: relative;
      height: 400px;
      width: 100%;
      padding: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h3 class="fw-bold text-primary text-center mb-4">📊 Statistik Fasilitas Kesehatan</h3>

    <!-- Grafik -->
    <div class="card">
      <div class="chart-container">
        <canvas id="chartFaskes"></canvas>
      </div>
    </div>

    <!-- Ringkasan tabel -->
    <div class="card p-3">
      <h5 class="text-secondary mb-3">📋 Ringkasan Data Fasilitas</h5>
      <table class="table table-bordered text-center">
        <thead class="table-primary">
          <tr>
            <th>Jenis Fasilitas</th>
            <th>Jumlah</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($faskes_data as $jenis => $jumlah): ?>
            <tr>
              <td><?= htmlspecialchars($jenis) ?></td>
              <td><?= $jumlah ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="text-center">
        <a href="dashboard.php" class="btn btn-secondary">⬅️ Kembali ke Dashboard</a>
      </div>
    </div>
  </div>

  <script>
    const labels = <?= json_encode(array_keys($faskes_data)) ?>;
    const data = <?= json_encode(array_values($faskes_data)) ?>;

    new Chart(document.getElementById('chartFaskes'), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Jumlah Fasilitas Kesehatan',
          data: data,
          backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545'],
          borderColor: '#fff',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 }
          }
        },
        plugins: {
          legend: { display: false },
          title: {
            display: true,
            text: 'Jumlah Fasilitas per Jenis',
            font: { size: 16 }
          }
        }
      }
    });
  </script>
</body>
</html>
