<?php
class DashboardModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getStats() {
        // Total revenue (sum of paid invoices this month)
        $this->db->query("SELECT COALESCE(SUM(amount),0) AS total FROM invoices WHERE status='paid' AND MONTH(paid_at)=MONTH(CURDATE()) AND YEAR(paid_at)=YEAR(CURDATE())");
        $revenue = $this->db->single()->total;

        // Active users
        $this->db->query("SELECT COUNT(*) AS cnt FROM customers WHERE status='active'");
        $active = $this->db->single()->cnt;

        // Churn rate
        $this->db->query("SELECT COUNT(*) AS total FROM customers");
        $total = $this->db->single()->total;
        $this->db->query("SELECT COUNT(*) AS churned FROM customers WHERE status='churned'");
        $churned = $this->db->single()->churned;
        $churnRate = $total > 0 ? round(($churned / $total) * 100, 1) : 0;

        // Unread notifications
        $this->db->query("SELECT COUNT(*) AS cnt FROM notifications WHERE is_read=0");
        $unread = $this->db->single()->cnt;

        return [
            'revenue'    => $revenue,
            'active_users' => $active,
            'churn_rate'   => $churnRate,
            'unread_notif' => $unread,
        ];
    }

    public function getRecentCustomers($limit = 5) {
        $this->db->query(
            "SELECT * FROM customers ORDER BY created_at DESC LIMIT :lim"
        );
        $this->db->bind(':lim', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getRecentActivity($limit = 6) {
        $this->db->query(
            "SELECT * FROM notifications ORDER BY created_at DESC LIMIT :lim"
        );
        $this->db->bind(':lim', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getRevenueChart() {
        $this->db->query(
            "SELECT MONTH(paid_at) AS month, SUM(amount) AS revenue
             FROM invoices WHERE status='paid' AND YEAR(paid_at)=YEAR(CURDATE())
             GROUP BY MONTH(paid_at) ORDER BY month"
        );
        return $this->db->resultSet();
    }

    public function getTrafficSources() {
        // Static for demo — replace with real source tracking
        return [
            ['label' => 'Organic', 'value' => 68, 'count' => '34.1k', 'color' => '#6c63ff'],
            ['label' => 'Direct',  'value' => 18, 'count' => '9.0k',  'color' => '#38bdf8'],
            ['label' => 'Social',  'value' => 9,  'count' => '4.5k',  'color' => '#ff6584'],
            ['label' => 'Referral','value' => 5,  'count' => '2.5k',  'color' => '#f9ca24'],
        ];
    }
}
