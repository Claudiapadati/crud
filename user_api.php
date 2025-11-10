<?php
header("Content-Type: application/json");
require "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // ========== GET (Read) ==========
    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM users WHERE id=$id";
            $result = $conn->query($sql);
            echo json_encode($result->fetch_assoc());
        } else {
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            echo json_encode($users);
        }
        break;

    // ========== POST (Create) ==========
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['username']) || !isset($data['email']) || !isset($data['password'])) {
            echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
            exit;
        }

        $username = $conn->real_escape_string($data['username']);
        $email = $conn->real_escape_string($data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "User berhasil ditambahkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    // ========== PUT (Update) ==========
    case 'PUT':
        if (!isset($_GET['id'])) {
            echo json_encode(["status" => "error", "message" => "ID user tidak ditemukan"]);
            exit;
        }

        $id = intval($_GET['id']);
        $data = json_decode(file_get_contents("php://input"), true);
        $fields = [];

        if (isset($data['username'])) $fields[] = "username='" . $conn->real_escape_string($data['username']) . "'";
        if (isset($data['email'])) $fields[] = "email='" . $conn->real_escape_string($data['email']) . "'";
        if (isset($data['password'])) $fields[] = "password='" . password_hash($data['password'], PASSWORD_DEFAULT) . "'";

        if (count($fields) > 0) {
            $sql = "UPDATE users SET " . implode(",", $fields) . " WHERE id=$id";
            if ($conn->query($sql)) {
                echo json_encode(["status" => "success", "message" => "User berhasil diperbarui"]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Tidak ada data yang diubah"]);
        }
        break;

    // ========== DELETE (Delete) ==========
    case 'DELETE':
        if (!isset($_GET['id'])) {
            echo json_encode(["status" => "error", "message" => "ID user tidak ditemukan"]);
            exit;
        }

        $id = intval($_GET['id']);
        $sql = "DELETE FROM users WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "User berhasil dihapus"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Method tidak diizinkan"]);
        break;
}

$conn->close();
?>
