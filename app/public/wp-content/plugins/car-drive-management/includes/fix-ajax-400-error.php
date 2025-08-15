<?php
/**
 * CORREÇÃO EMERGENCIAL - ERRO 400 AJAX
 * Resolve conflitos de handlers e erro 400 no toggle de status
 */

if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// LIMPAR TODOS OS HANDLERS CONFLITANTES
// =====================================================
add_action('init', 'car_drive_fix_ajax_400_error', 1);

function car_drive_fix_ajax_400_error() {
    global $wp_filter;
    
    // Lista completa de actions que podem estar em conflito
    $actions_to_clean = array(
        'wp_ajax_car_drive_toggle_rota_status',
        'wp_ajax_nopriv_car_drive_toggle_rota_status',
        'wp_ajax_car_drive_save_rota',
        'wp_ajax_nopriv_car_drive_save_rota',
        'wp_ajax_car_drive_save_rota_fixed',
        'wp_ajax_car_drive_save_rota_corrected',
        'wp_ajax_car_drive_get_rotas',
        'wp_ajax_nopriv_car_drive_get_rotas',
        'wp_ajax_car_drive_get_rotas_stats',
        'wp_ajax_nopriv_car_drive_get_rotas_stats'
    );
    
    // Limpar TODOS os handlers existentes
    foreach ($actions_to_clean as $action) {
        remove_all_actions($action);
    }
}

// =====================================================
// REGISTRAR HANDLERS CORRETOS COM PRIORIDADE ALTA
// =====================================================
add_action('init', 'car_drive_register_correct_handlers', 2);

function car_drive_register_correct_handlers() {
    // Handler para Toggle Status
    add_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_handle_toggle_status_fix400', 1);
    add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_handle_toggle_status_fix400', 1);
    
    // Handler para Salvar Rota
    add_action('wp_ajax_car_drive_save_rota', 'car_drive_handle_save_rota_fix400', 1);
    add_action('wp_ajax_nopriv_car_drive_save_rota', 'car_drive_handle_save_rota_fix400', 1);
    
    // Handler para Get Rotas
    add_action('wp_ajax_car_drive_get_rotas', 'car_drive_handle_get_rotas_fix400', 1);
    add_action('wp_ajax_nopriv_car_drive_get_rotas', 'car_drive_handle_get_rotas_fix400', 1);
    
    // Handler para Stats
    add_action('wp_ajax_car_drive_get_rotas_stats', 'car_drive_handle_get_stats_fix400', 1);
    add_action('wp_ajax_nopriv_car_drive_get_rotas_stats', 'car_drive_handle_get_stats_fix400', 1);
}

// =====================================================
// HANDLER TOGGLE STATUS - VERSÃO CORRIGIDA
// =====================================================
function car_drive_handle_toggle_status_fix400() {
    // Log para debug
    error_log('Car Drive: Toggle Status Handler Executado (Fix 400)');
    error_log('POST Data: ' . print_r($_POST, true));
    
    // Verificar se os dados necessários estão presentes
    if (!isset($_POST['rota_id']) || !isset($_POST['status'])) {
        wp_send_json_error('Dados incompletos. Rota ID e status são obrigatórios.');
        return;
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    $rota_id = intval($_POST['rota_id']);
    $new_status = sanitize_text_field($_POST['status']);
    
    // Validações
    if ($rota_id <= 0) {
        wp_send_json_error('ID da rota inválido: ' . $rota_id);
        return;
    }
    
    $valid_statuses = array('pendente', 'concluida', 'cancelada');
    if (!in_array($new_status, $valid_statuses)) {
        wp_send_json_error('Status inválido: ' . $new_status . '. Use: ' . implode(', ', $valid_statuses));
        return;
    }
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de rotas não encontrada. Verifique a instalação do plugin.');
        return;
    }
    
    try {
        // Verificar se a rota existe
        $rota = $wpdb->get_row($wpdb->prepare(
            "SELECT id, status, origem, destino FROM $table_name WHERE id = %d",
            $rota_id
        ));
        
        if (!$rota) {
            wp_send_json_error("Rota #$rota_id não encontrada no banco de dados.");
            return;
        }
        
        // Se o status já é o mesmo, retornar sucesso
        if ($rota->status === $new_status) {
            wp_send_json_success(array(
                'message' => 'Status já estava definido como ' . $new_status,
                'rota_id' => $rota_id,
                'new_status' => $new_status,
                'changed' => false
            ));
            return;
        }
        
        // Atualizar o status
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
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
            return;
        }
        
        // Mensagens de sucesso
        $messages = array(
            'pendente' => 'retornada para pendente',
            'concluida' => 'marcada como concluída',
            'cancelada' => 'cancelada'
        );
        
        $message = isset($messages[$new_status]) 
            ? "Rota foi {$messages[$new_status]} com sucesso!" 
            : "Status da rota atualizado com sucesso!";
        
        error_log("Car Drive: Rota $rota_id alterada para $new_status com sucesso");
        
        wp_send_json_success(array(
            'message' => $message,
            'rota_id' => $rota_id,
            'new_status' => $new_status,
            'old_status' => $rota->status,
            'changed' => true
        ));
        
    } catch (Exception $e) {
        error_log('Car Drive Toggle Error: ' . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER GET ROTAS - VERSÃO CORRIGIDA
// =====================================================
function car_drive_handle_get_rotas_fix400() {
    global $wpdb;
    $rotas_table = $wpdb->prefix . 'car_drive_rotas';
    $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") !== $rotas_table) {
        wp_send_json_error('Tabela de rotas não encontrada.');
        return;
    }
    
    try {
        // Query simplificada
        $query = "
            SELECT r.*, m.nome as motorista_nome 
            FROM $rotas_table r 
            LEFT JOIN $motoristas_table m ON r.motorista_id = m.id 
            ORDER BY r.data_hora DESC
        ";
        
        $rotas = $wpdb->get_results($query);
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco: ' . $wpdb->last_error);
            return;
        }
        
        // Formatar dados
        $rotas_formatadas = array();
        foreach ($rotas as $rota) {
            $rotas_formatadas[] = array(
                'id' => intval($rota->id),
                'origem' => $rota->origem,
                'destino' => $rota->destino,
                'motorista_id' => $rota->motorista_id ? intval($rota->motorista_id) : null,
                'motorista_nome' => $rota->motorista_nome ?: 'A definir',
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
        wp_send_json_error('Erro: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER GET STATS - VERSÃO CORRIGIDA
// =====================================================
function car_drive_handle_get_stats_fix400() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_success(array(
            'pendentes' => 0,
            'concluidas' => 0,
            'canceladas' => 0,
            'total' => 0
        ));
        return;
    }
    
    try {
        $stats = array(
            'pendentes' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pendente'")),
            'concluidas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida'")),
            'canceladas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada'")),
            'total' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_name"))
        );
        
        wp_send_json_success($stats);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER SAVE ROTA - VERSÃO CORRIGIDA
// =====================================================
function car_drive_handle_save_rota_fix400() {
    // Verificar permissões
    if (!current_user_can('manage_options') && 
        !current_user_can('car_drive_full_access') && 
        !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
        return;
    }
    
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
        return;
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
    
    try {
        if ($id > 0) {
            // Verificar se existe antes de atualizar
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_name WHERE id = %d",
                $id
            ));
            
            if (!$exists) {
                wp_send_json_error('Rota não encontrada para atualização');
                return;
            }
            
            // Atualizar
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Rota atualizada com sucesso!';
        } else {
            // Criar nova
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Rota criada com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar: ' . $wpdb->last_error);
            return;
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
// SCRIPT PARA DEBUG E CORREÇÃO NO FRONTEND
// =====================================================
add_action('wp_footer', 'car_drive_fix_400_frontend_script', 999);

function car_drive_fix_400_frontend_script() {
    // Apenas nas páginas de rotas
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/car-drive/rotas') === false) {
        return;
    }
    ?>
    <script>
    (function($) {
        console.log('🔧 Car Drive: Fix 400 Error Script Loaded');
        
        // Garantir que o objeto existe
        if (typeof window.carDriveAjax === 'undefined') {
            window.carDriveAjax = {
                ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
                nonce: '<?php echo wp_create_nonce('car_drive_nonce'); ?>'
            };
        }
        
        // Sobrescrever função toggleRotaStatus
        window.toggleRotaStatus = function(rotaId, newStatus) {
            console.log('Toggle Status:', {rotaId, newStatus});
            
            // Prevenir múltiplos cliques
            if (window.toggleInProgress) {
                console.warn('Toggle já em andamento');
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
            
            // Desabilitar botões
            const buttons = $(`button[onclick*="toggleRotaStatus(${rotaId}"]`);
            const originalHtml = buttons.html();
            buttons.prop('disabled', true).html('...');
            
            // Preparar dados
            const requestData = {
                action: 'car_drive_toggle_rota_status',
                rota_id: rotaId,
                status: newStatus,
                nonce: window.carDriveAjax.nonce || 'test'
            };
            
            console.log('Enviando requisição:', requestData);
            
            // Fazer requisição AJAX
            $.ajax({
                url: window.carDriveAjax.ajax_url,
                type: 'POST',
                data: requestData,
                dataType: 'json',
                success: function(response) {
                    console.log('Resposta recebida:', response);
                    
                    if (response.success) {
                        // Mostrar mensagem de sucesso
                        showToast(response.data.message, 'success');
                        
                        // Recarregar dados após 1 segundo
                        setTimeout(function() {
                            if (typeof window.loadRotas === 'function') {
                                window.loadRotas();
                            }
                            if (typeof window.loadRotasStats === 'function') {
                                window.loadRotasStats();
                            }
                        }, 1000);
                    } else {
                        // Mostrar erro
                        const errorMsg = response.data?.message || response.data || 'Erro desconhecido';
                        showToast('Erro: ' + errorMsg, 'error');
                        console.error('Erro na resposta:', response);
                        
                        // Restaurar botões
                        buttons.prop('disabled', false).html(originalHtml);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erro AJAX:', {xhr, status, error});
                    console.error('Response Text:', xhr.responseText);
                    
                    let errorMessage = 'Erro de conexão';
                    
                    if (xhr.status === 400) {
                        errorMessage = 'Requisição inválida. Verifique os dados.';
                    } else if (xhr.status === 403) {
                        errorMessage = 'Sem permissão';
                    } else if (xhr.status === 500) {
                        errorMessage = 'Erro no servidor';
                    }
                    
                    showToast(errorMessage, 'error');
                    
                    // Restaurar botões
                    buttons.prop('disabled', false).html(originalHtml);
                },
                complete: function() {
                    // Liberar flag após 2 segundos
                    setTimeout(function() {
                        window.toggleInProgress = false;
                    }, 2000);
                }
            });
        };
        
        // Função de toast melhorada
        window.showToast = function(message, type) {
            // Remover toasts anteriores
            $('.car-drive-toast').remove();
            
            const colors = {
                success: { bg: '#d4edda', text: '#155724', icon: '✅', border: '#c3e6cb' },
                error: { bg: '#f8d7da', text: '#721c24', icon: '❌', border: '#f5c6cb' },
                info: { bg: '#d1ecf1', text: '#0c5460', icon: 'ℹ️', border: '#bee5eb' }
            };
            
            const style = colors[type] || colors.info;
            
            const toast = $(`
                <div class="car-drive-toast" style="
                    position: fixed; 
                    top: 80px; 
                    right: 20px; 
                    z-index: 99999;
                    background: ${style.bg}; 
                    color: ${style.text}; 
                    border: 1px solid ${style.border};
                    padding: 15px 20px; 
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    max-width: 400px;
                    min-width: 250px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    animation: slideInRight 0.3s ease;
                ">
                    <span style="font-size: 1.2em;">${style.icon}</span>
                    <span style="flex: 1;">${message}</span>
                </div>
            `);
            
            $('body').append(toast);
            
            // Auto-remover após 5 segundos
            setTimeout(function() {
                toast.css('animation', 'slideOutRight 0.3s ease');
                setTimeout(function() {
                    toast.remove();
                }, 300);
            }, 5000);
        };
        
        // Adicionar CSS para animações se não existir
        if (!$('#car-drive-toast-styles').length) {
            $('head').append(`
                <style id="car-drive-toast-styles">
                    @keyframes slideInRight {
                        from {
                            transform: translateX(100%);
                            opacity: 0;
                        }
                        to {
                            transform: translateX(0);
                            opacity: 1;
                        }
                    }
                    @keyframes slideOutRight {
                        from {
                            transform: translateX(0);
                            opacity: 1;
                        }
                        to {
                            transform: translateX(100%);
                            opacity: 0;
                        }
                    }
                </style>
            `);
        }
        
        console.log('🔧 Car Drive: Fix 400 Script Ready');
        
    })(jQuery);
    </script>
    <?php
}

// Log de inicialização
error_log('Car Drive: Fix 400 Error Module Loaded - v1.0');
