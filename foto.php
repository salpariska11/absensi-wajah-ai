<?php

if (!isset($_POST['nama']) || !isset($_FILES['file'])) {
    echo "no_file";
    exit;
}

$nama = strtolower($_POST['nama']);
$folder = "foto/";

$target_path = $folder . $nama . ".jpg";

if (move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
    echo "success";
} else {
    echo "error";
}
