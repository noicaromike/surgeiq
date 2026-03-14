<?php
class OrderModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getStats() {
        $stats = [];
        foreach (['total' => null, 'delivered' => 'delivered', 'pending' => 'pending', 'cancelled' => 'cancelled'] as $k => $s) {
            if ($k === 'total') {
                $this->db->query("SELECT COUNT(*) AS cnt FROM orders");
            } else {
                $this->db->query("SELECT COUNT(*) AS cnt FROM orders WHERE status=:s");
                $this->db->bind(':s', $s);
            }
            $stats[$k] = $this->db->single()->cnt;
        }
        return $stats;
    }

    public function getAll($status = null, $search = null) {
        $sql = "SELECT o.*, CONCAT(c.first_name,' ',c.last_name) AS customer_name
                FROM orders o JOIN customers c ON o.customer_id=c.id WHERE 1=1";
        if ($status && $status !== 'all') $sql .= " AND o.status = :status";
        if ($search) $sql .= " AND (o.order_number LIKE :s OR c.first_name LIKE :s OR c.last_name LIKE :s)";
        $sql .= " ORDER BY o.ordered_at DESC";
        $this->db->query($sql);
        if ($status && $status !== 'all') $this->db->bind(':status', $status);
        if ($search) $this->db->bind(':s', '%'.$search.'%');
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query(
            "SELECT o.*, CONCAT(c.first_name,' ',c.last_name) AS customer_name, p.name AS product_name
             FROM orders o
             JOIN customers c ON o.customer_id=c.id
             JOIN products  p ON o.product_id=p.id
             WHERE o.id=:id"
        );
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateStatus($id, $status) {
        $this->db->query("UPDATE orders SET status=:status WHERE id=:id");
        $this->db->bind(':status', $status);
        $this->db->bind(':id',     $id);
        return $this->db->execute();
    }
}
