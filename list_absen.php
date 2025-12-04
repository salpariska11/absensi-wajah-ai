<?php
header("Content-Type: application/json");
$conn = mysqli_connect("localhost", "root", "", "absensi_wajah");

$query = mysqli_query($conn, "SELECT * FROM absen ORDER BY waktu DESC");

$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>
