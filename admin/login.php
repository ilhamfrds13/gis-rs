<?php
session_start();
include("../config/database.php");

// Jika sudah login (via session atau cookie)
if (isset($_SESSION['admin']) || isset($_COOKIE['remember_me'])) {
    if (!isset($_SESSION['admin']) && isset($_COOKIE['remember_me'])) {
        $_SESSION['admin'] = $_COOKIE['remember_me'];
    }
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Proses login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $remember = isset($_POST['remember']);

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Jika password belum di-hash
            if (!preg_match('/^\$2y\$/', $user['password'])) {
                $hashed = password_hash($user['password'], PASSWORD_BCRYPT);
                $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update->bind_param("si", $hashed, $user['id']);
                $update->execute();
                $update->close();
                $user['password'] = $hashed;
            }

            if (password_verify($password, $user['password'])) {
                $_SESSION['admin'] = $user['username'];
                $_SESSION['role']  = $user['role'];

                // Fitur "ingat saya"
                if ($remember) {
                    setcookie("remember_me", $user['username'], time() + (86400 * 7), "/"); // 7 hari
                }

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "❌ Password salah untuk pengguna '<b>{$username}</b>'.";
            }
        } else {
            $error = "❌ Username tidak ditemukan.";
        }

        $stmt->close();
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
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }
    .glass-card {
      width: 400px;
      padding: 40px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.15);
      box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.18);
      color: white;
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-10px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .form-control {
      background-color: rgba(255,255,255,0.2);
      border: none;
      color: white;
    }
    .form-control::placeholder {
      color: rgba(255,255,255,0.7);
    }
    .btn-custom {
      background: #4CAF50;
      border: none;
      color: white;
      font-weight: bold;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background: #45a049;
    }
    .remember-me {
      text-align: left;
      margin-top: -10px;
      margin-bottom: 15px;
      color: #f0f0f0;
    }
    .error {
      color: #ff4d4d;
      font-weight: bold;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="glass-card">
    <h2 class="mb-4">🔐 Login Admin</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>

      <div class="remember-me">
        <label><input type="checkbox" name="remember"> Ingat Saya</label>
      </div>

      <button type="submit" name="login" class="btn btn-custom w-100">Masuk</button>
    </form>

    <a href="../index.php" class="d-block mt-3 text-light text-decoration-none">⬅️ Kembali ke Beranda</a>
  </div>
</body>
</html>
