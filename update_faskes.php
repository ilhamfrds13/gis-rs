<?php
include 'koneksi.php';
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_faskes'];
    $jenis = $_POST['jenis'];
    $alamat = $_POST['alamat'];
    $fasilitas = $_POST['fasilitas_tersedia'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];

    $koneksi->query("UPDATE fasilitas_kesehatan SET 
        nama_faskes='$nama', jenis='$jenis', alamat='$alamat', 
        fasilitas_tersedia='$fasilitas', latitude='$lat', longitude='$lng' 
        WHERE id=$id");

    header("Location: rumahsakit.php");
}
?>
