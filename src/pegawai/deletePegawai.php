<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, DELETE"); // Penting: izinkan POST dan DELETE
header("Access-Control-Allow-Headers: Content-Type");

include 'koneksi.php'; // Pastikan koneksi.php sudah terhubung ke database

// --- Penanganan Data ID berdasarkan Metode HTTP ---
$id = '';
$method = $_SERVER['REQUEST_METHOD'];

// Jika menggunakan DELETE atau PUT, data dikirim melalui body input
if ($method === 'DELETE' || $method === 'PUT') {
    // Membaca input stream dan menguraikannya menjadi array $data
    parse_str(file_get_contents("php://input"), $data);
    $id = $data['id'] ?? '';
} else {
    // Jika menggunakan POST, data diambil dari $_POST
    $id = $_POST['id'] ?? '';
}

// --- Validasi Input ---
if($id == ''){
    echo json_encode([
        "isSuccess" => false,
        "message" => "ID pegawai harus diisi untuk menghapus data"
    ]);
    exit();
}

// --- Query DELETE ke Database menggunakan Prepared Statement ---
$sql = "DELETE FROM employees WHERE id = ?";
$stmt = $con->prepare($sql);

if ($stmt === false) {
    // Penanganan error jika prepare gagal
    echo json_encode([
        "isSuccess" => false,
        "message" => "Gagal menyiapkan statement: " . $con->error
    ]);
    exit();
}

// 'i' untuk integer, karena ID biasanya bertipe INT
$stmt->bind_param("i", $id); 

if($stmt->execute()){
    if ($stmt->affected_rows > 0) {
        // Berhasil menghapus
        echo json_encode([
            "isSuccess" => true,
            "message" => "Data pegawai dengan ID $id berhasil dihapus"
        ]);
    } else {
        // ID tidak ditemukan
        echo json_encode([
            "isSuccess" => false,
            "message" => "Gagal menghapus data: ID $id tidak ditemukan"
        ]);
    }
} else {
    // Gagal eksekusi query
    echo json_encode([
        "isSuccess" => false,
        "message" => "Gagal menghapus data pegawai: " . $stmt->error
    ]);
}

$stmt->close();
$con->close();
?>