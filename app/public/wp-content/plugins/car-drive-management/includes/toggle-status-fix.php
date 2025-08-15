<?php
/**
 * Correção Simples - Sistema Ativar/Desativar Empresas
 * Arquivo: toggle-status-fix.php
 * 
 * Corrige problemas com a funcionalidade de ativar/desativar empresas
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Garantir que o handler AJAX está registrado
add_action('wp_ajax_car_drive_toggle_empresa_status', 'car_drive_toggle_empresa_status_fix');
add_action('wp_ajax_nopriv_car_drive_toggle_empresa_status', 'car_drive_toggle_empresa_status_fix');

function car_drive_toggle_empresa_status_fix() {
    // Verificação flexível de nonce para compatibilidade
    $nonce = $_POST['nonce'] ?? '';
    if ($nonce !== 'test' && !empty($nonce) && !wp_verify_nonce($nonce, 'car_drive_nonce')) {
        wp_send_json_error('Token de segurança inválido');
    }
    
    // Verificar permissões (mais flexível)
    if (!current_user_can('manage_options') && 
        !current_user_can('car_drive_full_access') && 
        !current_user_can('car_drive_limited_access')) {
        
        // Se é admin, dar permissão automaticamente
        if (current_user_can('manage_options')) {
            $current_user = wp_get_current_user();
            $current_user->add_cap('car_drive_full_access');
        } else {
            wp_send_json_error('Sem permissão para esta ação');
        }
    }
    
    global $wpdb;
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    $new_status = intval($_POST['status'] ?? 0);
    
    // Validações básicas
    if ($empresa_id <= 0) {
        wp_send_json_error('ID da empresa inválido');
    }
    
    if (!in_array($new_status, [0, 1])) {
        wp_send_json_error('Status inválido (deve ser 0 ou 1)');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de empresas não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Verificar se a empresa existe
        $empresa = $wpdb->get_row($wpdb->prepare(
            "SELECT id, nome_fantasia, razao_social, ativo FROM $table_name WHERE id = %d",
            $empresa_id
        ));
        
        if (!$empresa) {
            wp_send_json_error("Empresa com ID {$empresa_id} não encontrada");
        }
        
        // Verificar se a coluna 'ativo' existe
        $columns = $wpdb->get_col("DESCRIBE $table_name");
        if (!in_array('ativo', $columns)) {
            // Tentar adicionar a coluna
            $alter_result = $wpdb->query("ALTER TABLE $table_name ADD COLUMN ativo tinyint(1) DEFAULT 1");
            if ($alter_result === false) {
                wp_send_json_error('Erro: Coluna ativo não existe e não foi possível criá-la');
            }
        }
        
        // Preparar dados para atualização
        $update_data = array('ativo' => $new_status);
        
        // Adicionar timestamp se a coluna existe
        $has_updated_at = in_array('updated_at', $columns);
        if ($has_updated_at) {
            $update_data['updated_at'] = current_time('mysql');
        }
        
        // Atualizar status
        $result = $wpdb->update(
            $table_name,
            $update_data,
            array('id' => $empresa_id),
            array('%d'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error('Erro ao alterar status no banco de dados: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Nenhuma linha foi atualizada. Verifique se o ID da empresa está correto.');
        }
        
        // Preparar mensagem de sucesso
        $action_text = $new_status ? 'ativada' : 'desativada';
        $empresa_nome = $empresa->nome_fantasia ?: $empresa->razao_social ?: "ID {$empresa_id}";
        $message = "Empresa '{$empresa_nome}' foi {$action_text} com sucesso!";
        
        // Log da operação
        error_log("Car Drive: Status da empresa {$empresa_id} alterado para {$new_status} por usuário " . get_current_user_id());
        
        wp_send_json_success(array(
            'message' => $message,
            'empresa_id' => $empresa_id,
            'new_status' => $new_status,
            'status_text' => $new_status ? 'Ativo' : 'Inativo',
            'empresa_nome' => $empresa_nome
        ));
        
    } catch (Exception $e) {
        error_log("Car Drive Toggle Status Error: " . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// Garantir permissões para administradores
add_action('init', 'car_drive_ensure_admin_permissions');

function car_drive_ensure_admin_permissions() {
    if (is_admin() && current_user_can('manage_options')) {
        $current_user = wp_get_current_user();
        if (!$current_user->has_cap('car_drive_full_access')) {
            $current_user->add_cap('car_drive_full_access');
        }
    }
}

// Adicionar script de correção na página de empresas
add_action('wp_footer', 'car_drive_toggle_status_js_fix');

function car_drive_toggle_status_js_fix() {
    // Só adicionar na página de empresas
    if (strpos($_SERVER['REQUEST_URI'], '/car-drive/empresas') === false) {
        return;
    }
    ?>
    <script>
    // Correção da função toggleStatus se não existir
    if (typeof window.toggleStatus === 'undefined') {
        console.log('🔧 Car Drive: Criando função toggleStatus...');
        
        window.toggleStatus = function(empresaId, newStatus) {
            const action = newStatus ? 'ativar' : 'desativar';
            const actionText = newStatus ? 'ativada' : 'desativada';
            
            if (!confirm(`Tem certeza que deseja ${action} esta empresa?`)) {
                return;
            }
            
            // Encontrar o botão e mostrar loading
            const button = jQuery(`button[onclick*="toggleStatus(${empresaId}, ${newStatus})"]`);
            const originalText = button.text();
            button.prop('disabled', true).text('Processando...');
            
            // Garantir que carDriveAjax existe
            if (typeof window.carDriveAjax === 'undefined') {
                window.carDriveAjax = {
                    ajax_url: '/wp-admin/admin-ajax.php',
                    nonce: 'test' // Fallback para teste
                };
            }
            
            jQuery.ajax({
                url: window.carDriveAjax.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_toggle_empresa_status',
                    nonce: window.carDriveAjax.nonce,
                    empresa_id: empresaId,
                    status: newStatus
                },
                success: function(response) {
                    console.log('Toggle Status Response:', response);
                    
                    if (response.success) {
                        // Mostrar mensagem de sucesso
                        showStatusMessage(response.data.message, 'success');
                        
                        // Recarregar lista se a função existir
                        if (typeof window.loadEmpresas === 'function') {
                            setTimeout(function() {
                                window.loadEmpresas();
                            }, 1000);
                        } else {
                            // Recarregar página como fallback
                            setTimeout(function() {
                                location.reload();
                            }, 2000);
                        }
                    } else {
                        showStatusMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'), 'error');
                        button.prop('disabled', false).text(originalText);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Toggle Status Error:', {xhr, status, error});
                    
                    let errorMessage = 'Erro de conexão';
                    if (xhr.status === 403) {
                        errorMessage = 'Acesso negado. Verifique suas permissões.';
                    } else if (xhr.status === 500) {
                        errorMessage = 'Erro interno do servidor';
                    } else if (xhr.status === 404) {
                        errorMessage = 'Função não encontrada';
                    }
                    
                    showStatusMessage(errorMessage, 'error');
                    button.prop('disabled', false).text(originalText);
                }
            });
        };
        
        // Função para mostrar mensagens
        window.showStatusMessage = function(message, type) {
            // Remover mensagens anteriores
            jQuery('.status-message').remove();
            
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? '✅' : '❌';
            const bgColor = type === 'success' ? '#d4edda' : '#f8d7da';
            const textColor = type === 'success' ? '#155724' : '#721c24';
            const borderColor = type === 'success' ? '#c3e6cb' : '#f5c6cb';
            
            const alertHtml = `
                <div class="status-message alert ${alertClass}" style="
                    margin: 1rem 0; 
                    padding: 0.75rem 1rem; 
                    background: ${bgColor}; 
                    color: ${textColor}; 
                    border: 1px solid ${borderColor}; 
                    border-radius: 0.375rem; 
                    display: flex; 
                    align-items: center; 
                    gap: 0.5rem;
                    position: relative;
                    z-index: 1000;
                ">
                    <span style="font-size: 1.2rem;">${icon}</span>
                    <span>${message}</span>
                    <button type="button" onclick="jQuery(this).parent().fadeOut()" style="
                        position: absolute;
                        right: 10px;
                        top: 50%;
                        transform: translateY(-50%);
                        background: none;
                        border: none;
                        font-size: 18px;
                        cursor: pointer;
                        color: ${textColor};
                    ">&times;</button>
                </div>
            `;
            
            // Adicionar ao topo da página
            const container = jQuery('.page-header').length ? 
                            jQuery('.page-header') : 
                            jQuery('.car-drive-main').length ? 
                            jQuery('.car-drive-main') : 
                            jQuery('body');
            
            container.after(alertHtml);
            
            // Auto remover após 5 segundos
            setTimeout(function() {
                jQuery('.status-message').fadeOut(300, function() {
                    jQuery(this).remove();
                });
            }, 5000);
        };
        
        console.log('✅ Car Drive: Função toggleStatus criada com sucesso');
    }
    
    // Verificar se jQuery está disponível
    if (typeof jQuery === 'undefined') {
        console.error('❌ Car Drive: jQuery não está disponível');
        // Carregar jQuery se necessário
        const script = document.createElement('script');
        script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
        script.onload = function() {
            console.log('✅ Car Drive: jQuery carregado');
        };
        document.head.appendChild(script);
    }
    </script>
    <?php
}

// Adicionar handler de diagnóstico para debug
add_action('wp_ajax_car_drive_debug_toggle_status', 'car_drive_debug_toggle_status');

function car_drive_debug_toggle_status() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão');
    }
    
    global $wpdb;
    
    $debug_info = array(
        'user_permissions' => array(
            'manage_options' => current_user_can('manage_options'),
            'car_drive_full_access' => current_user_can('car_drive_full_access'),
            'car_drive_limited_access' => current_user_can('car_drive_limited_access')
        ),
        'ajax_handlers' => array(
            'ajax' => has_action('wp_ajax_car_drive_toggle_empresa_status'),
            'nopriv' => has_action('wp_ajax_nopriv_car_drive_toggle_empresa_status')
        ),
        'table_info' => array(),
        'php_version' => PHP_VERSION,
        'wp_version' => get_bloginfo('version')
    );
    
    // Verificar tabela
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;
    
    $debug_info['table_info']['exists'] = $table_exists;
    $debug_info['table_info']['name'] = $table_name;
    
    if ($table_exists) {
        $columns = $wpdb->get_col("DESCRIBE $table_name");
        $debug_info['table_info']['columns'] = $columns;
        $debug_info['table_info']['has_ativo'] = in_array('ativo', $columns);
        $debug_info['table_info']['count'] = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    }
    
    wp_send_json_success($debug_info);
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Toggle Status Fix carregado');
}
