<?php
class Notifications extends Controller {

    private $model;

    public function __construct() {
        requireLogin();
        $this->model = $this->model('NotificationModel');
    }

    public function index() {
        $notifications = $this->model->getAll();
        $data = [
            'title'         => 'Notifications',
            'notifications' => $notifications,
            'unread'        => $this->model->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('notifications/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX — mark one read
    public function markRead() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $id = (int)($_POST['id'] ?? 0);
        $this->model->markRead($id);
        jsonResponse(['success'=>true,'unread'=>(int)$this->model->getUnreadCount()]);
    }

    // AJAX — mark all read
    public function markAllRead() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $this->model->markAllRead();
        jsonResponse(['success'=>true,'message'=>'All marked as read.','unread'=>0]);
    }

    // AJAX — get recent for panel
    public function panel() {
        requireLogin();
        $items = $this->model->getRecent(5);
        jsonResponse(['success'=>true,'data'=>$items,'unread'=>(int)$this->model->getUnreadCount()]);
    }
}
