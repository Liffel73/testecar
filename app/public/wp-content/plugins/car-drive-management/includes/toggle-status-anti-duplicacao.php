<?php
/**
 * CORREÇÃO ESPECÍFICA - Toggle Status (Anti-Duplicação)
 * Foca apenas em resolver a duplicação de rotas
 */

if (!defined('ABSPATH')) {
    exit;
}

// Remover ALL handlers anteriores que podem estar duplicando
remove_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fix');
remove_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fixed');
remove_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fix');
remove_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fixed');

// Registrar APENAS UM handler limpo
add_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_FINAL', 1);
add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_FINAL', 1);

function car_drive_toggle_rota_status_FINAL() {
    global $wpdb;
    
    // Log para debug
    error_log('CAR DRIVE TOGGLE: Iniciando handler final - ID: ' . ($_POST['rota_id'] ?? 'não informado'));
    
    // Verificar permissões básicas
    if (!current_user_can('edit_posts') && !current_user_can('manage_options')) {
        error_log('CAR DRIVE TOGGLE: Permissão negada');
        wp_send_json_error('Sem permissão');
    }
    
    $rota_id = intval($_POST['rota_id'] ?? 0);
    $new_status = sanitize_text_field($_POST['status'] ?? '');
    
    if ($rota_id <= 0) {
        error_log('CAR DRIVE TOGGLE: ID inválido - ' . $rota_id);
        wp_send_json_error('ID da rota inválido');
    }
    
    if (empty($new_status)) {
        error_log('CAR DRIVE TOGGLE: Status vazio');
        wp_send_json_error('Status não informado');
    }
    
    // Mapear para enum correto da tabela
    $status_mapping = [
        'pendente' => 'agendada',
        'agendada' => 'agendada',
        'concluida' => 'concluida', 
        'cancelada' => 'cancelada',
        'em_andamento' => 'em_andamento'
    ];
    
    $mapped_status = $status_mapping[$new_status] ?? $new_status;
    
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Verificar se a rota existe ANTES de fazer qualquer coisa
    $rota_exists = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE id = %d",
        $rota_id
    ));
    
    if (!$rota_exists) {
        error_log('CAR DRIVE TOGGLE: Rota não existe - ID: ' . $rota_id);
        wp_send_json_error("Rota ID {$rota_id} não encontrada");
    }
    
    error_log("CAR DRIVE TOGGLE: Alterando rota {$rota_id} para status {$mapped_status}");
    
    // CRUCIAL: Usar UPDATE com WHERE específico (NUNCA INSERT)
    $result = $wpdb->update(
        $table_name,
        array(
            'status' => $mapped_status,
            'updated_at' => current_time('mysql')
        ),
        array('id' => $rota_id), // WHERE condition
        array('%s', '%s'), // Data format
        array('%d') // Where format
    );
    
    if ($result === false) {
        error_log('CAR DRIVE TOGGLE: Erro SQL - ' . $wpdb->last_error);
        wp_send_json_error('Erro no banco: ' . $wpdb->last_error);
    }
    
    if ($result === 0) {
        error_log('CAR DRIVE TOGGLE: Nenhuma linha afetada');
        wp_send_json_error('Nenhuma alteração realizada - status pode já estar correto');
    }
    
    // Verificar se realmente foi alterado (anti-duplicação)
    $final_count = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE id = %d",
        $rota_id
    ));
    
    if ($final_count != 1) {
        error_log("CAR DRIVE TOGGLE: ALERTA - Contagem final: {$final_count} para ID {$rota_id}");
    }
    
    $message = "Status alterado para '{$mapped_status}' com sucesso!";
    
    error_log("CAR DRIVE TOGGLE: Sucesso - {$message}");
    
    wp_send_json_success(array(
        'message' => $message,
        'rota_id' => $rota_id,
        'new_status' => $mapped_status,
        'rows_affected' => $result
    ));
}

// JavaScript para garantir que não há conflitos
add_action('wp_footer', 'car_drive_toggle_fix_js', 999);

function car_drive_toggle_fix_js() {
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/rotas') === false) {
        return;
    }
    ?>
    <script>
    // SUBSTITUIR função toggleRotaStatus por versão corrigida
    window.toggleRotaStatus = function(rotaId, newStatus) {
        console.log('🔧 TOGGLE FINAL:', rotaId, newStatus);
        
        // Prevenir múltiplas chamadas
        if (window.toggleInProgress) {
            console.log('⚠️ Toggle já em andamento, ignorando');
            return;
        }
        
        const actionText = {
            'pendente': 'retornar para pendente',
            'agendada': 'retornar para pendente', 
            'concluida': 'marcar como concluída',
            'cancelada': 'cancelar'
        }[newStatus] || 'alterar status da';
        
        if (!confirm(`Tem certeza que deseja ${actionText} esta rota?`)) {
            return;
        }
        
        // Marcar como em progresso
        window.toggleInProgress = true;
        
        // Encontrar e desabilitar botão
        const buttons = jQuery(`button[onclick*="toggleRotaStatus(${rotaId}"]`);
        buttons.prop('disabled', true).text('Alterando...');
        
        jQuery.ajax({
            url: '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_toggle_rota_status',
                rota_id: rotaId,
                status: newStatus,
                nonce: 'test'
            },
            success: function(response) {
                console.log('✅ Toggle Response:', response);
                
                if (response.success) {
                    // Toast de sucesso
                    showToast(response.data.message, 'success');
                    
                    // Recarregar APENAS UMA VEZ
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                } else {
                    console.error('❌ Toggle Error:', response);
                    showToast('Erro: ' + (response.data?.message || 'Erro desconhecido'), 'error');
                    
                    // Reativar botões em caso de erro
                    buttons.prop('disabled', false).text('Tentar novamente');
                }
            },
            error: function(xhr, status, error) {
                console.error('❌ AJAX Error:', {xhr, status, error});
                showToast('Erro de conexão', 'error');
                
                // Reativar botões
                buttons.prop('disabled', false).text('Tentar novamente');
            },
            complete: function() {
                // Liberar para próxima operação
                setTimeout(function() {
                    window.toggleInProgress = false;
                }, 2000);
            }
        });
    };
    
    // Toast function (caso não exista)
    if (typeof window.showToast === 'undefined') {
        window.showToast = function(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const bgColor = type === 'success' ? '#d4edda' : '#f8d7da';
            const textColor = type === 'success' ? '#155724' : '#721c24';
            const icon = type === 'success' ? '✅' : '❌';
            
            const toastHtml = `
                <div class="car-drive-toast" style="
                    position: fixed; top: 20px; right: 20px; z-index: 9999;
                    background: ${bgColor}; color: ${textColor}; 
                    padding: 15px 20px; border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    animation: slideIn 0.3s ease;
                    max-width: 300px;
                ">
                    <strong>${icon}</strong> ${message}
                </div>
            `;
            
            jQuery('body').append(toastHtml);
            
            setTimeout(function() {
                jQuery('.car-drive-toast').fadeOut(300, function() {
                    jQuery(this).remove();
                });
            }, 3000);
        };
    }
    
    console.log('🔧 Toggle Status FINAL script carregado');
    </script>
    
    <style>
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    </style>
    <?php
}

// Log de inicialização
error_log('Car Drive: Toggle Status FINAL carregado');
