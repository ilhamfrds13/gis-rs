<?php
$koneksi = new mysqli("localhost", "root", "", "db_gis");

// Ambil filter dari form
$kecamatan = isset($_GET['kecamatan']) ? $_GET['kecamatan'] : '';
$jenis     = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$cari      = isset($_GET['cari']) ? $_GET['cari'] : '';

$query = "SELECT * FROM fasilitas_kesehatan WHERE 1=1";

// Filter kecamatan
if ($kecamatan != '') {
    $query .= " AND kecamatan='$kecamatan'";
}

// Filter jenis
if ($jenis != '') {
    $query .= " AND jenis='$jenis'";
}

// Filter pencarian nama/alamat
if ($cari != '') {
    $query .= " AND (nama_faskes LIKE '%$cari%' OR alamat LIKE '%$cari%')";
}

$result = $koneksi->query($query);

// Ambil daftar kecamatan unik untuk dropdown
$list_kecamatan = $koneksi->query("SELECT DISTINCT kecamatan FROM fasilitas_kesehatan ORDER BY kecamatan ASC");

// Simpan data fasilitas ke array untuk JS
$faskes_data = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $faskes_data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Fasilitas Kesehatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    #map { height: 500px; border-radius: 10px; margin-bottom: 25px; }
    body { background-color: #f8f9fa; }
  </style>
</head>
<body>
<div class="container py-4">
  <h2 class="text-center mb-4 text-primary">🗺️ Daftar Fasilitas Kesehatan Kota Banda Aceh</h2>

  <!-- Form Filter -->
  <form class="row g-3 mb-4" method="get">
    <div class="col-md-3">
      <label class="form-label">Kecamatan</label>
      <select name="kecamatan" class="form-select">
        <option value="">-- Semua --</option>
        <?php while($row = $list_kecamatan->fetch_assoc()): ?>
          <option value="<?= $row['kecamatan'] ?>" <?= $kecamatan==$row['kecamatan']?"selected":"" ?>>
            <?= $row['kecamatan'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Jenis Fasilitas</label>
      <select name="jenis" class="form-select">
        <option value="">-- Semua --</option>
        <option value="Rumah Sakit" <?= $jenis=="Rumah Sakit"?"selected":"" ?>>Rumah Sakit</option>
        <option value="Puskesmas" <?= $jenis=="Puskesmas"?"selected":"" ?>>Puskesmas</option>
        <option value="Klinik" <?= $jenis=="Klinik"?"selected":"" ?>>Klinik</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Pencarian</label>
      <input type="text" name="cari" class="form-control" placeholder="Nama/Alamat.." value="<?= $cari ?>">
    </div>
    <div class="col-md-2 d-flex align-items-end">
      <button type="submit" class="btn btn-primary me-2">Cari</button>
      <a href="faskes.php" class="btn btn-secondary">Reset</a>
    </div>
  </form>

  <!-- Peta -->
  <div id="map"></div>

  <!-- Tabel Faskes -->
  <div class="card shadow">
    <div class="card-body">
      <table class="table table-bordered table-hover">
        <thead class="table-primary text-center">
          <tr>
            <th>No</th>
            <th>Kecamatan</th>
            <th>Jenis</th>
            <th>Nama Faskes</th>
            <th>Fasilitas Tersedia</th>
            <th>Alamat</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          if (count($faskes_data) > 0) {
            foreach($faskes_data as $row): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $row['kecamatan'] ?></td>
              <td><?= $row['jenis'] ?></td>
              <td><?= $row['nama_faskes'] ?></td>
              <td><?= $row['fasilitas_tersedia'] ?></td>
              <td><?= $row['alamat'] ?></td>
            </tr>
          <?php endforeach;
          } else {
            echo "<tr><td colspan='6' class='text-center'>Data tidak ditemukan</td></tr>";
          } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Inisialisasi peta
var map = L.map('map').setView([5.554, 95.317], 12);

// Tambahkan layer peta dasar
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Data fasilitas dari PHP
var faskes = <?= json_encode($faskes_data) ?>;

// Tambahkan marker ke peta
faskes.forEach(function(item) {
  if (item.latitude && item.longitude) {
    var marker = L.marker([item.latitude, item.longitude]).addTo(map);
    marker.bindPopup(
      "<b>" + item.nama_faskes + "</b><br>" +
      item.jenis + "<br>" +
      "<small>" + item.alamat + "</small>"
    );
  }
});
</script>
</body>
</html>
