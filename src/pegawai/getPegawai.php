<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'koneksi.php';

$response = array();

$sql = "SELECT id, name, position, phone, email, address FROM employees";
$result = $con->query($sql);

if ($result && $result->num_rows > 0) {
    $response['isSuccess'] = true;
    $response['message'] = "Berhasil menampilkan data pegawai";
    $response['data'] = array();

    while ($row = $result->fetch_assoc()) {
        $response['data'][] = $row;
    }
} else {
    $response['isSuccess'] = false;
    $response['message'] = "Tidak ada data pegawai ditemukan";
    $response['data'] = [];
}

echo json_encode($response, JSON_PRETTY_PRINT);

$con->close();
?>
