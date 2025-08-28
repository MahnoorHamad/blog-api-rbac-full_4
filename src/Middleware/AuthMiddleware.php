<?php
// src/Middleware/AuthMiddleware.php
require_once __DIR__ . '/../Database/JWT.php';

class AuthMiddleware {
    public static function authenticate(): ?array {
        $headers = getallheaders();
        if (!isset($headers['Authorization']) && !isset($headers['authorization'])) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['status'=>'error','message'=>'Missing Authorization header']);
            return null;
        }
        $auth = $headers['Authorization'] ?? $headers['authorization'];
        if (!preg_match('/Bearer\s+(.*)$/i', $auth, $matches)) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['status'=>'error','message'=>'Invalid Authorization header']);
            return null;
        }
        $token = $matches[1];
        $payload = JWT::decode($token);
        if (!$payload) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['status'=>'error','message'=>'Invalid or expired token']);
            return null;
        }
        if (isset($payload['exp']) && time() > (int)$payload['exp']) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['status'=>'error','message'=>'Token expired']);
            return null;
        }
        return $payload;
    }
}
