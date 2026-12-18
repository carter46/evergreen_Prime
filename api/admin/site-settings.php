<?php
/**
 * Bloombit - Admin Site Settings API
 * GET /api/admin/site-settings.php - Get global parameters
 * POST /api/admin/site-settings.php - Update global parameters
 */

header('Content-Type: application/json');

require_once dirname(__DIR__, 2) . '/includes/session-bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/admin-audit-log.php';
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$allowedKeys = [
    'max_active_plans_per_user',
    'compounding_enabled',
    'referral_enabled',
    'referral_percentage',
    'referral_level2_percentage',
    'deposit_bonus_percentage',
    'site_name',
    'site_logo',
    'site_favicon',
    'contact_email',
    // Mail (SMTP + identity)
    'mail_smtp_host',
    'mail_smtp_port',
    'mail_smtp_username',
    'mail_smtp_password',
    'mail_smtp_encryption',
    'mail_from_email',
    'mail_from_name',
    'mail_reply_to',
    // Mail receiving (IMAP) - stored for future sync tools
    'mail_imap_host',
    'mail_imap_port',
    'mail_imap_username',
    'mail_imap_password',
    'mail_imap_encryption',
    'mail_imap_sent_folder',
    'homepage_youtube_url',
    'about_youtube_url',
    'homepage_modal_image',
    'header_image',
    'office_title',
    'office_address',
    'smartsupp_key',
    'deposit_countdown_minutes',
    // Brand themes + homepage hero + optional promo toggles
    'brand_theme',
    'homepage_hero_slide_1',
    'homepage_hero_slide_2',
    'homepage_hero_slide_3',
    'homepage_youtube_enabled',
    'about_youtube_enabled',
    'homepage_modal_enabled',
    'about_header_image_enabled',
    'about_founder_name',
    'about_founder_title',
    'about_founder_quote',
    'about_founder_image',
    'homepage_timeline_1_title',
    'homepage_timeline_1_image',
    'homepage_timeline_2_title',
    'homepage_timeline_2_image',
    'homepage_timeline_3_title',
    'homepage_timeline_3_image',
    'homepage_timeline_4_title',
    'homepage_timeline_4_image',
    'investing_hero_image',
];
$sensitiveKeys = ['mail_smtp_password', 'mail_imap_password'];

try {
    $pdo = require dirname(__DIR__, 2) . '/includes/db.php';
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database unavailable']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $placeholders = implode(',', array_fill(0, count($allowedKeys), '?'));
    $stmt = $pdo->prepare("SELECT `key`, value FROM site_settings WHERE `key` IN ($placeholders)");
    $stmt->execute($allowedKeys);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $data = [
        'max_active_plans_per_user' => '3',
        'compounding_enabled' => '0',
        'referral_enabled' => '0',
        'referral_percentage' => '15',
        'referral_level2_percentage' => '10',
        'deposit_bonus_percentage' => '10',
        'site_name' => '',
        'site_logo' => '',
        'site_favicon' => '',
        'contact_email' => '',
        'mail_smtp_host' => '',
        'mail_smtp_port' => '587',
        'mail_smtp_username' => '',
        'mail_smtp_encryption' => 'tls',
        'mail_from_email' => '',
        'mail_from_name' => '',
        'mail_reply_to' => '',
        'mail_imap_host' => '',
        'mail_imap_port' => '993',
        'mail_imap_username' => '',
        'mail_imap_encryption' => 'ssl',
        'mail_imap_sent_folder' => 'Sent',
        'homepage_youtube_url' => '',
        'about_youtube_url' => '',
        'homepage_modal_image' => '',
        'header_image' => '',
        'office_title' => '',
        'office_address' => '',
        'smartsupp_key' => '',
        'deposit_countdown_minutes' => '30',
        'brand_theme' => 'evergreen',
        'homepage_hero_slide_1' => '',
        'homepage_hero_slide_2' => '',
        'homepage_hero_slide_3' => '',
        'homepage_youtube_enabled' => '0',
        'about_youtube_enabled' => '0',
        'homepage_modal_enabled' => '0',
        'about_header_image_enabled' => '0',
        'about_founder_name' => 'Martin Harris',
        'about_founder_title' => 'Founder & CEO',
        'about_founder_quote' => 'In a world of noise, we provide the clarity of computation. Our goal is to build a bridge to the future of finance, where every investor has institutional-grade weaponry in their arsenal.',
        'about_founder_image' => '',
        'homepage_timeline_1_title' => '',
        'homepage_timeline_1_image' => '',
        'homepage_timeline_2_title' => '',
        'homepage_timeline_2_image' => '',
        'homepage_timeline_3_title' => '',
        'homepage_timeline_3_image' => '',
        'homepage_timeline_4_title' => '',
        'homepage_timeline_4_image' => '',
        'investing_hero_image' => '',
        // write-only flags
        'mail_smtp_password_set' => '0',
        'mail_imap_password_set' => '0',
    ];
    foreach ($rows as $r) {
        if (in_array($r['key'], $allowedKeys, true)) {
            if (in_array($r['key'], $sensitiveKeys, true)) {
                if (!empty($r['value'])) {
                    if ($r['key'] === 'mail_smtp_password') $data['mail_smtp_password_set'] = '1';
                    if ($r['key'] === 'mail_imap_password') $data['mail_imap_password_set'] = '1';
                }
                continue;
            }
            $data[$r['key']] = $r['value'] ?? '';
        }
    }
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $updates = [];
    foreach ($allowedKeys as $k) {
        if (!array_key_exists($k, $input)) continue;
        $v = trim((string) $input[$k]);
        if (in_array($k, $sensitiveKeys, true)) {
            // Passwords are write-only; blank means "keep existing"
            if ($v === '') continue;
        }
        if ($k === 'compounding_enabled') {
            $v = in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true) ? '1' : '0';
        }
        if (in_array($k, ['mail_smtp_port', 'mail_imap_port'], true)) {
            $port = (int) $v;
            if ($port <= 0 || $port > 65535) continue;
            $v = (string) $port;
        }
        if (in_array($k, ['mail_smtp_encryption', 'mail_imap_encryption'], true)) {
            $vv = strtolower($v);
            if ($vv === 'starttls') $vv = 'tls';
            if (!in_array($vv, ['tls', 'ssl', 'none'], true)) continue;
            $v = $vv;
        }
        if ($k === 'deposit_countdown_minutes') {
            $m = (int) $v;
            if (!in_array($m, [5, 15, 30], true)) continue;
            $v = (string) $m;
        }
        if ($k === 'referral_enabled') {
            $v = in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true) ? '1' : '0';
        }
        if (in_array($k, ['homepage_youtube_enabled', 'about_youtube_enabled', 'homepage_modal_enabled', 'about_header_image_enabled'], true)) {
            $v = in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true) ? '1' : '0';
        }
        if ($k === 'brand_theme') {
            $vv = strtolower($v);
            if ($vv === 'green') $vv = 'evergreen';
            if ($vv === 'black_white' || $vv === 'black-and-white' || $vv === 'bw') $vv = 'mono';
            if (!in_array($vv, ['evergreen', 'crimson', 'mono'], true)) continue;
            $v = $vv;
        }
        if ($k === 'referral_percentage' || $k === 'referral_level2_percentage' || $k === 'deposit_bonus_percentage') {
            $pct = (float) $v;
            $pct = max(0, min(100, $pct));
            $v = (string) round($pct, 2);
        }
        if (preg_match('/^homepage_timeline_[1-4]_title$/', $k)) {
            $v = function_exists('mb_substr') ? mb_substr($v, 0, 180) : substr($v, 0, 180);
        }
        if (preg_match('/^(homepage_timeline_[1-4]_image|investing_hero_image)$/', $k) && $v !== '') {
            $okHttp = (bool) preg_match('#^https?://#i', $v);
            $okLocal = (bool) preg_match('#^/uploads/[A-Za-z0-9._/-]+$#', $v) && !str_contains($v, '..');
            if (!$okHttp && !$okLocal) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid image path']);
                exit;
            }
        }
        $updates[$k] = $v;
    }
    $stmt = $pdo->prepare('INSERT INTO site_settings (`key`, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)');
    foreach ($updates as $k => $v) {
        $stmt->execute([$k, $v]);
    }
    admin_audit_log(
        $pdo,
        'update',
        'settings',
        null,
        'Updated site settings (' . count($updates) . ' key(s))',
        null,
        $updates
    );
    echo json_encode(['success' => true, 'data' => ['message' => 'Settings updated']]);
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed']);
