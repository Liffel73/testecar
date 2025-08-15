<?php
/**
 * CORREÇÃO COMPLETA - ERRO 400 E CONFLITOS AJAX
 * Versão 2.0 - Resolve todos os conflitos de handlers
 */

if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// REMOVER COMPLETAMENTE TODOS OS HANDLERS ANTIGOS
// =====================================================
add_action('plugins_loaded', 'car_drive_remove_all_old_handlers', 1);

function car_drive_remove_all_old_handlers() {
    // Remover TODAS as actions relacionadas a rotas
    $actions_to_remove = array(
        'wp_ajax_car_drive_toggle_rota_status',
        'wp_ajax_nopriv_car_drive_toggle_rota_status',
        'wp_ajax_car_drive_save_rota',
        'wp_ajax_nopriv_car_drive_save_rota',
        'wp_ajax_car_drive_save_rota_fixed',
        'wp_ajax_car_drive_save_rota_corrected',
        'wp_ajax_car_drive_save_rota_definitivo',
        'wp_ajax_car_drive_save_rota_unico',
        'wp_ajax_car_drive_get_rotas',
        'wp_ajax_nopriv_car_drive_get_rotas',
        'wp_ajax_car_drive_get_rotas_stats',
        'wp_ajax_nopriv_car_drive_get_rotas_stats',
        'wp_ajax_car_drive_get_motoristas',
        'wp_ajax_nopriv_car_drive_get_motoristas'
    );
    
    foreach ($actions_to_remove as $action) {
        remove_all_actions($action);
    }
}

// =====================================================
// REGISTRAR APENAS UM HANDLER POR ACTION
// =====================================================
add_action('init', 'car_drive_register_single_handlers', 999);

function car_drive_register_single_handlers() {
    // Garantir que removemos tudo antes
    remove_all_actions('wp_ajax_car_drive_toggle_rota_status');
    remove_all_actions('wp_ajax_nopriv_car_drive_toggle_rota_status');
    remove_all_actions('wp_ajax_car_drive_save_rota');
    remove_all_actions('wp_ajax_nopriv_car_drive_save_rota');
    
    // Registrar apenas os handlers corretos
    add_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_handle_toggle_final');
    add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_handle_toggle_final');
    
    add_action('wp_ajax_car_drive_save_rota', 'car_drive_handle_save_final');
    add_action('wp_ajax_nopriv_car_drive_save_rota', 'car_drive_handle_save_final');
    
    add_action('wp_ajax_car_drive_get_rotas', 'car_drive_handle_get_rotas_final');
    add_action('wp_ajax_nopriv_car_drive_get_rotas', 'car_drive_handle_get_rotas_final');
    
    add_action('wp_ajax_car_drive_get_rotas_stats', 'car_drive_handle_get_stats_final');
    add_action('wp_ajax_nopriv_car_drive_get_rotas_stats', 'car_drive_handle_get_stats_final');
    
    add_action('wp_ajax_car_drive_get_motoristas', 'car_drive_handle_get_motoristas_final');
    add_action('wp_ajax_nopriv_car_drive_get_motoristas', 'car_drive_handle_get_motoristas_final');
}

// =====================================================
// HANDLER FINAL PARA TOGGLE STATUS
// =====================================================
function car_drive_handle_toggle_final() {
    // Headers para evitar cache
    nocache_headers();
    
    // Log detalhado
    error_log('=== CAR DRIVE TOGGLE STATUS FINAL ===');
    error_log('POST data: ' . print_r($_POST, true));
    error_log('REQUEST data: ' . print_r($_REQUEST, true));
    
    // Verificar dados obrigatórios
    if (!isset($_POST['rota_id'])) {
        error_log('Erro: rota_id não enviado');
        wp_send_json_error('ID da rota não foi enviado');
        exit;
    }
    
    if (!isset($_POST['status'])) {
        error_log('Erro: status não enviado');
        wp_send_json_error('Status não foi enviado');
        exit;
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    $rota_id = intval($_POST['rota_id']);
    $new_status = sanitize_text_field($_POST['status']);
    
    error_log("Processando: Rota $rota_id para status $new_status");
    
    // Validações
    if ($rota_id <= 0) {
        error_log("Erro: ID inválido $rota_id");
        wp_send_json_error('ID da rota inválido');
        exit;
    }
    
    $valid_statuses = array('pendente', 'concluida', 'cancelada');
    if (!in_array($new_status, $valid_statuses)) {
        error_log("Erro: Status inválido $new_status");
        wp_send_json_error('Status inválido. Use: pendente, concluida ou cancelada');
        exit;
    }
    
    // Verificar tabela
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        error_log("Erro: Tabela $table_name não existe");
        wp_send_json_error('Tabela de rotas não encontrada');
        exit;
    }
    
    // Buscar rota
    $rota = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $table_name WHERE id = %d",
        $rota_id
    ));
    
    if (!$rota) {
        error_log("Erro: Rota $rota_id não encontrada");
        wp_send_json_error("Rota #$rota_id não encontrada");
        exit;
    }
    
    error_log("Rota encontrada: Status atual = {$rota->status}");
    
    // Se já tem o mesmo status
    if ($rota->status === $new_status) {
        error_log("Status já é $new_status, retornando sucesso");
        wp_send_json_success(array(
            'message' => 'Status já estava definido',
            'rota_id' => $rota_id,
            'new_status' => $new_status
        ));
        exit;
    }
    
    // Atualizar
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
        error_log("Erro SQL: " . $wpdb->last_error);
        wp_send_json_error('Erro no banco: ' . $wpdb->last_error);
        exit;
    }
    
    $messages = array(
        'pendente' => 'retornada para pendente',
        'concluida' => 'marcada como concluída',
        'cancelada' => 'cancelada'
    );
    
    $message = "Rota foi {$messages[$new_status]} com sucesso!";
    
    error_log("Sucesso: $message");
    
    wp_send_json_success(array(
        'message' => $message,
        'rota_id' => $rota_id,
        'new_status' => $new_status,
        'old_status' => $rota->status
    ));
    exit;
}

// =====================================================
// HANDLER FINAL PARA SALVAR ROTA
// =====================================================
function car_drive_handle_save_final() {
    nocache_headers();
    
    error_log('=== CAR DRIVE SAVE ROTA FINAL ===');
    error_log('POST data: ' . print_r($_POST, true));
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Validar campos obrigatórios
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
        error_log('Erros de validação: ' . print_r($errors, true));
        wp_send_json_error(array('errors' => $errors));
        exit;
    }
    
    // Preparar dados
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
    
    error_log("Processando rota: ID = $id");
    
    if ($id > 0) {
        // UPDATE - Verificar se existe
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE id = %d",
            $id
        ));
        
        if (!$exists) {
            error_log("Erro: Rota $id não existe para update");
            wp_send_json_error('Rota não encontrada');
            exit;
        }
        
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->update($table_name, $data, array('id' => $id));
        $message = 'Rota atualizada com sucesso!';
        
        error_log("UPDATE executado para rota $id");
    } else {
        // INSERT
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->insert($table_name, $data);
        $id = $wpdb->insert_id;
        $message = 'Rota criada com sucesso!';
        
        error_log("INSERT executado, novo ID = $id");
    }
    
    if ($result === false) {
        error_log("Erro SQL: " . $wpdb->last_error);
        wp_send_json_error('Erro ao salvar: ' . $wpdb->last_error);
        exit;
    }
    
    error_log("Sucesso: $message");
    
    wp_send_json_success(array(
        'message' => $message,
        'id' => $id,
        'redirect' => home_url('/car-drive/rotas')
    ));
    exit;
}

// =====================================================
// HANDLER PARA GET ROTAS
// =====================================================
function car_drive_handle_get_rotas_final() {
    global $wpdb;
    $rotas_table = $wpdb->prefix . 'car_drive_rotas';
    $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
    
    $query = "
        SELECT r.*, m.nome as motorista_nome 
        FROM $rotas_table r 
        LEFT JOIN $motoristas_table m ON r.motorista_id = m.id 
        ORDER BY r.data_hora DESC
    ";
    
    $rotas = $wpdb->get_results($query);
    
    $formatted = array();
    foreach ($rotas as $rota) {
        $formatted[] = array(
            'id' => intval($rota->id),
            'origem' => $rota->origem,
            'destino' => $rota->destino,
            'motorista_id' => $rota->motorista_id,
            'motorista_nome' => $rota->motorista_nome ?: 'A definir',
            'data_hora' => $rota->data_hora,
            'valor' => floatval($rota->valor),
            'status' => $rota->status ?: 'pendente',
            'observacoes' => $rota->observacoes
        );
    }
    
    wp_send_json_success($formatted);
    exit;
}

// =====================================================
// HANDLER PARA GET STATS
// =====================================================
function car_drive_handle_get_stats_final() {
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_rotas';
    
    $stats = array(
        'pendentes' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table WHERE status = 'pendente'")),
        'concluidas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table WHERE status = 'concluida'")),
        'canceladas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table WHERE status = 'cancelada'"))
    );
    
    wp_send_json_success($stats);
    exit;
}

// =====================================================
// HANDLER PARA GET MOTORISTAS
// =====================================================
function car_drive_handle_get_motoristas_final() {
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_motoristas';
    
    $motoristas = $wpdb->get_results("SELECT id, nome FROM $table WHERE ativo = 1 ORDER BY nome");
    
    wp_send_json_success($motoristas ?: array());
    exit;
}

// =====================================================
// SCRIPT FRONTEND CORRIGIDO
// =====================================================
add_action('wp_footer', 'car_drive_fix_frontend_final', 9999);

function car_drive_fix_frontend_final() {
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/car-drive/rotas') === false) {
        return;
    }
    ?>
    <script>
    // Aguardar jQuery carregar completamente
    (function waitForJQuery() {
        if (typeof jQuery === 'undefined') {
            setTimeout(waitForJQuery, 100);
            return;
        }
        
        jQuery(document).ready(function($) {
            console.log('🔧 Car Drive Fix Final: jQuery pronto');
            
            // Garantir objeto global
            if (typeof window.carDriveAjax === 'undefined') {
                window.carDriveAjax = {
                    ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    nonce: '<?php echo wp_create_nonce('car_drive_nonce'); ?>'
                };
            }
            
            // Função toggle corrigida
            window.toggleRotaStatus = function(rotaId, newStatus) {
                console.log('Toggle Final:', {rotaId, newStatus});
                
                if (window.toggleInProgress) {
                    console.warn('Toggle já em progresso');
                    return false;
                }
                
                const actionText = {
                    'pendente': 'retornar para pendente',
                    'concluida': 'marcar como concluída',
                    'cancelada': 'cancelar'
                }[newStatus] || 'alterar';
                
                if (!confirm(`Deseja ${actionText} esta rota?`)) {
                    return false;
                }
                
                window.toggleInProgress = true;
                
                // Desabilitar botões
                const buttons = $(`button[onclick*="toggleRotaStatus(${rotaId}"]`);
                buttons.prop('disabled', true).text('...');
                
                // Dados da requisição
                const data = {
                    action: 'car_drive_toggle_rota_status',
                    rota_id: rotaId,
                    status: newStatus,
                    nonce: window.carDriveAjax.nonce
                };
                
                console.log('Enviando:', data);
                
                // Fazer requisição
                $.post(window.carDriveAjax.ajax_url, data)
                    .done(function(response) {
                        console.log('Resposta:', response);
                        
                        if (response.success) {
                            showMessage(response.data.message, 'success');
                            
                            setTimeout(function() {
                                if (typeof window.loadRotas === 'function') {
                                    window.loadRotas();
                                }
                                if (typeof window.loadRotasStats === 'function') {
                                    window.loadRotasStats();
                                }
                            }, 1000);
                        } else {
                            showMessage('Erro: ' + (response.data || 'Erro desconhecido'), 'error');
                            buttons.prop('disabled', false).text('Tentar');
                        }
                    })
                    .fail(function(xhr) {
                        console.error('Erro AJAX:', xhr);
                        showMessage('Erro de conexão', 'error');
                        buttons.prop('disabled', false).text('Tentar');
                    })
                    .always(function() {
                        setTimeout(function() {
                            window.toggleInProgress = false;
                        }, 2000);
                    });
                
                return false;
            };
            
            // Função de mensagem
            window.showMessage = function(msg, type) {
                $('.car-drive-msg').remove();
                
                const bgColor = type === 'success' ? '#d4edda' : '#f8d7da';
                const textColor = type === 'success' ? '#155724' : '#721c24';
                const icon = type === 'success' ? '✅' : '❌';
                
                const $msg = $(`
                    <div class="car-drive-msg" style="
                        position: fixed; top: 100px; right: 20px; z-index: 999999;
                        background: ${bgColor}; color: ${textColor};
                        padding: 15px 20px; border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                        max-width: 400px; display: flex; align-items: center; gap: 10px;
                    ">
                        <span>${icon}</span>
                        <span>${msg}</span>
                    </div>
                `);
                
                $('body').append($msg);
                
                setTimeout(function() {
                    $msg.fadeOut(300, function() {
                        $(this).remove();
                    });
                }, 5000);
            };
            
            console.log('✅ Car Drive Fix Final: Pronto');
        });
    })();
    </script>
    <?php
}

// Log de inicialização
error_log('Car Drive: Fix Complete v2.0 Loaded');
