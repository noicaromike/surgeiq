-- =====================================================
--  SurgeIQ SaaS Dashboard — Full Database Schema
--  Import via: phpMyAdmin or mysql -u root cleanmvc < surgeiq.sql
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Create & use DB
CREATE DATABASE IF NOT EXISTS `surgeiq` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `surgeiq`;

-- ─── USERS (admin accounts) ───────────────────────
CREATE TABLE `users` (
  `id`               INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`             VARCHAR(100)     NOT NULL,
  `email`            VARCHAR(150)     NOT NULL UNIQUE,
  `password`         VARCHAR(255)     NOT NULL,
  `role`             ENUM('admin','manager','viewer') NOT NULL DEFAULT 'admin',
  `avatar_initials`  VARCHAR(4)       NOT NULL DEFAULT 'U',
  `remember_token`   VARCHAR(100)     DEFAULT NULL,
  `is_active`        TINYINT(1)       NOT NULL DEFAULT 1,
  `created_at`       DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── LOGIN ATTEMPTS (brute-force protection) ──────
CREATE TABLE `login_attempts` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `identifier`  VARCHAR(150)     NOT NULL COMMENT 'email or IP',
  `ip_address`  VARCHAR(45)      NOT NULL,
  `attempted_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_identifier` (`identifier`),
  KEY `idx_ip` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── CUSTOMERS ────────────────────────────────────
CREATE TABLE `customers` (
  `id`           INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name`   VARCHAR(80)      NOT NULL,
  `last_name`    VARCHAR(80)      NOT NULL,
  `email`        VARCHAR(150)     NOT NULL UNIQUE,
  `plan`         ENUM('Starter','Pro','Business') NOT NULL DEFAULT 'Starter',
  `mrr`          DECIMAL(10,2)    NOT NULL DEFAULT 0.00,
  `country`      VARCHAR(60)      DEFAULT NULL,
  `country_flag` VARCHAR(10)      DEFAULT NULL,
  `status`       ENUM('active','trial','churned','paused') NOT NULL DEFAULT 'trial',
  `joined_at`    DATE             NOT NULL,
  `created_at`   DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_plan`   (`plan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── PRODUCTS ─────────────────────────────────────
CREATE TABLE `products` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(120)     NOT NULL,
  `description` TEXT             DEFAULT NULL,
  `category`    ENUM('subscription','addon','one-time') NOT NULL DEFAULT 'subscription',
  `price`       DECIMAL(10,2)    NOT NULL,
  `billing`     ENUM('monthly','annual','one-time')     NOT NULL DEFAULT 'monthly',
  `status`      ENUM('active','paused','archived')      NOT NULL DEFAULT 'active',
  `icon`        VARCHAR(10)      DEFAULT '📦',
  `subscribers` INT(11)          NOT NULL DEFAULT 0,
  `created_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── ORDERS ───────────────────────────────────────
CREATE TABLE `orders` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(20)     NOT NULL UNIQUE,
  `customer_id` INT(11) UNSIGNED NOT NULL,
  `product_id`  INT(11) UNSIGNED NOT NULL,
  `amount`      DECIMAL(10,2)    NOT NULL,
  `items`       INT(11)          NOT NULL DEFAULT 1,
  `status`      ENUM('pending','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `ordered_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_customer` (`customer_id`),
  KEY `idx_status`   (`status`),
  CONSTRAINT `fk_order_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_product`  FOREIGN KEY (`product_id`)  REFERENCES `products`(`id`)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── INVOICES ─────────────────────────────────────
CREATE TABLE `invoices` (
  `id`            INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_number` VARCHAR(30)    NOT NULL UNIQUE,
  `customer_id`   INT(11) UNSIGNED NOT NULL,
  `amount`        DECIMAL(10,2)   NOT NULL,
  `status`        ENUM('paid','pending','overdue','cancelled') NOT NULL DEFAULT 'pending',
  `issued_at`     DATE            NOT NULL,
  `due_at`        DATE            NOT NULL,
  `paid_at`       DATE            DEFAULT NULL,
  `created_at`    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_customer` (`customer_id`),
  KEY `idx_status`   (`status`),
  CONSTRAINT `fk_invoice_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── NOTIFICATIONS ────────────────────────────────
CREATE TABLE `notifications` (
  `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`      VARCHAR(150)     NOT NULL,
  `message`    TEXT             NOT NULL,
  `type`       ENUM('info','success','warning','error') NOT NULL DEFAULT 'info',
  `icon`       VARCHAR(10)      DEFAULT 'ℹ️',
  `icon_color` VARCHAR(20)      DEFAULT 'blue',
  `is_read`    TINYINT(1)       NOT NULL DEFAULT 0,
  `created_at` DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── ANALYTICS (daily snapshots) ──────────────────
CREATE TABLE `analytics_daily` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `date`        DATE             NOT NULL UNIQUE,
  `visitors`    INT(11)          NOT NULL DEFAULT 0,
  `signups`     INT(11)          NOT NULL DEFAULT 0,
  `revenue`     DECIMAL(10,2)    NOT NULL DEFAULT 0.00,
  `bounce_rate` DECIMAL(5,2)     NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── SETTINGS ─────────────────────────────────────
CREATE TABLE `settings` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11) UNSIGNED NOT NULL,
  `key`         VARCHAR(80)      NOT NULL,
  `value`       TEXT             DEFAULT NULL,
  `updated_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_key` (`user_id`, `key`),
  CONSTRAINT `fk_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── LOGIN HISTORY ────────────────────────────────
CREATE TABLE `login_history` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11) UNSIGNED DEFAULT NULL,
  `email`       VARCHAR(150)     NOT NULL,
  `ip_address`  VARCHAR(45)      NOT NULL,
  `user_agent`  VARCHAR(255)     DEFAULT NULL,
  `status`      ENUM('success','failed','blocked') NOT NULL DEFAULT 'success',
  `attempted_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user`   (`user_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
--  SEED DATA
-- =====================================================

-- Admin user  (password: Admin@1234)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `avatar_initials`) VALUES
('Dev Mike', 'admin@surgeiq.io', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'DM');

-- Products
INSERT INTO `products` (`name`, `description`, `category`, `price`, `billing`, `status`, `icon`, `subscribers`) VALUES
('Business Plan',    'Full featured workspace for teams',      'subscription', 799.00, 'monthly', 'active',  '⚡', 743),
('Pro Plan',         'Advanced tools for power users',         'subscription', 299.00, 'monthly', 'active',  '🚀', 1284),
('Starter Plan',     'Perfect for solo founders',              'subscription',  49.00, 'monthly', 'active',  '🌱', 2180),
('API Access Pack',  'Extra API calls & webhooks',             'addon',         99.00, 'monthly', 'active',  '🔌', 412),
('Email Campaigns',  'Unlimited email sends add-on',           'addon',         29.00, 'monthly', 'active',  '📧', 304),
('Onboarding Course','Self-paced onboarding video series',     'one-time',     199.00, 'one-time','paused',  '🎓', 87);

-- Customers
INSERT INTO `customers` (`first_name`, `last_name`, `email`, `plan`, `mrr`, `country`, `country_flag`, `status`, `joined_at`) VALUES
('Alice',  'Lee',   'alice@corp.io',     'Pro',      299.00, 'United States', '🇺🇸', 'active',  '2025-01-12'),
('Jake',   'Kim',   'jake@startup.co',   'Starter',   49.00, 'United Kingdom','🇬🇧', 'trial',   '2025-05-30'),
('Sara',   'Mao',   'sara@design.io',    'Business', 799.00, 'Germany',       '🇩🇪', 'active',  '2025-03-05'),
('Ryan',   'Goh',   'ryan@techlab.com',  'Pro',      299.00, 'Canada',        '🇨🇦', 'churned', '2025-02-19'),
('Nina',   'Park',  'nina@venture.co',   'Business', 799.00, 'Philippines',   '🇵🇭', 'active',  '2025-04-14'),
('Dan',    'Wu',    'dan@cloudco.io',    'Starter',   49.00, 'Australia',     '🇦🇺', 'active',  '2025-05-02'),
('Mark',   'Ellis', 'mark@Ellis.co',     'Business', 799.00, 'United States', '🇺🇸', 'active',  '2025-01-08'),
('James',  'Tan',   'james@newco.io',    'Starter',   49.00, 'Singapore',     '🇸🇬', 'trial',   '2025-06-13'),
('Priya',  'Nair',  'priya@techfirm.in', 'Pro',      299.00, 'India',         '🇮🇳', 'active',  '2025-03-22'),
('Carlos', 'Reyes', 'carlos@latam.mx',   'Starter',   49.00, 'Mexico',        '🇲🇽', 'active',  '2025-04-01');

-- Orders
INSERT INTO `orders` (`order_number`, `customer_id`, `product_id`, `amount`, `items`, `status`, `ordered_at`) VALUES
('ORD-8842', 1, 2, 299.00, 1, 'delivered', '2025-06-14 09:00:00'),
('ORD-8841', 2, 3,  49.00, 1, 'pending',   '2025-06-13 14:30:00'),
('ORD-8840', 3, 1, 799.00, 2, 'shipped',   '2025-06-12 11:00:00'),
('ORD-8839', 4, 2, 149.00, 1, 'cancelled', '2025-06-11 08:45:00'),
('ORD-8838', 5, 1, 799.00, 3, 'delivered', '2025-06-10 16:20:00'),
('ORD-8837', 6, 3,  49.00, 1, 'shipped',   '2025-06-09 10:10:00'),
('ORD-8836', 7, 1, 799.00, 1, 'delivered', '2025-06-08 13:00:00'),
('ORD-8835', 9, 2, 299.00, 2, 'delivered', '2025-06-07 09:30:00');

-- Invoices
INSERT INTO `invoices` (`invoice_number`, `customer_id`, `amount`, `status`, `issued_at`, `due_at`, `paid_at`) VALUES
('INV-2025-061', 3, 799.00, 'paid',    '2025-06-01', '2025-06-01', '2025-06-01'),
('INV-2025-060', 1, 299.00, 'paid',    '2025-06-01', '2025-06-01', '2025-06-01'),
('INV-2025-059', 5, 799.00, 'paid',    '2025-06-01', '2025-06-01', '2025-06-01'),
('INV-2025-058', 7,2499.00, 'overdue', '2025-05-28', '2025-06-05', NULL),
('INV-2025-057', 2,  49.00, 'pending', '2025-05-25', '2025-06-25', NULL),
('INV-2025-056', 9, 299.00, 'paid',    '2025-05-01', '2025-05-01', '2025-05-01'),
('INV-2025-055', 6,  49.00, 'paid',    '2025-05-01', '2025-05-01', '2025-05-01');

-- Notifications
INSERT INTO `notifications` (`title`, `message`, `type`, `icon`, `icon_color`, `is_read`) VALUES
('Upgrade: Sara Mao → Business', 'Sara Mao upgraded from Pro to Business plan. MRR impact: +$500/mo.', 'success', '💳', 'purple', 0),
('New Sign-up: james@newco.io',  'A new user signed up for a Starter trial. They came from organic search.', 'info', '✅', 'green', 0),
('Churn Alert: Ryan Goh',        'Ryan Goh cancelled his Pro subscription. Reason given: Too expensive.', 'warning', '⚠️', 'pink', 0),
('API Key Generated',            'A new API key was generated for the techlab.com workspace.', 'info', '🔗', 'blue', 1),
('Coupon LAUNCH30 Applied',      'Coupon LAUNCH30 was applied to an order. Discount: $89.70.', 'info', '🏷️', 'yellow', 1),
('Monthly Report Ready',         'Monthly report for May 2025 has been generated successfully.', 'success', '📊', 'purple', 1);

-- Analytics (last 7 days)
INSERT INTO `analytics_daily` (`date`, `visitors`, `signups`, `revenue`, `bounce_rate`) VALUES
('2025-06-08', 3200, 120, 8200.00, 42.00),
('2025-06-09', 4100, 190, 9100.00, 38.00),
('2025-06-10', 3800, 160, 8500.00, 40.00),
('2025-06-11', 5200, 240,11200.00, 35.00),
('2025-06-12', 4700, 210,10400.00, 33.00),
('2025-06-13', 3900, 170, 9800.00, 36.00),
('2025-06-14', 4400, 195,10100.00, 31.00);

-- Default settings for admin
INSERT INTO `settings` (`user_id`, `key`, `value`) VALUES
(1, 'notify_signups',   '1'),
(1, 'notify_churn',     '1'),
(1, 'notify_milestones','1'),
(1, 'notify_invoices',  '0'),
(1, 'notify_digest',    '1'),
(1, 'theme',            'dark'),
(1, 'accent_color',     '#6c63ff');
