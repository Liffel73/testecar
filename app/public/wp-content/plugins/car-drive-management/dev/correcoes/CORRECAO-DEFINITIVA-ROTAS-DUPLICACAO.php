<?php
/**
 * CORREÇÃO DEFINITIVA - ROTAS DUPLICAÇÃO - VERSÃO SIMPLIFICADA
 * Resolve completamente o problema de duplicação de rotas
 */

if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// REMOVER HANDLERS DUPLICADOS
// =====================================================

function car_drive_limpar_handlers_duplicados() {
    global $wp_filter;
    
    $actions_to_clean = array(
        'wp_ajax_car_drive_toggle_rota_status',
        'wp_ajax_nopriv_car_drive_toggle_rota_status',
        'wp_ajax_car_drive_save_rota',
        'wp_ajax_car_drive_save_rota_fixed',
        'wp_ajax_car_drive_save_rota_corrected'
    );
    
    foreach ($actions_to_clean as $action) {
        if (isset($wp_filter[$action])) {
            error_log("Car Drive: Limpando handlers para $action");
            unset($wp_filter[$action]);
        }
    }
}

// Executar limpeza
add_action('init', 'car_drive_limpar_handlers_duplicados', 1);

// =====================================================
// HANDLER ÚNICO PARA TOGGLE STATUS (ANTI-DUPLICAÇÃO)
// =====================================================

add_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_toggle_status_unico', 10);
add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_toggle_status_unico', 10);

function car_drive_toggle_status_unico() {
    error_log('Car Drive: Toggle status único executado');
    
    // Anti-duplicação: verificar se já processou
    $request_id = md5(serialize($_POST));
    $cache_key = 'car_drive_processed_' . $request_id;
    
    if (get_transient($cache_key)) {
        wp_send_json_error('Requisição já processada');
    }
    set_transient($cache_key, true, 30);
    
    global $wpdb;
    
    $rota_id = intval($_POST['rota_id'] ?? 0);
    $new_status = sanitize_text_field($_POST['status'] ?? '');
    
    if ($rota_id <= 0) {
        wp_send_json_error('ID da rota inválido');
    }
    
    if (!in_array($new_status, array('pendente', 'concluida', 'cancelada'))) {
        wp_send_json_error('Status inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Verificar se rota existe
    $rota = $wpdb->get_row($wpdb->prepare(
        "SELECT id, status FROM $table_name WHERE id = %d",
        $rota_id
    ));
    
    if (!$rota) {
        wp_send_json_error("Rota ID {$rota_id} não encontrada");
    }
    
    // Se status já é o mesmo, não fazer nada
    if ($rota->status === $new_status) {
        wp_send_json_success(array(
            'message' => 'Status já estava definido como ' . $new_status,
            'rota_id' => $rota_id,
            'new_status' => $new_status
        ));
    }
    
    // Fazer UPDATE (nunca INSERT)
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
        wp_send_json_error('Erro no banco: ' . $wpdb->last_error);
    }
    
    $messages = array(
        'pendente' => 'retornada para pendente',
        'concluida' => 'marcada como concluída',
        'cancelada' => 'cancelada'
    );
    
    error_log("Car Drive: Rota {$rota_id} {$messages[$new_status]}");
    
    wp_send_json_success(array(
        'message' => "Rota {$messages[$new_status]} com sucesso!",
        'rota_id' => $rota_id,
        'new_status' => $new_status
    ));
}

// =====================================================
// HANDLER ÚNICO PARA SALVAR ROTA
// =====================================================

add_action('wp_ajax_car_drive_save_rota', 'car_drive_save_rota_unico', 10);
add_action('wp_ajax_car_drive_save_rota_fixed', 'car_drive_save_rota_unico', 10);

function car_drive_save_rota_unico() {
    error_log('Car Drive: Save rota único executado');
    
    if (!current_user_can('manage_options') && 
        !current_user_can('car_drive_full_access') && 
        !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Validações
    $origem = sanitize_textarea_field($_POST['origem'] ?? '');
    $destino = sanitize_textarea_field($_POST['destino'] ?? '');
    $data_hora = sanitize_text_field($_POST['data_hora'] ?? '');
    $valor = floatval($_POST['valor'] ?? 0);
    
    $errors = array();
    if (empty($origem)) $errors['origem'] = 'Origem é obrigatória';
    if (empty($destino)) $errors['destino'] = 'Destino é obrigatório';
    if (empty($data_hora)) $errors['data_hora'] = 'Data e horário são obrigatórios';
    if ($valor <= 0) $errors['valor'] = 'Valor deve ser maior que zero';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    // Dados para inserção/atualização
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
            // UPDATE
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Rota atualizada com sucesso!';
        } else {
            // INSERT
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Rota criada com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/rotas')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro: ' . $e->getMessage());
    }
}

// =====================================================
// SCRIPT FRONTEND ANTI-DUPLICAÇÃO
// =====================================================

add_action('wp_footer', 'car_drive_script_anti_duplicacao', 999);

function car_drive_script_anti_duplicacao() {
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/rotas') === false) {
        return;
    }
    ?>
    <script>
    jQuery(document).ready(function($) {
        console.log('🔧 Car Drive: Anti-duplicação ativo');
        
        // Substituir função toggleRotaStatus
        window.toggleRotaStatus = function(rotaId, newStatus) {
            if (window.toggleInProgress) {
                console.log('⚠️ Toggle em andamento, ignorando');
                return;
            }
            
            const actionText = {
                'pendente': 'retornar para pendente',
                'concluida': 'marcar como concluída',
                'cancelada': 'cancelar'
            }[newStatus] || 'alterar status da';
            
            if (!confirm(`Tem certeza que deseja ${actionText} esta rota?`)) {
                return;
            }
            
            window.toggleInProgress = true;
            
            const buttons = $(`button[onclick*="toggleRotaStatus(${rotaId}"]`);
            buttons.prop('disabled', true).text('...');
            
            $.ajax({
                url: '/wp-admin/admin-ajax.php',
                type: 'POST',
                data: {
                    action: 'car_drive_toggle_rota_status',
                    rota_id: rotaId,
                    status: newStatus,
                    nonce: 'test'
                },
                success: function(response) {
                    if (response.success) {
                        showToast(response.data.message, 'success');
                        setTimeout(() => {
                            if (typeof window.loadRotas === 'function') window.loadRotas();
                            if (typeof window.loadRotasStats === 'function') window.loadRotasStats();
                        }, 1000);
                    } else {
                        showToast('Erro: ' + (response.data?.message || 'Erro desconhecido'), 'error');
                        buttons.prop('disabled', false).text('Tentar novamente');
                    }
                },
                error: function() {
                    showToast('Erro de conexão', 'error');
                    buttons.prop('disabled', false).text('Tentar novamente');
                },
                complete: function() {
                    setTimeout(() => { window.toggleInProgress = false; }, 2000);
                }
            });
        };
        
        // Função de toast
        window.showToast = function(message, type) {
            const colors = {
                success: { bg: '#d4edda', text: '#155724', icon: '✅' },
                error: { bg: '#f8d7da', text: '#721c24', icon: '❌' }
            };
            const color = colors[type] || colors.success;
            
            const toast = $(`
                <div class="car-drive-toast" style="
                    position: fixed; top: 20px; right: 20px; z-index: 9999;
                    background: ${color.bg}; color: ${color.text}; 
                    padding: 15px 20px; border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    max-width: 300px;
                ">
                    <strong>${color.icon}</strong> ${message}
                </div>
            `);
            
            $('body').append(toast);
            setTimeout(() => toast.fadeOut(300, () => toast.remove()), 4000);
        };
    });
    </script>
    <?php
}

// =====================================================
// CORREÇÃO DE ENQUEUE SCRIPTS
// =====================================================

add_action('wp_enqueue_scripts', 'car_drive_fix_scripts_duplicados', 999);

function car_drive_fix_scripts_duplicados() {
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/rotas') === false) {
        return;
    }
    
    // Remover scripts duplicados
    wp_dequeue_script('car-drive-combined');
    wp_dequeue_script('car-drive-dashboard');
    
    // Garantir jQuery
    wp_enqueue_script('jquery');
    
    // Localizar dados AJAX
    wp_localize_script('jquery', 'carDriveAjax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('car_drive_nonce')
    ));
}

// Log de inicialização
error_log('Car Drive: Correção definitiva de duplicação carregada (versão simplificada)');
