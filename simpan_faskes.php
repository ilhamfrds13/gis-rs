<?php
session_start();
include("config/database.php");

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_faskes'];
    $jenis = $_POST['jenis'];
    $fasilitas = $_POST['fasilitas_tersedia'];
    $alamat = $_POST['alamat'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];

    // Upload foto
    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $foto = time() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            // berhasil upload
        } else {
            $foto = "";
        }
    }

    // Simpan ke database
    $sql = "INSERT INTO fasilitas_kesehatan 
            (nama_faskes, jenis, fasilitas_tersedia, alamat, latitude, longitude, foto) 
            VALUES ('$nama', '$jenis', '$fasilitas', '$alamat', '$lat', '$lng', '$foto')";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_faskes.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
