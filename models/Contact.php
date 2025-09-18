<?php
require_once 'Database.php';

class Contact extends DatabaseModel {
    protected $table = 'contact_messages';

    public function getUnreadCount() {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = 'unread'";
        $stmt = $this->executeQuery($sql);
        return $stmt->fetchColumn();
    }

    public function markAsRead($id) {
        return $this->update($id, ['status' => 'read']);
    }

    public function sendMessage($data) {
        $requiredFields = ['name', 'email', 'message'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                throw new Exception("Field {$field} is required");
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        return $this->create([
            'name' => sanitize($data['name']),
            'email' => sanitize($data['email']),
            'subject' => sanitize($data['subject'] ?? ''),
            'message' => sanitize($data['message'])
        ]);
    }
}
?>