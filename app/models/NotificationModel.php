<?php
class NotificationModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll($unreadOnly = false) {
        $sql = "SELECT * FROM notifications";
        if ($unreadOnly) $sql .= " WHERE is_read=0";
        $sql .= " ORDER BY created_at DESC";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function getUnreadCount() {
        $this->db->query("SELECT COUNT(*) AS cnt FROM notifications WHERE is_read=0");
        return $this->db->single()->cnt;
    }

    public function markRead($id) {
        $this->db->query("UPDATE notifications SET is_read=1 WHERE id=:id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function markAllRead() {
        $this->db->query("UPDATE notifications SET is_read=1");
        return $this->db->execute();
    }

    public function getRecent($limit = 5) {
        $this->db->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT :lim");
        $this->db->bind(':lim', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
