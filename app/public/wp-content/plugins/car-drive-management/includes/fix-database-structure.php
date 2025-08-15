<?php
/**
 * Script para verificar e corrigir estrutura das tabelas do Car Drive Management
 * Arquivo: fix-database-structure.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_car_drive_fix_database_structure', 'car_drive_fix_database_structure');
add_action('wp_ajax_car_drive_migrate_veiculos_schema', 'car_drive_migrate_veiculos_schema');

function car_drive_fix_database_structure() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $messages = array();
    
    try {
        // 1. VERIFICAR E CORRIGIR TABELA DE MOTORISTAS
        $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$motoristas_table'") === $motoristas_table) {
            $columns = $wpdb->get_col("DESCRIBE $motoristas_table");
            
            // Colunas necessárias que podem estar faltando
            $required_columns = array(
                'categoria_cnh' => "VARCHAR(10) DEFAULT 'B'",
                'data_vencimento_cnh' => "DATE NULL",
                'ativo' => "TINYINT(1) DEFAULT 1",
                'created_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP",
                'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            );
            
            foreach ($required_columns as $column => $definition) {
                if (!in_array($column, $columns)) {
                    $sql = "ALTER TABLE $motoristas_table ADD COLUMN $column $definition";
                    $result = $wpdb->query($sql);
                    
                    if ($result !== false) {
                        $messages[] = "✅ Coluna '$column' adicionada à tabela motoristas";
                    } else {
                        $messages[] = "❌ Erro ao adicionar coluna '$column': " . $wpdb->last_error;
                    }
                }
            }
        }
        
        // 2. VERIFICAR E CORRIGIR TABELA DE VEÍCULOS
        $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") === $veiculos_table) {
            $columns = $wpdb->get_col("DESCRIBE $veiculos_table");
            
            $required_columns = array(
                'status' => "VARCHAR(20) DEFAULT 'ativo'",
                'created_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP",
                'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            );
            
            foreach ($required_columns as $column => $definition) {
                if (!in_array($column, $columns)) {
                    $sql = "ALTER TABLE $veiculos_table ADD COLUMN $column $definition";
                    $result = $wpdb->query($sql);
                    
                    if ($result !== false) {
                        $messages[] = "✅ Coluna '$column' adicionada à tabela veículos";
                    } else {
                        $messages[] = "❌ Erro ao adicionar coluna '$column': " . $wpdb->last_error;
                    }
                }
            }
        }
        
        // 3. VERIFICAR E CORRIGIR TABELA DE PASSAGEIROS
        $passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$passageiros_table'") === $passageiros_table) {
            $columns = $wpdb->get_col("DESCRIBE $passageiros_table");
            
            $required_columns = array(
                'ativo' => "TINYINT(1) DEFAULT 1",
                'created_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP",
                'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            );
            
            foreach ($required_columns as $column => $definition) {
                if (!in_array($column, $columns)) {
                    $sql = "ALTER TABLE $passageiros_table ADD COLUMN $column $definition";
                    $result = $wpdb->query($sql);
                    
                    if ($result !== false) {
                        $messages[] = "✅ Coluna '$column' adicionada à tabela passageiros";
                    } else {
                        $messages[] = "❌ Erro ao adicionar coluna '$column': " . $wpdb->last_error;
                    }
                }
            }
        }
        
        // 4. CRIAR TABELAS SE NÃO EXISTIREM
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        $charset_collate = $wpdb->get_charset_collate();
        
        // Tabela de motoristas
        if ($wpdb->get_var("SHOW TABLES LIKE '$motoristas_table'") !== $motoristas_table) {
            $sql_motoristas = "CREATE TABLE $motoristas_table (
                id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                empresa_id bigint(20) unsigned NOT NULL,
                nome varchar(255) NOT NULL,
                cpf varchar(14) NOT NULL,
                data_nascimento date,
                telefone varchar(255) NOT NULL,
                email varchar(255),
                cnh varchar(255) NOT NULL,
                categoria_cnh varchar(10) DEFAULT 'B',
                data_vencimento_cnh date,
                cep varchar(9),
                endereco varchar(255),
                numero varchar(255),
                complemento varchar(255),
                bairro varchar(255),
                cidade varchar(255),
                estado varchar(2),
                observacoes text,
                ativo tinyint(1) DEFAULT 1,
                created_at datetime DEFAULT CURRENT_TIMESTAMP,
                updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY empresa_id (empresa_id),
                KEY cpf (cpf),
                KEY cnh (cnh)
            ) $charset_collate;";
            
            dbDelta($sql_motoristas);
            $messages[] = "✅ Tabela de motoristas criada";
        }
        
        // Tabela de veículos
        if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") !== $veiculos_table) {
            $sql_veiculos = "CREATE TABLE $veiculos_table (
                id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                empresa_id bigint(20) unsigned NOT NULL,
                marca varchar(100) NOT NULL,
                modelo varchar(100) NOT NULL,
                ano int(4) NOT NULL,
                placa varchar(10) NOT NULL,
                chassi varchar(20) NOT NULL,
                renavam varchar(15) NOT NULL,
                cor varchar(50) NOT NULL,
                capacidade_passageiros int(3) NOT NULL,
                capacidade_carga decimal(10,2) DEFAULT 0,
                tipo_combustivel varchar(50) NOT NULL,
                consumo_medio decimal(5,2) DEFAULT 0,
                status varchar(20) DEFAULT 'ativo',
                data_aquisicao date,
                valor_aquisicao decimal(12,2) DEFAULT 0,
                documentos_vencimento date,
                observacoes text,
                created_at datetime DEFAULT CURRENT_TIMESTAMP,
                updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY empresa_id (empresa_id),
                KEY placa (placa),
                KEY chassi (chassi),
                KEY status (status)
            ) $charset_collate;";
            
            dbDelta($sql_veiculos);
            $messages[] = "✅ Tabela de veículos criada";
        }
        
        // Tabela de passageiros
        if ($wpdb->get_var("SHOW TABLES LIKE '$passageiros_table'") !== $passageiros_table) {
            $sql_passageiros = "CREATE TABLE $passageiros_table (
                id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                empresa_id bigint(20) unsigned NOT NULL,
                nome varchar(255) NOT NULL,
                data_nascimento date,
                cpf varchar(14),
                telefone varchar(255) NOT NULL,
                email varchar(255),
                cep varchar(9),
                endereco varchar(255),
                numero varchar(255),
                complemento varchar(255),
                bairro varchar(255),
                cidade varchar(255),
                estado varchar(2),
                observacoes text,
                ativo tinyint(1) DEFAULT 1,
                created_at datetime DEFAULT CURRENT_TIMESTAMP,
                updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY empresa_id (empresa_id),
                KEY cpf (cpf),
                KEY telefone (telefone),
                KEY cidade (cidade)
            ) $charset_collate;";
            
            dbDelta($sql_passageiros);
            $messages[] = "✅ Tabela de passageiros criada";
        }
        
        if (empty($messages)) {
            $messages[] = "✅ Todas as tabelas e colunas já estão corretas!";
        }
        
        wp_send_json_success(array(
            'message' => 'Verificação da estrutura do banco concluída',
            'details' => $messages
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao verificar estrutura do banco: ' . $e->getMessage());
    }
}

/**
 * Migração de schema dos veículos
 * - Cria colunas ausentes
 * - Mapeia coluna legada `capacidade` → `capacidade_passageiros`
 */
function car_drive_migrate_veiculos_schema() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $messages = array();
    
    try {
        $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") !== $veiculos_table) {
            wp_send_json_error('Tabela de veículos não encontrada.');
        }
        
        $columns = $wpdb->get_col("DESCRIBE $veiculos_table");
        
        // 1) Criar colunas ausentes
        $required_columns = array(
            'capacidade_passageiros' => "INT(3) NOT NULL DEFAULT 0",
            'capacidade_carga' => "DECIMAL(10,2) DEFAULT 0",
            'consumo_medio' => "DECIMAL(5,2) DEFAULT 0",
            'status' => "VARCHAR(20) DEFAULT 'ativo'",
            'data_aquisicao' => "DATE NULL",
            'valor_aquisicao' => "DECIMAL(12,2) DEFAULT 0",
            'documentos_vencimento' => "DATE NULL",
            'created_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP",
            'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
        );
        
        foreach ($required_columns as $column => $definition) {
            if (!in_array($column, $columns)) {
                $sql = "ALTER TABLE $veiculos_table ADD COLUMN $column $definition";
                $result = $wpdb->query($sql);
                if ($result !== false) {
                    $messages[] = "✅ Coluna '$column' criada";
                } else {
                    $messages[] = "❌ Falha ao criar coluna '$column': " . $wpdb->last_error;
                }
            }
        }
        
        // Atualizar lista de colunas após possíveis adições
        $columns = $wpdb->get_col("DESCRIBE $veiculos_table");
        
        // 2) Mapear coluna legada `capacidade` → `capacidade_passageiros`
        $has_capacidade_legacy = in_array('capacidade', $columns);
        $has_capacidade_pass = in_array('capacidade_passageiros', $columns);
        
        if ($has_capacidade_legacy && $has_capacidade_pass) {
            $updated = $wpdb->query("UPDATE $veiculos_table SET capacidade_passageiros = COALESCE(NULLIF(capacidade_passageiros, 0), capacidade) WHERE (capacidade_passageiros IS NULL OR capacidade_passageiros = 0) AND capacidade IS NOT NULL");
            if ($updated !== false) {
                $messages[] = "✅ Dados migrados de 'capacidade' para 'capacidade_passageiros' (" . intval($updated) . " registros)";
            } else {
                $messages[] = "❌ Falha ao migrar valores de capacidade: " . $wpdb->last_error;
            }
        }
        
        // 3) Garantir índices básicos
        $wpdb->query("ALTER TABLE $veiculos_table ADD INDEX IF NOT EXISTS empresa_id (empresa_id)");
        $wpdb->query("ALTER TABLE $veiculos_table ADD INDEX IF NOT EXISTS placa (placa)");
        $wpdb->query("ALTER TABLE $veiculos_table ADD INDEX IF NOT EXISTS status (status)");
        
        if (empty($messages)) {
            $messages[] = '✅ Nenhuma alteração necessária';
        }
        
        wp_send_json_success(array(
            'message' => 'Migração do schema de veículos concluída',
            'details' => $messages
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro na migração: ' . $e->getMessage());
    }
}

// Atalho por URL para admins: ?car_drive_migrate_veiculos=1
add_action('wp_loaded', function() {
    if (!is_user_logged_in() || !current_user_can('manage_options')) return;
    if (!isset($_GET['car_drive_migrate_veiculos'])) return;
    // Executa migração silenciosa sem JSON (para navegação direta)
    try {
        $_POST['nonce'] = 'test';
        car_drive_migrate_veiculos_schema();
        exit;
    } catch (Throwable $e) {
        // Ignorar
    }
});

// Auto-executar verificação na ativação do plugin
add_action('init', 'car_drive_auto_check_database_structure');

function car_drive_auto_check_database_structure() {
    // Verificar se é necessário executar a verificação
    $last_check = get_option('car_drive_last_db_check', 0);
    $current_time = time();
    
    // Executar verificação apenas uma vez por dia ou se nunca foi executada
    if (($current_time - $last_check) > 86400 || $last_check === 0) {
        car_drive_fix_database_structure_silent();
        update_option('car_drive_last_db_check', $current_time);
    }
}

function car_drive_fix_database_structure_silent() {
    global $wpdb;
    
    try {
        // Executar as mesmas verificações, mas sem retornar JSON
        $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$motoristas_table'") === $motoristas_table) {
            $columns = $wpdb->get_col("DESCRIBE $motoristas_table");
            
            $required_columns = array(
                'categoria_cnh' => "VARCHAR(10) DEFAULT 'B'",
                'data_vencimento_cnh' => "DATE NULL",
                'ativo' => "TINYINT(1) DEFAULT 1",
                'created_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP",
                'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            );
            
            foreach ($required_columns as $column => $definition) {
                if (!in_array($column, $columns)) {
                    $sql = "ALTER TABLE $motoristas_table ADD COLUMN $column $definition";
                    $wpdb->query($sql);
                }
            }
        }
        
        // Mesmo para outras tabelas...
        $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
        if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") === $veiculos_table) {
            $columns = $wpdb->get_col("DESCRIBE $veiculos_table");
            
            $required_columns = array(
                'status' => "VARCHAR(20) DEFAULT 'ativo'",
                'created_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP",
                'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            );
            
            foreach ($required_columns as $column => $definition) {
                if (!in_array($column, $columns)) {
                    $sql = "ALTER TABLE $veiculos_table ADD COLUMN $column $definition";
                    $wpdb->query($sql);
                }
            }
        }
        
        $passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
        if ($wpdb->get_var("SHOW TABLES LIKE '$passageiros_table'") === $passageiros_table) {
            $columns = $wpdb->get_col("DESCRIBE $passageiros_table");
            
            $required_columns = array(
                'ativo' => "TINYINT(1) DEFAULT 1",
                'created_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP",
                'updated_at' => "DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            );
            
            foreach ($required_columns as $column => $definition) {
                if (!in_array($column, $columns)) {
                    $sql = "ALTER TABLE $passageiros_table ADD COLUMN $column $definition";
                    $wpdb->query($sql);
                }
            }
        }
        
        error_log('Car Drive: Estrutura do banco verificada e corrigida automaticamente');
        
    } catch (Exception $e) {
        error_log('Car Drive: Erro na verificação automática do banco: ' . $e->getMessage());
    }
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Script de correção de estrutura do banco carregado');
}
