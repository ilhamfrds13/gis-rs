<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sekilas Info | GIS Faskes Banda Aceh</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .navbar {
      background: #007bff;
    }

    .content {
      max-width: 900px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      color: #007bff;
      margin-bottom: 30px;
      font-weight: bold;
    }

    h3 {
      color: #007bff;
      margin-top: 30px;
      font-weight: bold;
    }

    p {
      text-align: justify;
      line-height: 1.7;
    }

    footer {
      text-align: center;
      padding: 15px;
      margin-top: 40px;
      background: #007bff;
      color: white;
    }
  </style>
</head>
<body>

  <!-- ✅ Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="index.php">GIS Faskes</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="index.php">🏠 Beranda</a></li>
          <li class="nav-item"><a class="nav-link active" href="info.php">ℹ️ Sekilas Info</a></li>
          <li class="nav-item"><a class="nav-link" href="rumahsakit.php">🏥 Rumah Sakit</a></li>
          <li class="nav-item"><a class="nav-link" href="info_dokter.php">👨‍⚕️ Info Dokter</a></li>
        </ul>

        <ul class="navbar-nav ms-auto">
          <?php if (isset($_SESSION['admin'])): ?>
            <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">⚙️ Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="admin/logout.php">🚪 Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="admin/login.php">🔑 Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ✅ Konten Utama -->
  <div class="content">
    <h1>Sekilas Info</h1>

    <h3>Apa itu GIS Faskes?</h3>
    <p>
      <strong>GIS Faskes Banda Aceh</strong> adalah Sistem Informasi Geografis yang dirancang untuk menampilkan dan mengelola data fasilitas kesehatan di Kota Banda Aceh secara digital dan interaktif.
      Sistem ini memanfaatkan teknologi peta digital untuk memudahkan masyarakat dalam menemukan lokasi rumah sakit, puskesmas, dan klinik terdekat.
    </p>

    <h3>Tujuan & Manfaat</h3>
    <p>
      • Memudahkan masyarakat dalam mengakses informasi mengenai lokasi dan profil fasilitas kesehatan.<br>
      • Membantu Dinas Kesehatan dalam pengelolaan dan pemetaan data fasilitas kesehatan secara efisien.<br>
      • Mendukung proses perencanaan, monitoring, dan pengambilan keputusan berbasis data spasial di bidang kesehatan.<br>
      • Meningkatkan transparansi dan kemudahan akses informasi kesehatan publik di Kota Banda Aceh.
    </p>

    <h3>Cara Akses & Pengelolaan</h3>
    <p>
      Publik dapat mengakses peta dan informasi fasilitas kesehatan melalui halaman utama <strong>GIS Faskes</strong> tanpa perlu login.
      Namun, pihak admin dapat masuk ke sistem menggunakan akun khusus untuk mengelola data fasilitas, dokter, dan informasi terkait lainnya.
    </p>

    <h3>Pengembang Sistem</h3>
    <p>
      Aplikasi ini dikembangkan sebagai bagian dari upaya digitalisasi informasi kesehatan oleh Dinas Kesehatan Kota Banda Aceh,
      dengan tujuan menyediakan data spasial yang akurat, terkini, dan mudah diakses oleh masyarakat serta instansi terkait.
    </p>
  </div>

  <!-- ✅ Footer -->
  <footer>
    &copy; 2025 Dinas Kesehatan Kota Banda Aceh | Sistem Informasi Geografis Fasilitas Kesehatan
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
