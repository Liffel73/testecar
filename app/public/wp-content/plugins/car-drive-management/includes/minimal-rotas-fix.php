<?php
/**
 * CORREÇÃO MÍNIMA - Apenas resolver erro data_hora
 * NÃO INTERFERE COM CSS OU ENQUEUE EXISTENTE
 */

if (!defined('ABSPATH')) {
    exit;
}

// Apenas registrar um handler AJAX melhorado, sem mexer em mais nada
add_action('wp_ajax_car_drive_save_rota_fixed', 'car_drive_save_rota_minimal_fix');

function car_drive_save_rota_minimal_fix() {
    global $wpdb;
    
    // Verificar permissões básicas
    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Sem permissão');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Coletar dados
    $origem = sanitize_textarea_field($_POST['origem'] ?? '');
    $destino = sanitize_textarea_field($_POST['destino'] ?? '');
    $data_hora = sanitize_text_field($_POST['data_hora'] ?? '');
    $valor = floatval($_POST['valor'] ?? 0);
    
    // Validação básica
    if (empty($origem) || empty($destino) || empty($data_hora) || $valor <= 0) {
        wp_send_json_error('Dados obrigatórios não preenchidos');
    }
    
    // Preparar dados baseado na estrutura REAL da tabela
    $data = [
        'origem' => $origem,
        'destino' => $destino,
        'data_hora' => $data_hora,
        'valor' => $valor, // Vai para campo 'valor' se existir
        'preco' => $valor, // Vai para campo 'preco' se existir  
        'status' => 'agendada', // Status compatível com enum
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? ''),
        'empresa_id' => 1, // Empresa padrão
        'nome' => substr($origem . ' → ' . $destino, 0, 255),
        'ativo' => 1,
        'created_at' => current_time('mysql'),
        'updated_at' => current_time('mysql')
    ];
    
    // Adicionar motorista se selecionado
    $motorista_id = intval($_POST['motorista_id'] ?? 0);
    if ($motorista_id > 0) {
        $data['motorista_id'] = $motorista_id;
    }
    
    // Inserir no banco
    $result = $wpdb->insert($table_name, $data);
    
    if ($result === false) {
        wp_send_json_error('Erro no banco: ' . $wpdb->last_error);
    }
    
    wp_send_json_success([
        'message' => 'Rota salva com sucesso!',
        'id' => $wpdb->insert_id
    ]);
}

// Log discreto
error_log('Car Drive: Correção mínima de rotas carregada');
