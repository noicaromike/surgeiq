<?php
class Analytics extends Controller {

    private $model;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->model      = $this->model('AnalyticsModel');
        $this->notifModel = $this->model('NotificationModel');
    }

    public function index() {
        $stats   = $this->model->getStats();
        $daily   = $this->model->getDailyVisitors(7);
        $bounce  = $this->model->getBounceWeekly();
        $pages   = $this->model->getTopPages();
        $geo     = $this->model->getGeoBreakdown();

        $data = [
            'title'         => 'Analytics',
            'stats'         => $stats,
            'chartLabels'   => json_encode($daily['labels']),
            'chartVisitors' => json_encode($daily['visitors']),
            'chartSignups'  => json_encode($daily['signups']),
            'bounceLabels'  => json_encode($bounce['labels']),
            'bounceRates'   => json_encode($bounce['rates']),
            'topPages'      => $pages,
            'geo'           => $geo,
            'unread'        => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('analytics/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX — refresh chart data
    public function chartData() {
        requireLogin();
        $days  = isset($_GET['days']) ? (int)$_GET['days'] : 7;
        $daily = $this->model->getDailyVisitors($days);
        jsonResponse(['success' => true, 'data' => $daily]);
    }
}
