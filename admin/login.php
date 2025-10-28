<?php
session_start();
include("../config/database.php");

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Proses login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $hashed = md5($password); // Enkripsi sesuai yang disimpan di DB

        // Cek ke database
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $hashed);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $_SESSION['admin'] = $user['username'];
                $_SESSION['nama_admin'] = $user['nama_lengkap'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "❌ Username atau password salah.";
            }

            $stmt->close();
        } else {
            $error = "❌ Gagal memproses login: " . $conn->error;
        }
    } else {
        $error = "⚠️ Harap isi semua kolom!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin | GIS Faskes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #007bff, #00bfff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-box {
      width: 360px;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }
    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #007bff;
    }
    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
    .back-home {
      display: block;
      margin-top: 15px;
      text-align: center;
      text-decoration: none;
      color: #007bff;
    }
    .back-home:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login Admin</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>

      <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
    </form>

    <a href="../index.php" class="back-home">⬅️ Kembali ke Beranda</a>
  </div>
</body>
</html>
