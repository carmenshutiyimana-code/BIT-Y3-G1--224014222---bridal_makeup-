<?php
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        if (function_exists('random_bytes')) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } else {
            $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
        }
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf()
{
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        exit('Invalid or expired CSRF token.');
    }
}

function current_user()
{
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function require_login()
{
    $user = current_user();
    if (!$user) {
        header('Location: ?page=login');
        exit;
    }
    return $user;
}

function require_admin()
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
}

function flash($message, $type = 'success')
{
    $_SESSION['flash'] = array('message' => $message, 'type' => $type);
}

function redirect_to($location)
{
    header('Location: ' . $location);
    exit;
}

function valid_phone($phone)
{
    return preg_match('/^[0-9+\(\)\-\s]{7,20}$/', $phone) === 1;
}
