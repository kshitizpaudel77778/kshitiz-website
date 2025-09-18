<?php
require_once 'Database.php';

class Portfolio extends DatabaseModel {
    protected $table = 'portfolio';

    public function getActiveProjects($limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategory($category) {
        $sql = "SELECT * FROM {$this->table} WHERE category = ? AND status = 'active'";
        $stmt = $this->executeQuery($sql, [$category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM {$this->table} WHERE status = 'active' AND category IS NOT NULL";
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>