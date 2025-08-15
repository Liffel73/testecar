-- Car Drive Management System Backup
-- Created: 2025-08-05 10:39:26
-- Type: full
-- Version: 2.1.0

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET AUTOCOMMIT = 0;
START TRANSACTION;

-- Table structure for `wp_car_drive_profiles`
DROP TABLE IF EXISTS `wp_car_drive_profiles`;
CREATE TABLE `wp_car_drive_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `permissions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Data for table `wp_car_drive_profiles`
INSERT INTO `wp_car_drive_profiles` (`id`, `name`, `description`, `permissions`, `created_at`, `updated_at`) VALUES ('1', 'Administrador', 'Acesso total ao sistema', '{\"empresas\":[\"create\",\"read\",\"update\",\"delete\"],\"motoristas\":[\"create\",\"read\",\"update\",\"delete\"],\"veiculos\":[\"create\",\"read\",\"update\",\"delete\"],\"passageiros\":[\"create\",\"read\",\"update\",\"delete\"],\"rotas\":[\"create\",\"read\",\"update\",\"delete\"],\"orcamentos\":[\"create\",\"read\",\"update\",\"delete\"],\"dashboard\":[\"read\"],\"relatorios\":[\"read\"]}', '2025-07-27 15:02:21', '2025-07-27 15:02:21');
INSERT INTO `wp_car_drive_profiles` (`id`, `name`, `description`, `permissions`, `created_at`, `updated_at`) VALUES ('2', 'Gerente', 'Gerenciamento de operações', '{\"motoristas\":[\"create\",\"read\",\"update\"],\"veiculos\":[\"create\",\"read\",\"update\"],\"passageiros\":[\"create\",\"read\",\"update\"],\"rotas\":[\"create\",\"read\",\"update\",\"delete\"],\"orcamentos\":[\"create\",\"read\",\"update\"],\"dashboard\":[\"read\"],\"relatorios\":[\"read\"]}', '2025-07-27 15:02:21', '2025-07-27 15:02:21');
INSERT INTO `wp_car_drive_profiles` (`id`, `name`, `description`, `permissions`, `created_at`, `updated_at`) VALUES ('3', 'Motorista', 'Acesso limitado para motoristas', '{\"rotas\":[\"read\"],\"passageiros\":[\"read\"],\"dashboard\":[\"read\"]}', '2025-07-27 15:02:21', '2025-07-27 15:02:21');

-- Table structure for `wp_car_drive_empresas`
DROP TABLE IF EXISTS `wp_car_drive_empresas`;
CREATE TABLE `wp_car_drive_empresas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cnpj` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `endereco` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `razao_social` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nome_fantasia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `inscricao_estadual` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `complemento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bairro` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cidade` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cep` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `horario_funcionamento` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cnpj` (`cnpj`),
  KEY `idx_cnpj` (`cnpj`),
  KEY `idx_ativo` (`ativo`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `wp_car_drive_empresas`
INSERT INTO `wp_car_drive_empresas` (`id`, `nome`, `cnpj`, `email`, `telefone`, `endereco`, `ativo`, `created_at`, `updated_at`, `razao_social`, `nome_fantasia`, `inscricao_estadual`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `horario_funcionamento`) VALUES ('1', '', '12345678000195', 'contato@exemplo.com', '(11) 1234-5678', 'Rua Exemplo, 123', '1', '2025-08-01 09:05:22', '2025-08-01 09:05:22', 'Transporte Exemplo Ltda', 'Exemplo Express', NULL, NULL, NULL, NULL, 'São Paulo', 'SP', '01234567', NULL);
INSERT INTO `wp_car_drive_empresas` (`id`, `nome`, `cnpj`, `email`, `telefone`, `endereco`, `ativo`, `created_at`, `updated_at`, `razao_social`, `nome_fantasia`, `inscricao_estadual`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `horario_funcionamento`) VALUES ('2', '', '98765432000123', 'vinimol_5@hotmail.com', '(11) 9999-8888', 'Rua Benedito Antônio de Souza', '1', '2025-08-01 12:05:28', '0000-00-00 00:00:00', 'Teste AJAX Ltda', 'AJAX Test', '', '22', '', 'Centro', 'Jacareí', 'SP', '12308-210', '');

-- Table structure for `wp_car_drive_motoristas`
DROP TABLE IF EXISTS `wp_car_drive_motoristas`;
CREATE TABLE `wp_car_drive_motoristas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpf` varchar(14) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cnh` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `endereco` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `data_admissao` date DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `categoria_cnh` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_vencimento_cnh` date NOT NULL,
  `numero` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `complemento` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bairro` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cidade` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cep` varchar(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disponivel` tinyint(1) DEFAULT '1',
  `disponivel_de` datetime DEFAULT NULL,
  `disponivel_ate` datetime DEFAULT NULL,
  `observacoes` text COLLATE utf8mb4_unicode_ci,
  `observacoes_disponibilidade` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cnh` (`cnh`),
  UNIQUE KEY `cpf` (`cpf`),
  KEY `idx_cpf` (`cpf`),
  KEY `idx_cnh` (`cnh`),
  KEY `idx_empresa` (`empresa_id`),
  KEY `idx_ativo` (`ativo`),
  KEY `idx_created` (`created_at`),
  KEY `empresa_id` (`empresa_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `wp_car_drive_motoristas`
INSERT INTO `wp_car_drive_motoristas` (`id`, `nome`, `cpf`, `cnh`, `telefone`, `email`, `empresa_id`, `ativo`, `created_at`, `updated_at`, `endereco`, `data_nascimento`, `data_admissao`, `user_id`, `categoria_cnh`, `data_vencimento_cnh`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `disponivel`, `disponivel_de`, `disponivel_ate`, `observacoes`, `observacoes_disponibilidade`) VALUES ('1', 'João da Silva', '12345678901', '123456789', '(11) 99999-9999', 'joao@exemplo.com', '1', '1', '2025-08-01 09:05:22', '2025-08-01 09:05:22', '', NULL, NULL, NULL, '', '0000-00-00', '', NULL, '', '', '', '', '1', NULL, NULL, NULL, NULL);

-- Table structure for `wp_car_drive_veiculos`
DROP TABLE IF EXISTS `wp_car_drive_veiculos`;
CREATE TABLE `wp_car_drive_veiculos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `marca` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ano` int(11) NOT NULL,
  `placa` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chassi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `renavam` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `status` enum('ativo','manutencao','inativo') COLLATE utf8mb4_unicode_ci DEFAULT 'ativo',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `cor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacidade` int(3) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `capacidade_passageiros` int(11) NOT NULL,
  `capacidade_carga` decimal(8,2) DEFAULT NULL,
  `tipo_combustivel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `consumo_medio` decimal(5,2) DEFAULT NULL,
  `data_aquisicao` date DEFAULT NULL,
  `valor_aquisicao` decimal(10,2) DEFAULT NULL,
  `observacoes` text COLLATE utf8mb4_unicode_ci,
  `documentos_vencimento` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `placa` (`placa`),
  UNIQUE KEY `placa_2` (`placa`),
  UNIQUE KEY `chassi` (`chassi`),
  UNIQUE KEY `renavam` (`renavam`),
  KEY `idx_placa` (`placa`),
  KEY `idx_chassi` (`chassi`),
  KEY `idx_empresa` (`empresa_id`),
  KEY `idx_status` (`status`),
  KEY `idx_renavam` (`renavam`),
  KEY `idx_created` (`created_at`),
  KEY `empresa_id` (`empresa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for `wp_car_drive_passageiros`
DROP TABLE IF EXISTS `wp_car_drive_passageiros`;
CREATE TABLE `wp_car_drive_passageiros` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `cpf` varchar(14) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `endereco` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `numero` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `complemento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `bairro` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `cidade` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `estado` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `cep` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `observacoes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `ativo` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `empresa_id` (`empresa_id`),
  KEY `cpf` (`cpf`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_rotas`
DROP TABLE IF EXISTS `wp_car_drive_rotas`;
CREATE TABLE `wp_car_drive_rotas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `motorista_id` bigint(20) unsigned NOT NULL,
  `veiculo_id` bigint(20) unsigned NOT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `origem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `destino` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `data_saida` datetime NOT NULL,
  `data_chegada` datetime DEFAULT NULL,
  `distancia_km` decimal(8,2) DEFAULT NULL,
  `tempo_estimado` int(11) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT NULL,
  `status` enum('agendada','em_andamento','concluida','cancelada') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT 'agendada',
  `observacoes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `distancia` decimal(10,2) DEFAULT NULL,
  `valor` decimal(10,2) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `empresa_id` (`empresa_id`),
  KEY `motorista_id` (`motorista_id`),
  KEY `veiculo_id` (`veiculo_id`),
  KEY `idx_motorista` (`motorista_id`),
  KEY `idx_veiculo` (`veiculo_id`),
  KEY `idx_empresa` (`empresa_id`),
  KEY `idx_status` (`status`),
  KEY `idx_data_saida` (`data_saida`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_paradas`
DROP TABLE IF EXISTS `wp_car_drive_paradas`;
CREATE TABLE `wp_car_drive_paradas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rota_id` bigint(20) unsigned NOT NULL,
  `endereco` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `ordem` int(11) NOT NULL,
  `tempo_estimado` int(11) DEFAULT NULL,
  `observacoes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `rota_id` (`rota_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_manutencoes`
DROP TABLE IF EXISTS `wp_car_drive_manutencoes`;
CREATE TABLE `wp_car_drive_manutencoes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `veiculo_id` bigint(20) unsigned NOT NULL,
  `tipo` enum('preventiva','corretiva','revisao') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `descricao` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `data_manutencao` date NOT NULL,
  `valor` decimal(10,2) DEFAULT NULL,
  `km_veiculo` int(11) DEFAULT NULL,
  `observacoes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `veiculo_id` (`veiculo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_orcamentos`
DROP TABLE IF EXISTS `wp_car_drive_orcamentos`;
CREATE TABLE `wp_car_drive_orcamentos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `cliente_nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `cliente_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `cliente_telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `origem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `destino` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `data_servico` date NOT NULL,
  `tipo_veiculo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `passageiros` int(11) DEFAULT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `status` enum('pendente','aprovado','recusado','concluido') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT 'pendente',
  `observacoes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `empresa_id` (`empresa_id`),
  KEY `idx_empresa` (`empresa_id`),
  KEY `idx_status` (`status`),
  KEY `idx_data_servico` (`data_servico`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_orcamento_items`
DROP TABLE IF EXISTS `wp_car_drive_orcamento_items`;
CREATE TABLE `wp_car_drive_orcamento_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `orcamento_id` bigint(20) unsigned NOT NULL,
  `descricao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT '1',
  `valor_unitario` decimal(10,2) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `orcamento_id` (`orcamento_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_motorista_veiculo`
DROP TABLE IF EXISTS `wp_car_drive_motorista_veiculo`;
CREATE TABLE `wp_car_drive_motorista_veiculo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `motorista_id` bigint(20) unsigned NOT NULL,
  `veiculo_id` bigint(20) unsigned NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `motorista_veiculo` (`motorista_id`,`veiculo_id`),
  KEY `motorista_id` (`motorista_id`),
  KEY `veiculo_id` (`veiculo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_rota_passageiro`
DROP TABLE IF EXISTS `wp_car_drive_rota_passageiro`;
CREATE TABLE `wp_car_drive_rota_passageiro` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rota_id` bigint(20) unsigned NOT NULL,
  `passageiro_id` bigint(20) unsigned NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rota_passageiro` (`rota_id`,`passageiro_id`),
  KEY `rota_id` (`rota_id`),
  KEY `passageiro_id` (`passageiro_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Table structure for `wp_car_drive_user_profiles`
DROP TABLE IF EXISTS `wp_car_drive_user_profiles`;
CREATE TABLE `wp_car_drive_user_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `profile_id` bigint(20) unsigned NOT NULL,
  `empresa_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_profile` (`user_id`,`profile_id`),
  KEY `user_id` (`user_id`),
  KEY `profile_id` (`profile_id`),
  KEY `empresa_id` (`empresa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Car Drive WordPress Options
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_db_version', '2.1') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_last_update', '2025-07-27 22:46:47') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_migration_fixed', '1') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_rewrite_rules_flushed', '1') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_version', '2.0.0') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
