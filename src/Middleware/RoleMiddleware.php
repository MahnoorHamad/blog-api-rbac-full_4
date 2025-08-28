<?php
// src/Middleware/RoleMiddleware.php
class RoleMiddleware {
    public static function ensureRole(array $user, array $allowedRoles): bool {
        if (!isset($user['role']) || !in_array($user['role'], $allowedRoles, true)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['status'=>'error','message'=>'Forbidden']);
            return false;
        }
        return true;
    }
}
