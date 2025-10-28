<?php
session_start();
include("../config/database.php");

// Pastikan admin login
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

// Cek parameter id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Hapus data dokter berdasarkan kolom 'id'
    $stmt = $conn->prepare("DELETE FROM dokter WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "✅ Data dokter berhasil dihapus.";
    } else {
        $_SESSION['msg'] = "❌ Gagal menghapus data dokter: " . $conn->error;
    }

    $stmt->close();
    header("Location: admin_dokter.php");
    exit;
} else {
    $_SESSION['msg'] = "⚠️ ID dokter tidak ditemukan.";
    header("Location: admin_dokter.php");
    exit;
}
?>
