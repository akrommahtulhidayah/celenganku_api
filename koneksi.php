<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Mengatasi preflight request untuk CORS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = "localhost";
$user = "root";
$pass = ""; // Default password Laragon kosong
$db   = "db_celenganku";

$kon = new mysqli($host, $user, $pass, $db);

if ($kon->connect_error) {
    echo json_encode(["status" => false, "message" => "Koneksi gagal: " . $kon->connect_error]);
    exit();
}
?>