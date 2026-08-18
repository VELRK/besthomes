-- Add SEO settings to projects and blogs
USE `besthomes`;

ALTER TABLE `projects`
  ADD COLUMN `seo_title` VARCHAR(255) NULL AFTER `map_embed_url`,
  ADD COLUMN `seo_description` TEXT NULL AFTER `seo_title`,
  ADD COLUMN `seo_keywords` VARCHAR(500) NULL AFTER `seo_description`,
  ADD COLUMN `seo_slug` VARCHAR(255) NULL AFTER `seo_keywords`,
  ADD COLUMN `seo_canonical_url` VARCHAR(500) NULL AFTER `seo_slug`,
  ADD COLUMN `seo_robots` VARCHAR(100) NULL DEFAULT 'index,follow' AFTER `seo_canonical_url`,
  ADD COLUMN `seo_og_title` VARCHAR(255) NULL AFTER `seo_robots`,
  ADD COLUMN `seo_og_description` TEXT NULL AFTER `seo_og_title`,
  ADD COLUMN `seo_og_image` VARCHAR(500) NULL AFTER `seo_og_description`,
  ADD COLUMN `seo_head_tags` LONGTEXT NULL AFTER `seo_og_image`,
  ADD COLUMN `seo_header_scripts` LONGTEXT NULL AFTER `seo_head_tags`,
  ADD COLUMN `seo_footer_scripts` LONGTEXT NULL AFTER `seo_header_scripts`;

ALTER TABLE `blogs`
  ADD COLUMN `seo_title` VARCHAR(255) NULL AFTER `content`,
  ADD COLUMN `seo_description` TEXT NULL AFTER `seo_title`,
  ADD COLUMN `seo_keywords` VARCHAR(500) NULL AFTER `seo_description`,
  ADD COLUMN `seo_slug` VARCHAR(255) NULL AFTER `seo_keywords`,
  ADD COLUMN `seo_canonical_url` VARCHAR(500) NULL AFTER `seo_slug`,
  ADD COLUMN `seo_robots` VARCHAR(100) NULL DEFAULT 'index,follow' AFTER `seo_canonical_url`,
  ADD COLUMN `seo_og_title` VARCHAR(255) NULL AFTER `seo_robots`,
  ADD COLUMN `seo_og_description` TEXT NULL AFTER `seo_og_title`,
  ADD COLUMN `seo_og_image` VARCHAR(500) NULL AFTER `seo_og_description`,
  ADD COLUMN `seo_head_tags` LONGTEXT NULL AFTER `seo_og_image`,
  ADD COLUMN `seo_header_scripts` LONGTEXT NULL AFTER `seo_head_tags`,
  ADD COLUMN `seo_footer_scripts` LONGTEXT NULL AFTER `seo_header_scripts`;
