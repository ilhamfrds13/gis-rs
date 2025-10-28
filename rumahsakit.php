<?php
session_start();
include("config/database.php");

// Ambil filter dari form
$kecamatan = isset($_GET['kecamatan']) ? trim($_GET['kecamatan']) : '';
$jenis     = isset($_GET['jenis']) ? trim($_GET['jenis']) : '';
$cari      = isset($_GET['cari']) ? trim($_GET['cari']) : '';

// Ambil daftar kecamatan unik untuk dropdown
$list_kecamatan = $conn->query("
    SELECT DISTINCT kecamatan 
    FROM fasilitas_kesehatan 
    WHERE kecamatan IS NOT NULL AND kecamatan <> '' 
    ORDER BY kecamatan ASC
");

// Query utama
$query = "SELECT * FROM fasilitas_kesehatan WHERE 1=1";

if (!empty($kecamatan)) {
    $query .= " AND kecamatan = '" . $conn->real_escape_string($kecamatan) . "'";
}

if (!empty($jenis)) {
    $query .= " AND jenis = '" . $conn->real_escape_string($jenis) . "'";
}

if (!empty($cari)) {
    $cari = $conn->real_escape_string($cari);
    $query .= " AND (nama_faskes LIKE '%$cari%' OR alamat LIKE '%$cari%')";
}

$query .= " ORDER BY kecamatan ASC, jenis ASC, nama_faskes ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Fasilitas Kesehatan | GIS Faskes Banda Aceh</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <style>
    body { background: #f8f9fa; font-family: Arial, sans-serif; }
    .navbar { background: #007bff; }
    .navbar-brand, .navbar-nav a { color: white !important; }
    .container { margin-top: 40px; }
    h2 { color: #007bff; font-weight: bold; }
    table th { background: #007bff; color: white; text-align: center; }
    table td { vertical-align: middle; }
    img { border-radius: 6px; }
    .filter-box {
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 20px;
      margin-bottom: 20px;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="index.php">
        <img src="assets/img/logo-dinkes.png" height="40" class="me-2">
        GIS Faskes Banda Aceh
      </a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="index.php" class="nav-link">🏠 Beranda</a></li>
          <li class="nav-item"><a href="info.php" class="nav-link">ℹ️ Info</a></li>
          <li class="nav-item"><a href="rumahsakit.php" class="nav-link active">🏥 Fasilitas</a></li>
          <li class="nav-item"><a href="info_dokter.php" class="nav-link">👨‍⚕️ Info Dokter</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Konten -->
  <div class="container">
    <h2 class="text-center mb-4">Daftar Fasilitas Kesehatan Kota Banda Aceh</h2>

    <!-- Filter -->
    <div class="filter-box">
      <form method="get" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Kecamatan</label>
          <select name="kecamatan" id="select-kecamatan" class="form-select">
            <option value="">-- Semua Kecamatan --</option>
            <?php 
            if ($list_kecamatan && $list_kecamatan->num_rows > 0) {
                while($row = $list_kecamatan->fetch_assoc()) {
                    $selected = ($kecamatan == $row['kecamatan']) ? 'selected' : '';
                    echo "<option value='{$row['kecamatan']}' $selected>{$row['kecamatan']}</option>";
                }
            }
            ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Jenis Fasilitas</label>
          <select name="jenis" class="form-select">
            <option value="">-- Semua Jenis --</option>
            <option value="Rumah Sakit" <?= ($jenis=="Rumah Sakit")?"selected":"" ?>>Rumah Sakit</option>
            <option value="Puskesmas" <?= ($jenis=="Puskesmas")?"selected":"" ?>>Puskesmas</option>
            <option value="Klinik" <?= ($jenis=="Klinik")?"selected":"" ?>>Klinik</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Cari Nama / Alamat</label>
          <input type="text" name="cari" class="form-control" placeholder="Ketik nama atau alamat..." value="<?= htmlspecialchars($cari) ?>">
        </div>

        <div class="col-md-2 d-flex align-items-end">
          <button type="submit" class="btn btn-primary w-100 me-2">Cari</button>
        </div>
      </form>
    </div>

    <!-- Tabel -->
    <div class="card shadow">
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Kecamatan</th>
              <th>Jenis</th>
              <th>Nama Faskes</th>
              <th>Fasilitas Tersedia</th>
              <th>Alamat</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            if ($result && $result->num_rows > 0):
              $no = 1;
              while ($row = $result->fetch_assoc()):
                $foto = !empty($row['foto']) ? "uploads/".$row['foto'] : "assets/img/no-image.png";
            ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><img src="<?= $foto ?>" width="80"></td>
                <td><?= htmlspecialchars($row['kecamatan']) ?></td>
                <td><?= htmlspecialchars($row['jenis']) ?></td>
                <td><?= htmlspecialchars($row['nama_faskes']) ?></td>
                <td><?= htmlspecialchars($row['fasilitas_tersedia']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td class="text-center">
                  <a href="detail_faskes.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">🔍 Lihat</a>
                </td>
              </tr>
            <?php endwhile; else: ?>
              <tr><td colspan="8" class="text-center text-muted">Tidak ada data ditemukan</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Script -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#select-kecamatan').select2({
        placeholder: "-- Pilih atau ketik kecamatan --",
        allowClear: true,
        width: '100%'
      });
    });
  </script>
</body>
</html>
