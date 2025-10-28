<?php
session_start();
include("../config/database.php");

// ✅ Cek login admin
if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}

// ✅ Ambil data ringkasan dari database
$total_faskes = $conn->query("SELECT COUNT(*) AS total FROM fasilitas_kesehatan")->fetch_assoc()['total'] ?? 0;
$total_dokter = $conn->query("SELECT COUNT(*) AS total FROM dokter")->fetch_assoc()['total'] ?? 0;
$total_rs = $conn->query("SELECT COUNT(*) AS total FROM fasilitas_kesehatan WHERE jenis='Rumah Sakit'")->fetch_assoc()['total'] ?? 0;
$total_puskesmas = $conn->query("SELECT COUNT(*) AS total FROM fasilitas_kesehatan WHERE jenis='Puskesmas'")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin | GIS Faskes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background-color: #f8f9fa; margin: 0; }

    /* Sidebar */
    .sidebar {
      height: 100vh;
      background-color: #0d6efd;
      color: white;
      padding-top: 20px;
      position: fixed;
      left: 0;
      width: 250px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .sidebar .logo {
      text-align: center;
      margin-bottom: 10px;
    }

    .sidebar .logo img {
      width: 80px;
      height: auto;
      margin-bottom: 5px;
    }

    .sidebar h5 {
      font-size: 17px;
      font-weight: bold;
      margin-bottom: 25px;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      margin: 5px 15px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: rgba(255, 255, 255, 0.2);
    }

    /* Konten utama */
    .content {
      margin-left: 260px;
      padding: 30px;
    }

    .card {
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .card h4 {
      font-size: 18px;
    }

    .sidebar-footer {
      padding: 15px;
      border-top: 1px solid rgba(255,255,255,0.2);
      text-align: center;
      font-size: 13px;
      color: #dce3f0;
    }

    /* Responsif */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .content {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>
  <!-- ✅ Sidebar -->
  <div class="sidebar">
    <div>
      <div class="logo">
        <img src="../assets/img/logo_aceh.png" alt="Logo Dinas Kesehatan">
        <h5>GIS Faskes Admin</h5>
      </div>

      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
      <a href="admin_faskes.php"><i class="bi bi-hospital me-2"></i> Kelola Faskes</a>
      <a href="admin_dokter.php"><i class="bi bi-person-badge me-2"></i> Kelola Dokter</a>
      <a href="statistik.php"><i class="bi bi-bar-chart-line me-2"></i> Statistik</a>
    </div>

    <div class="sidebar-footer">
      <a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="d-block text-white mb-2">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
      </a>
      <small>&copy; 2025 Dinas Kesehatan Banda Aceh</small>
    </div>
  </div>

  <!-- ✅ Konten Utama -->
  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-primary"><i class="bi bi-speedometer2 me-2"></i> Dashboard Admin</h2>
      <span class="text-muted">Selamat datang, <b><?= htmlspecialchars($_SESSION['admin']); ?></b></span>
    </div>

    <!-- ✅ Statistik Ringkas -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card text-bg-primary text-center p-3">
          <div class="card-body">
            <i class="bi bi-hospital fs-1"></i>
            <h4 class="mt-2">Total Faskes</h4>
            <h3><?= $total_faskes; ?></h3>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-bg-success text-center p-3">
          <div class="card-body">
            <i class="bi bi-person-badge fs-1"></i>
            <h4 class="mt-2">Total Dokter</h4>
            <h3><?= $total_dokter; ?></h3>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-bg-danger text-center p-3">
          <div class="card-body">
            <i class="bi bi-hospital-fill fs-1"></i>
            <h4 class="mt-2">Rumah Sakit</h4>
            <h3><?= $total_rs; ?></h3>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-bg-warning text-center p-3">
          <div class="card-body">
            <i class="bi bi-house-heart fs-1"></i>
            <h4 class="mt-2">Puskesmas</h4>
            <h3><?= $total_puskesmas; ?></h3>
          </div>
        </div>
      </div>
    </div>

    <!-- ✅ Info Sistem -->
    <div class="mt-5">
      <div class="card p-4">
        <h4 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i> Informasi Sistem</h4>
        <p>
          Sistem Informasi Geografis (SIG) ini digunakan untuk mengelola dan menampilkan data
          <strong>Fasilitas Kesehatan</strong> seperti Rumah Sakit, Puskesmas, dan Klinik di Kota Banda Aceh.
          Admin dapat menambah, memperbarui, dan menghapus data fasilitas serta data dokter yang tersedia.
        </p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
