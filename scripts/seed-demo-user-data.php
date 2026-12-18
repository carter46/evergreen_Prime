<?php
/**
 * Seed demo portfolio data for user@evergreen.local
 * CLI: php scripts/seed-demo-user-data.php
 * Web: /scripts/seed-demo-user-data.php (site.debug only)
 *
 * Rebuilds wallet, investments, payouts, and recent transactions so dashboards
 * show balance, profit, plans, and charts.
 */

$isCli = (PHP_SAPI === 'cli');
$root = dirname(__DIR__);
$config = is_file($root . '/config.php') ? include $root . '/config.php' : [];
if (!$isCli && !($config['site']['debug'] ?? false)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden. Enable site.debug in config.php to use this script.';
    exit;
}

require_once $root . '/includes/helpers.php';
require_once $root . '/includes/usd-wallet.php';

$pdo = require $root . '/includes/db.php';
$email = 'user@evergreen.local';

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$userId = (int) $stmt->fetchColumn();
if ($userId <= 0) {
    fwrite(STDERR, "Demo user {$email} not found. Run scripts/create-demo-user.php first.\n");
    exit(1);
}

$plans = $pdo->query('SELECT id, name, duration_days, min_duration_days, min_deposit FROM plans WHERE enabled = 1 ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
if (count($plans) < 2) {
    fwrite(STDERR, "Need at least two enabled plans to seed demo investments.\n");
    exit(1);
}

$planByName = [];
foreach ($plans as $plan) {
    $planByName[strtolower($plan['name'])] = $plan;
}
$basic = $planByName['basic'] ?? $plans[0];
$standard = $planByName['standard'] ?? $plans[1];

$pdo->beginTransaction();
try {
    $pdo->prepare('DELETE FROM referral_earnings WHERE referrer_user_id = ? OR referred_user_id = ?')->execute([$userId, $userId]);
    $pdo->prepare('DELETE FROM user_investments WHERE user_id = ?')->execute([$userId]);
    $pdo->prepare('DELETE FROM transactions WHERE user_id = ?')->execute([$userId]);
    $pdo->prepare('DELETE FROM wallet_balances WHERE user_id = ?')->execute([$userId]);

    $referredEmail = 'referred@evergreen.local';
    $refStmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $refStmt->execute([$referredEmail]);
    $referredId = (int) $refStmt->fetchColumn();
    if ($referredId <= 0) {
        $hash = password_hash('UserDemo123!', PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO users (email, password_hash, name, role, email_verified, active, my_referral_code, referred_by_user_id, kyc_status) VALUES (?, ?, ?, ?, 1, 1, ?, ?, ?)')
            ->execute([$referredEmail, $hash, 'Alex Morgan', 'user', 'REFDEMO2', $userId, 'verified']);
        $referredId = (int) $pdo->lastInsertId();
    } else {
        $pdo->prepare('UPDATE users SET referred_by_user_id = ?, name = ?, active = 1 WHERE id = ?')->execute([$userId, 'Alex Morgan', $referredId]);
    }

    $insertInv = $pdo->prepare('INSERT INTO user_investments (user_id, plan_id, amount, duration_days, start_date, status, last_earnings_at, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $insertTx = $pdo->prepare('INSERT INTO transactions (user_id, type, amount, amount_usd, currency, status, reference, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');

    $now = time();
    $daysAgo = static function (int $days, int $hour = 11) use ($now): string {
        return date('Y-m-d H:i:s', strtotime("-{$days} days", $now) + ($hour * 100));
    };

    $deposits = [
        [28, 2500.00],
        [24, 1800.00],
        [19, 3200.00],
        [14, 1500.00],
        [9, 2100.00],
        [4, 1750.00],
        [1, 900.00],
        [0, 750.00],
    ];
    foreach ($deposits as $i => [$ago, $amount]) {
        $insertTx->execute([$userId, 'deposit', $amount, $amount, 'USD', 'completed', 'demo-seed-dep-' . ($i + 1), $daysAgo($ago, 10)]);
    }

    $insertTx->execute([$userId, 'withdrawal', 650.00, 650.00, 'USD', 'completed', 'demo-seed-wd-1', $daysAgo(11, 15)]);
    $insertTx->execute([$userId, 'withdrawal', 400.00, 400.00, 'USD', 'completed', 'demo-seed-wd-2', $daysAgo(3, 16)]);

    // Matured Basic plan with realized profit
    $maturedStart = date('Y-m-d', strtotime('-70 days', $now));
    $insertInv->execute([$userId, (int) $basic['id'], 500.00, (int) ($basic['min_duration_days'] ?: $basic['duration_days']), $maturedStart, 'completed', $daysAgo(24, 8), $daysAgo(70, 9)]);
    $maturedId = (int) $pdo->lastInsertId();
    $insertTx->execute([$userId, 'investment', 500.00, 500.00, 'USD', 'completed', 'demo-seed-inv-matured', $daysAgo(70, 9)]);
    $insertTx->execute([$userId, 'payout', 115.00, 115.00, 'USD', 'completed', 'earnings_inv_' . $maturedId, $daysAgo(24, 8)]);
    $insertTx->execute([$userId, 'payout', 70.00, 70.00, 'USD', 'completed', 'earnings_inv_' . $maturedId . '_final', $daysAgo(24, 9)]);
    $insertTx->execute([$userId, 'payout', 24.00, 24.00, 'USD', 'completed', 'earnings_inv_' . $maturedId . '_recent', date('Y-m-d H:i:s', $now - 3600)]);

    // Active plans
    $insertInv->execute([$userId, (int) $basic['id'], 400.00, (int) ($basic['min_duration_days'] ?: $basic['duration_days']), date('Y-m-d', strtotime('-12 days', $now)), 'active', $daysAgo(1, 8), $daysAgo(12, 10)]);
    $insertTx->execute([$userId, 'investment', 400.00, 400.00, 'USD', 'completed', 'demo-seed-inv-basic', $daysAgo(12, 10)]);

    $insertInv->execute([$userId, (int) $standard['id'], 1200.00, (int) ($standard['min_duration_days'] ?: $standard['duration_days']), date('Y-m-d', strtotime('-5 days', $now)), 'active', $daysAgo(1, 8), $daysAgo(5, 12)]);
    $insertTx->execute([$userId, 'investment', 1200.00, 1200.00, 'USD', 'completed', 'demo-seed-inv-standard', $daysAgo(5, 12)]);

    // Early-exit example
    $insertInv->execute([$userId, (int) $standard['id'], 600.00, (int) ($standard['min_duration_days'] ?: $standard['duration_days']), date('Y-m-d', strtotime('-16 days', $now)), 'liquidated', $daysAgo(8, 14), $daysAgo(16, 11)]);
    $liqId = (int) $pdo->lastInsertId();
    $insertTx->execute([$userId, 'investment', 600.00, 600.00, 'USD', 'completed', 'demo-seed-inv-liq', $daysAgo(16, 11)]);
    $insertTx->execute([$userId, 'payout', 36.00, 36.00, 'USD', 'completed', 'earnings_inv_' . $liqId, $daysAgo(8, 14)]);

    $pdo->prepare('INSERT INTO referral_earnings (referrer_user_id, referred_user_id, source, amount_usd, currency, percent_used, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([$userId, $referredId, 'first_deposit', 85.50, 'USD', 15.00, $daysAgo(6, 13)]);
    $pdo->prepare('INSERT INTO referral_earnings (referrer_user_id, referred_user_id, source, amount_usd, currency, percent_used, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([$userId, $referredId, 'plan_subscription', 42.00, 'USD', 15.00, $daysAgo(2, 17)]);
    $insertTx->execute([$userId, 'referral_bonus', 85.50, 85.50, 'USD', 'completed', 'demo-seed-ref-1', $daysAgo(6, 13)]);
    $insertTx->execute([$userId, 'referral_bonus', 42.00, 42.00, 'USD', 'completed', 'demo-seed-ref-2', $daysAgo(2, 17)]);

    $spendable = 9200.00;
    $pdo->prepare('INSERT INTO wallet_balances (user_id, currency, amount) VALUES (?, ?, ?)')
        ->execute([$userId, 'USD', number_format($spendable, 18, '.', '')]);
    $pdo->prepare('UPDATE users SET last_balance_usd = ?, last_balance_usd_updated_at = NOW(), kyc_status = ?, name = ? WHERE id = ?')
        ->execute([number_format($spendable, 2, '.', ''), 'verified', 'Demo User', $userId]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'Seed failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$balance = get_user_spendable_usd_balance($pdo, $userId);
$profit = get_user_realized_profit($pdo, $userId);
$msg = sprintf(
    "Seeded demo user #%d\nSpendable USD: %.2f\nRealized profit: %.2f\nLogin: %s / UserDemo123!\n",
    $userId,
    $balance,
    $profit,
    $email
);

if ($isCli) {
    echo $msg;
} else {
    header('Content-Type: text/plain; charset=utf-8');
    echo $msg;
}
