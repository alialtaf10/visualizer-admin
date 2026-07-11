-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table visualizer_backend.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `user_role` varchar(255) DEFAULT NULL,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `tenant_name` varchar(255) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `event_type` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `entity_type` varchar(255) DEFAULT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `entity_name` varchar(255) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `request_method` varchar(255) DEFAULT NULL,
  `request_url` varchar(255) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `is_critical` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_created_at_index` (`user_id`,`created_at`),
  KEY `activity_logs_tenant_id_created_at_index` (`tenant_id`,`created_at`),
  KEY `activity_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  KEY `activity_logs_action_event_type_index` (`action`,`event_type`),
  KEY `activity_logs_created_at_index` (`created_at`),
  CONSTRAINT `activity_logs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.activity_logs: ~4 rows (approximately)
INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `user_email`, `user_role`, `tenant_id`, `tenant_name`, `action`, `event_type`, `description`, `entity_type`, `entity_id`, `entity_name`, `old_values`, `new_values`, `changes`, `ip_address`, `user_agent`, `request_method`, `request_url`, `metadata`, `is_critical`, `created_at`, `updated_at`) VALUES
	(1, NULL, NULL, NULL, NULL, NULL, NULL, 'create', 'User', 'Created new User: Super Admin', 'App\\Models\\User', 1, 'Super Admin', NULL, '{"name":"Super Admin","email":"super@sash.com","password":"$2y$12$vAEJdb\\/p1ZPXHyKiZPo1w.1zooiymxH2CZ6bZWVtbxvL10Tu3RNHq","role_id":1,"status":"active","updated_at":"2026-05-06 10:02:12","created_at":"2026-05-06 10:02:12","id":1}', NULL, '127.0.0.1', 'Symfony', 'GET', 'http://localhost:8000', NULL, 0, '2026-05-06 17:02:13', '2026-05-06 17:02:13'),
	(2, NULL, NULL, NULL, NULL, NULL, NULL, 'create', 'Tenant', 'Created new Tenant: Demo Manufacturer', 'App\\Models\\Tenant', 1, 'Demo Manufacturer', NULL, '{"name":"Demo Manufacturer","type":"Manufacturer","plan_id":2,"status":"active","settings":"{\\"theme\\":\\"dark\\"}","updated_at":"2026-05-06 10:02:13","created_at":"2026-05-06 10:02:13","id":1}', NULL, '127.0.0.1', 'Symfony', 'GET', 'http://localhost:8000', NULL, 0, '2026-05-06 17:02:13', '2026-05-06 17:02:13'),
	(3, NULL, NULL, NULL, NULL, 1, NULL, 'create', 'User', 'Created new User: Jane Admin', 'App\\Models\\User', 2, 'Jane Admin', NULL, '{"name":"Jane Admin","email":"admin@demo.com","password":"$2y$12$AQ9Cc\\/qpnPObc4v41btww.gVnMbu.Bdd0imHDAdNQEpOD0hp9NVd6","tenant_id":1,"role_id":2,"status":"active","updated_at":"2026-05-06 10:02:14","created_at":"2026-05-06 10:02:14","id":2}', NULL, '127.0.0.1', 'Symfony', 'GET', 'http://localhost:8000', NULL, 0, '2026-05-06 17:02:14', '2026-05-06 17:02:14'),
	(4, NULL, NULL, NULL, NULL, 1, NULL, 'create', 'User', 'Created new User: John Sales', 'App\\Models\\User', 3, 'John Sales', NULL, '{"name":"John Sales","email":"sales@demo.com","password":"$2y$12$\\/FC.iDn\\/rq4lVvLAZCN4NuGxGAQ3se\\/BsutNk\\/9zHMa33gZQGED7q","tenant_id":1,"role_id":3,"status":"active","updated_at":"2026-05-06 10:02:14","created_at":"2026-05-06 10:02:14","id":3}', NULL, '127.0.0.1', 'Symfony', 'GET', 'http://localhost:8000', NULL, 0, '2026-05-06 17:02:14', '2026-05-06 17:02:14');

-- Dumping structure for table visualizer_backend.attachments
CREATE TABLE IF NOT EXISTS `attachments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `config` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`config`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attachments_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `attachments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.attachments: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.cache: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.cache_locks: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('Product Group') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `categories_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.categories: ~2 rows (approximately)
INSERT INTO `categories` (`id`, `tenant_id`, `name`, `type`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'Standard Systems', 'Product Group', '2026-05-06 17:02:13', '2026-05-06 17:02:13'),
	(2, 1, 'Casement Windows', 'Product Group', '2026-05-06 17:02:15', '2026-05-06 17:02:15');

-- Dumping structure for table visualizer_backend.designs
CREATE TABLE IF NOT EXISTS `designs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `design_name` varchar(255) NOT NULL,
  `material` varchar(255) NOT NULL,
  `base_price` decimal(12,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `dimensions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`dimensions`)),
  `design_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`design_data`)),
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `designs_tenant_id_foreign` (`tenant_id`),
  KEY `designs_user_id_foreign` (`user_id`),
  CONSTRAINT `designs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `designs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.designs: ~3 rows (approximately)
INSERT INTO `designs` (`id`, `tenant_id`, `user_id`, `design_name`, `material`, `base_price`, `total_price`, `dimensions`, `design_data`, `status`, `created_at`, `updated_at`) VALUES
	(1, 1, 2, 'Victorian Vertical Slider', 'uPVC (White Woodgrain)', 450.00, 525.00, '{"width":1200,"height":2100,"unit":"mm"}', '{"type":"Vertical Slider","hardware":{"finish":"Chrome","style":"Heritage"},"glazing":"Double Glazed (A Rated)","horns":"Run-through"}', 'saved', '2026-05-06 17:02:20', '2026-05-06 17:02:20'),
	(2, 1, 2, 'Edwardian Bay Window', 'uPVC (Anthracite Grey)', 850.00, 1100.00, '{"width":2400,"height":1500,"unit":"mm"}', '{"type":"Bay Window","hardware":{"finish":"Black","style":"Modern"},"glazing":"Triple Glazed (Security Plus)","sash_count":3}', 'ordered', '2026-05-06 17:02:21', '2026-05-06 17:02:21'),
	(3, 1, 2, 'Modern French Doors', 'Aluminium (Matte Black)', 1200.00, 1550.00, '{"width":1800,"height":2100,"unit":"mm"}', '{"type":"French Doors","hardware":{"finish":"Brushed Brass","style":"Architectural"},"glazing":"Toughened Laminate","locking":"Multi-point Hook Lock"}', 'saved', '2026-05-06 17:02:21', '2026-05-06 17:02:21');

-- Dumping structure for table visualizer_backend.drafts
CREATE TABLE IF NOT EXISTS `drafts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `project_ref` varchar(255) DEFAULT NULL,
  `design_data` longtext NOT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `is_ordered` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `drafts_tenant_id_foreign` (`tenant_id`),
  KEY `drafts_user_id_foreign` (`user_id`),
  CONSTRAINT `drafts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `drafts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.drafts: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.integrations
CREATE TABLE IF NOT EXISTS `integrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `api_key` varchar(255) DEFAULT NULL,
  `webhook_url` varchar(255) DEFAULT NULL,
  `field_mapping` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`field_mapping`)),
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `integrations_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `integrations_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.integrations: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.jobs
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

-- Dumping data for table visualizer_backend.jobs: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.job_batches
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

-- Dumping data for table visualizer_backend.job_batches: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.migrations: ~20 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_04_22_071501_create_roles_table', 1),
	(5, '2026_04_22_071737_create_plans_table', 1),
	(6, '2026_04_22_071816_create_tenants_table', 1),
	(7, '2026_04_22_071850_create_modules_table', 1),
	(8, '2026_04_22_071920_create_tenant_module_table', 1),
	(9, '2026_04_22_071959_add_tenant_id_to_users_table', 1),
	(10, '2026_04_22_072031_create_categories_table', 1),
	(11, '2026_04_22_072102_create_products_table', 1),
	(12, '2026_04_22_072131_create_drafts_table', 1),
	(13, '2026_04_22_095355_create_activity_logs_table', 1),
	(14, '2026_05_05_100000_add_status_and_type_to_products_table', 1),
	(15, '2026_05_05_100001_create_visualizer_sessions_table', 1),
	(16, '2026_05_06_090646_create_designs_table', 1),
	(17, '2026_05_06_092456_create_plan_module_table', 1),
	(18, '2026_05_06_095554_add_is_active_to_plans_table', 1),
	(19, '2026_05_06_100123_make_tenant_id_nullable_in_inventory_tables', 1),
	(20, '2026_05_06_101828_add_images_to_products_table', 2),
	(21, '2026_05_06_102733_create_settings_table', 3),
	(22, '2026_05_11_100902_create_attachments_table', 4),
	(23, '2026_05_11_103422_create_business_expansion_tables', 5);

-- Dumping structure for table visualizer_backend.modules
CREATE TABLE IF NOT EXISTS `modules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `modules_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.modules: ~4 rows (approximately)
INSERT INTO `modules` (`id`, `name`, `slug`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, '3D Visualizer', 'visualizer', 1, '2026-05-06 17:02:11', '2026-05-06 17:02:11'),
	(2, 'Quoting', 'quoting', 1, '2026-05-06 17:02:12', '2026-05-06 17:02:12'),
	(3, 'Manufacturing', 'manufacturing', 1, '2026-05-06 17:02:12', '2026-05-06 17:02:12'),
	(4, 'Inventory', 'inventory', 1, '2026-05-06 17:02:12', '2026-05-06 17:02:12');

-- Dumping structure for table visualizer_backend.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.photo_overlays
CREATE TABLE IF NOT EXISTS `photo_overlays` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `draft_id` bigint(20) unsigned NOT NULL,
  `original_photo` varchar(255) NOT NULL,
  `perspective_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`perspective_data`)),
  `rendered_output` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `photo_overlays_draft_id_foreign` (`draft_id`),
  CONSTRAINT `photo_overlays_draft_id_foreign` FOREIGN KEY (`draft_id`) REFERENCES `drafts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.photo_overlays: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.plans
CREATE TABLE IF NOT EXISTS `plans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `monthly_price` decimal(10,2) NOT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.plans: ~2 rows (approximately)
INSERT INTO `plans` (`id`, `name`, `monthly_price`, `features`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Basic', 99.00, '{"max_users":5}', 1, '2026-05-06 17:02:11', '2026-05-06 17:02:11'),
	(2, 'Pro', 299.00, '{"max_users":20}', 1, '2026-05-06 17:02:11', '2026-05-06 17:02:11');

-- Dumping structure for table visualizer_backend.plan_module
CREATE TABLE IF NOT EXISTS `plan_module` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `plan_id` bigint(20) unsigned NOT NULL,
  `module_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `plan_module_plan_id_foreign` (`plan_id`),
  KEY `plan_module_module_id_foreign` (`module_id`),
  CONSTRAINT `plan_module_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `plan_module_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.plan_module: ~6 rows (approximately)
INSERT INTO `plan_module` (`id`, `plan_id`, `module_id`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, NULL, NULL),
	(2, 1, 2, NULL, NULL),
	(3, 2, 1, NULL, NULL),
	(4, 2, 2, NULL, NULL),
	(5, 2, 3, NULL, NULL),
	(6, 2, 4, NULL, NULL);

-- Dumping structure for table visualizer_backend.pricing_matrices
CREATE TABLE IF NOT EXISTS `pricing_matrices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `width` decimal(10,2) NOT NULL,
  `height` decimal(10,2) NOT NULL,
  `cost` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pricing_matrices_tenant_id_foreign` (`tenant_id`),
  KEY `pricing_matrices_product_id_foreign` (`product_id`),
  CONSTRAINT `pricing_matrices_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pricing_matrices_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.pricing_matrices: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `base_price` decimal(12,2) NOT NULL,
  `material` enum('uPVC','Aluminium','Timber') NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `config_options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`config_options`)),
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_tenant_id_foreign` (`tenant_id`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.products: ~2 rows (approximately)
INSERT INTO `products` (`id`, `tenant_id`, `category_id`, `name`, `type`, `base_price`, `material`, `status`, `config_options`, `images`, `created_at`, `updated_at`) VALUES
	(1, NULL, 1, 'Global Aluminium Door', 'Door', 1200.00, 'Aluminium', 'active', NULL, NULL, '2026-05-06 17:02:13', '2026-05-06 17:02:13'),
	(2, 1, 2, 'Classic uPVC Casement', 'Window', 4.00, 'uPVC', 'active', '{"sizes":["600x900","900x1200"],"colors":["White","Anthracite"]}', '["assets\\/product-images\\/1778496158_6a01b29eb20ee.jpeg"]', '2026-05-06 17:02:15', '2026-05-11 17:42:38');

-- Dumping structure for table visualizer_backend.product_finishes
CREATE TABLE IF NOT EXISTS `product_finishes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `markup_flat` decimal(12,2) NOT NULL DEFAULT 0.00,
  `markup_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_finishes_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `product_finishes_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.product_finishes: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.quote_documents
CREATE TABLE IF NOT EXISTS `quote_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `draft_id` bigint(20) unsigned NOT NULL,
  `type` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'generated',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quote_documents_draft_id_foreign` (`draft_id`),
  CONSTRAINT `quote_documents_draft_id_foreign` FOREIGN KEY (`draft_id`) REFERENCES `drafts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.quote_documents: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.roles: ~2 rows (approximately)
INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
	(1, 'super_admin', '2026-05-06 17:02:11', '2026-05-06 17:02:11'),
	(2, 'tenant_admin', '2026-05-06 17:02:11', '2026-05-06 17:02:11'),
	(3, 'sales', '2026-05-06 17:02:11', '2026-05-06 17:02:11');

-- Dumping structure for table visualizer_backend.sessions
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

-- Dumping data for table visualizer_backend.sessions: ~2 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('jba0cPQtCYL64pUdN5NDOdd1DNuPur5clT8SrOep', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRVNkOGxjaW5DS2FORDE4U1BUUWpIU1Z2NG12ZXprTDZPNTI0cmZYRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90ZW5hbnQvcHJvZHVjdHMiO3M6NToicm91dGUiO3M6MjE6InRlbmFudC5wcm9kdWN0cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1778496483),
	('vCHQzwE0JMluQSKCVMZqY2ZGSpjYJcT3Md5dBSla', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiY2pVeDluUzYxTzJDejJZbTB2SXFJWUFxMDhkdFdCaHFqRUdyOXlkRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90ZW5hbnQvcHJvZHVjdHMiO3M6NToicm91dGUiO3M6MjE6InRlbmFudC5wcm9kdWN0cy5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1778064188);

-- Dumping structure for table visualizer_backend.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.settings: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.sundries
CREATE TABLE IF NOT EXISTS `sundries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit_type` varchar(255) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `auto_trigger_rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`auto_trigger_rules`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sundries_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `sundries_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.sundries: ~0 rows (approximately)

-- Dumping structure for table visualizer_backend.tenants
CREATE TABLE IF NOT EXISTS `tenants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `type` enum('Manufacturer','Installer','Distributor') NOT NULL,
  `plan_id` bigint(20) unsigned NOT NULL,
  `status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tenants_plan_id_foreign` (`plan_id`),
  CONSTRAINT `tenants_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.tenants: ~0 rows (approximately)
INSERT INTO `tenants` (`id`, `name`, `type`, `plan_id`, `status`, `settings`, `created_at`, `updated_at`) VALUES
	(1, 'Demo Manufacturer', 'Manufacturer', 2, 'active', '{"theme":"dark"}', '2026-05-06 17:02:13', '2026-05-06 17:02:13');

-- Dumping structure for table visualizer_backend.tenant_module
CREATE TABLE IF NOT EXISTS `tenant_module` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `module_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_module_tenant_id_foreign` (`tenant_id`),
  KEY `tenant_module_module_id_foreign` (`module_id`),
  CONSTRAINT `tenant_module_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tenant_module_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.tenant_module: ~3 rows (approximately)
INSERT INTO `tenant_module` (`id`, `tenant_id`, `module_id`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, NULL, NULL),
	(2, 1, 2, NULL, NULL),
	(3, 1, 3, NULL, NULL);

-- Dumping structure for table visualizer_backend.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_tenant_id_foreign` (`tenant_id`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.users: ~3 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `tenant_id`, `role_id`, `status`) VALUES
	(1, 'Super Admin', 'super@sash.com', NULL, '$2y$12$vAEJdb/p1ZPXHyKiZPo1w.1zooiymxH2CZ6bZWVtbxvL10Tu3RNHq', NULL, '2026-05-06 17:02:12', '2026-05-06 17:02:12', NULL, 1, 'active'),
	(2, 'Jane Admin', 'admin@demo.com', NULL, '$2y$12$AQ9Cc/qpnPObc4v41btww.gVnMbu.Bdd0imHDAdNQEpOD0hp9NVd6', NULL, '2026-05-06 17:02:14', '2026-05-06 17:02:14', 1, 2, 'active'),
	(3, 'John Sales', 'sales@demo.com', NULL, '$2y$12$/FC.iDn/rq4lVvLAZCN4NuGxGAQ3se/BsutNk/9zHMa33gZQGED7q', NULL, '2026-05-06 17:02:14', '2026-05-06 17:02:14', 1, 3, 'active');

-- Dumping structure for table visualizer_backend.visualizer_sessions
CREATE TABLE IF NOT EXISTS `visualizer_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `token` varchar(64) NOT NULL,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `visualizer_sessions_token_unique` (`token`),
  KEY `visualizer_sessions_tenant_id_foreign` (`tenant_id`),
  KEY `visualizer_sessions_user_id_foreign` (`user_id`),
  KEY `visualizer_sessions_product_id_foreign` (`product_id`),
  CONSTRAINT `visualizer_sessions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `visualizer_sessions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `visualizer_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table visualizer_backend.visualizer_sessions: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
