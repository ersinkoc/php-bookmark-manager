<?php

class Bookmark {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById($id) {
        $stmt = $this->db->query("
            SELECT b.*, c.name as category_name, c.color as category_color, c.icon as category_icon,
                   GROUP_CONCAT(t.name) as tags
            FROM bookmarks b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN bookmark_tags bt ON b.id = bt.bookmark_id
            LEFT JOIN tags t ON bt.tag_id = t.id
            WHERE b.id = ?
            GROUP BY b.id
        ", [$id]);
        
        $bookmark = $stmt->fetch();
        
        if ($bookmark) {
            if ($bookmark['tags']) {
                $bookmark['tags'] = explode(',', $bookmark['tags']);
            } else {
                $bookmark['tags'] = [];
            }
            
            // Ensure description is empty string instead of null
            $bookmark['description'] = $bookmark['description'] ?? '';
        }
        
        return $bookmark;
    }

    public function findByUrl($url, $userId) {
        $stmt = $this->db->query("SELECT * FROM bookmarks WHERE url = ? AND user_id = ?", [$url, $userId]);
        $bookmark = $stmt->fetch();
        
        if ($bookmark) {
            // Ensure description is empty string instead of null
            $bookmark['description'] = $bookmark['description'] ?? '';
        }
        
        return $bookmark;
    }

    public function findAll($userId, $filters = []) {
        $sql = "
            SELECT b.*, c.name as category_name, c.color as category_color, c.icon as category_icon,
                   GROUP_CONCAT(t.name) as tags
            FROM bookmarks b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN bookmark_tags bt ON b.id = bt.bookmark_id
            LEFT JOIN tags t ON bt.tag_id = t.id
            WHERE b.user_id = ? AND b.is_archived = 0
        ";
        
        $params = [$userId];
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND b.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['favorite'])) {
            $sql .= " AND b.is_favorite = 1";
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (b.title LIKE ? OR b.description LIKE ? OR b.url LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['tag'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM bookmark_tags bt2 
                JOIN tags t2 ON bt2.tag_id = t2.id 
                WHERE bt2.bookmark_id = b.id AND t2.name = ?
            )";
            $params[] = $filters['tag'];
        }
        
        $sql .= " GROUP BY b.id";
        
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'title':
                    $sql .= " ORDER BY b.title ASC";
                    break;
                case 'date_desc':
                    $sql .= " ORDER BY b.created_at DESC";
                    break;
                case 'date_asc':
                    $sql .= " ORDER BY b.created_at ASC";
                    break;
                case 'visits':
                    $sql .= " ORDER BY b.visit_count DESC";
                    break;
                default:
                    $sql .= " ORDER BY b.created_at DESC";
            }
        } else {
            $sql .= " ORDER BY b.created_at DESC";
        }
        
        $stmt = $this->db->query($sql, $params);
        $bookmarks = $stmt->fetchAll();
        
        foreach ($bookmarks as &$bookmark) {
            if ($bookmark['tags']) {
                $bookmark['tags'] = explode(',', $bookmark['tags']);
            } else {
                $bookmark['tags'] = [];
            }
            
            // Ensure description is empty string instead of null
            $bookmark['description'] = $bookmark['description'] ?? '';
        }
        
        return $bookmarks;
    }

    public function findWithPagination($userId, $filters = [], $page = 1, $perPage = 12) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "
            SELECT b.*, c.name as category_name, c.color as category_color, c.icon as category_icon,
                   GROUP_CONCAT(t.name) as tags
            FROM bookmarks b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN bookmark_tags bt ON b.id = bt.bookmark_id
            LEFT JOIN tags t ON bt.tag_id = t.id
            WHERE b.user_id = ? AND b.is_archived = 0
        ";
        
        $params = [$userId];
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND b.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['favorite'])) {
            $sql .= " AND b.is_favorite = 1";
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (b.title LIKE ? OR b.description LIKE ? OR b.url LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['tag'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM bookmark_tags bt2 
                JOIN tags t2 ON bt2.tag_id = t2.id 
                WHERE bt2.bookmark_id = b.id AND t2.name = ?
            )";
            $params[] = $filters['tag'];
        }
        
        $sql .= " GROUP BY b.id";
        
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'title':
                    $sql .= " ORDER BY b.title ASC";
                    break;
                case 'date_desc':
                    $sql .= " ORDER BY b.created_at DESC";
                    break;
                case 'date_asc':
                    $sql .= " ORDER BY b.created_at ASC";
                    break;
                case 'visits':
                    $sql .= " ORDER BY b.visit_count DESC";
                    break;
                default:
                    $sql .= " ORDER BY b.created_at DESC";
            }
        } else {
            $sql .= " ORDER BY b.created_at DESC";
        }
        
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $stmt = $this->db->query($sql, $params);
        $bookmarks = $stmt->fetchAll();
        
        foreach ($bookmarks as &$bookmark) {
            if ($bookmark['tags']) {
                $bookmark['tags'] = explode(',', $bookmark['tags']);
            } else {
                $bookmark['tags'] = [];
            }
            
            // Ensure description is empty string instead of null
            $bookmark['description'] = $bookmark['description'] ?? '';
        }
        
        return $bookmarks;
    }

    public function countTotal($userId, $filters = []) {
        $sql = "
            SELECT COUNT(DISTINCT b.id) as total
            FROM bookmarks b
            LEFT JOIN bookmark_tags bt ON b.id = bt.bookmark_id
            LEFT JOIN tags t ON bt.tag_id = t.id
            WHERE b.user_id = ? AND b.is_archived = 0
        ";
        
        $params = [$userId];
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND b.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['favorite'])) {
            $sql .= " AND b.is_favorite = 1";
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (b.title LIKE ? OR b.description LIKE ? OR b.url LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['tag'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM bookmark_tags bt2 
                JOIN tags t2 ON bt2.tag_id = t2.id 
                WHERE bt2.bookmark_id = b.id AND t2.name = ?
            )";
            $params[] = $filters['tag'];
        }
        
        $stmt = $this->db->query($sql, $params);
        $result = $stmt->fetch();
        
        return $result['total'];
    }

    public function create($data) {
        $this->db->beginTransaction();
        
        try {
            $bookmarkId = $this->db->insert('bookmarks', [
                'user_id' => $data['user_id'],
                'category_id' => $data['category_id'] ?? null,
                'url' => $data['url'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'favicon' => $data['favicon'] ?? null,
                'is_favorite' => $data['is_favorite'] ?? 0,
                'notes' => $data['notes'] ?? null
            ]);
            
            if (!empty($data['tags'])) {
                $this->syncTags($bookmarkId, $data['tags']);
            }
            
            $this->db->commit();
            return $bookmarkId;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function update($id, $data) {
        $this->db->beginTransaction();
        
        try {
            $updateData = [
                'category_id' => $data['category_id'] ?? null,
                'url' => $data['url'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'favicon' => $data['favicon'] ?? null,
                'is_favorite' => $data['is_favorite'] ?? 0,
                'notes' => $data['notes'] ?? null,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->update('bookmarks', $updateData, 'id = ? AND user_id = ?', [$id, $data['user_id']]);
            
            if (isset($data['tags'])) {
                $this->syncTags($id, $data['tags']);
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function delete($id, $userId) {
        return $this->db->delete('bookmarks', 'id = ? AND user_id = ?', [$id, $userId]);
    }

    public function toggleFavorite($id, $userId) {
        $bookmark = $this->findById($id);
        
        if (!$bookmark || $bookmark['user_id'] != $userId) {
            return false;
        }
        
        $newFavorite = $bookmark['is_favorite'] ? 0 : 1;
        
        return $this->db->update('bookmarks', 
            ['is_favorite' => $newFavorite], 
            'id = ? AND user_id = ?', 
            [$id, $userId]
        );
    }

    public function incrementVisitCount($id) {
        $this->db->query("UPDATE bookmarks SET visit_count = visit_count + 1 WHERE id = ?", [$id]);
    }

    public function getStats($userId) {
        $stats = [];
        
        $stats['total'] = $this->db->query("SELECT COUNT(*) as count FROM bookmarks WHERE user_id = ? AND is_archived = 0", [$userId])->fetch()['count'];
        $stats['favorites'] = $this->db->query("SELECT COUNT(*) as count FROM bookmarks WHERE user_id = ? AND is_favorite = 1 AND is_archived = 0", [$userId])->fetch()['count'];
        $stats['recent'] = $this->db->query("SELECT COUNT(*) as count FROM bookmarks WHERE user_id = ? AND created_at >= datetime('now', '-7 days') AND is_archived = 0", [$userId])->fetch()['count'];
        
        $stats['by_category'] = $this->db->query("
            SELECT c.name, c.color, COUNT(b.id) as count
            FROM categories c
            LEFT JOIN bookmarks b ON c.id = b.category_id AND b.user_id = ? AND b.is_archived = 0
            GROUP BY c.id, c.name, c.color
            ORDER BY count DESC
        ", [$userId])->fetchAll();
        
        $stats['popular_tags'] = $this->db->query("
            SELECT t.name, COUNT(bt.bookmark_id) as count
            FROM tags t
            JOIN bookmark_tags bt ON t.id = bt.tag_id
            JOIN bookmarks b ON bt.bookmark_id = b.id
            WHERE b.user_id = ? AND b.is_archived = 0
            GROUP BY t.id, t.name
            ORDER BY count DESC
            LIMIT 10
        ", [$userId])->fetchAll();
        
        return $stats;
    }

    private function syncTags($bookmarkId, $tags) {
        $this->db->delete('bookmark_tags', 'bookmark_id = ?', [$bookmarkId]);
        
        foreach ($tags as $tagName) {
            $tagName = trim($tagName);
            if (empty($tagName)) continue;
            
            $tag = $this->db->query("SELECT id FROM tags WHERE name = ?", [$tagName])->fetch();
            
            if (!$tag) {
                $tagId = $this->db->insert('tags', ['name' => $tagName]);
            } else {
                $tagId = $tag['id'];
            }
            
            $this->db->insert('bookmark_tags', [
                'bookmark_id' => $bookmarkId,
                'tag_id' => $tagId
            ]);
        }
    }

    public function getAllTags($userId) {
        return $this->db->query("
            SELECT DISTINCT t.name, COUNT(bt.bookmark_id) as count
            FROM tags t
            JOIN bookmark_tags bt ON t.id = bt.tag_id
            JOIN bookmarks b ON bt.bookmark_id = b.id
            WHERE b.user_id = ? AND b.is_archived = 0
            GROUP BY t.id, t.name
            ORDER BY t.name ASC
        ", [$userId])->fetchAll();
    }

    public function deleteAll($userId) {
        $this->db->beginTransaction();
        
        try {
            // Delete all bookmark tags for this user
            $this->db->query("
                DELETE FROM bookmark_tags 
                WHERE bookmark_id IN (
                    SELECT id FROM bookmarks WHERE user_id = ?
                )
            ", [$userId]);
            
            // Delete all bookmarks for this user
            $this->db->query("DELETE FROM bookmarks WHERE user_id = ?", [$userId]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getPopularBookmarks($userId, $limit = 10) {
        $sql = "
            SELECT b.*, c.name as category_name, c.color as category_color, c.icon as category_icon,
                   GROUP_CONCAT(t.name) as tags
            FROM bookmarks b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN bookmark_tags bt ON b.id = bt.bookmark_id
            LEFT JOIN tags t ON bt.tag_id = t.id
            WHERE b.user_id = ? AND b.is_archived = 0
            GROUP BY b.id
            ORDER BY b.visit_count DESC, b.created_at DESC
            LIMIT ?
        ";
        
        $stmt = $this->db->query($sql, [$userId, $limit]);
        $bookmarks = $stmt->fetchAll();
        
        foreach ($bookmarks as &$bookmark) {
            if ($bookmark['tags']) {
                $bookmark['tags'] = explode(',', $bookmark['tags']);
            } else {
                $bookmark['tags'] = [];
            }
            
            // Ensure description is empty string instead of null
            $bookmark['description'] = $bookmark['description'] ?? '';
        }
        
        return $bookmarks;
    }

    public function getRecentBookmarks($userId, $limit = 10) {
        $sql = "
            SELECT b.*, c.name as category_name, c.color as category_color, c.icon as category_icon,
                   GROUP_CONCAT(t.name) as tags
            FROM bookmarks b
            LEFT JOIN categories c ON b.category_id = c.id
            LEFT JOIN bookmark_tags bt ON b.id = bt.bookmark_id
            LEFT JOIN tags t ON bt.tag_id = t.id
            WHERE b.user_id = ? AND b.is_archived = 0
            GROUP BY b.id
            ORDER BY b.created_at DESC
            LIMIT ?
        ";
        
        $stmt = $this->db->query($sql, [$userId, $limit]);
        $bookmarks = $stmt->fetchAll();
        
        foreach ($bookmarks as &$bookmark) {
            if ($bookmark['tags']) {
                $bookmark['tags'] = explode(',', $bookmark['tags']);
            } else {
                $bookmark['tags'] = [];
            }
            
            // Ensure description is empty string instead of null
            $bookmark['description'] = $bookmark['description'] ?? '';
        }
        
        return $bookmarks;
    }
}