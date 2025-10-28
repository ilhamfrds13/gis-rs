<?php
session_start();
include("../config/database.php");

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil filter dari form
$kecamatan = isset($_GET['kecamatan']) ? $_GET['kecamatan'] : '';
$jenis     = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$cari      = isset($_GET['cari']) ? $_GET['cari'] : '';

// Query utama
$query = "SELECT * FROM fasilitas_kesehatan WHERE 1=1";

// Filter berdasarkan kecamatan
if ($kecamatan != '') {
    $query .= " AND kecamatan='$kecamatan'";
}

// Filter berdasarkan jenis
if ($jenis != '') {
    $query .= " AND jenis='$jenis'";
}

// Filter pencarian nama/alamat
if ($cari != '') {
    $query .= " AND (nama_faskes LIKE '%$cari%' OR alamat LIKE '%$cari%')";
}

$result = $conn->query($query);

// Ambil daftar kecamatan unik untuk dropdown
$list_kecamatan = $conn->query("SELECT DISTINCT kecamatan FROM fasilitas_kesehatan ORDER BY kecamatan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Fasilitas Kesehatan | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', Arial, sans-serif; }
    .container { margin-top: 40px; }
    h3 { color: #007bff; font-weight: bold; }
    th { background-color: #007bff; color: white; text-align: center; vertical-align: middle; }
    td { vertical-align: middle; }
    img { border-radius: 6px; }
    .btn-sm { font-size: 14px; }
    .filter-box { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); margin-bottom: 25px; }
    .table-wrapper { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
    footer { text-align: center; color: #888; margin-top: 40px; font-size: 14px; }
  </style>
</head>
<body>

<div class="container">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>⚙️ Kelola Fasilitas Kesehatan</h3>
    <div>
      <a href="dashboard.php" class="btn btn-secondary me-2">⬅️ Kembali</a>
      <a href="tambah_faskes.php" class="btn btn-primary">+ Tambah Fasilitas</a>
    </div>
  </div>

  <!-- 🔍 Filter -->
  <div class="filter-box">
    <form method="get" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label">Kecamatan</label>
        <select name="kecamatan" class="form-select">
          <option value="">-- Semua Kecamatan --</option>
          <?php while($row = $list_kecamatan->fetch_assoc()): ?>
            <option value="<?= $row['kecamatan'] ?>" <?= $kecamatan == $row['kecamatan'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($row['kecamatan']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jenis Fasilitas</label>
        <select name="jenis" class="form-select">
          <option value="">-- Semua Jenis --</option>
          <option value="Rumah Sakit" <?= $jenis == 'Rumah Sakit' ? 'selected' : '' ?>>Rumah Sakit</option>
          <option value="Puskesmas" <?= $jenis == 'Puskesmas' ? 'selected' : '' ?>>Puskesmas</option>
          <option value="Klinik" <?= $jenis == 'Klinik' ? 'selected' : '' ?>>Klinik</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Pencarian (Nama / Alamat)</label>
        <input type="text" name="cari" class="form-control" value="<?= htmlspecialchars($cari) ?>" placeholder="Cari nama faskes atau alamat...">
      </div>
      <div class="col-md-2 d-flex">
        <button type="submit" class="btn btn-primary w-100 me-2">Cari 🔍</button>
      </div>
    </form>
  </div>

  <!-- 📋 Tabel Fasilitas -->
  <div class="table-wrapper">
    <table class="table table-bordered table-hover align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Kecamatan</th>
          <th>Jenis</th>
          <th>Nama Faskes</th>
          <th>Fasilitas Tersedia</th>
          <th>Alamat</th>
          <th>Latitude</th>
          <th>Longitude</th>
          <th>Kapasitas</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td class='text-center'>$no</td>
                        <td class='text-center'>";
                if (!empty($row['foto'])) {
                    echo "<img src='../uploads/{$row['foto']}' width='70'>";
                } else {
                    echo "<img src='../assets/noimage.png' width='60'>";
                }
                echo "</td>
                        <td>{$row['kecamatan']}</td>
                        <td>{$row['jenis']}</td>
                        <td>{$row['nama_faskes']}</td>
                        <td>{$row['fasilitas_tersedia']}</td>
                        <td>{$row['alamat']}</td>
                        <td>{$row['latitude']}</td>
                        <td>{$row['longitude']}</td>
                        <td>{$row['kapasitas']}</td>
                        <td class='text-center'>
                          <a href='edit_faskes.php?id={$row['id']}' class='btn btn-warning btn-sm'>✏ Edit</a>
                          <a href='hapus_faskes.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>🗑 Hapus</a>
                        </td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='11' class='text-center text-muted'>⚠️ Tidak ada data ditemukan</td></tr>";
        }
        ?>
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
