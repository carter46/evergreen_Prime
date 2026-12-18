<?php
require_once __DIR__ . '/../../includes/admin-check.php';
require_once __DIR__ . '/../../includes/helpers.php';
$currentPage = 'settings';
$siteName = get_site_name();

$settings = [
    'site_name' => get_site_setting('site_name', $siteName),
    'site_logo' => get_site_setting('site_logo', ''),
    'site_favicon' => get_site_setting('site_favicon', ''),
    'contact_email' => get_site_setting('contact_email', ''),
    'mail_smtp_host' => get_site_setting('mail_smtp_host', ''),
    'mail_smtp_port' => get_site_setting('mail_smtp_port', '587'),
    'mail_smtp_username' => get_site_setting('mail_smtp_username', ''),
    'mail_smtp_encryption' => get_site_setting('mail_smtp_encryption', 'tls'),
    'mail_from_email' => get_site_setting('mail_from_email', ''),
    'mail_from_name' => get_site_setting('mail_from_name', ''),
    'mail_reply_to' => get_site_setting('mail_reply_to', ''),
    'mail_imap_host' => get_site_setting('mail_imap_host', ''),
    'mail_imap_port' => get_site_setting('mail_imap_port', '993'),
    'mail_imap_username' => get_site_setting('mail_imap_username', ''),
    'mail_imap_encryption' => get_site_setting('mail_imap_encryption', 'ssl'),
    'mail_imap_sent_folder' => get_site_setting('mail_imap_sent_folder', 'Sent'),
    'homepage_youtube_url' => get_site_setting('homepage_youtube_url', ''),
    'about_youtube_url' => get_site_setting('about_youtube_url', ''),
    'header_image' => get_site_setting('header_image', ''),
    'office_title' => get_site_setting('office_title', ''),
    'office_address' => get_site_setting('office_address', ''),
    'smartsupp_key' => get_site_setting('smartsupp_key', ''),
    'deposit_countdown_minutes' => get_site_setting('deposit_countdown_minutes', '30'),
    'referral_enabled' => get_site_setting('referral_enabled', '0'),
    'referral_percentage' => get_site_setting('referral_percentage', '15'),
    'referral_level2_percentage' => get_site_setting('referral_level2_percentage', '10'),
    'deposit_bonus_percentage' => get_site_setting('deposit_bonus_percentage', '10'),
    'brand_theme' => get_brand_theme(),
    'homepage_hero_slide_1' => get_site_setting('homepage_hero_slide_1', ''),
    'homepage_hero_slide_2' => get_site_setting('homepage_hero_slide_2', ''),
    'homepage_hero_slide_3' => get_site_setting('homepage_hero_slide_3', ''),
    'homepage_youtube_enabled' => get_site_setting('homepage_youtube_enabled', '0'),
    'about_youtube_enabled' => get_site_setting('about_youtube_enabled', '0'),
    'about_header_image_enabled' => get_site_setting('about_header_image_enabled', '0'),
    'about_founder_name' => get_site_setting('about_founder_name', 'Martin Harris'),
    'about_founder_title' => get_site_setting('about_founder_title', 'Founder & CEO'),
    'about_founder_quote' => get_site_setting('about_founder_quote', 'In a world of noise, we provide the clarity of computation. Our goal is to build a bridge to the future of finance, where every investor has institutional-grade weaponry in their arsenal.'),
    'about_founder_image' => get_site_setting('about_founder_image', ''),
    'homepage_timeline_1_title' => get_site_setting('homepage_timeline_1_title', ''),
    'homepage_timeline_1_image' => get_site_setting('homepage_timeline_1_image', ''),
    'homepage_timeline_2_title' => get_site_setting('homepage_timeline_2_title', ''),
    'homepage_timeline_2_image' => get_site_setting('homepage_timeline_2_image', ''),
    'homepage_timeline_3_title' => get_site_setting('homepage_timeline_3_title', ''),
    'homepage_timeline_3_image' => get_site_setting('homepage_timeline_3_image', ''),
    'homepage_timeline_4_title' => get_site_setting('homepage_timeline_4_title', ''),
    'homepage_timeline_4_image' => get_site_setting('homepage_timeline_4_image', ''),
    'investing_hero_image' => get_site_setting('investing_hero_image', ''),
];
$settingsTab = strtolower(trim((string) ($_GET['tab'] ?? 'admin')));
if (!in_array($settingsTab, ['admin', 'branding', 'email'], true)) {
    $settingsTab = 'admin';
}
$brandThemes = evergreen_brand_theme_definitions();
$heroFallbacks = [
    1 => '/uploads/images/hero_slide1.jpg',
    2 => '/uploads/images/hero_slide2.jpg',
    3 => '/uploads/images/hero_slide3.jpg',
];
$timelineDefaults = homepage_timeline_defaults();
$investingHeroFallback = investing_hero_default_image();
$adminEmail = '';
$adminName = '';
if (isset($_SESSION['user_id'])) {
    try {
        $pdo = require __DIR__ . '/../../includes/db.php';
        $stmt = $pdo->prepare('SELECT email, name FROM users WHERE id = ? AND role = ?');
        $stmt->execute([$_SESSION['user_id'], 'admin']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $adminEmail = $row['email'] ?? '';
            $adminName = $row['name'] ?? '';
        }
    } catch (Throwable $e) {}
}

$pageTitle = $siteName . ' | Admin Settings';
require_once __DIR__ . '/../../includes/dashboard/admin-layout-start.php';
$pageHeading = 'Admin Settings';
$pageSubtitle = 'Admin account, branding, referrals, deposits, and email.';
include __DIR__ . '/../../includes/dashboard/admin-page-title.php';
?>

<div class="mb-6">
  <div class="inline-flex flex-wrap gap-2 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-2" role="tablist" aria-label="Settings sections">
    <button type="button" role="tab" id="settings-tab-admin" aria-controls="settings-panel-admin" aria-selected="<?php echo $settingsTab === 'admin' ? 'true' : 'false'; ?>" class="px-4 py-2 rounded-lg text-sm font-bold transition-colors <?php echo $settingsTab === 'admin' ? 'bg-primary text-on-primary' : 'bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 text-slate-700 dark:text-slate-200'; ?>">Admin Account</button>
    <button type="button" role="tab" id="settings-tab-branding" aria-controls="settings-panel-branding" aria-selected="<?php echo $settingsTab === 'branding' ? 'true' : 'false'; ?>" class="px-4 py-2 rounded-lg text-sm font-bold transition-colors <?php echo $settingsTab === 'branding' ? 'bg-primary text-on-primary' : 'bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 text-slate-700 dark:text-slate-200'; ?>">Branding</button>
    <button type="button" role="tab" id="settings-tab-email" aria-controls="settings-panel-email" aria-selected="<?php echo $settingsTab === 'email' ? 'true' : 'false'; ?>" class="px-4 py-2 rounded-lg text-sm font-bold transition-colors <?php echo $settingsTab === 'email' ? 'bg-primary text-on-primary' : 'bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 text-slate-700 dark:text-slate-200'; ?>">Email Settings</button>
  </div>
</div>

<div class="space-y-8">

<!-- Admin Account Tab -->
<div id="settings-panel-admin" role="tabpanel" <?php echo $settingsTab === 'admin' ? '' : 'hidden'; ?>>
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-primary">admin_panel_settings</span> Admin Account</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Admin Email</label>
<input id="settings-admin-email" type="email" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($adminEmail); ?>" placeholder="admin@example.com"/>
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Current Password</label>
<input id="settings-current-pw" type="password" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" placeholder="Required to change password"/>
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">New Password</label>
<input id="settings-new-pw" type="password" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" placeholder="Leave blank to keep"/>
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Confirm New Password</label>
<input id="settings-confirm-pw" type="password" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" placeholder="Confirm new password"/>
</div>
</div>
<button type="button" id="settings-save-admin" class="mt-4 px-6 py-2.5 bg-primary text-on-primary font-bold rounded-lg hover:opacity-90">Update Admin Account</button>
<div id="settings-admin-msg" class="text-sm mt-2 hidden"></div>
</section>
</div>

<!-- Branding Tab -->
<div id="settings-panel-branding" class="space-y-6" role="tabpanel" <?php echo $settingsTab === 'branding' ? '' : 'hidden'; ?>>

<!-- 1. Brand appearance -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-primary">palette</span> Brand appearance</h2>
<p class="text-sm text-slate-500 dark:text-zinc-400 mb-4">Choose a platform theme. Layout and typography stay the same — only brand colours change.</p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4" id="settings-brand-theme-cards">
<?php foreach ($brandThemes as $themeKey => $themeDef):
  $swatches = $themeDef['preview_swatches'] ?? ['#fff', '#999', '#111'];
  $isActive = ($settings['brand_theme'] ?? 'evergreen') === $themeKey;
?>
<label class="brand-theme-card flex flex-col gap-2 cursor-pointer rounded-xl border-2 p-4 transition-all min-w-0 <?php echo $isActive ? 'border-primary bg-primary/5' : 'border-slate-200 dark:border-zinc-700 hover:border-slate-300'; ?>">
  <input type="radio" name="brand_theme" value="<?php echo htmlspecialchars($themeKey); ?>" class="sr-only" <?php echo $isActive ? 'checked' : ''; ?>/>
  <div class="flex gap-1.5 h-8 overflow-hidden rounded-md shrink-0">
    <?php foreach ($swatches as $sw): ?>
    <span class="flex-1" style="background:<?php echo htmlspecialchars($sw); ?>"></span>
    <?php endforeach; ?>
  </div>
  <div class="flex items-start justify-between gap-2 min-w-0">
    <div class="font-bold text-sm text-on-surface leading-snug break-words"><?php echo htmlspecialchars($themeDef['label']); ?></div>
    <?php if ($isActive): ?><span data-theme-active-badge="1" class="shrink-0 rounded-full bg-primary text-on-primary text-[10px] font-bold uppercase tracking-wide px-2 py-0.5 leading-none whitespace-nowrap">Active</span><?php endif; ?>
  </div>
  <div class="text-xs text-on-surface-variant leading-snug"><?php echo htmlspecialchars($themeDef['description']); ?></div>
</label>
<?php endforeach; ?>
</div>
</section>

<!-- 2. Brand identity -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-primary">badge</span> Brand identity</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Site Name</label>
<input id="settings-site-name" type="text" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['site_name']); ?>" placeholder="<?php echo htmlspecialchars($siteName); ?>"/>
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Support / Contact Email</label>
<input id="settings-contact-email" type="email" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['contact_email']); ?>" placeholder="support@yourdomain.com"/>
<p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">Help Centre contact form submissions will be emailed here.</p>
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Logo</label>
<div class="flex items-center gap-4">
<div id="settings-logo-preview" class="w-16 h-16 rounded-lg bg-slate-100 dark:bg-zinc-800 flex items-center justify-center overflow-hidden shrink-0 border border-slate-200 dark:border-zinc-700">
<?php if (!empty($settings['site_logo'])): ?><img src="<?php echo htmlspecialchars($settings['site_logo']); ?>" alt="Logo" class="w-full h-full object-contain"/><?php else: ?><span class="material-symbols-outlined text-slate-400">image</span><?php endif; ?>
</div>
<input type="file" id="settings-logo-input" accept="image/png,image/jpeg,image/webp" class="text-sm max-w-full"/>
</div>
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Favicon</label>
<div class="flex items-center gap-4">
<div id="settings-favicon-preview" class="w-10 h-10 rounded bg-slate-100 dark:bg-zinc-800 flex items-center justify-center overflow-hidden shrink-0 border border-slate-200 dark:border-zinc-700">
<?php if (!empty($settings['site_favicon'])): ?><img src="<?php echo htmlspecialchars($settings['site_favicon']); ?>" alt="Favicon" class="w-full h-full object-contain"/><?php else: ?><span class="material-symbols-outlined text-slate-400 text-lg">star</span><?php endif; ?>
</div>
<input type="file" id="settings-favicon-input" accept="image/png,image/x-icon,image/ico" class="text-sm max-w-full"/>
</div>
</div>
</div>
</section>

<!-- 3. Homepage hero -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-primary">image</span> Homepage hero</h2>
<p class="text-sm text-slate-500 dark:text-zinc-400 mb-4">Replace slider images. Clear a slide to restore the default asset.</p>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<?php for ($si = 1; $si <= 3; $si++):
  $slideKey = 'homepage_hero_slide_' . $si;
  $slideVal = $settings[$slideKey] ?? '';
  $previewSrc = $slideVal !== '' ? $slideVal : ($heroFallbacks[$si] ?? '');
?>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Slide <?php echo $si; ?></label>
<div id="settings-hero-slide-<?php echo $si; ?>-preview" class="w-full aspect-video rounded-lg bg-slate-100 dark:bg-zinc-800 flex items-center justify-center overflow-hidden border border-slate-200 dark:border-zinc-700 mb-2">
<?php if ($previewSrc): ?><img src="<?php echo htmlspecialchars($previewSrc); ?>" alt="Slide <?php echo $si; ?>" class="w-full h-full object-cover"/><?php else: ?><span class="material-symbols-outlined text-slate-400">image</span><?php endif; ?>
</div>
<input type="file" id="settings-hero-slide-<?php echo $si; ?>-input" accept="image/png,image/jpeg,image/webp,image/jpg" class="text-sm w-full max-w-full mb-2" data-hero-slide="<?php echo $si; ?>"/>
<button type="button" class="text-xs font-semibold text-error hover:underline settings-hero-clear" data-hero-slide="<?php echo $si; ?>">Clear (use default)</button>
<input type="hidden" id="settings-hero-slide-<?php echo $si; ?>-value" value="<?php echo htmlspecialchars($slideVal); ?>"/>
</div>
<?php endfor; ?>
</div>
</section>

<!-- Homepage timeline -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-primary">view_timeline</span> Homepage timeline</h2>
<p class="text-sm text-slate-500 dark:text-zinc-400 mb-4">Change the title and image for each homepage timeline section. Clear an image to restore the default.</p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<?php for ($ti = 1; $ti <= 4; $ti++):
  $titleKey = 'homepage_timeline_' . $ti . '_title';
  $imageKey = 'homepage_timeline_' . $ti . '_image';
  $titleVal = trim((string) ($settings[$titleKey] ?? ''));
  $imageVal = trim((string) ($settings[$imageKey] ?? ''));
  $titlePreview = $titleVal !== '' ? $titleVal : ($timelineDefaults[$ti]['title'] ?? '');
  $imagePreview = $imageVal !== '' ? $imageVal : ($timelineDefaults[$ti]['image'] ?? '');
?>
<div class="rounded-lg border border-slate-200 dark:border-zinc-700 p-4">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Timeline <?php echo $ti; ?> title</label>
<input id="settings-timeline-<?php echo $ti; ?>-title" type="text" maxlength="180" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary mb-3" value="<?php echo htmlspecialchars($titlePreview); ?>"/>
<div id="settings-timeline-<?php echo $ti; ?>-preview" class="w-full aspect-video rounded-lg bg-slate-100 dark:bg-zinc-800 flex items-center justify-center overflow-hidden border border-slate-200 dark:border-zinc-700 mb-2">
<?php if ($imagePreview): ?><img src="<?php echo htmlspecialchars($imagePreview); ?>" alt="Timeline <?php echo $ti; ?>" class="w-full h-full object-cover"/><?php else: ?><span class="material-symbols-outlined text-slate-400">image</span><?php endif; ?>
</div>
<input type="file" id="settings-timeline-<?php echo $ti; ?>-input" accept="image/png,image/jpeg,image/webp,image/jpg" class="text-sm w-full max-w-full mb-2" data-timeline="<?php echo $ti; ?>"/>
<button type="button" class="text-xs font-semibold text-error hover:underline settings-timeline-clear" data-timeline="<?php echo $ti; ?>">Clear image (use default)</button>
<input type="hidden" id="settings-timeline-<?php echo $ti; ?>-image" value="<?php echo htmlspecialchars($imageVal); ?>"/>
</div>
<?php endfor; ?>
</div>
</section>

<!-- Investing page image -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-primary">trending_up</span> Investing page</h2>
<p class="text-sm text-slate-500 dark:text-zinc-400 mb-4">Change the image beside Trade smarter. Clear it to restore the default.</p>
<?php
  $investingImageVal = trim((string) ($settings['investing_hero_image'] ?? ''));
  $investingImagePreview = $investingImageVal !== '' ? $investingImageVal : $investingHeroFallback;
?>
<div class="max-w-md">
<div id="settings-investing-hero-preview" class="w-full aspect-video rounded-lg bg-slate-100 dark:bg-zinc-800 flex items-center justify-center overflow-hidden border border-slate-200 dark:border-zinc-700 mb-2">
<?php if ($investingImagePreview): ?><img src="<?php echo htmlspecialchars($investingImagePreview); ?>" alt="Trade smarter" class="w-full h-full object-cover"/><?php else: ?><span class="material-symbols-outlined text-slate-400">image</span><?php endif; ?>
</div>
<input type="file" id="settings-investing-hero-input" accept="image/png,image/jpeg,image/webp,image/jpg" class="text-sm w-full max-w-full mb-2"/>
<button type="button" id="settings-investing-hero-clear" class="text-xs font-semibold text-error hover:underline">Clear image (use default)</button>
<input type="hidden" id="settings-investing-hero-image" value="<?php echo htmlspecialchars($investingImageVal); ?>"/>
</div>
</section>

<!-- 4. Optional promotional features -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-primary">campaign</span> Optional promotional features</h2>
<p class="text-sm text-slate-500 dark:text-zinc-400 mb-4">Saved values are preserved. Features stay inactive until you enable them.</p>
<div class="space-y-6">
<div class="rounded-lg border border-slate-200 dark:border-zinc-700 p-4">
<div class="flex flex-wrap items-center justify-between gap-3 mb-3">
<label class="text-sm font-bold text-slate-700 dark:text-zinc-300">Homepage YouTube video</label>
<label class="flex items-center gap-2 text-sm cursor-pointer">
<input id="settings-homepage-youtube-enabled" type="checkbox" class="rounded border-slate-300 text-primary focus:ring-primary" <?php echo ($settings['homepage_youtube_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>/>
Enable
</label>
</div>
<input id="settings-homepage-youtube" type="url" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['homepage_youtube_url']); ?>" placeholder="https://www.youtube.com/watch?v=..."/>
<p class="text-xs text-slate-500 mt-1">Yes — when enabled with a valid URL, this <strong>replaces</strong> the homepage image slider with a muted autoplay YouTube background. Headline/CTAs stay on top. Turn it off to restore the image slider.</p>
</div>
<div class="rounded-lg border border-slate-200 dark:border-zinc-700 p-4">
<div class="flex flex-wrap items-center justify-between gap-3 mb-3">
<label class="text-sm font-bold text-slate-700 dark:text-zinc-300">About page YouTube video</label>
<label class="flex items-center gap-2 text-sm cursor-pointer">
<input id="settings-about-youtube-enabled" type="checkbox" class="rounded border-slate-300 text-primary focus:ring-primary" <?php echo ($settings['about_youtube_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>/>
Enable
</label>
</div>
<input id="settings-about-youtube" type="url" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['about_youtube_url']); ?>" placeholder="https://www.youtube.com/watch?v=..."/>
<p class="text-xs text-slate-500 mt-1">About Us is in the site header as <strong>About</strong> (also footer / mobile menu). Enabling this adds a separate “Watch our story” section on that page — it does <strong>not</strong> replace the About hero image.</p>
</div>
<div class="rounded-lg border border-slate-200 dark:border-zinc-700 p-4">
<div class="flex flex-wrap items-center justify-between gap-3 mb-3">
<label class="text-sm font-bold text-slate-700 dark:text-zinc-300">About page header image</label>
<label class="flex items-center gap-2 text-sm cursor-pointer">
<input id="settings-about-header-enabled" type="checkbox" class="rounded border-slate-300 text-primary focus:ring-primary" <?php echo ($settings['about_header_image_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>/>
Enable
</label>
</div>
<div class="flex items-center gap-4">
<div id="settings-header-image-preview" class="w-24 h-24 rounded-lg bg-slate-100 dark:bg-zinc-800 flex items-center justify-center overflow-hidden shrink-0 border border-slate-200 dark:border-zinc-700">
<?php if (!empty($settings['header_image'])): ?><img src="<?php echo htmlspecialchars($settings['header_image']); ?>" alt="Header" class="w-full h-full object-contain"/><?php else: ?><span class="material-symbols-outlined text-slate-400">image</span><?php endif; ?>
</div>
<input type="file" id="settings-header-image-input" accept="image/png,image/jpeg,image/webp,image/jpg" class="text-sm max-w-full"/>
</div>
</div>
<div class="rounded-lg border border-slate-200 dark:border-zinc-700 p-4">
<h3 class="text-sm font-bold text-slate-700 dark:text-zinc-300 mb-3">About page founder / quote</h3>
<p class="text-xs text-slate-500 mb-4">Shown on the About Us founder section. Leave blank to keep the current defaults.</p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Name</label>
<input id="settings-founder-name" type="text" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['about_founder_name']); ?>" placeholder="Martin Harris"/>
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Title</label>
<input id="settings-founder-title" type="text" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['about_founder_title']); ?>" placeholder="Founder &amp; CEO"/>
</div>
<div class="md:col-span-2">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Quote</label>
<textarea id="settings-founder-quote" rows="3" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" placeholder="Founder quote"><?php echo htmlspecialchars($settings['about_founder_quote']); ?></textarea>
</div>
<div class="md:col-span-2">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Photo</label>
<div class="flex items-center gap-4">
<div id="settings-founder-image-preview" class="w-20 h-20 rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center overflow-hidden shrink-0 border border-slate-200 dark:border-zinc-700">
<?php if (!empty($settings['about_founder_image'])): ?><img src="<?php echo htmlspecialchars($settings['about_founder_image']); ?>" alt="Founder" class="w-full h-full object-cover"/><?php else: ?><span class="material-symbols-outlined text-slate-400">person</span><?php endif; ?>
</div>
<input type="file" id="settings-founder-image-input" accept="image/png,image/jpeg,image/webp,image/jpg" class="text-sm max-w-full"/>
</div>
<input type="hidden" id="settings-founder-image-value" value="<?php echo htmlspecialchars($settings['about_founder_image']); ?>"/>
<button type="button" id="settings-founder-image-clear" class="mt-2 text-xs font-semibold text-error hover:underline">Clear photo</button>
</div>
</div>
</div>
</div>
</section>

<!-- Ops / contact (kept with branding save) -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-primary">apartment</span> Contact &amp; operations</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="md:col-span-2">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Office Title</label>
<input id="settings-office-title" type="text" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['office_title']); ?>" placeholder="London Office"/>
</div>
<div class="md:col-span-2">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Office Address</label>
<textarea id="settings-office-address" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" rows="3" placeholder="40 Bank Street, Canary Wharf&#10;London, E14 5NR&#10;United Kingdom"><?php echo htmlspecialchars($settings['office_address']); ?></textarea>
</div>
<div class="md:col-span-2">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Smartsupp Live Chat Key</label>
<input id="settings-smartsupp-key" type="text" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($settings['smartsupp_key']); ?>" placeholder="Your Smartsupp key"/>
</div>
<div class="md:col-span-2">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Deposit Countdown Duration</label>
<?php $depMins = (int)($settings['deposit_countdown_minutes'] ?? '30'); if (!in_array($depMins, [5,15,30], true)) $depMins = 30; ?>
<select id="settings-deposit-countdown" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary">
  <option value="5" <?php echo $depMins===5?'selected':''; ?>>5 minutes</option>
  <option value="15" <?php echo $depMins===15?'selected':''; ?>>15 minutes</option>
  <option value="30" <?php echo $depMins===30?'selected':''; ?>>30 minutes</option>
</select>
</div>
<div class="md:col-span-2 border-t border-slate-200 dark:border-zinc-700 pt-6 mt-2">
<h3 class="text-sm font-bold text-slate-700 dark:text-zinc-300 mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-primary text-lg">group_add</span> Referral System</h3>
<div class="flex flex-wrap items-center gap-6">
<div class="flex items-center gap-3">
<input id="settings-referral-enabled" class="sr-only peer" type="checkbox" <?php echo ($settings['referral_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>/>
<label for="settings-referral-enabled" class="relative w-11 h-6 bg-slate-200 dark:bg-zinc-700 rounded-full cursor-pointer peer-focus:ring-2 peer-focus:ring-primary/50 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5 peer-checked:bg-primary"></label>
<span class="text-sm font-medium">Enable referral program</span>
</div>
<div class="flex items-center gap-2">
<label class="text-sm font-medium text-slate-700 dark:text-zinc-300">Direct referral (%)</label>
<input id="settings-referral-percentage" type="number" min="0" max="100" step="0.5" class="w-20 bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-3 py-2 text-sm" value="<?php echo htmlspecialchars($settings['referral_percentage'] ?? '15'); ?>"/>
</div>
<div class="flex items-center gap-2">
<label class="text-sm font-medium text-slate-700 dark:text-zinc-300">Upline / level 2 (%)</label>
<input id="settings-referral-level2-percentage" type="number" min="0" max="100" step="0.5" class="w-20 bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-3 py-2 text-sm" value="<?php echo htmlspecialchars($settings['referral_level2_percentage'] ?? '10'); ?>"/>
</div>
<div class="flex items-center gap-2">
<label class="text-sm font-medium text-slate-700 dark:text-zinc-300">Deposit bonus (%)</label>
<input id="settings-deposit-bonus-percentage" type="number" min="0" max="100" step="0.5" class="w-20 bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-3 py-2 text-sm" value="<?php echo htmlspecialchars($settings['deposit_bonus_percentage'] ?? '10'); ?>"/>
</div>
</div>
</div>
</div>
<button type="button" id="settings-save-branding" class="mt-6 px-6 py-2.5 bg-primary text-on-primary font-bold rounded-lg hover:opacity-90">Save Branding</button>
<div id="settings-branding-msg" class="text-sm mt-2 hidden"></div>
</section>
</div>

<!-- Email Settings Tab -->
<div id="settings-panel-email" role="tabpanel" <?php echo $settingsTab === 'email' ? '' : 'hidden'; ?>>
<!-- Email Configuration -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-primary">mail</span> Email Configuration</h2>
<p class="text-sm text-slate-500 dark:text-zinc-400 mb-6">Configure SMTP for sending and IMAP for receiving. Passwords are write-only (leave blank to keep current).</p>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-slate-50 dark:bg-zinc-800/50 border border-slate-200 dark:border-zinc-700 rounded-xl p-5">
    <h3 class="font-bold mb-4">SMTP (Sending)</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">SMTP Host</label>
        <input id="settings-smtp-host" type="text" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_smtp_host']); ?>" placeholder="smtp.yourdomain.com"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">SMTP Port</label>
        <input id="settings-smtp-port" type="number" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_smtp_port']); ?>" placeholder="587"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Encryption</label>
        <select id="settings-smtp-encryption" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5">
          <?php $smtpEnc = $settings['mail_smtp_encryption'] ?: 'tls'; ?>
          <option value="tls" <?php echo $smtpEnc==='tls'?'selected':''; ?>>TLS</option>
          <option value="ssl" <?php echo $smtpEnc==='ssl'?'selected':''; ?>>SSL</option>
          <option value="none" <?php echo $smtpEnc==='none'?'selected':''; ?>>None</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">SMTP Username</label>
        <input id="settings-smtp-username" type="text" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_smtp_username']); ?>" placeholder="user@yourdomain.com"/>
      </div>
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300">SMTP Password</label>
          <span id="settings-smtp-pass-status" class="text-[11px] font-bold text-slate-500 dark:text-zinc-400"></span>
        </div>
        <input id="settings-smtp-password" type="password" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="" placeholder="Leave blank to keep"/>
      </div>
    </div>
  </div>

  <div class="bg-slate-50 dark:bg-zinc-800/50 border border-slate-200 dark:border-zinc-700 rounded-xl p-5">
    <h3 class="font-bold mb-4">From / Reply-To</h3>
    <div class="grid grid-cols-1 gap-4">
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">From Email</label>
        <input id="settings-mail-from-email" type="email" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_from_email']); ?>" placeholder="noreply@yourdomain.com"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">From Name</label>
        <input id="settings-mail-from-name" type="text" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_from_name']); ?>" placeholder="<?php echo htmlspecialchars($siteName); ?>"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Reply-To Email</label>
        <input id="settings-mail-reply-to" type="email" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_reply_to']); ?>" placeholder="support@yourdomain.com"/>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">Help Centre emails will be sent using the From above, and will reply back to this address.</p>
      </div>
    </div>
  </div>

  <div class="bg-slate-50 dark:bg-zinc-800/50 border border-slate-200 dark:border-zinc-700 rounded-xl p-5 lg:col-span-2">
    <h3 class="font-bold mb-4">IMAP (Receiving) — optional</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">IMAP Host</label>
        <input id="settings-imap-host" type="text" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_imap_host']); ?>" placeholder="imap.yourdomain.com"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">IMAP Port</label>
        <input id="settings-imap-port" type="number" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_imap_port']); ?>" placeholder="993"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">IMAP Username</label>
        <input id="settings-imap-username" type="text" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_imap_username']); ?>" placeholder="inbox@yourdomain.com"/>
      </div>
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300">IMAP Password</label>
          <span id="settings-imap-pass-status" class="text-[11px] font-bold text-slate-500 dark:text-zinc-400"></span>
        </div>
        <input id="settings-imap-password" type="password" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="" placeholder="Leave blank to keep"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Encryption</label>
        <select id="settings-imap-encryption" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5">
          <?php $imapEnc = $settings['mail_imap_encryption'] ?: 'ssl'; ?>
          <option value="ssl" <?php echo $imapEnc==='ssl'?'selected':''; ?>>SSL</option>
          <option value="tls" <?php echo $imapEnc==='tls'?'selected':''; ?>>TLS</option>
          <option value="none" <?php echo $imapEnc==='none'?'selected':''; ?>>None</option>
        </select>
      </div>
      <div class="md:col-span-3">
        <label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Sent Folder Name</label>
        <input id="settings-imap-sent-folder" type="text" class="w-full bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5" value="<?php echo htmlspecialchars($settings['mail_imap_sent_folder']); ?>" placeholder="Sent (or [Gmail]/Sent Mail)"/>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">Used for syncing your mailbox “Sent” items. Common values: <code>Sent</code>, <code>Sent Items</code>, <code>[Gmail]/Sent Mail</code>.</p>
      </div>
    </div>
  </div>
</div>

<button type="button" id="settings-save-email" class="mt-6 px-6 py-2.5 bg-primary text-on-primary font-bold rounded-lg hover:opacity-90">Save Email Settings</button>
<div id="settings-email-msg" class="text-sm mt-2 hidden"></div>
</section>

<!-- Testing Section (after IMAP) -->
<section class="bg-white dark:bg-zinc-900 rounded-xl border border-slate-200 dark:border-zinc-800 p-6">
<h2 class="text-lg font-bold mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-primary">science</span> Testing</h2>
<p class="text-sm text-slate-500 dark:text-zinc-400 mb-4">After saving your email configuration, send a test email to confirm everything works.</p>
<div class="flex flex-wrap gap-4 items-end mb-4">
<div class="flex-1 min-w-[200px]">
<label class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-2">Email to receive test</label>
<input id="settings-test-email-to" type="email" class="w-full bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-lg px-4 py-2.5 focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($adminEmail); ?>" placeholder="test@example.com"/>
</div>
<button type="button" id="settings-send-test-email" class="px-6 py-2.5 bg-slate-800 text-white font-bold rounded-lg hover:bg-slate-700">Send Test Email</button>
</div>
<div id="settings-test-msg" class="text-sm mt-2 hidden"></div>
</section>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard/admin-layout-end.php'; ?>
<?php require_once __DIR__ . '/../../includes/app-script.php'; ?>
<script>
(function(){
  var showMsg = function(el, text, ok){
    if (!el) return;
    el.textContent = text;
    el.className = 'text-sm mt-2 ' + (ok ? 'text-green-600' : 'text-red-600');
    el.classList.remove('hidden');
  };

  // Tabs
  var tabBtns = {
    admin: document.getElementById('settings-tab-admin'),
    branding: document.getElementById('settings-tab-branding'),
    email: document.getElementById('settings-tab-email'),
  };
  var panels = {
    admin: document.getElementById('settings-panel-admin'),
    branding: document.getElementById('settings-panel-branding'),
    email: document.getElementById('settings-panel-email'),
  };
  function setActiveTab(key, pushUrl){
    if (!panels[key]) key = 'admin';
    Object.keys(panels).forEach(function(k){
      if (panels[k]) {
        if (k === key) panels[k].removeAttribute('hidden');
        else panels[k].setAttribute('hidden', '');
      }
    });
    Object.keys(tabBtns).forEach(function(k){
      var b = tabBtns[k];
      if (!b) return;
      var active = (k === key);
      b.setAttribute('aria-selected', active ? 'true' : 'false');
      b.className = 'px-4 py-2 rounded-lg text-sm font-bold transition-colors ' +
        (active
          ? 'bg-primary text-on-primary'
          : 'bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-zinc-800');
    });
    if (pushUrl !== false) {
      try {
        var url = new URL(window.location.href);
        if (key === 'admin') url.searchParams.delete('tab');
        else url.searchParams.set('tab', key);
        history.replaceState(null, '', url.pathname + url.search + url.hash);
      } catch (e) {}
    }
  }
  if (tabBtns.admin) tabBtns.admin.addEventListener('click', function(){ setActiveTab('admin'); });
  if (tabBtns.branding) tabBtns.branding.addEventListener('click', function(){ setActiveTab('branding'); });
  if (tabBtns.email) tabBtns.email.addEventListener('click', function(){ setActiveTab('email'); });
  try { localStorage.removeItem('evergreen_admin_settings_tab'); } catch (e) {}
  // Default is Admin Account. Only open Branding/Email when ?tab= is present (e.g. after save).
  var initialTab = <?php echo json_encode($settingsTab); ?> || 'admin';
  setActiveTab(initialTab, false);

  document.getElementById('settings-save-branding').addEventListener('click', function(){
    var siteName = document.getElementById('settings-site-name').value.trim();
    var contactEmail = document.getElementById('settings-contact-email').value.trim();
    var homepageYoutube = document.getElementById('settings-homepage-youtube').value.trim();
    var aboutYoutube = document.getElementById('settings-about-youtube').value.trim();
    var officeTitle = document.getElementById('settings-office-title').value.trim();
    var officeAddress = document.getElementById('settings-office-address').value.trim();
    var smartsuppKey = document.getElementById('settings-smartsupp-key').value.trim();
    var depositCountdown = (document.getElementById('settings-deposit-countdown') || {}).value || '30';
    var referralEnabled = (document.getElementById('settings-referral-enabled') || {}).checked ? '1' : '0';
    var referralPct = (document.getElementById('settings-referral-percentage') || {}).value;
    if (referralPct === '' || isNaN(parseFloat(referralPct))) referralPct = '15';
    var referralL2Pct = (document.getElementById('settings-referral-level2-percentage') || {}).value;
    if (referralL2Pct === '' || isNaN(parseFloat(referralL2Pct))) referralL2Pct = '10';
    var depositBonusPct = (document.getElementById('settings-deposit-bonus-percentage') || {}).value;
    if (depositBonusPct === '' || isNaN(parseFloat(depositBonusPct))) depositBonusPct = '10';
    var brandThemeEl = document.querySelector('input[name="brand_theme"]:checked');
    var brandTheme = brandThemeEl ? brandThemeEl.value : 'evergreen';
    var homepageYoutubeEnabled = (document.getElementById('settings-homepage-youtube-enabled') || {}).checked ? '1' : '0';
    var aboutYoutubeEnabled = (document.getElementById('settings-about-youtube-enabled') || {}).checked ? '1' : '0';
    var aboutHeaderEnabled = (document.getElementById('settings-about-header-enabled') || {}).checked ? '1' : '0';
    var hero1 = (document.getElementById('settings-hero-slide-1-value') || {}).value || '';
    var hero2 = (document.getElementById('settings-hero-slide-2-value') || {}).value || '';
    var hero3 = (document.getElementById('settings-hero-slide-3-value') || {}).value || '';
    var founderName = (document.getElementById('settings-founder-name') || {}).value || '';
    var founderTitle = (document.getElementById('settings-founder-title') || {}).value || '';
    var founderQuote = (document.getElementById('settings-founder-quote') || {}).value || '';
    var founderImage = (document.getElementById('settings-founder-image-value') || {}).value || '';
    var timelinePayload = {};
    [1, 2, 3, 4].forEach(function(n){
      var title = ((document.getElementById('settings-timeline-' + n + '-title') || {}).value || '').trim();
      if (title === (timelineTitleDefaults[n] || '')) title = '';
      timelinePayload['homepage_timeline_' + n + '_title'] = title;
      timelinePayload['homepage_timeline_' + n + '_image'] = (document.getElementById('settings-timeline-' + n + '-image') || {}).value || '';
    });
    var investingHeroImage = (document.getElementById('settings-investing-hero-image') || {}).value || '';
    var btn = this;
    btn.disabled = true;
    fetch('/api/admin/site-settings.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({
        site_name: siteName || <?php echo json_encode($siteName); ?>,
        contact_email: contactEmail || '',
        homepage_youtube_url: homepageYoutube || '',
        about_youtube_url: aboutYoutube || '',
        office_title: officeTitle || '',
        office_address: officeAddress || '',
        smartsupp_key: smartsuppKey || '',
        deposit_countdown_minutes: depositCountdown,
        referral_enabled: referralEnabled,
        referral_percentage: referralPct,
        referral_level2_percentage: referralL2Pct,
        deposit_bonus_percentage: depositBonusPct,
        brand_theme: brandTheme,
        homepage_hero_slide_1: hero1,
        homepage_hero_slide_2: hero2,
        homepage_hero_slide_3: hero3,
        homepage_youtube_enabled: homepageYoutubeEnabled,
        about_youtube_enabled: aboutYoutubeEnabled,
        about_header_image_enabled: aboutHeaderEnabled,
        about_founder_name: founderName.trim(),
        about_founder_title: founderTitle.trim(),
        about_founder_quote: founderQuote.trim(),
        about_founder_image: founderImage,
        homepage_timeline_1_title: timelinePayload.homepage_timeline_1_title,
        homepage_timeline_1_image: timelinePayload.homepage_timeline_1_image,
        homepage_timeline_2_title: timelinePayload.homepage_timeline_2_title,
        homepage_timeline_2_image: timelinePayload.homepage_timeline_2_image,
        homepage_timeline_3_title: timelinePayload.homepage_timeline_3_title,
        homepage_timeline_3_image: timelinePayload.homepage_timeline_3_image,
        homepage_timeline_4_title: timelinePayload.homepage_timeline_4_title,
        homepage_timeline_4_image: timelinePayload.homepage_timeline_4_image,
        investing_hero_image: investingHeroImage
      })
    }).then(function(r){ return r.json(); }).then(function(res){
      showMsg(document.getElementById('settings-branding-msg'), res.success ? 'Branding saved. Reloading…' : (res.error || 'Failed'), res.success);
      btn.disabled = false;
      if (res.success) {
        setTimeout(function(){
          var url = new URL(window.location.href);
          url.searchParams.set('tab', 'branding');
          window.location.href = url.pathname + url.search;
        }, 600);
      }
    }).catch(function(){
      showMsg(document.getElementById('settings-branding-msg'), 'Request failed.', false);
      btn.disabled = false;
    });
  });

  document.querySelectorAll('input[name="brand_theme"]').forEach(function(radio){
    radio.addEventListener('change', function(){
      document.querySelectorAll('.brand-theme-card').forEach(function(card){
        card.classList.remove('border-primary', 'bg-primary/5');
        card.classList.add('border-slate-200', 'dark:border-zinc-700');
        var badge = card.querySelector('[data-theme-active-badge]');
        if (badge) badge.remove();
      });
      var label = this.closest('.brand-theme-card');
      if (label) {
        label.classList.add('border-primary', 'bg-primary/5');
        label.classList.remove('border-slate-200', 'dark:border-zinc-700');
        if (!label.querySelector('[data-theme-active-badge]')) {
          var row = label.querySelector('.flex.items-start') || label;
          var span = document.createElement('span');
          span.setAttribute('data-theme-active-badge', '1');
          span.className = 'shrink-0 rounded-full bg-primary text-on-primary text-[10px] font-bold uppercase tracking-wide px-2 py-0.5 leading-none whitespace-nowrap';
          span.textContent = 'Selected';
          if (row && row !== label) row.appendChild(span);
          else label.appendChild(span);
        }
      }
    });
  });

  function escAttr(s){
    return String(s || '').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }
  function setPreviewImg(el, url, cover){
    if (!el || !url) return;
    el.innerHTML = '<img src="' + escAttr(url) + '" alt="" class="w-full h-full ' + (cover ? 'object-cover' : 'object-contain') + '"/>';
  }
  function uploadAsset(type, fileInput, previewEl){
    if (!fileInput.files || !fileInput.files[0]) return Promise.resolve();
    var fd = new FormData();
    fd.append('type', type);
    fd.append('file', fileInput.files[0]);
    return fetch('/api/admin/upload-site-asset.php', { method: 'POST', credentials: 'same-origin', body: fd })
      .then(function(r){ return r.json().then(function(res){ return { ok: r.ok, res: res }; }); })
      .then(function(pack){
        var res = pack.res || {};
        if (res.success && res.data && res.data.url && previewEl) {
          setPreviewImg(previewEl, res.data.url, false);
        } else if (!res.success) {
          showMsg(document.getElementById('settings-branding-msg'), res.error || 'Upload failed', false);
        }
        return res;
      })
      .catch(function(){
        showMsg(document.getElementById('settings-branding-msg'), 'Upload failed.', false);
        return { success: false };
      });
  }

  document.getElementById('settings-logo-input').addEventListener('change', function(){
    var p = document.getElementById('settings-logo-preview');
    uploadAsset('logo', this, p).then(function(res){
      if (res && res.success) {
        fetch('/api/admin/site-settings.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ site_logo: res.data.url }) });
      }
    });
  });
  document.getElementById('settings-favicon-input').addEventListener('change', function(){
    var p = document.getElementById('settings-favicon-preview');
    uploadAsset('favicon', this, p).then(function(res){
      if (res && res.success) {
        fetch('/api/admin/site-settings.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ site_favicon: res.data.url }) });
      }
    });
  });
  document.getElementById('settings-header-image-input').addEventListener('change', function(){
    var p = document.getElementById('settings-header-image-preview');
    uploadAsset('header_image', this, p).then(function(res){
      if (res && res.success) {
        fetch('/api/admin/site-settings.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ header_image: res.data.url }) });
      }
    });
  });
  var founderInput = document.getElementById('settings-founder-image-input');
  if (founderInput) {
    founderInput.addEventListener('change', function(){
      var p = document.getElementById('settings-founder-image-preview');
      var hidden = document.getElementById('settings-founder-image-value');
      uploadAsset('founder_image', this, p).then(function(res){
        if (res && res.success && res.data && res.data.url) {
          if (hidden) hidden.value = res.data.url;
          if (p) p.innerHTML = '<img src="' + escAttr(res.data.url) + '" alt="Founder" class="w-full h-full object-cover"/>';
        }
      });
    });
  }
  var founderClear = document.getElementById('settings-founder-image-clear');
  if (founderClear) {
    founderClear.addEventListener('click', function(){
      var hidden = document.getElementById('settings-founder-image-value');
      var p = document.getElementById('settings-founder-image-preview');
      var input = document.getElementById('settings-founder-image-input');
      if (hidden) hidden.value = '';
      if (input) input.value = '';
      if (p) p.innerHTML = '<span class="material-symbols-outlined text-slate-400">person</span>';
      fetch('/api/admin/site-settings.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ about_founder_image: '' })
      });
    });
  }

  var heroFallbacks = <?php echo json_encode($heroFallbacks); ?>;
  var heroUploadToken = { 1: 0, 2: 0, 3: 0 };
  [1, 2, 3].forEach(function(n){
    var input = document.getElementById('settings-hero-slide-' + n + '-input');
    if (!input) return;
    input.addEventListener('change', function(){
      var p = document.getElementById('settings-hero-slide-' + n + '-preview');
      var hidden = document.getElementById('settings-hero-slide-' + n + '-value');
      var token = ++heroUploadToken[n];
      uploadAsset('hero_slide_' + n, this, p).then(function(res){
        if (token !== heroUploadToken[n]) return; // cleared/superseded
        if (res && res.success && res.data && res.data.url) {
          if (hidden) hidden.value = res.data.url;
          setPreviewImg(p, res.data.url, true);
          var payload = {};
          payload['homepage_hero_slide_' + n] = res.data.url;
          fetch('/api/admin/site-settings.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify(payload) });
        }
      });
    });
  });
  document.querySelectorAll('.settings-hero-clear').forEach(function(btn){
    btn.addEventListener('click', function(){
      var n = parseInt(this.getAttribute('data-hero-slide'), 10);
      heroUploadToken[n] = (heroUploadToken[n] || 0) + 1;
      var hidden = document.getElementById('settings-hero-slide-' + n + '-value');
      var p = document.getElementById('settings-hero-slide-' + n + '-preview');
      var input = document.getElementById('settings-hero-slide-' + n + '-input');
      if (hidden) hidden.value = '';
      if (input) input.value = '';
      var fb = heroFallbacks[n] || '';
      if (p && fb) setPreviewImg(p, fb, true);
      var payload = {};
      payload['homepage_hero_slide_' + n] = '';
      fetch('/api/admin/site-settings.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify(payload) });
    });
  });

  var timelineFallbacks = <?php echo json_encode(array_map(static function ($item) { return $item['image']; }, $timelineDefaults)); ?>;
  var timelineTitleDefaults = <?php echo json_encode(array_map(static function ($item) { return $item['title']; }, $timelineDefaults), JSON_UNESCAPED_UNICODE); ?>;
  var timelineUploadToken = { 1: 0, 2: 0, 3: 0, 4: 0 };
  function saveSetting(payload){
    return fetch('/api/admin/site-settings.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify(payload) })
      .then(function(r){ return r.json(); });
  }
  [1, 2, 3, 4].forEach(function(n){
    var input = document.getElementById('settings-timeline-' + n + '-input');
    if (!input) return;
    input.addEventListener('change', function(){
      var p = document.getElementById('settings-timeline-' + n + '-preview');
      var hidden = document.getElementById('settings-timeline-' + n + '-image');
      var token = ++timelineUploadToken[n];
      uploadAsset('timeline_' + n, this, p).then(function(res){
        if (!(res && res.success && res.data && res.data.url)) return;
        var payload = {};
        if (token !== timelineUploadToken[n]) {
          payload['homepage_timeline_' + n + '_image'] = (hidden && hidden.value) ? hidden.value : '';
          saveSetting(payload).catch(function(){});
          return;
        }
        if (hidden) hidden.value = res.data.url;
        setPreviewImg(p, res.data.url, true);
        payload['homepage_timeline_' + n + '_image'] = res.data.url;
        saveSetting(payload)
          .then(function(saved){
            if (token !== timelineUploadToken[n]) return;
            if (!saved || !saved.success) {
              showMsg(document.getElementById('settings-branding-msg'), (saved && saved.error) || 'Image uploaded, but saving it failed.', false);
              return;
            }
            showMsg(document.getElementById('settings-branding-msg'), 'Timeline image saved.', true);
          })
          .catch(function(){
            if (token !== timelineUploadToken[n]) return;
            showMsg(document.getElementById('settings-branding-msg'), 'Image uploaded, but saving it failed.', false);
          });
      });
    });
  });
  document.querySelectorAll('.settings-timeline-clear').forEach(function(btn){
    btn.addEventListener('click', function(){
      var n = parseInt(this.getAttribute('data-timeline'), 10);
      timelineUploadToken[n] = (timelineUploadToken[n] || 0) + 1;
      var hidden = document.getElementById('settings-timeline-' + n + '-image');
      var p = document.getElementById('settings-timeline-' + n + '-preview');
      var input = document.getElementById('settings-timeline-' + n + '-input');
      if (hidden) hidden.value = '';
      if (input) input.value = '';
      var fb = timelineFallbacks[n] || '';
      if (p && fb) setPreviewImg(p, fb, true);
      var payload = {};
      payload['homepage_timeline_' + n + '_image'] = '';
      saveSetting(payload)
        .then(function(saved){
          if (!saved || !saved.success) {
            showMsg(document.getElementById('settings-branding-msg'), (saved && saved.error) || 'Could not clear the timeline image.', false);
            return;
          }
          showMsg(document.getElementById('settings-branding-msg'), 'Timeline image cleared.', true);
        })
        .catch(function(){
          showMsg(document.getElementById('settings-branding-msg'), 'Could not clear the timeline image.', false);
        });
    });
  });

  var investingHeroFallback = <?php echo json_encode($investingHeroFallback); ?>;
  var investingHeroToken = 0;
  var investingHeroInput = document.getElementById('settings-investing-hero-input');
  if (investingHeroInput) {
    investingHeroInput.addEventListener('change', function(){
      var p = document.getElementById('settings-investing-hero-preview');
      var hidden = document.getElementById('settings-investing-hero-image');
      var token = ++investingHeroToken;
      uploadAsset('investing_hero', this, p).then(function(res){
        if (!(res && res.success && res.data && res.data.url)) return;
        if (token !== investingHeroToken) {
          saveSetting({ investing_hero_image: (hidden && hidden.value) ? hidden.value : '' }).catch(function(){});
          return;
        }
        if (hidden) hidden.value = res.data.url;
        setPreviewImg(p, res.data.url, true);
        saveSetting({ investing_hero_image: res.data.url })
          .then(function(saved){
            if (token !== investingHeroToken) return;
            if (!saved || !saved.success) {
              showMsg(document.getElementById('settings-branding-msg'), (saved && saved.error) || 'Image uploaded, but saving it failed.', false);
              return;
            }
            showMsg(document.getElementById('settings-branding-msg'), 'Investing image saved.', true);
          })
          .catch(function(){
            if (token !== investingHeroToken) return;
            showMsg(document.getElementById('settings-branding-msg'), 'Image uploaded, but saving it failed.', false);
          });
      });
    });
  }
  var investingHeroClear = document.getElementById('settings-investing-hero-clear');
  if (investingHeroClear) {
    investingHeroClear.addEventListener('click', function(){
      investingHeroToken += 1;
      var hidden = document.getElementById('settings-investing-hero-image');
      var p = document.getElementById('settings-investing-hero-preview');
      var input = document.getElementById('settings-investing-hero-input');
      if (hidden) hidden.value = '';
      if (input) input.value = '';
      if (p && investingHeroFallback) setPreviewImg(p, investingHeroFallback, true);
      saveSetting({ investing_hero_image: '' })
        .then(function(saved){
          if (!saved || !saved.success) {
            showMsg(document.getElementById('settings-branding-msg'), (saved && saved.error) || 'Could not clear the investing image.', false);
            return;
          }
          showMsg(document.getElementById('settings-branding-msg'), 'Investing image cleared.', true);
        })
        .catch(function(){
          showMsg(document.getElementById('settings-branding-msg'), 'Could not clear the investing image.', false);
        });
    });
  }

  document.getElementById('settings-save-admin').addEventListener('click', function(){
    var email = document.getElementById('settings-admin-email').value.trim();
    var curr = document.getElementById('settings-current-pw').value;
    var pw = document.getElementById('settings-new-pw').value;
    var conf = document.getElementById('settings-confirm-pw').value;
    var msgEl = document.getElementById('settings-admin-msg');
    if (pw && pw.length < 8) { showMsg(msgEl, 'New password must be at least 8 characters.', false); return; }
    if (pw && pw !== conf) { showMsg(msgEl, 'Passwords do not match.', false); return; }
    if (pw && !curr) { showMsg(msgEl, 'Current password required to change password.', false); return; }
    var payload = { email: email || undefined };
    if (pw) { payload.current_password = curr; payload.password = pw; }
    var btn = this;
    btn.disabled = true;
    fetch('/api/admin/admin-account.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    }).then(function(r){ return r.json(); }).then(function(res){
      showMsg(msgEl, res.success ? 'Account updated.' : (res.error || 'Failed'), res.success);
      btn.disabled = false;
    }).catch(function(){
      showMsg(msgEl, 'Request failed.', false);
      btn.disabled = false;
    });
  });

  document.getElementById('settings-send-test-email').addEventListener('click', function(){
    var btn = this;
    var msgEl = document.getElementById('settings-test-msg');
    var emailTo = (document.getElementById('settings-test-email-to') || {}).value.trim();
    if (!emailTo) { showMsg(msgEl, 'Enter an email address to receive the test.', false); return; }
    btn.disabled = true;
    fetch('/api/admin/send-test-email.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ to: emailTo })
    })
      .then(function(r){ return r.json(); })
      .then(function(res){
        showMsg(msgEl, res.success ? (res.data && res.data.message) : (res.error || 'Failed'), res.success);
        btn.disabled = false;
      })
      .catch(function(){
        showMsg(msgEl, 'Request failed.', false);
        btn.disabled = false;
      });
  });

  // Load password-set flags (write-only fields)
  fetch('/api/admin/site-settings.php', { credentials: 'same-origin' })
    .then(function(r){ return r.json(); })
    .then(function(res){
      if (!res || !res.success || !res.data) return;
      var smtpSet = (res.data.mail_smtp_password_set === '1');
      var imapSet = (res.data.mail_imap_password_set === '1');
      var smtpEl = document.getElementById('settings-smtp-pass-status');
      var imapEl = document.getElementById('settings-imap-pass-status');
      if (smtpEl) smtpEl.textContent = smtpSet ? 'Password set' : 'Not set';
      if (imapEl) imapEl.textContent = imapSet ? 'Password set' : 'Not set';
    }).catch(function(){});

  document.getElementById('settings-save-email').addEventListener('click', function(){
    var msgEl = document.getElementById('settings-email-msg');
    var btn = this;
    var payload = {
      mail_smtp_host: document.getElementById('settings-smtp-host').value.trim(),
      mail_smtp_port: document.getElementById('settings-smtp-port').value.trim(),
      mail_smtp_encryption: document.getElementById('settings-smtp-encryption').value,
      mail_smtp_username: document.getElementById('settings-smtp-username').value.trim(),
      mail_smtp_password: document.getElementById('settings-smtp-password').value,
      mail_from_email: document.getElementById('settings-mail-from-email').value.trim(),
      mail_from_name: document.getElementById('settings-mail-from-name').value.trim(),
      mail_reply_to: document.getElementById('settings-mail-reply-to').value.trim(),
      mail_imap_host: document.getElementById('settings-imap-host').value.trim(),
      mail_imap_port: document.getElementById('settings-imap-port').value.trim(),
      mail_imap_encryption: document.getElementById('settings-imap-encryption').value,
      mail_imap_username: document.getElementById('settings-imap-username').value.trim(),
      mail_imap_password: document.getElementById('settings-imap-password').value,
      mail_imap_sent_folder: document.getElementById('settings-imap-sent-folder').value.trim(),
    };
    // Don't send blank passwords (keeps existing)
    if (!payload.mail_smtp_password) delete payload.mail_smtp_password;
    if (!payload.mail_imap_password) delete payload.mail_imap_password;
    btn.disabled = true;
    fetch('/api/admin/site-settings.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    }).then(function(r){ return r.json(); }).then(function(res){
      showMsg(msgEl, res.success ? 'Email settings saved.' : (res.error || 'Failed'), res.success);
      // clear password fields after save
      var sp = document.getElementById('settings-smtp-password'); if (sp) sp.value = '';
      var ip = document.getElementById('settings-imap-password'); if (ip) ip.value = '';
      btn.disabled = false;
      if (res && res.success) {
        // refresh password-set flags
        fetch('/api/admin/site-settings.php', { credentials: 'same-origin' }).then(function(r){ return r.json(); }).then(function(r2){
          if (!r2 || !r2.success || !r2.data) return;
          var smtpEl = document.getElementById('settings-smtp-pass-status');
          var imapEl = document.getElementById('settings-imap-pass-status');
          if (smtpEl) smtpEl.textContent = (r2.data.mail_smtp_password_set === '1') ? 'Password set' : 'Not set';
          if (imapEl) imapEl.textContent = (r2.data.mail_imap_password_set === '1') ? 'Password set' : 'Not set';
        }).catch(function(){});
      }
    }).catch(function(){
      showMsg(msgEl, 'Request failed.', false);
      btn.disabled = false;
    });
  });
})();
</script>
<?php require_once __DIR__ . '/../../includes/dashboard/admin-layout-close.php'; ?>