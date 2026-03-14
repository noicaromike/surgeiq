<?php
class AnalyticsModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getStats() {
        $this->db->query("SELECT SUM(visitors) AS visitors, SUM(signups) AS signups FROM analytics_daily WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
        $row = $this->db->single();
        $this->db->query("SELECT AVG(bounce_rate) AS bounce FROM analytics_daily WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
        $b = $this->db->single();
        $this->db->query("SELECT COUNT(*) AS total FROM customers");
        $total = $this->db->single()->total;
        $this->db->query("SELECT COUNT(*) AS paid FROM customers WHERE status='active'");
        $paid = $this->db->single()->paid;
        $conv = $total > 0 ? round(($paid / $total) * 100, 2) : 0;
        return [
            'visitors'    => $row->visitors ?? 0,
            'signups'     => $row->signups  ?? 0,
            'bounce_rate' => round($b->bounce ?? 0, 1),
            'conversion'  => $conv,
        ];
    }

    public function getDailyVisitors($days = 7) {
        $this->db->query(
            "SELECT date, visitors, signups FROM analytics_daily
             ORDER BY date DESC LIMIT :d"
        );
        $this->db->bind(':d', $days, PDO::PARAM_INT);
        $rows = array_reverse($this->db->resultSet());
        $labels = $visitors = $signups = [];
        foreach ($rows as $r) {
            $labels[]   = date('D', strtotime($r->date));
            $visitors[] = (int)$r->visitors;
            $signups[]  = (int)$r->signups;
        }
        return compact('labels', 'visitors', 'signups');
    }

    public function getBounceWeekly() {
        $this->db->query(
            "SELECT WEEK(date) AS wk, AVG(bounce_rate) AS rate
             FROM analytics_daily GROUP BY WEEK(date) ORDER BY wk DESC LIMIT 4"
        );
        $rows = array_reverse($this->db->resultSet());
        $labels = $rates = [];
        $i = 1;
        foreach ($rows as $r) { $labels[] = 'W'.$i++; $rates[] = round($r->rate, 1); }
        return compact('labels', 'rates');
    }

    public function getTopPages() {
        // Static demo data
        return [
            ['page' => '/dashboard', 'views' => 8420],
            ['page' => '/pricing',   'views' => 5200],
            ['page' => '/signup',    'views' => 4100],
            ['page' => '/blog',      'views' => 3300],
            ['page' => '/docs',      'views' => 2800],
        ];
    }

    public function getGeoBreakdown() {
        $this->db->query(
            "SELECT country, country_flag, COUNT(*) AS cnt FROM customers GROUP BY country, country_flag ORDER BY cnt DESC LIMIT 5"
        );
        return $this->db->resultSet();
    }
}
