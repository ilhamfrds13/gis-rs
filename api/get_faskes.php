<?php
// api/get_faskes.php
header('Content-Type: application/json');
require_once '../config/database.php';

// === Fungsi untuk menghitung jarak (Haversine Formula) ===
function haversine_distance($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371; // km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return $earth_radius * $c;
}

// Ambil posisi user (jika ada)
$user_lat = isset($_GET['lat']) ? (float)$_GET['lat'] : null;
$user_lon = isset($_GET['lon']) ? (float)$_GET['lon'] : null;

// === Ambil data faskes dari database ===
$sql = "SELECT id, nama_faskes, jenis, alamat, no_telepon, fasilitas_tersedia, latitude, longitude, kapasitas, foto 
        FROM fasilitas_kesehatan";
$result = $conn->query($sql);

$faskes_data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Hitung jarak ke user (jika ada koordinat pengguna)
        if ($user_lat !== null && $user_lon !== null) {
            $row['jarak_km'] = round(haversine_distance($user_lat, $user_lon, $row['latitude'], $row['longitude']), 2);
        } else {
            $row['jarak_km'] = null;
        }

        // Lengkapi path foto
        $row['foto'] = !empty($row['foto']) ? '../uploads/' . $row['foto'] : '../assets/img/no-image.png';

        $faskes_data[] = $row;
    }
}

// Urutkan berdasarkan jarak terdekat (jika lokasi user ada)
if ($user_lat !== null && $user_lon !== null) {
    usort($faskes_data, fn($a, $b) => $a['jarak_km'] <=> $b['jarak_km']);
}

// Kirim hasil JSON
echo json_encode($faskes_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
$conn->close();
?>
