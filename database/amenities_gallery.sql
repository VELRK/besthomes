-- Amenities + Gallery tables (run on existing besthomes DB)
USE `besthomes`;

DROP TABLE IF EXISTS `amenities`;
DROP TABLE IF EXISTS `gallery`;

CREATE TABLE `amenities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `image` VARCHAR(500) NOT NULL,
  `size` ENUM('small','large') NOT NULL DEFAULT 'small',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `image` VARCHAR(500) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `amenities` (`title`,`image`,`size`,`created_at`,`updated_at`)
VALUES
('Swimming Pool','/assets/amenities/pool.jpg','large','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Children Play Area','/assets/amenities/play.jpg','small','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('CCTV Surveillance','/assets/amenities/cctv.jpg','small','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Landscaped Garden','/assets/amenities/garden.jpg','large','2026-08-10 12:00:00','2026-08-10 12:00:00');

INSERT INTO `gallery` (`title`,`image`,`created_at`,`updated_at`)
VALUES
('Gem Field Exterior','/assets/gemfield/main.jpeg','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Mass Grand View','/assets/massgrand/1.png','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Grand Town Site','/assets/grandtown/1.jpg','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Metro Grand Entrance','/assets/metrogrand/main.png','2026-08-10 12:00:00','2026-08-10 12:00:00');
