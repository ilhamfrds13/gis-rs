<?php
session_start();
include("../config/database.php");

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil ID dokter
if (!isset($_GET['id'])) {
    header("Location: admin_dokter.php");
    exit;
}

$id = intval($_GET['id']);
$dokter = $conn->query("SELECT * FROM dokter WHERE id = $id")->fetch_assoc();

// Ambil data fasilitas kesehatan
$faskes = $conn->query("SELECT id, nama_faskes FROM fasilitas_kesehatan ORDER BY nama_faskes ASC");

// Proses update
if (isset($_POST['update'])) {
    $nama_dokter = trim($_POST['nama_dokter']);
    $spesialis = trim($_POST['spesialis']);
    $jam_praktek = trim($_POST['jam_praktek']);
    $id_faskes = intval($_POST['id_faskes']);

    $stmt = $conn->prepare("UPDATE dokter SET nama_dokter=?, spesialis=?, jam_praktek=?, id_faskes=? WHERE id=?");
    $stmt->bind_param("sssii", $nama_dokter, $spesialis, $jam_praktek, $id_faskes, $id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data dokter berhasil diperbarui'); window.location='admin_dokter.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal memperbarui data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Dokter | GIS Kesehatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: Arial, sans-serif; background-color: #f8f9fa; }
    .container { max-width: 600px; margin-top: 50px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    h2 { color: #ffc107; text-align: center; margin-bottom: 30px; }
    label { font-weight: bold; }
    .btn-update { background-color: #ffc107; color: black; }
    .btn-back { background-color: #6c757d; color: white; }
  </style>
</head>
<body>

<div class="container">
  <h2>✏️ Edit Data Dokter</h2>

  <form method="POST">
    <div class="mb-3">
      <label>Nama Dokter</label>
      <input type="text" name="nama_dokter" class="form-control" value="<?= htmlspecialchars($dokter['nama_dokter']); ?>" required>
    </div>

    <div class="mb-3">
      <label>Spesialis</label>
      <input type="text" name="spesialis" class="form-control" value="<?= htmlspecialchars($dokter['spesialis']); ?>" required>
    </div>

    <div class="mb-3">
      <label>Jam Praktek</label>
      <input type="text" name="jam_praktek" class="form-control" value="<?= htmlspecialchars($dokter['jam_praktek']); ?>" required>
    </div>

    <div class="mb-3">
      <label>Fasilitas Kesehatan</label>
      <select name="id_faskes" class="form-select" required>
        <?php while ($row = $faskes->fetch_assoc()): ?>
          <option value="<?= $row['id']; ?>" <?= $dokter['id_faskes'] == $row['id'] ? 'selected' : ''; ?>>
            <?= htmlspecialchars($row['nama_faskes']); ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="d-flex justify-content-between">
      <a href="admin_dokter.php" class="btn btn-back">⬅️ Kembali</a>
      <button type="submit" name="update" class="btn btn-update">💾 Update</button>
    </div>
  </form>
</div>

</body>
</html>
