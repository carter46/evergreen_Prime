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
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        if (!headers_sent()) {
            header('Location: /login?timeout=1');
            exit;
        }
    } else {
        $_SESSION['last_activity'] = time();
    }
}
