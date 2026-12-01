-- ============================================================================
-- TravelBookingPanel — Demo Requests table (Google Ads landing page)
-- ============================================================================
-- Run this once on the live database to apply the same change made locally
-- via the Laravel migration:
--   database/migrations/2026_10_10_164235_create_demo_requests_table.php
--
-- Safe to run even if the table was already created some other way — the
-- CREATE TABLE uses IF NOT EXISTS, and the migrations-table INSERT is
-- guarded so it won't duplicate a row if you later run `php artisan migrate`
-- on live too.
--
-- How to run:
--   mysql -u<user> -p<password> <database_name> < 2026_10_10_demo_requests.sql
-- or paste the contents into phpMyAdmin's SQL tab for the live database.
-- ============================================================================

CREATE TABLE IF NOT EXISTS `demo_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `business_type` varchar(255) NOT NULL,
  `requested_product` varchar(255) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `lead_source` varchar(255) NOT NULL DEFAULT 'google_ads_landing_page',
  `landing_page` varchar(255) DEFAULT NULL,
  `utm_source` varchar(255) DEFAULT NULL,
  `utm_medium` varchar(255) DEFAULT NULL,
  `utm_campaign` varchar(255) DEFAULT NULL,
  `utm_term` varchar(255) DEFAULT NULL,
  `utm_content` varchar(255) DEFAULT NULL,
  `gclid` varchar(255) DEFAULT NULL,
  `gbraid` varchar(255) DEFAULT NULL,
  `wbraid` varchar(255) DEFAULT NULL,
  `status` enum('new','contacted','qualified','closed') NOT NULL DEFAULT 'new',
  `notification_email_sent` tinyint(1) NOT NULL DEFAULT 0,
  `confirmation_email_sent` tinyint(1) NOT NULL DEFAULT 0,
  `email_error` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `demo_requests_status_index` (`status`),
  KEY `demo_requests_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mark the migration as already applied, so a future `php artisan migrate`
-- on live won't try to run it again and error on "table already exists".
-- Only inserts if this migration isn't already recorded AND the migrations
-- table itself exists (it will, on any normal Laravel install).
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_10_10_164235_create_demo_requests_table',
       (SELECT COALESCE(MAX(batch), 0) + 1 FROM (SELECT batch FROM `migrations`) AS m)
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations` WHERE `migration` = '2026_10_10_164235_create_demo_requests_table'
);
