-- Car Drive Management - Criar tabela de uploads
-- Execute este SQL no phpMyAdmin ou outro gerenciador de banco de dados

CREATE TABLE IF NOT EXISTS `wp_car_drive_uploads` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `entity_type` varchar(50) NOT NULL,
    `entity_id` bigint(20) unsigned NOT NULL,
    `file_type` varchar(50) NOT NULL DEFAULT 'document',
    `file_name` varchar(255) NOT NULL,
    `file_path` varchar(500) NOT NULL,
    `file_url` varchar(500) NOT NULL,
    `file_size` bigint(20) unsigned DEFAULT 0,
    `mime_type` varchar(100) DEFAULT NULL,
    `uploaded_by` bigint(20) unsigned NOT NULL,
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `entity_type_id` (`entity_type`, `entity_id`),
    KEY `uploaded_by` (`uploaded_by`),
    KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;