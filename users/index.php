<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../config/database.php";

// Ambil metode HTTP
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // 📖 READ (GET)
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data ? $data : ["message" => "User tidak ditemukan"]);
        } else {
            $stmt = $conn->query("SELECT * FROM users");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data);
        }
        break;

    // ➕ CREATE (POST)
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!isset($input['username'], $input['email'], $input['password'])) {
            echo json_encode(["message" => "Data tidak lengkap"]);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([
            $input['username'],
            $input['email'],
            password_hash($input['password'], PASSWORD_BCRYPT)
        ]);

        echo json_encode(["message" => "User berhasil ditambahkan"]);
        break;

    // ✏️ UPDATE (PUT)
    case 'PUT':
        if (!isset($_GET['id'])) {
            echo json_encode(["message" => "ID user tidak disediakan"]);
            exit;
        }

        $input = json_decode(file_get_contents("php://input"), true);
        $fields = [];
        $values = [];

        if (isset($input['username'])) {
            $fields[] = "username = ?";
            $values[] = $input['username'];
        }
        if (isset($input['email'])) {
            $fields[] = "email = ?";
            $values[] = $input['email'];
        }
        if (isset($input['password'])) {
            $fields[] = "password = ?";
            $values[] = password_hash($input['password'], PASSWORD_BCRYPT);
        }

        if (count($fields) > 0) {
            $values[] = $_GET['id'];
            $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute($values);
            echo json_encode(["message" => "User berhasil diperbarui"]);
        } else {
            echo json_encode(["message" => "Tidak ada data untuk diperbarui"]);
        }
        break;

    // ❌ DELETE
    case 'DELETE':
        if (!isset($_GET['id'])) {
            echo json_encode(["message" => "ID user tidak disediakan"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(["message" => "User berhasil dihapus"]);
        break;

    default:
        echo json_encode(["message" => "Metode tidak diizinkan"]);
        break;
}
?>