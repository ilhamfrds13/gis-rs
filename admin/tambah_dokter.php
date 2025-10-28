<?php
session_start();
include("../config/database.php");

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil data fasilitas kesehatan untuk dropdown
$faskes = $conn->query("SELECT id, nama_faskes FROM fasilitas_kesehatan ORDER BY nama_faskes ASC");

// Proses simpan data dokter
if (isset($_POST['submit'])) {
    $nama_dokter = trim($_POST['nama_dokter']);
    $spesialis = trim($_POST['spesialis']);
    $jam_praktek = trim($_POST['jam_praktek']);
    $id_faskes = intval($_POST['id_faskes']);

    if ($nama_dokter && $spesialis && $jam_praktek && $id_faskes) {
        $stmt = $conn->prepare("INSERT INTO dokter (nama_dokter, spesialis, jam_praktek, id_faskes) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nama_dokter, $spesialis, $jam_praktek, $id_faskes);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Data dokter berhasil disimpan'); window.location='admin_dokter.php';</script>";
        } else {
            echo "<script>alert('❌ Gagal menyimpan data dokter');</script>";
        }
    } else {
        echo "<script>alert('⚠️ Semua kolom wajib diisi');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Dokter | GIS Kesehatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: Arial, sans-serif; background-color: #f8f9fa; }
    .container { max-width: 600px; margin-top: 50px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    h2 { color: #007bff; text-align: center; margin-bottom: 30px; }
    label { font-weight: bold; }
    .btn-save { background-color: #0d6efd; color: white; }
    .btn-back { background-color: #6c757d; color: white; }
  </style>
</head>
<body>

<div class="container">
  <h2>➕ Tambah Dokter</h2>

  <form method="POST">
    <div class="mb-3">
      <label>Nama Dokter</label>
      <input type="text" name="nama_dokter" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Spesialis</label>
      <input type="text" name="spesialis" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Jam Praktek</label>
      <input type="text" name="jam_praktek" class="form-control" placeholder="Contoh: 08:00 - 14:00" required>
    </div>

    <div class="mb-3">
      <label>Fasilitas Kesehatan</label>
      <select name="id_faskes" class="form-select" required>
        <option value="">-- Pilih Fasilitas --</option>
        <?php while ($row = $faskes->fetch_assoc()): ?>
          <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['nama_faskes']); ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="d-flex justify-content-between">
      <a href="admin_dokter.php" class="btn btn-back">⬅️ Kembali</a>
      <button type="submit" name="submit" class="btn btn-save">💾 Simpan</button>
    </div>
  </form>
</div>

</body>
</html>
