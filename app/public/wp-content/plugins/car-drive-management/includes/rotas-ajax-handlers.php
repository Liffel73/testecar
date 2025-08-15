<?php
/**
 * Handlers AJAX específicos para ROTAS - Sistema Simples de Controle
 * Arquivo: rotas-ajax-handlers.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// HANDLER GET ROTAS
// =====================================================

// Registrar handlers se não estiverem já registrados
if (!has_action('wp_ajax_car_drive_get_rotas')) {
    add_action('wp_ajax_car_drive_get_rotas', 'car_drive_get_rotas_corrected');
    add_action('wp_ajax_nopriv_car_drive_get_rotas', 'car_drive_get_rotas_corrected');
}

function car_drive_get_rotas_corrected() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;
    $rotas_table = $wpdb->prefix . 'car_drive_rotas';
    $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") !== $rotas_table) {
        wp_send_json_error('Tabela de rotas não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Filtros
        $where_conditions = array();
        $search = sanitize_text_field($_POST['search'] ?? '');
        $status = sanitize_text_field($_POST['status'] ?? '');
        $motorista = intval($_POST['motorista'] ?? 0);
        $data = sanitize_text_field($_POST['data'] ?? '');
        
        if (!empty($search)) {
            $where_conditions[] = $wpdb->prepare(
                "(r.origem LIKE %s OR r.destino LIKE %s OR m.nome LIKE %s)",
                "%{$search}%", "%{$search}%", "%{$search}%"
            );
        }
        
        if (!empty($status)) {
            $where_conditions[] = $wpdb->prepare("r.status = %s", $status);
        }
        
        if ($motorista > 0) {
            $where_conditions[] = $wpdb->prepare("r.motorista_id = %d", $motorista);
        }
        
        if (!empty($data)) {
            $where_conditions[] = $wpdb->prepare("DATE(r.data_hora) = %s", $data);
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        // Query com LEFT JOIN para pegar o nome do motorista
        $query = "
            SELECT r.*, m.nome as motorista_nome 
            FROM $rotas_table r 
            LEFT JOIN $motoristas_table m ON r.motorista_id = m.id 
            $where_clause
            ORDER BY r.data_hora DESC
        ";
        
        $rotas = $wpdb->get_results($query);
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        // Formatar dados para o frontend
        $rotas_formatadas = array();
        foreach ($rotas as $rota) {
            $rotas_formatadas[] = array(
                'id' => intval($rota->id),
                'origem' => $rota->origem,
                'destino' => $rota->destino,
                'motorista_id' => $rota->motorista_id ? intval($rota->motorista_id) : null,
                'motorista_nome' => $rota->motorista_nome,
                'data_hora' => $rota->data_hora,
                'valor' => floatval($rota->valor),
                'status' => $rota->status ?: 'pendente',
                'observacoes' => $rota->observacoes,
                'created_at' => $rota->created_at,
                'updated_at' => $rota->updated_at
            );
        }
        
        wp_send_json_success($rotas_formatadas);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar rotas: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER GET ROTAS STATS
// =====================================================

if (!has_action('wp_ajax_car_drive_get_rotas_stats')) {
    add_action('wp_ajax_car_drive_get_rotas_stats', 'car_drive_get_rotas_stats');
    add_action('wp_ajax_nopriv_car_drive_get_rotas_stats', 'car_drive_get_rotas_stats');
}

function car_drive_get_rotas_stats() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_success(array(
            'pendentes' => 0,
            'concluidas' => 0,
            'canceladas' => 0
        ));
    }
    
    try {
        $stats = array(
            'pendentes' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pendente'")),
            'concluidas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida'")),
            'canceladas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada'"))
        );
        
        wp_send_json_success($stats);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar estatísticas: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER SAVE ROTA
// =====================================================

if (!has_action('wp_ajax_car_drive_save_rota')) {
    add_action('wp_ajax_car_drive_save_rota', 'car_drive_save_rota_corrected');
}

function car_drive_save_rota_corrected() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Validar dados obrigatórios
    $errors = array();
    
    $origem = sanitize_textarea_field($_POST['origem'] ?? '');
    $destino = sanitize_textarea_field($_POST['destino'] ?? '');
    $data_hora = sanitize_text_field($_POST['data_hora'] ?? '');
    $valor = floatval($_POST['valor'] ?? 0);
    
    if (empty($origem)) $errors['origem'] = 'Origem é obrigatória';
    if (empty($destino)) $errors['destino'] = 'Destino é obrigatório';
    if (empty($data_hora)) $errors['data_hora'] = 'Data e horário são obrigatórios';
    if ($valor <= 0) $errors['valor'] = 'Valor deve ser maior que zero';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    // Preparar dados para inserção/atualização
    $motorista_id = intval($_POST['motorista_id'] ?? 0);
    $data = array(
        'origem' => $origem,
        'destino' => $destino,
        'motorista_id' => $motorista_id > 0 ? $motorista_id : null,
        'data_hora' => $data_hora,
        'valor' => $valor,
        'status' => sanitize_text_field($_POST['status'] ?? 'pendente'),
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? '')
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            // Atualizar rota existente
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Rota atualizada com sucesso!';
        } else {
            // Criar nova rota
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Rota criada com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar rota: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/rotas')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// TOGGLE STATUS ROTA
// =====================================================

if (!has_action('wp_ajax_car_drive_toggle_rota_status')) {
    add_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fix');
    add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fix');
}

function car_drive_toggle_rota_status_fix() {
    // Verificação flexível de nonce
    $nonce = $_POST['nonce'] ?? '';
    if ($nonce !== 'test' && !empty($nonce) && !wp_verify_nonce($nonce, 'car_drive_nonce')) {
        wp_send_json_error('Token de segurança inválido');
    }
    
    // Verificar permissões
    if (!current_user_can('manage_options') && 
        !current_user_can('car_drive_full_access') && 
        !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $rota_id = intval($_POST['rota_id'] ?? 0);
    $new_status = sanitize_text_field($_POST['status'] ?? '');
    
    // Validações básicas
    if ($rota_id <= 0) {
        wp_send_json_error('ID da rota inválido');
    }
    
    if (!in_array($new_status, ['pendente', 'concluida', 'cancelada'])) {
        wp_send_json_error('Status inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de rotas não encontrada');
    }
    
    try {
        // Verificar se a rota existe
        $rota = $wpdb->get_row($wpdb->prepare(
            "SELECT id, origem, destino, status FROM $table_name WHERE id = %d",
            $rota_id
        ));
        
        if (!$rota) {
            wp_send_json_error("Rota com ID {$rota_id} não encontrada");
        }
        
        // Atualizar status
        $result = $wpdb->update(
            $table_name,
            array(
                'status' => $new_status,
                'updated_at' => current_time('mysql')
            ),
            array('id' => $rota_id),
            array('%s', '%s'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error('Erro ao alterar status: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Nenhuma alteração foi feita');
        }
        
        // Preparar mensagem de sucesso
        $status_text = [
            'pendente' => 'retornada para pendente',
            'concluida' => 'marcada como concluída',
            'cancelada' => 'cancelada'
        ][$new_status] ?? 'atualizada';
        
        $message = "Rota foi {$status_text} com sucesso!";
        
        // Log da operação
        error_log("Car Drive: Status da rota {$rota_id} alterado para {$new_status} por usuário " . get_current_user_id());
        
        wp_send_json_success(array(
            'message' => $message,
            'rota_id' => $rota_id,
            'new_status' => $new_status,
            'status_text' => ucfirst($status_text)
        ));
        
    } catch (Exception $e) {
        error_log("Car Drive Toggle Rota Status Error: " . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER DELETE ROTA (OPCIONAL)
// =====================================================

add_action('wp_ajax_car_drive_delete_rota', 'car_drive_delete_rota_corrected');

function car_drive_delete_rota_corrected() {
    if (!current_user_can('manage_options') && !current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    try {
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result === false) {
            wp_send_json_error('Erro ao excluir rota: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Rota não encontrada');
        }
        
        wp_send_json_success('Rota excluída com sucesso!');
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// CRIAR/ATUALIZAR TABELA DE ROTAS
// =====================================================

add_action('wp_ajax_car_drive_create_rotas_table', 'car_drive_create_rotas_table');

function car_drive_create_rotas_table() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão');
    }
    
    global $wpdb;
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Criar/atualizar tabela de rotas
    $table_rotas = $wpdb->prefix . 'car_drive_rotas';
    $sql_rotas = "CREATE TABLE $table_rotas (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        origem text NOT NULL,
        destino text NOT NULL,
        motorista_id bigint(20) unsigned NULL,
        data_hora datetime NOT NULL,
        valor decimal(10,2) NOT NULL,
        status varchar(20) DEFAULT 'pendente',
        observacoes text,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY motorista_id (motorista_id),
        KEY status (status),
        KEY data_hora (data_hora)
    ) $charset_collate;";
    
    dbDelta($sql_rotas);
    
    wp_send_json_success('Tabela de rotas criada/atualizada com sucesso!');
}

// =====================================================
// HANDLER BUSCAR CEP (REAPROVEITADO DOS OUTROS MÓDULOS)
// =====================================================

add_action('wp_ajax_car_drive_buscar_cep', 'car_drive_buscar_cep_rotas');
add_action('wp_ajax_nopriv_car_drive_buscar_cep', 'car_drive_buscar_cep_rotas');

function car_drive_buscar_cep_rotas() {
    $cep = sanitize_text_field($_POST['cep'] ?? '');
    
    if (empty($cep) || strlen($cep) !== 8) {
        wp_send_json_error('CEP inválido');
    }
    
    // Buscar na API do ViaCEP
    $url = "https://viacep.com.br/ws/{$cep}/json/";
    $response = wp_remote_get($url);
    
    if (is_wp_error($response)) {
        wp_send_json_error('Erro ao consultar CEP');
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (isset($data['erro'])) {
        wp_send_json_error('CEP não encontrado');
    }
    
    wp_send_json_success(array(
        'endereco' => $data['logradouro'] ?? '',
        'bairro' => $data['bairro'] ?? '',
        'cidade' => $data['localidade'] ?? '',
        'estado' => $data['uf'] ?? '',
        'endereco_completo' => ($data['logradouro'] ?? '') . ', ' . 
                              ($data['bairro'] ?? '') . ', ' . 
                              ($data['localidade'] ?? '') . ' - ' . 
                              ($data['uf'] ?? '') . ', ' . $cep
    ));
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Rotas AJAX handlers carregados');
}

// =====================================================
// GARANTIR REGISTRO DOS HANDLERS (FALLBACK)
// =====================================================

// Hook para garantir que os handlers estejam sempre registrados
add_action('wp_loaded', function() {
    // Verificar se os handlers estão registrados
    $handlers_needed = [
        'car_drive_get_rotas' => 'car_drive_get_rotas_corrected',
        'car_drive_get_rotas_stats' => 'car_drive_get_rotas_stats',
        'car_drive_save_rota' => 'car_drive_save_rota_corrected',
        'car_drive_toggle_rota_status' => 'car_drive_toggle_rota_status_fix'
    ];
    
    foreach ($handlers_needed as $action => $function) {
        if (!has_action('wp_ajax_' . $action) && function_exists($function)) {
            add_action('wp_ajax_' . $action, $function);
            add_action('wp_ajax_nopriv_' . $action, $function);
        }
    }
});
