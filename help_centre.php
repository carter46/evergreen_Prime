<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/blog-posts.php';
$siteName = get_site_name();
$contactEmail = get_site_setting('contact_email', '') ?: '';
$officeTitle = trim((string) (get_site_setting('office_title', '') ?? ''));
$officeAddress = trim((string) (get_site_setting('office_address', '') ?? ''));
$pageTitle = 'Customer Service | ' . $siteName;
$helpBlogSlugs = ['managing-market-volatility', 'diversify-across-asset-classes', 'what-is-an-ira', 'three-as-of-saving'];
$helpBlogPosts = get_blog_posts_by_slugs($helpBlogSlugs);
?>
<!DOCTYPE html>
<html <?php echo brand_html_attrs('light'); ?>>
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<?php require_once __DIR__ . '/includes/marketing-head.php'; ?>
</head>
<body class="fidelity-subpage bg-background text-on-surface font-body-md antialiased overflow-x-hidden">
<?php $currentPage = 'help_centre'; require_once __DIR__ . '/includes/marketing-header.php'; ?>

<main>
<!-- Hero Section -->
<section class="relative py-xl bg-surface-container-lowest overflow-hidden">
<div class="absolute inset-0 opacity-10 pointer-events-none"></div>
<div class="max-content px-margin-mobile relative z-10">
<div class="max-w-2xl">
<h1 class="font-display-lg text-display-lg mb-md text-on-surface">Customer Service</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-lg">How can we help you today? Search our help articles or explore common tasks below.</p>
<div class="relative max-w-xl help-search-wrap">
<input class="w-full h-14 pl-12 pr-4 bg-white border border-surface-gray rounded-xl focus:ring-2 focus:ring-institutional-blue focus:border-institutional-blue font-body-md text-body-md outline-none shadow-sm" placeholder="Search our help articles" type="text"/>
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
</div>
</div>
</div>
</section>
<!-- Top Tasks Section -->
<section class="py-xl max-content px-margin-mobile">
<h2 class="font-headline-md text-headline-md mb-lg">Top Tasks</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
<a class="p-md bg-white card-shadow rounded-xl flex flex-col items-start group" href="/forgot-password">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center mb-md group-hover:bg-institutional-blue group-hover:text-white transition-colors">
<span class="material-symbols-outlined">lock_reset</span>
</div>
<span class="font-headline-md text-headline-md text-on-surface text-lg mb-xs">Reset your password</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Update your security settings and regain account access.</span>
</a>
<a class="p-md bg-white card-shadow rounded-xl flex flex-col items-start group" href="/dashboard/user/wallet">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center mb-md group-hover:bg-institutional-blue group-hover:text-white transition-colors">
<span class="material-symbols-outlined">payments</span>
</div>
<span class="font-headline-md text-headline-md text-on-surface text-lg mb-xs">Transfer money</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Move funds between your accounts or external banks.</span>
</a>
<a class="p-md bg-white card-shadow rounded-xl flex flex-col items-start group" href="/dashboard/user/profile">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center mb-md group-hover:bg-institutional-blue group-hover:text-white transition-colors">
<span class="material-symbols-outlined">person</span>
</div>
<span class="font-headline-md text-headline-md text-on-surface text-lg mb-xs">Update your profile</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Change your address, phone, or communication preferences.</span>
</a>
<a class="p-md bg-white card-shadow rounded-xl flex flex-col items-start group" href="/dashboard/user/transactions">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center mb-md group-hover:bg-institutional-blue group-hover:text-white transition-colors">
<span class="material-symbols-outlined">description</span>
</div>
<span class="font-headline-md text-headline-md text-on-surface text-lg mb-xs">View statements</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Access tax forms, monthly statements, and trade confirms.</span>
</a>
</div>
</section>
<!-- Contact Us Section -->
<section class="py-xl bg-surface-container-low">
<div class="max-content px-margin-mobile">
<div class="flex flex-col lg:flex-row gap-lg items-center">
<div class="lg:w-1/2">
<h2 class="font-headline-lg text-headline-lg mb-md">Contact Us</h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-lg">Need immediate assistance? Our support team and AI assistants are ready to help you navigate your financial journey.</p>
<div class="space-y-sm">
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-md p-md bg-white rounded-xl border border-surface-gray">
<span class="material-symbols-outlined text-institutional-blue text-3xl">chat</span>
<div class="flex-grow">
<h4 class="font-label-md text-label-md uppercase text-institutional-blue">Live Chat</h4>
<p class="font-headline-md text-headline-md text-xl">Connect with an Agent</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Mon - Fri: 8 AM - 10 PM ET</p>
</div>
<a href="/live_chat" class="sm:ml-auto px-6 py-2 bg-institutional-blue text-white font-label-md rounded-xl whitespace-nowrap">Start Chat</a>
</div>
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-md p-md bg-white rounded-xl border border-surface-gray">
<span class="material-symbols-outlined text-fidelity-green text-3xl">smart_toy</span>
<div class="flex-grow">
<h4 class="font-label-md text-label-md uppercase text-fidelity-green"><?php echo htmlspecialchars($siteName); ?> Assistant</h4>
<p class="font-headline-md text-headline-md text-xl">Instant AI Support</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Available 24/7 for quick answers</p>
</div>
<a href="/live_chat" class="sm:ml-auto px-6 py-2 border border-fidelity-green text-fidelity-green font-label-md rounded-xl whitespace-nowrap">Ask Now</a>
</div>
<?php if ($contactEmail !== ''): ?>
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-md p-md bg-white rounded-xl border border-surface-gray">
<span class="material-symbols-outlined text-on-surface text-3xl">mail</span>
<div class="flex-grow">
<h4 class="font-label-md text-label-md uppercase text-on-surface-variant">Email Us</h4>
<p class="font-headline-md text-headline-md text-xl"><?php echo htmlspecialchars($contactEmail); ?></p>
<p class="font-body-sm text-body-sm text-on-surface-variant">We typically respond within one business day</p>
</div>
<a href="mailto:<?php echo htmlspecialchars($contactEmail); ?>" class="sm:ml-auto px-6 py-2 border border-on-surface text-on-surface font-label-md rounded-xl whitespace-nowrap">Email Now</a>
</div>
<?php endif; ?>
<?php if ($officeTitle !== '' || $officeAddress !== ''): ?>
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-md p-md bg-white rounded-xl border border-surface-gray">
<span class="material-symbols-outlined text-on-surface text-3xl">location_on</span>
<div class="flex-grow">
<h4 class="font-label-md text-label-md uppercase text-on-surface-variant">Office</h4>
<?php if ($officeTitle !== ''): ?>
<p class="font-headline-md text-headline-md text-xl"><?php echo htmlspecialchars($officeTitle); ?></p>
<?php endif; ?>
<?php if ($officeAddress !== ''): ?>
<p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo nl2br(htmlspecialchars(str_replace(['<br/>','<br>','<br />'], "\n", $officeAddress))); ?></p>
<?php endif; ?>
</div>
</div>
<?php endif; ?>
</div>
</div>
<div class="lg:w-1/2 w-full h-[400px] rounded-2xl overflow-hidden shadow-xl border border-white bg-cover bg-center" style="background-image: url('/uploads/images/external/ext_6642d9d72514.jpg');"></div>
</div>
</div>
</section>
<!-- Help Categories Grid -->
<section class="py-xl max-content px-margin-mobile">
<h2 class="font-headline-md text-headline-md mb-lg">Help Categories</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<div class="p-lg bg-white border border-surface-gray rounded-xl hover:bg-surface-container-lowest transition-all group">
<h3 class="font-headline-md text-headline-md mb-md flex items-center justify-between">
                        Accounts &amp; Trade
                        <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">account_balance</span>
</h3>
<ul class="space-y-sm">
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/register">Portfolio Overview</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/investing">Trading Basics</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/dashboard/user/wallet">Cash Management</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/dashboard">Full View® Settings</a></li>
</ul>
</div>
<div class="p-lg bg-white border border-surface-gray rounded-xl hover:bg-surface-container-lowest transition-all group">
<h3 class="font-headline-md text-headline-md mb-md flex items-center justify-between">
                        Investing
                        <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">trending_up</span>
</h3>
<ul class="space-y-sm">
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/investing">Self-Directed Trading</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/investing">Advanced Trading Tools</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/investing">Sustainable Investing</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/investing">Options Education</a></li>
</ul>
</div>
<div class="p-lg bg-white border border-surface-gray rounded-xl hover:bg-surface-container-lowest transition-all group">
<h3 class="font-headline-md text-headline-md mb-md flex items-center justify-between">
                        Retirement
                        <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">enable</span>
</h3>
<ul class="space-y-sm">
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/planning">401(k) Rollovers</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/planning">IRA Transfers</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/planning">Distributions &amp; RMDs</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/planning">Planning Tools</a></li>
</ul>
</div>
<div class="p-lg bg-white border border-surface-gray rounded-xl hover:bg-surface-container-lowest transition-all group">
<h3 class="font-headline-md text-headline-md mb-md flex items-center justify-between">
                        Wealth Management
                        <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">diamond</span>
</h3>
<ul class="space-y-sm">
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/wealth-management">Find a Financial Advisor</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/wealth-management">Estate Planning</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/wealth-management">Charitable Giving</a></li>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="/wealth-management">Tax-Efficient Strategies</a></li>
</ul>
</div>
<div class="p-lg bg-white border border-surface-gray rounded-xl hover:bg-surface-container-lowest transition-all group">
<h3 class="font-headline-md text-headline-md mb-md flex items-center justify-between">
                        Blog
                        <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">article</span>
</h3>
<ul class="space-y-sm">
<?php foreach ($helpBlogPosts as $post):
    $blogUrl = '/blog/' . rawurlencode($post['slug']);
?>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline" href="<?php echo htmlspecialchars($blogUrl); ?>"><?php echo htmlspecialchars($post['title']); ?></a></li>
<?php endforeach; ?>
<li><a class="font-body-md text-body-md text-institutional-blue hover:underline font-semibold" href="/blog">View all articles →</a></li>
</ul>
</div>
<div class="p-lg bg-fidelity-green text-white rounded-xl flex flex-col justify-between">
<div>
<h3 class="font-headline-md text-headline-md mb-sm">Need a specialist?</h3>
<p class="font-body-sm text-body-sm mb-md opacity-90">Our dedicated team is here to help with complex financial needs and institutional wealth management.</p>
</div>
<a href="/live_chat" class="block w-full py-3 text-center bg-white text-fidelity-green font-label-md rounded-xl hover:bg-surface-container-lowest transition-colors">Schedule a Consultation</a>
</div>
</div>
</section>
</main>

<?php require_once __DIR__ . '/includes/marketing-footer.php'; ?>

<script>
(function () {
    var searchWrap = document.querySelector('.help-search-wrap');
    var searchInput = searchWrap ? searchWrap.querySelector('input[type="text"]') : null;
    if (searchInput && searchWrap) {
        searchInput.addEventListener('focus', function () {
            searchWrap.classList.add('scale-[1.02]');
            searchWrap.style.transition = 'all 0.2s ease';
        });
        searchInput.addEventListener('blur', function () {
            searchWrap.classList.remove('scale-[1.02]');
        });
    }
})();
</script>
</body>
</html>
