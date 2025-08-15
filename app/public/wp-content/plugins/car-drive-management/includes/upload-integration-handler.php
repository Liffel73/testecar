<?php
/**
 * Car Drive Management - Upload and Integration Functions
 */

// Adicionar ao arquivo ajax-handler.php (ou incluir separadamente)

// Hook para AJAX de upload de documentos
add_action('wp_ajax_car_drive_upload_document', 'car_drive_upload_document');
add_action('wp_ajax_nopriv_car_drive_upload_document', 'car_drive_upload_document');

// Hook para AJAX de busca de CEP
add_action('wp_ajax_car_drive_search_cep', 'car_drive_search_cep');
add_action('wp_ajax_nopriv_car_drive_search_cep', 'car_drive_search_cep');

// Hook para AJAX de deletar documento
add_action('wp_ajax_car_drive_delete_document', 'car_drive_delete_document');
add_action('wp_ajax_nopriv_car_drive_delete_document', 'car_drive_delete_document');

// Hook para AJAX de listar documentos
add_action('wp_ajax_car_drive_list_documents', 'car_drive_list_documents');
add_action('wp_ajax_nopriv_car_drive_list_documents', 'car_drive_list_documents');

/**
 * Handle document upload
 */
function car_drive_upload_document() {
    // Verificar nonce
    if (!wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Segurança: Nonce inválido');
        return;
    }
    
    // Verificar permissões
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Você não tem permissão para fazer upload de arquivos');
        return;
    }
    
    // Verificar se há arquivo
    if (empty($_FILES['file'])) {
        wp_send_json_error('Nenhum arquivo enviado');
        return;
    }
    
    // Obter parâmetros
    $entity_type = sanitize_text_field($_POST['entity_type'] ?? '');
    $entity_id = intval($_POST['entity_id'] ?? 0);
    $document_type = sanitize_text_field($_POST['document_type'] ?? 'general');
    
    // Incluir classe de upload se não existir
    if (!class_exists('CarDriveUploadHandler')) {
        require_once CAR_DRIVE_PLUGIN_PATH . 'includes/class-upload-handler.php';
    }
    
    // Processar upload
    $result = CarDriveUploadHandler::handle_upload(
        $_FILES['file'],
        $document_type,
        $entity_type,
        $entity_id
    );
    
    if ($result['success']) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error($result['message']);
    }
}

/**
 * Search CEP using ViaCEP API
 */
function car_drive_search_cep() {
    // Verificar nonce
    if (!wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Segurança: Nonce inválido');
        return;
    }
    
    $cep = preg_replace('/[^0-9]/', '', $_POST['cep'] ?? '');
    
    if (strlen($cep) !== 8) {
        wp_send_json_error('CEP deve conter 8 dígitos');
        return;
    }
    
    // Cache do CEP
    $cache_key = 'car_drive_cep_' . $cep;
    $cached = get_transient($cache_key);
    
    if ($cached !== false) {
        wp_send_json_success($cached);
        return;
    }
    
    // Buscar CEP na API
    $response = wp_remote_get("https://viacep.com.br/ws/{$cep}/json/", array(
        'timeout' => 10,
        'headers' => array(
            'Accept' => 'application/json'
        )
    ));
    
    if (is_wp_error($response)) {
        wp_send_json_error('Erro ao consultar CEP: ' . $response->get_error_message());
        return;
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        wp_send_json_error('Erro ao processar resposta do CEP');
        return;
    }
    
    if (isset($data['erro']) && $data['erro'] === true) {
        wp_send_json_error('CEP não encontrado');
        return;
    }
    
    // Formatar resposta
    $result = array(
        'cep' => $data['cep'] ?? '',
        'endereco' => $data['logradouro'] ?? '',
        'complemento' => $data['complemento'] ?? '',
        'bairro' => $data['bairro'] ?? '',
        'cidade' => $data['localidade'] ?? '',
        'estado' => $data['uf'] ?? '',
        'ibge' => $data['ibge'] ?? '',
        'ddd' => $data['ddd'] ?? ''
    );
    
    // Cache por 30 dias
    set_transient($cache_key, $result, 30 * DAY_IN_SECONDS);
    
    wp_send_json_success($result);
}

/**
 * Delete document
 */
function car_drive_delete_document() {
    // Verificar nonce
    if (!wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Segurança: Nonce inválido');
        return;
    }
    
    // Verificar permissões
    if (!current_user_can('car_drive_full_access')) {
        wp_send_json_error('Você não tem permissão para deletar arquivos');
        return;
    }
    
    $upload_id = intval($_POST['upload_id'] ?? 0);
    
    if ($upload_id <= 0) {
        wp_send_json_error('ID do arquivo inválido');
        return;
    }
    
    // Incluir classe de upload se não existir
    if (!class_exists('CarDriveUploadHandler')) {
        require_once CAR_DRIVE_PLUGIN_PATH . 'includes/class-upload-handler.php';
    }
    
    $result = CarDriveUploadHandler::delete_upload($upload_id);
    
    if ($result['success']) {
        wp_send_json_success($result['message']);
    } else {
        wp_send_json_error($result['message']);
    }
}

/**
 * List documents for entity
 */
function car_drive_list_documents() {
    // Verificar nonce
    if (!wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Segurança: Nonce inválido');
        return;
    }
    
    $entity_type = sanitize_text_field($_POST['entity_type'] ?? '');
    $entity_id = intval($_POST['entity_id'] ?? 0);
    
    if (empty($entity_type) || $entity_id <= 0) {
        wp_send_json_error('Parâmetros inválidos');
        return;
    }
    
    // Incluir classe de upload se não existir
    if (!class_exists('CarDriveUploadHandler')) {
        require_once CAR_DRIVE_PLUGIN_PATH . 'includes/class-upload-handler.php';
    }
    
    $documents = CarDriveUploadHandler::get_entity_uploads($entity_type, $entity_id);
    
    // Formatar documentos para exibição
    $formatted_documents = array();
    foreach ($documents as $doc) {
        $formatted_documents[] = array(
            'id' => $doc->id,
            'file_name' => $doc->file_name,
            'file_url' => $doc->file_url,
            'file_type' => $doc->file_type,
            'file_size' => size_format($doc->file_size, 2),
            'uploaded_date' => date_i18n('d/m/Y H:i', strtotime($doc->created_at)),
            'uploaded_by_name' => get_user_by('id', $doc->uploaded_by)->display_name ?? 'Desconhecido'
        );
    }
    
    wp_send_json_success($formatted_documents);
}

/**
 * Add availability control for drivers
 */
add_action('wp_ajax_car_drive_update_driver_availability', 'car_drive_update_driver_availability');
add_action('wp_ajax_nopriv_car_drive_update_driver_availability', 'car_drive_update_driver_availability');

function car_drive_update_driver_availability() {
    // Verificar nonce
    if (!wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Segurança: Nonce inválido');
        return;
    }
    
    // Verificar permissões
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Você não tem permissão para atualizar disponibilidade');
        return;
    }
    
    $driver_id = intval($_POST['driver_id'] ?? 0);
    $available = ($_POST['available'] ?? 'false') === 'true' ? 1 : 0;
    $available_from = sanitize_text_field($_POST['available_from'] ?? '');
    $available_until = sanitize_text_field($_POST['available_until'] ?? '');
    $notes = sanitize_textarea_field($_POST['notes'] ?? '');
    
    if ($driver_id <= 0) {
        wp_send_json_error('ID do motorista inválido');
        return;
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_motoristas';
    
    // Atualizar disponibilidade
    $result = $wpdb->update(
        $table_name,
        array(
            'disponivel' => $available,
            'disponivel_de' => $available_from ?: null,
            'disponivel_ate' => $available_until ?: null,
            'observacoes_disponibilidade' => $notes
        ),
        array('id' => $driver_id)
    );
    
    if ($result !== false) {
        // Log da mudança
        CarDriveErrorHandler::info('Disponibilidade do motorista atualizada', array(
            'driver_id' => $driver_id,
            'available' => $available,
            'user_id' => get_current_user_id()
        ));
        
        wp_send_json_success('Disponibilidade atualizada com sucesso');
    } else {
        wp_send_json_error('Erro ao atualizar disponibilidade');
    }
}

/**
 * Get driver availability schedule
 */
add_action('wp_ajax_car_drive_get_driver_schedule', 'car_drive_get_driver_schedule');
add_action('wp_ajax_nopriv_car_drive_get_driver_schedule', 'car_drive_get_driver_schedule');

function car_drive_get_driver_schedule() {
    // Verificar nonce
    if (!wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Segurança: Nonce inválido');
        return;
    }
    
    $driver_id = intval($_POST['driver_id'] ?? 0);
    $start_date = sanitize_text_field($_POST['start_date'] ?? date('Y-m-d'));
    $end_date = sanitize_text_field($_POST['end_date'] ?? date('Y-m-d', strtotime('+30 days')));
    
    if ($driver_id <= 0) {
        wp_send_json_error('ID do motorista inválido');
        return;
    }
    
    global $wpdb;
    
    // Buscar rotas do motorista no período
    $routes = $wpdb->get_results($wpdb->prepare(
        "SELECT r.*, 
                p.empresa_id, p.nome as passageiro_nome,
                e.nome_fantasia as empresa_nome
         FROM {$wpdb->prefix}car_drive_rotas r
         LEFT JOIN {$wpdb->prefix}car_drive_passageiros p ON r.passageiro_id = p.id
         LEFT JOIN {$wpdb->prefix}car_drive_empresas e ON p.empresa_id = e.id
         WHERE r.motorista_id = %d
         AND r.data_viagem BETWEEN %s AND %s
         ORDER BY r.data_viagem ASC, r.hora_inicio ASC",
        $driver_id, $start_date, $end_date
    ));
    
    // Buscar informações de disponibilidade
    $driver = $wpdb->get_row($wpdb->prepare(
        "SELECT disponivel, disponivel_de, disponivel_ate, observacoes_disponibilidade
         FROM {$wpdb->prefix}car_drive_motoristas
         WHERE id = %d",
        $driver_id
    ));
    
    // Formatar agenda
    $schedule = array();
    foreach ($routes as $route) {
        $schedule[] = array(
            'id' => $route->id,
            'date' => $route->data_viagem,
            'start_time' => $route->hora_inicio,
            'end_time' => $route->hora_fim,
            'origin' => $route->origem,
            'destination' => $route->destino,
            'passenger' => $route->passageiro_nome,
            'company' => $route->empresa_nome,
            'status' => $route->status,
            'distance' => $route->distancia_km,
            'value' => $route->valor_total
        );
    }
    
    wp_send_json_success(array(
        'availability' => array(
            'is_available' => (bool)$driver->disponivel,
            'available_from' => $driver->disponivel_de,
            'available_until' => $driver->disponivel_ate,
            'notes' => $driver->observacoes_disponibilidade
        ),
        'schedule' => $schedule,
        'total_routes' => count($schedule)
    ));
}
