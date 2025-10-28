<?php
session_start();
include("../config/database.php");

// Cek login admin
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// Pastikan ada parameter ID
if (!isset($_GET['id'])) {
  echo "<script>alert('Data tidak ditemukan!'); window.location='admin_faskes.php';</script>";
  exit;
}

$id = intval($_GET['id']);

// Ambil data faskes berdasarkan ID
$query = $conn->prepare("SELECT * FROM fasilitas_kesehatan WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows == 0) {
  echo "<script>alert('Data tidak ditemukan!'); window.location='admin_faskes.php';</script>";
  exit;
}

$data = $result->fetch_assoc();

// Ambil daftar kecamatan unik untuk dropdown
$qKecamatan = $conn->query("SELECT DISTINCT kecamatan FROM fasilitas_kesehatan WHERE kecamatan IS NOT NULL AND kecamatan<>'' ORDER BY kecamatan ASC");

// Proses update data
if (isset($_POST['update'])) {
  $nama_faskes = $_POST['nama_faskes'];
  $jenis = $_POST['jenis'];
  $fasilitas = $_POST['fasilitas'];
  $alamat = $_POST['alamat'];
  $latitude = $_POST['latitude'];
  $longitude = $_POST['longitude'];
  $kapasitas = $_POST['kapasitas'];
  $kecamatan = $_POST['kecamatan'];

  // Jika ada upload foto baru
  if (!empty($_FILES['foto']['name'])) {
    $target_dir = "../uploads/";
    $foto = time() . "_" . basename($_FILES["foto"]["name"]);
    $target_file = $target_dir . $foto;
    move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
  } else {
    $foto = $data['foto']; // tetap pakai foto lama
  }

  $stmt = $conn->prepare("UPDATE fasilitas_kesehatan 
                          SET nama_faskes=?, jenis=?, fasilitas_tersedia=?, alamat=?, latitude=?, longitude=?, kapasitas=?, kecamatan=?, foto=? 
                          WHERE id=?");
  $stmt->bind_param("ssssssissi", $nama_faskes, $jenis, $fasilitas, $alamat, $latitude, $longitude, $kapasitas, $kecamatan, $foto, $id);

  if ($stmt->execute()) {
    echo "<script>alert('✅ Data berhasil diperbarui!'); window.location='admin_faskes.php';</script>";
  } else {
    echo "<script>alert('❌ Gagal memperbarui data!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Fasilitas Kesehatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3 class="text-center text-primary mb-4">✏️ Edit Fasilitas Kesehatan</h3>
  
  <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Nama Fasilitas</label>
      <input type="text" name="nama_faskes" class="form-control" value="<?= htmlspecialchars($data['nama_faskes']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jenis Fasilitas</label>
      <select name="jenis" class="form-select" required>
        <option value="Rumah Sakit" <?= $data['jenis']=='Rumah Sakit'?'selected':'' ?>>Rumah Sakit</option>
        <option value="Puskesmas" <?= $data['jenis']=='Puskesmas'?'selected':'' ?>>Puskesmas</option>
        <option value="Klinik" <?= $data['jenis']=='Klinik'?'selected':'' ?>>Klinik</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Kecamatan</label>
      <select name="kecamatan" class="form-select" required>
        <option value="">-- Pilih Kecamatan --</option>
        <?php while($row = $qKecamatan->fetch_assoc()): ?>
          <option value="<?= $row['kecamatan'] ?>" <?= $data['kecamatan']==$row['kecamatan'] ? 'selected' : '' ?>>
            <?= $row['kecamatan'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Fasilitas Tersedia</label>
      <textarea name="fasilitas" class="form-control" rows="3" required><?= htmlspecialchars($data['fasilitas_tersedia']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($data['alamat']) ?></textarea>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Latitude</label>
        <input type="text" name="latitude" class="form-control" value="<?= htmlspecialchars($data['latitude']) ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Longitude</label>
        <input type="text" name="longitude" class="form-control" value="<?= htmlspecialchars($data['longitude']) ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Kapasitas</label>
      <input type="number" name="kapasitas" class="form-control" value="<?= htmlspecialchars($data['kapasitas']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Foto</label><br>
      <?php if (!empty($data['foto'])): ?>
        <img src="../uploads/<?= $data['foto'] ?>" width="100" class="mb-2"><br>
      <?php endif; ?>
      <input type="file" name="foto" class="form-control">
    </div>

    <div class="d-flex justify-content-between">
      <a href="admin_faskes.php" class="btn btn-secondary">⬅️ Kembali</a>
      <button type="submit" name="update" class="btn btn-primary">💾 Simpan Perubahan</button>
    </div>
  </form>
</div>

</body>
</html>
