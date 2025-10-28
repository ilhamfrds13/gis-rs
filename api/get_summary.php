<?php
// api/get_summary.php

header('Content-Type: application/json');
require_once '../config/database.php';

$sql = "SELECT 
            jenis, 
            COUNT(id) as total 
        FROM 
            fasilitas_kesehatan 
        GROUP BY 
            jenis";

$result = $conn->query($sql);

$summary = [
    'Rumah Sakit' => 0,
    'Klinik' => 0,
    'Puskesmas' => 0
];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if (array_key_exists($row['jenis'], $summary)) {
            $summary[$row['jenis']] = (int)$row['total'];
        }
    }
}

echo json_encode($summary);

$conn->close();
