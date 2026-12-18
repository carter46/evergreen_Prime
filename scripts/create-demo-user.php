<?php
/**
 * Create/Update demo user (Web)
 * Visit: /scripts/create-demo-user.php (only when site.debug is true)
 * Demo: user@evergreen.local / UserDemo123!
 */

$root = dirname(__DIR__);
$configPath = $root . '/config.php';
$config = is_file($configPath) ? include $configPath : [];
if (!($config['site']['debug'] ?? false)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden. Enable site.debug in config.php to use this script.';
    exit;
}

require_once $root . '/includes/helpers.php';
$siteName = get_site_name();
$email = 'user@evergreen.local';
$password = 'UserDemo123!';
$name = 'Demo User';

header('Content-Type: text/html; charset=utf-8');

$error = null;
$success = false;
$message = '';

try {
    $pdo = require $root . '/includes/db.php';
} catch (Throwable $e) {
    $error = 'Database connection failed: ' . $e->getMessage();
}

if (!$error) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('SELECT id, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $stmt = $pdo->prepare('UPDATE users SET password_hash = ?, name = ?, role = ?, email_verified = 1, active = 1, my_referral_code = COALESCE(my_referral_code, ?) WHERE email = ?');
        $stmt->execute([$passwordHash, $name, 'user', 'REF2', $email]);
        $success = true;
        $message = 'Demo user account updated. Password has been set.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (email, password_hash, name, role, email_verified, active, my_referral_code, kyc_status) VALUES (?, ?, ?, ?, 1, 1, ?, ?)');
        $stmt->execute([$email, $passwordHash, $name, 'user', 'REF2', 'none']);
        $success = true;
        $message = 'Demo user account created.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Create Demo User – <?php echo htmlspecialchars($siteName); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">
<div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Create Demo User</h1>
    <?php if ($error): ?>
        <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 mb-6"><?php echo htmlspecialchars($error); ?></div>
    <?php elseif ($success): ?>
        <div class="p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 mb-6">
            <p class="font-semibold"><?php echo htmlspecialchars($message); ?></p>
            <p class="mt-3 text-sm">Log in with:</p>
            <p class="mt-2 font-mono text-sm bg-slate-100 p-3 rounded">Email: <strong><?php echo htmlspecialchars($email); ?></strong></p>
            <p class="mt-1 font-mono text-sm bg-slate-100 p-3 rounded">Password: <strong><?php echo htmlspecialchars($password); ?></strong></p>
            <a href="/login" class="mt-6 inline-block w-full py-3 bg-primary text-white font-bold rounded-lg text-center" style="background:#337722">Go to Login</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
