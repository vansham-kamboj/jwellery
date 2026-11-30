-- Homepage videos: creates the table behind Admin → Homepage videos.
-- Run once in phpMyAdmin (select the site's database, open the SQL tab, paste, Go).
-- Safe to run twice. Alternative with no SQL: Admin → Settings → "Run database updates".

CREATE TABLE IF NOT EXISTS `home_videos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) NOT NULL,
  `title` varchar(120) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tell Laravel this update is already done, so "Run database updates" does not offer it again.
INSERT INTO `migrations` (`migration`, `batch`)
SELECT t.`m`, t.`b`
FROM (SELECT '2026_11_30_000100_create_home_videos_table' AS `m`, (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`) AS `b`) AS t
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_30_000100_create_home_videos_table');
