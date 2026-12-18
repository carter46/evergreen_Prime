<?php
/**
 * Download external page images locally and compress oversized local images.
 * Target: roughly 300–450 KB for large photos (coin logos stay small).
 *
 * Run: php scripts/localize-images.php
 */
$root = dirname(__DIR__);
$imgDir = $root . '/uploads/images';
$extDir = $imgDir . '/external';
$coinDir = $imgDir . '/coins';
foreach ([$extDir, $coinDir] as $d) {
    if (!is_dir($d) && !mkdir($d, 0777, true) && !is_dir($d)) {
        fwrite(STDERR, "Cannot create $d\n");
        exit(1);
    }
}

function http_get(string $url): ?string
{
    $ctx = stream_context_create([
        'http' => [
            'timeout' => 45,
            'header' => "User-Agent: EvergreenPrimeLocalizer/1.0\r\nAccept: image/*,*/*\r\n",
            'follow_location' => 1,
        ],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $data = @file_get_contents($url, false, $ctx);
    return ($data === false || $data === '') ? null : $data;
}

function compress_image(string $path, int $maxKb = 420, int $minKb = 280): bool
{
    $size = filesize($path);
    if ($size === false) return false;
    $kb = $size / 1024;
    if ($kb <= $maxKb) {
        echo "OK  " . round($kb, 1) . "KB  $path\n";
        return true;
    }
    if (!function_exists('imagecreatefromstring')) {
        echo "SKIP (no GD) oversized $path\n";
        return false;
    }
    $bin = file_get_contents($path);
    $im = @imagecreatefromstring($bin);
    if (!$im) {
        echo "SKIP (unreadable) $path\n";
        return false;
    }
    $w = imagesx($im);
    $h = imagesy($im);
    $quality = 82;
    $scale = 1.0;
    $outPath = preg_replace('/\.(png|webp|gif)$/i', '.jpg', $path) ?: ($path . '.jpg');
    $tmp = $path . '.tmp.jpg';
    for ($i = 0; $i < 12; $i++) {
        $nw = max(640, (int) round($w * $scale));
        $nh = max(360, (int) round($h * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagejpeg($dst, $tmp, $quality);
        imagedestroy($dst);
        $newKb = filesize($tmp) / 1024;
        if ($newKb <= $maxKb && $newKb >= $minKb * 0.5) {
            break;
        }
        if ($newKb > $maxKb) {
            $quality = max(55, $quality - 6);
            $scale *= 0.88;
        } else {
            break;
        }
    }
    imagedestroy($im);
    if (!is_file($tmp)) return false;
    // Prefer replacing original with compressed jpg when converted
    if (strcasecmp($outPath, $path) !== 0) {
        @unlink($path);
        rename($tmp, $outPath);
        echo "COMPRESSED->JPG " . round(filesize($outPath) / 1024, 1) . "KB  $outPath\n";
    } else {
        rename($tmp, $path);
        echo "COMPRESSED " . round(filesize($path) / 1024, 1) . "KB  $path\n";
    }
    return true;
}

// Map: remote URL => local relative path under uploads/images
$downloads = [
    // Auth / about backgrounds — use local stock where possible; still fetch unique aida assets
];

// Discover URLs from PHP/JS (same rules as scan)
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$found = [];
foreach ($it as $f) {
    if (!$f->isFile()) continue;
    $ext = strtolower($f->getExtension());
    if (!in_array($ext, ['php', 'js', 'html'], true)) continue;
    $p = $f->getPathname();
    if (str_contains($p, 'PHPMailer') || str_contains($p, 'vendor') || str_contains($p, '.git') || str_contains($p, 'scripts' . DIRECTORY_SEPARATOR . '_')) continue;
    $c = file_get_contents($p);
    if (!preg_match_all('#https?://[^\s"\'\)>]+#i', $c, $m)) continue;
    foreach ($m[0] as $u) {
        $u = rtrim($u, '.,);]');
        if (
            preg_match('/\.(jpg|jpeg|png|webp|gif|svg)(\?|$)/i', $u)
            || str_contains($u, 'googleusercontent')
            || str_contains($u, 'aida-public')
            || str_contains($u, 'aida/')
            || str_contains($u, 'coingecko.com/coins')
        ) {
            $found[$u] = true;
        }
    }
}

$replacements = []; // url => /uploads/images/...
$i = 0;
foreach (array_keys($found) as $url) {
    $i++;
    $isCoin = str_contains($url, 'coingecko.com/coins');
    $hash = substr(sha1($url), 0, 12);
    if ($isCoin) {
        if (preg_match('#/coins/images/\d+/large/([^/?]+)#', $url, $mm)) {
            $base = preg_replace('/[^a-zA-Z0-9._-]/', '_', $mm[1]);
        } else {
            $base = 'coin_' . $hash . '.png';
        }
        $dest = $coinDir . '/' . $base;
        $web = '/uploads/images/coins/' . $base;
    } else {
        $ext = 'jpg';
        if (preg_match('/\.(png|webp|gif|svg)(\?|$)/i', $url, $em)) {
            $ext = strtolower($em[1]);
        }
        if (str_contains($url, 'googleusercontent') || str_contains($url, 'aida')) {
            $ext = 'jpg';
        }
        $base = 'ext_' . $hash . '.' . $ext;
        $dest = $extDir . '/' . $base;
        $web = '/uploads/images/external/' . $base;
    }

    if (is_file($dest) && filesize($dest) > 1000) {
        echo "HAVE $web\n";
        $replacements[$url] = $web;
        continue;
    }

    echo "GET  ($i/" . count($found) . ") $url\n";
    $bin = http_get($url);
    if ($bin === null) {
        echo "FAIL download\n";
        continue;
    }
    // Detect real image type
    if (function_exists('getimagesizefromstring')) {
        $info = @getimagesizefromstring($bin);
        if ($info && !empty($info['mime'])) {
            if ($info['mime'] === 'image/png' && str_ends_with($dest, '.jpg')) {
                // keep jpg destination; GD will convert on compress
            }
        }
    }
    file_put_contents($dest, $bin);
    echo "SAVE " . round(strlen($bin) / 1024, 1) . "KB -> $web\n";
    if (!$isCoin) {
        compress_image($dest, 420, 280);
        // compress may rename png->jpg
        if (!is_file($dest) && is_file(preg_replace('/\.(png|webp|gif)$/i', '.jpg', $dest))) {
            $dest = preg_replace('/\.(png|webp|gif)$/i', '.jpg', $dest);
            $web = preg_replace('/\.(png|webp|gif)$/i', '.jpg', $web);
        }
    }
    $replacements[$url] = $web;
}

// Rewrite source files
$changedFiles = 0;
foreach ($it as $f) {
    // reset iterator by new walk
}
$it2 = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($it2 as $f) {
    if (!$f->isFile()) continue;
    $ext = strtolower($f->getExtension());
    if (!in_array($ext, ['php', 'js', 'html'], true)) continue;
    $p = $f->getPathname();
    if (str_contains($p, 'PHPMailer') || str_contains($p, 'vendor') || str_contains($p, '.git') || str_contains($p, 'scripts' . DIRECTORY_SEPARATOR . 'localize')) continue;
    $c = file_get_contents($p);
    $orig = $c;
    foreach ($replacements as $url => $local) {
        if (str_contains($c, $url)) {
            $c = str_replace($url, $local, $c);
        }
    }
    if ($c !== $orig) {
        file_put_contents($p, $c);
        $changedFiles++;
        echo "UPDATED " . str_replace($root . DIRECTORY_SEPARATOR, '', $p) . "\n";
    }
}

// Compress oversized local marketing images
foreach (glob($imgDir . '/*.{jpg,jpeg,png,JPG,PNG}', GLOB_BRACE) ?: [] as $file) {
    $kb = filesize($file) / 1024;
    if ($kb > 450) {
        compress_image($file, 420, 280);
    }
}
foreach (['wallet_image3.png', 'evergren_mockup.png', 'evergren_cmarket.png'] as $big) {
    $p = $imgDir . '/' . $big;
    if (is_file($p) && filesize($p) / 1024 > 450) {
        compress_image($p, 420, 280);
    }
}

echo "\nDone. Downloaded/mapped " . count($replacements) . " URLs; updated $changedFiles files.\n";
