<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            echo json_encode(["error" => "Semua field wajib diisi"]);
            return;
        }

        $user = new User($this->conn);
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        
        if ($user->register()) {
            echo json_encode(["message" => "Register berhasil"]);
        } else {
            echo json_encode(["error" => "Gagal register"]);
        }
    }

    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['email']) || empty($data['password'])) {
            echo json_encode(["error" => "Email dan password wajib diisi"]);
            return;
        }

        $user = new User($this->conn);
        $login = $user->login($data['email'], $data['password']);
        if ($login) {
            echo json_encode([
                "message" => "Login berhasil",
                "user" => $login,
                "token" => base64_encode($login['email'])
            ]);
        } else {
            echo json_encode(["error" => "Email atau password salah"]);
        }
    }
}
