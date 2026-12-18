<?php
/**
 * Local icon CSS + JS (replaces Google Material font links).
 */
if (defined('EVERGREEN_ICONS_ASSETS')) {
    return;
}
define('EVERGREEN_ICONS_ASSETS', true);

require_once __DIR__ . '/icons.php';

$iconsCssVer = (int) @filemtime(dirname(__DIR__) . '/css/icons.css');
$iconsJsVer = (int) @filemtime(dirname(__DIR__) . '/js/icons.js');
?>
<link rel="stylesheet" href="/css/icons.css?v=<?php echo $iconsCssVer; ?>"/>
<script>window.__EVERGREEN_ICON_PATHS__ = <?php echo evergreen_icons_js_map(); ?>;</script>
<script src="/js/icons.js?v=<?php echo $iconsJsVer; ?>" defer></script>
