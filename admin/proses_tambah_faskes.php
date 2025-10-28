<?php
session_start();
include("../config/database.php");

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin/login.php");
    exit;
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_faskes = $conn->real_escape_string($_POST['nama_faskes']);
    $jenis = $conn->real_escape_string($_POST['jenis']);
    $fasilitas_tersedia = $conn->real_escape_string($_POST['fasilitas_tersedia']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $latitude = $conn->real_escape_string($_POST['latitude']);
    $longitude = $conn->real_escape_string($_POST['longitude']);
    $kapasitas = (int) $_POST['kapasitas'];

    // Folder upload
    $target_dir = "../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $foto_name = "";
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $foto_name = time() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi file
        $allowed = ["jpg", "jpeg", "png", "gif"];
        if (in_array($imageFileType, $allowed)) {
            if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                die("Gagal mengupload file gambar.");
            }
        } else {
            die("Format file tidak diizinkan. Gunakan JPG, JPEG, PNG, atau GIF.");
        }
    }

    // Simpan ke database
    $sql = "INSERT INTO fasilitas_kesehatan (nama_faskes, jenis, fasilitas_tersedia, alamat, latitude, longitude, kapasitas, foto)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssddis", $nama_faskes, $jenis, $fasilitas_tersedia, $alamat, $latitude, $longitude, $kapasitas, $foto_name);

    if ($stmt->execute()) {
        // ✅ Redirect ke halaman daftar fasilitas
        header("Location: admin_faskes.php?success=1");
        exit;
    } else {
        echo "❌ Gagal menyimpan data: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: tambah_faskes.php");
    exit;
}
?>
