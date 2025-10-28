<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus foto dari folder
    $foto = $conn->query("SELECT foto FROM fasilitas_kesehatan WHERE id=$id")->fetch_assoc();
    if ($foto && !empty($foto['foto']) && file_exists("../uploads/" . $foto['foto'])) {
        unlink("../uploads/" . $foto['foto']);
    }

    // Hapus data dari database
    $conn->query("DELETE FROM fasilitas_kesehatan WHERE id=$id");

    echo "<script>alert('Data berhasil dihapus!'); window.location='admin_faskes.php';</script>";
} else {
    header("Location: admin_faskes.php");
}
?>
