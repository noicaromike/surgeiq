<?php
class Dashboard extends Controller {

    private $model;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->model      = $this->model('DashboardModel');
        $this->notifModel = $this->model('NotificationModel');
    }

    public function index() {
        $stats    = $this->model->getStats();
        $customers= $this->model->getRecentCustomers(5);
        $activity = $this->model->getRecentActivity(6);
        $sources  = $this->model->getTrafficSources();
        $revenue  = $this->model->getRevenueChart();

        // Build chart arrays
        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $revenueData = array_fill(0, 12, 0);
        foreach ($revenue as $r) { $revenueData[(int)$r->month - 1] = (float)$r->revenue; }

        $data = [
            'title'       => 'Dashboard',
            'stats'       => $stats,
            'customers'   => $customers,
            'activity'    => $activity,
            'sources'     => $sources,
            'revenueLabels'=> json_encode($months),
            'revenueData' => json_encode($revenueData),
            'unread'      => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('dashboard/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX — quick stats refresh
    public function stats() {
        requireLogin();
        jsonResponse(['success' => true, 'data' => $this->model->getStats()]);
    }
}
