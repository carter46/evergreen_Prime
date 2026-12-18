<?php
/**
 * Bloombit - Upload Site Asset (logo, favicon)
 * POST /api/admin/upload-site-asset.php
 * FormData: type=logo|favicon, file=image
 */

header('Content-Type: application/json');

require_once dirname(__DIR__, 2) . '/includes/session-bootstrap.php';
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['file']['tmp_name'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No file uploaded']);
    exit;
}

$type = trim($_POST['type'] ?? 'logo');
$allowedTypes = ['logo', 'favicon', 'modal_image', 'header_image', 'founder_image', 'hero_slide_1', 'hero_slide_2', 'hero_slide_3', 'timeline_1', 'timeline_2', 'timeline_3', 'timeline_4', 'investing_hero'];
if (!in_array($type, $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid upload type']);
    exit;
}

$file = $_FILES['file'];
$allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/jpg' => 'jpg', 'image/webp' => 'webp', 'image/x-icon' => 'ico'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
if (!isset($allowed[$mime]) || $file['size'] > 2 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid file. Use PNG, JPG, WEBP or ICO. Max 2MB.']);
    exit;
}

$baseDir = dirname(__DIR__, 2) . '/uploads/site';
if (!is_dir($baseDir)) mkdir($baseDir, 0755, true);

$ext = $allowed[$mime];
$filename = $type . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
if (!move_uploaded_file($file['tmp_name'], $baseDir . '/' . $filename)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Upload failed']);
    exit;
}

$url = '/uploads/site/' . $filename;

try {
    require_once dirname(__DIR__, 2) . '/includes/site-media.php';
    store_site_media_file($filename, $mime, $baseDir . '/' . $filename);
} catch (Throwable $e) {
    @unlink($baseDir . '/' . $filename);
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to store uploaded file']);
    exit;
}

// Hero slides are persisted by the settings page after success so a late upload
// cannot overwrite a Clear that already ran. Timeline and investing images are
// written here immediately, then confirmed again by the settings page.
$deferredTypes = ['hero_slide_1', 'hero_slide_2', 'hero_slide_3'];
$keyMap = [
    'logo' => 'site_logo',
    'favicon' => 'site_favicon',
    'modal_image' => 'homepage_modal_image',
    'header_image' => 'header_image',
    'founder_image' => 'about_founder_image',
    'hero_slide_1' => 'homepage_hero_slide_1',
    'hero_slide_2' => 'homepage_hero_slide_2',
    'hero_slide_3' => 'homepage_hero_slide_3',
    'timeline_1' => 'homepage_timeline_1_image',
    'timeline_2' => 'homepage_timeline_2_image',
    'timeline_3' => 'homepage_timeline_3_image',
    'timeline_4' => 'homepage_timeline_4_image',
    'investing_hero' => 'investing_hero_image',
];
$key = $keyMap[$type] ?? 'site_logo';

if (!in_array($type, $deferredTypes, true)) {
    try {
        $pdo = require dirname(__DIR__, 2) . '/includes/db.php';
        $stmt = $pdo->prepare('INSERT INTO site_settings (`key`, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)');
        $stmt->execute([$key, $url]);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to save setting']);
        exit;
    }
}

echo json_encode(['success' => true, 'data' => ['url' => $url, 'key' => $key]]);
