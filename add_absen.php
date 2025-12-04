<?php
header("Content-Type: application/json");
$conn = mysqli_connect("localhost", "root", "", "absensi_wajah");

if (!isset($_POST['nama']) || trim($_POST['nama']) == "") {
    echo json_encode(["status" => "error", "message" => "Nama tidak boleh kosong"]);
    exit;
}

$nama = $_POST['nama'];

$sql = "INSERT INTO absen (nama, waktu) VALUES ('$nama', NOW())";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menambah data"]);
}
?>
