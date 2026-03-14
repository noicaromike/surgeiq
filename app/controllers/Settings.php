<?php
class Settings extends Controller {

    private $settingsModel;
    private $userModel;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->settingsModel = $this->model('SettingsModel');
        $this->userModel     = $this->model('User');
        $this->notifModel    = $this->model('NotificationModel');
    }

    public function index() {
        $user     = $this->userModel->findById($_SESSION['user_id']);
        $settings = $this->settingsModel->getAll($_SESSION['user_id']);
        $data = [
            'title'    => 'Settings',
            'user'     => $user,
            'settings' => $settings,
            'unread'   => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('settings/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX POST — save profile
    public function saveProfile() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $name  = sanitize($_POST['name']  ?? '');
        $email = sanitize($_POST['email'] ?? '');
        if (empty($name))  jsonResponse(['success'=>false,'errors'=>['name'=>'Name required.']],422);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(['success'=>false,'errors'=>['email'=>'Valid email required.']],422);
        $this->userModel->updateProfile($_SESSION['user_id'], $name, $email);
        $_SESSION['user_name']  = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_initials'] = strtoupper(implode('', array_map(fn($w) => $w[0], explode(' ', $name))));
        jsonResponse(['success'=>true,'message'=>'Profile updated.','initials'=>$_SESSION['user_initials']]);
    }

    // AJAX POST — save notification prefs
    public function saveNotifications() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $keys = ['notify_signups','notify_churn','notify_milestones','notify_invoices','notify_digest'];
        $pairs = [];
        foreach ($keys as $k) { $pairs[$k] = isset($_POST[$k]) ? '1' : '0'; }
        $this->settingsModel->setBulk($_SESSION['user_id'], $pairs);
        jsonResponse(['success'=>true,'message'=>'Preferences saved.']);
    }

    // AJAX POST — save appearance
    public function saveAppearance() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $pairs = [
            'theme'        => sanitize($_POST['theme']        ?? 'dark'),
            'accent_color' => sanitize($_POST['accent_color'] ?? '#6c63ff'),
        ];
        $this->settingsModel->setBulk($_SESSION['user_id'], $pairs);
        jsonResponse(['success'=>true,'message'=>'Appearance saved.','data'=>$pairs]);
    }
}
