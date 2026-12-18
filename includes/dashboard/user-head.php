<?php
/**
 * Shared <head> for user dashboard pages. Set $pageTitle before including layout-start.
 */
$pageTitle = $pageTitle ?? (get_site_name() . ' | Dashboard');
?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<?php if (function_exists('output_favicon_tags')) { output_favicon_tags(); } ?>
<?php if (function_exists('output_brand_theme_css')) { output_brand_theme_css(); } ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@300;400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<?php require_once __DIR__ . '/../icons-assets.php'; ?>
<script id="tailwind-config">
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "surface-container": "var(--brand-surface-container)",
        "tertiary-fixed-dim": "#ffb0d0",
        "tertiary-container": "#a94576",
        "outline-variant": "var(--brand-outline-variant)",
        "deep-onyx": "#000000",
        "surface-container-high": "var(--brand-surface-high)",
        "background": "var(--brand-bg)",
        "surface-container-highest": "var(--brand-surface-highest)",
        "tertiary-fixed": "#ffd8e6",
        "on-surface-variant": "var(--brand-on-surface-variant)",
        "surface-container-low": "var(--brand-surface-low)",
        "on-tertiary": "#ffffff",
        "secondary-fixed": "#cae6ff",
        "secondary-container": "#70c4fe",
        "surface-variant": "var(--brand-surface-highest)",
        "secondary": "var(--brand-secondary)",
        "surface-tint": "rgb(var(--brand-button-rgb) / <alpha-value>)",
        "inverse-on-surface": "#eef1f7",
        "outline": "var(--brand-outline)",
        "on-error": "var(--brand-on-error)",
        "inverse-primary": "var(--brand-inverse-primary)",
        "primary": "rgb(var(--brand-primary-rgb) / <alpha-value>)",
        "on-surface": "var(--brand-on-surface)",
        "on-secondary-fixed-variant": "#004b6f",
        "primary-container": "rgb(var(--brand-button-rgb) / <alpha-value>)",
        "on-primary": "var(--brand-on-primary)",
        "surface": "var(--brand-surface)",
        "institutional-blue": "rgb(var(--brand-institutional-rgb) / <alpha-value>)",
        "on-background": "var(--brand-on-background)",
        "surface-container-lowest": "var(--brand-surface-lowest)",
        "on-secondary-container": "var(--brand-on-surface-variant)",
        "inverse-surface": "#2d3135",
        "fidelity-green": "rgb(var(--brand-button-rgb) / <alpha-value>)",
        "surface-gray": "var(--brand-surface-gray)",
        "on-tertiary-fixed": "#3d0023",
        "on-tertiary-container": "#ffe2eb",
        "on-primary-fixed-variant": "var(--brand-on-primary-fixed-variant)",
        "on-error-container": "var(--brand-on-error-container)",
        "surface-dim": "var(--brand-surface-dim)",
        "error": "var(--brand-error)",
        "surface-bright": "var(--brand-surface-bright)",
        "primary-fixed": "var(--brand-primary-fixed)",
        "on-primary-container": "var(--brand-on-primary-container)",
        "tertiary": "#8b2d5d",
        "primary-fixed-dim": "var(--brand-primary-fixed-dim)",
        "on-secondary-fixed": "#001e2f",
        "on-primary-fixed": "var(--brand-on-primary-fixed)",
        "on-tertiary-fixed-variant": "#7e2253",
        "on-secondary": "#ffffff",
        "error-container": "var(--brand-error-container)",
        "secondary-fixed-dim": "#8cceff",
        "text-primary": "var(--brand-on-surface)",
        "text-secondary": "var(--brand-on-surface-variant)",
        "success": "rgb(var(--brand-success-rgb) / <alpha-value>)",
        "critical": "var(--brand-error)",
        "border-low": "var(--brand-surface-gray)",
        "brand-feature": "var(--brand-feature)",
        "brand-feature-fg": "var(--brand-feature-fg)"
      },
      borderRadius: { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" },
      spacing: {
        "gutter": "24px",
        "lg": "40px",
        "md": "24px",
        "margin-mobile": "16px",
        "xl": "64px",
        "xs": "8px",
        "margin-desktop": "48px",
        "sm": "16px",
        "base": "4px",
        "container-max": "1152px"
      },
      fontFamily: {
        "headline-lg-mobile": ["Hanken Grotesk", "sans-serif"],
        "display-lg": ["Hanken Grotesk", "sans-serif"],
        "body-lg": ["Inter", "sans-serif"],
        "headline-lg": ["Hanken Grotesk", "sans-serif"],
        "body-sm": ["Inter", "sans-serif"],
        "label-md": ["Inter", "sans-serif"],
        "body-md": ["Inter", "sans-serif"],
        "headline-md": ["Hanken Grotesk", "sans-serif"],
        "label-xs": ["Inter", "sans-serif"],
        "label-sm": ["Inter", "sans-serif"],
        "data-mono": ["Inter", "sans-serif"],
        "display": ["Hanken Grotesk", "sans-serif"]
      },
      fontSize: {
        "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "600"}],
        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
        "label-xs": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
        "label-sm": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "600"}],
        "data-mono": ["16px", {"lineHeight": "1", "letterSpacing": "-0.02em", "fontWeight": "500"}],
        "display": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}]
      }
    }
  }
};
</script>
<style>
body.user-dashboard {
  background-color: var(--brand-bg);
  color: var(--brand-on-surface);
  font-family: 'Inter', sans-serif;
  overflow-x: hidden;
}
.user-dashboard .bg-primary.text-black,
.user-dashboard .bg-primary.text-on-primary,
.user-dashboard button.bg-primary {
  color: var(--brand-on-primary) !important;
}
.user-dashboard .bg-primary {
  background-color: var(--brand-button);
}
.font-hanken, .font-headline { font-family: 'Hanken Grotesk', sans-serif; }
.glass-panel, .bento-card {
  background: var(--brand-surface-lowest, #ffffff);
  border: 1px solid var(--brand-surface-gray, #E9E9E9);
  border-radius: 4px;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.glass-panel:hover, .bento-card:hover {
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}
.balance-gradient-card {
  background: linear-gradient(135deg, var(--brand-surface-lowest) 0%, var(--brand-surface-low) 100%);
  border: 1px solid var(--brand-surface-gray, #E9E9E9);
}
.active-glow:hover { box-shadow: 0 0 15px rgb(var(--brand-primary-rgb) / 0.2); }
.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
.chart-gradient, .trading-graph-bg {
  background: linear-gradient(180deg, rgb(var(--brand-button-rgb) / 0.12) 0%, rgb(var(--brand-button-rgb) / 0) 100%);
}
.scanning-animation {
  background: linear-gradient(90deg, transparent 0%, rgb(var(--brand-button-rgb) / 0.15) 50%, transparent 100%);
  background-size: 200% 100%;
  animation: dash-scan 2s infinite linear;
}
@keyframes dash-scan {
  from { background-position: 200% 0; }
  to { background-position: -200% 0; }
}
.dash-scrollbar::-webkit-scrollbar { width: 4px; }
.dash-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
.dash-scrollbar::-webkit-scrollbar-thumb { background: #E9E9E9; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #E9E9E9; border-radius: 10px; }
.user-dash-main {
  padding-top: calc(4rem + env(safe-area-inset-top, 0px)) !important;
  box-sizing: border-box;
}
.dash-card-balance-hero {
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 48%, #2d2d2d 100%);
  border-color: rgba(255, 255, 255, 0.08);
  color: #fff;
}
.dash-card-balance-hero::after {
  content: '';
  position: absolute;
  inset: 0;
  background: url('/uploads/images/pngwing.com.png') center right / cover no-repeat;
  opacity: 0.14;
  pointer-events: none;
}
.dash-card-balance-hero > * {
  position: relative;
  z-index: 1;
}
.dash-card-balance-hero .dash-card-label,
.dash-card-balance-hero .dash-card-muted { color: rgba(255, 255, 255, 0.72) !important; }
.dash-card-balance-hero .dash-card-value { color: #fff !important; }
.dash-card-balance-hero .dash-card-profit-value { color: #9ee08a !important; }
.dash-card-balance-hero .dash-card-divider { border-color: rgba(255, 255, 255, 0.18); }
.dash-card-balance-hero .dash-btn-outline {
  border-color: rgba(255, 255, 255, 0.45);
  color: #fff;
}
.dash-card-balance-hero .dash-btn-outline:hover { background: rgba(255, 255, 255, 0.12); }
.dash-card-balance-hero .dash-btn-solid {
  background: rgba(255, 255, 255, 0.95);
  color: var(--brand-primary);
}
.dash-card-balance-green {
  background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-button) 50%, var(--brand-button) 100%);
  border-color: rgba(255, 255, 255, 0.12);
  color: #fff;
}
.dash-card-balance-green .dash-card-label,
.dash-card-balance-green .dash-card-muted { color: rgba(255, 255, 255, 0.78) !important; }
.dash-card-balance-green .dash-card-value { color: #fff !important; }
.dash-card-balance-green .dash-btn-outline {
  border-color: rgba(255, 255, 255, 0.45);
  color: #fff;
}
.dash-card-balance-green .dash-btn-outline:hover { background: rgba(255, 255, 255, 0.12); }
.dash-card-balance-green .dash-btn-solid {
  background: rgba(255, 255, 255, 0.95);
  color: var(--brand-primary);
}
.dash-card-referral-dark {
  background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 48%, #2d2d2d 100%);
  border-color: rgba(255, 255, 255, 0.08);
  color: #fff;
}
.dash-card-referral-dark .dash-card-label,
.dash-card-referral-dark .dash-card-muted { color: rgba(255, 255, 255, 0.72) !important; }
.dash-card-referral-dark .dash-card-value { color: #fff !important; }
.dash-card-referral-dark .dash-card-link { color: rgba(255, 255, 255, 0.9) !important; }
.dash-card-referral-dark .dash-card-accent { color: #7dd87a !important; }
.dash-card-light-green {
  position: relative;
  overflow: hidden;
  background: rgba(255, 255, 255, 0.68);
  border-color: rgb(var(--brand-button-rgb) / 0.28);
}
.dash-card-light-green::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(145deg, rgb(var(--brand-button-rgb) / 0.16) 0%, rgba(214, 232, 207, 0.45) 38%, rgb(var(--brand-button-rgb) / 0.12) 100%);
  pointer-events: none;
}
.dash-card-light-green > * {
  position: relative;
  z-index: 1;
}
.dash-card-capital {
  background: linear-gradient(160deg, #3F3F3F 0%, #2C2C2C 50%, #1A1A1A 100%);
  border-color: transparent;
  color: #fff;
}
.dash-card-capital::before {
  background: linear-gradient(145deg, rgba(255, 255, 255, 0.10) 0%, rgba(255, 255, 255, 0) 55%, rgba(0, 0, 0, 0.12) 100%);
}
.dash-card-capital,
.dash-card-capital h3,
.dash-card-capital p,
.dash-card-capital span,
.dash-card-capital a,
.dash-card-capital .text-on-surface,
.dash-card-capital .text-on-surface-variant,
.dash-card-capital .text-fidelity-green,
.dash-card-capital .material-symbols-outlined {
  color: #ffffff !important;
}
.dash-card-capital .text-on-surface-variant {
  color: rgba(255, 255, 255, 0.78) !important;
}
.dash-card-capital .border-surface-gray {
  border-color: rgba(255, 255, 255, 0.22) !important;
}
.dash-insight-tile {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 0.75rem;
}
@media (min-width: 640px) {
  .dash-insight-tile {
    flex-direction: row;
    align-items: center;
    text-align: left;
  }
}
.user-social-proof {
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  width: min(calc(100vw - 7.5rem), 16rem);
  display: flex;
  justify-content: center;
  z-index: 5;
  pointer-events: none;
}
@media (min-width: 1024px) {
  .user-social-proof { display: none; }
}
.user-social-proof-toast {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  background: #ebeef4;
  border-radius: 9999px;
  padding: 0.28rem 0.7rem;
  max-width: 100%;
  transition: opacity 0.5s ease;
  opacity: 0;
}
.user-social-proof-toast.is-visible { opacity: 1 !important; }
.user-social-proof-dot {
  flex-shrink: 0;
  width: 0.5rem;
  height: 0.5rem;
  border-radius: 9999px;
  background: var(--brand-button);
  animation: user-social-pulse 1.8s ease-in-out infinite;
}
.user-social-proof-text {
  font-size: 10px;
  line-height: 14px;
  font-weight: 600;
  letter-spacing: 0.03em;
  color: #41493c;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.user-social-proof-amount { color: var(--brand-button); font-weight: 700; }
.dash-greeting {
  font-size: 1.375rem;
  line-height: 1.75rem;
}
@media (min-width: 640px) {
  .dash-greeting {
    font-size: 32px;
    line-height: 40px;
  }
}
.user-dash-content {
  max-width: 1152px;
  margin-left: auto;
  margin-right: auto;
  width: 100%;
}
.user-topbar {
  padding-top: env(safe-area-inset-top, 0px);
  min-height: calc(4rem + env(safe-area-inset-top, 0px));
  height: calc(4rem + env(safe-area-inset-top, 0px));
  position: fixed;
}
.user-ticker-wrap {
  background: #ebeef4;
  border-radius: 9999px;
  padding: 0.25rem 0.75rem;
  display: none;
  align-items: center;
  gap: 0.5rem;
  width: auto;
  max-width: min(22rem, calc(100vw - 20rem));
  overflow: hidden;
  margin-right: auto;
}
@media (min-width: 1024px) {
  .user-ticker-wrap { display: flex; }
}
.user-ticker-center {
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 0;
  height: 100%;
  position: relative;
}
@media (min-width: 1024px) {
  .user-ticker-center { justify-content: flex-start; }
}
.user-ticker-dot {
  flex-shrink: 0;
  width: 0.5rem;
  height: 0.5rem;
  border-radius: 9999px;
  background: var(--brand-button);
  animation: user-social-pulse 1.8s ease-in-out infinite;
}
.user-ticker-marquee {
  font-size: 11px;
  line-height: 15px;
  font-weight: 600;
  letter-spacing: 0.04em;
  color: #41493c;
  white-space: nowrap;
  overflow: hidden;
  flex: 1;
  min-width: 0;
  max-width: 18rem;
}
@keyframes user-social-pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.55; transform: scale(0.85); }
}
.bento-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 24px;
}
.asset-card {
  transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s ease;
}
.asset-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}
</style>
<?php if (!empty($pageExtraStyles)) { echo $pageExtraStyles; } ?>
