<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include 'koneksi.php';

// Ambil data dari POST
$name = $_POST['name'] ?? '';
$position = $_POST['position'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

if($name == '' || $position == '' || $phone == '' || $email == '' || $address == ''){
    echo json_encode([
        "isSuccess" => false,
        "message" => "Semua field harus diisi"
    ]);
    exit();
}

// Insert ke database
$sql = "INSERT INTO employees (name, position, phone, email, address) VALUES (?, ?, ?, ?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("sssss", $name, $position, $phone, $email, $address);

if($stmt->execute()){
    echo json_encode([
        "isSuccess" => true,
        "message" => "Data pegawai berhasil ditambahkan",
        "data" => [
            "id" => $stmt->insert_id,
            "name" => $name,
            "position" => $position,
            "phone" => $phone,
            "email" => $email,
            "address" => $address
        ]
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Gagal menambahkan data pegawai: ".$stmt->error
    ]);
}

$stmt->close();
$con->close();
?>
