<?php
/**
 * Session bootstrap — start session before any output.
 * Enforces 15-minute inactivity timeout for logged-in users.
 */
if (session_status() === PHP_SESSION_NONE) {
    if (headers_sent($file, $line)) {
        // Too late to start a session; avoid PHP warnings in the page chrome.
        if (!defined('BB_SESSION_HEADERS_SENT_LOGGED')) {
            define('BB_SESSION_HEADERS_SENT_LOGGED', true);
            error_log("session_start skipped: headers already sent in {$file}:{$line}");
        }
    } else {
        $secure = false;
        $configPath = dirname(__DIR__) . '/config.php';
        if (is_file($configPath)) {
            $cfg = include $configPath;
            $secure = !($cfg['site']['debug'] ?? false);
        }
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['user_id'])) {
    $timeout = 900; // 15 minutes
    $last = $_SESSION['last_activity'] ?? time();
    if (time() - $last > $timeout) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // Public pages stay public. Only dashboard pages send an expired session to login.
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $needsLogin = str_starts_with($requestPath, '/dashboard')
            || str_contains($scriptPath, '/dashboard/');

        if ($needsLogin && !headers_sent()) {
            header('Location: /login?timeout=1');
            exit;
        }

        if (!headers_sent() && session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    } else {
        $_SESSION['last_activity'] = time();
    }
}
