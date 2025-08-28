<?php
// src/Models/UserModel.php
require_once __DIR__ . '/../Database/DB.php';

class UserModel {
    private mysqli $db;
    public function __construct() { $this->db = DB::conn(); }

    public function create(string $name, string $email, string $password_hash, string $role = 'viewer'): int {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare('INSERT INTO users (name,email,password,role,created_at,updated_at) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param('ssssss', $name, $email, $password_hash, $role, $now, $now);
        $stmt->execute();
        return (int)$this->db->insert_id;
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT id,name,email,password,role,created_at,updated_at FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return $res ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id,name,email,role,created_at,updated_at FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return $res ?: null;
    }

    public function allWithCounts(): array {
        $sql = 'SELECT u.id,u.name,u.email,u.role,u.created_at,u.updated_at, COUNT(p.id) as posts_count
                FROM users u LEFT JOIN posts p ON p.author_id = u.id AND p.deleted_at IS NULL
                GROUP BY u.id ORDER BY u.created_at DESC';
        $res = $this->db->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function all(): array {
        $res = $this->db->query('SELECT id,name,email,role,created_at,updated_at FROM users');
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }
}
