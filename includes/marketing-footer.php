<?php
require_once __DIR__ . '/helpers.php';
$siteName = get_site_name();
$footerLegal = get_site_setting('footer_legal_line', '');
?>
<!-- BEGIN: Footer -->
<footer class="bg-gray-100 py-12">
<div class="mx-auto px-4 max-w-6xl">
<div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
<div>
<h5 class="font-bold mb-4">About <?php echo htmlspecialchars($siteName); ?></h5>
<ul class="text-sm text-gray-600 space-y-2">
<li class=""><a class="hover:underline" href="/about_us">About Us</a></li>
<li class=""><a class="hover:underline" href="/live_chat">Contact Us</a></li>
<li class=""><a class="hover:underline" href="/help_centre">Help Centre</a></li>
</ul>
</div>
<div>
<h5 class="font-bold mb-4">Planning</h5>
<ul class="text-sm text-gray-600 space-y-2">
<li class=""><a class="hover:underline" href="/planning">Retirement</a></li>
<li class=""><a class="hover:underline" href="/planning">Life Events</a></li>
<li class=""><a class="hover:underline" href="/planning">College Savings</a></li>
</ul>
</div>
<div>
<h5 class="font-bold mb-4">Investments</h5>
<ul class="text-sm text-gray-600 space-y-2">
<li class=""><a class="hover:underline" href="/investing">Mutual Funds</a></li>
<li class=""><a class="hover:underline" href="/investing">ETFs</a></li>
<li class=""><a class="hover:underline" href="/investing">Fixed Income</a></li>
</ul>
</div>
<div>
<h5 class="font-bold mb-4">Legal &amp; Privacy</h5>
<ul class="text-sm text-gray-600 space-y-2">
<li class=""><a class="hover:underline" href="/legal_centre#tos">Terms of Use</a></li>
<li class=""><a class="hover:underline" href="/legal_centre#privacy">Privacy Policy</a></li>
<li class=""><a class="hover:underline" href="/legal_centre#risks">Security</a></li>
</ul>
</div>
</div>
<div class="pt-8 border-t border-gray-200 text-center text-xs text-gray-500">
<p class="">© <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</p>
<?php if ($footerLegal !== ''): ?>
<p class="mt-2"><?php echo htmlspecialchars($footerLegal); ?></p>
<?php else: ?>
<p class="mt-2"><?php echo htmlspecialchars($siteName); ?> — Investing involves risk. Review the Legal Centre for disclosures.</p>
<?php endif; ?>
</div>
</div>
</footer>
<!-- END: Footer -->

<?php require_once __DIR__ . '/pwa-install-modal.php'; ?>
<?php $pwaInstallVer = (int) @filemtime(dirname(__DIR__) . '/js/pwa-install.js'); ?>
<script src="/js/pwa-install.js?v=<?php echo $pwaInstallVer; ?>" defer></script>

<div class="gtranslate_wrapper"></div>
<?php require_once __DIR__ . '/app-script.php'; ?>
<?php $marketingSearchVer = (int) @filemtime(dirname(__DIR__) . '/js/marketing-search.js'); ?>
<script src="/js/marketing-search.js?v=<?php echo $marketingSearchVer; ?>" defer></script>
<?php require_once __DIR__ . '/translation-widget.php'; ?>
