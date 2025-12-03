<?php
header("Content-Type: application/json");
include "config.php";

// Cek metode request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => false, "message" => "Gunakan metode POST."]);
    exit;
}

// Ambil input JSON dari Flutter
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status" => false, "message" => "Data tidak ditemukan."]);
    exit;
}

// Ambil dan sanitasi input
$nama          = $conn->real_escape_string($data['nama'] ?? '');
$npm           = $conn->real_escape_string($data['npm'] ?? '');
$email         = $conn->real_escape_string($data['email'] ?? '');
$alamat        = $conn->real_escape_string($data['alamat'] ?? '');
$tgl_lahir     = $conn->real_escape_string($data['tgl_lahir'] ?? '');
$jam_bimbingan = $conn->real_escape_string($data['jam_bimbingan'] ?? '');

// Validasi field wajib
if (empty($nama) || empty($npm) || empty($email) || empty($tgl_lahir) || empty($jam_bimbingan)) {
    echo json_encode(["status" => false, "message" => "Semua field wajib diisi."]);
    exit;
}

// Validasi format tanggal (YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_lahir)) {
    echo json_encode(["status" => false, "message" => "Format tanggal tidak valid. Gunakan format YYYY-MM-DD"]);
    exit;
}

// Validasi format jam (HH:mm:ss)
if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $jam_bimbingan)) {
    echo json_encode(["status" => false, "message" => "Format jam tidak valid. Gunakan format HH:mm:ss"]);
    exit;
}

// Query untuk menyimpan ke database
$sql = "INSERT INTO mahasiswa (nama, npm, email, alamat, tgl_lahir, jam_bimbingan)
        VALUES ('$nama', '$npm', '$email', '$alamat', '$tgl_lahir', '$jam_bimbingan')";

if ($conn->query($sql)) {
    echo json_encode(["status" => true, "message" => "Data berhasil disimpan!"]);
} else {
    echo json_encode(["status" => false, "message" => "Gagal menyimpan data: " . $conn->error]);
}

$conn->close();
?>
