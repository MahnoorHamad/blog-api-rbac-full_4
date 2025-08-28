<?php
// src/Database/DB.php
require_once __DIR__ . '/../../config/config.php';

class DB {
    public static function conn(): mysqli {
        static $mysqli = null;
        if ($mysqli === null) {
            $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
            if ($mysqli->connect_errno) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Database connection failed',
                    'error' => APP_DEBUG ? $mysqli->connect_error : null
                ], JSON_UNESCAPED_SLASHES);
                exit;
            }
            $mysqli->set_charset('utf8mb4');
        }
        return $mysqli;
    }
}
