<?php

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->query("SELECT * FROM categories WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        return $this->db->insert('categories', [
            'name' => $data['name'],
            'color' => $data['color'] ?? '#3B82F6',
            'icon' => $data['icon'] ?? null
        ]);
    }

    public function update($id, $data) {
        $updateData = [];
        
        if (isset($data['name'])) {
            $updateData['name'] = $data['name'];
        }
        
        if (isset($data['color'])) {
            $updateData['color'] = $data['color'];
        }
        
        if (isset($data['icon'])) {
            $updateData['icon'] = $data['icon'];
        }
        
        return $this->db->update('categories', $updateData, 'id = ?', [$id]);
    }

    public function delete($id) {
        $this->db->query("UPDATE bookmarks SET category_id = NULL WHERE category_id = ?", [$id]);
        return $this->db->delete('categories', 'id = ?', [$id]);
    }

    public function getBookmarkCount($categoryId, $userId = null) {
        $sql = "SELECT COUNT(*) as count FROM bookmarks WHERE category_id = ? AND is_archived = 0";
        $params = [$categoryId];
        
        if ($userId) {
            $sql .= " AND user_id = ?";
            $params[] = $userId;
        }
        
        return $this->db->query($sql, $params)->fetch()['count'];
    }

    public function findWithBookmarkCount($userId) {
        return $this->db->query("
            SELECT c.*, COUNT(b.id) as bookmark_count
            FROM categories c
            LEFT JOIN bookmarks b ON c.id = b.category_id AND b.user_id = ? AND b.is_archived = 0
            GROUP BY c.id, c.name, c.color, c.icon
            ORDER BY c.name ASC
        ", [$userId])->fetchAll();
    }

    public function deleteAll($userId) {
        return $this->db->delete('categories', 'user_id = ?', [$userId]);
    }
}