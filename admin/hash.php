<?php
// buat_hash.php
// Gunakan file ini hanya sementara untuk membuat hash password.
// Cara pakai:
// 1. Simpan file ini di server (mis. /config/buat_hash.php).
// 2. Buka di browser: http://localhost/<nama_folder>/config/buat_hash.php
// 3. Salin nilai "Hash" yang ditampilkan dan masukkan ke kolom password di phpMyAdmin.
// 4. HAPUS file ini setelah selesai (penting demi keamanan).

// Ubah nilai di bawah sesuai password yang mau kamu buat hash-nya:
$password_plain = "admin123";

// Buat hash menggunakan password_hash (bcrypt / PASSWORD_DEFAULT)
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

// Tampilkan hasilnya
header('Content-Type: text/html; charset=utf-8');
echo "<h3>Hasil pembuatan hash password</h3>";
echo "<p><strong>Password (plain):</strong> " . htmlspecialchars($password_plain, ENT_QUOTES, 'UTF-8') . "</p>";
echo "<p><strong>Hash:</strong><br><code>" . htmlspecialchars($hash, ENT_QUOTES, 'UTF-8') . "</code></p>";
echo "<hr>";
echo "<p><em>Ingat: Hapus file ini segera setelah menggunakan hash untuk menghindari kebocoran.</em></p>";
?>
