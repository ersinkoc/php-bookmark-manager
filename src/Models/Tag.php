<?php

class Tag {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll() {
        $stmt = $this->db->query("SELECT * FROM tags ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->query("SELECT * FROM tags WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function findByName($name) {
        $stmt = $this->db->query("SELECT * FROM tags WHERE name = ?", [$name]);
        return $stmt->fetch();
    }

    public function create($name) {
        return $this->db->insert('tags', ['name' => $name]);
    }

    public function delete($id) {
        return $this->db->delete('tags', 'id = ?', [$id]);
    }

    public function getPopularTags($userId, $limit = 20) {
        return $this->db->query("
            SELECT t.name, COUNT(bt.bookmark_id) as count
            FROM tags t
            JOIN bookmark_tags bt ON t.id = bt.tag_id
            JOIN bookmarks b ON bt.bookmark_id = b.id
            WHERE b.user_id = ? AND b.is_archived = 0
            GROUP BY t.id, t.name
            ORDER BY count DESC
            LIMIT ?
        ", [$userId, $limit])->fetchAll();
    }

    public function search($query, $userId) {
        return $this->db->query("
            SELECT DISTINCT t.name, COUNT(bt.bookmark_id) as count
            FROM tags t
            JOIN bookmark_tags bt ON t.id = bt.tag_id
            JOIN bookmarks b ON bt.bookmark_id = b.id
            WHERE b.user_id = ? AND b.is_archived = 0 AND t.name LIKE ?
            GROUP BY t.id, t.name
            ORDER BY t.name ASC
        ", [$userId, '%' . $query . '%'])->fetchAll();
    }
}