<?php
/**
 * Enqueue scripts e styles específicos para ROTAS
 * Arquivo: rotas-enqueue.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue scripts e styles específicos para páginas de rotas
add_action('wp_enqueue_scripts', 'car_drive_enqueue_rotas_assets');
add_action('admin_enqueue_scripts', 'car_drive_enqueue_rotas_assets');

function car_drive_enqueue_rotas_assets() {
    // Verificar se estamos em uma página de rotas ou admin
    if (!is_admin() && !car_drive_is_rotas_page()) {
        return;
    }
    
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    $version = '1.0.0';
    
    // CSS específico para rotas
    wp_enqueue_style(
        'car-drive-rotas-css',
        $plugin_url . 'assets/css/rotas-styles.css',
        array(),
        $version
    );
    
    // JavaScript específico para rotas
    wp_enqueue_script(
        'car-drive-rotas-js',
        $plugin_url . 'assets/js/rotas.js',
        array('jquery'),
        $version,
        true
    );
    
    // Obter API Key do Google Maps (opção ou constante)
    $gmaps_key = get_option('car_drive_google_maps_api_key', '');
    if (defined('CAR_DRIVE_GOOGLE_MAPS_API_KEY') && empty($gmaps_key)) {
        $gmaps_key = CAR_DRIVE_GOOGLE_MAPS_API_KEY;
    }
    // Obter API Key do Geoapify (free tier)
    $geoapify_key = get_option('car_drive_geoapify_api_key', '');
    if (defined('CAR_DRIVE_GEOAPIFY_API_KEY') && empty($geoapify_key)) {
        $geoapify_key = CAR_DRIVE_GEOAPIFY_API_KEY;
    }
    // Fallback: usar a chave fornecida pelo cliente quando nenhuma estiver configurada
    if (empty($geoapify_key)) {
        $geoapify_key = '76d4b8a2b8e140f78dfcaea71e201737';
    }

    // Localizar script com dados específicos de rotas
    wp_localize_script('car-drive-rotas-js', 'carDriveRotas', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('car_drive_nonce'),
        'strings' => array(
            'confirm_concluir' => 'Tem certeza que deseja marcar esta rota como concluída?',
            'confirm_cancelar' => 'Tem certeza que deseja cancelar esta rota?',
            'confirm_delete' => 'Tem certeza que deseja excluir esta rota? Esta ação não pode ser desfeita.',
            'endereco_copiado' => 'Endereço copiado para a área de transferência!',
            'erro_copiar' => 'Erro ao copiar endereço',
            'preencha_origem_destino' => 'Preencha origem e destino primeiro',
            'rota_concluida' => 'Rota marcada como concluída',
            'rota_cancelada' => 'Rota cancelada',
            'erro_alterar_status' => 'Erro ao alterar status da rota'
        ),
        'google_maps_api_key' => $gmaps_key, // disponibiliza para o front
        'geoapify_api_key' => $geoapify_key, // alternativa FREE
        'viacep_enabled' => true
    ));
}

function car_drive_is_rotas_page() {
    global $wp;
    
    if (empty($wp->request)) {
        return false;
    }
    
    $current_url = home_url(add_query_arg(array(), $wp->request));
    return strpos($current_url, '/car-drive/rotas') !== false;
}

// CSS inline para correções rápidas em rotas
add_action('wp_head', 'car_drive_rotas_inline_css');

function car_drive_rotas_inline_css() {
    if (!car_drive_is_rotas_page()) {
        return;
    }
    
    ?>
    <style>
    /* CSS específico para rotas - carregamento rápido */
    .car-drive-rotas .page-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .rotas-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .endereco-group {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 2rem;
        align-items: start;
        margin-bottom: 2rem;
    }
    
    @media (max-width: 768px) {
        .endereco-group {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .endereco-divider {
            display: none;
        }
        
        .rotas-stats {
            grid-template-columns: 1fr;
        }
    }
    
    /* Status badges específicos para rotas */
    .status-pendente {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    
    .status-concluida {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .status-cancelada {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    /* Gradiente específico para rotas */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
    }
    
    .page-header h1 {
        color: white;
        margin: 0;
    }
    
    .btn-new-item {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
    }
    
    .btn-new-item:hover {
        background: rgba(255,255,255,0.3);
        color: white;
    }
    </style>
    <?php
}

// JavaScript inline para funcionalidades básicas
add_action('wp_footer', 'car_drive_rotas_inline_js');

function car_drive_rotas_inline_js() {
    if (!car_drive_is_rotas_page()) {
        return;
    }
    
    ?>
    <script>
    // Garantir que carDriveAjax existe globalmente para rotas
    if (typeof window.carDriveAjax === 'undefined') {
        window.carDriveAjax = {
            ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
            nonce: '<?php echo wp_create_nonce('car_drive_nonce'); ?>'
        };
    }
    
    // Função global para formatar moeda
    if (typeof window.formatCurrency === 'undefined') {
        window.formatCurrency = function(value) {
            if (!value) return 'R$ 0,00';
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(value);
        };
    }
    
    // Função global para formatar data/hora
    if (typeof window.formatDateTime === 'undefined') {
        window.formatDateTime = function(datetime) {
            if (!datetime) return '-';
            const date = new Date(datetime);
            return date.toLocaleString('pt-BR');
        };
    }
    
    console.log('🗺️ Car Drive: Scripts de rotas carregados');
    </script>
    <?php
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Rotas enqueue carregado');
}
