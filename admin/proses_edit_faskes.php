<?php
session_start();
include("../config/database.php");

// ✅ Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

// ✅ Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $id = (int) $_POST['id'];
    $nama_faskes = $conn->real_escape_string($_POST['nama_faskes']);
    $jenis = $conn->real_escape_string($_POST['jenis']);
    $fasilitas_tersedia = $conn->real_escape_string($_POST['fasilitas_tersedia']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $latitude = $conn->real_escape_string($_POST['latitude']);
    $longitude = $conn->real_escape_string($_POST['longitude']);
    $kapasitas = (int) $_POST['kapasitas'];

    // Ambil data lama untuk hapus foto lama (jika diganti)
    $result = $conn->query("SELECT foto FROM fasilitas_kesehatan WHERE id = $id");
    $old = $result->fetch_assoc();
    $old_foto = $old ? $old['foto'] : '';

    // Folder upload
    $target_dir = "../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Default: gunakan foto lama
    $foto_name = $old_foto;

    // ✅ Jika admin upload foto baru
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === 0) {
        $foto_name = time() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi format file
        $allowed = ["jpg", "jpeg", "png", "gif", "webp"];
        if (!in_array($imageFileType, $allowed)) {
            die("❌ Format file tidak diizinkan. Gunakan JPG, JPEG, PNG, GIF, atau WEBP.");
        }

        // Upload file baru
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            // Hapus foto lama jika ada dan berbeda
            if (!empty($old_foto) && file_exists($target_dir . $old_foto)) {
                unlink($target_dir . $old_foto);
            }
        } else {
            die("❌ Gagal mengupload foto baru.");
        }
    }

    // ✅ Update data ke database
    $sql = "UPDATE fasilitas_kesehatan 
            SET nama_faskes = ?, 
                jenis = ?, 
                fasilitas_tersedia = ?, 
                alamat = ?, 
                latitude = ?, 
                longitude = ?, 
                kapasitas = ?, 
                foto = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssddisi", $nama_faskes, $jenis, $fasilitas_tersedia, $alamat, $latitude, $longitude, $kapasitas, $foto_name, $id);

    if ($stmt->execute()) {
        // ✅ Sukses update
        header("Location: admin_faskes.php?success=2");
        exit;
    } else {
        echo "❌ Gagal memperbarui data: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: admin_faskes.php");
    exit;
}
?>
