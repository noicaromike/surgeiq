<?php
class RevenueModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getStats() {
        $this->db->query("SELECT COALESCE(SUM(amount),0) AS mrr FROM invoices WHERE status='paid' AND MONTH(paid_at)=MONTH(CURDATE()) AND YEAR(paid_at)=YEAR(CURDATE())");
        $mrr = $this->db->single()->mrr;
        $this->db->query("SELECT COALESCE(SUM(amount),0) AS overdue FROM invoices WHERE status='overdue'");
        $overdue = $this->db->single()->overdue;
        $this->db->query("SELECT COUNT(*) AS cnt FROM invoices WHERE status='overdue'");
        $overdueCount = $this->db->single()->cnt;
        $this->db->query("SELECT COALESCE(SUM(mrr),0) AS arpu FROM customers WHERE status='active'");
        $totalMrr = $this->db->single()->arpu;
        $this->db->query("SELECT COUNT(*) AS cnt FROM customers WHERE status='active'");
        $activeCount = $this->db->single()->cnt;
        $arpu = $activeCount > 0 ? round($totalMrr / $activeCount, 2) : 0;
        return [
            'mrr'           => $mrr,
            'arr'           => $mrr * 12,
            'arpu'          => $arpu,
            'outstanding'   => $overdue,
            'overdue_count' => $overdueCount,
        ];
    }

    public function getMrrChart() {
        $this->db->query(
            "SELECT MONTH(paid_at) AS month, SUM(amount) AS revenue
             FROM invoices WHERE status='paid' AND YEAR(paid_at)=YEAR(CURDATE())
             GROUP BY MONTH(paid_at) ORDER BY month"
        );
        $rows = $this->db->resultSet();
        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $data = array_fill(0, 12, 0);
        foreach ($rows as $r) { $data[(int)$r->month - 1] = (float)$r->revenue; }
        return ['labels' => $months, 'data' => $data];
    }

    public function getRevByPlan() {
        $this->db->query(
            "SELECT plan, COALESCE(SUM(mrr),0) AS total FROM customers WHERE status='active' GROUP BY plan"
        );
        $rows = $this->db->resultSet();
        return $rows;
    }

    public function getInvoices($status = null) {
        $sql = "SELECT i.*, CONCAT(c.first_name,' ',c.last_name) AS customer_name
                FROM invoices i JOIN customers c ON i.customer_id=c.id WHERE 1=1";
        if ($status && $status !== 'all') $sql .= " AND i.status = :status";
        $sql .= " ORDER BY i.issued_at DESC LIMIT 50";
        $this->db->query($sql);
        if ($status && $status !== 'all') $this->db->bind(':status', $status);
        return $this->db->resultSet();
    }
}
