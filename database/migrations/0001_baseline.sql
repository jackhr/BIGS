-- site/0001_baseline.sql — the one table of the old site, read from the live database (MariaDB 10.11) on
-- 2026-12-24 with SHOW CREATE TABLE, structure only. Before recording it as applied on a server, run
-- `php app/bin/check-schema.php` to confirm the table matches.
--
-- Quirks kept as they are on live (fix them in later, additive migrations if ever needed):
--   * the table is latin1 with utf8mb3 text columns; prices are FLOAT
--   * `type` held both the rental category (compact, jeep, …) and the fleet ("taxi", "vip"); fleets now live in
--     their own columns (0002), so `type` is only the rental category
--   * `showing` and `price_week` are not used by this site (`showing` meant "on the rental list"; that is now
--     rental_position, see 0002)
--
-- On the live server this table already exists, so this file must NOT be run there. Record it as applied
-- instead:   php core/bin/migrate.php --mark-applied=site/0001_baseline.sql

CREATE TABLE `vehicles` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `showing` tinyint(1) NOT NULL DEFAULT 1,
  `vehicle` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(99) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `price_day` float NOT NULL,
  `price_twoday` float NOT NULL,
  `price_week` float NOT NULL,
  `people` tinyint(2) NOT NULL,
  `4wd` tinyint(1) NOT NULL,
  `manual` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
