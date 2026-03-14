<?php
class CustomerModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getStats() {
        $this->db->query("SELECT COUNT(*) AS total FROM customers");
        $total = $this->db->single()->total;
        foreach (['active','trial','churned'] as $s) {
            $this->db->query("SELECT COUNT(*) AS cnt FROM customers WHERE status=:s");
            $this->db->bind(':s', $s);
            $stats[$s] = $this->db->single()->cnt;
        }
        return ['total' => $total] + $stats;
    }

    public function getAll($status = null, $search = null) {
        $sql = "SELECT * FROM customers WHERE 1=1";
        if ($status && $status !== 'all') $sql .= " AND status = :status";
        if ($search) $sql .= " AND (first_name LIKE :s OR last_name LIKE :s OR email LIKE :s)";
        $sql .= " ORDER BY created_at DESC";
        $this->db->query($sql);
        if ($status && $status !== 'all') $this->db->bind(':status', $status);
        if ($search) $this->db->bind(':s', '%'.$search.'%');
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM customers WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function create($d) {
        $mrr = ['Starter'=>49,'Pro'=>299,'Business'=>799][$d['plan']] ?? 49;
        $this->db->query(
            "INSERT INTO customers (first_name,last_name,email,plan,mrr,country,country_flag,status,joined_at)
             VALUES (:fn,:ln,:em,:plan,:mrr,:country,:flag,:status,:joined)"
        );
        $this->db->bind(':fn',      $d['first_name']);
        $this->db->bind(':ln',      $d['last_name']);
        $this->db->bind(':em',      $d['email']);
        $this->db->bind(':plan',    $d['plan']);
        $this->db->bind(':mrr',     $mrr);
        $this->db->bind(':country', $d['country'] ?? '');
        $this->db->bind(':flag',    $d['country_flag'] ?? '');
        $this->db->bind(':status',  $d['status'] ?? 'trial');
        $this->db->bind(':joined',  date('Y-m-d'));
        return $this->db->execute();
    }

    public function update($id, $d) {
        $mrr = ['Starter'=>49,'Pro'=>299,'Business'=>799][$d['plan']] ?? 49;
        $this->db->query(
            "UPDATE customers SET first_name=:fn, last_name=:ln, email=:em,
             plan=:plan, mrr=:mrr, status=:status WHERE id=:id"
        );
        $this->db->bind(':fn',     $d['first_name']);
        $this->db->bind(':ln',     $d['last_name']);
        $this->db->bind(':em',     $d['email']);
        $this->db->bind(':plan',   $d['plan']);
        $this->db->bind(':mrr',    $mrr);
        $this->db->bind(':status', $d['status']);
        $this->db->bind(':id',     $id);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM customers WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT id FROM customers WHERE email = :email";
        if ($excludeId) $sql .= " AND id != :eid";
        $this->db->query($sql);
        $this->db->bind(':email', $email);
        if ($excludeId) $this->db->bind(':eid', $excludeId);
        return $this->db->single() ? true : false;
    }
}
