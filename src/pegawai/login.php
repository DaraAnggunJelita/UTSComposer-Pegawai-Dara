<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include 'koneksi.php'; // pastikan $con ada


header("Content-Type: application/json");

// Ambil POST data
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validasi field kosong
if (empty($email) || empty($password)) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Email dan password wajib diisi"
    ]);
    exit;
}

// Hash password MD5 agar sesuai register
$hashed = md5($password);

// Query login
$sql = "SELECT * FROM Users WHERE email='$email' AND password='$hashed' LIMIT 1";
$result = mysqli_query($con, $sql);

if (!$result) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Query error: " . mysqli_error($con)
    ]);
    exit;
}

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    echo json_encode([
        "isSuccess" => true,
        "message" => "Login berhasil",
        "data" => [
            "id" => $user['id'],
            "username" => $user['username'],
            "fullname" => $user['fullname'],
            "email" => $user['email']
        ]
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Email atau password salah"
    ]);
}

mysqli_close($con);
?>
