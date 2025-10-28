<?php
include("config/database.php");
session_start();

// Ambil semua fasilitas kesehatan untuk dropdown filter
$faskesQuery = "SELECT id, nama_faskes FROM fasilitas_kesehatan ORDER BY nama_faskes";
$faskesResult = $conn->query($faskesQuery);

// Tangkap filter pencarian
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$faskesFilter = isset($_GET['faskes']) ? intval($_GET['faskes']) : 0;

// Query data dokter sesuai filter
$sql = "SELECT d.id, d.nama_dokter, d.spesialis, d.jam_praktek, f.nama_faskes 
        FROM dokter AS d 
        JOIN fasilitas_kesehatan AS f ON d.id_faskes = f.id
        WHERE 1";

if ($keyword !== '') {
    $sql .= " AND (d.nama_dokter LIKE '%$keyword%' OR d.spesialis LIKE '%$keyword%')";
}

if ($faskesFilter > 0) {
    $sql .= " AND d.id_faskes = $faskesFilter";
}

$sql .= " ORDER BY f.nama_faskes, d.nama_dokter";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Info Dokter | GIS Faskes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
    }

    .navbar {
      background-color: #007bff;
    }
    .navbar a {
      color: white !important;
    }

    .content {
      padding: 40px 80px;
    }

    .doctor-card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 15px 20px;
      margin-bottom: 15px;
      transition: 0.3s;
    }
    .doctor-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    h3 {
      color: #007bff;
      font-weight: bold;
    }

    .filter-box {
      background: #fff;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    footer {
      text-align: center;
      padding: 10px;
      margin-top: 40px;
      color: #666;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="index.php">🩺 GIS Faskes Banda Aceh</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="index.php" class="nav-link">🏠 Beranda</a></li>
          <li class="nav-item"><a href="info.php" class="nav-link">ℹ️ Info</a></li>
          <li class="nav-item"><a href="rumahsakit.php" class="nav-link">🏥 Rumah Sakit</a></li>
          <li class="nav-item"><a href="info_dokter.php" class="nav-link active">👨‍⚕️ Info Dokter</a></li>
          <?php if (isset($_SESSION['admin'])): ?>
            <li class="nav-item"><a href="admin/dashboard.php" class="nav-link">⚙️ Admin</a></li>
            <li class="nav-item"><a href="admin/logout.php" class="nav-link">🚪 Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a href="login.php" class="nav-link">🔑 Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Konten -->
  <div class="content">
    <div class="container">
      <h2 class="mb-4">Daftar Dokter yang Tersedia</h2>
      <p>Informasi dokter berdasarkan data dari rumah sakit dan puskesmas di Banda Aceh.</p>

      <!-- Filter -->
      <div class="filter-box">
        <form method="GET" class="row g-3">
          <div class="col-md-5">
            <input type="text" name="keyword" class="form-control" placeholder="Cari dokter atau spesialis..." value="<?= htmlspecialchars($keyword) ?>">
          </div>
          <div class="col-md-4">
            <select name="faskes" class="form-select">
              <option value="0">Semua Fasilitas Kesehatan</option>
              <?php
              if ($faskesResult && $faskesResult->num_rows > 0) {
                  while ($f = $faskesResult->fetch_assoc()) {
                      $selected = ($faskesFilter == $f['id']) ? 'selected' : '';
                      echo "<option value='{$f['id']}' $selected>{$f['nama_faskes']}</option>";
                  }
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">🔍 Cari</button>
          </div>
        </form>
      </div>

      <!-- Daftar Dokter -->
      <?php
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<div class='doctor-card'>
                      <h3>👨‍⚕️ " . htmlspecialchars($row['nama_dokter']) . "</h3>
                      <p><strong>Rumah Sakit:</strong> " . htmlspecialchars($row['nama_faskes']) . "</p>
                      <p><strong>Spesialis:</strong> " . htmlspecialchars($row['spesialis']) . "</p>
                      <p><strong>Jadwal:</strong> " . htmlspecialchars($row['jam_praktek']) . "</p>
                    </div>";
          }
      } else {
          echo "<p class='text-center text-muted'>⚠️ Tidak ada data dokter ditemukan untuk filter yang dipilih.</p>";
      }
      ?>
    </div>

    <footer>
      © <?= date('Y') ?> Dinas Kesehatan Banda Aceh — Sistem Informasi Geografis Fasilitas Kesehatan
    </footer>
  </div>
</body>
</html>
