<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/marketing-plan-preview.php';
require_once __DIR__ . '/includes/session-bootstrap.php';
$siteName = get_site_name();
$isLoggedIn = !empty($_SESSION['user_id'] ?? null);
$investCtaUrl = $isLoggedIn ? '/dashboard/user/investment-plans' : '/register';
$pageTitle = 'Advanced Trading | ' . $siteName;

$plans = load_enabled_investment_plans();
$previewPlans = public_plan_preview($plans, 3);
$investingHeroImage = get_investing_hero_image();
?>
<!DOCTYPE html>
<html <?php echo brand_html_attrs('light'); ?>>
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<?php require_once __DIR__ . '/includes/marketing-head.php'; ?>
<style>
.marketing-plan-tab.is-active { color: var(--brand-button); border-bottom-color: var(--brand-button); font-weight: 700; }
.marketing-plan-panel { display: none !important; }
.marketing-plan-panel.is-active { display: block !important; }
.marketing-plan-tabs-nav {
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
  -ms-overflow-style: none;
}
.marketing-plan-tabs-nav::-webkit-scrollbar { display: none; }
</style>
</head>
<body class="fidelity-subpage bg-surface font-body-md text-on-surface antialiased overflow-x-hidden">
<?php $currentPage = 'investing'; require_once __DIR__ . '/includes/marketing-header.php'; ?>

<main class="max-w-[1152px] mx-auto px-margin-mobile md:px-0">
<!-- Breadcrumbs -->
<nav class="py-md flex items-center gap-xs text-body-sm text-outline">
<a class="hover:text-primary" href="/">Home</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-on-surface">Advanced Trading</span>
</nav>
<!-- Hero Section -->
<section class="py-xl grid md:grid-cols-2 gap-lg items-center">
<div>
<h1 class="font-display-lg text-display-lg text-on-surface mb-sm">Trade smarter</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-lg leading-relaxed">
                    Get trading platforms with advanced tools and in-depth market research and start making smarter trades on a wide range of investment choices, including commission-free online trades for stocks, ETFs, and options.
                </p>
<div class="flex flex-wrap gap-md">
<a href="/register" class="bg-fidelity-green text-on-primary text-sm md:text-headline-md font-bold px-md py-sm md:px-lg md:py-md rounded-lg shadow-sm hover:opacity-90 transition-all">
                        Open a brokerage account
                    </a>
</div>
<p class="text-xs text-outline mt-md">1. Commissions apply for representative-assisted trades. See Fee Schedule for details.</p>
</div>
<div class="relative group">
<div class="absolute -inset-4 bg-primary-container opacity-10 blur-3xl group-hover:opacity-20 transition-opacity"></div>
<img class="relative w-full h-auto drop-shadow-2xl rounded-xl investing-hero-img" data-alt="A clean and modern high-fidelity smartphone display showcasing an advanced trading application with a bright green upward-trending line chart against a dark minimalist UI. The phone is elegantly floating in a light green studio environment with soft, professional directional lighting, creating a high-end corporate fintech aesthetic." src="<?php echo htmlspecialchars($investingHeroImage); ?>"/>
</div>
</section>
<!-- Investment Plans -->
<section class="py-xl border-t border-surface-gray px-margin-mobile md:px-0">
<h2 class="font-headline-lg text-headline-lg mb-sm text-center">What you get when investing and trading at <?php echo htmlspecialchars($siteName); ?></h2>
<p class="font-body-md text-body-md text-on-surface-variant text-center mb-xl max-w-2xl mx-auto">Browse our investment plans and start growing your portfolio with transparent terms and competitive returns.</p>

<?php if (empty($previewPlans)): ?>
<div class="text-center py-12 border border-surface-gray rounded-xl bg-white">
<p class="text-on-surface-variant">No investment plans available at the moment.</p>
<a href="<?php echo htmlspecialchars($investCtaUrl); ?>" class="inline-block mt-md bg-fidelity-green text-white px-lg py-sm rounded-lg font-label-md hover:opacity-90 transition-all">Open an account</a>
</div>
<?php else: ?>
<?php render_public_plan_cards($previewPlans); ?>
<?php render_public_plans_view_all(); ?>
<?php endif; ?>
</section>
<!-- Education / Getting started steps -->
<section class="py-xl bg-surface-container-low -mx-margin-mobile md:-mx-20 px-margin-mobile md:px-20 rounded-3xl mb-xl">
<div class="mb-xl max-w-2xl">
<h2 class="font-headline-lg text-headline-lg mb-sm">How to register and start investing</h2>
<p class="text-on-surface-variant">Follow these four steps to open your account, choose a plan, and begin building your portfolio with <?php echo htmlspecialchars($siteName); ?>.</p>
</div>
<div class="grid md:grid-cols-4 gap-md">
<div class="bg-white p-md rounded-xl h-full border border-surface-gray">
<div class="w-10 h-10 rounded-full bg-fidelity-green text-white font-bold flex items-center justify-center mb-sm text-sm">1</div>
<h4 class="font-headline-md text-[18px] mb-xs">Create your account</h4>
<p class="text-body-sm text-on-surface-variant">Sign up with your email, set a secure password, and complete basic profile details to get started.</p>
<a class="inline-block mt-sm text-fidelity-green font-label-md hover:underline" href="/register">Open an account</a>
</div>
<div class="bg-white p-md rounded-xl h-full border border-surface-gray">
<div class="w-10 h-10 rounded-full bg-fidelity-green text-white font-bold flex items-center justify-center mb-sm text-sm">2</div>
<h4 class="font-headline-md text-[18px] mb-xs">Verify and fund</h4>
<p class="text-body-sm text-on-surface-variant">Complete identity verification, then deposit funds using your preferred payment method so you are ready to invest.</p>
</div>
<div class="bg-white p-md rounded-xl h-full border border-surface-gray">
<div class="w-10 h-10 rounded-full bg-fidelity-green text-white font-bold flex items-center justify-center mb-sm text-sm">3</div>
<h4 class="font-headline-md text-[18px] mb-xs">Choose a plan</h4>
<p class="text-body-sm text-on-surface-variant">Review available investment plans above, compare returns and terms, and select the option that matches your goals.</p>
</div>
<div class="bg-white p-md rounded-xl h-full border border-surface-gray">
<div class="w-10 h-10 rounded-full bg-fidelity-green text-white font-bold flex items-center justify-center mb-sm text-sm">4</div>
<h4 class="font-headline-md text-[18px] mb-xs">Start investing</h4>
<p class="text-body-sm text-on-surface-variant">Confirm your investment amount, submit your order, and track performance from your dashboard as your portfolio grows.</p>
<a class="inline-block mt-sm text-fidelity-green font-label-md hover:underline" href="<?php echo htmlspecialchars($investCtaUrl); ?>">Go to dashboard</a>
</div>
</div>
</section>
<!-- Trust/Awards -->
<section class="py-xl border-t border-surface-gray">
<div class="flex flex-col md:flex-row justify-between items-center gap-lg">
<div class="text-center md:text-left md:max-w-xs">
<h3 class="font-headline-md text-headline-md text-on-surface-variant mb-xs">Industry Recognized</h3>
<p class="text-body-sm">Consistently ranked for advanced tools and researcher power.</p>
</div>
<div class="flex flex-wrap justify-center items-center gap-xl md:gap-12">
<div class="text-center">
<img alt="NerdWallet" class="h-8 mx-auto mb-2 object-contain" src="/uploads/images/markets/logo-nerdwallet.svg">
<div class="text-[10px] uppercase tracking-wider text-outline">Best for Beginners 2026</div>
</div>
<div class="text-center">
<img alt="StockBrokers.com" class="h-8 mx-auto mb-2 object-contain" src="/uploads/images/markets/logo-stockbrokers.svg">
<div class="text-[10px] uppercase tracking-wider text-outline">#1 Overall 2026</div>
</div>
<div class="text-center">
<img alt="Kiplinger" class="h-8 mx-auto mb-2 object-contain" src="/uploads/images/markets/logo-kiplinger.svg">
<div class="text-[10px] uppercase tracking-wider text-outline">Best Online Broker 2025</div>
</div>
</div>
</div>
</section>
<!-- Final CTA -->
<section class="py-xl mb-xl text-center">
<div class="bg-surface-container-high p-lg rounded-2xl relative overflow-hidden">
<div class="absolute top-0 right-0 p-lg opacity-10">
<span class="material-symbols-outlined text-[120px]">trending_up</span>
</div>
<h2 class="font-display-lg text-display-lg mb-sm relative z-10">Get started with <?php echo htmlspecialchars($siteName); ?></h2>
<p class="text-body-lg text-on-surface-variant mb-lg relative z-10">Make your first investment today—open a <?php echo htmlspecialchars($siteName); ?> brokerage account in just minutes.</p>
<a href="/register" class="inline-block bg-fidelity-green text-on-primary text-sm md:text-headline-md font-bold px-md py-sm md:px-xl md:py-md rounded-lg shadow-md hover:opacity-90 transition-all relative z-10">
                    Open a brokerage account
                </a>
</div>
</section>
</main>

<!-- Fixed Floating Help (Mobile) — sits above Smartsupp -->
<a href="/live_chat" class="fixed right-4 md:hidden z-[55] bg-fidelity-green text-on-primary w-14 h-14 rounded-full shadow-lg flex items-center justify-center hover:opacity-90" aria-label="Live chat" style="bottom: calc(5.5rem + env(safe-area-inset-bottom, 0px));">
<span class="material-symbols-outlined">chat_bubble</span>
</a>

<?php require_once __DIR__ . '/includes/marketing-footer.php'; ?>

<script>
(function () {
    var heroImg = document.querySelector('.investing-hero-img');
    if (!heroImg) return;
    heroImg.addEventListener('mousemove', function (e) {
        var rect = heroImg.getBoundingClientRect();
        var x = (e.clientX - rect.left) / rect.width - 0.5;
        var y = (e.clientY - rect.top) / rect.height - 0.5;
        heroImg.style.transform = 'perspective(1000px) rotateY(' + (x * 5) + 'deg) rotateX(' + (-y * 5) + 'deg) translateY(-5px)';
    });
    heroImg.addEventListener('mouseleave', function () {
        heroImg.style.transform = 'perspective(1000px) rotateY(0deg) rotateX(0deg) translateY(0px)';
    });
})();
</script>
</body>
</html>
