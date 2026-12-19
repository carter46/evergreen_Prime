<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/marketing-plan-preview.php';
$siteName = get_site_name();
$homePlans = public_plan_preview(load_enabled_investment_plans(), 3);
$pageTitle = $siteName . ' - Retirement Plans, Investing, Brokerage';

$homeImage = static function (string $filename, ?string $fallback = null): string {
    $dir = __DIR__ . '/uploads/images/';
    if (is_file($dir . $filename)) {
        return '/uploads/images/' . $filename;
    }
    if ($fallback !== null && is_file($dir . $fallback)) {
        return '/uploads/images/' . $fallback;
    }
    if (is_file($dir . 'markets/placeholder.svg')) {
        return '/uploads/images/markets/placeholder.svg';
    }
    return '/uploads/images/' . $filename;
};

$heroDefaults = [
    $homeImage('hero_slide1.jpg', 'hero_slide2.jpg'),
    $homeImage('hero_slide2.jpg'),
    $homeImage('hero_slide3.jpg'),
];
$heroSlides = [];
for ($hi = 1; $hi <= 3; $hi++) {
    $custom = trim((string) (get_site_setting('homepage_hero_slide_' . $hi, '') ?? ''));
    if ($custom === '') {
        $heroSlides[] = $heroDefaults[$hi - 1];
        continue;
    }
    if (preg_match('#^https?://#i', $custom)) {
        $heroSlides[] = $custom;
        continue;
    }
    if (str_starts_with($custom, '/')) {
        $localPath = __DIR__ . $custom;
        if (is_file($localPath)) {
            $heroSlides[] = $custom;
            continue;
        }
    }
    $heroSlides[] = $heroDefaults[$hi - 1];
}
$homepageYoutubeEnabled = get_site_setting('homepage_youtube_enabled', '0') === '1';
$homepageYoutubeEmbed = $homepageYoutubeEnabled ? get_youtube_embed_url(get_site_setting('homepage_youtube_url', '')) : null;
$timelineItems = get_homepage_timeline_items();
$partnerSectionImage = $homeImage('find_partner1.jpg');
$expertiseImages = [
    $homeImage('save_healthw.jpg'),
    $homeImage('invest_3.jpg'),
    $homeImage('crypto-assets.jpg', 'bull_trade.jpg'),
];
$whyChooseImage = $homeImage('abou_us.jpg');
?>
<!DOCTYPE html>
<html <?php echo brand_html_attrs(''); ?>>
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<?php require_once __DIR__ . '/includes/marketing-head.php'; ?>
<style>
.account-timeline__line {
  position: absolute;
  left: 50%;
  top: 0;
  bottom: 0;
  width: 2px;
  background: #e5e7eb;
  transform: translateX(-50%);
}
.account-timeline__dot {
  position: absolute;
  left: 50%;
  top: 2.5rem;
  width: 14px;
  height: 14px;
  border-radius: 9999px;
  background: var(--brand-button);
  border: 3px solid #fff;
  box-shadow: 0 0 0 2px var(--brand-button);
  transform: translateX(-50%);
  z-index: 1;
}
.hero-slider__slide {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}
.hero-slider__slide.is-active {
  opacity: 1;
}
@media (max-width: 1023px) {
  .account-timeline__heading {
    border-left: 4px solid var(--brand-button);
    padding-left: 1rem;
  }
}
@media (min-width: 1024px) {
  .hero-slider {
    height: calc(100svh - 6.5rem);
    min-height: 520px;
  }
}
.account-timeline__media {
  opacity: 0;
  transform: translateY(28px);
  transition: opacity 0.75s ease, transform 0.75s ease;
}
.account-timeline__media.is-visible {
  opacity: 1;
  transform: translateY(0);
}
</style>
</head>
<body class="fidelity-homepage bg-white text-fidelityDark overflow-x-hidden">
<?php $currentPage = 'home'; require_once __DIR__ . '/includes/marketing-header.php'; ?>

<!-- BEGIN: HeroSection -->
<section class="hero-slider relative h-[280px] lg:h-auto overflow-hidden" aria-label="Featured highlights">
<?php if ($homepageYoutubeEmbed):
  $ytId = '';
  if (preg_match('#/embed/([^?&/]+)#', $homepageYoutubeEmbed, $ym)) {
      $ytId = $ym[1];
  }
  $ytSrc = $homepageYoutubeEmbed . '?autoplay=1&mute=1&controls=0&rel=0' . ($ytId !== '' ? '&loop=1&playlist=' . rawurlencode($ytId) : '');
?>
<div class="absolute inset-0 z-0">
<iframe class="absolute inset-0 w-full h-full pointer-events-none scale-110" src="<?php echo htmlspecialchars($ytSrc); ?>" title="Homepage video" allow="autoplay; encrypted-media" allowfullscreen loading="lazy"></iframe>
</div>
<?php else: ?>
<div class="absolute inset-0" aria-hidden="true">
<?php foreach ($heroSlides as $i => $slide): ?>
<div class="hero-slider__slide<?php echo $i === 0 ? ' is-active' : ''; ?>" style="background-image: url('<?php echo htmlspecialchars($slide); ?>');"></div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<div class="hero-dim absolute inset-0 bg-black/20" aria-hidden="true"></div>

<!-- Desktop only: CTA overlays hero -->
<div class="hidden lg:flex absolute inset-0 z-10 items-center">
<div class="w-full mx-auto px-4 max-w-6xl">
<div class="brand-light bg-white/95 p-10 max-w-lg shadow-xl">
<h1 class="text-4xl mb-4 leading-tight text-fidelityDark">Invest today and plan for tomorrow</h1>
<p class="text-gray-600 mb-8">We can help you get started.</p>
<div class="flex flex-row gap-4">
<a class="bg-fidelityGreen text-white px-8 py-3 rounded-full font-bold text-center hover:bg-fidelityGreenHover transition-colors" href="/register">Open an account</a>
<a class="border-2 border-fidelityDark text-fidelityDark px-8 py-3 rounded-full font-bold text-center hover:bg-gray-100 transition-colors" href="/investing">View plans</a>
</div>
</div>
</div>
</div>
</section>

<!-- Mobile only: CTA stands alone below hero image -->
<section class="brand-light lg:hidden bg-white px-4 py-6" aria-label="Get started">
<div class="brand-light max-w-lg mx-auto bg-white p-6 shadow-xl border border-gray-100 rounded-lg">
<h1 class="text-3xl mb-3 leading-tight text-fidelityDark">Invest today and plan for tomorrow</h1>
<p class="text-gray-600 mb-6">We can help you get started.</p>
<div class="flex flex-col sm:flex-row gap-3">
<a class="bg-fidelityGreen text-white px-8 py-3 rounded-full font-bold text-center hover:bg-fidelityGreenHover transition-colors" href="/register">Open an account</a>
<a class="border-2 border-fidelityDark text-fidelityDark px-8 py-3 rounded-full font-bold text-center hover:bg-gray-100 transition-colors" href="/investing">View plans</a>
</div>
</div>
</section>
<!-- END: HeroSection -->

<!-- BEGIN: AccountTimelineSection -->
<section class="brand-light py-16 lg:py-24 bg-white" id="account-selector">
<div class="mx-auto px-4 max-w-6xl">
<div class="account-timeline relative">

<div class="account-timeline__line hidden lg:block" aria-hidden="true"></div>

<!-- 1. Start investing — text left, image right -->
<div class="account-timeline__item relative pb-16 lg:pb-24 last:pb-0">
<span class="account-timeline__dot hidden lg:block" aria-hidden="true"></span>
<div class="flex flex-col lg:grid lg:grid-cols-2 lg:gap-16 items-center">
<div class="account-timeline__content order-2 lg:order-1 lg:pr-10">
<div class="account-timeline__heading">
<p class="text-fidelityGreen font-bold text-sm mb-3">Start investing</p>
<h2 class="text-3xl lg:text-4xl mb-8 leading-tight lg:mb-8"><?php echo htmlspecialchars($timelineItems[1]['title']); ?></h2>
</div>
<div class="space-y-6 mb-10">
<div>
<h3 class="font-bold text-lg mb-1">$0 account fees¹</h3>
<p class="text-gray-600 text-sm">Keep your money working toward your goals.</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">$0 commissions</h3>
<p class="text-gray-600 text-sm">Trade US stocks and ETFs commission-free online.²</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">Trade any amount</h3>
<p class="text-gray-600 text-sm">Buy US stocks and ETFs for as little as $1 with fractional shares.³</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-4">
<a class="bg-fidelityGreen text-white px-8 py-3 rounded-full font-bold hover:bg-fidelityGreenHover" href="/register">Open a brokerage account</a>
<a class="text-fidelityGreen font-bold hover:underline" href="/investing">Explore ways to invest</a>
</div>
</div>
<div class="account-timeline__media order-1 lg:order-2 mb-8 lg:mb-0 lg:pl-10">
<div class="bg-fidelityLightGreen rounded-3xl p-6">
<img alt="<?php echo htmlspecialchars($timelineItems[1]['alt']); ?>" class="rounded-2xl shadow-2xl w-full h-auto object-cover" src="<?php echo htmlspecialchars($timelineItems[1]['image']); ?>">
</div>
</div>
</div>
</div>

<!-- 2. Retirement — image left, text right -->
<div class="account-timeline__item relative pb-16 lg:pb-24 last:pb-0">
<span class="account-timeline__dot hidden lg:block" aria-hidden="true"></span>
<div class="flex flex-col lg:grid lg:grid-cols-2 lg:gap-16 items-center">
<div class="account-timeline__media order-1 lg:order-1 mb-8 lg:mb-0 lg:pr-10">
<div class="bg-fidelityLightGreen rounded-3xl p-6">
<img alt="<?php echo htmlspecialchars($timelineItems[2]['alt']); ?>" class="rounded-2xl shadow-2xl w-full h-auto object-cover" src="<?php echo htmlspecialchars($timelineItems[2]['image']); ?>">
</div>
</div>
<div class="account-timeline__content order-2 lg:order-2 lg:pl-10">
<div class="account-timeline__heading">
<p class="text-fidelityGreen font-bold text-sm mb-3">Save for retirement</p>
<h2 class="text-3xl lg:text-4xl mb-8 leading-tight"><?php echo htmlspecialchars($timelineItems[2]['title']); ?></h2>
</div>
<div class="space-y-6 mb-10">
<div>
<h3 class="font-bold text-lg mb-1">Tax savings</h3>
<p class="text-gray-600 text-sm">Any investment growth in a Roth is tax-free, with tax-free withdrawals in retirement.⁴</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">Access to your contributions</h3>
<p class="text-gray-600 text-sm">Any amount you add to your Roth can be withdrawn without taxes or penalties, anytime, for any reason.</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">Numerous ways to invest</h3>
<p class="text-gray-600 text-sm">Whether you invest on your own or have us do it, you can choose from stocks to ETFs to crypto and more.</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-4">
<a class="bg-fidelityGreen text-white px-8 py-3 rounded-full font-bold hover:bg-fidelityGreenHover" href="/register">Open a Roth IRA</a>
<a class="text-fidelityGreen font-bold hover:underline" href="/planning">Explore retirement planning</a>
</div>
</div>
</div>
</div>

<!-- 3. Health care — text left, image right -->
<div class="account-timeline__item relative pb-16 lg:pb-24 last:pb-0">
<span class="account-timeline__dot hidden lg:block" aria-hidden="true"></span>
<div class="flex flex-col lg:grid lg:grid-cols-2 lg:gap-16 items-center">
<div class="account-timeline__content order-2 lg:order-1 lg:pr-10">
<div class="account-timeline__heading">
<p class="text-fidelityGreen font-bold text-sm mb-3">Save for health care</p>
<h2 class="text-3xl lg:text-4xl mb-8 leading-tight"><?php echo htmlspecialchars($timelineItems[3]['title']); ?></h2>
</div>
<div class="space-y-6 mb-10">
<div>
<h3 class="font-bold text-lg mb-1">Triple-tax advantage</h3>
<p class="text-gray-600 text-sm">Get tax-deductible contributions, no immediate tax on earnings, and tax-free withdrawals for qualified medical expenses.⁵</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">No account fees</h3>
<p class="text-gray-600 text-sm"><?php echo htmlspecialchars($siteName); ?>'s HSA has no account fees or minimums, and $0 commissions for US stock &amp; ETF trades.⁶</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">Not "use-it-or-lose-it"</h3>
<p class="text-gray-600 text-sm">The money's always yours. You can earn interest on cash, grow your account by investing, or do both.</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-4">
<a class="bg-fidelityGreen text-white px-8 py-3 rounded-full font-bold hover:bg-fidelityGreenHover" href="/register">Open an HSA</a>
<a class="text-fidelityGreen font-bold hover:underline" href="/planning">Explore health savings</a>
</div>
</div>
<div class="account-timeline__media order-1 lg:order-2 mb-8 lg:mb-0 lg:pl-10">
<div class="bg-fidelityLightGreen rounded-3xl p-6">
<img alt="<?php echo htmlspecialchars($timelineItems[3]['alt']); ?>" class="rounded-2xl shadow-2xl w-full h-auto object-cover" src="<?php echo htmlspecialchars($timelineItems[3]['image']); ?>">
</div>
</div>
</div>
</div>

<!-- 4. Education — image left, text right -->
<div class="account-timeline__item relative pb-0">
<span class="account-timeline__dot hidden lg:block" aria-hidden="true"></span>
<div class="flex flex-col lg:grid lg:grid-cols-2 lg:gap-16 items-center">
<div class="account-timeline__media order-1 lg:order-1 mb-8 lg:mb-0 lg:pr-10">
<div class="bg-fidelityLightGreen rounded-3xl p-6">
<img alt="<?php echo htmlspecialchars($timelineItems[4]['alt']); ?>" class="rounded-2xl shadow-2xl w-full h-auto object-cover" src="<?php echo htmlspecialchars($timelineItems[4]['image']); ?>">
</div>
</div>
<div class="account-timeline__content order-2 lg:order-2 lg:pl-10">
<div class="account-timeline__heading">
<p class="text-fidelityGreen font-bold text-sm mb-3">Invest for a child</p>
<h2 class="text-3xl lg:text-4xl mb-8 leading-tight"><?php echo htmlspecialchars($timelineItems[4]['title']); ?></h2>
</div>
<div class="space-y-6 mb-10">
<div>
<h3 class="font-bold text-lg mb-1">Tax-smart savings</h3>
<p class="text-gray-600 text-sm">Any earnings grow federal income tax-deferred, and you can get tax-free withdrawals for qualified education expenses.</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">Flexible use of funds</h3>
<p class="text-gray-600 text-sm">Pay for college, trade school, and K–12 nationwide, including tuition, fees, and books.⁷</p>
</div>
<div>
<h3 class="font-bold text-lg mb-1">Your money can work harder</h3>
<p class="text-gray-600 text-sm">No minimums to open and no account fees.² Plus, start early and your money could potentially grow more.</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-4">
<a class="bg-fidelityGreen text-white px-8 py-3 rounded-full font-bold hover:bg-fidelityGreenHover" href="/register">Open a 529 account</a>
<a class="text-fidelityGreen font-bold hover:underline" href="/planning">Explore saving for a child</a>
</div>
</div>
</div>
</div>

</div>
</div>
</section>
<!-- END: AccountTimelineSection -->

<!-- BEGIN: HomePlansSection -->
<section class="home-section-plans py-16 lg:py-20 bg-gray-50">
<div class="mx-auto px-4 max-w-6xl">
<h2 class="text-4xl mb-4 text-fidelityDark text-center">Investment plans</h2>
<p class="text-gray-600 text-center mb-10 max-w-2xl mx-auto"><?php echo !empty($_SESSION['user_id']) ? 'Compare a few of our plans here, then view the full list to start investing.' : 'Compare a few of our plans here. Sign in to view the full list and start investing.'; ?></p>
<?php if (empty($homePlans)): ?>
<p class="text-center text-gray-600">No investment plans available at the moment.</p>
<?php else: ?>
<?php render_public_plan_cards($homePlans); ?>
<?php render_public_plans_view_all(); ?>
<?php endif; ?>
</div>
</section>
<!-- END: HomePlansSection -->

<!-- BEGIN: PartnerSection -->
<section class="home-section-partner py-16 lg:py-20">
<div class="mx-auto flex flex-col lg:flex-row lg:items-stretch bg-white max-w-6xl overflow-hidden">
<div class="lg:w-2/3 lg:h-[28rem]">
<img alt="Find a financial advisor" class="w-full h-[20rem] sm:h-[24rem] lg:h-full object-cover object-[center_25%]" src="<?php echo htmlspecialchars($partnerSectionImage); ?>">
</div>
<div class="partner-cta-panel lg:w-1/3 lg:h-[28rem] bg-gray-50 p-12 lg:px-10 lg:py-8 flex flex-col justify-center">
<h2 class="text-3xl mb-6 lg:mb-4">A partner to help bring your plans to life</h2>
<p class="text-gray-600 mb-8 lg:mb-6 text-lg">Collaborate with a dedicated <?php echo htmlspecialchars($siteName); ?> advisor to build a comprehensive wealth management strategy designed to help you meet your goals and evolving needs.</p>
<a class="bg-fidelityGreen text-white px-8 py-3 rounded-full font-bold inline-block text-center hover:bg-fidelityGreenHover transition-colors w-max" href="/live_chat">Find an advisor</a>
</div>
</div>
<div class="bg-gray-100 py-4 text-center">
<p class="text-xs text-fidelityGray">
        Review <a class="text-on-surface underline" href="/legal_centre">risk disclosures and terms for <?php echo htmlspecialchars($siteName); ?> services</a>
</p>
</div>
</section>
<!-- END: PartnerSection -->

<!-- BEGIN: ExpertiseGrid -->
<section class="home-section-expertise py-20 bg-gray-50">
<div class="mx-auto px-4 max-w-6xl">
<h2 class="text-3xl mb-12 text-center">Expertise you can act on</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<!-- Card 1 -->
<div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
<img alt="HSA article" class="w-full h-48 object-cover" src="<?php echo htmlspecialchars($expertiseImages[0]); ?>">
<div class="p-6">
<h3 class="text-xl font-bold mb-3">3 ways to use your health savings account</h3>
<p class="text-sm text-gray-600 mb-6">Know the type of HSA user you are, then see how to make your money work harder.</p>
<div class="flex items-center text-xs text-gray-400 space-x-4">
<span class="">Article</span>
<span class="">6 min</span>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
<img alt="Market insights" class="w-full h-48 object-cover" src="<?php echo htmlspecialchars($expertiseImages[1]); ?>">
<div class="p-6">
<h3 class="text-xl font-bold mb-3">Market Sense: Weekly insights</h3>
<p class="text-sm text-gray-600 mb-6">Our experts discuss the latest headlines, current market conditions, and what it all means for you.</p>
<div class="flex items-center text-xs text-gray-400 space-x-4">
<span class="">Webinar</span>
<span class="">24 min</span>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
<img alt="How to start investing" class="w-full h-48 object-cover" src="<?php echo htmlspecialchars($expertiseImages[2]); ?>">
<div class="p-6">
<h3 class="text-xl font-bold mb-3">How to start investing</h3>
<p class="text-sm text-gray-600 mb-6">It doesn't have to be overly complicated. Here's how to start.</p>
<div class="flex items-center text-xs text-gray-400 space-x-4">
<span class="">Article</span>
<span class="">8 min</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- END: ExpertiseGrid -->

<!-- BEGIN: WhyChooseSection (intentional light pocket for rhythm) -->
<section class="home-section-why py-20 bg-white">
<div class="mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center max-w-6xl">
<div>
<h2 class="text-4xl mb-8 text-fidelityDark">Why choose <?php echo htmlspecialchars($siteName); ?>?</h2>
<p class="text-lg text-gray-600 mb-8">Our objective insights and disciplined approach have helped generations of customers through all kinds of markets.</p>
<ul class="space-y-4">
<li class="flex items-start">
<div class="h-2 w-2 rounded-full bg-fidelityGreen mt-2 mr-3 shrink-0"></div>
<p class="text-gray-700 font-bold">A clear, straightforward experience</p>
</li>
<li class="flex items-start">
<div class="h-2 w-2 rounded-full bg-fidelityGreen mt-2 mr-3 shrink-0"></div>
<p class="text-gray-700 font-bold">Guidance as life changes</p>
</li>
<li class="flex items-start">
<div class="h-2 w-2 rounded-full bg-fidelityGreen mt-2 mr-3 shrink-0"></div>
<p class="text-gray-700 font-bold">A wider range of integrated tools and products</p>
</li>
<li class="flex items-start">
<div class="h-2 w-2 rounded-full bg-fidelityGreen mt-2 mr-3 shrink-0"></div>
<p class="text-gray-700 font-bold">Value and transparency at every step</p>
</li>
</ul>
</div>
<div class="relative rounded-2xl overflow-hidden">
<img alt="Why choose <?php echo htmlspecialchars($siteName); ?>" class="w-full h-[16rem] sm:h-[18rem] lg:h-[22rem] object-cover object-center" src="<?php echo htmlspecialchars($whyChooseImage); ?>">
</div>
</div>
</section>
<!-- END: WhyChooseSection -->

<?php require_once __DIR__ . '/includes/marketing-footer.php'; ?>

<script>
(function () {
    var slides = document.querySelectorAll('.hero-slider__slide');
    if (slides.length) {
        var index = 0;
        setInterval(function () {
            slides[index].classList.remove('is-active');
            index = (index + 1) % slides.length;
            slides[index].classList.add('is-active');
        }, 5000);
    }
    var mediaEls = document.querySelectorAll('.account-timeline__media');
    if (mediaEls.length && 'IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2, rootMargin: '0px 0px -40px 0px' });
        mediaEls.forEach(function (el) { observer.observe(el); });
    } else {
        mediaEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
})();
</script>
</body>
</html>
