<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../admin/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Fasilitas Kesehatan | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f6f9; font-family: Arial, sans-serif; }
    .container { margin-top: 30px; max-width: 700px; }
    .navbar-brand { font-weight: bold; }
  </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="../index.php">GIS Faskes</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="../index.php">🏠 Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="../info.php">ℹ️ Info</a></li>
        <li class="nav-item"><a class="nav-link" href="../info_dokter.php">👨‍⚕️ Info Dokter</a></li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="admin_faskes.php">⚙️ Kelola Faskes</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin keluar?')">🚪 Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Form Tambah -->
<div class="container">
  <h3 class="fw-bold text-center mb-4">➕ Tambah Fasilitas Kesehatan</h3>

  <form action="proses_tambah_faskes.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Nama Fasilitas</label>
      <input type="text" name="nama_faskes" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jenis Fasilitas</label>
      <select name="jenis" class="form-control" required>
        <option value="Rumah Sakit">Rumah Sakit</option>
        <option value="Puskesmas">Puskesmas</option>
        <option value="Klinik">Klinik</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Fasilitas Tersedia</label>
      <textarea name="fasilitas_tersedia" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" required></textarea>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Latitude</label>
        <input type="text" name="latitude" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Longitude</label>
        <input type="text" name="longitude" class="form-control" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Kapasitas</label>
      <input type="number" name="kapasitas" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Foto</label>
      <input type="file" name="foto" class="form-control" accept="image/*" required>
    </div>

    <div class="d-flex justify-content-between">
      <a href="admin_faskes.php" class="btn btn-secondary">⬅️ Kembali</a>
      <button type="submit" class="btn btn-primary">💾 Simpan</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
