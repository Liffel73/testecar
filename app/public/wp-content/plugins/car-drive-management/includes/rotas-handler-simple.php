<?php
/**
 * HANDLER SIMPLIFICADO DE ROTAS - SUBSTITUI TODOS OS OUTROS
 * Este arquivo deve ser incluído SOZINHO, sem outros handlers
 */

if (!defined('ABSPATH')) {
    exit;
}

// Remover TUDO antes de registrar
add_action('init', function() {
    // Lista completa de actions para limpar
    $all_actions = [
        'wp_ajax_car_drive_toggle_rota_status',
        'wp_ajax_nopriv_car_drive_toggle_rota_status',
        'wp_ajax_car_drive_save_rota',
        'wp_ajax_nopriv_car_drive_save_rota',
        'wp_ajax_car_drive_get_rotas',
        'wp_ajax_nopriv_car_drive_get_rotas',
        'wp_ajax_car_drive_get_rotas_stats',
        'wp_ajax_nopriv_car_drive_get_rotas_stats'
    ];
    
    foreach ($all_actions as $action) {
        remove_all_actions($action, 0);
        remove_all_actions($action, 1);
        remove_all_actions($action, 5);
        remove_all_actions($action, 10);
        remove_all_actions($action, 999);
    }
}, 1);

// Registrar handlers únicos
add_action('init', function() {
    
    // TOGGLE STATUS
    add_action('wp_ajax_car_drive_toggle_rota_status', function() {
        header('Content-Type: application/json');
        
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_rotas';
        
        $rota_id = intval($_POST['rota_id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? '');
        
        if (!$rota_id || !$status) {
            wp_send_json_error('Dados incompletos');
            die();
        }
        
        if (!in_array($status, ['pendente', 'concluida', 'cancelada'])) {
            wp_send_json_error('Status inválido');
            die();
        }
        
        $result = $wpdb->update(
            $table,
            ['status' => $status, 'updated_at' => current_time('mysql')],
            ['id' => $rota_id]
        );
        
        if ($result !== false) {
            wp_send_json_success([
                'message' => 'Status alterado com sucesso!',
                'rota_id' => $rota_id,
                'new_status' => $status
            ]);
        } else {
            wp_send_json_error('Erro ao alterar status');
        }
        die();
    });
    
    add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', function() {
        wp_send_json_error('Login necessário');
        die();
    });
    
    // GET ROTAS
    add_action('wp_ajax_car_drive_get_rotas', function() {
        global $wpdb;
        $rotas = $wpdb->prefix . 'car_drive_rotas';
        $motoristas = $wpdb->prefix . 'car_drive_motoristas';
        $paradas_table = $wpdb->prefix . 'car_drive_paradas';
        
        $results = $wpdb->get_results("
            SELECT r.*, m.nome as motorista_nome 
            FROM $rotas r 
            LEFT JOIN $motoristas m ON r.motorista_id = m.id 
            ORDER BY r.id DESC
        ");
        // anexar paradas ordenadas
        $list = [];
        foreach ($results as $r) {
            $paradas = $wpdb->get_results($wpdb->prepare("SELECT endereco, latitude, longitude, ordem FROM $paradas_table WHERE rota_id = %d ORDER BY ordem ASC", $r->id));
            $r->paradas = array_map(function($p){
                return [
                    'formatted' => $p->endereco,
                    'lat' => $p->latitude,
                    'lng' => $p->longitude,
                    'ordem' => intval($p->ordem)
                ];
            }, $paradas ?: []);
            $list[] = $r;
        }
        
        wp_send_json_success($list ?: []);
        die();
    });
    
    add_action('wp_ajax_nopriv_car_drive_get_rotas', function() {
        wp_ajax_car_drive_get_rotas();
    });
    
    // GET STATS
    add_action('wp_ajax_car_drive_get_rotas_stats', function() {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_rotas';
        
        wp_send_json_success([
            'pendentes' => $wpdb->get_var("SELECT COUNT(*) FROM $table WHERE status = 'pendente'") ?: 0,
            'concluidas' => $wpdb->get_var("SELECT COUNT(*) FROM $table WHERE status = 'concluida'") ?: 0,
            'canceladas' => $wpdb->get_var("SELECT COUNT(*) FROM $table WHERE status = 'cancelada'") ?: 0
        ]);
        die();
    });
    
    add_action('wp_ajax_nopriv_car_drive_get_rotas_stats', function() {
        wp_ajax_car_drive_get_rotas_stats();
    });
    
    // Removido handler simplificado de motoristas para não interferir no módulo Motoristas
    
    // SAVE ROTA
    add_action('wp_ajax_car_drive_save_rota', function() {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_rotas';
        $paradas_table = $wpdb->prefix . 'car_drive_paradas';
        
        $id = intval($_POST['id'] ?? 0);
        $data = [
            'origem' => sanitize_textarea_field($_POST['origem'] ?? ''),
            'destino' => sanitize_textarea_field($_POST['destino'] ?? ''),
            'motorista_id' => intval($_POST['motorista_id'] ?? 0) ?: null,
            'data_hora' => sanitize_text_field($_POST['data_hora'] ?? ''),
            'valor' => floatval($_POST['valor'] ?? 0),
            'status' => sanitize_text_field($_POST['status'] ?? 'pendente'),
            'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? '')
        ];
        
        if ($id > 0) {
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table, $data, ['id' => $id]);
            $message = 'Rota atualizada!';
        } else {
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table, $data);
            $id = $wpdb->insert_id;
            $message = 'Rota criada!';
        }
        
        if ($result !== false) {
            // salvar paradas
            $paradas_json = wp_unslash($_POST['paradas_json'] ?? '[]');
            $paradas = json_decode($paradas_json, true);
            if (is_array($paradas)) {
                $wpdb->delete($paradas_table, ['rota_id' => $id]);
                $ordem = 1;
                foreach ($paradas as $p) {
                    $endereco = sanitize_text_field($p['formatted'] ?? ($p['endereco'] ?? ''));
                    if (!$endereco) continue;
                    $wpdb->insert($paradas_table, [
                        'rota_id' => $id,
                        'endereco' => $endereco,
                        'latitude' => isset($p['lat']) ? floatval($p['lat']) : null,
                        'longitude' => isset($p['lng']) ? floatval($p['lng']) : null,
                        'ordem' => $ordem++,
                        'created_at' => current_time('mysql'),
                        'updated_at' => current_time('mysql')
                    ]);
                }
            }
            wp_send_json_success([
                'message' => $message,
                'id' => $id,
                'redirect' => home_url('/car-drive/rotas')
            ]);
        } else {
            wp_send_json_error('Erro ao salvar');
        }
        die();
    });
    
    add_action('wp_ajax_nopriv_car_drive_save_rota', function() {
        wp_send_json_error('Login necessário');
        die();
    });
    
}, 999);

// Log para confirmar carregamento
error_log('Car Drive: Rotas Handler Simples Carregado');
