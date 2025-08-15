<?php
/**
 * Car Drive - Widget de Limpeza Administrativa
 * Integração com WordPress Admin Dashboard
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveCleanupWidget {
    
    private $plugin_path;
    
    public function __construct() {
        $this->plugin_path = plugin_dir_path(dirname(__FILE__));
        
        // Hooks do WordPress
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_car_drive_cleanup_scan', array($this, 'ajax_scan_files'));
        add_action('wp_ajax_car_drive_cleanup_execute', array($this, 'ajax_execute_cleanup'));
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widget'));
    }
    
    /**
     * Adicionar menu no admin
     */
    public function add_admin_menu() {
        add_submenu_page(
            'car-drive-admin',
            __('Limpeza do Sistema', 'car-drive'),
            __('🧹 Limpeza', 'car-drive'),
            'manage_options',
            'car-drive-cleanup',
            array($this, 'admin_page')
        );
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
        }
    }
    
    /**
     * Enqueue scripts e styles do admin
     */
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'car-drive-cleanup') !== false || $hook === 'index.php') {
            wp_enqueue_style(
                'car-drive-cleanup-admin',
                plugin_dir_url(dirname(__FILE__)) . 'assets/css/cleanup-admin.css',
                array(),
                CAR_DRIVE_VERSION
            );
            
            wp_enqueue_script(
                'car-drive-cleanup-admin',
                plugin_dir_url(dirname(__FILE__)) . 'assets/js/cleanup-admin.js',
                array('jquery'),
                CAR_DRIVE_VERSION,
                true
            );
            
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
        }
    }
    
    /**
     * Página administrativa principal
     */
    public function admin_page() {
        ?>
        <div class="wrap car-drive-cleanup-admin">
            <h1>🧹 Limpeza do Sistema Car Drive</h1>
            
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
            do_action('car_drive_log', 'info', 'Limpeza executada via admin', array(
                'items_removed' => $results['items_removed'],
                'size_freed' => $results['size_freed'],
                'backup_created' => $results['backup_path']
            ));
            
            wp_send_json_success($results);
            
        } catch (Exception $e) {
            do_action('car_drive_log', 'error', 'Erro na limpeza admin: ' . $e->getMessage());
            wp_send_json_error('Erro na limpeza: ' . $e->getMessage());
        }
    }
}

/**
 * Scanner de arquivos
 */
class CarDriveFileScanner {
    
    private $plugin_path;
    private $patterns;
    
    public function __construct($plugin_path) {
        $this->plugin_path = rtrim($plugin_path, '/') . '/';
        $this->patterns = $this->getCleanupPatterns();
    }
    
    public function scan() {
        $results = array(
            'temp_files' => array(),
            'docs_files' => array(),
            'asset_files' => array(),
            'directories' => array(),
            'total_items' => 0,
            'total_size' => 0,
            'total_size_formatted' => '0 B'
        );
        
        foreach ($this->patterns as $category => $patterns) {
            foreach ($patterns as $pattern) {
                $files = $this->findFiles($pattern);
                foreach ($files as $file) {
                    $size = $this->getFileSize($file);
                    $results[$category][] = array(
                        'path' => $file,
                        'size' => $size,
                        'size_formatted' => $this->formatBytes($size)
                    );
                    $results['total_size'] += $size;
                }
            }
        }
        
        $results['total_items'] = array_sum(array_map('count', [
            $results['temp_files'],
            $results['docs_files'], 
            $results['asset_files'],
            $results['directories']
        ]));
        
        $results['total_size_formatted'] = $this->formatBytes($results['total_size']);
        
        return $results;
    }
    
    private function getCleanupPatterns() {
        return array(
            'temp_files' => array(
                '*.bat',
                '*.ps1',
                '*fix*.php',
                '*teste*.php',
                '*debug*.php',
                '*emergency*.php',
                '*temp*.php',
                '*diagnostic*.php'
            ),
            'docs_files' => array(
                'ACAO-*.md',
                'CORRECAO-*.md',
                'RESUMO-*.md',
                'STATUS-*.md',
                'FIX-*.md',
                'SOLUCAO-*.md',
                '*.txt'
            ),
            'asset_files' => array(
                'assets/css/*fix*.css',
                'assets/css/*temp*.css',
                'assets/css/*mobile-menu*.css',
                'assets/js/*fix*.js',
                'assets/js/*temp*.js',
                'assets/js/*debug*.js'
            ),
            'directories' => array(
                '_OLD_FILES',
                'cleanup',
                'logs'
            )
        );
    }
    
    private function findFiles($pattern) {
        $files = array();
        $full_pattern = $this->plugin_path . $pattern;
        
        foreach (glob($full_pattern) as $file) {
            $relative_path = str_replace($this->plugin_path, '', $file);
            $files[] = $relative_path;
        }
        
        return $files;
    }
    
    private function getFileSize($file) {
        $full_path = $this->plugin_path . $file;
        
        if (is_dir($full_path)) {
            return $this->getDirSize($full_path);
        } elseif (file_exists($full_path)) {
            return filesize($full_path);
        }
        
        return 0;
    }
    
    private function getDirSize($dir) {
        $size = 0;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir)) as $file) {
            $size += $file->getSize();
        }
        return $size;
    }
    
    private function formatBytes($bytes) {
        $units = array('B', 'KB', 'MB', 'GB');
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}

/**
 * Limpador de arquivos
 */
class CarDriveFileCleaner {
    
    private $plugin_path;
    private $backup_path;
    
    public function __construct($plugin_path) {
        $this->plugin_path = rtrim($plugin_path, '/') . '/';
    }
    
    public function execute() {
        // Criar backup
        $this->createBackup();
        
        // Executar scan para obter lista de arquivos
        $scanner = new CarDriveFileScanner($this->plugin_path);
        $scan_results = $scanner->scan();
        
        $results = array(
            'items_removed' => 0,
            'size_freed' => 0,
            'backup_path' => $this->backup_path,
            'log' => array()
        );
        
        // Remover arquivos por categoria
        foreach (['temp_files', 'docs_files', 'asset_files', 'directories'] as $category) {
            foreach ($scan_results[$category] as $item) {
                if ($this->removeItem($item['path'])) {
                    $results['items_removed']++;
                    $results['size_freed'] += $item['size'];
                    $results['log'][] = "Removido: {$item['path']} ({$item['size_formatted']})";
                }
            }
        }
        
        $results['size_freed_formatted'] = $this->formatBytes($results['size_freed']);
        
        return $results;
    }
    
    private function createBackup() {
        $backup_name = 'car-drive-backup-admin-' . date('Y-m-d-H-i-s');
        $this->backup_path = dirname($this->plugin_path) . '/' . $backup_name;
        
        $this->copyDirectory($this->plugin_path, $this->backup_path);
    }
    
    private function removeItem($path) {
        $full_path = $this->plugin_path . $path;
        
        if (is_dir($full_path)) {
            return $this->removeDirectory($full_path);
        } elseif (file_exists($full_path)) {
            return unlink($full_path);
        }
        
        return false;
    }
    
    private function removeDirectory($dir) {
        if (!is_dir($dir)) return false;
        
        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->removeDirectory($path) : unlink($path);
        }
        return rmdir($dir);
    }
    
    private function copyDirectory($src, $dst) {
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
        }
        
        $files = scandir($src);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            
            $src_path = $src . '/' . $file;
            $dst_path = $dst . '/' . $file;
            
            if (is_dir($src_path)) {
                $this->copyDirectory($src_path, $dst_path);
            } else {
                copy($src_path, $dst_path);
            }
        }
    }
    
    private function formatBytes($bytes) {
        $units = array('B', 'KB', 'MB', 'GB');
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}

// Inicializar o widget
if (class_exists('CarDriveManagement')) {
    new CarDriveCleanupWidget();
}
?>