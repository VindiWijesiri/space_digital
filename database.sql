-- ============================================================
-- Space Digital - Social Media Marketing Agency
-- Database Schema for phpMyAdmin / MySQL 8.0+ / MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS `space_digital`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `space_digital`;

-- ------------------------------------------------------------
-- Table: inquiries
-- Stores all client inquiries & quote requests from the website
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `business_name` VARCHAR(150) DEFAULT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `social_link` VARCHAR(255) DEFAULT NULL,
  `service_interest` VARCHAR(150) NOT NULL,
  `platforms` VARCHAR(255) DEFAULT NULL,
  `plan_type` VARCHAR(80) DEFAULT 'Custom Inquiry',
  `message` TEXT NOT NULL,
  `whatsapp_url` TEXT DEFAULT NULL,
  `status` ENUM('new', 'contacted', 'in_progress', 'completed', 'archived') NOT NULL DEFAULT 'new',
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: services
-- Stores agency services & deliverables
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(150) NOT NULL,
  `summary` TEXT NOT NULL,
  `features_json` JSON NOT NULL,
  `note` VARCHAR(255) DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`slug`, `title`, `summary`, `features_json`, `note`, `sort_order`) VALUES
('social-media-management', 'Social Media Management', 'Keep your social channels active and consistent with planned content and professional page support.', '["Monthly content planning", "Post and story scheduling", "Caption and hashtag writing", "Page and profile management", "Community and message monitoring, where included in the selected plan"]', NULL, 1),
('social-media-content-creation', 'Social Media Content Creation', 'Create content that presents your business clearly and professionally.', '["Promotional artwork and graphics", "Reels and short-form video editing", "Product and service promotions", "Campaign and seasonal content", "Captions and calls to action"]', NULL, 2),
('digital-advertising-support', 'Digital Advertising Support', 'Promote selected products, services, or offers through social media advertising.', '["Campaign planning and setup", "Audience and placement selection", "Ad creative preparation", "Campaign monitoring", "Performance summaries"]', 'Advertising costs and service fees are quoted separately where applicable.', 3),
('branding-and-design', 'Branding and Design', 'Give your business a consistent look across digital and print materials.', '["Logo design", "Business cards", "Social media covers and profile graphics", "Price lists and promotional posters", "Branded templates and marketing materials"]', NULL, 4),
('video-editing', 'Video Editing', 'Turn your footage and ideas into clear, engaging social media videos.', '["Reels and short-form edits", "Promotional video editing", "Text, captions, and subtitles", "Basic colour and sound adjustments", "Format versions for selected platforms"]', NULL, 5),
('social-media-strategy', 'Social Media Strategy', 'Get a clearer plan for what to post, where to post, and how to communicate with your audience.', '["Platform recommendations", "Content themes and campaign ideas", "Posting guidance", "Brand communication support", "Review of existing social media pages"]', NULL, 6)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `summary` = VALUES(`summary`), `features_json` = VALUES(`features_json`), `note` = VALUES(`note`);

-- ------------------------------------------------------------
-- Table: faqs
-- Stores frequently asked questions
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`) VALUES
(1, 'How do I get a price?', 'Send us the platforms you use and the services you need. We’ll share the relevant price or prepare a quotation.', 1),
(2, 'What information should I send?', 'Usually, we need your business name, service details, logo, social media links, preferred style, and any photos or videos you want us to use.', 2),
(3, 'Do you create the content?', 'Yes. Content creation is available depending on the service or package selected. We’ll confirm the deliverables before starting.', 3),
(4, 'How long does delivery take?', 'Delivery time depends on the type and quantity of work. We’ll confirm the expected timeline when your order is approved.', 4),
(5, 'Can I request changes?', 'Revision terms vary by service. The number of included revisions and any additional charges should be confirmed in your quotation.', 5),
(6, 'Do you need to share my account password?', 'Only provide the access needed for the agreed work. We’ll explain the access requirements before starting. Never send passwords through public forms or social media comments.', 6),
(7, 'Do you run paid advertisements?', 'Advertising support is available. The advertising budget and agency service fee should be confirmed separately before the campaign begins.', 7),
(8, 'Do you guarantee a particular number of followers, sales, or views?', 'Results vary by audience, platform, content, budget, and other factors. We don’t promise specific sales or reach outcomes.', 8),
(9, 'How can I place an order?', 'Contact Space Digital with your requirements. We’ll confirm the service, price, timeline, and payment instructions before proceeding.', 9)
ON DUPLICATE KEY UPDATE `question` = VALUES(`question`), `answer` = VALUES(`answer`);
