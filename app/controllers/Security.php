<?php
class Security extends Controller {

    private $secModel;
    private $userModel;
    private $notifModel;

    public function __construct() {
        requireLogin();
        $this->secModel   = $this->model('SecurityModel');
        $this->userModel  = $this->model('User');
        $this->notifModel = $this->model('NotificationModel');
    }

    public function index() {
        $history  = $this->secModel->getLoginHistory(10);
        $sessions = $this->secModel->getActiveSessions();
        $data = [
            'title'    => 'Security',
            'history'  => $history,
            'sessions' => $sessions,
            'unread'   => $this->notifModel->getUnreadCount(),
        ];
        $this->view('layouts/header', $data);
        $this->view('layouts/sidebar', $data);
        $this->view('security/index', $data);
        $this->view('layouts/footer', $data);
    }

    // AJAX POST — change password
    public function changePassword() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!password_verify($current, $user->password)) {
            jsonResponse(['success'=>false,'errors'=>['current_password'=>'Current password is incorrect.']],422);
        }
        if (strlen($new) < 8) {
            jsonResponse(['success'=>false,'errors'=>['new_password'=>'Password must be at least 8 characters.']],422);
        }
        if ($new !== $confirm) {
            jsonResponse(['success'=>false,'errors'=>['confirm_password'=>'Passwords do not match.']],422);
        }
        $hash = password_hash($new, PASSWORD_BCRYPT, ['cost'=>12]);
        $this->userModel->updatePassword($_SESSION['user_id'], $hash);
        jsonResponse(['success'=>true,'message'=>'Password updated successfully.']);
    }

    // AJAX POST — revoke other sessions
    public function revokeSessions() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false],405);
        csrf_verify();
        $this->secModel->revokeOtherSessions($_SESSION['user_id']);
        jsonResponse(['success'=>true,'message'=>'All other sessions revoked.']);
    }
}
