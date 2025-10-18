<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include 'koneksi.php';

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$fullname = $_POST['fullname'] ?? '';

if (empty($username) || empty($email) || empty($password)) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

// Enkripsi sederhana dengan MD5 agar panjangnya tidak lebih dari 50 karakter
$hashed = md5($password);

// Simpan ke database
$sql = "INSERT INTO Users (username, email, password, fullname)
        VALUES ('$username', '$email', '$hashed', '$fullname')";

if (mysqli_query($con, $sql)) {
    echo json_encode([
        "isSuccess" => true,
        "message" => "Registrasi berhasil"
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Gagal menyimpan ke database: " . mysqli_error($con)
    ]);
}

mysqli_close($con);
?>
