<?php
class Revenue extends Controller {

    private $model;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->model      = $this->model('RevenueModel');
        $this->notifModel = $this->model('NotificationModel');
    }

    public function index() {
        $stats    = $this->model->getStats();
        $chart    = $this->model->getMrrChart();
        $byPlan   = $this->model->getRevByPlan();
        $invoices = $this->model->getInvoices();

        $planLabels = $planData = $planColors = [];
        $colorMap   = ['Business'=>'#6c63ff','Pro'=>'#38bdf8','Starter'=>'#f9ca24'];
        foreach ($byPlan as $p) {
            $planLabels[] = $p->plan;
            $planData[]   = $p->total;
            $planColors[] = $colorMap[$p->plan] ?? '#a78bfa';
        }

        $data = [
            'title'       => 'Revenue',
            'stats'       => $stats,
            'mrrLabels'   => json_encode($chart['labels']),
            'mrrData'     => json_encode($chart['data']),
            'planLabels'  => json_encode($planLabels),
            'planData'    => json_encode($planData),
            'planColors'  => json_encode($planColors),
            'invoices'    => $invoices,
            'unread'      => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('revenue/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX — filter invoices
    public function filterInvoices() {
        requireLogin();
        $status   = sanitize($_GET['status'] ?? 'all');
        $invoices = $this->model->getInvoices($status);
        $html = '';
        foreach ($invoices as $inv) {
            $statusClass = $inv->status;
            $statusText  = ['paid'=>'✓ Paid','pending'=>'● Pending','overdue'=>'⚠ Overdue','cancelled'=>'✕ Cancelled'][$inv->status] ?? $inv->status;
            $html .= '<tr>
                <td class="mono text-accent">'.$inv->invoice_number.'</td>
                <td>'.$inv->customer_name.'</td>
                <td><strong>$'.number_format($inv->amount,2).'</strong></td>
                <td class="text-muted">'.date('M j, Y',strtotime($inv->issued_at)).'</td>
                <td class="'.($inv->status==='overdue'?'text-danger':'text-muted').'">'.date('M j, Y',strtotime($inv->due_at)).'</td>
                <td><span class="status-pill '.$statusClass.'">'.$statusText.'</span></td>
            </tr>';
        }
        jsonResponse(['success'=>true,'html'=>$html]);
    }
}
