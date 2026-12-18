<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/blog-posts.php';
$siteName = get_site_name();
$pageTitle = 'Wealth Management Offerings | ' . $siteName;
$helpCentreUrl = '/help_centre';
$wealthBlogSlugs = [
    'what-is-financial-planning',
    'three-strategies-building-wealth',
    'power-of-planning-together',
    'diversify-across-asset-classes',
    'estate-planning-basics',
    'managing-market-volatility',
];
$wealthBlogPosts = get_blog_posts_by_slugs($wealthBlogSlugs);
$wealthFeaturedPosts = array_slice($wealthBlogPosts, 0, 3);
?>
<!DOCTYPE html>
<html <?php echo brand_html_attrs('light'); ?>>
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<?php require_once __DIR__ . '/includes/marketing-head.php'; ?>
<style>
html[data-brand] body .wealth-light-card,
html[data-brand] body .wealth-light-card h3,
html[data-brand] body .wealth-light-card .text-on-surface { color: #111111 !important; }
html[data-brand] body .wealth-light-card { background: #ffffff !important; }
html[data-brand] body .wealth-light-card p,
html[data-brand] body .wealth-light-card .text-on-surface-variant { color: #525252 !important; }
html[data-brand] body .wealth-light-card .wealth-amount,
html[data-brand] body .wealth-light-card .text-fidelity-green { color: #15803d !important; }
html[data-brand] body .wealth-light-card a.bg-fidelity-green { color: #ffffff !important; }
html[data-brand] body .wealth-award-band { background: #f4f4f4 !important; color: #111111 !important; }
html[data-brand] body .wealth-award-band h3,
html[data-brand] body .wealth-award-band .text-on-surface { color: #111111 !important; }
html[data-brand] body .wealth-award-band p,
html[data-brand] body .wealth-award-band .text-on-surface-variant { color: #3f3f3f !important; }
html[data-brand="evergreen"] body .wealth-light-card .wealth-amount,
html[data-brand="evergreen"] body .wealth-light-card .text-fidelity-green { color: #185E08 !important; }
html[data-brand="mono"] body .wealth-light-card .wealth-amount,
html[data-brand="mono"] body .wealth-light-card .text-fidelity-green { color: #166534 !important; }
html[data-brand="crimson"] body .wealth-light-card .wealth-amount,
html[data-brand="crimson"] body .wealth-light-card .text-fidelity-green { color: #15803d !important; }
</style>
</head>
<body class="fidelity-subpage bg-background text-on-surface font-body-md antialiased overflow-x-hidden">
<?php $currentPage = 'wealth'; require_once __DIR__ . '/includes/marketing-header.php'; ?>

<main>
<!-- Hero Section -->
<section class="relative h-[600px] flex items-center overflow-hidden">
<div class="absolute inset-0 z-0">
<img class="w-full h-full object-cover" alt="Wealth management hero" src="/uploads/images/happy-couple-with-two-children.jpg"/>
<div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/40 to-transparent"></div>
</div>
<div class="relative z-10 w-full px-margin-desktop max-w-[1152px] mx-auto">
<div class="max-w-2xl text-white">
<h1 class="font-display-lg text-display-lg mb-sm">A Wealth Management partner that can help turn your dreams into reality</h1>
<p class="font-body-lg text-body-lg text-white/90 mb-lg">With our personalized planning and investment management capabilities, we can help you reach your goals, no matter where you are in life.</p>
<div class="flex flex-wrap gap-sm">
<a href="<?php echo htmlspecialchars($helpCentreUrl); ?>" class="inline-block bg-fidelity-green text-white px-xl py-md rounded font-label-md text-[16px] hover:opacity-90 transition-all shadow-lg active:scale-95">Find an advisor</a>
<a href="<?php echo htmlspecialchars($helpCentreUrl); ?>" class="inline-block bg-white/10 backdrop-blur-md border border-white/30 text-white px-xl py-md rounded font-label-md text-[16px] hover:bg-white/20 transition-all active:scale-95">Connect with your advisor</a>
</div>
</div>
</div>
</section>
<!-- Offerings Grid -->
<section class="py-xl bg-surface-container-lowest">
<div class="max-w-[1152px] mx-auto px-margin-desktop">
<div class="text-center mb-xl">
<h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Ways to plan and invest for anything you want to achieve</h2>
<p class="text-on-surface-variant max-w-2xl mx-auto font-body-md">We support a broad range of financial needs with service and dedication. From retirement to building an enduring legacy.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Digital advice tier -->
<div class="bento-card bg-white p-md rounded-lg flex flex-col h-full">
<div class="mb-lg">
<span class="text-fidelity-green text-label-md font-bold uppercase tracking-widest mb-xs block">Digital Advice</span>
<h3 class="font-headline-md text-headline-md mb-xs"><?php echo htmlspecialchars($siteName); ?> Go®</h3>
<p class="text-on-surface-variant text-body-sm h-12">Professional, affordable money management with automatic rebalancing.</p>
</div>
<div class="mt-auto border-t border-surface-gray pt-md">
<div class="flex justify-between items-center mb-md">
<span class="text-label-md text-on-surface-variant">General Eligibility</span>
<span class="font-bold text-on-surface">$0</span>
</div>
<a href="/register" class="block w-full text-center bg-fidelity-green text-white py-sm rounded font-label-md hover:opacity-90 transition-all">Get started</a>
</div>
</div>
<!-- Advisory Services -->
<div class="bento-card bg-white p-md rounded-lg flex flex-col h-full">
<div class="mb-lg">
<span class="text-institutional-blue text-label-md font-bold uppercase tracking-widest mb-xs block">Team Advice</span>
<h3 class="font-headline-md text-headline-md mb-xs">Advisory Services</h3>
<p class="text-on-surface-variant text-body-sm h-12">Connect with a team of advisors about your plans and portfolio strategy.</p>
</div>
<div class="mt-auto border-t border-surface-gray pt-md">
<div class="flex justify-between items-center mb-md">
<span class="text-label-md text-on-surface-variant">General Eligibility</span>
<span class="font-bold text-on-surface">$50,000</span>
</div>
<a href="<?php echo htmlspecialchars($helpCentreUrl); ?>" class="block w-full text-center border border-institutional-blue text-institutional-blue py-sm rounded font-label-md hover:bg-institutional-blue/5 transition-all">Talk to a team member</a>
</div>
</div>
<!-- Wealth Management -->
<div class="bento-card bg-white p-md rounded-lg flex flex-col h-full border-fidelity-green/30 ring-1 ring-fidelity-green/5">
<div class="mb-lg">
<span class="text-fidelity-green text-label-md font-bold uppercase tracking-widest mb-xs block">Dedicated Advisor</span>
<h3 class="font-headline-md text-headline-md mb-xs">Wealth Management</h3>
<p class="text-on-surface-variant text-body-sm h-12">One-to-one proactive planning for your full financial picture.</p>
</div>
<div class="mt-auto border-t border-surface-gray pt-md">
<div class="flex justify-between items-center mb-md">
<span class="text-label-md text-on-surface-variant">General Eligibility</span>
<span class="font-bold text-on-surface">$500,000</span>
</div>
<a href="<?php echo htmlspecialchars($helpCentreUrl); ?>" class="block w-full text-center bg-fidelity-green text-white py-sm rounded font-label-md hover:opacity-90 transition-all">Find an advisor</a>
</div>
</div>
<!-- Private Wealth -->
<div class="bento-card wealth-light-card brand-light bg-white p-md rounded-lg flex flex-col h-full border-fidelity-green/30 ring-1 ring-fidelity-green/5">
<div class="mb-lg">
<span class="text-fidelity-green text-label-md font-bold uppercase tracking-widest mb-xs block">Advisor-Led Team</span>
<h3 class="font-headline-md text-headline-md mb-xs text-on-surface">Private Wealth</h3>
<p class="text-on-surface-variant text-body-sm h-12">Concierge service and advanced planning for complex wealth needs.</p>
</div>
<div class="mt-auto border-t border-surface-gray pt-md">
<div class="flex justify-between items-center mb-md">
<span class="text-label-md text-on-surface-variant">General Eligibility</span>
<span class="font-bold text-fidelity-green wealth-amount">$2 Million</span>
</div>
<a href="/live_chat" class="block w-full text-center bg-fidelity-green text-white py-sm rounded font-label-md hover:opacity-90 transition-all">Contact us</a>
</div>
</div>
</div>
</div>
</section>
<!-- Features Section -->
<section class="py-xl bg-background">
<div class="max-w-[1152px] mx-auto px-margin-desktop">
<h2 class="font-headline-lg text-headline-lg text-on-surface mb-lg text-center">What <?php echo htmlspecialchars($siteName); ?> Wealth Management can offer you</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
<div class="text-center group">
<div class="w-20 h-20 mx-auto bg-surface-container rounded-full flex items-center justify-center mb-md group-hover:bg-institutional-blue/10 transition-colors">
<span class="material-symbols-outlined text-institutional-blue text-4xl" style="font-variation-settings: 'FILL' 1;">person</span>
</div>
<h4 class="font-headline-md text-headline-md mb-xs">A dedicated advisor</h4>
<p class="text-on-surface-variant text-body-md">Your advisor will get to know what's important to you and create a customized wealth plan that evolves as your life does.</p>
</div>
<div class="text-center group">
<div class="w-20 h-20 mx-auto bg-surface-container rounded-full flex items-center justify-center mb-md group-hover:bg-fidelity-green/10 transition-colors">
<span class="material-symbols-outlined text-fidelity-green text-4xl" style="font-variation-settings: 'FILL' 1;">analytics</span>
</div>
<h4 class="font-headline-md text-headline-md mb-xs">Comprehensive planning</h4>
<p class="text-on-surface-variant text-body-md">Prepare for what's next with an approach to planning built around what matters to you, from retirement to estate management.</p>
</div>
<div class="text-center group">
<div class="w-20 h-20 mx-auto bg-surface-container rounded-full flex items-center justify-center mb-md group-hover:bg-institutional-blue/10 transition-colors">
<span class="material-symbols-outlined text-institutional-blue text-4xl" style="font-variation-settings: 'FILL' 1;">query_stats</span>
</div>
<h4 class="font-headline-md text-headline-md mb-xs">Personalized strategy</h4>
<p class="text-on-surface-variant text-body-md">We'll create an investment strategy tailored around your overall preferences and full household financial picture.</p>
</div>
</div>
</div>
</section>
<!-- Awards Section -->
<section class="wealth-award-band brand-light py-lg bg-surface-container-low text-on-surface">
<div class="max-w-[1152px] mx-auto px-margin-desktop flex flex-col md:flex-row items-center gap-lg">
<div class="flex-shrink-0 bg-white p-sm rounded-lg">
<img class="w-24 h-24 object-contain" alt="Kiplinger Readers Choice Award" src="/uploads/images/external/ext_11511e05e428.jpg"/>
</div>
<div>
<h3 class="font-headline-md text-headline-md mb-xs text-on-surface">Award-winning service that sets us apart</h3>
<p class="text-on-surface-variant font-body-md"><?php echo htmlspecialchars($siteName); ?> Wealth Management was named the overall winner in Kiplinger's Readers' Choice Awards for its exceptional financial advice, trustworthiness, and client satisfaction.</p>
</div>
</div>
</section>
<section class="py-xl bg-surface-container-low">
<div class="max-w-[1152px] mx-auto px-margin-desktop">
<div class="flex flex-col md:flex-row justify-between items-end gap-md mb-xl">
<h2 class="font-headline-lg text-headline-lg text-on-surface">Insights and strategies from <?php echo htmlspecialchars($siteName); ?> Wealth Management</h2>
<a class="text-institutional-blue font-label-md hover:underline shrink-0" href="/blog">View all articles</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-lg">
<?php foreach ($wealthFeaturedPosts as $post):
    $blogUrl = '/blog/' . rawurlencode($post['slug']);
?>
<div class="bg-white rounded-lg overflow-hidden bento-card border border-surface-gray flex flex-col">
<div class="h-48 relative">
<a href="<?php echo htmlspecialchars($blogUrl); ?>"><img class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($post['title']); ?>" src="<?php echo htmlspecialchars($post['image']); ?>"></a>
</div>
<div class="p-md flex-grow flex flex-col">
<div class="flex items-center gap-sm mb-xs">
<span class="text-label-md text-on-surface-variant bg-surface-container px-xs py-base rounded"><?php echo htmlspecialchars($post['category']); ?></span>
<span class="text-label-md text-on-surface-variant"><?php echo htmlspecialchars($post['read_time']); ?></span>
</div>
<h4 class="font-headline-md text-headline-md mb-sm"><a class="hover:text-institutional-blue transition-colors" href="<?php echo htmlspecialchars($blogUrl); ?>"><?php echo htmlspecialchars($post['title']); ?></a></h4>
<p class="text-on-surface-variant text-body-sm mb-md flex-grow"><?php echo htmlspecialchars($post['excerpt']); ?></p>
<a class="mt-auto text-institutional-blue font-label-md font-bold uppercase tracking-wider hover:opacity-70 transition-opacity" href="<?php echo htmlspecialchars($blogUrl); ?>">Read more</a>
</div>
</div>
<?php endforeach; ?>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<?php foreach (array_slice($wealthBlogPosts, 3) as $post):
    $blogUrl = '/blog/' . rawurlencode($post['slug']);
?>
<div class="bg-white rounded-lg p-md border border-surface-gray flex flex-col">
<span class="text-label-md text-on-surface-variant mb-xs"><?php echo htmlspecialchars($post['category']); ?> · <?php echo htmlspecialchars($post['read_time']); ?></span>
<h4 class="font-headline-md text-[18px] mb-sm"><a class="hover:text-institutional-blue transition-colors" href="<?php echo htmlspecialchars($blogUrl); ?>"><?php echo htmlspecialchars($post['title']); ?></a></h4>
<p class="text-on-surface-variant text-body-sm mb-md flex-grow"><?php echo htmlspecialchars($post['excerpt']); ?></p>
<a class="text-institutional-blue font-label-md hover:underline" href="<?php echo htmlspecialchars($blogUrl); ?>">Read more</a>
</div>
<?php endforeach; ?>
</div>
</div>
</section>
<!-- CTA Section -->
<section class="py-xl bg-fidelity-green text-white relative overflow-hidden">
<div class="absolute inset-0 opacity-10 pointer-events-none">
<svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100">
<path d="M0 100 Q 25 25 50 50 T 100 0" fill="none" stroke="white" stroke-width="0.5"></path>
</svg>
</div>
<div class="max-w-[1152px] mx-auto px-margin-desktop text-center relative z-10">
<h2 class="font-display-lg text-display-lg mb-sm">Let's talk about your goals</h2>
<p class="font-body-lg text-body-lg text-white/90 mb-lg max-w-2xl mx-auto">A conversation with an advisor is the first step to helping you find the right approach to reach your life's ambitions.</p>
<div class="flex flex-wrap justify-center gap-md">
<a href="<?php echo htmlspecialchars($helpCentreUrl); ?>" class="inline-block bg-white text-fidelity-green px-xl py-md rounded font-label-md text-[16px] font-bold hover:bg-surface-gray transition-all shadow-xl active:scale-95">Find an advisor</a>
<a href="/live_chat" class="inline-block border-2 border-white text-white px-xl py-md rounded font-label-md text-[16px] font-bold hover:bg-white/10 transition-all active:scale-95">Contact support</a>
</div>
</div>
</section>
</main>

<?php require_once __DIR__ . '/includes/marketing-footer.php'; ?>

<script>
(function () {
    var observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-8');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    document.querySelectorAll('.bento-card').forEach(function (card) {
        card.classList.add('opacity-0', 'translate-y-8', 'transition-all', 'duration-700');
        observer.observe(card);
    });
})();
</script>
</body>
</html>
