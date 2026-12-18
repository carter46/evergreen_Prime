<?php
/**
 * Persist admin-uploaded site images in the database and restore them
 * when a deployment removes files from uploads/site.
 */

function site_media_dir(): string {
    return dirname(__DIR__) . '/uploads/site';
}

function site_media_safe_filename(string $filename): bool {
    return (bool) preg_match('/^[A-Za-z0-9._-]+$/', $filename) && !str_contains($filename, '..');
}

function site_media_pdo(): PDO {
    $pdo = require __DIR__ . '/db.php';
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS site_media (
            filename VARCHAR(190) NOT NULL PRIMARY KEY,
            mime VARCHAR(80) NOT NULL,
            content LONGBLOB NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    return $pdo;
}

function store_site_media_file(string $filename, string $mime, string $absolutePath): void {
    if (!site_media_safe_filename($filename) || !is_file($absolutePath)) {
        throw new RuntimeException('Invalid site media file');
    }
    $content = file_get_contents($absolutePath);
    if ($content === false || $content === '') {
        throw new RuntimeException('Could not read uploaded file');
    }
    $pdo = site_media_pdo();
    $stmt = $pdo->prepare(
        'INSERT INTO site_media (filename, mime, content) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE mime = VALUES(mime), content = VALUES(content)'
    );
    $stmt->bindValue(1, $filename);
    $stmt->bindValue(2, $mime);
    $stmt->bindValue(3, $content, PDO::PARAM_LOB);
    $stmt->execute();
}

/**
 * Copy any files still on disk into the database, then rewrite missing
 * uploads/site files that the database still references.
 */
function ensure_site_media_files(?array $settings = null): void {
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $pdo = site_media_pdo();
    } catch (Throwable $e) {
        return;
    }

    $dir = site_media_dir();
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    try {
        $existing = [];
        foreach ($pdo->query('SELECT filename FROM site_media') as $row) {
            $existing[$row['filename']] = true;
        }

        if (is_dir($dir)) {
            foreach (scandir($dir) ?: [] as $filename) {
                if ($filename === '.' || $filename === '..' || !site_media_safe_filename($filename)) {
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
                store_site_media_file($filename, $mime, $path);
                $existing[$filename] = true;
            }
        }

        if ($settings === null) {
            $settings = [];
            foreach ($pdo->query('SELECT value FROM site_settings') as $row) {
                $settings[] = $row['value'];
            }
        }

        $needed = [];
        foreach ($settings as $value) {
            $value = trim((string) $value);
            if (preg_match('#^/uploads/site/([A-Za-z0-9._-]+)$#', $value, $m)) {
                $needed[$m[1]] = true;
            }
        }

        $stmt = $pdo->prepare('SELECT content FROM site_media WHERE filename = ?');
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
        // Site can still render defaults if restore is unavailable.
    }
}
