-- Homepage slides: adds the "Hide on phones" option.
-- Run once in phpMyAdmin (select the site's database, open the SQL tab, paste, Go).
-- Do not run it twice: the column can only be added once. Alternative with no SQL: Admin → Settings → "Run database updates".

ALTER TABLE `hero_slides` ADD COLUMN `hide_on_mobile` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_active`;

-- Tell Laravel this update is already done, so "Run database updates" does not offer it again.
INSERT INTO `migrations` (`migration`, `batch`)
SELECT t.`m`, t.`b`
FROM (SELECT '2026_12_23_000100_add_hide_on_mobile_to_hero_slides' AS `m`, (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`) AS `b`) AS t
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_23_000100_add_hide_on_mobile_to_hero_slides');
