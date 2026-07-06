<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function html_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function login_user(string $username): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = $username;
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $_SESSION['last_activity'] = time();
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

function is_session_valid(): bool
{
    if (empty($_SESSION['user']) || empty($_SESSION['user_agent']) || empty($_SESSION['last_activity'])) {
        return false;
    }

    if (($_SERVER['HTTP_USER_AGENT'] ?? '') !== $_SESSION['user_agent']) {
        return false;
    }

    $timeout = 900; // 15 minutes
    if (time() - $_SESSION['last_activity'] > $timeout) {
        return false;
    }

    return true;
}

function require_login(): void
{
    if (!is_session_valid()) {
        logout_user();
        header('Location: login.php');
        exit();
    }
    $_SESSION['last_activity'] = time();
}

function validate_required(string $value): bool
{
    return trim($value) !== '';
}

function validate_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_int(string $value): bool
{
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
