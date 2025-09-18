<?php
require_once 'Database.php';

class Download extends DatabaseModel {
    protected $table = 'downloads';

    public function getActiveDownloads($limit = null) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function incrementDownloadCount($id) {
        $sql = "UPDATE {$this->table} SET download_count = download_count + 1 WHERE id = ?";
        $this->executeQuery($sql, [$id]);
    }

    public function formatFileSize($bytes) {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
?>