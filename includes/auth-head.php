<?php
/**
 * Shared head assets for auth pages (login, register, forgot/reset password).
 * Set $pageTitle before including.
 */
$pageTitle = $pageTitle ?? get_site_name();
?>
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<?php output_favicon_tags(); ?>
<?php output_site_brand_meta_tags(); ?>
<?php if (function_exists('output_brand_theme_css')) { output_brand_theme_css(); } ?>
<?php require_once __DIR__ . '/pwa-head.php'; ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<?php require_once __DIR__ . '/icons-assets.php'; ?>
<script id="tailwind-config">
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "primary": "rgb(var(--brand-primary-rgb) / <alpha-value>)",
        "surface-container-low": "#191c1f",
        "inverse-primary": "var(--brand-inverse-primary)",
        "surface-dim": "#111417",
        "surface-container-lowest": "#0b0e11",
        "on-secondary-container": "#b1b5bd",
        "surface-bright": "#37393d",
        "surface-container-high": "#272a2e",
        "on-tertiary": "#003544",
        "outline": "var(--brand-outline)",
        "surface-variant": "#323538",
        "on-background": "#e1e2e7",
        "on-surface": "#e1e2e7",
        "primary-container": "rgb(var(--brand-button-rgb) / <alpha-value>)",
        "text-secondary": "#A0A7B4",
        "on-primary": "var(--brand-on-primary)",
        "border-low": "rgba(255, 255, 255, 0.08)",
        "background": "#111417",
        "on-primary-fixed": "var(--brand-on-primary-fixed)",
        "primary-fixed-dim": "var(--brand-primary-fixed-dim)",
        "on-surface-variant": "#d4c4b0",
        "on-secondary-fixed-variant": "#42474e",
        "bg-subtle": "#161B22",
        "success": "rgb(var(--brand-success-rgb) / <alpha-value>)",
        "outline-variant": "var(--brand-outline-variant)",
        "text-primary": "#FFFFFF",
        "surface": "#111417",
        "on-primary-container": "var(--brand-on-primary-container)",
        "surface-container": "#1d2023",
        "tertiary-container": "#75dafe",
        "critical": "#EF454A",
        "fidelity-green": "rgb(var(--brand-button-rgb) / <alpha-value>)"
      },
      borderRadius: {
        "DEFAULT": "0.125rem",
        "lg": "0.25rem",
        "xl": "0.5rem",
        "full": "0.75rem"
      },
      spacing: {
        "container-max": "1440px",
        "section-padding": "96px",
        "margin-desktop": "32px",
        "margin-mobile": "16px",
        "gutter": "16px"
      },
      fontFamily: {
        "label-sm": ["Inter", "sans-serif"],
        "body-lg": ["Inter", "sans-serif"],
        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
        "body-md": ["Inter", "sans-serif"],
        "label-xs": ["Inter", "sans-serif"],
        "display": ["Plus Jakarta Sans", "sans-serif"]
      },
      fontSize: {
        "label-sm": ["14px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "700"}],
        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
        "headline-lg": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
        "label-xs": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "800"}],
        "display": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.04em", "fontWeight": "800"}]
      }
    }
  }
}
</script>
<style>
body.auth-page {
  background-color: #0b0e11;
  color: #e1e2e7;
  -webkit-font-smoothing: antialiased;
}
html.auth-fit-screen,
body.auth-fit-screen {
  height: 100%;
  overflow: hidden;
}
body.auth-fit-screen {
  height: 100dvh;
}
.auth-shell {
  height: 100%;
  min-height: 0;
}
body.auth-fit-screen .auth-shell {
  height: 100dvh;
  overflow: hidden;
}
body.auth-fit-screen .auth-main {
  flex: 1 1 auto;
  min-height: 0;
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}
@media (min-width: 768px) {
  body.auth-fit-screen .auth-main {
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }
}
.auth-glass-card {
  background: rgba(30, 35, 41, 0.85);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.08);
}
.auth-glass-panel {
  background: rgba(22, 27, 34, 0.75);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.08);
}
.auth-field {
  position: relative;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  background: #ffffff;
  border: 1px solid rgba(0, 0, 0, 0.1);
  border-radius: 0.5rem;
  padding: 0.7rem 1rem;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.auth-field:focus-within {
  border-color: var(--brand-button);
  box-shadow: 0 0 0 2px rgb(var(--brand-button-rgb) / 0.25);
}
.auth-field-icon {
  flex-shrink: 0;
  color: #6b7280;
  font-size: 20px;
  line-height: 1;
  pointer-events: none;
}
.auth-field input {
  flex: 1 1 auto;
  min-width: 0;
  width: 100%;
  background: transparent;
  border: none;
  padding: 0;
  margin: 0;
  color: #111417;
  font-size: 1rem;
  line-height: 1.5;
  outline: none;
  box-shadow: none;
}
.auth-field input::placeholder {
  color: #9ca3af;
}
.auth-field [data-password-toggle] {
  flex-shrink: 0;
  color: #6b7280;
  padding: 0.125rem;
  margin-left: 0.25rem;
}
.auth-field [data-password-toggle]:hover {
  color: var(--brand-button);
}
@keyframes auth-glow {
  0%, 100% { opacity: 0.5; }
  50% { opacity: 0.85; }
}
.auth-glow { animation: auth-glow 4s ease-in-out infinite; }
</style>
