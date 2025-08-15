<?php
/**
 * Script para corrigir dados existentes no banco
 * Arquivo: fix-existing-data.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_car_drive_fix_existing_data', 'car_drive_fix_existing_data');

function car_drive_fix_existing_data() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $messages = array();
    
    try {
        // 1. CORRIGIR STATUS DOS MOTORISTAS
        $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$motoristas_table'") === $motoristas_table) {
            // Definir status padrão para motoristas sem status
            $result = $wpdb->query("UPDATE $motoristas_table SET ativo = 1 WHERE ativo IS NULL OR ativo = ''");
            if ($result !== false) {
                $messages[] = "✅ Status dos motoristas corrigido ($result registros atualizados)";
            }
            
            // Definir categoria_cnh padrão
            $result = $wpdb->query("UPDATE $motoristas_table SET categoria_cnh = 'B' WHERE categoria_cnh IS NULL OR categoria_cnh = ''");
            if ($result !== false) {
                $messages[] = "✅ Categoria CNH dos motoristas corrigida ($result registros atualizados)";
            }
        }
        
        // 2. CORRIGIR STATUS DOS VEÍCULOS
        $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") === $veiculos_table) {
            $result = $wpdb->query("UPDATE $veiculos_table SET status = 'ativo' WHERE status IS NULL OR status = ''");
            if ($result !== false) {
                $messages[] = "✅ Status dos veículos corrigido ($result registros atualizados)";
            }
        }
        
        // 3. CORRIGIR STATUS DOS PASSAGEIROS
        $passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$passageiros_table'") === $passageiros_table) {
            $result = $wpdb->query("UPDATE $passageiros_table SET ativo = 1 WHERE ativo IS NULL OR ativo = ''");
            if ($result !== false) {
                $messages[] = "✅ Status dos passageiros corrigido ($result registros atualizados)";
            }
        }
        
        // 4. CORRIGIR TIMESTAMPS
        $tables = array(
            $motoristas_table => 'motoristas',
            $veiculos_table => 'veículos', 
            $passageiros_table => 'passageiros'
        );
        
        foreach ($tables as $table => $name) {
            if ($wpdb->get_var("SHOW TABLES LIKE '$table'") === $table) {
                // Corrigir created_at
                $result = $wpdb->query("UPDATE $table SET created_at = NOW() WHERE created_at IS NULL OR created_at = '0000-00-00 00:00:00'");
                if ($result !== false && $result > 0) {
                    $messages[] = "✅ Timestamps created_at de $name corrigidos ($result registros)";
                }
                
                // Corrigir updated_at
                $result = $wpdb->query("UPDATE $table SET updated_at = NOW() WHERE updated_at IS NULL OR updated_at = '0000-00-00 00:00:00'");
                if ($result !== false && $result > 0) {
                    $messages[] = "✅ Timestamps updated_at de $name corrigidos ($result registros)";
                }
            }
        }
        
        if (empty($messages)) {
            $messages[] = "✅ Todos os dados já estão corretos!";
        }
        
        wp_send_json_success(array(
            'message' => 'Correção de dados existentes concluída',
            'details' => $messages
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao corrigir dados existentes: ' . $e->getMessage());
    }
}

// Auto-executar correção na inicialização (apenas uma vez)
add_action('admin_init', 'car_drive_auto_fix_existing_data');

function car_drive_auto_fix_existing_data() {
    $fixed = get_option('car_drive_existing_data_fixed', false);
    
    if (!$fixed) {
        global $wpdb;
        
        try {
            // Executar correções silenciosamente
            $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
            if ($wpdb->get_var("SHOW TABLES LIKE '$motoristas_table'") === $motoristas_table) {
                $wpdb->query("UPDATE $motoristas_table SET ativo = 1 WHERE ativo IS NULL OR ativo = ''");
                $wpdb->query("UPDATE $motoristas_table SET categoria_cnh = 'B' WHERE categoria_cnh IS NULL OR categoria_cnh = ''");
                $wpdb->query("UPDATE $motoristas_table SET created_at = NOW() WHERE created_at IS NULL OR created_at = '0000-00-00 00:00:00'");
                $wpdb->query("UPDATE $motoristas_table SET updated_at = NOW() WHERE updated_at IS NULL OR updated_at = '0000-00-00 00:00:00'");
            }
            
            $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
            if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") === $veiculos_table) {
                $wpdb->query("UPDATE $veiculos_table SET status = 'ativo' WHERE status IS NULL OR status = ''");
                $wpdb->query("UPDATE $veiculos_table SET created_at = NOW() WHERE created_at IS NULL OR created_at = '0000-00-00 00:00:00'");
                $wpdb->query("UPDATE $veiculos_table SET updated_at = NOW() WHERE updated_at IS NULL OR updated_at = '0000-00-00 00:00:00'");
            }
            
            $passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
            if ($wpdb->get_var("SHOW TABLES LIKE '$passageiros_table'") === $passageiros_table) {
                $wpdb->query("UPDATE $passageiros_table SET ativo = 1 WHERE ativo IS NULL OR ativo = ''");
                $wpdb->query("UPDATE $passageiros_table SET created_at = NOW() WHERE created_at IS NULL OR created_at = '0000-00-00 00:00:00'");
                $wpdb->query("UPDATE $passageiros_table SET updated_at = NOW() WHERE updated_at IS NULL OR updated_at = '0000-00-00 00:00:00'");
            }
            
            // Marcar como corrigido
            update_option('car_drive_existing_data_fixed', true);
            
            error_log('Car Drive: Dados existentes corrigidos automaticamente');
            
        } catch (Exception $e) {
            error_log('Car Drive: Erro na correção automática de dados: ' . $e->getMessage());
        }
    }
}

// Função para resetar correções (útil para desenvolvimento)
add_action('wp_ajax_car_drive_reset_data_fixes', 'car_drive_reset_data_fixes');

function car_drive_reset_data_fixes() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão');
    }
    
    delete_option('car_drive_existing_data_fixed');
    delete_option('car_drive_last_db_check');
    
    wp_send_json_success('Flags de correção resetados');
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Script de correção de dados existentes carregado');
}
