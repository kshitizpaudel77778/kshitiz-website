<?php
require_once 'Database.php';

class Blog extends DatabaseModel {
    protected $table = 'blog_posts';

    public function getPublishedPosts($limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'published' ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBySlug($slug) {
        $sql = "SELECT * FROM {$this->table} WHERE slug = ? AND status = 'published'";
        $stmt = $this->executeQuery($sql, [$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function incrementViews($id) {
        $sql = "UPDATE {$this->table} SET views = views + 1 WHERE id = ?";
        $this->executeQuery($sql, [$id]);
    }

    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM {$this->table} WHERE status = 'published' AND category IS NOT NULL";
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>