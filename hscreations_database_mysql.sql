-- ========================================================
-- HS Creations - 100% Schema-Accurate MySQL Database Dump
-- Generated: 2026-10-10 23:22:32
-- Fix: Matches exact columns (parent_id, icon, etc.)
-- ========================================================

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+00:00';

-- --------------------------------------------------------
-- Table: `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `users`
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES (1, 'HS Admin', 'admin@hscreations.com.au', NULL, '$2y$12$j66nSlIrjijP1851xksdRewjtCvRgQbRR8ge752Xwyj9GU7p/cQgW', 'huPIrYZDmcbFUCqz9wLIwvQfoQ4OjNrrXYltdYsbwGewiyHFDr35XOREf52P', '2026-09-14 15:01:15', '2026-09-14 15:01:15');

-- --------------------------------------------------------
-- Table: `password_reset_tokens`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `sessions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `cache`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `cache_locks`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `job_batches`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `failed_jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `categories`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `categories`
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (1, 'Business Cards & Flyers', 'business-cards-flyers', NULL, 'Fast turnaround business cards, flyers, and stationery printed and finished in our Rockdale & Riverwood workshops.', 'Business Card & Flyer Printing Sydney | HS Creations Rockdale & Riverwood', 'Premium business cards, flyers, and stationery in Sydney. Fast local turnaround in Rockdale, Riverwood & St George. Order online or visit our workshop.', 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80', 1, '2026-09-14 15:36:40', '2026-09-14 15:36:40', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (2, 'Banners, Posters & Stickers', 'banners-posters-stickers', NULL, 'Pull-up banners, outdoor vinyl banners, custom die-cut stickers, and large format posters.', 'Custom Banners, Posters & Stickers Sydney | Rockdale & Riverwood', 'High-resolution pull-up banners, vinyl banners, corflute signs and waterproof stickers printed locally in Sydney with fast pickup.', 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=800&q=80', 2, '2026-09-14 15:36:40', '2026-09-14 15:36:40', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (3, 'Shop Signage & Displays', 'shop-signage', NULL, 'Fascia signs, 3D fabricated lettering, lightbox signs, window graphics, and internal directional signage.', 'Shop Signage & Retail Displays Sydney | St George & Riverwood Signwriters', 'Transform your storefront with professional signage in Rockdale, Riverwood, and Sydney. Custom design, manufacturing, and on-site installation.', 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80', 3, '2026-09-14 15:36:40', '2026-09-14 15:36:40', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (4, 'Vehicle Branding & Graphics', 'vehicle-branding', NULL, 'Turn your car, van, ute, or fleet into a mobile billboard with spot graphics, one-way vision, and partial wraps.', 'Vehicle Signage & Car Wrapping Sydney | HS Creations St George', 'Commercial vehicle wraps, ute tray signage, and magnetic signs fitted at our Rockdale or Riverwood workshops.', 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80', 4, '2026-09-14 15:36:40', '2026-09-14 15:36:40', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (5, 'Custom Design & Branded Materials', 'custom-design', NULL, 'Full graphic design service, logo creation, brand identity packages, and custom promotional items.', 'Graphic Design & Branded Merchandise Sydney | HS Creations', 'Professional graphic design and bespoke branded materials tailored for Sydney small businesses. Meet with our designers in Rockdale or Riverwood.', 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80', 5, '2026-09-14 15:36:40', '2026-09-14 15:36:40', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (6, 'Real Estate', 'real-estate-signs', NULL, 'Corflute for-sale signs, open house A-frames, photo boards, and solar-illuminated window displays for real estate agencies.', 'Real Estate Signs Sydney | Corflute & Photo Boards | HS Creations', 'Fast turnaround real estate signs, corflute signboards, and open house A-frames manufactured in St George & Sydney.', NULL, 10, '2026-09-14 17:35:58', '2026-09-14 18:56:21', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (7, 'Retail & Shops', 'shop-signs', NULL, 'Storefront fascia signs, 3D fabricated lettering, illuminated lightboxes, and vibrant window decals for retail shops.', 'Retail Shop Signs & Storefront Displays Sydney | HS Creations', 'Custom 3D lettering, lightbox fascia signs, and window graphics designed and installed across Sydney.', NULL, 11, '2026-09-14 17:35:58', '2026-09-14 18:56:21', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (8, 'Trades & Construction', 'construction-signs', NULL, 'Site safety signs, perimeter fence banner mesh, hazard notices, and builders corflute boards compliant with Australian standards.', 'Construction Signs & Site Safety Banners Sydney | HS Creations', 'Heavy-duty construction safety signage, printed fence mesh, and danger corflutes for builders across Sydney.', NULL, 12, '2026-09-14 17:35:58', '2026-09-14 18:56:21', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (9, 'Election Signs', 'election-signs', NULL, 'High-volume corflute campaign signs, T-frame lawn signs, polling booth banners, and campaign promotional print.', 'Election Signs & Campaign Corflutes Sydney | HS Creations', 'Weatherproof UV-printed election corflutes and banners for Australian federal, state, and local council campaigns.', NULL, 13, '2026-09-14 17:35:58', '2026-09-14 17:35:58', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (10, 'Events & Expos', 'exhibition-displays', NULL, 'Premium pull-up banners, fabric media backdrops, exhibition display counters, and modular trade show booths.', 'Exhibition Displays & Trade Show Media Walls Sydney | HS Creations', 'Portable trade show displays, pull-up banners, and stretch fabric media walls for ICC Sydney and exhibitions.', NULL, 14, '2026-09-14 17:35:58', '2026-09-14 18:56:21', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (11, 'Corporate & Office', 'office-signs', NULL, 'Reception 3D logo plaques, frosted glass privacy film, meeting room door signs, and corporate directories.', 'Corporate Office Signs & Reception Plaques Sydney | HS Creations', 'Architectural office signage, frosted window film, and premium acrylic reception signs across Sydney.', NULL, 15, '2026-09-14 17:35:58', '2026-09-14 18:56:21', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (12, 'Schools & Education', 'school-signs', NULL, 'Wayfinding directories, campus entry monuments, sports house banners, and school event displays.', 'School Signs & Educational Campus Wayfinding Sydney | HS Creations', 'Durable school signage, campus directional wayfinding, and sports house banners for educational institutions.', NULL, 16, '2026-09-14 17:35:58', '2026-09-14 18:56:21', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (13, 'Sports Clubs', 'sports-clubs', NULL, 'Field perimeter sponsor boards, teardrop flags, club presentation media walls, and tournament signage.', 'Sports Club Signs & Sponsor Banners Sydney | HS Creations', 'Custom sports club banners, sponsor boards, and teardrop flags manufactured locally in St George.', NULL, 17, '2026-09-14 17:35:58', '2026-09-14 17:35:58', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (14, 'Tradespeople', 'tradespeople-signage', NULL, 'Ute tray signage, vehicle magnets, job site corflutes, and reflective hi-vis vehicle markings for trade contractors.', 'Tradespeople Vehicle Signs & Site Corflutes Sydney | HS Creations', 'Durable ute and van graphics, magnetic signs, and site corflutes built tough for Sydney tradies.', NULL, 18, '2026-09-14 17:35:58', '2026-09-14 17:35:58', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (15, 'Warehouse Signs', 'warehouse-signs', NULL, 'Aisle markers, anti-slip floor graphics, pallet racking labels, and loading dock safety signs.', 'Industrial Warehouse Signs & Floor Graphics Sydney | HS Creations', 'High-visibility warehouse signage, safety notices, and reflective markers for logistics and industrial facilities.', NULL, 19, '2026-09-14 17:35:58', '2026-09-14 17:35:58', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `meta_title`, `meta_description`, `image`, `sort_order`, `created_at`, `updated_at`, `icon`) VALUES (16, 'Hospitality & Cafes', 'hospitality-signage', NULL, 'Cafe pavement A-frames, illuminated takeaway menus, custom window frosting, and acrylic table QR stands.', 'Hospitality Signs & Cafe Pavement Displays Sydney | HS Creations', 'Eye-catching restaurant signage, illuminated menu boards, and pavement A-frames for Sydney hospitality venues.', NULL, 20, '2026-09-14 17:35:58', '2026-09-14 18:56:21', NULL);

-- --------------------------------------------------------
-- Table: `products`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sku` varchar(255) DEFAULT NULL,
  `is_custom_quote_only` tinyint(1) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `products`
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (1, 1, 'Premium Matte Business Cards (350gsm)', 'premium-matte-business-cards-350gsm', 'Heavyweight 350gsm artboard with a smooth, velvety matte cello glaze. Printed double-sided in high definition.', 'Our 350gsm Premium Matte Business Cards are the gold standard for Sydney professionals. Printed right here in our St George workshops on FSC-certified artboard, both sides are laminated with a tactile, anti-glare matte cello finish that resists fingerprints and scuffs. Standard Australian dimensions (90 x 55mm) fit perfectly in wallets and card holders.', 49, 'BC-MATTE-350', 0, 'Premium Matte Business Cards 350gsm | Fast Sydney Printing | HS Creations', 'Order 350gsm matte laminated business cards online. Standard Australian 90x55mm size. Collect in Rockdale or Riverwood, or fast courier across Sydney.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (2, 2, 'Heavy-Duty Corflute Signs (5mm Flute)', 'heavy-duty-corflute-signs-5mm', 'Weatherproof 5mm flute board printed with UV-stabilized inks. Available with rust-proof brass eyelets.', 'Engineered for Sydney job sites, real estate marketing, council campaigns, and outdoor events. Unlike cheap 3mm corflute that bends in the wind, our 5mm thick ribbed polypropylene boards provide rigidity and weather resistance. Printed directly with UV-cured inks that will not run or fade in Australian weather.', 28, 'SGN-CORF-5MM', 0, '5mm Corflute Signs Sydney | Construction & Real Estate Signs | HS Creations', 'Durable 5mm corflute printing in Rockdale and Riverwood. 600x450mm and 900x600mm with eyelets. Fast turnaround for trades and builders across Sydney.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (3, 2, 'Pull-Up Retractable Banners (850 x 2000mm)', 'pull-up-retractable-banners', 'Lightweight aluminium cassette with vibrant anti-curl satin film. Includes padded transport carry bag.', 'Instant brand presence for Sydney trade shows, retail showrooms, corporate conferences, and pop-up events. Our pull-up roll banners use high-grade anti-curl grey-back blockout film, ensuring your graphic stays flat and opaque without light shining through from behind. Assembles in under 30 seconds.', 129, 'BAN-PULLUP-8520', 0, 'Pull Up Banners Sydney | Retractable Roll Up Banners | HS Creations', 'Professional pull-up banners 850x2000mm printed in Sydney. Anti-curl satin graphic with padded carry bag. Collect in Rockdale or Riverwood.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (4, 2, 'Custom Die-Cut Vinyl Stickers & Labels', 'custom-die-cut-vinyl-stickers', 'Precision cut to any shape. 100% waterproof, UV-laminated outdoor vinyl that will not peel or fade.', 'Make your brand stick across Sydney. Ideal for product packaging, coffee cups, toolboxes, laptop stickers, and promotional giveaways. Printed on premium German monomeric vinyl with high-tack adhesive and your choice of protective gloss or satin-matte lamination.', 45, 'STK-DIECUT', 0, 'Custom Die Cut Stickers Sydney | Waterproof Vinyl Labels | HS Creations', 'Order custom vinyl stickers cut to any custom contour. UV resistant, waterproof, printed in Sydney. Fast pickup at Rockdale or Riverwood.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (5, 1, 'A4 Full Colour Marketing Flyers (150gsm Gloss)', 'a4-marketing-flyers-150gsm-gloss', 'Double-sided vibrant print on silky 150gsm gloss artpaper. Perfect for letterbox drops and point of sale.', 'Crisp photography and rich saturation printed on commercial digital presses. Whether you are running a restaurant promotion in Hurstville, a trade service launch in Rockdale, or a corporate mailer in Kogarah, our flyers present your business with impeccable clarity.', 110, 'FLY-A4-150', 0, 'A4 Flyer Printing Sydney | 150gsm Gloss Letterbox Flyers | HS Creations', 'High impact A4 full colour flyers printed double sided. Fast turnaround in St George Sydney. Collect in Rockdale or Riverwood.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (6, 3, '3D Fabricated Illuminated Shopfront Signs & Lightboxes', '3d-fabricated-illuminated-shopfront-signs', 'Custom 3D acrylic or aluminium letters with internal Samsung LED modules, aluminium composite fascias, and under-awning lightboxes.', 'Make your shopfront unmissable day and night. We custom fabricate 3D letters, halo-illuminated logos, edge-lit panels, and lightbox fascias for cafes, retail shops, medical clinics, and industrial units across Sydney. We handle everything from site measurements in St George to manufacturing in our Rockdale & Riverwood workshops, council DA submissions, and licensed installation.', 0, 'SGN-BESPOKE-3D', 1, 'Shopfront Signage Sydney | 3D Illuminated Letters & Lightboxes | HS Creations', 'Custom retail shopfront signage in Sydney. 3D fabricated lettering, under-awning signs, illuminated lightboxes. Measure, build, and install across St George.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (7, 4, 'Commercial Vehicle Branding & Partial Wraps', 'commercial-vehicle-branding-partial-wraps', 'Turn your work vehicle into your best salesperson with high-grade cast vinyl wraps, tailgate logos, and perforated one-way rear window vision.', 'We brand utes, vans, trailers, trucks, and company sales cars with precision-applied 3M / Avery Dennison premium vehicle cast films. Designed to withstand Sydney sun, stone chips, and automatic car washes. Installed in our temperature-controlled bays in Rockdale and Riverwood.', 0, 'VEH-WRAP-BESPOKE', 1, 'Vehicle Signage Sydney | Car Ute Van Wraps Rockdale & Riverwood | HS Creations', 'High quality vehicle signage and partial wraps in Sydney. Ute trays, van side panels, one-way window graphics. Fitted locally in St George.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (8, 3, 'Architectural Window Frosting & Privacy Decals', 'architectural-window-frosting-privacy-decals', 'Dusted crystal etched frosted films for office meeting rooms, medical suites, street-level retail privacy, and safety manifestation bands.', 'Enhance office elegance and fulfill Australian building code (AS 1428) glass safety manifestation compliance. Precision computer-cut with corporate logos, geometric patterns, or full privacy block panels. Professional on-site bubble-free installation throughout St George and Greater Sydney.', 0, 'SGN-FROSTING', 1, 'Window Frosting Sydney | Office Privacy Film & Manifestation | HS Creations', 'Custom etched glass frosting and privacy window films in Sydney. Ideal for offices, medical clinics, and retail shopfronts in Rockdale & Riverwood.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (9, 2, 'Outdoor Heavy-Duty Vinyl Banners (510gsm Welded)', 'outdoor-heavy-duty-vinyl-banners-510gsm', 'Tough 510gsm PVC banner fabric with heat-welded reinforced hems and rustproof nickel eyelets every 500mm.', 'Engineered to withstand high winds, intense Australian UV, and coastal Sydney rainstorms. Perfect for temporary storefront promotions, school sports events, construction fences, and market stalls. Printed with vibrant solvent outdoor inks that will not fade.', 79, 'BAN-VINYL-510', 0, 'Outdoor Vinyl Banners Sydney | Heavy Duty 510gsm Banners | HS Creations', 'Custom printed outdoor vinyl banners in Rockdale & Riverwood. Welded hems and eyelets included. Order online for fast Sydney dispatch.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (10, 3, 'Metal Face A-Frame Sandwich Board Sign (600x900mm)', 'metal-face-a-frame-sandwich-board-sign-600x900', 'Heavyweight black powder-coated steel frame with double-sided laminated graphics. Built for Sydney footpaths.', 'The definitive footpath marketing tool for Sydney cafes, retail shops, hair salons, and professional offices. Features a heavy-duty steel tubular frame that resists tipping over in the wind, a sturdy carry handle, and double-sided high-resolution vinyl graphics with protective UV overlaminate.', 165, 'AF-METAL-6090', 0, 'Metal Face A-Frame Signs Sydney | 600x900mm Sandwich Boards | HS Creations', 'Durable double-sided metal face A-frame signs in Sydney. 600x900mm footpath signs with protective UV laminate. Pick up in Rockdale or Riverwood.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (11, 1, 'Promotional Gloss Flyers & Menus (150gsm Artpaper)', 'promotional-gloss-flyers-menus-150gsm', 'Crisp full-colour commercial offset & digital flyer printing. Available in DL, A5, and A4 sizes with optional folding.', 'From letterbox drops and takeaway menus to corporate product sheets. Printed on FSC-certified 150gsm gloss artpaper that brings out rich colours and razor-sharp typography. Fast turnaround across our St George production hubs.', 69, 'FLY-GLOSS-150', 0, 'Flyer & Menu Printing Sydney | Fast A5, A4, DL Flyers | HS Creations', 'Affordable full-colour flyer and brochure printing in Rockdale and Riverwood. High definition 150gsm gloss stock. Same-week Sydney delivery.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `sku`, `is_custom_quote_only`, `meta_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES (12, 3, 'Ultra-Slim Snap-Frame Illuminated LED Lightbox', 'ultra-slim-snap-frame-illuminated-led-lightbox', 'Sleek 22mm anodised aluminium edge-lit frame with magnetic snap borders for instant poster changeovers.', 'Bright, energy-efficient edge-lit LED lightboxes for Sydney restaurants, real estate agencies, shopping centre kiosks, and corporate reception areas. Front-loading snap frame allows you to swap printed backlit film posters in seconds without tools.', 249, 'SGN-LIGHTBOX-SLIM', 0, 'Slim LED Lightboxes Sydney | Snap Frame Illuminated Poster Signs | HS Creations', 'Architectural slim LED lightboxes in A1 and A0 sizes. Front snap-frame for easy poster changes. Designed and built in Sydney by HS Creations.', 'published', '2026-09-14 15:36:40', '2026-09-14 15:36:40');

-- --------------------------------------------------------
-- Table: `product_variants`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT NULL,
  `attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attributes`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_variants_product_id_foreign` (`product_id`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `product_variants`
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (1, 1, '250 Cards - 90x55mm - Double Sided', 'BC-350-250', 49, NULL, '{"quantity":"250","size":"90x55mm","finish":"Matte Cello Double-Sided"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (2, 1, '500 Cards - 90x55mm - Double Sided', 'BC-350-500', 69, NULL, '{"quantity":"500","size":"90x55mm","finish":"Matte Cello Double-Sided"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (3, 1, '1000 Cards - 90x55mm - Double Sided', 'BC-350-1000', 99, NULL, '{"quantity":"1000","size":"90x55mm","finish":"Matte Cello Double-Sided"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (4, 1, '2000 Cards - 90x55mm - Double Sided', 'BC-350-2000', 169, NULL, '{"quantity":"2000","size":"90x55mm","finish":"Matte Cello Double-Sided"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (5, 2, '600 x 450mm - Single Sign (4 Eyelets)', 'CF-6045-1', 28, NULL, '{"size":"600x450mm","pack":"1 Pack","finishing":"4 Corner Eyelets"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (6, 2, '600 x 450mm - Pack of 5 Signs', 'CF-6045-5', 95, NULL, '{"size":"600x450mm","pack":"5 Pack","finishing":"4 Corner Eyelets"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (7, 2, '900 x 600mm - Single Sign (4 Eyelets)', 'CF-9060-1', 42, NULL, '{"size":"900x600mm","pack":"1 Pack","finishing":"4 Corner Eyelets"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (8, 2, '900 x 600mm - Pack of 5 Signs', 'CF-9060-5', 165, NULL, '{"size":"900x600mm","pack":"5 Pack","finishing":"4 Corner Eyelets"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (9, 3, 'Standard Silver Base (850 x 2000mm)', 'PUB-STD-850', 129, NULL, '{"size":"850x2000mm","base":"Standard Silver Dual Feet","material":"Anti-curl Satin Blockout"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (10, 3, 'Premium Teardrop Chrome Base (850 x 2000mm)', 'PUB-PREM-850', 169, NULL, '{"size":"850x2000mm","base":"Heavyweight Chrome Teardrop (Footless)","material":"Anti-curl Satin Blockout"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (11, 3, 'Double-Sided Retractable Banner (850 x 2000mm)', 'PUB-DBL-850', 229, NULL, '{"size":"850x2000mm","base":"Double-Sided Cassette","material":"Dual Anti-curl Satin Graphics"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (12, 4, '50mm Custom Shape - Pack of 100', 'STK-50-100', 45, NULL, '{"size":"Up to 50mm","quantity":"100","finish":"Gloss UV Laminate"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (13, 4, '75mm Custom Shape - Pack of 250', 'STK-75-250', 95, NULL, '{"size":"Up to 75mm","quantity":"250","finish":"Gloss or Matte UV Laminate"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (14, 4, '100mm Custom Shape - Pack of 500', 'STK-100-500', 160, NULL, '{"size":"Up to 100mm","quantity":"500","finish":"Gloss or Matte UV Laminate"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (15, 5, '500 Flyers - A4 - Double Sided', 'FLY-A4-500', 110, NULL, '{"size":"A4 (210x297mm)","quantity":"500","stock":"150gsm Gloss Artpaper"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (16, 5, '1000 Flyers - A4 - Double Sided', 'FLY-A4-1000', 145, NULL, '{"size":"A4 (210x297mm)","quantity":"1000","stock":"150gsm Gloss Artpaper"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (17, 5, '2500 Flyers - A4 - Double Sided', 'FLY-A4-2500', 235, NULL, '{"size":"A4 (210x297mm)","quantity":"2500","stock":"150gsm Gloss Artpaper"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (18, 9, '2000 x 1000mm (2x1m) - Welded Hems & Eyelets', 'VB-2X1', 79, NULL, '{"size":"2x1m (2000x1000mm)","material":"510gsm Heavy PVC","finishing":"Ropes & Eyelets Every 500mm"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (19, 9, '3000 x 1000mm (3x1m) - Welded Hems & Eyelets', 'VB-3X1', 119, NULL, '{"size":"3x1m (3000x1000mm)","material":"510gsm Heavy PVC","finishing":"Ropes & Eyelets Every 500mm"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (20, 9, '4000 x 1000mm (4x1m) - Welded Hems & Eyelets', 'VB-4X1', 159, NULL, '{"size":"4x1m (4000x1000mm)","material":"510gsm Heavy PVC","finishing":"Ropes & Eyelets Every 500mm"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (21, 10, 'Standard Metal Face A-Frame (600x900mm)', 'AF-STD-6090', 165, NULL, '{"size":"600x900mm","sides":"Double Sided Printed","frame":"Black Powdercoated Steel"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (22, 10, 'Heavy-Duty with Wheels (600x900mm)', 'AF-WHL-6090', 195, NULL, '{"size":"600x900mm","sides":"Double Sided Printed","frame":"Black Steel with Bottom Roll Wheels"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (23, 11, '500 DL Flyers (99x210mm) - Double Sided', 'FL-DL-500', 69, NULL, '{"size":"DL (99x210mm)","quantity":"500","stock":"150gsm Gloss Artpaper"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (24, 11, '1000 DL Flyers (99x210mm) - Double Sided', 'FL-DL-1000', 99, NULL, '{"size":"DL (99x210mm)","quantity":"1000","stock":"150gsm Gloss Artpaper"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (25, 11, '1000 A5 Flyers (148x210mm) - Double Sided', 'FL-A5-1000', 145, NULL, '{"size":"A5 (148x210mm)","quantity":"1000","stock":"150gsm Gloss Artpaper"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (26, 12, 'A1 Size (594 x 841mm) - Silver Anodised', 'LB-A1-SILV', 249, NULL, '{"size":"A1 (594x841mm)","illumination":"Edge-lit Samsung LED","frame":"Silver Anodised Aluminium 22mm"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `price`, `stock_quantity`, `attributes`, `created_at`, `updated_at`) VALUES (27, 12, 'A0 Size (841 x 1189mm) - Silver Anodised', 'LB-A0-SILV', 389, NULL, '{"size":"A0 (841x1189mm)","illumination":"Edge-lit Samsung LED","frame":"Silver Anodised Aluminium 28mm"}', '2026-09-14 15:36:40', '2026-09-14 15:36:40');

-- --------------------------------------------------------
-- Table: `product_images`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `product_images`;
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `product_images`
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 1, 'products/product-1.jpg', 'Premium Matte Business Cards 350gsm printed by HS Creations Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:14');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 2, 'products/product-2.jpg', 'Corflute 5mm outdoor signs printed in Rockdale Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:51');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 3, 'products/product-3.jpg', 'Retractable pull up banner stand display for trade shows Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:15');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 4, 'products/product-4.jpg', 'Custom die cut outdoor waterproof vinyl stickers Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:16');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 5, 'products/product-5.jpg', 'A4 gloss marketing promotional flyers printed Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:16');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 6, 'products/product-6.jpg', '3D illuminated acrylic storefront signage fabricated by HS Creations Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:17');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 7, 'products/product-7.jpg', 'Commercial van vehicle signage wrap installed in Riverwood Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:17');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 8, 'products/product-8.jpg', 'Architectural office glass window frosting installed Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:17');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 9, 'products/product-9.jpg', 'Heavy duty outdoor vinyl banner with eyelets printed in Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:18');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 10, 'products/product-10.jpg', 'Metal Face A-Frame sign board outside Sydney cafe', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:18');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (11, 11, 'products/product-11.jpg', 'Full colour gloss promotional flyers printed in Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:19');
INSERT INTO `product_images` (`id`, `product_id`, `path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (12, 12, 'products/product-12.jpg', 'Ultra-slim illuminated LED snap frame lightbox menu sign Sydney', 1, '2026-09-14 15:36:40', '2026-09-14 16:54:19');

-- --------------------------------------------------------
-- Table: `quote_requests`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `quote_requests`;
CREATE TABLE IF NOT EXISTS `quote_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `service_type` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `dimensions` varchar(255) DEFAULT NULL,
  `preferred_location` varchar(255) NOT NULL DEFAULT 'Rockdale',
  `file_upload_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `quote_requests`
INSERT INTO `quote_requests` (`id`, `customer_name`, `email`, `phone`, `service_type`, `description`, `dimensions`, `preferred_location`, `file_upload_path`, `status`, `created_at`, `updated_at`) VALUES (1, 'Anthony Maroun (St George Medical Centre)', 'anthony@stgeorgemedical.com.au', '0418 772 119', 'Shopfront Signage & LED Lightbox', 'Need illuminated 3D fabricated channel letters for our main medical centre façade on Princes Hwy Rockdale. Approx 6m width, warm white 4000K internal LEDs.', '6.0m x 0.9m fascia panel', 'Rockdale Workshop', NULL, 'new', '2026-09-14 13:38:57', '2026-09-14 16:38:57');
INSERT INTO `quote_requests` (`id`, `customer_name`, `email`, `phone`, `service_type`, `description`, `dimensions`, `preferred_location`, `file_upload_path`, `status`, `created_at`, `updated_at`) VALUES (2, 'Damian Brooks (Brooks Electrical & Solar)', 'damian@brookselectrical.com.au', '0421 990 443', 'Vehicle Wraps & Trade Fleet', 'Full side and rear branding for 3 Toyota Hilux dual-cab utes. High-vis safety chevron rear stripes and matte black company logo livery.', '3x Toyota Hilux 2024 Utes', 'Riverwood Workshop', NULL, 'new', '2026-09-14 08:38:57', '2026-09-14 16:38:57');
INSERT INTO `quote_requests` (`id`, `customer_name`, `email`, `phone`, `service_type`, `description`, `dimensions`, `preferred_location`, `file_upload_path`, `status`, `created_at`, `updated_at`) VALUES (3, 'Natasha Lin (Zenith Architectural Interiors)', 'natasha@zenithinteriors.com.au', '0433 118 774', 'Office Window Frosting & Safety Manifestation', 'Dusted crystal privacy frosting manifestation with laser-cut geometric pattern across 14 boardroom glass partitions in Hurstville commercial office.', '14 glass panels (each 2100x1200mm)', 'Rockdale Workshop', NULL, 'reviewing', '2026-09-13 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `quote_requests` (`id`, `customer_name`, `email`, `phone`, `service_type`, `description`, `dimensions`, `preferred_location`, `file_upload_path`, `status`, `created_at`, `updated_at`) VALUES (4, 'Brad Henderson (Southern Cross Construction)', 'brad@southerncrossconst.com.au', '0405 667 889', 'Corflute Construction Signs', 'Large run of UV flute site safety signage: 50x builder site signs, 20x danger hard-hat signs, and 4x mesh banner rolls (50m x 1.8m).', '50 corflutes + 4 banner mesh rolls', 'Riverwood Workshop', NULL, 'quoted', '2026-09-11 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `quote_requests` (`id`, `customer_name`, `email`, `phone`, `service_type`, `description`, `dimensions`, `preferred_location`, `file_upload_path`, `status`, `created_at`, `updated_at`) VALUES (5, 'Chloe D’Souza (Bespoke Florals & Events)', 'chloe@bespokeflorals.com.au', '0414 556 221', 'Custom Design & Merchandise', 'Luxury foil stamped gold packaging boxes, embossed swing tags, and 500 holographic die-cut circular stickers.', 'Custom packaging run', 'Rockdale Workshop', NULL, 'won', '2026-09-09 16:38:57', '2026-09-14 16:38:57');

-- --------------------------------------------------------
-- Table: `addresses`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `addresses`;
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `line1` varchar(255) NOT NULL,
  `line2` varchar(255) DEFAULT NULL,
  `suburb` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL DEFAULT 'NSW',
  `postcode` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `orders`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gst` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_address_id` bigint(20) unsigned DEFAULT NULL,
  `billing_address_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_method` varchar(255) NOT NULL DEFAULT 'pickup_rockdale',
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `stripe_payment_id` varchar(255) DEFAULT NULL,
  `customer_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_shipping_address_id_foreign` (`shipping_address_id`),
  KEY `orders_billing_address_id_foreign` (`billing_address_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_shipping_address_id_foreign` FOREIGN KEY (`shipping_address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_billing_address_id_foreign` FOREIGN KEY (`billing_address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `orders`
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `status`, `subtotal`, `gst`, `shipping_amount`, `total`, `shipping_address_id`, `billing_address_id`, `delivery_method`, `payment_status`, `stripe_payment_id`, `customer_notes`, `created_at`, `updated_at`) VALUES (1, NULL, 'HSC-2026-1092', 'Marcus Vance (Vance Plumbing St George)', 'marcus@vanceplumbing.com.au', '0412 998 123', 'in_production', 380, 38, 0, 418, NULL, NULL, 'Rockdale Workshop Pickup', 'paid_stripe_test', NULL, 'Need ready for trade van pickup Friday morning at Rockdale counter.', '2026-09-14 12:38:57', '2026-09-14 16:38:57');
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `status`, `subtotal`, `gst`, `shipping_amount`, `total`, `shipping_address_id`, `billing_address_id`, `delivery_method`, `payment_status`, `stripe_payment_id`, `customer_notes`, `created_at`, `updated_at`) VALUES (2, NULL, 'HSC-2026-1089', 'Elena Rostova (Luxe Dental Clinic)', 'elena@luxedental.com.au', '0423 445 678', 'ready_for_pickup', 540, 54, 0, 594, NULL, NULL, 'Riverwood Workshop Pickup', 'paid_stripe_test', NULL, 'Spot UV business cards for 3 practitioners + reception window decal.', '2026-09-13 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `status`, `subtotal`, `gst`, `shipping_amount`, `total`, `shipping_address_id`, `billing_address_id`, `delivery_method`, `payment_status`, `stripe_payment_id`, `customer_notes`, `created_at`, `updated_at`) VALUES (3, NULL, 'HSC-2026-1085', 'Tariq Al-Mansoor (Sydney Kebabs & Grills)', 'tariq@sydneykebabs.com.au', '0434 776 890', 'completed', 780, 78, 25, 883, NULL, NULL, 'Sydney Metro Courier', 'paid_stripe_test', NULL, 'Heavy-duty promotional vinyl banner + 2 outdoor A-Frames.', '2026-09-12 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `status`, `subtotal`, `gst`, `shipping_amount`, `total`, `shipping_address_id`, `billing_address_id`, `delivery_method`, `payment_status`, `stripe_payment_id`, `customer_notes`, `created_at`, `updated_at`) VALUES (4, NULL, 'HSC-2026-1081', 'Jason Miller (Kogarah Fitness Club)', 'jason@kogarahfitness.com.au', '0411 223 344', 'completed', 450, 45, 0, 495, NULL, NULL, 'Rockdale Workshop Pickup', 'paid_stripe_test', NULL, 'Promotional flyer bundles for local letterbox drop.', '2026-09-10 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `status`, `subtotal`, `gst`, `shipping_amount`, `total`, `shipping_address_id`, `billing_address_id`, `delivery_method`, `payment_status`, `stripe_payment_id`, `customer_notes`, `created_at`, `updated_at`) VALUES (5, NULL, 'HSC-2026-1077', 'Sarah Jennings (Boutique Cafe Hurstville)', 'sarah@boutiquecafe.com.au', '0450 112 334', 'completed', 320, 32, 0, 352, NULL, NULL, 'Riverwood Workshop Pickup', 'paid_cash', NULL, 'Custom coffee cup die-cut waterproof stickers.', '2026-09-08 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `status`, `subtotal`, `gst`, `shipping_amount`, `total`, `shipping_address_id`, `billing_address_id`, `delivery_method`, `payment_status`, `stripe_payment_id`, `customer_notes`, `created_at`, `updated_at`) VALUES (6, NULL, 'HSC-2026-1072', 'George Papas (Bexley Auto Electrics)', 'george@bexleyauto.com.au', '0408 334 556', 'pending', 290, 29, 0, 319, NULL, NULL, 'Rockdale Workshop Pickup', 'pending', NULL, 'Awaiting artwork file confirmation for fleet magnetic signs.', '2026-09-14 14:38:57', '2026-09-14 16:38:57');

-- --------------------------------------------------------
-- Table: `order_items`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_variant_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `variant_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `artwork_file_path` varchar(255) DEFAULT NULL,
  `options_summary` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_variant_id_foreign` (`product_variant_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `order_items`
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (1, 1, NULL, 'Corflute Site Signs (5mm)', '900x600mm / Pack of 10', 1, 260, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (2, 1, NULL, 'Premium Matt Cello Cards', '450gsm Velvet / 500 pack', 1, 120, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (3, 2, NULL, 'Premium Matt Cello Cards', '450gsm Spot UV / 1000 pack', 3, 180, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (4, 3, NULL, 'Heavy-Duty Vinyl Banner (510gsm)', '4000x1000mm / Welded Hems & Eyelets', 1, 340, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (5, 3, NULL, 'Metal Face A-Frame Sandwich Board', '600x900mm Double Sided Laminated', 2, 220, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (6, 4, NULL, 'Promotional Flyers & Brochures', 'A5 Full Colour / 5000 pack', 1, 450, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (7, 5, NULL, 'Custom Die-Cut Vinyl Stickers', '60mm Circle / 2000 pack Waterproof', 1, 320, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');
INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `artwork_file_path`, `options_summary`, `created_at`, `updated_at`) VALUES (8, 6, NULL, 'Vehicle Magnetics', '600x300mm Heavy-Duty Pair', 1, 290, NULL, 'Direct Factory Production', '2026-09-14 16:38:57', '2026-09-14 16:38:57');

-- --------------------------------------------------------
-- Table: `reviews`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `suburb` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `body` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `source` varchar(255) NOT NULL DEFAULT 'google',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_product_id_foreign` (`product_id`),
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `reviews`
INSERT INTO `reviews` (`id`, `product_id`, `customer_name`, `suburb`, `rating`, `body`, `is_approved`, `source`, `created_at`, `updated_at`) VALUES (1, 1, 'Marcus L.', 'Rockdale NSW', 5, 'Needed 1000 matte business cards printed within 24 hours for a networking conference in Sydney CBD. The team at Rockdale had them finished and boxed before lunch. Impeccable print quality and feel.', 1, 'google', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `reviews` (`id`, `product_id`, `customer_name`, `suburb`, `rating`, `body`, `is_approved`, `source`, `created_at`, `updated_at`) VALUES (2, 2, 'David T. (ProBuild Group)', 'Riverwood NSW', 5, 'We order all our site safety signs and builder corflutes from HS Creations Riverwood. Solid 5mm boards that actually hold up through rain and wind on our Kogarah construction site. Great local supplier.', 1, 'google', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `reviews` (`id`, `product_id`, `customer_name`, `suburb`, `rating`, `body`, `is_approved`, `source`, `created_at`, `updated_at`) VALUES (3, 3, 'Samantha K.', 'Hurstville NSW', 5, 'Ordered two pull-up banners for an expo at ICC Sydney. The anti-curl finish is real — they stood perfectly straight and the colours matched our brand hex codes exactly. Will definitely reorder.', 1, 'google', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `reviews` (`id`, `product_id`, `customer_name`, `suburb`, `rating`, `body`, `is_approved`, `source`, `created_at`, `updated_at`) VALUES (4, 6, 'Elias B. (Cafe & Bakery)', 'Kogarah NSW', 5, 'HS Creations built and installed our new 3D illuminated shopfront sign and under-awning lightbox. The team handled the measurement, design mockup, and installation seamlessly. Our shopfront looks incredible at night.', 1, 'google', '2026-09-14 15:36:41', '2026-09-14 15:36:41');
INSERT INTO `reviews` (`id`, `product_id`, `customer_name`, `suburb`, `rating`, `body`, `is_approved`, `source`, `created_at`, `updated_at`) VALUES (5, 7, 'Andrew N.', 'Bexley NSW', 5, 'Had our two electrical trade vans signed with spot graphics and one-way rear window vision. Dropped them off in Riverwood and picked them up that afternoon. Clean installation with zero bubbles.', 1, 'google', '2026-09-14 15:36:41', '2026-09-14 15:36:41');

-- --------------------------------------------------------
-- Table: `blog_posts`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `body` longtext NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `author` varchar(255) NOT NULL DEFAULT 'HS Creations Team',
  `read_time` varchar(255) NOT NULL DEFAULT '4 min read',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_posts_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `blog_posts`
INSERT INTO `blog_posts` (`id`, `title`, `slug`, `excerpt`, `body`, `cover_image`, `meta_title`, `meta_description`, `published_at`, `author`, `read_time`, `created_at`, `updated_at`) VALUES (1, 'Business Card Size & Finish Guide (Australia)', 'business-card-size-and-finish-guide-australia', 'The standard Australian business card size is 90mm x 55mm. Learn the differences between 350gsm and 450gsm stocks, and matte vs gloss cello vs spot UV.', '<h2>What is the standard business card size in Australia?</h2>
<p>The standard business card size in Australia is <strong>90mm x 55mm</strong> (width x height), with a standard print artwork canvas size of 96mm x 61mm to incorporate a 3mm external bleed on all edges. While international cards (such as US standard 89 x 51mm or credit card size 85.6 x 53.98mm) exist, 90 x 55mm is universally expected by Australian professionals and fits all Australian business card holders and wallets.</p>

<h2>Choosing the right card weight: 350gsm vs 450gsm</h2>
<p>In Australian commercial printing, "gsm" stands for grams per square metre:</p>
<ul>
    <li><strong>350gsm Artboard:</strong> The reliable industry standard. Sturdy, cost-effective, and ideal for high-volume networking, trades, real estate agents, and service businesses.</li>
    <li><strong>450gsm Deluxe Board:</strong> A substantially heavier card with virtually zero bend. Recommended for luxury real estate, legal firms, medical specialists, and executive branding.</li>
</ul>

<h2>Matte Cello vs Gloss Cello vs Spot UV Glaze</h2>
<p>Lamination (known as cello-glazing in the print trade) seals the paper fibers and shields your cards from moisture and pocket wear:</p>
<ul>
    <li><strong>Matte Cello:</strong> Provides a soft, non-reflective, modern aesthetic. High tactile feel without glare. Easy to read under bright office lighting.</li>
    <li><strong>Gloss Cello:</strong> Deepens color saturation, makes photographs pop with high contrast, and delivers a shiny, high-energy finish.</li>
    <li><strong>Spot UV:</strong> A clear, raised high-gloss lacquer applied exclusively over your logo or key text elements against a matte background, creating a premium textural contrast.</li>
</ul>

<h2>Fast Local Pickup in Sydney</h2>
<p>Need business cards printed urgently? HS Creations operates full production lines at both our <strong>Rockdale (438 Princes Hwy)</strong> and <strong>Riverwood (74A Belmore Rd)</strong> facilities, offering standard 24–48 hour turnaround with express same-day dispatch available upon request.</p>', 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80', 'Business Card Size & Finish Guide Australia | HS Creations Sydney', 'What is standard business card size in Australia? Learn why 90x55mm is the benchmark, 350gsm vs 450gsm, and matte vs gloss cello coatings.', '2026-09-04 15:36:40', 'HS Creations Print Team', '4 min read', '2026-09-14 15:36:40', '2026-09-14 15:36:40');
INSERT INTO `blog_posts` (`id`, `title`, `slug`, `excerpt`, `body`, `cover_image`, `meta_title`, `meta_description`, `published_at`, `author`, `read_time`, `created_at`, `updated_at`) VALUES (2, 'Corflute vs Foamex vs Aluminium Composite: Which Sign Material for Outdoor Use in Sydney?', 'corflute-vs-foamex-vs-aluminium-composite-outdoor-signs-sydney', 'Comparing Corflute (corrugated plastic), Foamex (PVC foam board), and ACM (Aluminium Composite Material) for Sydney weather, durability, and cost.', '<h2>Which sign material is best for outdoor use in Sydney?</h2>
<p>For permanent outdoor signage in Sydney, <strong>Aluminium Composite Material (ACM / Alupanel)</strong> is the superior choice, lasting 5 to 10+ years without warping under intense UV and coastal humidity. For temporary construction or event signage lasting under 12 months, <strong>5mm Corflute</strong> is the most cost-effective solution.</p>

<h2>Material Comparison: Corflute vs Foamex vs ACM</h2>
<table class="w-full text-left border-collapse border border-gray-200 my-4">
    <thead>
        <tr class="bg-gray-100">
            <th class="border p-2">Material</th>
            <th class="border p-2">Expected Outdoor Life</th>
            <th class="border p-2">Rigidity</th>
            <th class="border p-2">Best For</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="border p-2 font-semibold">Corflute (5mm)</td>
            <td class="border p-2">6 to 18 months</td>
            <td class="border p-2">Lightweight / flexible</td>
            <td class="border p-2">Building sites, real estate, directional signs</td>
        </tr>
        <tr>
            <td class="border p-2 font-semibold">Foamex (PVC 5mm-10mm)</td>
            <td class="border p-2">1 to 3 years</td>
            <td class="border p-2">Smooth / semi-rigid</td>
            <td class="border p-2">Under-awning signs, exhibitions, sheltered outdoor</td>
        </tr>
        <tr>
            <td class="border p-2 font-semibold">Aluminium Composite (3mm ACM)</td>
            <td class="border p-2">5 to 10+ years</td>
            <td class="border p-2">Ultra-rigid / flat</td>
            <td class="border p-2">Shopfront fascias, factory signs, roadside billboards</td>
        </tr>
    </tbody>
</table>

<h2>How Sydney Climate Affects Sign Lifespan</h2>
<p>Sydney experiences high ultraviolet solar radiation during summer coupled with coastal sea salt spray across the St George and Botany Bay corridor (Rockdale, Kogarah, Brighton-Le-Sands). Cheap PVC and unlaminated vinyl will crack and yellow within six months. At HS Creations, every outdoor sign is printed with outdoor solvent/UV inks and finished with polymeric UV cast over-laminates to guarantee color fastness.</p>', 'https://images.unsplash.com/photo-1791467602863-6629da20248e?q=80&w=1217&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'Corflute vs Foamex vs Aluminium Composite Outdoor Signs Sydney', 'Which sign material lasts longest in Sydney? Direct comparison between Corflute, Foamex, and Aluminium Composite (ACM) for durability and cost.', '2026-09-08 15:36:40', 'HS Creations Signage Engineers', '5 min read', '2026-09-14 15:36:40', '2026-10-10 22:39:24');
INSERT INTO `blog_posts` (`id`, `title`, `slug`, `excerpt`, `body`, `cover_image`, `meta_title`, `meta_description`, `published_at`, `author`, `read_time`, `created_at`, `updated_at`) VALUES (3, 'How Much Does Shopfront Signage Cost in Sydney? (2026 Price Guide)', 'how-much-does-shopfront-signage-cost-sydney-price-guide', 'Average retail shopfront signage in Sydney ranges between $1,200 and $8,500+ depending on whether you choose flat ACM panels, 3D fabricated lettering, or illuminated LED lightboxes.', '<h2>How much does retail shopfront signage cost in Sydney?</h2>
<p>In 2026, a standard retail shopfront sign in Sydney typically costs between <strong>$1,200 and $3,500</strong> for a non-illuminated Aluminium Composite (ACM) fascia sign, and between <strong>$3,500 and $9,500+</strong> for custom 3D fabricated lettering with internal LED illumination, including professional installation.</p>

<h2>Detailed Shopfront Signage Pricing Breakdown</h2>
<ul>
    <li><strong>Aluminium Composite (ACM) Fascia Panels:</strong> $1,200 – $2,800. The standard for modern strip shops and commercial units across Rockdale, Hurstville, and Riverwood.</li>
    <li><strong>Under-Awning Double-Sided Lightboxes:</strong> $1,400 – $2,600. Essential for catching pedestrian foot traffic walking down high-traffic strips like Belmore Road or Princes Highway.</li>
    <li><strong>3D Fabricated Acrylic Letters:</strong> $2,200 – $4,800. Raised letters (30mm to 100mm return) creating dramatic architectural depth.</li>
    <li><strong>Halo-Lit or Face-Lit LED Channel Letters:</strong> $4,200 – $9,800+. High-impact night visibility using low-voltage weatherproof Samsung LED modules.</li>
    <li><strong>Window Graphics & One-Way Vision:</strong> $350 – $1,200. Cost-effective branding and sun-glare control.</li>
</ul>

<h2>Factors That Influence Your Signage Quote</h2>
<ol>
    <li><strong>Working at Heights:</strong> Signs requiring scissor lifts or boom lifts on busy roads (like Princes Hwy Rockdale) require traffic control permits and elevated work equipment.</li>
    <li><strong>Electrical Connection:</strong> Existing power points on your fascia will minimize electrician fees.</li>
    <li><strong>Local Council Regulations:</strong> Bayside Council (Rockdale) and Georges River Council (Riverwood/Hurstville) have specific heritage and illumination guidelines for shopfront signs.</li>
</ol>

<h2>Get an Exact Quote for Your Store</h2>
<p>HS Creations offers complimentary on-site measurement and visual mockup proposals for businesses throughout St George and Southern Sydney. Contact our team today on <strong>(02) 8033 7339</strong> or use our online custom quote builder.</p>', 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1200&q=80', 'How Much Does Shopfront Signage Cost in Sydney? 2026 Price Guide', 'Real 2026 pricing guide for Sydney shopfront signage, 3D illuminated letters, lightboxes, and ACM fascia signs in Rockdale, Riverwood and St George.', '2026-09-12 15:36:40', 'HS Creations Estimation Team', '6 min read', '2026-09-14 15:36:40', '2026-09-14 15:36:40');

-- --------------------------------------------------------
-- Table: `pages`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pages`;
CREATE TABLE IF NOT EXISTS `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `body` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: `settings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `settings`
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (1, 'general', 'announcement_enabled', '1', 'boolean', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (2, 'general', 'announcement_text', 'Free Factory Pickup | Fast Sydney Metro Delivery', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (3, 'general', 'announcement_link', '/locations', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (4, 'general', 'hero_badge', 'Two Sydney Workshops — Rockdale & Riverwood', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (5, 'general', 'hero_heading', 'Quality Printing & Custom Signage, Crafted Locally in Sydney.', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (6, 'general', 'hero_subheading', 'From 24-hour business cards and UV corflute site signs to 3D illuminated shopfront fascias and commercial vehicle wraps. Order online or visit our St George workshops.', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (7, 'general', 'hero_cta_primary_label', 'Explore Products & Pricing →', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (8, 'general', 'hero_cta_primary_url', '/products', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (9, 'general', 'hero_cta_secondary_label', 'Request Custom Sign Quote', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (10, 'general', 'hero_cta_secondary_url', '/quote', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (11, 'general', 'hero_image', 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (12, 'general', 'hero_callout_title', 'In-House Manufacturing', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (13, 'general', 'hero_callout_subtitle', 'Princes Hwy & Belmore Rd', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (14, 'general', 'hero_callout_desc', 'High-definition flatbed UV printing, digital cutting, CNC acrylic routing, and vehicle wrap bays.', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (15, 'general', 'promo_banner_enabled', '1', 'boolean', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (16, 'general', 'promo_banner_badge', 'Limited Time Sydney Tradie Special', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (17, 'general', 'promo_banner_title', 'Commercial Vehicle Decals + 5 High-Impact Corflute Site Signs Package', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (18, 'general', 'promo_banner_desc', 'Complete outdoor branding package for Sydney contractors & builders. Weather-resistant UV laminate.', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (19, 'general', 'promo_banner_button_text', 'Request Package Quote →', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (20, 'general', 'promo_banner_button_url', '/quote', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (21, 'general', 'contact_phone_primary', '(02) 8033 7339', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (22, 'general', 'contact_phone_secondary', '(02) 9007 6009', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (23, 'footer', 'contact_email', 'info@hscreations.com.au', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (24, 'general', 'abn_number', '45 628 912 345', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (25, 'footer', 'rockdale_address', '438 Princes Highway, Rockdale NSW 2216', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (26, 'footer', 'rockdale_phone', '(02) 8033 7339', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (27, 'general', 'rockdale_hours', 'Mon–Fri: 8:30 AM – 5:30 PM | Sat: 9:00 AM – 1:00 PM', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (28, 'general', 'rockdale_map_url', 'https://maps.google.com/?q=438+Princes+Highway+Rockdale+NSW+2216', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (29, 'general', 'rockdale_description', 'Serving Rockdale, Kogarah, Brighton-Le-Sands, Arncliffe, and St George. Customer parking and pickup counter on Princes Highway.', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (30, 'footer', 'riverwood_address', '74A Belmore Road, Riverwood NSW 2210', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (31, 'footer', 'riverwood_phone', '(02) 9007 6009', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (32, 'general', 'riverwood_hours', 'Mon–Fri: 8:30 AM – 5:30 PM | Sat: 9:00 AM – 1:00 PM', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (33, 'general', 'riverwood_map_url', 'https://maps.google.com/?q=74A+Belmore+Road+Riverwood+NSW+2210', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (34, 'general', 'riverwood_description', 'Serving Riverwood, Peakhurst, Padstow, Punchbowl, and Canterbury-Bankstown. Drive-in vehicle branding bay on Belmore Road.', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (35, 'general', 'site_name', 'HS Creations', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (36, 'general', 'site_tagline', 'Design • Print • Web • Sign', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (37, 'footer', 'footer_bio', 'Commercial printing, retail shop signage, 3D lettering, and vehicle wraps crafted across our two Sydney production facilities in Rockdale and Riverwood.', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (38, 'footer', 'copyright_text', '© 2026 HS Creations. All rights reserved. ', 'text', '2026-09-14 15:36:16', '2026-09-25 21:55:11');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (39, 'footer', 'social_facebook', 'https://www.facebook.com/hscreations1', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (40, 'footer', 'social_instagram', 'https://www.instagram.com/hscreations_aus', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (41, 'footer', 'social_tiktok', 'https://www.tiktok.com/@hscreations_aus', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (42, 'footer', 'social_linkedin', NULL, 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:51');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (43, 'footer', 'payment_methods_text', 'Prices include Australian GST (10%). Secure checkout via Stripe.', 'text', '2026-09-14 15:36:16', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (44, 'general', 'seo_meta_title_template', '{title} | HS Creations Sydney Print & Signage', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (45, 'general', 'seo_default_title', 'HS Creations | Printing & Signage Rockdale & Riverwood ', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (46, 'general', 'seo_default_description', 'Business cards, banners, stickers, shop signage and vehicle branding. Two Sydney locations in Rockdale and Riverwood. Fast turnaround, local St George service.', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (47, 'general', 'seo_og_image', 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (48, 'general', 'seo_google_verification', 'google-site-verification-hscreations-sydney-2026', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (49, 'general', 'seo_price_range', '$$', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (50, 'general', 'seo_area_served', 'Rockdale, Riverwood, Kogarah, Hurstville, Bexley, Peakhurst, Beverly Hills, St George, Sydney', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (51, 'general', 'analytics_ga4_id', 'G-HSCREATIONS', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (52, 'general', 'analytics_gtm_id', NULL, 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (53, 'general', 'custom_head_scripts', '<!-- HS Creations Custom Analytics Script Injection -->', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (54, 'general', 'custom_body_scripts', NULL, 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (55, 'general', 'robots_txt_custom', 'User-agent: *
Allow: /
Disallow: /admin
Disallow: /livewire
Disallow: /checkout
Disallow: /cart

# AI Crawlers for Local & Conversational Search
User-agent: GPTBot
Allow: /

User-agent: ClaudeBot
Allow: /

User-agent: PerplexityBot
Allow: /

Sitemap: https://hscreations.com.au/sitemap.xml', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (56, 'general', 'llms_txt_custom', '# HS Creations — Sydney Print & Signage AI Directory
> In-house manufacturing in Rockdale (Princes Hwy) & Riverwood (Belmore Rd).

## Core Services
1. Commercial Business Cards & Flyers (350gsm - 450gsm)
2. Outdoor Heavy-Duty Vinyl Banners & Metal A-Frames
3. Corflute Construction, Trade & Real Estate Signs
4. Custom Die-Cut Waterproof Vinyl Stickers & Product Labels
5. 3D Fabricated Acrylic & LED Illuminated Shopfront Fascias
6. Commercial Vehicle Wraps, Ute Trays & One-Way Window Vision

## Locations & Direct Contact
- Rockdale Facility: 438 Princes Hwy, Rockdale NSW 2216. Phone: 02 8033 7339.
- Riverwood Facility: 74A Belmore Rd, Riverwood NSW 2210. Phone: 02 9007 6009.
- Web: https://hscreations.com.au | Email: info@hscreations.com.au
- Catalog: https://hscreations.com.au/products', 'text', '2026-09-14 15:36:16', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (57, 'general', 'site_logo', '/images/logo.png', 'text', '2026-09-14 16:07:51', '2026-09-14 16:15:54');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (58, 'general', 'hero_images', '["hero\/hero-slide-1.jpg","hero\/hero-slide-2.jpg"]', 'json', '2026-09-14 16:54:20', '2026-09-14 17:03:55');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (59, 'general', 'hero_slide_interval', '5', 'text', '2026-09-14 16:54:20', '2026-09-14 17:19:43');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (60, 'general', 'hero_slider_autoplay', '1', 'boolean', '2026-09-14 17:03:55', '2026-09-14 17:19:43');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (61, 'general', 'hero_slides', '[{"image":"hero\/hero-slide-1.jpg","title":"In-House Manufacturing","subtitle":"Princes Hwy & Belmore Rd","description":"High-definition flatbed UV printing, digital cutting, CNC acrylic routing, and vehicle wrap bays."},{"image":"hero\/hero-slide-2.jpg","title":"Fleet Vehicle Wraps","subtitle":"Drive-In Climate Bays","description":"Full commercial van wraps, one-way vision window film, and reflective hi-vis safety markings."}]', 'json', '2026-09-14 17:06:49', '2026-09-14 17:19:43');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (62, 'industry', 'industry_section_enabled', '1', 'boolean', '2026-09-14 17:35:58', '2026-09-14 17:35:58');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (63, 'industry', 'industry_section_title', 'Products By Category', 'text', '2026-09-14 17:35:58', '2026-09-14 17:47:55');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (64, 'industry', 'industry_section_subtitle', 'Browse our comprehensive commercial print and custom signage catalog', 'text', '2026-09-14 17:35:58', '2026-09-14 17:47:55');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (65, 'industry', 'industry_section_theme', 'light', 'text', '2026-09-14 17:35:58', '2026-09-14 18:56:21');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (66, 'industry', 'industry_cards', '[{"title":"Retail & Shops","icon":"shop","url":"\/products\/shop-signs","is_active":true},{"title":"Corporate & Office","icon":"office","url":"\/products\/office-signs","is_active":true},{"title":"Trades & Construction","icon":"construction","url":"\/products\/construction-signs","is_active":true},{"title":"Real Estate","icon":"real-estate","url":"\/products\/real-estate-signs","is_active":true},{"title":"Events & Expos","icon":"exhibition","url":"\/products\/exhibition-displays","is_active":true},{"title":"Fleet & Transport","icon":"vehicle","url":"\/products\/vehicle-branding","is_active":true},{"title":"Schools & Education","icon":"school","url":"\/products\/school-signs","is_active":true},{"title":"Hospitality & Cafes","icon":"hospitality","url":"\/products\/hospitality-signage","is_active":true}]', 'json', '2026-09-14 17:35:58', '2026-09-14 18:56:21');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (67, 'general', 'about_title', 'About HS Creations', 'text', '2026-09-25 20:13:46', '2026-09-25 20:13:47');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (68, 'footer', 'footer_rockdale_title', 'Rockdale Workshop:', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (69, 'footer', 'footer_riverwood_title', 'Riverwood Workshop:', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (70, 'footer', 'footer_services_title', 'What We Do', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (71, 'footer', 'footer_services_links', '[{"label":"Business Cards & Stationery","url":"\/products\/business-cards-flyers"},{"label":"Corflute Signs & Pull-up Banners","url":"\/products\/banners-posters-stickers"},{"label":"Custom Die-Cut Vinyl Stickers","url":"\/products\/banners-posters-stickers"},{"label":"3D Fabricated Shopfront Signage","url":"\/services\/shop-signage"},{"label":"Illuminated LED Lightboxes","url":"\/services\/shop-signage"},{"label":"Commercial Vehicle Wraps & Ute Signage","url":"\/services\/vehicle-branding"},{"label":"Office Window Frosting & Privacy Decals","url":"\/services\/shop-signage"}]', 'json', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (72, 'footer', 'footer_services_cta_label', 'Request Bespoke Installation Quote', 'text', '2026-09-25 21:54:33', '2026-09-25 21:56:24');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (73, 'footer', 'footer_services_cta_url', '/quote', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (74, 'footer', 'footer_areas_title', 'St George & Sydney Areas', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (75, 'footer', 'footer_areas_subtitle', 'Local factory pickup, mobile installation teams, and courier delivery throughout:', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (76, 'footer', 'footer_areas_suburbs', '["Rockdale 2216","Riverwood 2210","Kogarah 2217","Hurstville 2220","Bexley 2207","Peakhurst 2210","Beverly Hills 2209","Kingsgrove 2208","Penshurst 2222","Carlton 2218","Arncliffe 2205","Sydney CBD"]', 'json', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (77, 'footer', 'footer_areas_link_label', 'View comprehensive service map & turnaround', 'text', '2026-09-25 21:54:33', '2026-09-25 21:56:00');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (78, 'footer', 'footer_areas_link_url', '/locations', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (79, 'footer', 'footer_hours_title', 'Production Hours', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (80, 'footer', 'footer_hours_mon_fri_label', 'Monday – Friday:', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (81, 'footer', 'footer_hours_mon_fri', '8:30 AM – 5:30 PM', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (82, 'footer', 'footer_hours_sat_label', 'Saturday:', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (83, 'footer', 'footer_hours_sat', '9:00 AM – 1:00 PM', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (84, 'footer', 'footer_hours_sun_label', 'Sunday:', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (85, 'footer', 'footer_hours_sun', 'Closed (Online open 24/7)', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (86, 'footer', 'footer_payments_title', 'Secure Payments', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (87, 'footer', 'footer_payment_badges', '["Visa","Mastercard"]', 'json', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (88, 'footer', 'footer_social_title', 'Connect With Us', 'text', '2026-09-25 21:54:33', '2026-09-25 21:54:33');
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES (89, 'footer', 'footer_legal_links', '[{"label":"About Us","url":"\/about"},{"label":"Workshops","url":"\/locations"},{"label":"Custom Quotes","url":"\/quote"},{"label":"llms.txt","url":"\/llms.txt"},{"label":"Sitemap","url":"\/sitemap.xml"}]', 'json', '2026-09-25 21:54:33', '2026-09-25 21:54:33');

-- --------------------------------------------------------
-- Table: `migrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for `migrations`
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_09_14_000001_create_hs_creations_tables', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_09_14_000002_create_settings_table', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_09_14_173707_add_icon_to_categories_table', 3);

SET FOREIGN_KEY_CHECKS=1;
