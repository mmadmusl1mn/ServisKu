-- Adds default parts for service packages to a ServisKu database that already exists.
-- phpMyAdmin: click servisku_db, open Import, choose this file.
-- No data is deleted. A new database from servisku_phpmyadmin.sql does not need this file.
CREATE TABLE IF NOT EXISTS `service_type_parts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `service_type_id` BIGINT UNSIGNED NOT NULL,
  `part_id` BIGINT UNSIGNED NOT NULL,
  `quantity` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_type_parts` (`service_type_id`, `part_id`),
  CONSTRAINT `fk_service_type_parts_type` FOREIGN KEY (`service_type_id`)
    REFERENCES `service_types` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_service_type_parts_part` FOREIGN KEY (`part_id`)
    REFERENCES `parts` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
