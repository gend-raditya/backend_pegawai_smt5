<?php
// ====== Header dasar ======
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// ====== Handle preflight request (CORS) ======
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ====== Import file utama ======
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PegawaiController.php';

// ====== Parsing URI untuk endpoint ======
$uri = explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'));
$endpoint = $uri[0] ?? '';  // contoh: 'auth' atau 'pegawai'
$action = $_GET['action'] ?? null;

// ====== Routing utama ======
switch ($endpoint) {
    case 'auth':
        $controller = new AuthController($conn);
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'POST') {
            if ($action === 'register') {
                $controller->register();
            } elseif ($action === 'login') {
                $controller->login();
            } else {
                echo json_encode(["error" => "Aksi auth tidak dikenali"]);
            }
        } else {
            echo json_encode(["error" => "Metode tidak diizinkan untuk auth"]);
        }
        break;

    case 'pegawai':
        $controller = new PegawaiController($conn);
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {
            case 'GET':
                $controller->index();
                break;
            case 'POST':
                $controller->store();
                break;
            case 'PUT':
                $controller->update();
                break;
            case 'DELETE':
                $controller->destroy();
                break;
            default:
                echo json_encode(["error" => "Metode tidak diizinkan untuk pegawai"]);
                break;
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Endpoint tidak ditemukan"]);
        break;
}
