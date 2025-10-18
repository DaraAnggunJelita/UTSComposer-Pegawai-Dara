<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: PUT, POST");
header("Access-Control-Allow-Headers: Content-Type");

include 'koneksi.php';

// Ambil data dari PUT (x-www-form-urlencoded)
parse_str(file_get_contents("php://input"), $put_vars);

$id = $put_vars['id'] ?? null;
$name = $put_vars['name'] ?? '';
$position = $put_vars['position'] ?? '';
$phone = $put_vars['phone'] ?? '';
$email = $put_vars['email'] ?? '';
$address = $put_vars['address'] ?? '';

if(!$id || $name=='' || $position=='' || $phone=='' || $email=='' || $address==''){
    echo json_encode([
        "isSuccess" => false,
        "message" => "Semua field termasuk ID harus diisi"
    ]);
    exit();
}

$sql = "UPDATE employees SET name=?, position=?, phone=?, email=?, address=? WHERE id=?";
$stmt = $con->prepare($sql);
$stmt->bind_param("sssssi", $name, $position, $phone, $email, $address, $id);

if($stmt->execute()){
    if($stmt->affected_rows > 0){
        echo json_encode([
            "isSuccess" => true,
            "message" => "Data pegawai berhasil diperbarui",
            "data" => [
                "id" => $id,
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
            "message" => "ID tidak ditemukan atau data tidak berubah"
        ]);
    }
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Gagal update data: ".$stmt->error
    ]);
}

$stmt->close();
$con->close();
?>
