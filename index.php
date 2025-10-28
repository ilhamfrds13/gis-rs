<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GIS Faskes Banda Aceh</title>

  <!-- ✅ CSS Leaflet -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
      height: 100vh;
    }

    /* === Navbar === */
    .navbar {
      background: #007bff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
      color: #fff;
    }

    .navbar-left {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .navbar img {
      height: 36px;
      width: auto;
    }

    .navbar h1 {
      font-size: 17px;
      margin: 0;
      font-weight: 600;
    }

    .nav-links {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }

    .nav-links a {
      color: #fff;
      text-decoration: none;
      font-size: 15px;
      padding: 6px 10px;
      border-radius: 4px;
      transition: 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
      background: rgba(255, 255, 255, 0.2);
    }

    /* === Layout === */
    .container {
      flex: 1;
      display: flex;
      min-height: 0;
    }

    /* === Sidebar kiri === */
    .sidebar-left {
      width: 200px;
      background: #2c3e50;
      color: #fff;
      padding: 15px;
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }

    .sidebar-left h3 {
      margin-top: 0;
      font-size: 18px;
      text-align: center;
      margin-bottom: 20px;
    }

    .sidebar-left a {
      display: block;
      color: #fff;
      text-decoration: none;
      padding: 10px;
      margin-bottom: 10px;
      background: #34495e;
      border-radius: 5px;
      transition: 0.3s;
    }

    .sidebar-left a:hover {
      background: #1abc9c;
    }

    /* === Peta === */
    #map {
      flex: 1;
      min-height: 100%;
      z-index: 1;
    }

    /* === Sidebar kanan === */
    .sidebar-right {
      width: 300px;
      background: #f9f9f9;
      border-left: 1px solid #ccc;
      padding: 15px;
      overflow-y: auto;
      flex-shrink: 0;
    }

    #summary-container {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 10px;
      margin-bottom: 15px;
    }

    .summary-item {
      margin: 8px 0;
      font-size: 14px;
    }

    .color-box {
      display: inline-block;
      width: 14px;
      height: 14px;
      margin-right: 6px;
      border-radius: 3px;
    }

    .hospital { background: #e74c3c; }
    .clinic { background: #f39c12; }
    .puskesmas { background: #27ae60; }

    #faskes-list .faskes-item {
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 10px;
      margin-bottom: 15px;
      background: #fff;
    }

    #faskes-list .faskes-item h3 {
      margin: 0 0 5px 0;
      font-size: 16px;
    }

    #faskes-list .faskes-item p {
      margin: 3px 0;
      font-size: 14px;
    }

    #find-nearest-btn {
      display: block;
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      background: #28a745;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }

    #find-nearest-btn:hover {
      background: #218838;
    }

    /* Responsif */
    @media (max-width: 992px) {
      .sidebar-left { display: none; }
      .sidebar-right { display: none; }
      .navbar h1 { font-size: 14px; }
    }
  </style>
</head>

<body>
  <!-- ✅ Navbar -->
  <div class="navbar">
    <div class="navbar-left">
      <img src="assets/img/logo_aceh.png" alt="Logo Dinas Kesehatan">
      <h1>Sistem Informasi Geografis Fasilitas Kesehatan Kota Banda Aceh</h1>
    </div>
    <div class="nav-links">
      <a href="index.php" class="active">🏠 Beranda</a>
      <a href="info.php">ℹ️ Info</a>
      <a href="rumahsakit.php">🏥 Rumah Sakit</a>
      <a href="info_dokter.php">👨‍⚕️ Info Dokter</a>

      <?php if (isset($_SESSION['admin'])): ?>
        <a href="admin/dashboard.php">⚙️ Dashboard</a>
        <a href="admin/logout.php" onclick="return confirm('Yakin ingin keluar?')">🚪 Logout</a>
      <?php else: ?>
        <a href="admin/login.php">🔑 Login</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- ✅ Layout Utama -->
  <div class="container">
    <!-- Sidebar kiri -->
    <div class="sidebar-left">
      <h3>Menu</h3>
      <a href="index.php">📊 Dashboard</a>
      <a href="rumahsakit.php">🏥 Rumah Sakit</a>
      <a href="info_dokter.php">👨‍⚕️ Info Dokter</a>
      <?php if (isset($_SESSION['admin'])): ?>
        <a href="admin/dashboard.php">⚙️ Dashboard Admin</a>
        <a href="admin/logout.php" onclick="return confirm('Yakin ingin keluar?')">🚪 Logout</a>
      <?php else: ?>
        <a href="admin/login.php">🔑 Login</a>
      <?php endif; ?>
    </div>

    <!-- Peta -->
    <div id="map"></div>

    <!-- Sidebar kanan -->
    <div class="sidebar-right">
      <div id="summary-container">
        <h2>Rangkuman Data</h2>
        <div class="summary-item">
          <span class="color-box hospital"></span> Rumah Sakit: <strong id="total-rs">0</strong>
        </div>
        <div class="summary-item">
          <span class="color-box clinic"></span> Klinik: <strong id="total-klinik">0</strong>
        </div>
        <div class="summary-item">
          <span class="color-box puskesmas"></span> Puskesmas: <strong id="total-puskesmas">0</strong>
        </div>
      </div>

      <h2>Fasilitas Kesehatan</h2>
      <button id="find-nearest-btn">Temukan Lokasi Saya & Cari Terdekat</button>
      <div id="faskes-list">
        <p>Data fasilitas kesehatan akan muncul di sini.</p>
      </div>
    </div>
  </div>

  <!-- ✅ Script -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.min.js"></script>
  <script src="assets/js/map.js"></script>
</body>
</html>
