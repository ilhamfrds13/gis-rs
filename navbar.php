<?php
session_start();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">GIS Faskes</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">🏠 Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="info.php">ℹ️ Info</a></li>
        <li class="nav-item"><a class="nav-link" href="puskesmas.php">🏥 Puskesmas</a></li>
        <li class="nav-item"><a class="nav-link" href="rumahsakit.php">🏨 Rumah Sakit</a></li>
        <li class="nav-item"><a class="nav-link" href="info_dokter.php">👨‍⚕️ Info Dokter</a></li>
        <li class="nav-item"><a class="nav-link" href="statistik.php">📊 Statistik</a></li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['admin'])): ?>
          <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">⚙️ Dashboard Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="admin/logout.php" onclick="return confirm('Yakin ingin keluar?')">🚪 Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="admin/login.php">🔑 Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
