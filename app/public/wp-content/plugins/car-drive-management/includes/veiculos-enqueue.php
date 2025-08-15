<?php
/**
 * Enqueue específico para o módulo de VEÍCULOS
 * Arquivo: veiculos-enqueue.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue estilos e scripts específicos do módulo veículos
add_action('wp_enqueue_scripts', 'car_drive_enqueue_veiculos_assets');

function car_drive_enqueue_veiculos_assets() {
    // Verificar se estamos em uma página de veículos
    if (strpos($_SERVER['REQUEST_URI'], '/car-drive/veiculos') === false) {
        return;
    }
    
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    
    // CSS específico para veículos
    wp_enqueue_style(
        'car-drive-veiculos',
        $plugin_url . 'assets/css/veiculos-styles.css',
        array(),
        CAR_DRIVE_VERSION
    );
    
    // JavaScript comum (se necessário futuramente)
    wp_enqueue_script('jquery');
    
    // Garantir que o script AJAX está disponível
    if (!wp_script_is('car-drive-main', 'enqueued')) {
        wp_enqueue_script(
            'car-drive-veiculos-ajax',
            $plugin_url . 'assets/js/main.js',
            array('jquery'),
            CAR_DRIVE_VERSION,
            true
        );
        
        // Localizar script com dados necessários
        wp_localize_script('car-drive-veiculos-ajax', 'carDriveAjax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('car_drive_nonce'),
            'user_id' => get_current_user_id(),
            'plugin_url' => $plugin_url,
            'version' => CAR_DRIVE_VERSION,
            'debug' => defined('WP_DEBUG') && WP_DEBUG,
            'strings' => array(
                'loading' => __('Carregando...', 'car-drive'),
                'error' => __('Erro', 'car-drive'),
                'success' => __('Sucesso', 'car-drive'),
                'confirm_delete' => __('Tem certeza que deseja excluir este veículo?', 'car-drive'),
                'no_results' => __('Nenhum veículo encontrado', 'car-drive'),
                'confirm_maintenance' => __('Tem certeza que deseja colocar este veículo em manutenção?', 'car-drive'),
                'confirm_activate' => __('Tem certeza que deseja ativar este veículo?', 'car-drive')
            )
        ));
    }
}

// Adicionar CSS inline específico para correções se necessário
add_action('wp_head', 'car_drive_veiculos_inline_css');

function car_drive_veiculos_inline_css() {
    // Só na página de veículos
    if (strpos($_SERVER['REQUEST_URI'], '/car-drive/veiculos') === false) {
        return;
    }
    
    ?>
    <style>
    /* Correções específicas para veículos em tempo real */
    .car-drive-veiculos .table tbody td {
        color: #2c3e50 !important;
        font-weight: 500 !important;
    }
    
    .car-drive-veiculos .table thead th {
        color: #1a252f !important;
        font-weight: 600 !important;
        background-color: #f8f9fa !important;
    }
    
    /* Garantir que os status apareçam corretamente */
    .status-ativo {
        background: #d4edda !important;
        color: #155724 !important;
        border: 1px solid #c3e6cb !important;
    }
    
    .status-manutencao {
        background: #fff3cd !important;
        color: #856404 !important;
        border: 1px solid #ffeaa7 !important;
    }
    
    .status-inativo {
        background: #f8d7da !important;
        color: #721c24 !important;
        border: 1px solid #f5c6cb !important;
    }
    
    /* Botões de ação */
    .btn-sm {
        padding: 5px 8px !important;
        border: none !important;
        border-radius: 4px !important;
        cursor: pointer !important;
        font-size: 12px !important;
        margin: 0 2px !important;
        text-decoration: none !important;
        display: inline-block !important;
        min-width: 28px !important;
        height: 28px !important;
        line-height: 18px !important;
        text-align: center !important;
        transition: all 0.2s ease !important;
    }
    
    .btn-info { background: #17a2b8 !important; color: white !important; }
    .btn-warning { background: #ffc107 !important; color: #212529 !important; }
    .btn-danger { background: #dc3545 !important; color: white !important; }
    .btn-success { background: #28a745 !important; color: white !important; }
    
    .btn-sm:hover { 
        transform: scale(1.05) !important; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important;
    }
    
    .btn-sm:disabled {
        opacity: 0.6 !important;
        cursor: not-allowed !important;
        transform: none !important;
    }
    
    /* Mensagens de status */
    .status-message {
        margin: 1rem 0 !important;
        padding: 0.75rem 1rem !important;
        border-radius: 0.375rem !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        animation: slideDown 0.3s ease !important;
        z-index: 1000 !important;
        position: relative !important;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Destaque para placa */
    .car-drive-veiculos .placa-destaque {
        font-family: 'Courier New', monospace !important;
        font-weight: bold !important;
        background: #f8f9fa !important;
        padding: 0.25rem 0.5rem !important;
        border-radius: 4px !important;
        border: 1px solid #dee2e6 !important;
    }
    
    /* Quick stats com gradiente específico para veículos */
    .car-drive-veiculos .quick-stats .stat-item {
        background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%) !important;
        color: white !important;
        padding: 1.5rem !important;
        border-radius: 12px !important;
        text-align: center !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
    }
    
    /* Garantir que os ícones não apareçam duplicados */
    .btn-sm::before {
        content: none !important;
    }
    
    /* Placa no formato brasileiro */
    .placa-brasil {
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        font-family: 'Courier New', monospace !important;
    }
    
    /* Capacidade com ícone */
    .capacidade-info {
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
    }
    
    .capacidade-info::before {
        content: "👥" !important;
        font-size: 1.2rem !important;
    }
    
    /* Documentos próximos do vencimento */
    .doc-vencendo {
        background: #fff3cd !important;
        color: #856404 !important;
        border: 1px solid #ffeaa7 !important;
        padding: 0.5rem !important;
        border-radius: 4px !important;
        margin-top: 0.5rem !important;
    }
    
    .doc-vencido {
        background: #f8d7da !important;
        color: #721c24 !important;
        border: 1px solid #f5c6cb !important;
        padding: 0.5rem !important;
        border-radius: 4px !important;
        margin-top: 0.5rem !important;
    }
    </style>
    <?php
}

// Adicionar JavaScript inline específico para funcionalidades de veículos
add_action('wp_footer', 'car_drive_veiculos_inline_js');

function car_drive_veiculos_inline_js() {
    // Só na página de veículos
    if (strpos($_SERVER['REQUEST_URI'], '/car-drive/veiculos') === false) {
        return;
    }
    
    ?>
    <script>
    jQuery(document).ready(function($) {
        // Formatação automática de placa ao digitar
        $('input[name="placa"]').on('input', function() {
            var value = $(this).val().toUpperCase().replace(/[^A-Z0-9]/g, '');
            
            if (value.length <= 7) {
                if (value.length === 7) {
                    // Verificar formato novo (ABC1D23) ou antigo (ABC1234)
                    if (/^[A-Z]{3}[0-9][A-Z][0-9]{2}$/.test(value)) {
                        $(this).val(value); // Novo formato sem hífen
                        $(this).addClass('placa-brasil');
                    } else if (/^[A-Z]{3}[0-9]{4}$/.test(value)) {
                        $(this).val(value.substring(0, 3) + '-' + value.substring(3)); // Formato antigo com hífen
                        $(this).addClass('placa-brasil');
                    }
                } else {
                    $(this).val(value);
                }
            }
        });
        
        // Formatação de chassi (apenas maiúsculas e números)
        $('input[name="chassi"]').on('input', function() {
            var value = $(this).val().toUpperCase().replace(/[^A-Z0-9]/g, '');
            $(this).val(value.substring(0, 17)); // Limite de 17 caracteres
        });
        
        // Formatação de RENAVAM (apenas números)
        $('input[name="renavam"]').on('input', function() {
            var value = $(this).val().replace(/\D/g, '');
            $(this).val(value.substring(0, 11)); // Limite de 11 dígitos
        });
        
        // Adicionar classe de capacidade com ícone
        $('span:contains("pessoas")').addClass('capacidade-info');
        
        // Adicionar classe de placa brasileira
        $('td strong').each(function() {
            var text = $(this).text();
            if (/^[A-Z]{3}-?[0-9]{4}$|^[A-Z]{3}[0-9][A-Z][0-9]{2}$/.test(text)) {
                $(this).addClass('placa-destaque placa-brasil');
            }
        });
        
        // Aviso de documentos próximos do vencimento
        var today = new Date();
        $('input[name="documentos_vencimento"]').on('change', function() {
            var docDate = new Date($(this).val());
            var daysToExpire = Math.ceil((docDate - today) / (1000 * 60 * 60 * 24));
            
            $(this).siblings('.doc-warning').remove();
            
            if (daysToExpire <= 0) {
                $(this).after('<div class="doc-warning doc-vencido">⚠️ Documentos vencidos há ' + Math.abs(daysToExpire) + ' dias!</div>');
            } else if (daysToExpire <= 30) {
                $(this).after('<div class="doc-warning doc-vencendo">⚠️ Documentos vencem em ' + daysToExpire + ' dias</div>');
            }
        });
        
        // Trigger inicial para campos já preenchidos
        $('input[name="documentos_vencimento"]').trigger('change');
        
        console.log('Car Drive Veículos: JavaScript específico carregado!');
    });
    </script>
    <?php
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Veículos enqueue carregado');
}
