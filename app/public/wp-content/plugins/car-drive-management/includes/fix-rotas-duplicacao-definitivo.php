<?php
/**
 * CORREÇÃO DEFINITIVA - DUPLICAÇÃO DE ROTAS
 * Resolve completamente o problema de duplicação ao editar status
 * 
 * @package CarDriveManagement
 * @version 2.0.1
 */

if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// 1. LIMPAR TODOS OS HANDLERS DUPLICADOS
// =====================================================

add_action('init', 'car_drive_clean_duplicate_handlers', 1);

function car_drive_clean_duplicate_handlers() {
    global $wp_filter;
    
    // Lista de actions que precisam ser limpas
    $actions_to_clean = array(
        'wp_ajax_car_drive_toggle_rota_status',
        'wp_ajax_nopriv_car_drive_toggle_rota_status',
        'wp_ajax_car_drive_save_rota',
        'wp_ajax_nopriv_car_drive_save_rota',
        'wp_ajax_car_drive_save_rota_fixed',
        'wp_ajax_car_drive_save_rota_corrected'
    );
    
    foreach ($actions_to_clean as $action) {
        if (isset($wp_filter[$action])) {
            $wp_filter[$action] = new WP_Hook();
        }
    }
    
    error_log('Car Drive: Handlers duplicados limpos');
}

// =====================================================
// 2. REGISTRAR HANDLER ÚNICO PARA SALVAR ROTA
// =====================================================

add_action('wp_ajax_car_drive_save_rota', 'car_drive_save_rota_definitivo', 5);
add_action('wp_ajax_nopriv_car_drive_save_rota', 'car_drive_save_rota_definitivo', 5);

function car_drive_save_rota_definitivo() {
    // Verificar permissões
    if (!current_user_can('manage_options') && 
        !current_user_can('car_drive_full_access') && 
        !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Log para debug
    error_log('Car Drive Save Rota: ' . json_encode($_POST));
    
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
    
    // IMPORTANTE: Verificar se é UPDATE ou INSERT
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            // VERIFICAR SE A ROTA EXISTE ANTES DE ATUALIZAR
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_name WHERE id = %d",
                $id
            ));
            
            if (!$existing) {
                wp_send_json_error('Rota não encontrada para atualização');
            }
            
            // ATUALIZAR rota existente
            $data['updated_at'] = current_time('mysql');
            
            // Usar WHERE específico para garantir que só atualize o registro correto
            $result = $wpdb->update(
                $table_name, 
                $data, 
                array('id' => $id),
                null, // formato dos dados
                array('%d') // formato do WHERE
            );
            
            if ($result === false) {
                wp_send_json_error('Erro ao atualizar rota: ' . $wpdb->last_error);
            }
            
            $message = 'Rota atualizada com sucesso!';
            error_log("Car Drive: Rota $id atualizada");
            
        } else {
            // CRIAR nova rota
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            
            $result = $wpdb->insert($table_name, $data);
            
            if ($result === false) {
                wp_send_json_error('Erro ao criar rota: ' . $wpdb->last_error);
            }
            
            $id = $wpdb->insert_id;
            $message = 'Rota criada com sucesso!';
            error_log("Car Drive: Nova rota criada com ID $id");
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/rotas')
        ));
        
    } catch (Exception $e) {
        error_log('Car Drive Save Error: ' . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// 3. REGISTRAR HANDLER ÚNICO PARA TOGGLE STATUS
// =====================================================

add_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_toggle_status_definitivo', 5);
add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_toggle_status_definitivo', 5);

function car_drive_toggle_status_definitivo() {
    // Prevenir processamento duplicado
    static $processed = false;
    if ($processed) {
        wp_send_json_error('Requisição já processada');
    }
    $processed = true;
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    $rota_id = intval($_POST['rota_id'] ?? 0);
    $new_status = sanitize_text_field($_POST['status'] ?? '');
    
    // Log para debug
    error_log("Car Drive Toggle: Rota $rota_id para status $new_status");
    
    // Validações
    if ($rota_id <= 0) {
        wp_send_json_error('ID da rota inválido');
    }
    
    if (!in_array($new_status, array('pendente', 'concluida', 'cancelada'))) {
        wp_send_json_error('Status inválido: ' . $new_status);
    }
    
    try {
        // Verificar se a rota existe e obter status atual
        $rota = $wpdb->get_row($wpdb->prepare(
            "SELECT id, status FROM $table_name WHERE id = %d",
            $rota_id
        ));
        
        if (!$rota) {
            wp_send_json_error("Rota com ID $rota_id não encontrada");
        }
        
        // Se o status já é o mesmo, não fazer nada
        if ($rota->status === $new_status) {
            wp_send_json_success(array(
                'message' => 'Status já está definido como ' . $new_status,
                'rota_id' => $rota_id,
                'new_status' => $new_status
            ));
        }
        
        // ATUALIZAR o status (NUNCA inserir nova rota)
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
        
        // Mensagens de sucesso
        $status_messages = array(
            'pendente' => 'retornada para pendente',
            'concluida' => 'marcada como concluída',
            'cancelada' => 'cancelada'
        );
        
        $message = "Rota foi {$status_messages[$new_status]} com sucesso!";
        
        error_log("Car Drive: Rota $rota_id alterada de {$rota->status} para $new_status");
        
        wp_send_json_success(array(
            'message' => $message,
            'rota_id' => $rota_id,
            'new_status' => $new_status,
            'old_status' => $rota->status
        ));
        
    } catch (Exception $e) {
        error_log('Car Drive Toggle Error: ' . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// 4. SCRIPT PARA PREVENIR DUPLICAÇÃO NO FRONTEND
// =====================================================

add_action('wp_footer', 'car_drive_prevent_duplicate_submission', 999);

function car_drive_prevent_duplicate_submission() {
    // Apenas nas páginas de rotas
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/car-drive/rotas') === false) {
        return;
    }
    ?>
    <script>
    (function($) {
        console.log('🛡️ Car Drive: Sistema anti-duplicação ativo');
        
        // Prevenir submissão duplicada de formulários
        var formSubmitting = false;
        
        $(document).on('submit', '#rota-form', function(e) {
            if (formSubmitting) {
                e.preventDefault();
                console.log('⚠️ Formulário já está sendo enviado');
                return false;
            }
            formSubmitting = true;
            
            // Resetar flag após 3 segundos (caso algo dê errado)
            setTimeout(function() {
                formSubmitting = false;
            }, 3000);
        });
        
        // Sobrescrever função toggleRotaStatus global
        window.toggleRotaStatus = function(rotaId, newStatus) {
            // Prevenir cliques múltiplos
            if (window.toggleInProgress) {
                console.log('⚠️ Toggle já em andamento');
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
            
            // Desabilitar todos os botões da linha
            const row = $(`button[onclick*="toggleRotaStatus(${rotaId}"]`).closest('tr');
            const buttons = row.find('button');
            buttons.prop('disabled', true);
            
            // Fazer a requisição AJAX
            $.ajax({
                url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
                type: 'POST',
                data: {
                    action: 'car_drive_toggle_rota_status',
                    rota_id: rotaId,
                    status: newStatus,
                    nonce: window.carDriveAjax?.nonce || 'test',
                    timestamp: Date.now() // Adicionar timestamp para evitar cache
                },
                success: function(response) {
                    console.log('Toggle Response:', response);
                    
                    if (response.success) {
                        // Mostrar mensagem de sucesso
                        showSuccessMessage(response.data.message);
                        
                        // Recarregar a lista após 1 segundo
                        setTimeout(function() {
                            if (typeof window.loadRotas === 'function') {
                                window.loadRotas();
                            }
                            if (typeof window.loadRotasStats === 'function') {
                                window.loadRotasStats();
                            }
                        }, 1000);
                    } else {
                        showErrorMessage('Erro: ' + (response.data?.message || 'Erro desconhecido'));
                        buttons.prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Toggle Error:', {xhr, status, error});
                    showErrorMessage('Erro de conexão. Tente novamente.');
                    buttons.prop('disabled', false);
                },
                complete: function() {
                    // Liberar flag após 2 segundos
                    setTimeout(function() {
                        window.toggleInProgress = false;
                    }, 2000);
                }
            });
        };
        
        // Garantir que as funções de mensagem existam
        if (typeof window.showSuccessMessage === 'undefined') {
            window.showSuccessMessage = function(message) {
                const alert = $('<div class="alert alert-success" style="position:fixed;top:20px;right:20px;z-index:9999;padding:15px;background:#d4edda;color:#155724;border:1px solid #c3e6cb;border-radius:4px;">✅ ' + message + '</div>');
                $('body').append(alert);
                setTimeout(function() { alert.fadeOut(function() { $(this).remove(); }); }, 5000);
            };
        }
        
        if (typeof window.showErrorMessage === 'undefined') {
            window.showErrorMessage = function(message) {
                const alert = $('<div class="alert alert-danger" style="position:fixed;top:20px;right:20px;z-index:9999;padding:15px;background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;border-radius:4px;">❌ ' + message + '</div>');
                $('body').append(alert);
                setTimeout(function() { alert.fadeOut(function() { $(this).remove(); }); }, 8000);
            };
        }
        
    })(jQuery);
    </script>
    <?php
}

// =====================================================
// 5. LIMPAR ROTAS DUPLICADAS EXISTENTES (OPCIONAL)
// =====================================================

add_action('admin_init', 'car_drive_check_duplicate_routes');

function car_drive_check_duplicate_routes() {
    // Só executar se solicitado via parâmetro
    if (!isset($_GET['car_drive_clean_duplicates'])) {
        return;
    }
    
    if (!current_user_can('manage_options')) {
        wp_die('Sem permissão');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Identificar e remover duplicatas (mantendo o registro mais recente)
    $query = "
        DELETE t1 FROM $table_name t1
        INNER JOIN $table_name t2 
        WHERE 
            t1.origem = t2.origem 
            AND t1.destino = t2.destino 
            AND t1.data_hora = t2.data_hora
            AND t1.valor = t2.valor
            AND t1.id < t2.id
    ";
    
    $deleted = $wpdb->query($query);
    
    if ($deleted === false) {
        wp_die('Erro ao limpar duplicatas: ' . $wpdb->last_error);
    }
    
    wp_die("Limpeza concluída! $deleted rotas duplicadas foram removidas. <a href='" . home_url('/car-drive/rotas') . "'>Voltar para rotas</a>");
}

// Log de inicialização
error_log('Car Drive: Correção definitiva de duplicação de rotas carregada v2.0.1');
