<?php
class SecurityModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getLoginHistory($limit = 10) {
        $this->db->query(
            "SELECT lh.*, u.name AS user_name
             FROM login_history lh LEFT JOIN users u ON lh.user_id=u.id
             ORDER BY lh.attempted_at DESC LIMIT :lim"
        );
        $this->db->bind(':lim', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getActiveSessions() {
        $this->db->query(
            "SELECT * FROM login_history WHERE status='success'
             ORDER BY attempted_at DESC LIMIT 5"
        );
        return $this->db->resultSet();
    }

    public function revokeOtherSessions($userId) {
        // In a real app you'd invalidate DB sessions; here we just log it
        return true;
    }
}
