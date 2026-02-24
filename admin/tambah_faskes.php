<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$list_kecamatan = [
  'Baiturrahman',
  'Banda Raya',
  'Jaya Baru',
  'Kuta Alam',
  'Kuta Raja',
  'Lueng Bata',
  'Meuraxa',
  'Syiah Kuala',
  'Ulee Kareng'
];

if (isset($_POST['simpan'])) {
  $nama = $_POST['nama_faskes'];
  $jenis = $_POST['jenis'];
  $alamat = $_POST['alamat'];
  $fasilitas = $_POST['fasilitas'];
  $latitude = $_POST['latitude'];
  $longitude = $_POST['longitude'];
  $kapasitas = $_POST['kapasitas'];
  $kecamatan = $_POST['kecamatan'];
  
  $foto = '';
  if (!empty($_FILES['foto']['name'])) {
    $foto = time() . "_" . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto);
  }

  $conn->query("INSERT INTO fasilitas_kesehatan 
    (nama_faskes, jenis, alamat, fasilitas_tersedia, latitude, longitude, kapasitas, kecamatan, foto)
    VALUES ('$nama', '$jenis', '$alamat', '$fasilitas', '$latitude', '$longitude', '$kapasitas', '$kecamatan', '$foto')");

  echo "<script>alert('Data berhasil ditambahkan');window.location='admin_faskes.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Fasilitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3 class="text-primary mb-4">➕ Tambah Fasilitas</h3>
  <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    <label class="form-label">Nama Fasilitas</label>
    <input type="text" name="nama_faskes" class="form-control mb-3" required>

    <label class="form-label">Jenis</label>
    <select name="jenis" class="form-select mb-3" required>
      <option value="Rumah Sakit">Rumah Sakit</option>
      <option value="Puskesmas">Puskesmas</option>
      <option value="Klinik">Klinik</option>
    </select>

    <label class="form-label">Kecamatan</label>
    <select name="kecamatan" class="form-select mb-3" required>
      <option value="">-- Pilih Kecamatan --</option>
      <?php foreach ($list_kecamatan as $nama): ?>
        <option value="<?= $nama ?>"><?= $nama ?></option>
      <?php endforeach; ?>
    </select>

    <label class="form-label">Fasilitas Tersedia</label>
    <textarea name="fasilitas" class="form-control mb-3"></textarea>

    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control mb-3"></textarea>

    <div class="row mb-3">
      <div class="col-md-6">
        <label>Latitude</label>
        <input type="text" name="latitude" class="form-control">
      </div>
      <div class="col-md-6">
        <label>Longitude</label>
        <input type="text" name="longitude" class="form-control">
      </div>
    </div>

    <label class="form-label">Kapasitas</label>
    <input type="number" name="kapasitas" class="form-control mb-3">

    <label class="form-label">Foto</label>
    <input type="file" name="foto" class="form-control mb-3">

    <div class="d-flex justify-content-between">
      <a href="admin_faskes.php" class="btn btn-secondary">Kembali</a>
      <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    </div>
  </form>
</div>
</body>
</html>
