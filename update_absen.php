<?php
header("Content-Type: application/json");
$conn = mysqli_connect("localhost", "root", "", "absensi_wajah");

if (!isset($_POST['id']) || !isset($_POST['nama'])) {
    echo json_encode(["status" => "error", "message" => "ID & nama diperlukan"]);
    exit;
}

$id = $_POST['id'];
$nama = $_POST['nama'];

$sql = "UPDATE absen SET nama='$nama' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal memperbarui data"]);
}
?>
