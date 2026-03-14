<?php
class Customers extends Controller {

    private $model;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->model      = $this->model('CustomerModel');
        $this->notifModel = $this->model('NotificationModel');
    }

    public function index() {
        $stats     = $this->model->getStats();
        $customers = $this->model->getAll();
        $data = [
            'title'     => 'Customers',
            'stats'     => $stats,
            'customers' => $customers,
            'unread'    => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('customers/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX — filter/search
    public function search() {
        requireLogin();
        $status = sanitize($_GET['status'] ?? 'all');
        $search = sanitize($_GET['q']      ?? '');
        $rows   = $this->model->getAll($status ?: null, $search ?: null);
        $html   = '';
        foreach ($rows as $c) {
            $initials = strtoupper(($c->first_name[0] ?? '') . ($c->last_name[0] ?? ''));
            $colors   = ['active'=>'#43e97b,#38bdf8','trial'=>'#f9ca24,#ff6584','churned'=>'#ff6584,#a78bfa','paused'=>'#818cf8,#38bdf8'];
            $grad     = $colors[$c->status] ?? '#6c63ff,#a78bfa';
            $pillClass= $c->status;
            $pillText = ['active'=>'● Active','trial'=>'◐ Trial','churned'=>'✕ Churned','paused'=>'⏸ Paused'][$c->status] ?? $c->status;
            $html .= '<tr data-status="'.$c->status.'" data-id="'.$c->id.'">
                <td><div class="flex-cell"><div class="avatar sm" style="background:linear-gradient(135deg,'.$grad.');">'.$initials.'</div>
                <div><div class="fw6">'.$c->first_name.' '.$c->last_name.'</div>
                <div class="text-muted text-sm">'.$c->email.'</div></div></div></td>
                <td>'.$c->plan.'</td>
                <td><strong>$'.number_format($c->mrr,0).'</strong></td>
                <td class="text-muted">'.($c->country_flag ?? '').' '.($c->country ?? '-').'</td>
                <td class="text-muted text-sm">'.date('M j, Y', strtotime($c->joined_at)).'</td>
                <td><span class="status-pill '.$pillClass.'">'.$pillText.'</span></td>
                <td>
                  <button class="btn btn-outline btn-sm" onclick="openEditCustomer('.$c->id.')">Edit</button>
                  <button class="btn btn-ghost btn-sm text-danger" onclick="deleteCustomer('.$c->id.')">Del</button>
                </td></tr>';
        }
        jsonResponse(['success' => true, 'html' => $html, 'count' => count($rows)]);
    }

    // AJAX POST — create
    public function store() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $errors = $this->validate($_POST);
        if (!empty($errors)) jsonResponse(['success'=>false,'errors'=>$errors], 422);
        if ($this->model->emailExists(sanitize($_POST['email']))) {
            jsonResponse(['success'=>false,'errors'=>['email'=>'Email already exists.']], 422);
        }
        $d = ['first_name'=>sanitize($_POST['first_name']),'last_name'=>sanitize($_POST['last_name']),
              'email'=>sanitize($_POST['email']),'plan'=>sanitize($_POST['plan']),
              'country'=>sanitize($_POST['country'] ?? ''),'status'=>sanitize($_POST['status'] ?? 'trial')];
        $this->model->create($d);
        jsonResponse(['success'=>true,'message'=>'Customer added successfully.']);
    }

    // AJAX GET — get one for edit
    public function show() {
        requireLogin();
        $id  = (int)($_GET['id'] ?? 0);
        $row = $this->model->getById($id);
        if (!$row) jsonResponse(['success'=>false,'message'=>'Not found.'],404);
        jsonResponse(['success'=>true,'data'=>$row]);
    }

    // AJAX POST — update
    public function update() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $id     = (int)($_POST['id'] ?? 0);
        $errors = $this->validate($_POST);
        if (!empty($errors)) jsonResponse(['success'=>false,'errors'=>$errors], 422);
        if ($this->model->emailExists(sanitize($_POST['email']), $id)) {
            jsonResponse(['success'=>false,'errors'=>['email'=>'Email already in use.']], 422);
        }
        $d = ['first_name'=>sanitize($_POST['first_name']),'last_name'=>sanitize($_POST['last_name']),
              'email'=>sanitize($_POST['email']),'plan'=>sanitize($_POST['plan']),
              'status'=>sanitize($_POST['status'])];
        $this->model->update($id, $d);
        jsonResponse(['success'=>true,'message'=>'Customer updated.']);
    }

    // AJAX POST — delete
    public function destroy() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $id = (int)($_POST['id'] ?? 0);
        $this->model->delete($id);
        jsonResponse(['success'=>true,'message'=>'Customer deleted.']);
    }

    private function validate($p) {
        $e = [];
        if (empty($p['first_name'])) $e['first_name'] = 'First name required.';
        if (empty($p['last_name']))  $e['last_name']  = 'Last name required.';
        if (empty($p['email']) || !filter_var($p['email'],FILTER_VALIDATE_EMAIL)) $e['email'] = 'Valid email required.';
        if (empty($p['plan']))       $e['plan'] = 'Plan required.';
        return $e;
    }
}
