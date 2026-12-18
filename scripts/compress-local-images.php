<?php
/**
 * Compress oversized local marketing images to ~300–450 KB.
 * Run: php -d memory_limit=512M scripts/compress-local-images.php
 */
ini_set('memory_limit', '512M');
$root = dirname(__DIR__) . '/uploads/images';
$maxKb = 420;
$minKb = 280;

$targets = [
    'wallet_image3.png',
    'evergren_mockup.png',
    'evergren_cmarket.png',
    'abou_us.jpg',
];

function compress_to_jpg(string $path, int $maxKb, int $minKb): ?string
{
    $bin = file_get_contents($path);
    $im = @imagecreatefromstring($bin);
    if (!$im) {
        echo "SKIP unreadable $path\n";
        return null;
    }
    $w = imagesx($im);
    $h = imagesy($im);
    $quality = 85;
    $scale = 1.0;
    $outPath = preg_replace('/\.(png|webp|gif|jpeg)$/i', '.jpg', $path);
    if (!preg_match('/\.jpe?g$/i', $outPath)) {
        $outPath = $path . '.jpg';
    }
    $tmp = $path . '.tmp.jpg';
    $best = null;
    for ($i = 0; $i < 14; $i++) {
        $nw = max(800, (int) round($w * $scale));
        $nh = max(450, (int) round($h * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        $bg = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $bg);
        imagecopyresampled($dst, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagejpeg($dst, $tmp, $quality);
        imagedestroy($dst);
        $newKb = filesize($tmp) / 1024;
        $best = $tmp;
        echo "  try q=$quality scale=" . round($scale, 2) . " -> " . round($newKb, 1) . "KB\n";
        if ($newKb > $maxKb) {
            if ($quality > 68) {
                $quality -= 4;
            } else {
                $scale *= 0.9;
                $quality = max(62, $quality - 2);
            }
        } elseif ($newKb < $minKb && $scale < 1.0 && $quality < 88) {
            $quality = min(90, $quality + 3);
            $scale = min(1.0, $scale * 1.05);
        } else {
            break;
        }
    }
    imagedestroy($im);
    if (!$best || !is_file($tmp)) {
        return null;
    }
    if (strcasecmp($outPath, $path) !== 0 && is_file($path)) {
        // Keep original PNG if something still references it; write jpg alongside then caller updates refs
        rename($tmp, $outPath);
    } else {
        rename($tmp, $outPath);
        if (strcasecmp($outPath, $path) !== 0) {
            @unlink($path);
        }
    }
    echo "DONE " . round(filesize($outPath) / 1024, 1) . "KB -> $outPath\n";
    return $outPath;
}

foreach ($targets as $name) {
    $path = $root . '/' . $name;
    if (!is_file($path)) {
        echo "MISSING $name\n";
        continue;
    }
    $kb = filesize($path) / 1024;
    echo "$name (" . round($kb, 1) . "KB)\n";
    if ($kb <= $maxKb) {
        echo "  already OK\n";
        continue;
    }
    compress_to_jpg($path, $maxKb, $minKb);
}

// Also bump undersized external photos that got crushed too hard (optional re-encode skip)
echo "\nAll done.\n";
