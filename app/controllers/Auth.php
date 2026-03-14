<?php
class Auth extends Controller {

    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    // GET /auth/login
    public function login() {
        requireGuest();
        $data = ['title' => 'Login', 'errors' => [], 'email' => ''];
        $this->view('auth/login', $data);
    }

    // POST /auth/login  (AJAX)
    public function loginPost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('auth/login');
        csrf_verify();

        $email    = sanitize($_POST['email']    ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        $ip       = getClientIp();
        $agent    = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

        $errors = [];

        // Basic validation
        if (empty($email))    $errors['email']    = 'Email is required.';
        if (empty($password)) $errors['password'] = 'Password is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';

        if (!empty($errors)) {
            jsonResponse(['success' => false, 'errors' => $errors], 422);
        }

        // Brute-force check
        $attempts = $this->userModel->getRecentAttempts($email, $ip);
        if ($attempts >= MAX_LOGIN_ATTEMPTS) {
            $this->userModel->logHistory(null, $email, $ip, $agent, 'blocked');
            jsonResponse([
                'success' => false,
                'message' => 'Too many failed attempts. Account locked for ' . LOCKOUT_MINUTES . ' minutes.',
                'locked'  => true,
            ], 429);
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            $this->userModel->recordAttempt($email, $ip);
            $this->userModel->logHistory($user->id ?? null, $email, $ip, $agent, 'failed');
            $remaining = MAX_LOGIN_ATTEMPTS - $attempts - 1;
            jsonResponse([
                'success' => false,
                'message' => 'Invalid email or password.' . ($remaining > 0 ? " {$remaining} attempt(s) left." : ''),
            ], 401);
        }

        // Success — clear attempts, start session
        $this->userModel->clearAttempts($email);
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user->id;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['user_email']= $user->email;
        $_SESSION['user_role'] = $user->role;
        $_SESSION['user_initials'] = strtoupper(implode('', array_map(fn($w) => $w[0], explode(' ', $user->name))));

        // Remember me — 30-day cookie
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->setRememberToken($user->id, $token);
            setcookie('remember_token', $token, [
                'expires'  => time() + 60 * 60 * 24 * 30,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Strict',
                'secure'   => isset($_SERVER['HTTPS']),
            ]);
        }

        $this->userModel->logHistory($user->id, $email, $ip, $agent, 'success');

        jsonResponse([
            'success'  => true,
            'message'  => 'Login successful.',
            'redirect' => URLROOT . '/dashboard',
        ]);
    }

    // GET /auth/logout
    public function logout() {
        // Clear remember cookie
        if (isset($_COOKIE['remember_token'])) {
            if (isset($_SESSION['user_id'])) {
                $this->userModel->clearRememberToken($_SESSION['user_id']);
            }
            setcookie('remember_token', '', time() - 3600, '/');
        }
        session_unset();
        session_destroy();
        // Redirect to landing page
        header('Location: ' . URLROOT);
        exit;
    }

    // POST /auth/checkRemember  — auto-login from cookie
    public function checkRemember() {
        if (!isLoggedIn() && isset($_COOKIE['remember_token'])) {
            $user = $this->userModel->findByRememberToken($_COOKIE['remember_token']);
            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user_id']       = $user->id;
                $_SESSION['user_name']     = $user->name;
                $_SESSION['user_email']    = $user->email;
                $_SESSION['user_role']     = $user->role;
                $_SESSION['user_initials'] = strtoupper(implode('', array_map(fn($w) => $w[0], explode(' ', $user->name))));
            }
        }
    }
}
