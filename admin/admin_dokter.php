<?php
session_start();
include("../config/database.php");

// Pastikan admin login
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil data filter
$faskes = $_GET['faskes'] ?? '';
$spesialis = $_GET['spesialis'] ?? '';
$cari = $_GET['cari'] ?? '';

// Query dasar
$query = "SELECT d.*, f.nama_faskes 
          FROM dokter AS d 
          JOIN fasilitas_kesehatan AS f ON d.id_faskes = f.id 
          WHERE 1=1";

// Filter faskes
if ($faskes != '') {
    $query .= " AND f.id = '$faskes'";
}

// Filter spesialis
if ($spesialis != '') {
    $query .= " AND d.spesialis LIKE '%$spesialis%'";
}

// Filter pencarian nama dokter
if ($cari != '') {
    $query .= " AND d.nama_dokter LIKE '%$cari%'";
}

$query .= " ORDER BY f.nama_faskes, d.nama_dokter ASC";
$result = $conn->query($query);

// Ambil daftar faskes untuk dropdown
$list_faskes = $conn->query("SELECT id, nama_faskes FROM fasilitas_kesehatan ORDER BY nama_faskes ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Data Dokter | Admin GIS Faskes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', Arial, sans-serif; }
    h3 { color: #007bff; font-weight: bold; }
    th { background-color: #007bff; color: white; text-align: center; }
    td { vertical-align: middle; }
    footer { text-align: center; color: #888; margin-top: 40px; font-size: 14px; }
    .container { margin-top: 40px; }
  </style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>👨‍⚕️ Kelola Data Dokter</h3>
    <div>
      <a href="dashboard.php" class="btn btn-secondary me-2">⬅️ Kembali</a>
      <a href="tambah_dokter.php" class="btn btn-primary">+ Tambah Dokter</a>
    </div>
  </div>

  <!-- Notifikasi -->
  <?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-info"><?= $_SESSION['msg']; ?></div>
    <?php unset($_SESSION['msg']); ?>
  <?php endif; ?>

  <!-- Filter -->
  <form method="get" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
    <div class="col-md-3">
      <label class="form-label">Fasilitas Kesehatan</label>
      <select name="faskes" class="form-select">
        <option value="">-- Semua Faskes --</option>
        <?php while($f = $list_faskes->fetch_assoc()): ?>
          <option value="<?= $f['id'] ?>" <?= $faskes == $f['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($f['nama_faskes']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Spesialis</label>
      <input type="text" name="spesialis" class="form-control" value="<?= htmlspecialchars($spesialis) ?>" placeholder="Misal: Anak, Gigi, Umum...">
    </div>
    <div class="col-md-4">
      <label class="form-label">Nama Dokter</label>
      <input type="text" name="cari" class="form-control" value="<?= htmlspecialchars($cari) ?>" placeholder="Cari nama dokter...">
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">Cari 🔍</button>
    </div>
  </form>

  <!-- Tabel -->
  <div class="bg-white p-3 rounded shadow-sm">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-primary text-center">
        <tr>
          <th>No</th>
          <th>Nama Dokter</th>
          <th>Spesialis</th>
          <th>Jam Praktek</th>
          <th>Fasilitas</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): $no = 1; ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td class="text-center"><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
              <td><?= htmlspecialchars($row['spesialis']) ?></td>
              <td><?= htmlspecialchars($row['jam_praktek']) ?></td>
              <td><?= htmlspecialchars($row['nama_faskes']) ?></td>
              <td class="text-center">
                <a href="edit_dokter.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
                <a href="hapus_dokter.php?id=<?= $row['id'] ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Yakin ingin menghapus dokter ini?')">🗑 Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center text-muted">⚠️ Tidak ada data ditemukan</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<footer>
  © <?= date('Y') ?> Dinas Kesehatan Banda Aceh — Halaman Admin GIS Fasilitas Kesehatan
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
