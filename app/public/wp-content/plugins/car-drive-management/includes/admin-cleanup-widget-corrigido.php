<?php
/**
 * Car Drive - Widget de Limpeza Administrativa CORRIGIDO
 * Versão independente que cria menu próprio se necessário
 */

if (!defined('ABSPATH')) {
    exit;
}

// Carregar classes funcionais de scanner e cleaner
if (file_exists(plugin_dir_path(__FILE__) . 'scanner-cleaner-funcional.php')) {
    require_once plugin_dir_path(__FILE__) . 'scanner-cleaner-funcional.php';
}

class CarDriveCleanupWidget {
    
    private $plugin_path;
    
    public function __construct() {
        $this->plugin_path = plugin_dir_path(dirname(__FILE__));
        
        // Hooks do WordPress com prioridade mais alta para garantir execução
        add_action('admin_menu', array($this, 'add_admin_menu'), 20);
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'), 20);
        add_action('wp_ajax_car_drive_cleanup_scan', array($this, 'ajax_scan_files'));
        add_action('wp_ajax_car_drive_cleanup_execute', array($this, 'ajax_execute_cleanup'));
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widget'), 20);
        
        // Debug: Log quando a classe é carregada
        error_log('CarDriveCleanupWidget: Classe inicializada');
    }
    
    /**
     * Adicionar menu no admin
     */
    public function add_admin_menu() {
        // Debug: Log tentativa de adicionar menu
        error_log('CarDriveCleanupWidget: Tentando adicionar menu');
        
        // Verificar se o menu pai existe
        global $menu;
        $parent_exists = false;
        
        if (is_array($menu)) {
            foreach ($menu as $menu_item) {
                if (isset($menu_item[2]) && $menu_item[2] === 'car-drive-admin') {
                    $parent_exists = true;
                    break;
                }
            }
        }
        
        if ($parent_exists) {
            // Adicionar como submenu do Car Drive
            $page = add_submenu_page(
                'car-drive-admin',
                __('Limpeza do Sistema', 'car-drive'),
                __('🧹 Limpeza', 'car-drive'),
                'manage_options',
                'car-drive-cleanup',
                array($this, 'admin_page')
            );
            error_log('CarDriveCleanupWidget: Submenu adicionado em car-drive-admin');
        } else {
            // Criar menu principal próprio se não existir
            add_menu_page(
                __('Car Drive Limpeza', 'car-drive'),
                __('🧹 Car Drive', 'car-drive'),
                'manage_options',
                'car-drive-cleanup',
                array($this, 'admin_page'),
                'dashicons-admin-tools',
                75
            );
            error_log('CarDriveCleanupWidget: Menu principal próprio criado');
        }
        
        // Sempre adicionar também em Ferramentas como backup
        add_submenu_page(
            'tools.php',
            __('Car Drive - Limpeza', 'car-drive'),
            __('🧹 Car Drive Limpeza', 'car-drive'),
            'manage_options',
            'car-drive-cleanup-tools',
            array($this, 'admin_page')
        );
        error_log('CarDriveCleanupWidget: Menu backup adicionado em Ferramentas');
    }
    
    /**
     * Adicionar widget ao dashboard
     */
    public function add_dashboard_widget() {
        if (current_user_can('manage_options')) {
            wp_add_dashboard_widget(
                'car_drive_cleanup_widget',
                '🧹 Car Drive - Limpeza Rápida',
                array($this, 'dashboard_widget_content')
            );
            error_log('CarDriveCleanupWidget: Widget do dashboard adicionado');
        }
    }
    
    /**
     * Enqueue scripts e styles do admin
     */
    public function enqueue_admin_scripts($hook) {
        // Carregar em páginas relevantes
        if (strpos($hook, 'car-drive-cleanup') !== false || $hook === 'index.php') {
            $plugin_url = plugin_dir_url(dirname(__FILE__));
            $version = defined('CAR_DRIVE_VERSION') ? CAR_DRIVE_VERSION : time();
            
            // CSS
            wp_enqueue_style(
                'car-drive-cleanup-admin',
                $plugin_url . 'assets/css/cleanup-admin.css',
                array(),
                $version
            );
            
            // JavaScript
            wp_enqueue_script(
                'car-drive-cleanup-admin',
                $plugin_url . 'assets/js/cleanup-admin.js',
                array('jquery'),
                $version,
                true
            );
            
            // Localização
            wp_localize_script('car-drive-cleanup-admin', 'carDriveCleanup', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('car_drive_cleanup_nonce'),
                'strings' => array(
                    'scanning' => __('Escaneando arquivos...', 'car-drive'),
                    'cleaning' => __('Executando limpeza...', 'car-drive'),
                    'success' => __('Limpeza concluída!', 'car-drive'),
                    'error' => __('Erro durante limpeza', 'car-drive'),
                    'confirm' => __('Tem certeza? Um backup será criado automaticamente.', 'car-drive')
                )
            ));
            
            error_log('CarDriveCleanupWidget: Scripts carregados para ' . $hook);
        }
    }
    
    /**
     * Página administrativa principal
     */
    public function admin_page() {
        ?>
        <div class="wrap car-drive-cleanup-admin">
            <h1>🧹 Limpeza do Sistema Car Drive</h1>
            
            <!-- Debug Info -->
            <div style="background: #f0f0f1; padding: 10px; border-radius: 5px; margin: 10px 0; font-size: 12px;">
                <strong>Debug:</strong> Widget carregado com sucesso! 
                Plugin Path: <?php echo esc_html($this->plugin_path); ?>
            </div>
            
            <div class="cleanup-dashboard">
                <!-- Status Cards -->
                <div class="cleanup-cards">
                    <div class="cleanup-card">
                        <div class="card-icon">📁</div>
                        <div class="card-content">
                            <h3>Arquivos Temporários</h3>
                            <p class="card-value" id="temp-files-count">-</p>
                            <p class="card-desc">Scripts de correção e teste</p>
                        </div>
                    </div>
                    
                    <div class="cleanup-card">
                        <div class="card-icon">📚</div>
                        <div class="card-content">
                            <h3>Documentação Extra</h3>
                            <p class="card-value" id="docs-count">-</p>
                            <p class="card-desc">Arquivos MD desnecessários</p>
                        </div>
                    </div>
                    
                    <div class="cleanup-card">
                        <div class="card-icon">🎨</div>
                        <div class="card-content">
                            <h3>Assets Não Usados</h3>
                            <p class="card-value" id="assets-count">-</p>
                            <p class="card-desc">CSS/JS temporários</p>
                        </div>
                    </div>
                    
                    <div class="cleanup-card">
                        <div class="card-icon">💾</div>
                        <div class="card-content">
                            <h3>Espaço a Liberar</h3>
                            <p class="card-value" id="total-size">-</p>
                            <p class="card-desc">Tamanho total</p>
                        </div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="cleanup-actions">
                    <button id="scan-files" class="button button-primary button-large">
                        🔍 Escanear Arquivos
                    </button>
                    
                    <button id="execute-cleanup" class="button button-secondary button-large" disabled>
                        🧹 Executar Limpeza
                    </button>
                    
                    <button id="view-details" class="button button-large" disabled>
                        📋 Ver Detalhes
                    </button>
                </div>
                
                <!-- Progress -->
                <div id="cleanup-progress" style="display: none;">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 0%"></div>
                    </div>
                    <p class="progress-text">Preparando...</p>
                </div>
                
                <!-- Results -->
                <div id="cleanup-results" style="display: none;">
                    <div class="results-summary">
                        <h3>📊 Resultados da Limpeza</h3>
                        <div class="results-grid">
                            <div class="result-item">
                                <strong id="result-removed">0</strong>
                                <span>Arquivos Removidos</span>
                            </div>
                            <div class="result-item">
                                <strong id="result-size">0 B</strong>
                                <span>Espaço Liberado</span>
                            </div>
                            <div class="result-item">
                                <strong id="result-backup">-</strong>
                                <span>Backup Criado</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Details Panel -->
                <div id="details-panel" style="display: none;">
                    <h3>📋 Arquivos Encontrados</h3>
                    <div class="details-tabs">
                        <button class="tab-button active" data-tab="temp-tab">Temporários</button>
                        <button class="tab-button" data-tab="docs-tab">Documentação</button>
                        <button class="tab-button" data-tab="assets-tab">Assets</button>
                        <button class="tab-button" data-tab="dirs-tab">Diretórios</button>
                    </div>
                    
                    <div class="tab-content">
                        <div id="temp-tab" class="tab-panel active">
                            <div class="file-list" id="temp-files-list"></div>
                        </div>
                        <div id="docs-tab" class="tab-panel">
                            <div class="file-list" id="docs-files-list"></div>
                        </div>
                        <div id="assets-tab" class="tab-panel">
                            <div class="file-list" id="assets-files-list"></div>
                        </div>
                        <div id="dirs-tab" class="tab-panel">
                            <div class="file-list" id="dirs-files-list"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Log Panel -->
                <div id="log-panel" style="display: none;">
                    <h3>📄 Log da Execução</h3>
                    <div class="log-container">
                        <div id="log-content"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- CSS inline para garantir funcionamento -->
        <style>
        .car-drive-cleanup-admin .cleanup-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .car-drive-cleanup-admin .cleanup-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: 1px solid #e0e5e7;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .car-drive-cleanup-admin .card-icon {
            font-size: 40px;
            opacity: 0.8;
        }
        
        .car-drive-cleanup-admin .card-value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            margin: 0 0 5px 0;
        }
        
        .car-drive-cleanup-admin .cleanup-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .car-drive-cleanup-admin .progress-bar {
            width: 100%;
            height: 20px;
            background: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        
        .car-drive-cleanup-admin .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        </style>
        <?php
    }
    
    /**
     * Widget do dashboard
     */
    public function dashboard_widget_content() {
        ?>
        <div class="car-drive-cleanup-widget">
            <div class="widget-stats">
                <div class="stat-item">
                    <span class="stat-icon">📁</span>
                    <div class="stat-info">
                        <strong id="widget-temp-count">-</strong>
                        <small>Arquivos Temporários</small>
                    </div>
                </div>
                <div class="stat-item">
                    <span class="stat-icon">💾</span>
                    <div class="stat-info">
                        <strong id="widget-total-size">-</strong>
                        <small>Espaço a Liberar</small>
                    </div>
                </div>
            </div>
            
            <div class="widget-actions">
                <button id="widget-quick-scan" class="button button-small">
                    🔍 Scan Rápido
                </button>
                <a href="<?php echo admin_url('admin.php?page=car-drive-cleanup'); ?>" class="button button-primary button-small">
                    🧹 Abrir Limpeza
                </a>
            </div>
            
            <div id="widget-status" class="widget-status"></div>
        </div>
        
        <style>
        .car-drive-cleanup-widget .widget-stats {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .car-drive-cleanup-widget .stat-item {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
        }
        
        .car-drive-cleanup-widget .stat-icon {
            font-size: 20px;
        }
        
        .car-drive-cleanup-widget .stat-info strong {
            display: block;
            font-size: 16px;
            color: #1d2327;
        }
        
        .car-drive-cleanup-widget .stat-info small {
            color: #646970;
            font-size: 12px;
        }
        
        .car-drive-cleanup-widget .widget-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .car-drive-cleanup-widget .widget-status {
            font-size: 12px;
            color: #646970;
            padding: 5px 0;
        }
        
        .car-drive-cleanup-widget .widget-status.success {
            color: #00a32a;
        }
        
        .car-drive-cleanup-widget .widget-status.warning {
            color: #dba617;
        }
        </style>
        
        <script>
        jQuery(document).ready(function($) {
            // Auto-scan ao carregar o widget
            $('#widget-quick-scan').on('click', function() {
                const $this = $(this);
                const $status = $('#widget-status');
                
                $this.prop('disabled', true).text('🔍 Escaneando...');
                $status.removeClass('success warning').text('Escaneando arquivos...');
                
                $.post(ajaxurl, {
                    action: 'car_drive_cleanup_scan',
                    nonce: '<?php echo wp_create_nonce('car_drive_cleanup_nonce'); ?>'
                }).done(function(response) {
                    if (response.success) {
                        const data = response.data;
                        $('#widget-temp-count').text(data.total_items || 0);
                        $('#widget-total-size').text(data.total_size_formatted || '0 B');
                        
                        if (data.total_items > 0) {
                            $status.addClass('warning').text(`${data.total_items} arquivos encontrados para limpeza`);
                        } else {
                            $status.addClass('success').text('Sistema limpo! Nenhum arquivo desnecessário encontrado.');
                        }
                    } else {
                        $status.text('Erro no scan: ' + (response.data || 'Erro desconhecido'));
                    }
                }).fail(function() {
                    $status.text('Erro de conexão');
                }).always(function() {
                    $this.prop('disabled', false).text('🔍 Scan Rápido');
                });
            });
            
            // Auto-scan inicial
            $('#widget-quick-scan').trigger('click');
        });
        </script>
        <?php
    }
    
    /**
     * AJAX: Escanear arquivos
     */
    public function ajax_scan_files() {
        check_ajax_referer('car_drive_cleanup_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permissões insuficientes');
        }
        
        try {
            $scanner = new CarDriveFileScanner($this->plugin_path);
            $results = $scanner->scan();
            
            wp_send_json_success($results);
            
        } catch (Exception $e) {
            wp_send_json_error('Erro no scan: ' . $e->getMessage());
        }
    }
    
    /**
     * AJAX: Executar limpeza
     */
    public function ajax_execute_cleanup() {
        check_ajax_referer('car_drive_cleanup_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permissões insuficientes');
        }
        
        try {
            $cleaner = new CarDriveFileCleaner($this->plugin_path);
            $results = $cleaner->execute();
            
            // Log da ação
            error_log('Car Drive: Limpeza executada via admin - ' . $results['items_removed'] . ' itens removidos');
            
            wp_send_json_success($results);
            
        } catch (Exception $e) {
            error_log('Car Drive: Erro na limpeza admin - ' . $e->getMessage());
            wp_send_json_error('Erro na limpeza: ' . $e->getMessage());
        }
    }
}

// Inicializar o widget - Sempre executar
$car_drive_cleanup_widget = new CarDriveCleanupWidget();

// Log de debug
error_log('CarDriveCleanupWidget: Arquivo carregado e widget inicializado');
?>