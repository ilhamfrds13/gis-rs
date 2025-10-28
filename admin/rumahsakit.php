<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include "../koneksi.php";

// Ambil data faskes
$result = $conn->query("SELECT * FROM fasilitas_kesehatan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Fasilitas Kesehatan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-4">
    <h2 class="text-center mb-4">📋 Dashboard Admin - Fasilitas Kesehatan</h2>

    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Fasilitas</a>
    <a href="../index.php" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-primary text-center">
          <tr>
            <th>No</th>
            <th>Jenis</th>
            <th>Nama</th>
            <th>Fasilitas Tersedia</th>
            <th>Alamat</th>
            <th>Lat</th>
            <th>Lng</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php $no=1; while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['jenis'] ?></td>
                <td><?= $row['nama_faskes'] ?></td>
                <td><?= $row['fasilitas'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['latitude'] ?></td>
                <td><?= $row['longitude'] ?></td>
                <td class="text-center">
                  <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center">Belum ada data fasilitas</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
