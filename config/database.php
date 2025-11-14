<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "api_user";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["message" => "Koneksi gagal: " . $e->getMessage()]);
    exit;
}
?>