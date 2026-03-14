<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // ── Find user by email ─────────────────────────
    public function findByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email AND is_active = 1 LIMIT 1');
        $this->db->bind(':email', $email);
        return $this->db->single();
    }

    public function findById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id LIMIT 1');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // ── Login attempt tracking ─────────────────────
    public function recordAttempt($identifier, $ip) {
        $this->db->query('INSERT INTO login_attempts (identifier, ip_address) VALUES (:id, :ip)');
        $this->db->bind(':id', $identifier);
        $this->db->bind(':ip', $ip);
        $this->db->execute();
    }

    public function getRecentAttempts($identifier, $ip) {
        $since = date('Y-m-d H:i:s', strtotime('-' . LOCKOUT_MINUTES . ' minutes'));
        $this->db->query(
            'SELECT COUNT(*) AS cnt FROM login_attempts
             WHERE (identifier = :id OR ip_address = :ip)
               AND attempted_at > :since'
        );
        $this->db->bind(':id',    $identifier);
        $this->db->bind(':ip',    $ip);
        $this->db->bind(':since', $since);
        $row = $this->db->single();
        return $row ? (int)$row->cnt : 0;
    }

    public function clearAttempts($identifier) {
        $this->db->query('DELETE FROM login_attempts WHERE identifier = :id');
        $this->db->bind(':id', $identifier);
        $this->db->execute();
    }

    // ── Login history ──────────────────────────────
    public function logHistory($userId, $email, $ip, $agent, $status) {
        $this->db->query(
            'INSERT INTO login_history (user_id, email, ip_address, user_agent, status)
             VALUES (:uid, :email, :ip, :agent, :status)'
        );
        $this->db->bind(':uid',    $userId);
        $this->db->bind(':email',  $email);
        $this->db->bind(':ip',     $ip);
        $this->db->bind(':agent',  $agent);
        $this->db->bind(':status', $status);
        $this->db->execute();
    }

    public function getLoginHistory($limit = 10) {
        $this->db->query(
            'SELECT lh.*, u.name FROM login_history lh
             LEFT JOIN users u ON lh.user_id = u.id
             ORDER BY lh.attempted_at DESC LIMIT :lim'
        );
        $this->db->bind(':lim', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // ── Remember-me token ─────────────────────────
    public function setRememberToken($userId, $token) {
        $this->db->query('UPDATE users SET remember_token = :token WHERE id = :id');
        $this->db->bind(':token', hash('sha256', $token));
        $this->db->bind(':id',    $userId);
        $this->db->execute();
    }

    public function findByRememberToken($token) {
        $this->db->query('SELECT * FROM users WHERE remember_token = :token AND is_active = 1 LIMIT 1');
        $this->db->bind(':token', hash('sha256', $token));
        return $this->db->single();
    }

    public function clearRememberToken($userId) {
        $this->db->query('UPDATE users SET remember_token = NULL WHERE id = :id');
        $this->db->bind(':id', $userId);
        $this->db->execute();
    }

    // ── Update profile ────────────────────────────
    public function updateProfile($id, $name, $email) {
        $this->db->query('UPDATE users SET name = :name, email = :email WHERE id = :id');
        $this->db->bind(':name',  $name);
        $this->db->bind(':email', $email);
        $this->db->bind(':id',    $id);
        return $this->db->execute();
    }

    public function updatePassword($id, $hash) {
        $this->db->query('UPDATE users SET password = :pw WHERE id = :id');
        $this->db->bind(':pw', $hash);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // ── Active sessions (stored in DB sessions table if needed) ──
    public function getActiveSessions() {
        // Simplified — returns login history as proxy for sessions
        return $this->getLoginHistory(5);
    }
}
