<?php
require_once __DIR__ . '/includes/helpers.php';
$siteName = get_site_name();
$pageTitle = 'About Us | ' . $siteName . ' - Institutional Grade Trading';
$heroBg = '/uploads/images/abou_us.jpg';
if (get_site_setting('about_header_image_enabled', '0') === '1') {
    $headerImg = trim((string) (get_site_setting('header_image', '') ?? ''));
    if ($headerImg !== '') {
        $heroBg = $headerImg;
    }
}
$infraBg = '/uploads/images/bull_trade.jpg';
$ctaBg = '/uploads/images/evergren_cmarket.jpg';
$aboutYoutubeEmbed = null;
if (get_site_setting('about_youtube_enabled', '0') === '1') {
    $aboutYoutubeEmbed = get_youtube_embed_url(get_site_setting('about_youtube_url', ''));
}
$founderName = trim((string) (get_site_setting('about_founder_name', 'Martin Harris') ?? 'Martin Harris'));
if ($founderName === '') {
    $founderName = 'Martin Harris';
}
$founderTitle = trim((string) (get_site_setting('about_founder_title', 'Founder & CEO') ?? 'Founder & CEO'));
if ($founderTitle === '') {
    $founderTitle = 'Founder & CEO';
}
$founderQuoteDefault = 'In a world of noise, we provide the clarity of computation. Our goal is to build a bridge to the future of finance, where every investor has institutional-grade weaponry in their arsenal.';
$founderQuote = trim((string) (get_site_setting('about_founder_quote', $founderQuoteDefault) ?? $founderQuoteDefault));
if ($founderQuote === '') {
    $founderQuote = $founderQuoteDefault;
}
$founderImage = trim((string) (get_site_setting('about_founder_image', '') ?? ''));
?>
<!DOCTYPE html>
<html <?php echo brand_html_attrs(''); ?>>
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<?php require_once __DIR__ . '/includes/marketing-head.php'; ?>
<style>
.active-dot { box-shadow: 0 0 8px var(--brand-button); }
.about-hero-bg {
  background-image: url('<?php echo htmlspecialchars($heroBg); ?>');
  background-size: cover;
  background-position: center;
}
.about-infra-bg {
  background-image: url('<?php echo htmlspecialchars($infraBg); ?>');
  background-size: cover;
}
.about-cta-bg {
  background-image: url('<?php echo htmlspecialchars($ctaBg); ?>');
  background-size: cover;
  background-position: center;
}
.about-trust-bar {
  background: linear-gradient(135deg, var(--brand-button) 0%, #5A141C 55%, #3A0E14 100%);
}
html[data-brand="evergreen"] .about-trust-bar {
  background: linear-gradient(135deg, var(--brand-button) 0%, #185E08 55%, #0d3a05 100%);
}
html[data-brand="mono"] .about-trust-bar {
  background: linear-gradient(135deg, #404040 0%, #252525 55%, #0F0F0F 100%);
}
.about-load-bar {
  width: 0;
  height: 100%;
  border-radius: 9999px;
  background: linear-gradient(90deg, var(--brand-accent, var(--brand-button)) 0%, var(--brand-button) 55%, var(--brand-button-hover) 100%);
  transition: width 1.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.about-load-bar.is-loaded { width: 85%; }
</style>
</head>
<body class="marketing-page font-body-md bg-background text-on-surface selection:bg-primary-container selection:text-on-primary overflow-x-hidden">
<?php $currentPage = 'about_us'; require_once __DIR__ . '/includes/marketing-header.php'; ?>

<main>
<!-- Hero -->
<section class="about-hero-contrast relative min-h-[85vh] flex items-center justify-center overflow-hidden brand-dark">
<div class="absolute inset-0 z-0 about-hero-bg opacity-50"></div>
<div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/35 to-background z-10"></div>
<div class="relative z-20 max-w-container-max mx-auto px-4 md:px-margin-desktop text-center py-16">
<span class="inline-block font-label-xs text-label-xs text-surface-tint tracking-[0.2em] mb-4 border border-surface-tint/30 px-4 py-1 rounded-full bg-surface-tint/5">ESTABLISHED 2021</span>
<h1 class="font-display text-4xl sm:text-5xl lg:text-display text-text-primary mb-6 max-w-4xl mx-auto text-glow">
Democratizing Wealth Creation <span class="text-primary-container">Through AI.</span>
</h1>
<p class="font-body-lg text-body-lg text-text-secondary max-w-2xl mx-auto mb-10">
<?php echo htmlspecialchars($siteName); ?> is more than a trading platform. We are a collective of financial engineers and AI researchers dedicated to leveling the playing field in global crypto markets.
</p>
<div class="flex flex-col sm:flex-row gap-4 justify-center">
<a href="#infrastructure" class="bg-primary-container text-on-primary px-8 py-4 font-label-sm text-label-sm rounded-lg inline-flex items-center justify-center gap-2 hover:brightness-110 transition-all">
VIEW OUR INFRASTRUCTURE <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<a href="/legal_centre" class="border border-low text-text-primary px-8 py-4 font-label-sm text-label-sm rounded-lg hover:bg-white/5 transition-all inline-flex items-center justify-center">
OUR WHITE PAPER
</a>
</div>
</div>
</section>

<!-- Social Proof Stats Bar -->
<section class="about-trust-bar py-12 border-y border-white/10">
<div class="max-w-container-max mx-auto px-4 md:px-margin-desktop">
<div class="flex flex-col md:flex-row items-center justify-between gap-8">
<div class="flex items-center gap-4">
<div class="flex -space-x-3">
<div class="w-10 h-10 rounded-full border-2 border-white/30 bg-white/15 flex items-center justify-center"><span class="material-symbols-outlined text-white text-[16px]">person</span></div>
<div class="w-10 h-10 rounded-full border-2 border-white/30 bg-white/15 flex items-center justify-center"><span class="material-symbols-outlined text-white text-[16px]">person</span></div>
<div class="w-10 h-10 rounded-full border-2 border-white/30 bg-white/15 flex items-center justify-center"><span class="material-symbols-outlined text-white text-[16px]">person</span></div>
</div>
<div>
<p class="font-headline-md text-headline-md text-white leading-none">Trusted by 250k+</p>
<p class="font-label-xs text-label-xs text-white/80 mt-1 uppercase">Active Institutional &amp; Retail Traders</p>
</div>
</div>
<div class="flex flex-wrap justify-center gap-6">
<span class="font-label-sm text-label-sm text-white/85">OPERATING IN 45+ COUNTRIES</span>
<div class="flex gap-3 items-center">
<div class="w-6 h-4 bg-white/25 rounded-sm"></div>
<div class="w-6 h-4 bg-white/25 rounded-sm"></div>
<div class="w-6 h-4 bg-white/25 rounded-sm"></div>
<div class="w-6 h-4 bg-white/25 rounded-sm"></div>
<div class="w-6 h-4 bg-white/25 rounded-sm"></div>
</div>
</div>
</div>
</div>
</section>

<!-- Vision & Mission -->
<section class="py-section-padding relative">
<div class="absolute right-0 top-0 w-1/3 h-full opacity-10 pointer-events-none about-infra-bg"></div>
<div class="max-w-container-max mx-auto px-4 md:px-margin-desktop grid md:grid-cols-2 gap-16 items-center">
<div class="space-y-12">
<div class="glass-panel p-8 md:p-12 rounded-xl">
<span class="text-primary-container font-label-xs text-label-xs uppercase tracking-widest mb-4 block">Our Vision</span>
<h2 class="font-headline-lg text-headline-lg text-text-primary mb-6">Interface Between Human Intuition and Machine Intelligence.</h2>
<p class="font-body-md text-body-md text-text-secondary leading-relaxed">
To become the world's most trusted interface between human intuition and machine intelligence, fostering a financial ecosystem where high-frequency precision is accessible to all.
</p>
</div>
<div class="glass-panel p-8 md:p-12 rounded-xl">
<span class="text-primary-container font-label-xs text-label-xs uppercase tracking-widest mb-4 block">Our Mission</span>
<h2 class="font-headline-lg text-headline-lg text-text-primary mb-6">Eliminating the Emotional Bias of Trading.</h2>
<p class="font-body-md text-body-md text-text-secondary leading-relaxed">
By integrating deep learning with high-frequency execution, we eliminate the emotional bias of trading, delivering consistent performance through rigorous technical infrastructure.
</p>
</div>
</div>
<div class="relative group">
<div class="absolute -inset-1 bg-gradient-to-r from-primary-container/20 to-transparent rounded-xl blur-2xl group-hover:blur-3xl transition-all duration-500 opacity-50"></div>
<div class="relative glass-panel rounded-xl overflow-hidden aspect-square flex items-center justify-center p-4">
<img class="w-full h-full object-cover rounded shadow-2xl" alt="Crypto assets and digital market infrastructure" src="/uploads/images/crypto-assets.jpg" onerror="this.onerror=null;this.src='/uploads/images/crypto-assets.png'"/>
</div>
</div>
</div>
</section>

<?php if ($aboutYoutubeEmbed): ?>
<section class="py-section-padding bg-surface-container-low">
<div class="max-w-container-max mx-auto px-4 md:px-margin-desktop">
<div class="text-center mb-8">
<h2 class="font-headline-lg text-headline-lg text-text-primary mb-2">Watch our story</h2>
<p class="text-text-secondary font-body-md">Learn more about <?php echo htmlspecialchars($siteName); ?>.</p>
</div>
<div class="relative w-full max-w-4xl mx-auto aspect-video rounded-xl overflow-hidden border border-low shadow-lg">
<iframe class="absolute inset-0 w-full h-full" src="<?php echo htmlspecialchars($aboutYoutubeEmbed); ?>" title="About video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
</div>
</div>
</section>
<?php endif; ?>

<!-- The Standard -->
<section class="py-section-padding bg-surface-container-lowest">
<div class="max-w-container-max mx-auto px-4 md:px-margin-desktop">
<div class="text-center mb-16">
<h2 class="font-headline-lg text-headline-lg text-text-primary mb-4">The <?php echo htmlspecialchars($siteName); ?> Standard</h2>
<div class="w-24 h-1 bg-primary-container mx-auto"></div>
</div>
<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
<div class="p-8 border border-low hover:border-primary-container/30 transition-all group rounded-xl">
<div class="w-12 h-12 bg-primary-container/10 flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary-container/20 transition-colors">
<span class="material-symbols-outlined text-primary-container text-[28px]">visibility</span>
</div>
<h3 class="font-headline-md text-headline-md text-text-primary mb-4">Transparency</h3>
<p class="font-body-md text-body-md text-text-secondary">Open-source validation of our execution logic and 1:1 asset backing on all custodial wallets.</p>
</div>
<div class="p-8 border border-low hover:border-primary-container/30 transition-all group rounded-xl">
<div class="w-12 h-12 bg-primary-container/10 flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary-container/20 transition-colors">
<span class="material-symbols-outlined text-primary-container text-[28px]">rocket_launch</span>
</div>
<h3 class="font-headline-md text-headline-md text-text-primary mb-4">Innovation</h3>
<p class="font-body-md text-body-md text-text-secondary">Proprietary neural networks optimized for volatile crypto-asset liquidity management.</p>
</div>
<div class="p-8 border border-low hover:border-primary-container/30 transition-all group rounded-xl">
<div class="w-12 h-12 bg-primary-container/10 flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary-container/20 transition-colors">
<span class="material-symbols-outlined text-primary-container text-[28px]">verified_user</span>
</div>
<h3 class="font-headline-md text-headline-md text-text-primary mb-4">Security</h3>
<p class="font-body-md text-body-md text-text-secondary">Multi-sig authorization and cold-storage protocols designed by former intelligence engineers.</p>
</div>
<div class="p-8 border border-low hover:border-primary-container/30 transition-all group rounded-xl">
<div class="w-12 h-12 bg-primary-container/10 flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary-container/20 transition-colors">
<span class="material-symbols-outlined text-primary-container text-[28px]">speed</span>
</div>
<h3 class="font-headline-md text-headline-md text-text-primary mb-4">Performance</h3>
<p class="font-body-md text-body-md text-text-secondary">Microsecond latency through a global mesh network of high-frequency data nodes.</p>
</div>
</div>
</div>
</section>

<!-- Technical Infrastructure -->
<section id="infrastructure" class="py-section-padding relative overflow-hidden scroll-mt-24">
<div class="absolute inset-0 about-infra-bg bg-fixed opacity-5"></div>
<div class="max-w-container-max mx-auto px-4 md:px-margin-desktop relative z-10">
<div class="grid lg:grid-cols-2 gap-20 items-center">
<div>
<span class="font-label-xs text-label-xs text-primary-container tracking-widest block mb-4">INFRASTRUCTURE</span>
<h2 class="font-display text-headline-lg text-text-primary mb-8">Uncompromising Engineering for Uninterrupted Trading.</h2>
<div class="space-y-8">
<div class="flex gap-6">
<div class="mt-1"><span class="material-symbols-outlined text-primary-container">layers</span></div>
<div>
<h4 class="font-headline-md text-headline-md text-text-primary mb-2">Multi-Layer Security Architecture</h4>
<p class="font-body-md text-body-md text-text-secondary">Our 'Shield' protocol separates transaction authorization from private key exposure, ensuring zero-trust environments across all server nodes.</p>
</div>
</div>
<div class="flex gap-6">
<div class="mt-1"><span class="material-symbols-outlined text-primary-container">cloud_sync</span></div>
<div>
<h4 class="font-headline-md text-headline-md text-text-primary mb-2">Cloud-Native Scalability</h4>
<p class="font-body-md text-body-md text-text-secondary">Dynamic auto-scaling that handles 500k+ transactions per second during high-volatility events without performance degradation.</p>
</div>
</div>
</div>
</div>
<div class="glass-panel rounded-xl overflow-hidden shadow-2xl border border-primary-container/20">
<div class="bg-surface-container px-6 py-4 border-b border-low flex justify-between items-center">
<div class="flex items-center gap-3">
<div class="flex gap-1.5">
<div class="w-3 h-3 rounded-full bg-error/40"></div>
<div class="w-3 h-3 rounded-full bg-primary-container/40"></div>
<div class="w-3 h-3 rounded-full bg-success/40"></div>
</div>
<span class="font-label-xs text-label-xs text-text-secondary">REAL-TIME SYSTEM MONITOR</span>
</div>
<div class="flex items-center gap-2">
<div class="w-2 h-2 rounded-full bg-success active-dot animate-pulse"></div>
<span class="font-label-xs text-label-xs text-success uppercase">Operational</span>
</div>
</div>
<div class="p-8 space-y-6 font-data-mono text-data-mono">
<div class="flex justify-between items-center border-b border-low pb-4">
<span class="text-text-secondary">Node A: Amsterdam High-Freq</span>
<span class="text-success font-bold">ACTIVE</span>
</div>
<div class="flex justify-between items-center border-b border-low pb-4">
<span class="text-text-secondary">Node B: Singapore Neural Hub</span>
<span class="text-success font-bold">ACTIVE</span>
</div>
<div class="flex justify-between items-center border-b border-low pb-4">
<span class="text-text-secondary">Node C: New York Liquidity Relay</span>
<span class="text-primary-container font-bold">STANDBY</span>
</div>
<div class="pt-4">
<div class="flex justify-between mb-2">
<span class="text-text-secondary text-label-xs">NETWORK LOAD CAPACITY</span>
<span class="text-text-primary text-label-xs" id="about-load-pct">0%</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="about-load-bar" id="about-load-bar" data-target="85" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" role="progressbar"></div>
</div>
</div>
<div class="mt-8 p-4 bg-background/50 rounded border border-low">
<p class="text-text-secondary text-label-xs leading-relaxed">
[SYS_LOG]: LATENCY &lt; 4MS // NEURAL_NET_V4 DEPLOYED // PACKET_LOSS: 0.0001%
</p>
</div>
</div>
</div>
</div>
</div>
</section>

<!-- Founder Quote -->
<section class="py-section-padding bg-bg-subtle relative overflow-hidden">
<div class="max-w-4xl mx-auto px-4 md:px-margin-desktop text-center relative z-10">
<div class="mb-12 inline-block">
<div class="w-24 h-24 rounded-full border-2 border-primary-container p-1 mx-auto mb-6">
<div class="w-full h-full rounded-full bg-surface-container-highest flex items-center justify-center overflow-hidden">
<?php if ($founderImage !== ''): ?>
<img src="<?php echo htmlspecialchars($founderImage); ?>" alt="<?php echo htmlspecialchars($founderName); ?>" class="w-full h-full object-cover"/>
<?php else: ?>
<span class="material-symbols-outlined text-primary-container text-[48px]">person</span>
<?php endif; ?>
</div>
</div>
<p class="font-headline-md text-headline-md text-text-primary"><?php echo htmlspecialchars($founderName); ?></p>
<p class="font-label-xs text-label-xs text-primary-container tracking-widest uppercase"><?php echo htmlspecialchars($founderTitle); ?></p>
</div>
<blockquote class="font-display text-headline-lg text-text-primary italic leading-tight mb-12">
"<?php echo htmlspecialchars($founderQuote); ?>"
</blockquote>
<div class="flex justify-center">
<div class="w-12 h-1 bg-primary-container/30"></div>
</div>
</div>
<span class="absolute top-0 left-10 text-[200px] font-display text-white/5 pointer-events-none select-none" aria-hidden="true">"</span>
<span class="absolute bottom-0 right-10 text-[200px] font-display text-white/5 pointer-events-none select-none" aria-hidden="true">"</span>
</section>

<!-- Global Stats -->
<section class="py-24 border-t border-low">
<div class="max-w-container-max mx-auto px-4 md:px-margin-desktop">
<div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
<div>
<p class="font-display text-[48px] text-primary-container mb-2">42</p>
<p class="font-label-sm text-label-sm text-text-secondary uppercase">Countries Supported</p>
</div>
<div>
<p class="font-display text-[48px] text-primary-container mb-2">$14B+</p>
<p class="font-label-sm text-label-sm text-text-secondary uppercase">Assets Traded</p>
</div>
<div>
<p class="font-display text-[48px] text-primary-container mb-2">99.9%</p>
<p class="font-label-sm text-label-sm text-text-secondary uppercase">Uptime History</p>
</div>
<div>
<p class="font-display text-[48px] text-primary-container mb-2">24/7</p>
<p class="font-label-sm text-label-sm text-text-secondary uppercase">Expert Support</p>
</div>
</div>
</div>
</section>

<!-- CTA -->
<section class="py-section-padding px-4 md:px-margin-desktop">
<div class="max-w-container-max mx-auto glass-panel rounded-2xl p-12 md:p-20 text-center relative overflow-hidden group">
<div class="absolute inset-0 about-cta-bg opacity-25 group-hover:opacity-45 transition-opacity duration-700"></div>
<div class="absolute inset-0 bg-gradient-to-t from-background via-background/85 to-background/55"></div>
<div class="absolute inset-0 bg-primary-container/10 opacity-40 group-hover:opacity-70 transition-opacity duration-700"></div>
<h2 class="font-display text-headline-lg text-text-primary mb-6 relative z-10">Ready to trade at the speed of light?</h2>
<p class="font-body-lg text-body-lg text-text-secondary mb-10 max-w-xl mx-auto relative z-10">Join <?php echo htmlspecialchars($siteName); ?> and experience the precision of institutional-grade AI trading signals.</p>
<div class="flex flex-col sm:flex-row gap-4 justify-center relative z-10">
<a href="/register" class="bg-primary-container text-on-primary px-10 py-5 font-label-sm text-label-sm rounded-lg hover:brightness-110 active:scale-95 transition-all inline-flex items-center justify-center">CREATE YOUR ACCOUNT</a>
<a href="/live_chat" class="border border-low text-text-primary px-10 py-5 font-label-sm text-label-sm rounded-lg hover:bg-white/5 transition-all inline-flex items-center justify-center">CONTACT INSTITUTIONAL DESK</a>
</div>
</div>
</section>
</main>

<?php require_once __DIR__ . '/includes/marketing-footer.php'; ?>
<script>
(function () {
  var bar = document.getElementById('about-load-bar');
  var pct = document.getElementById('about-load-pct');
  if (!bar) return;
  var target = parseInt(bar.getAttribute('data-target') || '85', 10);
  if (isNaN(target)) target = 85;
  var started = false;
  function run() {
    if (started) return;
    started = true;
    requestAnimationFrame(function () {
      bar.classList.add('is-loaded');
      bar.setAttribute('aria-valuenow', String(target));
    });
    var n = 0;
    var step = Math.max(1, Math.round(target / 28));
    var timer = setInterval(function () {
      n = Math.min(target, n + step);
      if (pct) pct.textContent = n + '%';
      if (n >= target) clearInterval(timer);
    }, 40);
  }
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          run();
          io.disconnect();
        }
      });
    }, { threshold: 0.35 });
    io.observe(bar);
  } else {
    run();
  }
})();
</script>
</body>
</html>
