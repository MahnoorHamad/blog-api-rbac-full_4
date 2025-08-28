<?php
// src/Database/ActionLogger.php
require_once __DIR__ . '/DB.php';

class ActionLogger {
    public static function log(int $userId, string $action, ?int $targetId = null, string $details = null): void {
        $db = DB::conn();
        $stmt = $db->prepare('INSERT INTO action_logs (user_id, action, target_id, details, created_at) VALUES (?,?,?,?,?)');
        $now = date('Y-m-d H:i:s');
        $stmt->bind_param('isiss', $userId, $action, $targetId, $details, $now);
        $stmt->execute();
    }
}
