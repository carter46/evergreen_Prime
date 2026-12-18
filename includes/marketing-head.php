<?php
/**
 * Shared marketing page head assets (fonts, Tailwind config, base styles).
 * Include inside <head> on marketing pages.
 */
$pageTitle = $pageTitle ?? get_site_name();
?>
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<?php output_favicon_tags(); ?>
<?php output_site_brand_meta_tags(); ?>
<?php output_brand_theme_css(); ?>
<?php require_once __DIR__ . '/pwa-head.php'; ?>
<?php if (!defined('BB_TV_MINI_CHART_SCRIPT')) { define('BB_TV_MINI_CHART_SCRIPT', true); ?>
<script type="module" src="https://widgets.tradingview-widget.com/w/en/tv-mini-chart.js"></script>
<?php } ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
<?php require_once __DIR__ . '/icons-assets.php'; ?>
<script id="tailwind-config">
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        fidelityGreen: 'rgb(var(--brand-button-rgb) / <alpha-value>)',
        fidelityGreenHover: 'rgb(var(--brand-button-hover-rgb) / <alpha-value>)',
        fidelityLightGreen: 'var(--brand-light-tint)',
        fidelityGray: '#666666',
        fidelityDark: '#333333',
        'fidelity-green': 'rgb(var(--brand-button-rgb) / <alpha-value>)',

        'on-tertiary-fixed': '#3d0023',
        'on-primary': 'var(--brand-on-primary)',
        'on-primary-container': 'var(--brand-on-primary-container)',
        'on-secondary-fixed': '#001e2f',
        'on-primary-fixed': 'var(--brand-on-primary-fixed)',
        'inverse-primary': 'var(--brand-inverse-primary)',
        'surface-container-highest': 'var(--brand-surface-highest)',
        'background': 'var(--brand-bg)',
        'primary-fixed-dim': 'var(--brand-primary-fixed-dim)',
        'institutional-blue': 'rgb(var(--brand-institutional-rgb) / <alpha-value>)',
        'primary-fixed': 'var(--brand-primary-fixed)',
        'surface-bright': 'var(--brand-surface-bright)',
        'inverse-surface': '#2d3135',
        'error': 'var(--brand-error)',
        'on-background': 'var(--brand-on-background)',
        'surface-container-high': 'var(--brand-surface-high)',
        'surface': 'var(--brand-surface)',
        'on-tertiary-container': '#ffe2eb',
        'on-tertiary-fixed-variant': '#7e2253',
        'tertiary-fixed': '#ffd8e6',
        'surface-container-low': 'var(--brand-surface-low)',
        'outline-variant': 'var(--brand-outline-variant)',
        'inverse-on-surface': '#eef1f7',
        'surface-variant': 'var(--brand-surface-highest)',
        'surface-container-lowest': 'var(--brand-surface-lowest)',
        'outline': 'var(--brand-outline)',
        'on-secondary-container': 'var(--brand-on-surface-variant)',
        'deep-onyx': '#000000',
        'primary': 'rgb(var(--brand-primary-rgb) / <alpha-value>)',
        'secondary-fixed-dim': '#8cceff',
        'on-surface': 'var(--brand-on-surface)',
        'tertiary-container': '#a94576',
        'tertiary-fixed-dim': '#ffb0d0',
        'secondary-fixed': '#cae6ff',
        'tertiary': '#8b2d5d',
        'primary-container': 'rgb(var(--brand-button-rgb) / <alpha-value>)',
        'surface-tint': 'rgb(var(--brand-button-rgb) / <alpha-value>)',
        'surface-gray': 'var(--brand-surface-gray)',
        'on-secondary-fixed-variant': '#004b6f',
        'surface-dim': 'var(--brand-surface-dim)',
        'error-container': 'var(--brand-error-container)',
        'secondary-container': '#70c4fe',
        'on-error': 'var(--brand-on-error)',
        'on-primary-fixed-variant': 'var(--brand-on-primary-fixed-variant)',
        'surface-container': 'var(--brand-surface-container)',
        'on-secondary': '#ffffff',
        'on-surface-variant': 'var(--brand-on-surface-variant)',
        'secondary': 'var(--brand-secondary)',
        'on-error-container': 'var(--brand-on-error-container)',
        'on-tertiary': '#ffffff',
        'border-low': 'var(--brand-surface-gray)',
        'text-primary': 'var(--brand-on-surface)',
        'text-secondary': '#6b7280',
        'text-text-primary': 'var(--brand-on-surface)',
        'text-text-secondary': '#6b7280',
        'bg-subtle': 'var(--brand-surface-muted)',
        'success': 'rgb(var(--brand-success-rgb) / <alpha-value>)',
        'brand-feature': 'var(--brand-feature)',
        'brand-feature-fg': 'var(--brand-feature-fg)'
      },
      borderRadius: {
        DEFAULT: '0.125rem',
        lg: '0.25rem',
        xl: '0.5rem',
        full: '0.75rem'
      },
      spacing: {
        xs: '8px',
        md: '24px',
        'margin-mobile': '16px',
        xl: '64px',
        sm: '16px',
        'margin-desktop': '48px',
        base: '4px',
        lg: '40px',
        gutter: '24px',
        'container-max': '1440px',
        'section-padding': '96px',
        unit: '4px'
      },
      fontFamily: {
        sans: ['Helvetica', 'Arial', 'sans-serif'],
        serif: ['Georgia', 'serif'],
        'display-lg': ['Hanken Grotesk'],
        'headline-lg-mobile': ['Hanken Grotesk'],
        'label-md': ['Inter'],
        'headline-md': ['Hanken Grotesk'],
        'body-md': ['Inter'],
        'headline-lg': ['Hanken Grotesk'],
        'body-sm': ['Inter'],
        'body-lg': ['Inter'],
        'display': ['Hanken Grotesk', 'sans-serif'],
        'label-sm': ['Inter', 'sans-serif'],
        'label-xs': ['Inter', 'sans-serif']
      },
      fontSize: {
        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.02em', fontWeight: '700' }],
        'headline-lg-mobile': ['28px', { lineHeight: '36px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.05em', fontWeight: '600' }],
        'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
        'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
        'headline-lg': ['32px', { lineHeight: '40px', fontWeight: '600' }],
        'body-sm': ['14px', { lineHeight: '20px', fontWeight: '400' }],
        'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
        'display': ['64px', { lineHeight: '1.1', letterSpacing: '-0.04em', fontWeight: '800' }],
        'label-sm': ['14px', { lineHeight: '1', letterSpacing: '0.05em', fontWeight: '700' }],
        'label-xs': ['12px', { lineHeight: '1', letterSpacing: '0.1em', fontWeight: '800' }]
      }
    }
  }
}
</script>
<style data-purpose="custom-typography">
@font-face {
  font-family: 'Site Sans';
  src: local('Arial');
}
.fidelity-homepage h1,
.fidelity-homepage h2,
.fidelity-homepage h3 {
  font-family: 'Georgia', serif;
  color: #333;
}
.fidelity-subpage h1,
.fidelity-subpage h2,
.fidelity-subpage h3,
.fidelity-subpage h4 {
  font-family: inherit;
  color: inherit;
}
body.marketing-page {
  background-color: var(--brand-surface-lowest, #ffffff);
  color: #333333;
  -webkit-font-smoothing: antialiased;
}
.border-border-low {
  border-color: var(--brand-surface-gray, #e5e7eb);
}
.pulse-live {
  box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
  animation: pulse-red 2s infinite;
}
@keyframes pulse-red {
  0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
  70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
  100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
}
.text-glow {
  text-shadow: none;
}
.market-ticker-scroll {
  animation: ticker 30s linear infinite;
}
@keyframes ticker {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
.fidelity-nav-text {
  font-size: 0.85rem;
  font-weight: 500;
}
/* overflow-x: hidden on body breaks position:sticky */
body.overflow-x-hidden {
  overflow-x: clip !important;
}
.bento-grid {
  display: grid;
  grid-template-columns: repeat(12, 1fr);
  gap: 24px;
}
.glass-card {
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(12px);
  border: 1px solid var(--brand-surface-gray, #E9E9E9);
}
.hover-lift {
  transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
}
.hover-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}
.bento-card {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border: 1px solid #E9E9E9;
}
.bento-card:hover {
  box-shadow: 0 4px 20px rgba(0,0,0,0.05);
  transform: translateY(-2px);
}
.card-shadow {
  border: 1px solid #E9E9E9;
  transition: all 0.3s ease;
}
.card-shadow:hover {
  box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}
.max-content {
  max-width: 1152px;
  margin-left: auto;
  margin-right: auto;
}
#bb-global-loader,
#bb-global-loader-style {
  display: none !important;
  visibility: hidden !important;
  pointer-events: none !important;
}
</style>
<script>
(function () {
  function stripLoader() {
    var el = document.getElementById('bb-global-loader');
    var style = document.getElementById('bb-global-loader-style');
    if (el) el.remove();
    if (style) style.remove();
  }
  stripLoader();
  document.addEventListener('DOMContentLoaded', stripLoader);
  if (typeof MutationObserver !== 'undefined' && document.documentElement) {
    new MutationObserver(stripLoader).observe(document.documentElement, { childList: true, subtree: true });
  }
})();
</script>
