<?php
/**
 * Handlers AJAX específicos para VEÍCULOS - CORREÇÃO baseada em Empresas/Motoristas
 * Arquivo: veiculos-ajax-handlers.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// TOGGLE STATUS VEÍCULO (baseado no de motoristas)
// =====================================================

add_action('wp_ajax_car_drive_toggle_veiculo_status', 'car_drive_toggle_veiculo_status_fix');

function car_drive_toggle_veiculo_status_fix() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $veiculo_id = intval($_POST['veiculo_id'] ?? 0);
    $new_status = sanitize_text_field($_POST['status'] ?? '');
    
    // Validações básicas
    if ($veiculo_id <= 0) {
        wp_send_json_error('ID do veículo inválido');
    }
    
    if (!in_array($new_status, ['ativo', 'manutencao', 'inativo'])) {
        wp_send_json_error('Status inválido (deve ser ativo, manutencao ou inativo)');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_veiculos';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de veículos não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Verificar se o veículo existe
        $veiculo = $wpdb->get_row($wpdb->prepare(
            "SELECT id, marca, modelo, placa, status FROM $table_name WHERE id = %d",
            $veiculo_id
        ));
        
        if (!$veiculo) {
            wp_send_json_error("Veículo com ID {$veiculo_id} não encontrado");
        }
        
        // Verificar se a coluna 'status' existe
        $columns = $wpdb->get_col("DESCRIBE $table_name");
        if (!in_array('status', $columns)) {
            // Tentar adicionar a coluna
            $alter_result = $wpdb->query("ALTER TABLE $table_name ADD COLUMN status varchar(20) DEFAULT 'ativo'");
            if ($alter_result === false) {
                wp_send_json_error('Erro: Coluna status não existe e não foi possível criá-la');
            }
        }
        
        // Preparar dados para atualização
        $update_data = array('status' => $new_status);
        
        // Adicionar timestamp se a coluna existe
        $has_updated_at = in_array('updated_at', $columns);
        if ($has_updated_at) {
            $update_data['updated_at'] = current_time('mysql');
        }
        
        // Atualizar status
        $result = $wpdb->update(
            $table_name,
            $update_data,
            array('id' => $veiculo_id),
            array('%s'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error('Erro ao alterar status no banco de dados: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Nenhuma linha foi atualizada. Verifique se o ID do veículo está correto.');
        }
        
        // Preparar mensagem de sucesso
        $status_text = [
            'ativo' => 'ativado',
            'manutencao' => 'colocado em manutenção',
            'inativo' => 'desativado'
        ][$new_status] ?? 'alterado';
        
        $veiculo_nome = $veiculo->marca . ' ' . $veiculo->modelo . ' (' . $veiculo->placa . ')';
        $message = "Veículo '{$veiculo_nome}' foi {$status_text} com sucesso!";
        
        // Log da operação
        error_log("Car Drive: Status do veículo {$veiculo_id} alterado para {$new_status} por usuário " . get_current_user_id());
        
        wp_send_json_success(array(
            'message' => $message,
            'veiculo_id' => $veiculo_id,
            'new_status' => $new_status,
            'status_text' => ucfirst($status_text),
            'veiculo_nome' => $veiculo_nome
        ));
        
    } catch (Exception $e) {
        error_log("Car Drive Toggle Veículo Status Error: " . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER SAVE VEÍCULO
// =====================================================

add_action('wp_ajax_car_drive_save_veiculo', 'car_drive_save_veiculo_corrected');

function car_drive_save_veiculo_corrected() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_veiculos';
    
    // Validar dados obrigatórios
    $errors = array();
    
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    $marca = sanitize_text_field($_POST['marca'] ?? '');
    $modelo = sanitize_text_field($_POST['modelo'] ?? '');
    $placa = sanitize_text_field($_POST['placa'] ?? '');
    $chassi = sanitize_text_field($_POST['chassi'] ?? '');
    $renavam = sanitize_text_field($_POST['renavam'] ?? '');
    $cor = sanitize_text_field($_POST['cor'] ?? '');
    $capacidade_passageiros = intval($_POST['capacidade_passageiros'] ?? 0);
    $tipo_combustivel = sanitize_text_field($_POST['tipo_combustivel'] ?? '');
    
    if ($empresa_id <= 0) $errors['empresa_id'] = 'Empresa é obrigatória';
    if (empty($marca)) $errors['marca'] = 'Marca é obrigatória';
    if (empty($modelo)) $errors['modelo'] = 'Modelo é obrigatório';
    if (empty($placa)) $errors['placa'] = 'Placa é obrigatória';
    if (empty($chassi)) $errors['chassi'] = 'Chassi é obrigatório';
    if (empty($renavam)) $errors['renavam'] = 'RENAVAM é obrigatório';
    if (empty($cor)) $errors['cor'] = 'Cor é obrigatória';
    if ($capacidade_passageiros <= 0) $errors['capacidade_passageiros'] = 'Capacidade de passageiros é obrigatória';
    if (empty($tipo_combustivel)) $errors['tipo_combustivel'] = 'Tipo de combustível é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    // Preparar dados para inserção/atualização
    $data = array(
        'empresa_id' => $empresa_id,
        'marca' => $marca,
        'modelo' => $modelo,
        'ano' => intval($_POST['ano'] ?? date('Y')),
        'placa' => strtoupper($placa),
        'chassi' => strtoupper($chassi),
        'renavam' => $renavam,
        'cor' => $cor,
        'capacidade_passageiros' => $capacidade_passageiros,
        'capacidade_carga' => floatval($_POST['capacidade_carga'] ?? 0),
        'tipo_combustivel' => $tipo_combustivel,
        'consumo_medio' => floatval($_POST['consumo_medio'] ?? 0),
        'status' => sanitize_text_field($_POST['status'] ?? 'ativo'),
        'data_aquisicao' => sanitize_text_field($_POST['data_aquisicao'] ?? ''),
        'valor_aquisicao' => floatval($_POST['valor_aquisicao'] ?? 0),
        'documentos_vencimento' => sanitize_text_field($_POST['documentos_vencimento'] ?? ''),
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? '')
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            // Atualizar veículo existente
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Veículo atualizado com sucesso!';
        } else {
            // Criar novo veículo
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Veículo cadastrado com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar veículo: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/veiculos')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER GET VEÍCULOS
// =====================================================

add_action('wp_ajax_car_drive_get_veiculos', 'car_drive_get_veiculos_corrected');

function car_drive_get_veiculos_corrected() {
    global $wpdb;
    $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
    $empresas_table = $wpdb->prefix . 'car_drive_empresas';
    
    // Verificar se as tabelas existem
    if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") !== $veiculos_table) {
        wp_send_json_error('Tabela de veículos não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Query com LEFT JOIN para pegar o nome da empresa
        $veiculos = $wpdb->get_results("
            SELECT v.*, e.nome_fantasia as empresa_nome 
            FROM $veiculos_table v 
            LEFT JOIN $empresas_table e ON v.empresa_id = e.id 
            ORDER BY v.marca ASC, v.modelo ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        // Formatar dados para o frontend
        $veiculos_formatados = array();
        foreach ($veiculos as $veiculo) {
            $veiculos_formatados[] = array(
                'id' => intval($veiculo->id),
                'empresa_id' => intval($veiculo->empresa_id),
                'marca' => $veiculo->marca,
                'modelo' => $veiculo->modelo,
                'ano' => intval($veiculo->ano),
                'placa' => $veiculo->placa,
                'chassi' => $veiculo->chassi,
                'renavam' => $veiculo->renavam,
                'cor' => $veiculo->cor,
                'capacidade_passageiros' => intval($veiculo->capacidade_passageiros),
                'capacidade_carga' => floatval($veiculo->capacidade_carga),
                'tipo_combustivel' => $veiculo->tipo_combustivel,
                'consumo_medio' => floatval($veiculo->consumo_medio),
                'status' => $veiculo->status ?: 'ativo',
                'empresa_nome' => $veiculo->empresa_nome,
                'data_aquisicao' => $veiculo->data_aquisicao,
                'valor_aquisicao' => floatval($veiculo->valor_aquisicao),
                'documentos_vencimento' => $veiculo->documentos_vencimento,
                'observacoes' => $veiculo->observacoes,
                'created_at' => $veiculo->created_at,
                'updated_at' => $veiculo->updated_at
            );
        }
        
        wp_send_json_success($veiculos_formatados);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar veículos: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER DELETE VEÍCULO
// =====================================================

add_action('wp_ajax_car_drive_delete_veiculo', 'car_drive_delete_veiculo_corrected');

function car_drive_delete_veiculo_corrected() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_veiculos';
    
    try {
        // Verificar se há rotas vinculadas (se a tabela existir)
        $table_rotas = $wpdb->prefix . 'car_drive_rotas';
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
            $rotas = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_rotas WHERE veiculo_id = %d",
                $id
            ));
            
            if ($rotas > 0) {
                wp_send_json_error('Não é possível excluir veículo com rotas vinculadas');
            }
        }
        
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result === false) {
            wp_send_json_error('Erro ao excluir veículo: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Veículo não encontrado');
        }
        
        wp_send_json_success('Veículo excluído com sucesso!');
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// CRIAR TABELA DE VEÍCULOS SE NÃO EXISTIR
// =====================================================

add_action('wp_ajax_car_drive_create_veiculos_table', 'car_drive_create_veiculos_table');

function car_drive_create_veiculos_table() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Criar tabela de veículos
    $table_veiculos = $wpdb->prefix . 'car_drive_veiculos';
    $sql_veiculos = "CREATE TABLE $table_veiculos (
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
    
    wp_send_json_success('Tabela de veículos criada com sucesso!');
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Veículos AJAX handlers carregados');
}
