<?php
include("config/database.php");

// Validasi parameter id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h3>❌ Data fasilitas tidak ditemukan.</h3>");
}

$id = intval($_GET['id']);

// Ambil data fasilitas
$sql_faskes = $conn->prepare("SELECT * FROM fasilitas_kesehatan WHERE id = ?");
$sql_faskes->bind_param("i", $id);
$sql_faskes->execute();
$result_faskes = $sql_faskes->get_result();

if ($result_faskes->num_rows == 0) {
    die("<h3>⚠️ Fasilitas tidak ditemukan.</h3>");
}
$faskes = $result_faskes->fetch_assoc();

// Ambil data dokter berdasarkan faskes
$sql_dokter = $conn->prepare("SELECT * FROM dokter WHERE id_faskes = ?");
$sql_dokter->bind_param("i", $id);
$sql_dokter->execute();
$result_dokter = $sql_dokter->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Fasilitas | <?= htmlspecialchars($faskes['nama_faskes']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f6f9; font-family: Arial, sans-serif; }
    .container { margin-top: 40px; max-width: 900px; }
    .card { border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 30px; }
    h3, h4 { color: #007bff; font-weight: bold; }
  </style>
</head>
<body>

<div class="container">
  <div class="card p-4">
    <h3><?= htmlspecialchars($faskes['nama_faskes']) ?></h3>
    <?php if (!empty($faskes['foto'])): ?>
      <img src="uploads/<?= htmlspecialchars($faskes['foto']) ?>" class="img-fluid rounded mb-3">
    <?php endif; ?>
    <p><strong>Jenis:</strong> <?= htmlspecialchars($faskes['jenis']) ?></p>
    <p><strong>Kecamatan:</strong> <?= htmlspecialchars($faskes['kecamatan']) ?></p>
    <p><strong>Alamat:</strong> <?= htmlspecialchars($faskes['alamat']) ?></p>
    <p><strong>Kapasitas:</strong> <?= htmlspecialchars($faskes['kapasitas']) ?></p>
    <p><strong>Fasilitas Tersedia:</strong> <?= htmlspecialchars($faskes['fasilitas_tersedia']) ?></p>
  </div>

  <div class="card p-4">
    <h4>👨‍⚕️ Daftar Dokter</h4>
    <?php if ($result_dokter->num_rows > 0): ?>
      <table class="table table-bordered">
        <thead class="table-primary">
          <tr><th>Nama Dokter</th><th>Spesialis</th><th>Jam Praktek</th></tr>
        </thead>
        <tbody>
          <?php while ($dok = $result_dokter->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($dok['nama_dokter']) ?></td>
              <td><?= htmlspecialchars($dok['spesialis']) ?></td>
              <td><?= htmlspecialchars($dok['jam_praktek']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">Belum ada data dokter untuk fasilitas ini.</p>
    <?php endif; ?>
  </div>

  <div class="text-center mb-5">
    <a href="rumahsakit.php" class="btn btn-secondary">⬅️ Kembali ke Daftar Faskes</a>
  </div>
</div>

</body>
</html>
