-- Best Homes Developers - MySQL Schema & Seed Data
-- Import via phpMyAdmin or: mysql -u root < database/besthomes.sql

CREATE DATABASE IF NOT EXISTS `besthomes` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `besthomes`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `projects`;
DROP TABLE IF EXISTS `enquiries`;
DROP TABLE IF EXISTS `contacts`;
DROP TABLE IF EXISTS `blogs`;
DROP TABLE IF EXISTS `testimonials`;
DROP TABLE IF EXISTS `videos`;
DROP TABLE IF EXISTS `amenities`;
DROP TABLE IF EXISTS `gallery`;
DROP TABLE IF EXISTS `stats`;
DROP TABLE IF EXISTS `admins`;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Projects
-- --------------------------------------------------------
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `total_plots` VARCHAR(100) NOT NULL,
  `property_type` VARCHAR(100) NOT NULL,
  `available_size` VARCHAR(100) NOT NULL,
  `price` VARCHAR(100) NOT NULL,
  `features` JSON NULL,
  `possession` VARCHAR(100) NOT NULL,
  `configuration` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(500) NOT NULL,
  `images` JSON NOT NULL,
  `status` ENUM('ongoing','completed') NOT NULL DEFAULT 'ongoing',
  `youtube_id` VARCHAR(50) NULL,
  `map_embed_url` TEXT NULL,
  `seo_title` VARCHAR(255) NULL,
  `seo_description` TEXT NULL,
  `seo_keywords` VARCHAR(500) NULL,
  `seo_slug` VARCHAR(255) NULL,
  `seo_canonical_url` VARCHAR(500) NULL,
  `seo_robots` VARCHAR(100) NULL DEFAULT 'index,follow',
  `seo_og_title` VARCHAR(255) NULL,
  `seo_og_description` TEXT NULL,
  `seo_og_image` VARCHAR(500) NULL,
  `seo_head_tags` LONGTEXT NULL,
  `seo_header_scripts` LONGTEXT NULL,
  `seo_footer_scripts` LONGTEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Enquiries / Leads
-- --------------------------------------------------------
CREATE TABLE `enquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `purpose` VARCHAR(100) NOT NULL,
  `project_name` VARCHAR(255) NULL,
  `message` TEXT NULL,
  `status` ENUM('New','Contacted','Site Visit Scheduled','Closed') NOT NULL DEFAULT 'New',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Contact Submissions
-- --------------------------------------------------------
CREATE TABLE `contacts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('Unread','In Progress','Resolved') NOT NULL DEFAULT 'Unread',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Blogs
-- --------------------------------------------------------
CREATE TABLE `blogs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `summary` TEXT NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `date` VARCHAR(50) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `read_time` VARCHAR(50) NOT NULL,
  `image` VARCHAR(500) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `seo_title` VARCHAR(255) NULL,
  `seo_description` TEXT NULL,
  `seo_keywords` VARCHAR(500) NULL,
  `seo_slug` VARCHAR(255) NULL,
  `seo_canonical_url` VARCHAR(500) NULL,
  `seo_robots` VARCHAR(100) NULL DEFAULT 'index,follow',
  `seo_og_title` VARCHAR(255) NULL,
  `seo_og_description` TEXT NULL,
  `seo_og_image` VARCHAR(500) NULL,
  `seo_head_tags` LONGTEXT NULL,
  `seo_header_scripts` LONGTEXT NULL,
  `seo_footer_scripts` LONGTEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Testimonials
-- --------------------------------------------------------
CREATE TABLE `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `role` VARCHAR(150) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `comment` TEXT NOT NULL,
  `avatar` VARCHAR(500) NULL,
  `video_url` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Videos
-- --------------------------------------------------------
CREATE TABLE `videos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `youtube_id` VARCHAR(50) NOT NULL,
  `thumbnail` VARCHAR(500) NOT NULL,
  `project_name` VARCHAR(255) NOT NULL,
  `category` ENUM('Drone View','Walkthrough','Customer Experience') NOT NULL DEFAULT 'Walkthrough',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Amenities
-- --------------------------------------------------------
CREATE TABLE `amenities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `image` VARCHAR(500) NOT NULL,
  `size` ENUM('small','large') NOT NULL DEFAULT 'small',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Gallery
-- --------------------------------------------------------
CREATE TABLE `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `image` VARCHAR(500) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Company Stats
-- --------------------------------------------------------
CREATE TABLE `stats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `years_experience` VARCHAR(50) NOT NULL,
  `happy_families` VARCHAR(50) NOT NULL,
  `completed_projects` VARCHAR(50) NOT NULL,
  `ongoing_projects` VARCHAR(50) NOT NULL,
  `land_delivered` VARCHAR(50) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Admin users (simple panel login)
-- --------------------------------------------------------
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- SEED DATA
-- --------------------------------------------------------

INSERT INTO `projects`
(`title`,`location`,`total_plots`,`property_type`,`available_size`,`price`,`features`,`possession`,`configuration`,`description`,`image`,`images`,`status`,`youtube_id`,`map_embed_url`,`created_at`,`updated_at`)
VALUES
('GEM FIELD','Kovilpalayam, Coimbatore','159 Plots','Plots','655 - 2259','₹12.25 Lakhs',
 '["Compound Wall","Bore Well","CCTV/ CAMERA","EB CONNECTION","PLAN APPROVAL","UG SUMP","SEPTIC TANK","FOOTBALL TURF","PLANTATION"]',
 'Jan, 2026','1, 2, 3 BHK','1, 2, 3 BHK Villas in Kovilpalayam, Coimbatore',
 '/assets/gemfield/main.jpeg',
 '["/assets/gemfield/main.jpeg","/assets/gemfield/1.jpeg","/assets/gemfield/2.jpeg"]',
 'ongoing','I-cs-FLvy9I',
 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3914.7418508229093!2d77.05094629999999!3d11.132593799999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8f9000ca9be7d%3A0x5365528cf9eb641c!2sGEM%20FIELD%20(Kovilpalayam)!5e0!3m2!1sen!2sin!4v1784541337127!5m2!1sen!2sin',
 '2026-08-07 06:00:00','2026-08-07 06:00:00'),

('MAASS GRAND','KURUMBAPALAYAM, Coimbatore','168 Plots','Plots','1188 - 3624','₹19.9 Lakhs',
 '["Avenue Trees","Children Play Area","Water Tank","Bore Well","EB Connection","UG SUMP","PLAN APPROVAL"]',
 'Jan, 2025','2 BHK Villa','2 BHK Villa in KURUMBAPALAYAM, Coimbatore',
 '/assets/massgrand/1.png',
 '["/assets/massgrand/1.png","/assets/massgrand/2.png"]',
 'ongoing','EGvv4nzIa8k',
 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3914.963889172814!2d77.03257119999999!3d11.116067400000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8f9cc42c929ff%3A0x8c140b499ca90331!2sMass%20Grand%20Kurumbapalayam!5e0!3m2!1sen!2sin!4v1784540929698!5m2!1sen!2sin',
 '2026-08-07 06:00:00','2026-08-07 06:00:00'),

('GRAND TOWN','Thennampalayam, Coimbatore','120 Plots','Ready to Move','588 - 2691','₹27.97 Lakhs',
 '["Compound Wall","Bore Well","CCTV/ CAMERA","EB CONNECTION","PLAN APPROVAL","UG SUMP","SEPTIC TANK","FOOTBALL TURF","PLANTATION"]',
 'Ready to Move','2, 3 BHK','2, 3 BHK Villas in Thennampalayam, Coimbatore',
 '/assets/grandtown/1.jpg',
 '["/assets/grandtown/1.jpg","/assets/grandtown/2.jpg"]',
 'ongoing','5ibfK03llLw',
 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3914.4563837367627!2d77.1090708!3d11.153805700000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8ff52f6a8dbd1%3A0x4a7eda65bf80ec50!2sGRAND%20TOWN%20(Coimbatore)!5e0!3m2!1sen!2sin!4v1784542270821!5m2!1sen!2sin',
 '2026-08-07 06:00:00','2026-08-07 06:00:00'),

('METRO GRAND','Kovilpalayam, Coimbatore','225 Plots','Plots','760 - 4203','₹7.95 Lakhs',
 '["COMPOUND WALL","BORE WELL","CCTV/ CAMERA","EB CONNECTION","PLAN APPROVAL","UG SUMP","SEPTIC TANK","FOOTBALL TURF","PLANTATION"]',
 'Ready to Move','2, 3, 4 BHK','Residential Land / Plot, 2, 3, 4 BHK Villas in Kovilpalayam, Coimbatore',
 '/assets/metrogrand/main.png',
 '["/assets/metrogrand/main.png","/assets/metrogrand/1.jpg","/assets/metrogrand/2.png","/assets/metrogrand/3.png"]',
 'ongoing','fll5RNAmXng',
 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3914.8127134564384!2d77.0697984!3d11.127322099999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8f964239403cf%3A0xc34049dc7bbdc2d0!2sMetro%20Grand%20Kovilpalayam!5e0!3m2!1sen!2sin!4v1784527394469!5m2!1sen!2sin',
 '2026-08-07 06:00:00','2026-08-07 06:00:00');

INSERT INTO `blogs`
(`title`,`summary`,`category`,`date`,`author`,`read_time`,`image`,`content`,`created_at`,`updated_at`)
VALUES
('The Art of Classic Architecture: Designing Homes that Stand the Test of Time',
 'Explore the elements of classic design and architecture that keep modern homes feeling elegant, comfortable, and timelessly luxurious.',
 'Design','July 10, 2026','Best Homes Developer','5 min read','/assets/blog/blog1.png',
 'Classic architecture is more than just a historical style; it is a philosophy of balance, symmetry, and proportion. At Best Homes Developers, we blend timeless design principles with modern living standards to create homes that feel elegant for generations.',
 '2026-07-10 09:00:00','2026-07-10 09:00:00'),
('Why Coimbatore is the Next Big Real Estate Hotspot',
 'An in-depth look at the infrastructure growth, economic stability, and rising demand that makes Coimbatore a prime destination for homebuyers and investors.',
 'Investment','June 28, 2026','Best Homes Developer','4 min read','/assets/blog/blog2.png',
 'Coimbatore, often dubbed the Manchester of South India, is experiencing a massive transformation. With expanding infrastructure, IT growth, and lifestyle amenities, plots and villas in Kovilpalayam and surrounding corridors are seeing strong demand.',
 '2026-06-28 09:00:00','2026-06-28 09:00:00');

INSERT INTO `testimonials`
(`name`,`role`,`location`,`rating`,`comment`,`avatar`,`video_url`,`created_at`,`updated_at`)
VALUES
('Dr. Karthik & Family','Homeowner at Gem Field','Coimbatore',5,
 'Best Home Developers built our dream villa with top quality and clear titles. The team was transparent from booking to handover.',
 '/assets/testimonials/user1.png','EGvv4nzIa8k','2026-08-01 12:00:00','2026-08-01 12:00:00'),
('Priya R','Plot Owner - Metro Grand','Coimbatore',5,
 'Smooth documentation and excellent amenities. Highly recommend for anyone looking for DTCP approved plots.',
 NULL,NULL,'2026-08-02 10:00:00','2026-08-02 10:00:00');

INSERT INTO `videos`
(`title`,`youtube_id`,`thumbnail`,`project_name`,`category`,`created_at`,`updated_at`)
VALUES
('Gem Field Grand Walkthrough','I-cs-FLvy9I','/assets/gemfield/main.jpeg','GEM FIELD','Walkthrough','2026-08-07 06:00:00','2026-08-07 06:00:00'),
('Mass Grand Project Tour','EGvv4nzIa8k','/assets/massgrand/1.png','MAASS GRAND','Drone View','2026-08-07 06:00:00','2026-08-07 06:00:00'),
('Grand Town Walkthrough','5ibfK03llLw','/assets/grandtown/1.jpg','GRAND TOWN','Walkthrough','2026-08-07 06:00:00','2026-08-07 06:00:00'),
('Metro Grand Site View','fll5RNAmXng','/assets/metrogrand/main.png','METRO GRAND','Drone View','2026-08-07 06:00:00','2026-08-07 06:00:00');

INSERT INTO `amenities`
(`title`,`image`,`size`,`created_at`,`updated_at`)
VALUES
('Swimming Pool','/assets/amenities/pool.jpg','large','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Children Play Area','/assets/amenities/play.jpg','small','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('CCTV Surveillance','/assets/amenities/cctv.jpg','small','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Landscaped Garden','/assets/amenities/garden.jpg','large','2026-08-10 12:00:00','2026-08-10 12:00:00');

INSERT INTO `gallery`
(`title`,`image`,`created_at`,`updated_at`)
VALUES
('Gem Field Exterior','/assets/gemfield/main.jpeg','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Mass Grand View','/assets/massgrand/1.png','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Grand Town Site','/assets/grandtown/1.jpg','2026-08-10 12:00:00','2026-08-10 12:00:00'),
('Metro Grand Entrance','/assets/metrogrand/main.png','2026-08-10 12:00:00','2026-08-10 12:00:00');

INSERT INTO `stats`
(`years_experience`,`happy_families`,`completed_projects`,`ongoing_projects`,`land_delivered`,`created_at`,`updated_at`)
VALUES
('15+','1000+','25+','4','5 Million+','2026-08-07 06:00:00','2026-08-07 06:00:00');

INSERT INTO `enquiries`
(`name`,`email`,`phone`,`purpose`,`project_name`,`message`,`status`,`created_at`,`updated_at`)
VALUES
('Anand R','anand.r@example.com','9843012345','Book Site Visit','METRO GRAND',
 'Looking to schedule a site visit this Saturday morning.','New','2026-08-07 10:15:00','2026-08-07 10:15:00');

INSERT INTO `contacts`
(`name`,`email`,`phone`,`subject`,`message`,`status`,`created_at`,`updated_at`)
VALUES
('Priya Dharshini','priya.d@gmail.com','9123456789','Pricing Inquiry for Mass Grand',
 'Can you send the complete price sheet for 3 BHK villas?','Unread','2026-08-07 11:20:00','2026-08-07 11:20:00');

-- password: admin123
INSERT INTO `admins` (`name`,`email`,`password`,`created_at`,`updated_at`)
VALUES
('Admin','admin@besthomes.com','$2y$10$VQY7tBe7.bsOq1CVb2XWvugXWrjy9ensUNq0IkW/XI4XSXsgDqshC','2026-08-07 06:00:00','2026-08-07 06:00:00');
