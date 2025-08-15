-- Car Drive Management System Backup
-- Created: 2025-08-10 02:01:05
-- Type: full
-- Version: 2.0.0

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
INSERT INTO `wp_car_drive_empresas` (`id`, `nome`, `cnpj`, `email`, `telefone`, `endereco`, `ativo`, `created_at`, `updated_at`, `razao_social`, `nome_fantasia`, `inscricao_estadual`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `horario_funcionamento`) VALUES ('2', '', '98765432000123', 'vinimol_5@hotmail.com', '(11) 9999-8888', 'Rua Benedito Antônio de Souza', '0', '2025-08-01 12:05:28', '0000-00-00 00:00:00', 'Teste AJAX Ltda', 'AJAX Test', '', '22', '', 'Centro', 'Jacareí', 'SP', '12308-210', '');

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
  `endereco` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `data_nascimento` date DEFAULT NULL,
  `data_admissao` date DEFAULT NULL,
  `categoria_cnh` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'B',
  `data_vencimento_cnh` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cpf` (`cpf`),
  KEY `idx_cpf` (`cpf`),
  KEY `idx_cnh` (`cnh`),
  KEY `idx_empresa` (`empresa_id`),
  KEY `idx_ativo` (`ativo`),
  KEY `idx_created` (`created_at`),
  KEY `empresa_id` (`empresa_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `wp_car_drive_motoristas`
INSERT INTO `wp_car_drive_motoristas` (`id`, `nome`, `cpf`, `cnh`, `telefone`, `email`, `empresa_id`, `ativo`, `created_at`, `updated_at`, `endereco`, `data_nascimento`, `data_admissao`, `categoria_cnh`, `data_vencimento_cnh`) VALUES ('1', 'João da Silva', '12345678901', '123456789', '(11) 99999-9999', 'joao@exemplo.com', '1', '1', '2025-08-01 09:05:22', '2025-08-05 13:17:54', '', NULL, NULL, 'B', NULL);

-- Table structure for `wp_car_drive_veiculos`
DROP TABLE IF EXISTS `wp_car_drive_veiculos`;
CREATE TABLE `wp_car_drive_veiculos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `marca` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ano` int(4) DEFAULT NULL,
  `placa` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chassi` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `renavam` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `status` enum('ativo','inativo','manutencao') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'ativo',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `cor` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `capacidade` int(3) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `capacidade_passageiros` int(3) NOT NULL DEFAULT '0',
  `capacidade_carga` decimal(10,2) DEFAULT '0.00',
  `consumo_medio` decimal(5,2) DEFAULT '0.00',
  `data_aquisicao` date DEFAULT NULL,
  `valor_aquisicao` decimal(12,2) DEFAULT '0.00',
  `documentos_vencimento` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `placa` (`placa`),
  KEY `idx_placa` (`placa`),
  KEY `idx_chassi` (`chassi`),
  KEY `idx_empresa` (`empresa_id`),
  KEY `idx_status` (`status`),
  KEY `idx_renavam` (`renavam`),
  KEY `idx_created` (`created_at`),
  KEY `empresa_id` (`empresa_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table `wp_car_drive_veiculos`
INSERT INTO `wp_car_drive_veiculos` (`id`, `marca`, `modelo`, `ano`, `placa`, `chassi`, `renavam`, `empresa_id`, `status`, `created_at`, `updated_at`, `cor`, `capacidade`, `ativo`, `capacidade_passageiros`, `capacidade_carga`, `consumo_medio`, `data_aquisicao`, `valor_aquisicao`, `documentos_vencimento`) VALUES ('1', 'Volkswagen', 'Sprinter 415', '2022', 'ABC1234', '9BWAB07A5DP123456', '12345678901', '1', 'ativo', '2025-08-08 14:41:57', '2025-08-08 17:53:50', 'Branco', '15', '1', '15', '0.00', '0.00', NULL, '0.00', NULL);
INSERT INTO `wp_car_drive_veiculos` (`id`, `marca`, `modelo`, `ano`, `placa`, `chassi`, `renavam`, `empresa_id`, `status`, `created_at`, `updated_at`, `cor`, `capacidade`, `ativo`, `capacidade_passageiros`, `capacidade_carga`, `consumo_medio`, `data_aquisicao`, `valor_aquisicao`, `documentos_vencimento`) VALUES ('2', 'Mercedes-Benz', 'Sprinter 516', '2023', 'DEF5678', '8BWAB07A5EP789012', '98765432109', '1', 'ativo', '2025-08-08 14:41:57', '2025-08-08 17:53:50', 'Prata', '19', '1', '19', '0.00', '0.00', NULL, '0.00', NULL);
INSERT INTO `wp_car_drive_veiculos` (`id`, `marca`, `modelo`, `ano`, `placa`, `chassi`, `renavam`, `empresa_id`, `status`, `created_at`, `updated_at`, `cor`, `capacidade`, `ativo`, `capacidade_passageiros`, `capacidade_carga`, `consumo_medio`, `data_aquisicao`, `valor_aquisicao`, `documentos_vencimento`) VALUES ('3', 'Iveco', 'Daily 55C16', '2021', 'GHI9012', '93ZF041B0M1234567', '11122233445', '1', 'ativo', '2025-08-08 14:41:57', '2025-08-08 17:53:50', 'Azul', '23', '1', '23', '0.00', '0.00', NULL, '0.00', NULL);
INSERT INTO `wp_car_drive_veiculos` (`id`, `marca`, `modelo`, `ano`, `placa`, `chassi`, `renavam`, `empresa_id`, `status`, `created_at`, `updated_at`, `cor`, `capacidade`, `ativo`, `capacidade_passageiros`, `capacidade_carga`, `consumo_medio`, `data_aquisicao`, `valor_aquisicao`, `documentos_vencimento`) VALUES ('4', 'Fiat', 'Ducato Minibus', '2020', 'JKL3456', '93W22A00205123456', '55566677889', '1', 'manutencao', '2025-08-08 14:41:57', '2025-08-08 17:53:50', 'Cinza', '16', '1', '16', '0.00', '0.00', NULL, '0.00', NULL);
INSERT INTO `wp_car_drive_veiculos` (`id`, `marca`, `modelo`, `ano`, `placa`, `chassi`, `renavam`, `empresa_id`, `status`, `created_at`, `updated_at`, `cor`, `capacidade`, `ativo`, `capacidade_passageiros`, `capacidade_carga`, `consumo_medio`, `data_aquisicao`, `valor_aquisicao`, `documentos_vencimento`) VALUES ('5', 'Toyota', 'Hiace', '2019', 'MNO7890', 'JTFHZ04J9K2123456', '99988877766', '1', 'ativo', '2025-08-08 14:41:57', '2025-08-08 17:53:50', 'Branco', '12', '1', '12', '0.00', '0.00', NULL, '0.00', NULL);

-- Table structure for `wp_car_drive_passageiros`
DROP TABLE IF EXISTS `wp_car_drive_passageiros`;
CREATE TABLE `wp_car_drive_passageiros` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `cpf` varchar(14) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `endereco` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Data for table `wp_car_drive_passageiros`
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('1', '1', 'Ana Silva Santos', '123.456.789-01', '(11) 98765-4321', 'ana.silva@email.com', 'Rua das Flores', '123', 'Apto 45', 'Jardim das Rosas', 'São Paulo', 'SP', '01234-567', '1985-03-15', 'Cliente VIP - Prefere assento da frente', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('2', '1', 'Carlos Eduardo Oliveira', '987.654.321-09', '(11) 91234-5678', 'carlos.oliveira@email.com', 'Avenida Paulista', '987', 'Sala 1201', 'Bela Vista', 'São Paulo', 'SP', '01311-000', '1978-11-22', 'Executivo - Viagens frequentes para o aeroporto', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('3', '1', 'Maria José Costa', '456.789.123-45', '(11) 95555-1234', 'maria.costa@email.com', 'Rua da Consolação', '456', '', 'Consolação', 'São Paulo', 'SP', '01302-001', '1990-07-08', 'Utiliza cadeira de rodas - Veículo adaptado necessário', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('4', '1', 'Roberto Ferreira Lima', '789.123.456-78', '(11) 97777-8888', 'roberto.lima@email.com', 'Rua Augusta', '789', 'Loja 12', 'Centro', 'São Paulo', 'SP', '01305-100', '1965-12-30', 'Cliente idoso - Necessita auxílio para embarque', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('5', '1', 'Fernanda Martins Souza', '321.654.987-32', '(11) 93333-4444', 'fernanda.souza@email.com', 'Alameda Santos', '321', 'Apto 678', 'Cerqueira César', 'São Paulo', 'SP', '01418-000', '1992-05-18', 'Estudante universitária - Viagens regulares', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('6', '1', 'Pedro Henrique Alves', '654.321.098-76', '(11) 96666-7777', 'pedro.alves@email.com', 'Rua Vergueiro', '654', 'Casa 2', 'Vila Mariana', 'São Paulo', 'SP', '04101-000', '1988-09-12', 'Funcionário de empresa parceira - Desconto corporativo', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('7', '1', 'Luciana Ribeiro Gomes', '111.222.333-44', '(11) 94444-5555', 'luciana.gomes@email.com', 'Rua Oscar Freire', '111', 'Cobertura', 'Jardins', 'São Paulo', 'SP', '01426-001', '1975-02-25', 'Médica - Emergências podem alterar horários', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');
INSERT INTO `wp_car_drive_passageiros` (`id`, `empresa_id`, `nome`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `data_nascimento`, `observacoes`, `ativo`, `created_at`, `updated_at`) VALUES ('8', '1', 'Marcos Antonio Silva', '555.666.777-88', '(11) 92222-3333', 'marcos.silva@email.com', 'Avenida Faria Lima', '555', 'Andar 15', 'Itaim Bibi', 'São Paulo', 'SP', '04538-132', '1980-08-03', 'Advogado - Pontualidade extremamente importante', '1', '2025-08-08 14:29:09', '2025-08-08 14:29:09');

-- Table structure for `wp_car_drive_rotas`
DROP TABLE IF EXISTS `wp_car_drive_rotas`;
CREATE TABLE `wp_car_drive_rotas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `empresa_id` bigint(20) unsigned NOT NULL,
  `motorista_id` bigint(20) unsigned NOT NULL,
  `data_hora` datetime NOT NULL,
  `veiculo_id` bigint(20) unsigned NOT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `origem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `destino` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `data_saida` datetime NOT NULL,
  `data_chegada` datetime DEFAULT NULL,
  `distancia_km` decimal(8,2) DEFAULT NULL,
  `tempo_estimado` time DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Data for table `wp_car_drive_rotas`
INSERT INTO `wp_car_drive_rotas` (`id`, `empresa_id`, `motorista_id`, `data_hora`, `veiculo_id`, `nome`, `origem`, `destino`, `data_saida`, `data_chegada`, `distancia_km`, `tempo_estimado`, `preco`, `status`, `observacoes`, `created_at`, `updated_at`, `distancia`, `valor`, `ativo`) VALUES ('4', '1', '1', '2026-11-22 01:50:00', '0', 'rua benedito antonio de souza, 37, centro, Brasil → vale sul shopping, Brasil', 'rua benedito antonio de souza, 37, centro, Brasil', 'vale sul shopping, Brasil', '0000-00-00 00:00:00', NULL, NULL, NULL, '500.00', 'agendada', '', '2025-08-05 22:54:22', '2025-08-05 22:54:22', NULL, '500.00', '1');
INSERT INTO `wp_car_drive_rotas` (`id`, `empresa_id`, `motorista_id`, `data_hora`, `veiculo_id`, `nome`, `origem`, `destino`, `data_saida`, `data_chegada`, `distancia_km`, `tempo_estimado`, `preco`, `status`, `observacoes`, `created_at`, `updated_at`, `distancia`, `valor`, `ativo`) VALUES ('6', '1', '0', '2026-11-11 11:00:00', '0', 'rua benedito antonio de souza, 37, centro, Brasil → vale sul shopping, Brasil', 'rua benedito antonio de souza, 37, centro, Brasil', 'vale sul shopping, Brasil', '0000-00-00 00:00:00', NULL, NULL, NULL, '100.00', 'concluida', '', '2025-08-05 23:18:00', '2025-08-06 00:27:16', NULL, '100.00', '1');
INSERT INTO `wp_car_drive_rotas` (`id`, `empresa_id`, `motorista_id`, `data_hora`, `veiculo_id`, `nome`, `origem`, `destino`, `data_saida`, `data_chegada`, `distancia_km`, `tempo_estimado`, `preco`, `status`, `observacoes`, `created_at`, `updated_at`, `distancia`, `valor`, `ativo`) VALUES ('7', '0', '1', '2026-09-28 11:11:00', '0', '', 'Rua Benedito Antônio de Souza 37, Centro, Jacareí - SP, 12308-001, Brazil', 'Vale Sul Shopping, Avenida Andrômeda 227, Jardim Satélite, São José dos Campos - SP, 12230-000, Brazil', '0000-00-00 00:00:00', NULL, NULL, NULL, NULL, '', '', '2025-08-08 15:53:15', '2025-08-08 15:53:15', NULL, '5000.00', '1');
INSERT INTO `wp_car_drive_rotas` (`id`, `empresa_id`, `motorista_id`, `data_hora`, `veiculo_id`, `nome`, `origem`, `destino`, `data_saida`, `data_chegada`, `distancia_km`, `tempo_estimado`, `preco`, `status`, `observacoes`, `created_at`, `updated_at`, `distancia`, `valor`, `ativo`) VALUES ('8', '0', '0', '2027-10-10 10:10:00', '0', '', 'Rua Benedito Antônio de Souza', 'Vale Sul Shopping, Avenida Andrômeda 227, Jardim Satélite, São José dos Campos - SP, 12230-000, Brazil', '0000-00-00 00:00:00', NULL, NULL, NULL, NULL, '', '', '2025-08-08 16:18:32', '2025-08-08 16:18:32', NULL, '500.00', '1');
INSERT INTO `wp_car_drive_rotas` (`id`, `empresa_id`, `motorista_id`, `data_hora`, `veiculo_id`, `nome`, `origem`, `destino`, `data_saida`, `data_chegada`, `distancia_km`, `tempo_estimado`, `preco`, `status`, `observacoes`, `created_at`, `updated_at`, `distancia`, `valor`, `ativo`) VALUES ('9', '0', '0', '2027-11-11 11:11:00', '0', '', 'Rua Benedito Antônio de Souza 37, Centro, Jacareí - SP, 12308-001, Brazil', 'Vale Sul Shopping, Avenida Andrômeda 227, Jardim Satélite, São José dos Campos - SP, 12230-000, Brazil', '0000-00-00 00:00:00', NULL, NULL, NULL, NULL, '', '', '2025-08-08 16:51:43', '2025-08-08 17:12:06', NULL, '11.00', '1');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

-- Data for table `wp_car_drive_paradas`
INSERT INTO `wp_car_drive_paradas` (`id`, `rota_id`, `endereco`, `latitude`, `longitude`, `ordem`, `tempo_estimado`, `observacoes`, `created_at`, `updated_at`) VALUES ('2', '9', 'Jacareí Shopping Center, Rua Olímpio Catão 600, Centro, Jacareí - SP, 12308-420, Brazil', '-23.30417635', '-45.96269848', '1', NULL, NULL, '2025-08-08 17:12:06', '2025-08-08 17:12:06');
INSERT INTO `wp_car_drive_paradas` (`id`, `rota_id`, `endereco`, `latitude`, `longitude`, `ordem`, `tempo_estimado`, `observacoes`, `created_at`, `updated_at`) VALUES ('3', '9', 'Center Vale Shopping, Avenida Deputado Benedito Matarazzo, Jardim Oswaldo Cruz, São José dos Campos - SP, 12216-780, Brazil', '-23.20073680', '-45.88034110', '2', NULL, NULL, '2025-08-08 17:12:06', '2025-08-08 17:12:06');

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
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_db_version', '2.0') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_existing_data_fixed', '1') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_last_db_check', '1754751083') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_last_update', '2025-07-27 22:46:47') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_migration_fixed', '1') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_rewrite_rules_flushed', '1') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);
INSERT INTO `wp_options` (`option_name`, `option_value`) VALUES ('car_drive_version', '2.0.0') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
