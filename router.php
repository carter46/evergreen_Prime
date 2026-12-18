<?php
/**
 * Router for PHP built-in server (php -S localhost:8080 router.php).
 * Mirrors key .htaccess clean-URL rules.
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$file = __DIR__ . $uri;

// Serve existing files as-is (static assets, real PHP under /api, etc.)
if ($uri !== '/' && is_file($file)) {
    return false;
}

// PWA manifest
if ($uri === '/manifest.webmanifest') {
    require __DIR__ . '/manifest.php';
    return true;
}

// Dashboard routes
$dashboardMap = [
    '/dashboard' => 'dashboard/index.php',
    '/dashboard/' => 'dashboard/index.php',
    '/dashboard/user' => 'dashboard/user/dashboard.php',
    '/dashboard/user/' => 'dashboard/user/dashboard.php',
    '/dashboard/user/dashboard' => 'dashboard/user/dashboard.php',
    '/dashboard/user/wallet' => 'dashboard/user/user_wallet.php',
    '/dashboard/user/profile' => 'dashboard/user/user_profile.php',
    '/dashboard/user/kyc' => 'dashboard/user/user_kyc.php',
    '/dashboard/user/analytics' => 'dashboard/user/user_analytics.php',
    '/dashboard/user/transactions' => 'dashboard/user/transactions.php',
    '/dashboard/user/referrals' => 'dashboard/user/referrals.php',
    '/dashboard/user/investment-plans' => 'dashboard/user/investment-plans.php',
    '/dashboard/admin' => 'dashboard/admin/admin_dashboard.php',
    '/dashboard/admin/activity-log' => 'dashboard/admin/activity_log.php',
    '/dashboard/admin/audit-log' => 'dashboard/admin/audit_log.php',
    '/dashboard/admin/users' => 'dashboard/admin/user_management.php',
    '/dashboard/admin/plans' => 'dashboard/admin/plan_management.php',
    '/dashboard/admin/addresses' => 'dashboard/admin/addresses.php',
    '/dashboard/admin/communication' => 'dashboard/admin/communication_hub.php',
    '/dashboard/admin/kyc' => 'dashboard/admin/kyc_management.php',
    '/dashboard/admin/ai-config' => 'dashboard/admin/ai_bot_config.php',
    '/dashboard/admin/settings' => 'dashboard/admin/settings.php',
    '/dashboard/admin/transactions' => 'dashboard/admin/transactions.php',
];

if (isset($dashboardMap[$uri])) {
    require __DIR__ . '/' . $dashboardMap[$uri];
    return true;
}

// Market detail
if (preg_match('#^/markets/([a-z0-9-]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/market.php';
    return true;
}

// Blog
if (preg_match('#^/blog/([a-z0-9-]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/blog-post.php';
    return true;
}
if ($uri === '/blog' || $uri === '/blog/') {
    require __DIR__ . '/blog.php';
    return true;
}

// Auth clean URLs
$authMap = [
    '/login' => 'login.php',
    '/register' => 'register.php',
    '/forgot-password' => 'forgot-password.php',
    '/reset-password' => 'reset-password.php',
    '/logout' => 'logout.php',
];
if (isset($authMap[$uri])) {
    require __DIR__ . '/' . $authMap[$uri];
    return true;
}

// Root
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return true;
}

// Generic: try .php then .html
$phpCandidate = __DIR__ . $uri . '.php';
if (is_file($phpCandidate)) {
    require $phpCandidate;
    return true;
}
$htmlCandidate = __DIR__ . $uri . '.html';
if (is_file($htmlCandidate)) {
    require $htmlCandidate;
    return true;
}

http_response_code(404);
echo '404 Not Found';
return true;
