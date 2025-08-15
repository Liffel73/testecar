<?php
/**
 * CORREÇÃO DEFINITIVA - Toggle Status Rotas + Contadores
 * Resolve duplicação de rotas e contadores zerados
 */

if (!defined('ABSPATH')) {
    exit;
}

// ========================================
// 1. CORREÇÃO DO TOGGLE STATUS DE ROTAS
// ========================================

// Registrar handler correto para toggle de rotas
add_action('wp_ajax_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fixed');
add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'car_drive_toggle_rota_status_fixed');

function car_drive_toggle_rota_status_fixed() {
    global $wpdb;
    
    // Verificar permissões
    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Sem permissão');
    }
    
    $rota_id = intval($_POST['rota_id'] ?? 0);
    $new_status = sanitize_text_field($_POST['status'] ?? '');
    
    if ($rota_id <= 0) {
        wp_send_json_error('ID da rota inválido');
    }
    
    // Mapear status para a estrutura real da tabela
    $status_mapping = [
        'pendente' => 'agendada',
        'concluida' => 'concluida', 
        'cancelada' => 'cancelada',
        'agendada' => 'agendada',
        'em_andamento' => 'em_andamento'
    ];
    
    $mapped_status = $status_mapping[$new_status] ?? $new_status;
    
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Verificar se a rota existe
    $rota = $wpdb->get_row($wpdb->prepare(
        "SELECT id, origem, destino, status FROM $table_name WHERE id = %d",
        $rota_id
    ));
    
    if (!$rota) {
        wp_send_json_error("Rota ID {$rota_id} não encontrada");
    }
    
    // IMPORTANTE: Usar UPDATE, não INSERT para evitar duplicação
    $result = $wpdb->update(
        $table_name,
        array('status' => $mapped_status),
        array('id' => $rota_id),
        array('%s'),
        array('%d')
    );
    
    if ($result === false) {
        wp_send_json_error('Erro no banco: ' . $wpdb->last_error);
    }
    
    $message = "Status da rota alterado para '{$mapped_status}' com sucesso!";
    
    wp_send_json_success(array(
        'message' => $message,
        'rota_id' => $rota_id,
        'new_status' => $mapped_status
    ));
}

// ========================================
// 2. CORREÇÃO DOS CONTADORES DE ROTAS
// ========================================

// Handler corrigido para stats das rotas também (para usar no template da lista)
add_action('wp_ajax_car_drive_get_rotas_stats', 'car_drive_get_rotas_stats_fixed');
add_action('wp_ajax_nopriv_car_drive_get_rotas_stats', 'car_drive_get_rotas_stats_fixed');

function car_drive_get_rotas_stats_fixed() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_success(array(
            'pendentes' => 0,
            'concluidas' => 0,
            'canceladas' => 0
        ));
        return;
    }
    
    try {
        // Contar por status real da tabela
        $stats = array(
            'pendentes' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'agendada' AND ativo = 1"),
            'concluidas' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida' AND ativo = 1"),
            'canceladas' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada' AND ativo = 1")
        );
        
        error_log('Car Drive Rotas Stats: ' . json_encode($stats));
        
        wp_send_json_success($stats);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar estatísticas: ' . $e->getMessage());
    }
}
add_action('wp_ajax_car_drive_get_dashboard_stats', 'car_drive_get_dashboard_stats_fixed');
add_action('wp_ajax_nopriv_car_drive_get_dashboard_stats', 'car_drive_get_dashboard_stats_fixed');

function car_drive_get_dashboard_stats_fixed() {
    global $wpdb;
    
    $stats = [];
    
    // Contar empresas
    $empresas_table = $wpdb->prefix . 'car_drive_empresas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$empresas_table'") === $empresas_table) {
        $stats['empresas'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $empresas_table WHERE ativo = 1");
    } else {
        $stats['empresas'] = 0;
    }
    
    // Contar motoristas
    $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$motoristas_table'") === $motoristas_table) {
        $stats['motoristas'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $motoristas_table WHERE ativo = 1");
    } else {
        $stats['motoristas'] = 0;
    }
    
    // Contar veículos
    $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
    if ($wpdb->get_var("SHOW TABLES LIKE '$veiculos_table'") === $veiculos_table) {
        $stats['veiculos'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $veiculos_table WHERE status = 'ativo'");
    } else {
        $stats['veiculos'] = 0;
    }
    
    // Contar rotas (CORRIGIDO para a estrutura real)
    $rotas_table = $wpdb->prefix . 'car_drive_rotas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
        // Contar total de rotas
        $stats['rotas'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $rotas_table WHERE ativo = 1");
        
        // Estatísticas detalhadas por status (usando enum real)
        $stats['rotas_agendada'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $rotas_table WHERE status = 'agendada' AND ativo = 1");
        $stats['rotas_em_andamento'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $rotas_table WHERE status = 'em_andamento' AND ativo = 1");
        $stats['rotas_concluida'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $rotas_table WHERE status = 'concluida' AND ativo = 1");
        $stats['rotas_cancelada'] = (int) $wpdb->get_var("SELECT COUNT(*) FROM $rotas_table WHERE status = 'cancelada' AND ativo = 1");
        
        // Mapear para nomes amigáveis
        $stats['rotas_pendentes'] = $stats['rotas_agendada']; // Compatibilidade
        $stats['rotas_concluidas'] = $stats['rotas_concluida'];
        $stats['rotas_canceladas'] = $stats['rotas_cancelada'];
    } else {
        $stats['rotas'] = 0;
        $stats['rotas_pendentes'] = 0;
        $stats['rotas_concluidas'] = 0;
        $stats['rotas_canceladas'] = 0;
    }
    
    error_log('Car Drive Dashboard Stats: ' . json_encode($stats));
    
    wp_send_json_success($stats);
}

// ========================================
// 3. JAVASCRIPT PARA CORRIGIR O FRONTEND
// ========================================

add_action('wp_footer', 'car_drive_fix_rotas_frontend_js');

function car_drive_fix_rotas_frontend_js() {
    // Só carregar em páginas do Car Drive
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/car-drive') === false) {
        return;
    }
    ?>
    <script>
    jQuery(document).ready(function($) {
        console.log('🔧 Car Drive: Aplicando correções de rotas...');
        
        // Funções já definidas no template da lista (evita duplicação)
        if (typeof window.toggleRotaStatus === 'undefined') {
            // Função para toggle de status de rotas (CORRIGIDA)
            window.toggleRotaStatus = function(rotaId, newStatus) {
                console.log('Toggle rota status:', rotaId, newStatus);
                
                const actionText = {
                    'pendente': 'retornar para pendente',
                    'agendada': 'retornar para pendente', 
                    'concluida': 'marcar como concluída',
                    'cancelada': 'cancelar'
                }[newStatus] || 'alterar status da';
                
                if (!confirm(`Tem certeza que deseja ${actionText} esta rota?`)) {
                    return;
                }
                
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
                        console.log('Toggle response:', response);
                        
                        if (response.success) {
                            // Mostrar mensagem de sucesso SEM alert
                            showToast(response.data.message, 'success');
                            
                            // Recarregar lista de rotas se a função existir
                            setTimeout(function() {
                                if (typeof window.loadRotas === 'function') {
                                    window.loadRotas();
                                }
                                if (typeof window.loadRotasStats === 'function') {
                                    window.loadRotasStats();
                                }
                                // Atualizar contadores do dashboard também
                                if (typeof window.updateDashboardCounters === 'function') {
                                    window.updateDashboardCounters();
                                }
                            }, 1000);
                        } else {
                            showToast('Erro: ' + (response.data?.message || 'Erro desconhecido'), 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Toggle error:', {xhr, status, error});
                        showToast('Erro de conexão', 'error');
                    }
                });
            };
        }
        
        // Função para carregar e atualizar contadores (CORRIGIDA)
        window.updateDashboardCounters = function() {
            console.log('🔄 Atualizando contadores do dashboard...');
            
            $.ajax({
                url: '/wp-admin/admin-ajax.php',
                type: 'POST',
                data: {
                    action: 'car_drive_get_dashboard_stats',
                    nonce: 'test'
                },
                success: function(response) {
                    console.log('Dashboard stats response:', response);
                    
                    if (response.success && response.data) {
                        const data = response.data;
                        
                        // Atualizar contadores que existem na página
                        Object.keys(data).forEach(function(key) {
                            const element = $('#count-' + key);
                            if (element.length) {
                                element.text(data[key]);
                                console.log(`✅ Contador ${key} atualizado:`, data[key]);
                            }
                        });
                        
                        // Atualizar contadores específicos se existirem
                        if ($('#count-rotas').length) {
                        $('#count-rotas').text(data.rotas || 0);
                        }
                        if ($('#count-pendentes').length) {
                        $('#count-pendentes').text(data.rotas_pendentes || data.rotas_agendada || 0);
                        }
                        if ($('#count-concluidas').length) {
                        $('#count-concluidas').text(data.rotas_concluidas || data.rotas_concluida || 0);
                        }
        if ($('#count-canceladas').length) {
            $('#count-canceladas').text(data.rotas_canceladas || data.rotas_cancelada || 0);
        }
                        
                        console.log('✅ Contadores atualizados com sucesso');
                    } else {
                        console.log('❌ Erro nos dados dos contadores:', response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('❌ Erro ao carregar contadores:', {status, error});
                }
            });
        };
        
        // Função para mostrar mensagens toast (sem alert)
        window.showToast = function(message, type) {
            const toastHtml = `
                <div class="car-drive-toast toast-${type}" style="
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
                    color: ${type === 'success' ? '#155724' : '#721c24'};
                    padding: 15px 20px;
                    border-radius: 5px;
                    border-left: 4px solid ${type === 'success' ? '#28a745' : '#dc3545'};
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    z-index: 9999;
                    max-width: 300px;
                    animation: slideInRight 0.3s ease;
                ">
                    <strong>${type === 'success' ? '✅' : '❌'}</strong> ${message}
                </div>
            `;
            
            $('body').append(toastHtml);
            
            // Auto remover após 4 segundos
            setTimeout(function() {
                $('.car-drive-toast').fadeOut(300, function() {
                    $(this).remove();
                });
            }, 4000);
        };
        
        // CSS para animação do toast
        if (!$('#car-drive-toast-css').length) {
            $('head').append(`
                <style id="car-drive-toast-css">
                    @keyframes slideInRight {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                </style>
            `);
        }
        
        // Auto-atualizar contadores se estivermos no dashboard
        if (window.location.href.indexOf('/dashboard') !== -1 || 
            $('#count-empresas, #count-motoristas, #count-veiculos, #count-rotas').length) {
            
            console.log('📊 Dashboard detectado, atualizando contadores...');
            updateDashboardCounters();
            
            // Atualizar a cada 30 segundos
            setInterval(updateDashboardCounters, 30000);
        }
        
        console.log('✅ Correções de rotas aplicadas com sucesso!');
    });
    </script>
    <?php
}

// Log da correção
error_log('Car Drive: Correção definitiva de rotas carregada');
