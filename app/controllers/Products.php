<?php
class Products extends Controller {

    private $model;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->model      = $this->model('ProductModel');
        $this->notifModel = $this->model('NotificationModel');
    }

    public function index() {
        $products = $this->model->getAll();
        $data = [
            'title'    => 'Products',
            'products' => $products,
            'unread'   => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('products/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX — filter by category
    public function filter() {
        requireLogin();
        $cat      = sanitize($_GET['category'] ?? 'all');
        $products = $this->model->getAll($cat);
        $html     = '';
        $statusColors = ['active'=>'rgba(67,233,123,0.15)','paused'=>'rgba(139,143,168,0.15)','archived'=>'rgba(255,101,132,0.15)'];
        $statusText   = ['active'=>'● Active','paused'=>'⏸ Paused','archived'=>'✕ Archived'];
        foreach ($products as $p) {
            $trend    = $p->subscribers > 500 ? '<span class="text-green">▲ trending</span>' : '<span class="text-muted">stable</span>';
            $html .= '<div class="product-card card" data-category="'.$p->category.'" data-id="'.$p->id.'">
                <div class="product-card-header">
                    <div class="product-icon">'.$p->icon.'</div>
                    <span class="status-pill '.($p->status).'">'.($statusText[$p->status]??$p->status).'</span>
                </div>
                <div class="product-name">'.$p->name.'</div>
                <div class="product-desc">'.$p->description.'</div>
                <div class="product-price">$'.number_format($p->price,0).'<span class="product-billing">/'.$p->billing.'</span></div>
                <div class="mini-bar"><div class="mini-bar-fill" style="width:'.min(100,($p->subscribers/30)).'%;background:var(--gradient)"></div></div>
                <div class="product-footer">
                    <span class="text-muted">'.$p->subscribers.' subscribers</span>
                    '.$trend.'
                </div>
                <div class="product-actions">
                    <button class="btn btn-outline btn-sm" onclick="editProduct('.$p->id.')">Edit</button>
                    <button class="btn btn-ghost btn-sm text-danger" onclick="deleteProduct('.$p->id.')">Delete</button>
                </div>
            </div>';
        }
        jsonResponse(['success'=>true,'html'=>$html]);
    }

    // AJAX POST — store
    public function store() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $errors = $this->validate($_POST);
        if (!empty($errors)) jsonResponse(['success'=>false,'errors'=>$errors],422);
        $d = [
            'name'        => sanitize($_POST['name']),
            'description' => sanitize($_POST['description'] ?? ''),
            'category'    => sanitize($_POST['category']),
            'price'       => (float)$_POST['price'],
            'billing'     => sanitize($_POST['billing']),
            'status'      => 'active',
            'icon'        => sanitize($_POST['icon'] ?? '📦'),
        ];
        $this->model->create($d);
        jsonResponse(['success'=>true,'message'=>'Product created.']);
    }

    // AJAX GET — show for edit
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
        if (!empty($errors)) jsonResponse(['success'=>false,'errors'=>$errors],422);
        $d = [
            'name'        => sanitize($_POST['name']),
            'description' => sanitize($_POST['description'] ?? ''),
            'category'    => sanitize($_POST['category']),
            'price'       => (float)$_POST['price'],
            'billing'     => sanitize($_POST['billing']),
            'status'      => sanitize($_POST['status'] ?? 'active'),
        ];
        $this->model->update($id, $d);
        jsonResponse(['success'=>true,'message'=>'Product updated.']);
    }

    // AJAX POST — delete
    public function destroy() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $id = (int)($_POST['id'] ?? 0);
        $this->model->delete($id);
        jsonResponse(['success'=>true,'message'=>'Product deleted.']);
    }

    private function validate($p) {
        $e = [];
        if (empty($p['name']))     $e['name']     = 'Name required.';
        if (empty($p['category'])) $e['category'] = 'Category required.';
        if (!isset($p['price']) || !is_numeric($p['price'])) $e['price'] = 'Valid price required.';
        if (empty($p['billing']))  $e['billing']  = 'Billing period required.';
        return $e;
    }
}
