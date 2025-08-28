<?php
// src/Models/PostModel.php
require_once __DIR__ . '/../Database/DB.php';

class PostModel {
    private mysqli $db;
    public function __construct() { $this->db = DB::conn(); }

    public function create(array $data): int {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare('INSERT INTO posts (title,content,author_id,created_at,updated_at) VALUES (?,?,?,?,?)');
        $stmt->bind_param('ssiss', $data['title'], $data['content'], $data['author_id'], $now, $now);
        $stmt->execute();
        return (int)$this->db->insert_id;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id,title,content,author_id,created_at,updated_at,deleted_at FROM posts WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return $res ?: null;
    }

    public function update(int $id, array $data): bool {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare('UPDATE posts SET title = ?, content = ?, updated_at = ? WHERE id = ?');
        $stmt->bind_param('sssi', $data['title'], $data['content'], $now, $id);
        $stmt->execute();
        return $stmt->affected_rows >= 0;
    }

    public function softDelete(int $id): bool {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare('UPDATE posts SET deleted_at = ? WHERE id = ?');
        $stmt->bind_param('si', $now, $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function findAllPublic(): array {
        $res = $this->db->query('SELECT id,title,content,author_id,created_at,updated_at FROM posts WHERE deleted_at IS NULL ORDER BY created_at DESC');
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
