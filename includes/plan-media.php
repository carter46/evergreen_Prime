<?php
/**
 * Persist admin-uploaded plan logos and restore them when a deployment
 * removes files from uploads/plans.
 */

function plan_media_dir(): string {
    return dirname(__DIR__) . '/uploads/plans';
}

function plan_media_safe_filename(string $filename): bool {
    return (bool) preg_match('/^[A-Za-z0-9._-]+$/', $filename) && !str_contains($filename, '..');
}

function plan_media_filename_from_url(?string $logoUrl): ?string {
    $logoUrl = trim((string) $logoUrl);
    if ($logoUrl === '') {
        return null;
    }
    $path = parse_url($logoUrl, PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        $path = $logoUrl;
    }
    $path = str_replace('\\', '/', $path);
    if (!preg_match('#(?:^|/)uploads/plans/([A-Za-z0-9._-]+)$#', $path, $m)) {
        return null;
    }
    return $m[1];
}

function plan_media_pdo(): PDO {
    $pdo = require __DIR__ . '/db.php';
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS plan_media (
            filename VARCHAR(190) NOT NULL PRIMARY KEY,
            mime VARCHAR(80) NOT NULL,
            content LONGBLOB NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    return $pdo;
}

function store_plan_media_file(string $filename, string $mime, string $absolutePath): void {
    if (!plan_media_safe_filename($filename) || !is_file($absolutePath)) {
        throw new RuntimeException('Invalid plan logo file');
    }
    $content = file_get_contents($absolutePath);
    if ($content === false || $content === '') {
        throw new RuntimeException('Could not read uploaded plan logo');
    }
    $pdo = plan_media_pdo();
    $stmt = $pdo->prepare(
        'INSERT INTO plan_media (filename, mime, content) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE mime = VALUES(mime), content = VALUES(content)'
    );
    $stmt->bindValue(1, $filename);
    $stmt->bindValue(2, $mime);
    $stmt->bindValue(3, $content, PDO::PARAM_LOB);
    $stmt->execute();
}

function ensure_plan_media_files(): void {
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $pdo = plan_media_pdo();
    } catch (Throwable $e) {
        return;
    }

    $dir = plan_media_dir();
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    try {
        $existing = [];
        foreach ($pdo->query('SELECT filename FROM plan_media') as $row) {
            $existing[$row['filename']] = true;
        }

        if (is_dir($dir)) {
            foreach (scandir($dir) ?: [] as $filename) {
                if ($filename === '.' || $filename === '..' || !plan_media_safe_filename($filename)) {
                    continue;
                }
                $path = $dir . '/' . $filename;
                if (!is_file($path) || isset($existing[$filename])) {
                    continue;
                }
                $mime = 'application/octet-stream';
                if (class_exists('finfo')) {
                    $detected = (new finfo(FILEINFO_MIME_TYPE))->file($path);
                    if (is_string($detected) && $detected !== '') {
                        $mime = $detected;
                    }
                }
                store_plan_media_file($filename, $mime, $path);
                $existing[$filename] = true;
            }
        }

        $needed = [];
        foreach ($pdo->query('SELECT logo_url FROM plans WHERE logo_url IS NOT NULL AND logo_url <> \'\'') as $row) {
            $filename = plan_media_filename_from_url($row['logo_url'] ?? null);
            if ($filename !== null) {
                $needed[$filename] = true;
            }
        }

        $stmt = $pdo->prepare('SELECT content FROM plan_media WHERE filename = ?');
        foreach (array_keys($needed) as $filename) {
            $path = $dir . '/' . $filename;
            if (is_file($path)) {
                continue;
            }
            $stmt->execute([$filename]);
            $content = $stmt->fetchColumn();
            if (!is_string($content) || $content === '') {
                continue;
            }
            @file_put_contents($path, $content);
        }
    } catch (Throwable $e) {
        // Plans can still render initials if logo restore is unavailable.
    }
}

function resolve_plan_logo_url(?string $logoUrl): ?string {
    $filename = plan_media_filename_from_url($logoUrl);
    if ($filename === null) {
        return null;
    }
    ensure_plan_media_files();
    $path = plan_media_dir() . '/' . $filename;
    return is_file($path) ? '/uploads/plans/' . $filename : null;
}
