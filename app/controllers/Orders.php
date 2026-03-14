<?php
class Orders extends Controller {

    private $model;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->model      = $this->model('OrderModel');
        $this->notifModel = $this->model('NotificationModel');
    }

    public function index() {
        $stats  = $this->model->getStats();
        $orders = $this->model->getAll();
        $data = [
            'title'  => 'Orders',
            'stats'  => $stats,
            'orders' => $orders,
            'unread' => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('orders/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX — filter orders
    public function filter() {
        requireLogin();
        $status = sanitize($_GET['status'] ?? 'all');
        $search = sanitize($_GET['q']      ?? '');
        $orders = $this->model->getAll($status ?: null, $search ?: null);
        $html   = '';
        $statusMap = ['pending'=>'● Pending','shipped'=>'🚚 Shipped','delivered'=>'✓ Delivered','cancelled'=>'✕ Cancelled'];
        foreach ($orders as $o) {
            $statusText = $statusMap[$o->status] ?? $o->status;
            $html .= '<tr>
                <td class="mono text-accent5">'.$o->order_number.'</td>
                <td>'.$o->customer_name.'</td>
                <td><strong>$'.number_format($o->amount,2).'</strong></td>
                <td class="text-muted">'.date('M j, Y',strtotime($o->ordered_at)).'</td>
                <td class="text-muted">'.$o->items.' item'.($o->items>1?'s':'').'</td>
                <td><span class="status-pill '.$o->status.'">'.$statusText.'</span></td>
                <td><button class="btn btn-ghost btn-sm" onclick="viewOrder('.$o->id.')">Details</button></td>
            </tr>';
        }
        jsonResponse(['success'=>true,'html'=>$html,'count'=>count($orders)]);
    }

    // AJAX POST — update status
    public function updateStatus() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $id     = (int)($_POST['id'] ?? 0);
        $status = sanitize($_POST['status'] ?? '');
        $allowed = ['pending','shipped','delivered','cancelled'];
        if (!in_array($status, $allowed)) jsonResponse(['success'=>false,'message'=>'Invalid status.'],422);
        $this->model->updateStatus($id, $status);
        jsonResponse(['success'=>true,'message'=>'Order status updated.']);
    }

    // AJAX — get order detail
    public function show() {
        requireLogin();
        $id  = (int)($_GET['id'] ?? 0);
        $row = $this->model->getById($id);
        if (!$row) jsonResponse(['success'=>false,'message'=>'Not found.'],404);
        jsonResponse(['success'=>true,'data'=>$row]);
    }
}
