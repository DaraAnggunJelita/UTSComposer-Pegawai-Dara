<?php
$host = "db";          // host database (misalnya "localhost" atau "db" di docker-compose)
$user = "userku";      // username MySQL
$pass = "passku";      // password MySQL
$db   = "uts_microservices_dara";  // nama database

// Buat koneksi
$con = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($con->connect_error) {
    die(json_encode([
        'isSuccess' => false,
        'message' => 'Koneksi database gagal: ' . $con->connect_error,
        'data' => null
    ]));
}
?>