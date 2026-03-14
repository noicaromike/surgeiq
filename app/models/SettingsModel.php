<?php
class SettingsModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function get($userId, $key) {
        $this->db->query("SELECT value FROM settings WHERE user_id=:uid AND `key`=:key");
        $this->db->bind(':uid', $userId);
        $this->db->bind(':key', $key);
        $row = $this->db->single();
        return $row ? $row->value : null;
    }

    public function getAll($userId) {
        $this->db->query("SELECT `key`, value FROM settings WHERE user_id=:uid");
        $this->db->bind(':uid', $userId);
        $rows = $this->db->resultSet();
        $out = [];
        foreach ($rows as $r) { $out[$r->key] = $r->value; }
        return $out;
    }

    public function set($userId, $key, $value) {
        $this->db->query(
            "INSERT INTO settings (user_id, `key`, value) VALUES (:uid,:key,:val)
             ON DUPLICATE KEY UPDATE value=:val2"
        );
        $this->db->bind(':uid',  $userId);
        $this->db->bind(':key',  $key);
        $this->db->bind(':val',  $value);
        $this->db->bind(':val2', $value);
        return $this->db->execute();
    }

    public function setBulk($userId, array $pairs) {
        foreach ($pairs as $k => $v) { $this->set($userId, $k, $v); }
        return true;
    }
}
