<?php
/**
 * Enqueue específico para o módulo de MOTORISTAS
 * Arquivo: motoristas-enqueue.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue estilos e scripts específicos do módulo motoristas
add_action('wp_enqueue_scripts', 'car_drive_enqueue_motoristas_assets');

function car_drive_enqueue_motoristas_assets() {
    // Verificar se estamos em uma página de motoristas
    if (strpos($_SERVER['REQUEST_URI'], '/car-drive/motoristas') === false) {
        return;
    }
    
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    
    // CSS específico para motoristas
    wp_enqueue_style(
        'car-drive-motoristas',
        $plugin_url . 'assets/css/motoristas-styles.css',
        array(),
        CAR_DRIVE_VERSION
    );
    
    // CSS específico para ações rápidas - CORREÇÃO SIDEBAR
    wp_enqueue_style(
        'car-drive-motoristas-actions-fix',
        $plugin_url . 'assets/css/motoristas-actions-fix.css',
        array('car-drive-motoristas'),
        CAR_DRIVE_VERSION . '-actions-fix'
    );
    
    // CSS EMERGENCIAL - Correção de posicionamento fixo
    wp_enqueue_style(
        'car-drive-motoristas-position-fix',
        $plugin_url . 'assets/css/motoristas-position-fix.css',
        array('car-drive-motoristas-actions-fix'),
        CAR_DRIVE_VERSION . '-position-emergency'
    );
    
    // Script EMERGENCIAL para posicionamento das ações rápidas - SEMPRE CARREGAR
    wp_enqueue_script(
        'car-drive-motoristas-position-fix-js',
        $plugin_url . 'assets/js/motoristas-position-fix.js',
        array('jquery'),
        CAR_DRIVE_VERSION . '-position-emergency',
        true
    );
    
    // Detectar se é página de formulário (create/edit)
    $is_form_page = (strpos($_SERVER['REQUEST_URI'], '/create') !== false || 
                     strpos($_SERVER['REQUEST_URI'], '/edit') !== false ||
                     preg_match('/\/motoristas\/\d+$/', $_SERVER['REQUEST_URI']));
    
    // CSS crítico para formulários - apenas em páginas de criação/edição
    if ($is_form_page) {
        wp_enqueue_style(
            'car-drive-motoristas-form-critical',
            $plugin_url . 'assets/css/motoristas-form-critical.css',
            array('car-drive-motoristas-form-fix'),
            CAR_DRIVE_VERSION . '-critical-v2'
        );
        
        // CORREÇÃO ESPECÍFICA - Botões dentro da div
        wp_enqueue_style(
            'car-drive-motoristas-buttons-inside-div',
            $plugin_url . 'assets/css/motoristas-buttons-inside-div-fix.css',
            array('car-drive-motoristas-form-critical'),
            CAR_DRIVE_VERSION . '-buttons-fix'
        );
        
        // Prioridade máxima para os estilos críticos - Botões dentro da div
        wp_add_inline_style('car-drive-motoristas-buttons-inside-div', '
            /* CORREÇÃO FINAL - REMOVER POSICIONAMENTO FIXO */
            body .car-drive-motoristas .form-actions,
            body .car-drive-motoristas .form-actions * {
                position: static !important;
                top: auto !important;
                right: auto !important;
                bottom: auto !important;
                left: auto !important;
                transform: none !important;
                z-index: auto !important;
                float: none !important;
            }
            
            body .car-drive-motoristas .form-actions {
                position: relative !important;
                display: block !important;
                width: 100% !important;
                margin: 2rem 0 0 0 !important;
                padding: 2rem 0 0 0 !important;
                border-top: 1px solid #e9ecef !important;
                text-align: right !important;
                background: transparent !important;
            }
            
            body .car-drive-motoristas .form-actions .btn {
                position: static !important;
                display: inline-block !important;
                margin: 0 0 0 0.5rem !important;
                padding: 0.75rem 2rem !important;
                background: #007cba !important;
                color: white !important;
                border: 2px solid #007cba !important;
                border-radius: 8px !important;
                text-decoration: none !important;
                font-weight: 600 !important;
            }
            
            body .car-drive-motoristas .btn-secondary {
                background: #6c757d !important;
                border-color: #6c757d !important;
            }
        ');
        
        // Prioridade máxima para os estilos críticos - ORIGINAL
        wp_add_inline_style('car-drive-motoristas-form-critical', '
            /* FORÇA FINAL - BOTÕES DE AÇÃO RÁPIDA */
            body .car-drive-motoristas .form-actions {
                display: flex !important;
                justify-content: flex-end !important;
                gap: 0.75rem !important;
            }
            body .car-drive-motoristas .form-actions .btn {
                padding: 0.75rem 2rem !important;
                border-radius: 8px !important;
                font-weight: 600 !important;
                min-height: 48px !important;
                transition: all 0.3s ease !important;
            }
            body .car-drive-motoristas .btn-primary {
                background: #007cba !important;
                color: white !important;
                border: 2px solid #007cba !important;
            }
            body .car-drive-motoristas .btn-primary:hover {
                background: #005a87 !important;
                transform: translateY(-2px) !important;
                box-shadow: 0 4px 15px rgba(0, 124, 186, 0.3) !important;
            }
            body .car-drive-motoristas .btn-secondary {
                background: #6c757d !important;
                color: white !important;
                border: 2px solid #6c757d !important;
            }
            body .car-drive-motoristas .btn-secondary:hover {
                background: #545b62 !important;
                transform: translateY(-1px) !important;
            }
        ');
    }
    
    // CSS crítico para AÇÕES RÁPIDAS - sempre carregar nas páginas de motoristas
    wp_add_inline_style('car-drive-motoristas-position-fix', '
        /* CORREÇÃO EMERGENCIAL - REMOVER POSICIONAMENTO FIXO */
        .car-drive-motoristas .quick-actions-card,
        .car-drive-motoristas .card-body,
        .car-drive-motoristas .quick-actions {
            position: static !important;
            top: auto !important;
            right: auto !important;
            bottom: auto !important;
            left: auto !important;
            transform: none !important;
            translate: none !important;
            z-index: auto !important;
            float: none !important;
        }
        
        .car-drive-motoristas .quick-actions-card {
            display: block !important;
            width: 100% !important;
            margin: 0 0 1.5rem 0 !important;
            padding: 0 !important;
            background: white !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 8px !important;
        }
        
        .car-drive-motoristas .quick-actions {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
        }
        
        .car-drive-motoristas .action-btn {
            position: static !important;
            display: flex !important;
            width: 100% !important;
            background: #007cba !important;
            color: white !important;
            padding: 12px 16px !important;
            border-radius: 6px !important;
            text-decoration: none !important;
        }
    ');
    
    // JavaScript comum (se necessário futuramente)
    wp_enqueue_script('jquery');
    
    // Script de correção para formulários
    if ($is_form_page) {
        wp_enqueue_script(
            'car-drive-motoristas-form-fix-js',
            $plugin_url . 'assets/js/motoristas-form-fix.js',
            array('jquery'),
            CAR_DRIVE_VERSION . '-form-fix',
            true
        );
        
        // Script específico para forçar botões dentro da div
        wp_enqueue_script(
            'car-drive-motoristas-buttons-inside-div-js',
            $plugin_url . 'assets/js/motoristas-buttons-inside-div-fix.js',
            array('jquery', 'car-drive-motoristas-form-fix-js'),
            CAR_DRIVE_VERSION . '-buttons-inside-div',
            true
        );
        
        // Script EMERGENCIAL para posicionamento das ações rápidas
        wp_enqueue_script(
            'car-drive-motoristas-position-fix-js',
            $plugin_url . 'assets/js/motoristas-position-fix.js',
            array('jquery'),
            CAR_DRIVE_VERSION . '-position-emergency',
            true
        );
    }
    
    // Garantir que o script AJAX está disponível
    if (!wp_script_is('car-drive-main', 'enqueued')) {
        wp_enqueue_script(
            'car-drive-motoristas-ajax',
            $plugin_url . 'assets/js/main.js',
            array('jquery'),
            CAR_DRIVE_VERSION,
            true
        );
        
        // Localizar script com dados necessários
        wp_localize_script('car-drive-motoristas-ajax', 'carDriveAjax', array(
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
                'confirm_delete' => __('Tem certeza que deseja excluir este motorista?', 'car-drive'),
                'no_results' => __('Nenhum motorista encontrado', 'car-drive')
            )
        ));
    }
}

// Adicionar CSS inline específico para correções se necessário
add_action('wp_head', 'car_drive_motoristas_inline_css', 999);

function car_drive_motoristas_inline_css() {
    // Só na página de motoristas
    if (strpos($_SERVER['REQUEST_URI'], '/car-drive/motoristas') === false) {
        return;
    }
    
    // Detectar se é página de criação/edição
    $is_form_page = (strpos($_SERVER['REQUEST_URI'], '/create') !== false || 
                     strpos($_SERVER['REQUEST_URI'], '/edit') !== false ||
                     preg_match('/\/motoristas\/\d+$/', $_SERVER['REQUEST_URI']));
    
    ?>
    <style id="car-drive-motoristas-critical-css">
    /* Correções críticas para motoristas - PRIORIDADE MÁXIMA */
    
    <?php if ($is_form_page): ?>
    /* CORREÇÕES ESPECÍFICAS PARA FORMULÁRIOS */
    .car-drive-motoristas .content-card {
        background: #fff !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
        border: 1px solid rgba(0, 0, 0, 0.05) !important;
    }
    
    .car-drive-motoristas .form-section h3 {
        color: #495057 !important;
        font-size: 1.2rem !important;
        border-bottom: 2px solid #007cba !important;
        padding-bottom: 0.5rem !important;
        margin-bottom: 1rem !important;
    }
    
    .car-drive-motoristas .form-group input,
    .car-drive-motoristas .form-group select {
        border: 2px solid #e9ecef !important;
        border-radius: 8px !important;
        padding: 0.75rem 1rem !important;
        width: 100% !important;
    }
    
    .car-drive-motoristas .form-group input:focus,
    .car-drive-motoristas .form-group select:focus {
        border-color: #007cba !important;
        box-shadow: 0 0 0 3px rgba(0, 124, 186, 0.1) !important;
        outline: none !important;
    }
    
    /* FOCO PRINCIPAL - BOTÕES DE AÇÃO RÁPIDA */
    .car-drive-motoristas .form-actions {
        padding-top: 2rem !important;
        border-top: 1px solid #e9ecef !important;
        text-align: right !important;
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center !important;
        gap: 0.75rem !important;
        flex-wrap: wrap !important;
        min-height: 80px !important;
    }
    
    .car-drive-motoristas .form-actions .btn,
    .car-drive-motoristas .form-actions button,
    .car-drive-motoristas .form-actions a {
        margin: 0 !important;
        padding: 0.75rem 2rem !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        border: 2px solid transparent !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 0.95rem !important;
        line-height: 1.5 !important;
        min-height: 48px !important;
        min-width: 120px !important;
        white-space: nowrap !important;
        text-align: center !important;
        font-family: inherit !important;
    }
    
    .car-drive-motoristas .btn-primary,
    .car-drive-motoristas button[type="submit"] {
        background: #007cba !important;
        color: #fff !important;
        border: 2px solid #007cba !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 4px rgba(0, 124, 186, 0.1) !important;
    }
    
    .car-drive-motoristas .btn-primary:hover,
    .car-drive-motoristas button[type="submit"]:hover {
        background: #005a87 !important;
        border-color: #005a87 !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 15px rgba(0, 124, 186, 0.3) !important;
        color: #fff !important;
        text-decoration: none !important;
    }
    
    .car-drive-motoristas .btn-secondary,
    .car-drive-motoristas a[href*="motoristas"] {
        background: #6c757d !important;
        color: #fff !important;
        border: 2px solid #6c757d !important;
        font-weight: 500 !important;
        box-shadow: 0 2px 4px rgba(108, 117, 125, 0.1) !important;
    }
    
    .car-drive-motoristas .btn-secondary:hover,
    .car-drive-motoristas a[href*="motoristas"]:hover {
        background: #545b62 !important;
        border-color: #545b62 !important;
        color: #fff !important;
        text-decoration: none !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 3px 10px rgba(108, 117, 125, 0.2) !important;
    }
    <?php endif; ?>
    
    /* Correções gerais para todas as páginas de motoristas */
    .car-drive-motoristas .table tbody td {
        color: #2c3e50 !important;
        font-weight: 500 !important;
    }
    
    .car-drive-motoristas .table thead th {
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
    
    /* Garantir que os ícones apareçam */
    .btn-sm::before {
        content: none !important;
    }
    
    /* FORÇA MÁXIMA - Sobrescrever qualquer conflito */
    <?php if ($is_form_page): ?>
    .car-drive-motoristas .car-drive-form {
        background: transparent !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        box-shadow: none !important;
    }
    
    .car-drive-motoristas .form-row {
        display: flex !important;
        gap: 1rem !important;
        margin-bottom: 1rem !important;
    }
    
    .car-drive-motoristas .form-group {
        flex: 1 !important;
        margin-bottom: 1rem !important;
    }
    
    .car-drive-motoristas .form-group label {
        display: block !important;
        margin-bottom: 0.5rem !important;
        font-weight: 600 !important;
        color: #495057 !important;
    }
    <?php endif; ?>
    </style>
    <?php
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Motoristas enqueue carregado');
}
