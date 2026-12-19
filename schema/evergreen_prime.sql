-- Evergreen Prime - Clean install schema + minimal seed
-- Import into an empty database (e.g. evergreen_prime). No Bloombit data or secrets.

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ---------------------------------------------------------------------------
-- Tables
-- ---------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `admin_mailbox` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `direction` enum('in','out') NOT NULL,
  `source` varchar(32) NOT NULL DEFAULT 'system',
  `mailbox_folder` varchar(255) DEFAULT NULL,
  `imap_uid` bigint(20) UNSIGNED DEFAULT NULL,
  `message_id` varchar(255) DEFAULT NULL,
  `in_reply_to` varchar(255) DEFAULT NULL,
  `references` text DEFAULT NULL,
  `mail_date` datetime DEFAULT NULL,
  `from_email` varchar(255) DEFAULT NULL,
  `from_name` varchar(255) DEFAULT NULL,
  `to_emails` text DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `body_html` longtext DEFAULT NULL,
  `body_text` longtext DEFAULT NULL,
  `status` enum('received','sent','failed') NOT NULL DEFAULT 'sent',
  `error_text` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_folder_uid` (`mailbox_folder`,`imap_uid`),
  KEY `idx_direction_created` (`direction`,`created_at`),
  KEY `idx_created` (`created_at`),
  KEY `idx_message_id` (`message_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `broadcast_campaigns` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `subject` varchar(255) NOT NULL,
  `recipients_filter` varchar(50) NOT NULL DEFAULT 'all',
  `total_recipients` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('sent','draft') NOT NULL DEFAULT 'sent',
  `sent_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `coins` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `coin_key` varchar(50) NOT NULL,
  `display_name` varchar(100) NOT NULL,
  `symbol` varchar(20) NOT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `coin_key` (`coin_key`),
  KEY `idx_coins_enabled` (`enabled`),
  KEY `idx_coins_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `email_otp_codes` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `otp` char(6) NOT NULL,
  `purpose` enum('register','login','disable_2fa') NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email_purpose` (`email`,`purpose`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `admin_notes` text DEFAULT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `referral_code` varchar(100) DEFAULT NULL,
  `referred_by_user_id` int(10) UNSIGNED DEFAULT NULL,
  `my_referral_code` varchar(32) DEFAULT NULL,
  `last_balance_usd` decimal(18,2) NOT NULL DEFAULT 0.00,
  `last_balance_usd_updated_at` datetime DEFAULT NULL,
  `kyc_status` enum('none','pending','verified','rejected') NOT NULL DEFAULT 'none',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `uniq_my_referral_code` (`my_referral_code`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_role` (`role`),
  KEY `idx_referred_by` (`referred_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kyc_submissions` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `document_type` enum('passport','id_card','driver_license') NOT NULL,
  `front_path` varchar(500) NOT NULL,
  `back_path` varchar(500) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_kyc_user` (`user_id`),
  KEY `idx_kyc_status` (`status`),
  CONSTRAINT `fk_kyc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pending_registrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT '',
  `phone_number` varchar(50) DEFAULT NULL,
  `referral_code` varchar(50) DEFAULT NULL,
  `referred_by_user_id` int(10) UNSIGNED DEFAULT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_email` (`email`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plans` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `plan_type` varchar(32) NOT NULL DEFAULT 'crypto',
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `investment_risk` varchar(16) NOT NULL DEFAULT 'mid',
  `min_deposit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `max_deposit` decimal(18,2) DEFAULT NULL,
  `yield_min` decimal(5,2) NOT NULL DEFAULT 0.00,
  `yield_max` decimal(5,2) NOT NULL DEFAULT 0.00,
  `duration_days` int(10) UNSIGNED NOT NULL DEFAULT 30,
  `withdrawal_days` int(10) UNSIGNED DEFAULT 7,
  `liquidation_cost` decimal(18,2) NOT NULL DEFAULT 0.00,
  `min_duration_months` int(10) UNSIGNED DEFAULT NULL,
  `max_duration_months` int(10) UNSIGNED DEFAULT NULL,
  `min_duration_days` int(10) UNSIGNED DEFAULT NULL,
  `max_duration_days` int(10) UNSIGNED DEFAULT NULL,
  `features_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_plans_enabled` (`enabled`),
  KEY `idx_plans_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_media` (
  `filename` varchar(190) NOT NULL,
  `mime` varchar(80) NOT NULL,
  `content` longblob NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`filename`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plan_media` (
  `filename` varchar(190) NOT NULL,
  `mime` varchar(80) NOT NULL,
  `content` longblob NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`filename`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `type` enum('deposit','withdrawal','payout','investment','referral_bonus','deposit_bonus','profit_adjustment','referral_bonus_adjustment') NOT NULL,
  `amount` decimal(36,18) NOT NULL,
  `amount_usd` decimal(18,2) DEFAULT NULL,
  `currency` varchar(20) NOT NULL DEFAULT 'USD',
  `payment_method_id` int(10) UNSIGNED DEFAULT NULL,
  `payout_details` text DEFAULT NULL,
  `status` enum('pending','completed','rejected','failed','cancelled') NOT NULL DEFAULT 'pending',
  `reference` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL,
  `user_confirmed_at` datetime DEFAULT NULL,
  `proof_url` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_transactions_reference` (`reference`),
  KEY `idx_tx_user` (`user_id`),
  KEY `idx_tx_type` (`type`),
  KEY `idx_tx_status` (`status`),
  KEY `idx_tx_created` (`created_at`),
  CONSTRAINT `fk_tx_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `referral_earnings` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `referrer_user_id` int(10) UNSIGNED NOT NULL,
  `referred_user_id` int(10) UNSIGNED NOT NULL,
  `source` enum('plan_subscription','first_deposit','referred_payout','first_deposit_l2','referred_payout_l2') NOT NULL,
  `amount_usd` decimal(18,2) NOT NULL,
  `currency` varchar(20) NOT NULL DEFAULT 'USDT',
  `percent_used` decimal(5,2) NOT NULL,
  `reference_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_referrer` (`referrer_user_id`),
  KEY `idx_referred` (`referred_user_id`),
  KEY `idx_referred_source` (`referred_user_id`,`source`),
  CONSTRAINT `fk_ref_referrer` FOREIGN KEY (`referrer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ref_referred` FOREIGN KEY (`referred_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_investments` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `plan_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `duration_days` int(10) UNSIGNED DEFAULT NULL,
  `start_date` date NOT NULL,
  `status` enum('active','paused','completed','cancelled','liquidated') NOT NULL DEFAULT 'active',
  `last_earnings_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_inv_user` (`user_id`),
  KEY `idx_inv_plan` (`plan_id`),
  KEY `idx_inv_status` (`status`),
  CONSTRAINT `fk_inv_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_inv_plan` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `wallet_addresses` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `coin_id` int(10) UNSIGNED NOT NULL,
  `address` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_wallet_addresses_coin` (`coin_id`),
  CONSTRAINT `fk_wa_coin` FOREIGN KEY (`coin_id`) REFERENCES `coins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `wallet_balances` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `currency` varchar(20) NOT NULL,
  `amount` decimal(36,18) NOT NULL DEFAULT 0.000000000000000000,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_wallet_user_currency` (`user_id`,`currency`),
  KEY `idx_wallet_user` (`user_id`),
  CONSTRAINT `fk_wb_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `method_type` enum('crypto','bank','card') NOT NULL,
  `label` varchar(120) DEFAULT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `coin_id` int(10) UNSIGNED DEFAULT NULL,
  `wallet_address` varchar(255) DEFAULT NULL,
  `bank_name` varchar(120) DEFAULT NULL,
  `account_name` varchar(120) DEFAULT NULL,
  `account_number` varchar(80) DEFAULT NULL,
  `routing_number` varchar(80) DEFAULT NULL,
  `swift_code` varchar(50) DEFAULT NULL,
  `iban` varchar(80) DEFAULT NULL,
  `bank_address` text DEFAULT NULL,
  `bank_branch` varchar(120) DEFAULT NULL,
  `bank_notes` text DEFAULT NULL,
  `card_brand` enum('visa','mastercard','amex') DEFAULT NULL,
  `card_holder_name` varchar(120) DEFAULT NULL,
  `card_number` varchar(32) DEFAULT NULL,
  `card_expiry` varchar(10) DEFAULT NULL,
  `card_cvc` varchar(10) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_payment_methods_crypto_coin` (`coin_id`),
  KEY `idx_payment_methods_type` (`method_type`),
  KEY `idx_payment_methods_enabled` (`enabled`),
  CONSTRAINT `fk_pm_coin` FOREIGN KEY (`coin_id`) REFERENCES `coins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_audit_log` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `admin_email` varchar(255) DEFAULT NULL,
  `admin_name` varchar(120) DEFAULT NULL,
  `action` varchar(64) NOT NULL,
  `entity_type` varchar(64) NOT NULL,
  `entity_id` int(10) UNSIGNED DEFAULT NULL,
  `summary` varchar(500) NOT NULL,
  `before_json` longtext DEFAULT NULL,
  `after_json` longtext DEFAULT NULL,
  `meta_json` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_admin_audit_admin` (`admin_id`),
  KEY `idx_admin_audit_entity` (`entity_type`,`entity_id`),
  KEY `idx_admin_audit_action` (`action`),
  KEY `idx_admin_audit_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Seed: site settings (branding via admin Settings; empty mail secrets)
-- ---------------------------------------------------------------------------

INSERT INTO `site_settings` (`key`, `value`) VALUES
  ('site_name', 'Evergreen Prime'),
  ('tagline', 'Investment Platform'),
  ('contact_email', 'support@example.com'),
  ('support_email', 'support@example.com'),
  ('min_withdrawal_limit', '10'),
  ('max_withdrawal_limit', '50000'),
  ('deposit_countdown_minutes', '30'),
  ('earnings_paused', '0'),
  ('distribution_interval', 'daily'),
  ('distribution_start_time', '09:00:00'),
  ('mail_smtp_host', ''),
  ('mail_smtp_port', '587'),
  ('mail_smtp_username', ''),
  ('mail_smtp_password', ''),
  ('mail_smtp_encryption', 'tls'),
  ('mail_from_email', 'noreply@example.com'),
  ('mail_from_name', 'Evergreen Prime'),
  ('mail_reply_to', 'support@example.com'),
  ('mail_imap_host', ''),
  ('mail_imap_port', '993'),
  ('mail_imap_username', ''),
  ('mail_imap_password', ''),
  ('mail_imap_encryption', 'ssl'),
  ('mail_imap_sent_folder', 'Sent'),
  ('brand_theme', 'evergreen'),
  ('homepage_hero_slide_1', ''),
  ('homepage_hero_slide_2', ''),
  ('homepage_hero_slide_3', ''),
  ('homepage_youtube_url', ''),
  ('about_youtube_url', ''),
  ('homepage_modal_image', ''),
  ('header_image', ''),
  ('homepage_youtube_enabled', '0'),
  ('about_youtube_enabled', '0'),
  ('homepage_modal_enabled', '0'),
  ('about_header_image_enabled', '0'),
  ('site_favicon', ''),
  ('referral_enabled', '0'),
  ('referral_percentage', '15'),
  ('referral_level2_percentage', '10'),
  ('deposit_bonus_percentage', '10'),
  ('max_active_plans_per_user', '3'),
  ('compounding_enabled', '0'),
  ('investors_count', '0'),
  ('smartsupp_key', ''),
  ('office_title', ''),
  ('office_address', ''),
  ('homepage_timeline_1_title', ''),
  ('homepage_timeline_1_image', ''),
  ('homepage_timeline_2_title', ''),
  ('homepage_timeline_2_image', ''),
  ('homepage_timeline_3_title', ''),
  ('homepage_timeline_3_image', ''),
  ('homepage_timeline_4_title', ''),
  ('homepage_timeline_4_image', ''),
  ('investing_hero_image', '')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

-- ---------------------------------------------------------------------------
-- Seed: demo admin (local / first install)
-- Email: admin@evergreen.local
-- Password: AdminDemo123!
-- ---------------------------------------------------------------------------

INSERT INTO `users` (
  `id`, `email`, `password_hash`, `name`, `role`, `email_verified`, `active`,
  `two_factor_enabled`, `my_referral_code`, `kyc_status`
) VALUES (
  1,
  'admin@evergreen.local',
  '$2y$10$seU4mhoYIIALLzfpivIq9ebiZ6TXevzxHogvxvVqitbWqSWXSrrgG',
  'Admin',
  'admin',
  1,
  1,
  0,
  'REF1',
  'none'
) ON DUPLICATE KEY UPDATE
  `email` = VALUES(`email`),
  `password_hash` = VALUES(`password_hash`),
  `name` = VALUES(`name`),
  `role` = 'admin',
  `email_verified` = 1,
  `active` = 1;

-- ---------------------------------------------------------------------------
-- Seed: demo user (local / first install)
-- Email: user@evergreen.local
-- Password: UserDemo123!
-- ---------------------------------------------------------------------------

INSERT INTO `users` (
  `id`, `email`, `password_hash`, `name`, `role`, `email_verified`, `active`,
  `two_factor_enabled`, `my_referral_code`, `kyc_status`
) VALUES (
  2,
  'user@evergreen.local',
  '$2y$10$.uT37ce.TvHegCTAvHt5reqaenxdGdSE7mQnNy4F23YTnsyBxjRuy',
  'Demo User',
  'user',
  1,
  1,
  0,
  'REF2',
  'none'
) ON DUPLICATE KEY UPDATE
  `email` = VALUES(`email`),
  `password_hash` = VALUES(`password_hash`),
  `name` = VALUES(`name`),
  `role` = 'user',
  `email_verified` = 1,
  `active` = 1;

-- ---------------------------------------------------------------------------
-- Seed: coins (core list for deposits / pricing)
-- ---------------------------------------------------------------------------

INSERT INTO `coins` (`id`, `coin_key`, `display_name`, `symbol`, `logo`, `enabled`, `sort_order`) VALUES
(1, 'bitcoin', 'Bitcoin', 'BTC', 'https://assets.coingecko.com/coins/images/1/large/bitcoin.png', 1, 1),
(2, 'ethereum', 'Ethereum', 'ETH', 'https://assets.coingecko.com/coins/images/279/large/ethereum.png', 1, 2),
(3, 'tether', 'Tether', 'USDT', 'https://assets.coingecko.com/coins/images/325/large/Tether.png', 1, 3),
(4, 'solana', 'Solana', 'SOL', 'https://assets.coingecko.com/coins/images/4128/large/solana.png', 1, 4),
(5, 'binancecoin', 'BNB', 'BNB', 'https://assets.coingecko.com/coins/images/825/large/bnb-icon2_2x.png', 1, 5),
(6, 'ripple', 'XRP', 'XRP', 'https://assets.coingecko.com/coins/images/44/large/xrp-symbol-white-128.png', 1, 6),
(7, 'cardano', 'Cardano', 'ADA', 'https://assets.coingecko.com/coins/images/975/large/cardano.png', 1, 7),
(8, 'dogecoin', 'Dogecoin', 'DOGE', 'https://assets.coingecko.com/coins/images/5/large/dogecoin.png', 1, 8),
(9, 'polkadot', 'Polkadot', 'DOT', 'https://assets.coingecko.com/coins/images/12171/large/polkadot.png', 1, 9),
(10, 'avalanche-2', 'Avalanche', 'AVAX', 'https://assets.coingecko.com/coins/images/12559/large/Avalanche_Circle_RedWhite_Trans.png', 1, 10),
(11, 'matic-network', 'Polygon', 'MATIC', 'https://assets.coingecko.com/coins/images/4713/large/matic-token-icon.png', 1, 11),
(12, 'chainlink', 'Chainlink', 'LINK', 'https://assets.coingecko.com/coins/images/877/large/chainlink-new-logo.png', 1, 12),
(13, 'litecoin', 'Litecoin', 'LTC', 'https://assets.coingecko.com/coins/images/2/large/litecoin.png', 1, 13),
(14, 'tron', 'TRON', 'TRX', 'https://assets.coingecko.com/coins/images/1094/large/tron-logo.png', 1, 14),
(15, 'dai', 'Dai', 'DAI', 'https://assets.coingecko.com/coins/images/9956/large/Badge_Dai.png', 1, 15),
(16, 'usd-coin', 'USD Coin', 'USDC', 'https://assets.coingecko.com/coins/images/6319/large/usdc.png', 1, 16)
ON DUPLICATE KEY UPDATE
  `display_name` = VALUES(`display_name`),
  `symbol` = VALUES(`symbol`),
  `logo` = VALUES(`logo`),
  `enabled` = VALUES(`enabled`),
  `sort_order` = VALUES(`sort_order`);

-- ---------------------------------------------------------------------------
-- Seed: investment plans (generic names)
-- ---------------------------------------------------------------------------

INSERT INTO `plans` (
  `id`, `name`, `slug`, `plan_type`, `description`, `icon`, `investment_risk`,
  `min_deposit`, `max_deposit`, `yield_min`, `yield_max`, `duration_days`,
  `withdrawal_days`, `liquidation_cost`, `min_duration_days`, `max_duration_days`,
  `features_json`, `enabled`, `sort_order`
) VALUES
(1, 'Basic', 'basic', 'crypto', 'Ideal for newcomers and beginners', 'trending_up', 'low',
  200.00, 599.00, 5.00, 5.00, 46, 7, 0.00, 1, 90,
  '["Starter strategy","Weekly withdrawals","Live support"]', 1, 1),
(2, 'Standard', 'standard', 'crypto', 'For intermediate investors', 'rocket_launch', 'mid',
  600.00, 4999.00, 6.50, 6.50, 19, 7, 0.00, 7, 30,
  '["Advanced strategy","Priority support","Analytics"]', 1, 2),
(3, 'Premium', 'premium', 'crypto', 'For seasoned investors', 'diamond', 'mid',
  5000.00, 11999.00, 9.00, 9.00, 20, 10, 0.00, 10, 30,
  '["Premium strategy","Priority support"]', 1, 3),
(4, 'Supreme', 'supreme', 'crypto', 'High-capacity plan', 'currency_bitcoin', 'high',
  12000.00, 49999.00, 12.00, 12.00, 53, 30, 0.00, 15, 90,
  '[]', 1, 4),
(5, 'Ultra', 'ultra', 'crypto', 'Institutional-scale plan', 'token', 'high',
  50000.00, 200000.00, 13.00, 13.00, 60, 30, 0.00, 30, 90,
  '[]', 1, 5)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `description` = VALUES(`description`),
  `enabled` = VALUES(`enabled`);

-- Payment methods: add real crypto/bank/card rails in Admin → Payment Methods (none seeded).
