<?php
/**
 * Site-wide brand theme tokens (Evergreen / Crimson / Black & White).
 * Admin setting key: brand_theme
 */

if (!function_exists('evergreen_brand_theme_definitions')) {

function evergreen_brand_theme_definitions(): array
{
    return [
        'evergreen' => [
            'label' => 'Evergreen',
            'description' => 'Familiar and professional',
            // Core brand
            'primary' => '#185E08',
            'button' => '#337722',
            'button_hover' => '#285E1B',
            'on_primary' => '#ffffff',
            'accent' => '#337722',
            'light_tint' => '#f4f9f2',
            // Surfaces (current light palette)
            'bg' => '#f7f9ff',
            'surface' => '#f7f9ff',
            'surface_bright' => '#f7f9ff',
            'surface_lowest' => '#ffffff',
            'surface_low' => '#f1f4fa',
            'surface_container' => '#ebeef4',
            'surface_high' => '#e5e8ee',
            'surface_highest' => '#dfe3e8',
            'surface_muted' => '#ebeef4',
            'surface_gray' => '#E9E9E9',
            'surface_dim' => '#d7dae0',
            // Feature / charcoal panels
            'feature' => '#185E08',
            'feature_fg' => '#ffffff',
            // Text
            'on_surface' => '#181c20',
            'on_surface_variant' => '#41493c',
            'on_background' => '#181c20',
            // Secondary / institutional
            'secondary' => '#006492',
            'institutional' => '#0078AE',
            'outline' => '#717a6b',
            'outline_variant' => '#c0c9b8',
            // Fixed / container helpers (Evergreen greens)
            'primary_fixed' => '#aaf690',
            'primary_fixed_dim' => '#8fd977',
            'on_primary_container' => '#b1fd96',
            'on_primary_fixed' => '#022100',
            'on_primary_fixed_variant' => '#0d5300',
            'inverse_primary' => '#8fd977',
            'surface_tint' => '#286c18',
            'preview_swatches' => ['#f7f9ff', '#337722', '#185E08'],
        ],
        'crimson' => [
            'label' => 'Crimson',
            'description' => 'Dark base, gradient CTAs, sparse light pockets',
            // Mid crimson (borders / selected states on dark)
            'primary' => '#C43B45',
            // Deep granite red for filled buttons + nav paint
            'button' => '#8B1E2B',
            'button_hover' => '#6F1722',
            'on_primary' => '#ffffff',
            // Bright coral — headers / links / accents on dark (never deep red body text)
            'accent' => '#F0717A',
            'light_tint' => '#2A181A',
            // Dark-first surfaces (dominant). Occasional white cards stay intentional contrast.
            'bg' => '#0E0C0C',
            'surface' => '#121010',
            'surface_bright' => '#1A1615',
            'surface_lowest' => '#161312',
            'surface_low' => '#1E1918',
            'surface_container' => '#241E1C',
            'surface_high' => '#2C2422',
            'surface_highest' => '#38302C',
            'surface_muted' => '#1A1514',
            'surface_gray' => '#3A322E',
            'surface_dim' => '#080606',
            'feature' => '#080606',
            'feature_fg' => '#FFFFFF',
            'on_surface' => '#F5F0EE',
            'on_surface_variant' => '#C4B8B2',
            'on_background' => '#F5F0EE',
            'secondary' => '#A89890',
            'institutional' => '#8B1E2B',
            'outline' => '#6B5C56',
            'outline_variant' => '#3A322E',
            'primary_fixed' => '#5C151C',
            'primary_fixed_dim' => '#4A1016',
            'on_primary_container' => '#FFFFFF',
            'on_primary_fixed' => '#F8D7D9',
            'on_primary_fixed_variant' => '#E8A0A5',
            'inverse_primary' => '#F0717A',
            'surface_tint' => '#F0717A',
            'preview_swatches' => ['#0E0C0C', '#8B1E2B', '#F0717A'],
        ],
        'mono' => [
            'label' => 'Black & White',
            'description' => 'Clean, institutional and minimal',
            'primary' => '#252525',
            'button' => '#252525',
            'button_hover' => '#0F0F0F',
            'on_primary' => '#ffffff',
            'accent' => '#252525',
            'light_tint' => '#f5f5f5',
            'bg' => '#ffffff',
            'surface' => '#ffffff',
            'surface_bright' => '#ffffff',
            'surface_lowest' => '#ffffff',
            'surface_low' => '#f7f7f7',
            'surface_container' => '#f0f0f0',
            'surface_high' => '#e8e8e8',
            'surface_highest' => '#e0e0e0',
            'surface_muted' => '#f0f0f0',
            'surface_gray' => '#E5E5E5',
            'surface_dim' => '#d4d4d4',
            'feature' => '#252525',
            'feature_fg' => '#ffffff',
            'on_surface' => '#171717',
            'on_surface_variant' => '#525252',
            'on_background' => '#171717',
            'secondary' => '#525252',
            'institutional' => '#404040',
            'outline' => '#737373',
            'outline_variant' => '#d4d4d4',
            'primary_fixed' => '#e5e5e5',
            'primary_fixed_dim' => '#d4d4d4',
            'on_primary_container' => '#fafafa',
            'on_primary_fixed' => '#0a0a0a',
            'on_primary_fixed_variant' => '#262626',
            'inverse_primary' => '#a3a3a3',
            'surface_tint' => '#404040',
            'preview_swatches' => ['#ffffff', '#252525', '#0F0F0F'],
        ],
    ];
}

function get_brand_theme(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $raw = 'evergreen';
    if (function_exists('get_site_setting')) {
        $raw = (string) (get_site_setting('brand_theme', 'evergreen') ?? 'evergreen');
    }
    $raw = strtolower(trim($raw));
    // Legacy alias
    if ($raw === 'green') {
        $raw = 'evergreen';
    }
    $defs = evergreen_brand_theme_definitions();
    if (!isset($defs[$raw])) {
        $raw = 'evergreen';
    }
    $cached = $raw;
    return $cached;
}

function get_brand_theme_tokens(?string $theme = null): array
{
    $theme = $theme ?? get_brand_theme();
    $defs = evergreen_brand_theme_definitions();
    return $defs[$theme] ?? $defs['evergreen'];
}

/**
 * HTML attributes for <html> tag (class + data-brand + lang).
 */
function brand_html_attrs(string $extraClass = 'light'): string
{
    $theme = get_brand_theme();
    $class = trim($extraClass);
    $parts = [];
    if ($class !== '') {
        $parts[] = 'class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"';
    }
    $parts[] = 'data-brand="' . htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') . '"';
    $parts[] = 'lang="en"';
    return implode(' ', $parts);
}

function get_brand_primary_color(): string
{
    $t = get_brand_theme_tokens();
    return $t['primary'] ?? '#185E08';
}

function get_brand_button_color(): string
{
    $t = get_brand_theme_tokens();
    return $t['button'] ?? '#337722';
}

/**
 * Prefix a descendant selector onto a scope. $scope may be a single selector or :is() group.
 */
function evergreen_css_scope(string $prefix, string $isList): string
{
    return $prefix . ' :is(' . $isList . ')';
}

/**
 * Emit :root CSS variables for the active theme + utility helpers.
 */
function output_brand_theme_css(): void
{
    if (defined('EVERGREEN_BRAND_THEME_CSS')) {
        return;
    }
    define('EVERGREEN_BRAND_THEME_CSS', true);

    $theme = get_brand_theme();
    $t = get_brand_theme_tokens($theme);

    $hexToRgb = static function (string $hex): string {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6) {
            return '0 0 0';
        }
        return hexdec(substr($hex, 0, 2)) . ' ' . hexdec(substr($hex, 2, 2)) . ' ' . hexdec(substr($hex, 4, 2));
    };

    $btnRgb = $hexToRgb($t['button']);
    $primaryRgb = $hexToRgb($t['primary']);
    $hoverRgb = $hexToRgb($t['button_hover']);
    $instRgb = $hexToRgb($t['institutional']);
    $featureRgb = $hexToRgb($t['feature']);
    $accentRgb = $hexToRgb($t['accent'] ?? $t['primary']);

    echo '<style id="evergreen-brand-theme">'."\n";
    echo ':root,html[data-brand="' . htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') . '"]{'."\n";
    $map = [
        '--brand-primary' => $t['primary'],
        '--brand-button' => $t['button'],
        '--brand-button-hover' => $t['button_hover'],
        '--brand-on-primary' => $t['on_primary'],
        '--brand-accent' => $t['accent'],
        '--brand-light-tint' => $t['light_tint'],
        '--brand-bg' => $t['bg'],
        '--brand-surface' => $t['surface'],
        '--brand-surface-bright' => $t['surface_bright'],
        '--brand-surface-lowest' => $t['surface_lowest'],
        '--brand-surface-low' => $t['surface_low'],
        '--brand-surface-container' => $t['surface_container'],
        '--brand-surface-high' => $t['surface_high'],
        '--brand-surface-highest' => $t['surface_highest'],
        '--brand-surface-muted' => $t['surface_muted'],
        '--brand-surface-gray' => $t['surface_gray'],
        '--brand-surface-dim' => $t['surface_dim'],
        '--brand-feature' => $t['feature'],
        '--brand-feature-fg' => $t['feature_fg'],
        '--brand-on-surface' => $t['on_surface'],
        '--brand-on-surface-variant' => $t['on_surface_variant'],
        '--brand-on-background' => $t['on_background'],
        '--brand-secondary' => $t['secondary'],
        '--brand-institutional' => $t['institutional'],
        '--brand-outline' => $t['outline'],
        '--brand-outline-variant' => $t['outline_variant'],
        '--brand-primary-fixed' => $t['primary_fixed'],
        '--brand-primary-fixed-dim' => $t['primary_fixed_dim'],
        '--brand-on-primary-container' => $t['on_primary_container'],
        '--brand-on-primary-fixed' => $t['on_primary_fixed'],
        '--brand-on-primary-fixed-variant' => $t['on_primary_fixed_variant'],
        '--brand-inverse-primary' => $t['inverse_primary'],
        '--brand-surface-tint' => $t['surface_tint'],
        // Semantic (stable across themes)
        '--brand-error' => '#ba1a1a',
        '--brand-error-container' => '#ffdad6',
        '--brand-on-error' => '#ffffff',
        '--brand-on-error-container' => '#93000a',
        '--brand-success' => $t['button'],
        '--brand-warning' => '#d97706',
        '--brand-button-rgb' => $btnRgb,
        '--brand-primary-rgb' => $primaryRgb,
        '--brand-button-hover-rgb' => $hoverRgb,
        '--brand-institutional-rgb' => $instRgb,
        '--brand-feature-rgb' => $featureRgb,
        '--brand-accent-rgb' => $accentRgb,
        '--brand-success-rgb' => $btnRgb,
    ];
    foreach ($map as $k => $v) {
        echo $k . ':' . $v . ';';
    }
    echo '}'."\n";

    // Crimson is dark site-wide; mono keeps light marketing, dark only on dashboards (below).
    $scheme = ($theme === 'crimson') ? 'dark' : 'light';
    echo 'html{color-scheme:' . $scheme . ';}'."\n";

    // Shared helpers that pages already use with hardcoded greens
    echo '.btn-get-started,.fidelity-header-green{background-color:var(--brand-button)!important;color:var(--brand-on-primary)!important;}'."\n";
    echo '.btn-get-started:hover{background-color:var(--brand-button-hover)!important;}'."\n";
    echo '.btn-get-started{box-shadow:0 2px 8px rgb(var(--brand-button-rgb)/0.2);}'."\n";
    echo '.market-hero-glow{background:radial-gradient(ellipse 80% 60% at 20% 50%,rgb(var(--brand-button-rgb)/0.08),transparent);}'."\n";
    echo '.hero-gradient{background:linear-gradient(90deg,var(--brand-bg) 0%,var(--brand-surface-lowest) 100%);}'."\n";
    echo '.brand-feature-section{background-color:var(--brand-feature);color:var(--brand-feature-fg);}'."\n";
    echo '.brand-feature-section a{color:inherit;}'."\n";
    // Contrast: primary buttons must stay readable across themes
    echo '.bg-primary.text-black,.bg-primary.text-slate-900,.bg-primary.text-zinc-900,'."\n";
    echo 'button.bg-primary.text-black,button.bg-primary.text-slate-900,a.bg-primary.text-slate-900,'."\n";
    echo '.bg-primary-container.text-black,.bg-fidelity-green.text-black,'."\n";
    echo '.bg-fidelityGreen.text-black,.bg-fidelityGreen.text-slate-900{color:var(--brand-on-primary)!important;}'."\n";
    echo '.glass-panel,.bento-card{background:var(--brand-surface-lowest);border-color:var(--brand-surface-gray);}'."\n";

    // Crimson: marketing/auth dark-based; dashboards follow Stockwealth terminal pattern.
    if ($theme === 'crimson') {
        $c = 'html[data-brand="crimson"]';
        // :is() keeps descendant rules on every marketing/auth shell (comma lists would only bind the last selector).
        $m = evergreen_css_scope($c, '.fidelity-homepage,.fidelity-subpage,.marketing-page,.auth-fidelity-page');
        // Marketing + auth shell
        echo $c.' body,'.$c.' .fidelity-homepage,'.$c.' .fidelity-subpage,'.$c.' .marketing-page,'.$c.' .auth-fidelity-page{background:var(--brand-bg)!important;color:var(--brand-on-surface)!important;}'."\n";
        echo $c.' #utility-header,'.$c.' #marketing-sidebar,'.$c.' footer.bg-gray-100{background:var(--brand-surface-lowest)!important;border-color:var(--brand-surface-gray)!important;color:var(--brand-on-surface);}'."\n";
        // Marketing panels → elevated dark
        echo $m.' .bg-white:not(.brand-light),'.$m.' .bg-gray-50:not(.brand-light),'.$m.' .bg-gray-100:not(.brand-light){background-color:var(--brand-surface-lowest)!important;}'."\n";
        echo $m.' .bg-gray-50:not(.brand-light){background-color:var(--brand-surface-low)!important;}'."\n";
        echo $c.' .bg-fidelityLightGreen,'.$c.' .bg-fidelity-light-green{background-color:var(--brand-light-tint)!important;}'."\n";
        echo $m.' .border-gray-100,'.$m.' .border-gray-200,'.$m.' .border-low{border-color:var(--brand-surface-gray)!important;}'."\n";
        echo $c.' .hero-slider .hero-dim{background:linear-gradient(to top,rgba(8,6,6,0.92) 0%,rgba(8,6,6,0.55) 45%,rgba(8,6,6,0.25) 100%)!important;}'."\n";
        // Marketing typography (light on dark)
        echo $m.' .text-fidelityDark,'.$m.' .text-text-primary,'.$m.' .text-on-surface,'.$m.' .text-slate-900,'.$m.' .text-slate-800,'.$m.' .text-slate-700,'.$m.' .text-gray-900,'.$m.' .text-gray-800,'.$m.' .text-gray-700{color:var(--brand-on-surface)!important;}'."\n";
        echo $m.' h1,'.$m.' h2,'.$m.' h3{color:var(--brand-on-surface)!important;}'."\n";
        echo $m.' .text-gray-600,'.$m.' .text-gray-500,'.$m.' .text-gray-400,'.$m.' .text-slate-500,'.$m.' .text-text-secondary,'.$m.' .text-on-surface-variant,'.$m.' .text-fidelityGray{color:var(--brand-on-surface-variant)!important;}'."\n";
        echo $m.' .text-primary,'.$m.' .text-primary-container,'.$m.' .text-fidelityGreen,'.$m.' .text-fidelity-green,'.$m.' .text-surface-tint{color:var(--brand-accent)!important;}'."\n";
        echo $m.' .material-symbols-outlined,'.$m.' .material-icons{color:var(--brand-accent);}'."\n";
        echo $m.' .rounded-full:has(> .material-symbols-outlined):not(a):not(button),'.$m.' .rounded-lg:has(> .material-symbols-outlined):not(a):not(button){background:rgba(255,255,255,0.12)!important;border:1px solid rgba(255,255,255,0.16);}'."\n";
        echo $m.' .rounded-full:has(> .material-symbols-outlined) .material-symbols-outlined{color:#ffffff!important;}'."\n";
        echo $c.' #main-navigation .material-symbols-outlined{color:#ffffff!important;}'."\n";
        // CTAs + nav
        echo $c.' a.bg-fidelityGreen,'.$c.' button.bg-fidelityGreen,'.$c.' a.bg-fidelity-green,'.$c.' button.bg-fidelity-green,'.$c.' .btn-get-started,'.$c.' a.bg-primary,'.$c.' button.bg-primary{background:linear-gradient(135deg,#E04555 0%,#6F1722 100%)!important;color:#ffffff!important;box-shadow:inset 0 1px 0 rgba(255,255,255,0.16),0 8px 24px rgba(139,30,43,0.28);border:0;}'."\n";
        echo $c.' a.bg-fidelityGreen:hover,'.$c.' button.bg-fidelityGreen:hover,'.$c.' .btn-get-started:hover,'.$c.' a.bg-primary:hover,'.$c.' button.bg-primary:hover{filter:brightness(1.06);}'."\n";
        echo $c.' #main-navigation,'.$c.' #main-navigation.bg-fidelityGreen,'.$c.' .fidelity-header-green{background:var(--brand-button)!important;box-shadow:none;filter:none;}'."\n";
        echo $c.' #main-navigation a,'.$c.' #main-navigation button{color:#ffffff!important;}'."\n";
        // Auth card on dark
        echo $c.' .auth-form-card{background:rgb(22 19 18 / 0.94)!important;border-color:var(--brand-surface-gray)!important;}'."\n";
        echo $c.' .auth-form-card input:not([type=checkbox]):not([type=radio]):not([type=file]),'.$c.' .auth-form-card select,'.$c.' .auth-form-card textarea{background:var(--brand-surface-low)!important;border-color:var(--brand-surface-gray)!important;color:#F5F0EE!important;}'."\n";
        echo $c.' .auth-form-card .auth-form-intro h2,'.$c.' .auth-form-card .auth-otp-title{color:#ffffff!important;}'."\n";
        echo $c.' .auth-form-card .auth-form-intro p,'.$c.' .auth-form-card .auth-register-cta,'.$c.' .auth-form-card .auth-register-cta p,'.$c.' .auth-form-card .auth-otp-text,'.$c.' .auth-form-card .auth-terms-label,'.$c.' .auth-form-card .auth-field-label{color:rgba(255,255,255,0.88)!important;}'."\n";
        echo $c.' .auth-form-card .auth-register-cta a,'.$c.' .auth-form-card .auth-link-accent{color:var(--brand-accent)!important;}'."\n";
        echo $c.' .auth-fidelity-page .auth-hero-title,'.$c.' .auth-fidelity-page .text-on-surface{color:#ffffff!important;}'."\n";
        echo $c.' .auth-fidelity-page .text-on-surface-variant{color:rgba(255,255,255,0.75)!important;}'."\n";
        // Light pockets on marketing
        echo $c.' .brand-light{background:#FAF7F6!important;color:#1C1414!important;}'."\n";
        echo $c.' .brand-light.bg-white,'.$c.' .brand-light .bg-white,'.$c.' .hero-slider .brand-light{background:#ffffff!important;}'."\n";
        echo $c.' .brand-light h1,'.$c.' .brand-light h2,'.$c.' .brand-light h3,'.$c.' .brand-light p,'.$c.' .brand-light li,'.$c.' .brand-light .text-fidelityDark,'.$c.' .brand-light .text-gray-900,'.$c.' .brand-light .text-gray-800,'.$c.' .brand-light .text-gray-700{color:#1C1414!important;}'."\n";
        echo $c.' .brand-light .text-gray-600,'.$c.' .brand-light .text-gray-500{color:#5C4F4C!important;}'."\n";
        echo $c.' .brand-light .text-primary,'.$c.' .brand-light .text-fidelityGreen,'.$c.' .brand-light .material-symbols-outlined{color:#B42336!important;}'."\n";
        echo $c.' .brand-light a.border-2,'.$c.' .brand-light .text-fidelityDark{color:#1C1414!important;border-color:#1C1414!important;}'."\n";
        echo $c.' .brand-light a.bg-fidelityGreen,'.$c.' .brand-light button.bg-fidelityGreen,'.$c.' .brand-light a.bg-primary{color:#ffffff!important;}'."\n";
        echo $c.' .about-hero-contrast .text-primary-container,'.$c.' .about-hero-contrast .text-surface-tint,'.$c.' .about-hero-contrast .text-primary{color:var(--brand-accent)!important;}'."\n";
        echo $c.' .partner-cta-panel{background:linear-gradient(160deg,#E04555 0%,#8B1E2B 48%,#5A141C 100%)!important;color:#ffffff!important;}'."\n";
        echo $c.' .partner-cta-panel h1,'.$c.' .partner-cta-panel h2,'.$c.' .partner-cta-panel h3,'.$c.' .partner-cta-panel p,'.$c.' .partner-cta-panel .text-gray-600,'.$c.' .partner-cta-panel .text-gray-700{color:#ffffff!important;}'."\n";
        echo $c.' .partner-cta-panel a.bg-fidelityGreen,'.$c.' .partner-cta-panel a.bg-primary{background:#ffffff!important;color:#8B1E2B!important;box-shadow:none;}'."\n";
        echo $c.' .partner-cta-panel a.bg-fidelityGreen:hover{background:rgba(255,255,255,0.92)!important;filter:none;}'."\n";
        echo $c.' .investing-plan-card,'.$c.' .investing-plan-card.bg-white{background:linear-gradient(160deg,#E04555 0%,#8B1E2B 48%,#5A141C 100%)!important;color:#ffffff!important;border-color:transparent!important;box-shadow:0 12px 28px rgba(139,30,43,0.28);}'."\n";
        echo $c.' .investing-plan-card h3,'.$c.' .investing-plan-card p,'.$c.' .investing-plan-card span,'.$c.' .investing-plan-card .text-on-surface,'.$c.' .investing-plan-card .text-on-surface-variant,'.$c.' .investing-plan-card .text-fidelity-green,'.$c.' .investing-plan-card .text-fidelityGreen{color:#ffffff!important;}'."\n";
        echo $c.' .investing-plan-card .border-surface-gray{border-color:rgba(255,255,255,0.22)!important;}'."\n";
        echo $c.' .investing-plan-card .bg-red-100,'.$c.' .investing-plan-card .bg-fidelity-green\\/10,'.$c.' .investing-plan-card .bg-institutional-blue\\/10{background:rgba(255,255,255,0.16)!important;}'."\n";
        echo $c.' .investing-plan-card .text-red-700,'.$c.' .investing-plan-card .text-institutional-blue,'.$c.' .investing-plan-card .text-amber-600{color:#ffffff!important;}'."\n";
        echo $c.' .investing-plan-card .material-symbols-outlined{color:#ffffff!important;}'."\n";
        echo $c.' .fidelity-homepage .investing-plan-card a.investing-plan-cta.bg-fidelity-green,'.$c.' .fidelity-subpage .investing-plan-card a.investing-plan-cta.bg-fidelity-green,'.$c.' .investing-plan-card a.investing-plan-cta,'.$c.' .investing-plan-card a.investing-plan-cta.bg-fidelity-green{background:#ffffff!important;background-color:#ffffff!important;background-image:none!important;color:#8B1E2B!important;box-shadow:none!important;border:0!important;}'."\n";
        echo $c.' .fidelity-homepage .investing-plan-card a.investing-plan-cta span,'.$c.' .fidelity-subpage .investing-plan-card a.investing-plan-cta span,'.$c.' .investing-plan-card a.investing-plan-cta span,'.$c.' .investing-plan-card a.investing-plan-cta .material-symbols-outlined,'.$c.' .investing-plan-card a.investing-plan-cta svg{color:#8B1E2B!important;}'."\n";
        echo $c.' .investing-plan-card .w-10.h-10.rounded-full{background:rgba(255,255,255,0.18)!important;color:#ffffff!important;}'."\n";
        echo $c.' .fidelity-homepage .investing-plan-card a.investing-plan-cta:hover,'.$c.' .fidelity-subpage .investing-plan-card a.investing-plan-cta:hover,'.$c.' .investing-plan-card a.investing-plan-cta:hover,'.$c.' .investing-plan-card a.investing-plan-cta.bg-fidelity-green:hover{background:#ffffff!important;background-color:#f7f7f7!important;background-image:none!important;filter:none!important;}'."\n";

        // Homepage rhythm: timeline stays a light pocket; later blocks are their own bands
        echo $c.' .fidelity-homepage #account-selector.brand-light{background:#ffffff!important;}'."\n";
        echo $c.' .fidelity-homepage .brand-light .bg-fidelityLightGreen,'.$c.' .fidelity-homepage .brand-light .bg-fidelity-light-green{background-color:#F8E8EA!important;}'."\n";
        echo $c.' .home-section-partner{background:#0E0C0C!important;}'."\n";
        echo $c.' .home-section-partner > div.bg-white{background:#161312!important;}'."\n";
        echo $c.' .home-section-partner .bg-gray-100{background:#1A1514!important;color:#C4B8B2!important;}'."\n";
        echo $c.' .home-section-partner .text-fidelityGray,'.$c.' .home-section-partner .bg-gray-100 p{color:#C4B8B2!important;}'."\n";
        echo $c.' .fidelity-homepage .home-section-expertise,'.$c.' .fidelity-homepage .home-section-expertise.bg-gray-50{background:#161312!important;}'."\n";
        echo $c.' .fidelity-homepage .home-section-expertise > div > h2{color:#F5F0EE!important;}'."\n";
        echo $c.' .fidelity-homepage .home-section-expertise .bg-white{background:#ffffff!important;color:#1C1414!important;box-shadow:0 12px 32px rgba(0,0,0,0.28);}'."\n";
        echo $c.' .fidelity-homepage .home-section-expertise .bg-white h3,'.$c.' .fidelity-homepage .home-section-expertise .bg-white p{color:#1C1414!important;}'."\n";
        echo $c.' .fidelity-homepage .home-section-expertise .bg-white .text-gray-600,'.$c.' .fidelity-homepage .home-section-expertise .bg-white .text-gray-400{color:#5C4F4C!important;}'."\n";
        echo $c.' .fidelity-homepage .home-section-why,'.$c.' .fidelity-homepage .home-section-why.bg-white{background:linear-gradient(180deg,#1C1214 0%,#0C0909 100%)!important;}'."\n";
        echo $c.' .home-section-why h2,'.$c.' .home-section-why .text-fidelityDark{color:#F5F0EE!important;}'."\n";
        echo $c.' .home-section-why .text-gray-600,'.$c.' .home-section-why .text-gray-700,'.$c.' .home-section-why p{color:#C4B8B2!important;}'."\n";
        echo $c.' .home-section-why .bg-fidelityGreen{background:#E04555!important;}'."\n";

        // —— Dashboards: white canvas, red-gradient sidebar, mixed white / red cards ——
        evergreen_emit_crimson_dashboard_css($c);
    }

    // Black & White: same terminal pattern, black gradient sidebar
    if ($theme === 'mono') {
        $c = 'html[data-brand="mono"]';
        evergreen_emit_dark_dashboard_css($c, [
            'page' => '#0A0A0A',
            'sidebar' => 'linear-gradient(185deg,#2A2A2A 0%,#141414 40%,#050505 100%)',
            'card' => 'rgba(24, 24, 24, 0.78)',
            'card_solid' => '#141414',
            'card_raised' => '#1C1C1C',
            'border' => 'rgba(255,255,255,0.08)',
            'text' => '#F5F5F5',
            'muted' => '#A3A3A3',
            'accent' => '#E5E5E5',
            'input' => '#171717',
            'toggle_on' => '#22C55E',
            'toggle_off' => 'rgba(255,255,255,0.14)',
            'nav_active_bg' => 'rgba(255,255,255,0.06)',
            'positive' => '#4ADE80',
            'negative' => '#F87171',
        ]);
        // Mono marketing CTAs stay black/white (no crimson gradients)
        echo $c.' a.bg-fidelityGreen,'.$c.' button.bg-fidelityGreen,'.$c.' .btn-get-started,'.$c.' a.bg-primary,'.$c.' button.bg-primary{background:linear-gradient(135deg,#404040 0%,#0F0F0F 100%)!important;color:#ffffff!important;}'."\n";
        echo $c.' #main-navigation,'.$c.' .fidelity-header-green{background:#252525!important;}'."\n";
        // About hero sits on a light photo; keep copy readable on the mono marketing canvas
        echo $c.' .about-hero-contrast h1,'.$c.' .about-hero-contrast .text-text-primary,'.$c.' .about-hero-contrast .text-primary-container{color:#111111!important;}'."\n";
        echo $c.' .about-hero-contrast p,'.$c.' .about-hero-contrast .text-text-secondary{color:#2A2A2A!important;}'."\n";
        echo $c.' .about-hero-contrast .text-surface-tint{color:#111111!important;border-color:rgba(17,17,17,0.35)!important;background:rgba(255,255,255,0.55)!important;}'."\n";
        echo $c.' .about-hero-contrast a.border{color:#111111!important;border-color:rgba(17,17,17,0.35)!important;background:rgba(255,255,255,0.72)!important;}'."\n";
    }

    echo '</style>'."\n";
    echo '<script>document.documentElement.setAttribute("data-brand",' . json_encode($theme) . ');</script>'."\n";
}

/**
 * Shared Stockwealth-like dark dashboard chrome for admin + user shells.
 *
 * @param string $c CSS prefix e.g. html[data-brand="crimson"]
 * @param array $t palette keys: page, sidebar, card, card_solid, card_raised, border, text, muted, accent, input, toggle_on, toggle_off, nav_active_bg
 */
function evergreen_emit_dark_dashboard_css(string $c, array $t): void
{
    $d = evergreen_css_scope($c, '.admin-dashboard,.user-dashboard');
    $positive = $t['positive'] ?? '#4ADE80';
    $negative = $t['negative'] ?? '#F87171';
    $hover = 'rgba(255,255,255,0.08)';
    echo $d.'{background:'.$t['page'].'!important;color:'.$t['text'].'!important;color-scheme:dark;'."\n";
    echo '--brand-bg:'.$t['page'].';--brand-surface:'.$t['card_solid'].';--brand-surface-bright:'.$t['card_raised'].';'."\n";
    echo '--brand-surface-lowest:'.$t['card_solid'].';--brand-surface-low:'.$t['card_raised'].';--brand-surface-container:'.$t['card_raised'].';'."\n";
    echo '--brand-surface-high:#2A2A2A;--brand-surface-highest:#333333;--brand-surface-muted:'.$t['card_solid'].';'."\n";
    echo '--brand-surface-gray:'.$t['border'].';--brand-on-surface:'.$t['text'].';--brand-on-surface-variant:'.$t['muted'].';}'."\n";
    echo $c.' #admin-sidebar,'.$c.' #user-sidebar{background:'.$t['sidebar'].'!important;border-color:'.$t['border'].'!important;color:'.$t['text'].'!important;}'."\n";
    echo $c.' #admin-sidebar .text-on-surface-variant,'.$c.' #user-sidebar .text-on-surface-variant{color:'.$t['muted'].'!important;}'."\n";
    echo $c.' #admin-sidebar a,'.$c.' #user-sidebar a{color:'.$t['muted'].'!important;}'."\n";
    echo $c.' #admin-sidebar a:hover,'.$c.' #user-sidebar a:hover{color:'.$t['text'].'!important;background:rgba(255,255,255,0.04)!important;}'."\n";
    echo $c.' #admin-sidebar .material-symbols-outlined,'.$c.' #user-sidebar .material-symbols-outlined{color:inherit!important;}'."\n";
    echo $c.' #admin-sidebar a.text-primary,'.$c.' #user-sidebar a.text-primary,'.$c.' #admin-sidebar a.border-primary,'.$c.' #user-sidebar a.border-primary{color:'.$t['accent'].'!important;background:'.$t['nav_active_bg'].'!important;border-color:'.$t['accent'].'!important;}'."\n";
    echo $c.' #admin-sidebar a.text-primary .material-symbols-outlined,'.$c.' #user-sidebar a.text-primary .material-symbols-outlined{color:'.$t['accent'].'!important;}'."\n";
    echo $c.' #admin-sidebar .text-fidelity-green,'.$c.' #user-sidebar .text-fidelity-green,'.$c.' #admin-sidebar h1,'.$c.' #user-sidebar h1{color:'.$t['accent'].'!important;}'."\n";
    echo $c.' #user-sidebar a.user-sidebar-deposit,'.$c.' #user-sidebar a.bg-fidelity-green{background:#ffffff!important;color:#111111!important;}'."\n";
    echo $c.' #user-sidebar a.user-sidebar-deposit:hover,'.$c.' #user-sidebar a.bg-fidelity-green:hover{background:#f5f5f5!important;color:#111111!important;}'."\n";
    // Elevated cards (not flat black, not white) — Stockwealth glass/panel idea
    echo $d.' .bg-white,'.$d.' .bg-surface-container-lowest,'.$d.' .dark\\:bg-zinc-900,'.$d.' .glass-panel,'.$d.' .glass-card,'.$d.' .bento-card{background:'.$t['card'].'!important;border-color:'.$t['border'].'!important;backdrop-filter:blur(12px);box-shadow:0 4px 30px rgba(0,0,0,0.18);}'."\n";
    echo $d.' .bg-slate-50,'.$d.' .bg-gray-50,'.$d.' .bg-surface-container-low,'.$d.' .bg-surface-container{background:'.$t['card_solid'].'!important;border-color:'.$t['border'].'!important;}'."\n";
    echo $d.' .bg-slate-100,'.$d.' .bg-gray-100,'.$d.' .bg-surface-container-high,'.$d.' .bg-surface-container-highest{background:'.$t['card_raised'].'!important;}'."\n";
    echo $d.' .text-on-surface,'.$d.' .text-slate-900,'.$d.' .text-slate-800,'.$d.' .text-slate-700,'.$d.' .text-gray-900,'.$d.' .text-gray-800,'.$d.' .text-gray-700,'.$d.' h1,'.$d.' h2,'.$d.' h3,'.$d.' .text-fidelityDark{color:'.$t['text'].'!important;}'."\n";
    echo $d.' .text-on-surface-variant,'.$d.' .text-slate-500,'.$d.' .text-slate-400,'.$d.' .text-gray-600,'.$d.' .text-gray-500,'.$d.' .text-fidelityGray{color:'.$t['muted'].'!important;}'."\n";
    echo $d.' .text-primary,'.$d.' .text-fidelity-green,'.$d.' .text-fidelityGreen,'.$d.' .text-primary-container,'.$d.' .text-surface-tint{color:'.$t['accent'].'!important;}'."\n";
    echo $d.' .material-symbols-outlined{color:inherit;}'."\n";
    echo $d.' .text-primary .material-symbols-outlined,'.$d.' .material-symbols-outlined.text-primary,'.$d.' .material-symbols-outlined.text-fidelity-green,'.$d.' .material-symbols-outlined.text-fidelityGreen{color:'.$t['accent'].'!important;}'."\n";
    echo $d.' .border-slate-200,'.$d.' .border-slate-100,'.$d.' .border-surface-gray,'.$d.' .border-gray-200,'.$d.' .border-gray-100,'.$d.' .dark\\:border-zinc-800,'.$d.' .dark\\:border-zinc-700{border-color:'.$t['border'].'!important;}'."\n";
    echo $d.' input:not([type=checkbox]):not([type=radio]):not([type=file]),'.$d.' select,'.$d.' textarea{background:'.$t['input'].'!important;border-color:'.$t['border'].'!important;color:'.$t['text'].'!important;}'."\n";
    echo $d.' input::placeholder,'.$d.' textarea::placeholder{color:'.$t['muted'].'!important;opacity:0.95;}'."\n";
    echo $d.' input.peer:checked + div{background-color:'.$t['toggle_on'].'!important;}'."\n";
    echo $d.' input.peer:not(:checked) + div{background-color:'.$t['toggle_off'].'!important;}'."\n";
    echo $d.' input.peer + div::after{background:#ffffff!important;border-color:#ffffff!important;}'."\n";
    // Top bars / sticky headers inside dash
    echo $d.' header,'.$d.' .user-topbar,'.$d.' .admin-topbar{background:rgba(10,8,8,0.85)!important;border-color:'.$t['border'].'!important;backdrop-filter:blur(10px);}'."\n";

    // Hover must stay dark: Tailwind hover tokens still resolve to the light mono palette
    echo $d.' .hover\\:bg-white:hover,'.$d.' .hover\\:bg-white\\/50:hover,'.$d.' .hover\\:bg-gray-50:hover,'.$d.' .hover\\:bg-slate-50:hover,'.$d.' .hover\\:bg-surface-container-low:hover,'.$d.' .hover\\:bg-surface-container-lowest:hover,'.$d.' .hover\\:bg-surface-container:hover,'.$d.' .hover\\:bg-surface-container-high:hover,'.$d.' .hover\\:bg-surface-container-high\\/50:hover,'.$d.' tr:hover,'.$d.' .live-trade-card:hover{background-color:'.$hover.'!important;}'."\n";
    echo $d.' tr:hover,'.$d.' tr:hover td,'.$d.' tr:hover p,'.$d.' tr:hover span,'.$d.' .live-trade-card:hover,'.$d.' .live-trade-card:hover p,'.$d.' .live-trade-card:hover span{color:'.$t['text'].'!important;}'."\n";
    echo $d.' .analytics-filter-btn:hover,'.$d.' .chart-filter-btn:hover{background:'.$hover.'!important;color:'.$t['text'].'!important;}'."\n";
    echo $d.' .analytics-filter-btn.is-active,'.$d.' .chart-filter-btn.bg-white{background:#2F2F2F!important;color:#ffffff!important;}'."\n";
    echo $d.' .portfolio-tab.is-active{color:#ffffff!important;border-bottom-color:'.$positive.'!important;}'."\n";

    // Small status color on the black canvas
    echo $d.' .text-fidelity-green,'.$d.' .text-fidelityGreen,'.$d.' .text-success,'.$d.' .text-emerald-500,'.$d.' .material-symbols-outlined.text-fidelity-green,'.$d.' tr:hover .text-fidelity-green,'.$d.' .live-trade-card:hover .text-fidelity-green{color:'.$positive.'!important;}'."\n";
    echo $d.' .text-red-500,'.$d.' .text-error,'.$d.' .text-critical,'.$d.' .material-symbols-outlined.text-error,'.$d.' tr:hover .text-red-500,'.$d.' .live-trade-card:hover .text-error,'.$d.' .live-trade-card:hover .text-red-500{color:'.$negative.'!important;}'."\n";
    echo $d.' .bg-fidelity-green\\/10{background:rgba(74,222,128,0.12)!important;}'."\n";
    echo $d.' .dash-card-light-green{background:'.$t['card_solid'].'!important;border-color:'.$t['border'].'!important;}'."\n";
    echo $d.' .dash-card-light-green::before{background:linear-gradient(145deg,rgba(255,255,255,0.05) 0%,rgba(255,255,255,0) 60%)!important;}'."\n";

    // Admin markup still uses light-theme utility classes; keep them readable on the dark canvas
    echo $d.' h4,'.$d.' .text-text-primary,'.$d.' .text-slate-600,'.$d.' .text-slate-800,'.$d.' .text-slate-900:not(.bg-primary):not(.bg-primary-container),'.$d.' .text-zinc-900:not(.bg-primary):not(.bg-primary-container),'.$d.' .dark\\:text-white:not(.bg-primary),'.$d.' .dark\\:text-slate-100:not(.bg-primary){color:'.$t['text'].'!important;}'."\n";
    echo $d.' .text-text-secondary,'.$d.' .text-zinc-400,'.$d.' .text-zinc-500{color:'.$t['muted'].'!important;}'."\n";
    echo $d.' .bg-background-light,'.$d.' .bg-bg-subtle,'.$d.' .dark\\:bg-white\\/5,'.$d.' .dark\\:bg-zinc-800,'.$d.' .dark\\:bg-zinc-800\\/50,'.$d.' .bg-slate-200,'.$d.' .dark\\:bg-zinc-700{background-color:'.$t['card_raised'].'!important;}'."\n";
    echo $d.' .hover\\:bg-slate-100:hover,'.$d.' .hover\\:bg-bg-subtle:hover,'.$d.' .dark\\:hover\\:bg-zinc-800:hover,'.$d.' .dark\\:hover\\:bg-zinc-700:hover,'.$d.' .hover\\:bg-zinc-700:hover{background-color:'.$hover.'!important;}'."\n";
    echo $d.' .bg-primary\\/20,'.$d.' .hover\\:bg-primary\\/30:hover{color:'.$t['text'].'!important;}'."\n";
    echo $d.' .bg-green-100,'.$d.' .bg-emerald-50,'.$d.' .bg-emerald-100{background-color:rgba(74,222,128,0.14)!important;}'."\n";
    echo $d.' .text-green-700,'.$d.' .text-green-600,'.$d.' .text-emerald-700,'.$d.' .text-emerald-600,'.$d.' tr:hover .text-green-700,'.$d.' tr:hover .text-emerald-700{color:'.$positive.'!important;}'."\n";
    echo $d.' .bg-red-100{background-color:rgba(248,113,113,0.14)!important;}'."\n";
    echo $d.' .text-red-700,'.$d.' .text-red-600,'.$d.' tr:hover .text-red-700{color:'.$negative.'!important;}'."\n";
    echo $d.' .bg-yellow-100,'.$d.' .bg-amber-100,'.$d.' .bg-amber-50,'.$d.' .bg-amber-50\\/50,'.$d.' .bg-amber-50\\/80{background-color:rgba(251,191,36,0.16)!important;}'."\n";
    echo $d.' .text-yellow-700,'.$d.' .text-amber-700,'.$d.' .text-amber-800,'.$d.' .dark\\:text-amber-200,'.$d.' .dark\\:text-amber-400{color:#FBBF24!important;}'."\n";
    echo $d.' .border-amber-200,'.$d.' .border-amber-200\\/60,'.$d.' .dark\\:border-amber-800\\/40,'.$d.' .dark\\:border-amber-800\\/50{border-color:rgba(251,191,36,0.35)!important;}'."\n";
    echo $d.' .bg-blue-50,'.$d.' .bg-blue-100{background-color:rgba(255,255,255,0.08)!important;}'."\n";
    echo $d.' .text-blue-600{color:'.$t['accent'].'!important;}'."\n";
    echo $d.' .bg-primary-container\\/40,'.$d.' .group:hover .group-hover\\:bg-primary-container\\/60{background-color:rgba(255,255,255,0.28)!important;}'."\n";
    echo $d.' .pm-tab.active{background:#2F2F2F!important;color:#ffffff!important;box-shadow:none!important;}'."\n";
    echo $d.' .user-ticker-wrap{background:'.$t['card_raised'].'!important;border:1px solid '.$t['border'].'!important;}'."\n";
    echo $d.' .user-ticker-marquee{color:'.$t['text'].'!important;}'."\n";
    echo $d.' #performance-chart svg path[stroke]{stroke:'.$t['accent'].'!important;}'."\n";
    echo $d.' #performance-chart svg stop{stop-color:'.$t['accent'].'!important;}'."\n";
    echo $d.' .pm-tab:not(.active){color:'.$t['muted'].'!important;}'."\n";
    echo $d.' input.peer:checked + label{background-color:'.$t['toggle_on'].'!important;}'."\n";
    echo $d.' input.peer:not(:checked) + label{background-color:'.$t['toggle_off'].'!important;}'."\n";
    echo $d.' input.peer + label::after{background:#ffffff!important;border-color:#ffffff!important;}'."\n";
    echo $d.' .subscribe-plan-btn{background:#ffffff!important;color:#111111!important;}'."\n";
    echo $d.' .subscribe-plan-btn:hover{background:#f5f5f5!important;color:#111111!important;}'."\n";
    echo $d.' .subscribe-plan-btn .material-symbols-outlined{color:#111111!important;}'."\n";
}

/**
 * Crimson dashboards: white page, red-gradient sidebar (white labels, black icons),
 * white cards mixed with red-gradient feature cards.
 */
function evergreen_emit_crimson_dashboard_css(string $c): void
{
    $d = evergreen_css_scope($c, '.admin-dashboard,.user-dashboard');
    $side = $c.' #admin-sidebar,'.$c.' #user-sidebar';
    $grad = 'linear-gradient(135deg,#E04555 0%,#8B1E2B 48%,#5A141C 100%)';

    // Restore a light working canvas so cards can sit as white / red panels
    echo $d.'{'."\n";
    echo '--brand-bg:#ffffff;--brand-surface:#ffffff;--brand-surface-bright:#ffffff;'."\n";
    echo '--brand-surface-lowest:#ffffff;--brand-surface-low:#f7f3f2;--brand-surface-container:#f1eceb;'."\n";
    echo '--brand-surface-high:#e8e0de;--brand-surface-highest:#ddd4d1;--brand-surface-muted:#f7f3f2;'."\n";
    echo '--brand-surface-gray:#e6dcda;--brand-surface-dim:#cfc4c1;'."\n";
    echo '--brand-on-surface:#1C1414;--brand-on-surface-variant:#5C4F4C;--brand-on-background:#1C1414;'."\n";
    echo '--brand-feature:#8B1E2B;--brand-feature-fg:#ffffff;'."\n";
    echo 'background:#ffffff!important;color:#1C1414!important;color-scheme:light;}'."\n";

    echo $side.'{background:'.$grad.'!important;border-color:rgba(255,255,255,0.12)!important;color:#ffffff!important;}'."\n";
    echo $c.' #admin-sidebar h1,'.$c.' #user-sidebar h1,'.$c.' #admin-sidebar .text-fidelity-green,'.$c.' #user-sidebar .text-fidelity-green{color:#ffffff!important;}'."\n";
    echo $c.' #admin-sidebar .text-on-surface-variant,'.$c.' #user-sidebar .text-on-surface-variant{color:rgba(255,255,255,0.78)!important;}'."\n";
    echo $c.' #admin-sidebar a,'.$c.' #user-sidebar a{color:#ffffff!important;}'."\n";
    echo $c.' #admin-sidebar a:hover,'.$c.' #user-sidebar a:hover{color:#ffffff!important;background:rgba(0,0,0,0.16)!important;}'."\n";
    echo $c.' #admin-sidebar .material-symbols-outlined,'.$c.' #user-sidebar .material-symbols-outlined{color:#111111!important;background:#F8D0D4!important;border-radius:8px;padding:4px;box-sizing:content-box;}'."\n";
    echo $c.' #admin-sidebar a.text-primary,'.$c.' #user-sidebar a.text-primary,'.$c.' #admin-sidebar a.border-primary,'.$c.' #user-sidebar a.border-primary{color:#ffffff!important;background:rgba(0,0,0,0.22)!important;border-color:#111111!important;}'."\n";
    echo $c.' #admin-sidebar .uppercase,'.$c.' #user-sidebar .uppercase{color:rgba(255,255,255,0.7)!important;}'."\n";
    echo $c.' #user-sidebar a.bg-fidelity-green{background:#ffffff!important;color:#8B1E2B!important;}'."\n";
    echo $c.' #admin-sidebar [data-logout],'.$c.' #user-sidebar [data-logout]{color:#ffffff!important;}'."\n";
    echo $c.' #admin-sidebar [data-logout] .material-symbols-outlined,'.$c.' #user-sidebar [data-logout] .material-symbols-outlined{color:#111111!important;background:#F8D0D4!important;}'."\n";

    echo $d.' .user-topbar,'.$d.' .admin-topbar,'.$d.' header{background:#ffffff!important;border-color:#e6dcda!important;color:#1C1414!important;}'."\n";
    echo $d.' .glass-panel,'.$d.' .glass-card,'.$d.' .bento-card,'.$d.' .bg-white,'.$d.' .bg-surface-container-lowest{background:#ffffff!important;border-color:#e6dcda!important;color:#1C1414!important;box-shadow:0 8px 24px rgba(28,20,20,0.06);}'."\n";
    echo $d.' .bg-surface-container-low,'.$d.' .bg-surface-container,'.$d.' .bg-gray-50,'.$d.' .bg-slate-50{background:#f7f3f2!important;}'."\n";
    echo $d.' .text-on-surface,'.$d.' .text-text-primary,'.$d.' .text-slate-900,'.$d.' .text-gray-900,'.$d.' h1,'.$d.' h2,'.$d.' h3,'.$d.' h4{color:#1C1414!important;}'."\n";
    echo $d.' .text-on-surface-variant,'.$d.' .text-text-secondary,'.$d.' .text-slate-500,'.$d.' .text-gray-600{color:#5C4F4C!important;}'."\n";
    echo $d.' .text-primary,'.$d.' .text-fidelity-green,'.$d.' .text-primary-container{color:#8B1E2B!important;}'."\n";
    echo $d.' input:not([type=checkbox]):not([type=radio]):not([type=file]),'.$d.' select,'.$d.' textarea{background:#ffffff!important;border-color:#e6dcda!important;color:#1C1414!important;}'."\n";
    echo $d.' .analytics-filter-btn,'.$d.' .chart-filter-btn{color:#5C4F4C!important;}'."\n";
    echo $d.' .analytics-filter-btn.is-active,'.$d.' .chart-filter-btn.bg-white{color:#8B1E2B!important;background:#ffffff!important;}'."\n";

    // Filled CTAs stay readable on the white canvas
    echo $d.' a.bg-fidelity-green,'.$d.' button.bg-fidelity-green,'.$d.' a.bg-fidelityGreen,'.$d.' button.bg-fidelityGreen,'.$d.' a.bg-primary,'.$d.' button.bg-primary,'.$d.' a.bg-institutional-blue,'.$d.' button.bg-institutional-blue{background:'.$grad.'!important;color:#ffffff!important;}'."\n";
    echo $d.' a.bg-fidelity-green .material-symbols-outlined,'.$d.' button.bg-fidelity-green .material-symbols-outlined,'.$d.' a.bg-primary .material-symbols-outlined,'.$d.' button.bg-primary .material-symbols-outlined{color:#ffffff!important;}'."\n";

    // Feature cards: red gradient, white type
    $feat = $d.' .dash-card-accent,'.$d.' .dash-card-balance-hero,'.$d.' .dash-card-balance-green,'.$d.' .dash-card-referral-dark';
    echo $feat.'{background:'.$grad.'!important;border-color:transparent!important;color:#ffffff!important;box-shadow:0 12px 28px rgba(139,30,43,0.28);}'."\n";
    echo $d.' .dash-card-accent h3,'.$d.' .dash-card-accent p,'.$d.' .dash-card-accent .text-on-surface-variant,'.$d.' .dash-card-accent .text-text-primary,'.$d.' .dash-card-accent .text-success,'."\n";
    echo $d.' .dash-card-balance-hero,'.$d.' .dash-card-balance-hero h3,'.$d.' .dash-card-balance-hero p,'.$d.' .dash-card-balance-hero span,'."\n";
    echo $d.' .dash-card-balance-green,'.$d.' .dash-card-balance-green h3,'.$d.' .dash-card-balance-green p,'.$d.' .dash-card-balance-green span,'.$d.' .dash-card-balance-green .dash-card-label,'.$d.' .dash-card-balance-green .dash-card-muted,'.$d.' .dash-card-balance-green .dash-card-value,'."\n";
    echo $d.' .dash-card-referral-dark{color:#ffffff!important;}'."\n";
    echo $d.' .dash-card-accent .material-symbols-outlined,'.$d.' .dash-card-balance-hero .material-symbols-outlined,'.$d.' .dash-card-balance-green .material-symbols-outlined{color:#ffffff!important;}'."\n";
    echo $d.' .dash-card-balance-hero .dash-card-label,'.$d.' .dash-card-balance-hero .dash-card-muted,'.$d.' .dash-card-balance-hero .dash-card-value,'.$d.' .dash-card-balance-hero .dash-card-profit-value{color:#ffffff!important;}'."\n";
    echo $d.' .dash-card-balance-hero .dash-btn-solid,'.$d.' .dash-card-balance-green .dash-btn-solid{background:#ffffff!important;color:#8B1E2B!important;}'."\n";
    echo $d.' .dash-card-balance-hero .dash-btn-outline,'.$d.' .dash-card-balance-green .dash-btn-outline,'.$d.' .dash-card-balance-green #withdraw-btn,'.$d.' .dash-card-balance-green a{border-color:rgba(255,255,255,0.7)!important;color:#ffffff!important;}'."\n";
    echo $d.' .dash-card-balance-green #withdraw-btn,'.$d.' .dash-card-balance-green a[href*="transactions"]{background:rgba(255,255,255,0.12)!important;}'."\n";
    echo $d.' .dash-card-light-green{background:#ffffff!important;border-color:#e6dcda!important;}'."\n";
    echo $d.' .dash-card-light-green::before{background:linear-gradient(145deg,rgba(224,69,85,0.10) 0%,rgba(255,255,255,0.9) 55%,rgba(139,30,43,0.08) 100%)!important;}'."\n";
    echo $d.' .dash-card-light-green h3,'.$d.' .dash-card-light-green .text-on-surface,'.$d.' .dash-card-light-green .text-2xl{color:#1C1414!important;}'."\n";
    echo $d.' .dash-card-capital,'.$d.' .dash-card-capital.dash-card-light-green,'.$d.' .dash-card-capital.bento-card{background:linear-gradient(160deg,#3F3F3F 0%,#2C2C2C 50%,#1A1A1A 100%)!important;border-color:transparent!important;color:#ffffff!important;box-shadow:0 12px 28px rgba(0,0,0,0.22);}'."\n";
    echo $d.' .dash-card-capital::before{background:linear-gradient(145deg,rgba(255,255,255,0.10) 0%,rgba(255,255,255,0) 55%,rgba(0,0,0,0.12) 100%)!important;}'."\n";
    echo $d.' .dash-card-capital h3,'.$d.' .dash-card-capital p,'.$d.' .dash-card-capital span,'.$d.' .dash-card-capital a,'.$d.' .dash-card-capital .text-on-surface,'.$d.' .dash-card-capital .text-fidelity-green,'.$d.' .dash-card-capital .material-symbols-outlined{color:#ffffff!important;}'."\n";
    echo $d.' .dash-card-capital .text-on-surface-variant{color:rgba(255,255,255,0.78)!important;}'."\n";
    echo $d.' .dash-card-capital .border-surface-gray{border-color:rgba(255,255,255,0.22)!important;}'."\n";
}

/**
 * Tailwind CDN color entries that support opacity modifiers (bg-primary/10, etc.).
 */
function evergreen_tailwind_brand_color_entries(): array
{
    return [
        'fidelityGreen' => "rgb(var(--brand-button-rgb) / <alpha-value>)",
        'fidelityGreenHover' => "rgb(var(--brand-button-hover-rgb) / <alpha-value>)",
        'fidelityLightGreen' => 'var(--brand-light-tint)',
        'fidelity-green' => "rgb(var(--brand-button-rgb) / <alpha-value>)",
        'primary' => "rgb(var(--brand-primary-rgb) / <alpha-value>)",
        'primary-container' => "rgb(var(--brand-button-rgb) / <alpha-value>)",
        'on-primary' => 'var(--brand-on-primary)',
        'on-primary-container' => 'var(--brand-on-primary-container)',
        'success' => "rgb(var(--brand-success-rgb) / <alpha-value>)",
        'institutional-blue' => "rgb(var(--brand-institutional-rgb) / <alpha-value>)",
        'surface-tint' => "rgb(var(--brand-button-rgb) / <alpha-value>)",
        'background' => 'var(--brand-bg)',
        'surface' => 'var(--brand-surface)',
        'surface-bright' => 'var(--brand-surface-bright)',
        'surface-container-lowest' => 'var(--brand-surface-lowest)',
        'surface-container-low' => 'var(--brand-surface-low)',
        'surface-container' => 'var(--brand-surface-container)',
        'surface-container-high' => 'var(--brand-surface-high)',
        'surface-container-highest' => 'var(--brand-surface-highest)',
        'surface-variant' => 'var(--brand-surface-highest)',
        'surface-gray' => 'var(--brand-surface-gray)',
        'surface-dim' => 'var(--brand-surface-dim)',
        'on-surface' => 'var(--brand-on-surface)',
        'on-surface-variant' => 'var(--brand-on-surface-variant)',
        'on-background' => 'var(--brand-on-background)',
        'secondary' => 'var(--brand-secondary)',
        'outline' => 'var(--brand-outline)',
        'outline-variant' => 'var(--brand-outline-variant)',
        'primary-fixed' => 'var(--brand-primary-fixed)',
        'primary-fixed-dim' => 'var(--brand-primary-fixed-dim)',
        'on-primary-fixed' => 'var(--brand-on-primary-fixed)',
        'on-primary-fixed-variant' => 'var(--brand-on-primary-fixed-variant)',
        'inverse-primary' => 'var(--brand-inverse-primary)',
        'brand-feature' => 'var(--brand-feature)',
        'brand-feature-fg' => 'var(--brand-feature-fg)',
        'border-low' => 'var(--brand-surface-gray)',
        'text-primary' => 'var(--brand-on-surface)',
        'bg-subtle' => 'var(--brand-surface-muted)',
    ];
}

} // end function_exists guard
