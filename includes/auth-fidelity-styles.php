<style>
.fidelity-input-focus:focus,
.input-focus-ring:focus {
  outline: none;
  border-color: var(--brand-button);
  box-shadow: 0 0 0 1px rgb(var(--brand-button-rgb) / 0.35);
}
.auth-fidelity-page {
  background: linear-gradient(165deg, var(--brand-light-tint) 0%, var(--brand-bg) 42%, var(--brand-light-tint) 100%);
  font-family: 'Inter', sans-serif;
}
.auth-hero-title {
  font-size: 1.375rem;
  line-height: 1.3;
  font-weight: 700;
  letter-spacing: -0.02em;
}
@media (min-width: 640px) {
  .auth-hero-title { font-size: 1.625rem; }
}
@media (min-width: 1024px) {
  .auth-hero-title { font-size: 1.875rem; }
}

/* Glass card with green tint — not solid green */
.auth-form-card {
  position: relative;
  overflow: hidden;
  background: rgba(255, 255, 255, 0.78);
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
  border: 1px solid rgb(var(--brand-button-rgb) / 0.22);
  padding: 1.25rem;
  border-radius: 0.75rem;
  box-shadow:
    0 10px 36px rgb(var(--brand-button-rgb) / 0.1),
    inset 0 1px 0 rgba(255, 255, 255, 0.9);
}
.auth-form-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(145deg, rgb(var(--brand-button-rgb) / 0.07) 0%, transparent 55%, rgb(var(--brand-button-rgb) / 0.04) 100%);
  pointer-events: none;
}
.auth-form-card > * {
  position: relative;
  z-index: 1;
}
@media (min-width: 768px) {
  .auth-form-card { padding: 1.5rem; }
}

/* CRITICAL: don't let flex layout override Tailwind hidden */
.auth-form-card .hidden,
.auth-form-card form.hidden {
  display: none !important;
}

.auth-form-card .auth-form-intro h2 {
  color: var(--brand-primary);
  font-size: 1.375rem;
  line-height: 1.3;
  font-weight: 600;
  margin-bottom: 0.375rem;
}
.auth-form-card .auth-form-intro p {
  color: #4b5563;
  font-size: 0.875rem;
  line-height: 1.4;
  margin-bottom: 0.875rem;
}
.auth-form-card .auth-field-label {
  color: #181c20 !important;
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}
.auth-form-card .auth-form-note,
.auth-form-card .auth-form-step-label {
  color: var(--brand-on-surface-variant);
  font-size: 0.6875rem;
}
.auth-form-card .auth-terms-label {
  color: #374151;
  font-size: 0.8125rem;
}
.auth-form-card .auth-terms-label a {
  color: var(--brand-button);
  text-decoration: underline;
}
.auth-form-input {
  width: 100%;
  background: rgba(255, 255, 255, 0.95);
  border: 1px solid rgb(var(--brand-button-rgb) / 0.18);
  border-radius: 0.5rem;
  padding: 0.4375rem 0.75rem;
  font-size: 0.875rem;
  line-height: 1.25rem;
  min-height: 2.125rem;
  color: #181c20;
}
.auth-form-input.auth-form-input-icon {
  padding-left: 2.5rem;
}
.auth-form-input.auth-form-input-toggle {
  padding-right: 2.5rem;
}
.auth-form-card .auth-form-stack:not(.hidden) {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
.auth-form-card .auth-form-stack-tight {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
}
.auth-benefits-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}
.auth-benefit-item {
  display: flex;
  gap: 0.625rem;
  align-items: flex-start;
}
.auth-benefit-icon {
  flex-shrink: 0;
  width: 2rem;
  height: 2rem;
  border-radius: 0.375rem;
  background: rgb(var(--brand-button-rgb) / 0.08);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--brand-button);
}
.auth-benefit-icon .icon {
  width: 1rem;
  height: 1rem;
}
.auth-benefit-title {
  font-size: 0.8125rem;
  font-weight: 600;
  line-height: 1.3;
  color: #374151;
  margin-bottom: 0.125rem;
}
.auth-benefit-desc {
  font-size: 0.75rem;
  line-height: 1.4;
  color: #6b7280;
}
.auth-form-card .auth-upload-box {
  background: rgba(255, 255, 255, 0.92);
  border-color: rgb(var(--brand-button-rgb) / 0.25);
  padding: 0.625rem;
}
.auth-form-card .auth-progress-track {
  background: rgb(var(--brand-button-rgb) / 0.15);
}
.auth-form-card .auth-progress-fill {
  background: var(--brand-button);
}
.auth-form-card .auth-btn-primary {
  background: var(--brand-button);
  color: #ffffff;
  font-weight: 700;
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  font-size: 0.9375rem;
  min-height: 2.25rem;
  border: none;
  cursor: pointer;
}
.auth-form-card .auth-btn-primary:hover {
  background: var(--brand-button-hover);
}
.auth-form-card .auth-btn-outline {
  background: rgba(255, 255, 255, 0.6);
  color: var(--brand-button);
  border: 1px solid rgb(var(--brand-button-rgb) / 0.45);
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  font-size: 0.875rem;
  min-height: 2.25rem;
  cursor: pointer;
}
.auth-form-card .auth-btn-outline:hover {
  background: rgb(var(--brand-button-rgb) / 0.08);
}
.auth-form-card .auth-link-accent {
  color: var(--brand-button);
  text-decoration: underline;
  font-weight: 600;
}
.auth-form-card .auth-link-accent:hover {
  color: var(--brand-button-hover);
}
.auth-form-card .auth-divider {
  border-color: rgb(var(--brand-button-rgb) / 0.15);
}
.auth-form-card .auth-footer-note {
  color: var(--brand-on-surface-variant);
  background: rgb(var(--brand-button-rgb) / 0.08);
  border: 1px solid rgb(var(--brand-button-rgb) / 0.12);
  border-radius: 0.5rem;
  padding: 0.5rem 0.625rem;
  font-size: 0.8125rem;
}
.auth-form-card .auth-otp-title {
  color: var(--brand-primary);
  font-size: 1.125rem;
  font-weight: 600;
}
.auth-form-card .auth-otp-text {
  color: #4b5563;
  font-size: 0.875rem;
}
.auth-form-card .auth-form-message {
  font-size: 0.875rem;
}
.auth-form-card .auth-form-message.is-error {
  color: #b91c1c;
}
.auth-form-card .auth-form-message.is-success {
  color: var(--brand-button);
}
.auth-form-card .auth-register-cta {
  color: #4b5563;
}
.auth-form-card .auth-register-cta a {
  display: block;
  width: 100%;
  text-align: center;
  border: 1px solid rgb(var(--brand-button-rgb) / 0.45);
  color: var(--brand-button);
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  font-size: 0.75rem;
  font-weight: 600;
  background: rgba(255, 255, 255, 0.55);
}
.auth-form-card .auth-register-cta a:hover {
  background: rgb(var(--brand-button-rgb) / 0.08);
}
.auth-form-card .auth-icon-badge {
  background: rgb(var(--brand-button-rgb) / 0.12);
  color: var(--brand-button);
  border: 1px solid rgb(var(--brand-button-rgb) / 0.18);
}
.auth-form-card .auth-timeout-note {
  font-size: 0.875rem;
  color: var(--brand-primary);
  background: rgb(var(--brand-button-rgb) / 0.1);
  border: 1px solid rgb(var(--brand-button-rgb) / 0.2);
  padding: 0.5rem 0.75rem;
  border-radius: 0.5rem;
}
.register-get-started-btn {
  background: var(--brand-button);
  color: #ffffff;
  font-weight: 700;
  padding: 0.625rem 1.5rem;
  border-radius: 0.5rem;
  font-size: 0.9375rem;
  min-height: 2.5rem;
  border: none;
  cursor: pointer;
}
.register-get-started-btn:hover {
  background: var(--brand-button-hover);
}
</style>
