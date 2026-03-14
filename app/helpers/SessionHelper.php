<?php
/*
 * Session Helper
 * Auth guard, flash messages, CSRF helpers
 */

// ── Start secure session ──────────────────────────
function session_start_secure() {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }

    // Idle timeout
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSION_LIFETIME) {
            session_unset();
            session_destroy();
            session_start();
        }
    }
    $_SESSION['last_activity'] = time();

    // Session fixation — regenerate ID periodically
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } elseif (time() - $_SESSION['created'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

// ── Auth guard ────────────────────────────────────
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('auth/login');
    }
}

function requireGuest() {
    if (isLoggedIn()) {
        redirect('dashboard');
    }
}

// ── Flash messages ────────────────────────────────
function flash($name = '', $message = '', $class = 'alert-success') {
    if (!empty($name)) {
        if (!empty($message) && empty($_SESSION[$name])) {
            $_SESSION[$name]       = $message;
            $_SESSION[$name.'_class'] = $class;
        } elseif (empty($message) && !empty($_SESSION[$name])) {
            $class   = !empty($_SESSION[$name.'_class']) ? $_SESSION[$name.'_class'] : '';
            $msg     = $_SESSION[$name];
            echo '<div class="flash-msg '.$class.'">'.$msg.'</div>';
            unset($_SESSION[$name]);
            unset($_SESSION[$name.'_class']);
        }
    }
}

// ── CSRF ──────────────────────────────────────────
function csrf_token() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function csrf_field() {
    return '<input type="hidden" name="'.CSRF_TOKEN_NAME.'" value="'.csrf_token().'">';
}

function csrf_verify() {
    $token = $_POST[CSRF_TOKEN_NAME] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (empty($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        if (isAjax()) {
            jsonResponse(['success' => false, 'message' => 'Invalid CSRF token.'], 403);
        }
        die('Invalid CSRF token.');
    }
    // Only rotate token for non-AJAX (full page) requests
    if (!isAjax()) {
        unset($_SESSION[CSRF_TOKEN_NAME]);
    }
}

// ── JSON response ─────────────────────────────────
function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// ── AJAX detection ────────────────────────────────
function isAjax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

// ── Redirect ──────────────────────────────────────
function redirect($page) {
    header('Location: ' . URLROOT . '/' . $page);
    exit;
}

// ── Sanitize ──────────────────────────────────────
function sanitize($val) {
    return htmlspecialchars(strip_tags(trim($val)));
}

// ── Get client IP ─────────────────────────────────
function getClientIp() {
    foreach (['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            return explode(',', $_SERVER[$key])[0];
        }
    }
    return '0.0.0.0';
}
