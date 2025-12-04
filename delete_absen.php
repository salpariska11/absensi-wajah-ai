<?php
header("Content-Type: application/json");
$conn = mysqli_connect("localhost", "root", "", "absensi_wajah");

if (!isset($_POST['id'])) {
    echo json_encode(["status" => "error", "message" => "ID diperlukan"]);
    exit;
}

$id = $_POST['id'];

$sql = "DELETE FROM absen WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menghapus data"]);
}
?>
