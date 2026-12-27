-- Adds owner access for staff to a ServisKu database that already exists.
-- phpMyAdmin: click servisku_db, open Import, choose this file. Run it once only.
-- No data is deleted. A new database from servisku_phpmyadmin.sql does not need this file.
ALTER TABLE `users`
  ADD COLUMN `is_owner` TINYINT(1) NOT NULL DEFAULT 0
  COMMENT 'Staff who is also a vehicle owner' AFTER `role`;
