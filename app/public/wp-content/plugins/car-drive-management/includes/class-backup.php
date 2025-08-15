<?php
/**
 * Backup and Restore System for Car Drive Management
 * Complete data backup, restore and migration functionality
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveBackup
{
    private static $backup_dir;
    private static $max_backups = 10;
    private static $backup_tables = [
        'car_drive_profiles',
        'car_drive_empresas',
        'car_drive_motoristas',
        'car_drive_veiculos',
        'car_drive_passageiros',
        'car_drive_rotas',
        'car_drive_paradas',
        'car_drive_manutencoes',
        'car_drive_orcamentos',
        'car_drive_orcamento_items',
        'car_drive_motorista_veiculo',
        'car_drive_rota_passageiro',
        'car_drive_user_profiles',
        'car_drive_error_log'
    ];
    
    /**
     * Initialize backup system
     */
    public static function init()
    {
        self::$backup_dir = CAR_DRIVE_PLUGIN_PATH . 'backups/';
        
        // Create backup directory if it doesn't exist
        if (!file_exists(self::$backup_dir)) {
            wp_mkdir_p(self::$backup_dir);
            
            // Add security files
            self::secure_backup_directory();
        }
        
        // Add admin hooks
        add_action('admin_menu', array(__CLASS__, 'add_backup_menu'));
        add_action('wp_ajax_car_drive_create_backup', array(__CLASS__, 'ajax_create_backup'));
        add_action('wp_ajax_car_drive_restore_backup', array(__CLASS__, 'ajax_restore_backup'));
        add_action('wp_ajax_car_drive_download_backup', array(__CLASS__, 'ajax_download_backup'));
        add_action('wp_ajax_car_drive_delete_backup', array(__CLASS__, 'ajax_delete_backup'));
        
        // Schedule automatic backups
        add_action('car_drive_auto_backup', array(__CLASS__, 'create_automatic_backup'));
        
        if (!wp_next_scheduled('car_drive_auto_backup')) {
            wp_schedule_event(time(), 'daily', 'car_drive_auto_backup');
        }
        
        CarDriveErrorHandler::info('Backup system initialized');
    }
    
    /**
     * Secure backup directory
     */
    private static function secure_backup_directory()
    {
        // Create .htaccess file
        $htaccess_content = "
# Car Drive Backup Security
Order Deny,Allow
Deny from all
<Files ~ \"\.php$\">
    Allow from all
</Files>
";
        file_put_contents(self::$backup_dir . '.htaccess', $htaccess_content);
        
        // Create index.php file
        $index_content = "<?php
// Security: Prevent direct access
header('HTTP/1.0 403 Forbidden');
exit('Access denied');
";
        file_put_contents(self::$backup_dir . 'index.php', $index_content);
        
        CarDriveErrorHandler::debug('Backup directory secured');
    }
    
    /**
     * Add backup menu to admin
     */
    public static function add_backup_menu()
    {
        add_submenu_page(
            'car-drive-admin',
            __('Backup & Restore', 'car-drive'),
            __('Backup & Restore', 'car-drive'),
            'manage_options',
            'car-drive-backup',
            array(__CLASS__, 'backup_page')
        );
    }
    
    /**
     * Backup page HTML
     */
    public static function backup_page()
    {
        $backups = self::list_backups();
        $backup_info = self::get_backup_info();
        
        ?>
        <div class="wrap car-drive-admin-page">
            <h1><?php _e('Backup & Restore', 'car-drive'); ?></h1>
            
            <!-- Backup Information -->
            <div class="admin-card">
                <h3><?php _e('Informações do Sistema', 'car-drive'); ?></h3>
                <div class="status-grid">
                    <div class="status-item">
                        <h4><?php _e('Total de Registros', 'car-drive'); ?></h4>
                        <p><?php echo number_format($backup_info['total_records']); ?></p>
                    </div>
                    <div class="status-item">
                        <h4><?php _e('Tamanho Estimado', 'car-drive'); ?></h4>
                        <p><?php echo self::format_bytes($backup_info['estimated_size']); ?></p>
                    </div>
                    <div class="status-item">
                        <h4><?php _e('Última Atualização', 'car-drive'); ?></h4>
                        <p><?php echo $backup_info['last_update']; ?></p>
                    </div>
                    <div class="status-item">
                        <h4><?php _e('Backup Automático', 'car-drive'); ?></h4>
                        <p><?php echo wp_next_scheduled('car_drive_auto_backup') ? '✅ Ativo' : '❌ Inativo'; ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Create Backup -->
            <div class="admin-card">
                <h3><?php _e('Criar Backup', 'car-drive'); ?></h3>
                <p><?php _e('Crie um backup completo de todos os dados do Car Drive.', 'car-drive'); ?></p>
                
                <form id="create-backup-form" method="post">
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('Tipo de Backup', 'car-drive'); ?></th>
                            <td>
                                <select name="backup_type" class="form-control">
                                    <option value="full"><?php _e('Completo (Dados + Configurações)', 'car-drive'); ?></option>
                                    <option value="data"><?php _e('Apenas Dados', 'car-drive'); ?></option>
                                    <option value="structure"><?php _e('Apenas Estrutura', 'car-drive'); ?></option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Incluir Logs', 'car-drive'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="include_logs" value="1" checked>
                                    <?php _e('Incluir logs de erro no backup', 'car-drive'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Compressão', 'car-drive'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="compress" value="1" checked>
                                    <?php _e('Comprimir backup (recomendado)', 'car-drive'); ?>
                                </label>
                            </td>
                        </tr>
                    </table>
                    
                    <div class="admin-actions">
                        <button type="submit" class="button button-primary" id="create-backup-btn">
                            <?php _e('Criar Backup', 'car-drive'); ?>
                        </button>
                        <span class="spinner" style="float: none; margin-left: 10px;"></span>
                    </div>
                </form>
            </div>
            
            <!-- Backup List -->
            <div class="admin-card">
                <h3><?php _e('Backups Disponíveis', 'car-drive'); ?></h3>
                
                <?php if (empty($backups)): ?>
                    <p><?php _e('Nenhum backup encontrado.', 'car-drive'); ?></p>
                <?php else: ?>
                    <div class="backup-list">
                        <?php foreach ($backups as $backup): ?>
                            <div class="backup-item" data-file="<?php echo esc_attr($backup['file']); ?>">
                                <div class="backup-info">
                                    <h4><?php echo esc_html($backup['name']); ?></h4>
                                    <div class="backup-meta">
                                        <span><?php _e('Criado em:', 'car-drive'); ?> <?php echo esc_html($backup['date']); ?></span>
                                        <span><?php _e('Tamanho:', 'car-drive'); ?> <?php echo esc_html($backup['size']); ?></span>
                                        <span><?php _e('Tipo:', 'car-drive'); ?> <?php echo esc_html($backup['type']); ?></span>
                                    </div>
                                </div>
                                <div class="backup-actions">
                                    <button class="button download-backup" data-file="<?php echo esc_attr($backup['file']); ?>">
                                        <?php _e('Download', 'car-drive'); ?>
                                    </button>
                                    <button class="button restore-backup" data-file="<?php echo esc_attr($backup['file']); ?>">
                                        <?php _e('Restaurar', 'car-drive'); ?>
                                    </button>
                                    <button class="button button-danger delete-backup" data-file="<?php echo esc_attr($backup['file']); ?>">
                                        <?php _e('Excluir', 'car-drive'); ?>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Upload Backup -->
            <div class="admin-card">
                <h3><?php _e('Restaurar de Arquivo', 'car-drive'); ?></h3>
                <p><?php _e('Faça upload de um arquivo de backup para restaurar.', 'car-drive'); ?></p>
                
                <form id="upload-backup-form" method="post" enctype="multipart/form-data">
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('Arquivo de Backup', 'car-drive'); ?></th>
                            <td>
                                <input type="file" name="backup_file" accept=".sql,.zip,.gz" class="form-control">
                                <p class="description"><?php _e('Formatos suportados: .sql, .zip, .gz', 'car-drive'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Opções de Restauração', 'car-drive'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="clear_existing" value="1">
                                    <?php _e('Limpar dados existentes antes de restaurar', 'car-drive'); ?>
                                </label>
                                <br>
                                <label>
                                    <input type="checkbox" name="backup_before_restore" value="1" checked>
                                    <?php _e('Criar backup automático antes de restaurar', 'car-drive'); ?>
                                </label>
                            </td>
                        </tr>
                    </table>
                    
                    <div class="admin-actions">
                        <button type="submit" class="button button-primary" id="upload-restore-btn">
                            <?php _e('Upload e Restaurar', 'car-drive'); ?>
                        </button>
                        <span class="spinner" style="float: none; margin-left: 10px;"></span>
                    </div>
                </form>
            </div>
            
            <!-- Settings -->
            <div class="admin-card">
                <h3><?php _e('Configurações de Backup', 'car-drive'); ?></h3>
                
                <form id="backup-settings-form" method="post">
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('Backup Automático', 'car-drive'); ?></th>
                            <td>
                                <select name="auto_backup_frequency" class="form-control">
                                    <option value=""><?php _e('Desabilitado', 'car-drive'); ?></option>
                                    <option value="daily" selected><?php _e('Diário', 'car-drive'); ?></option>
                                    <option value="weekly"><?php _e('Semanal', 'car-drive'); ?></option>
                                    <option value="monthly"><?php _e('Mensal', 'car-drive'); ?></option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Máximo de Backups', 'car-drive'); ?></th>
                            <td>
                                <input type="number" name="max_backups" value="<?php echo self::$max_backups; ?>" min="1" max="50" class="form-control">
                                <p class="description"><?php _e('Número máximo de backups a manter automaticamente', 'car-drive'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('E-mail de Notificação', 'car-drive'); ?></th>
                            <td>
                                <input type="email" name="backup_notification_email" value="<?php echo get_option('admin_email'); ?>" class="form-control">
                                <p class="description"><?php _e('E-mail para receber notificações de backup', 'car-drive'); ?></p>
                            </td>
                        </tr>
                    </table>
                    
                    <div class="admin-actions">
                        <button type="submit" class="button button-primary">
                            <?php _e('Salvar Configurações', 'car-drive'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <style>
        .backup-list {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .backup-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #f1f3f4;
            transition: background-color 0.2s ease;
        }
        
        .backup-item:last-child {
            border-bottom: none;
        }
        
        .backup-item:hover {
            background: #f8f9fa;
        }
        
        .backup-info h4 {
            margin: 0 0 5px 0;
            color: #2c3e50;
        }
        
        .backup-meta {
            font-size: 13px;
            color: #6c757d;
        }
        
        .backup-meta span {
            margin-right: 15px;
        }
        
        .backup-actions {
            display: flex;
            gap: 10px;
        }
        
        .backup-actions .button {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .button-danger {
            background: #dc3545;
            border-color: #bd2130;
            color: white;
        }
        
        .button-danger:hover {
            background: #c82333;
        }
        </style>
        
        <script>
        jQuery(document).ready(function($) {
            // Create backup
            $('#create-backup-form').on('submit', function(e) {
                e.preventDefault();
                
                const $btn = $('#create-backup-btn');
                const $spinner = $btn.siblings('.spinner');
                
                $btn.prop('disabled', true);
                $spinner.addClass('is-active');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'car_drive_create_backup',
                        nonce: '<?php echo wp_create_nonce("car_drive_backup_nonce"); ?>',
                        backup_type: $('select[name="backup_type"]').val(),
                        include_logs: $('input[name="include_logs"]').is(':checked') ? 1 : 0,
                        compress: $('input[name="compress"]').is(':checked') ? 1 : 0
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Backup criado com sucesso!');
                            location.reload();
                        } else {
                            alert('Erro ao criar backup: ' + response.data);
                        }
                    },
                    error: function() {
                        alert('Erro de conexão ao criar backup');
                    },
                    complete: function() {
                        $btn.prop('disabled', false);
                        $spinner.removeClass('is-active');
                    }
                });
            });
            
            // Download backup
            $('.download-backup').on('click', function() {
                const file = $(this).data('file');
                window.location.href = ajaxurl + '?action=car_drive_download_backup&file=' + encodeURIComponent(file) + '&nonce=<?php echo wp_create_nonce("car_drive_backup_nonce"); ?>';
            });
            
            // Restore backup
            $('.restore-backup').on('click', function() {
                const file = $(this).data('file');
                
                if (!confirm('Tem certeza que deseja restaurar este backup? Esta ação não pode ser desfeita.')) {
                    return;
                }
                
                const $btn = $(this);
                $btn.prop('disabled', true).text('Restaurando...');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'car_drive_restore_backup',
                        nonce: '<?php echo wp_create_nonce("car_drive_backup_nonce"); ?>',
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Backup restaurado com sucesso!');
                            location.reload();
                        } else {
                            alert('Erro ao restaurar backup: ' + response.data);
                        }
                    },
                    error: function() {
                        alert('Erro de conexão ao restaurar backup');
                    },
                    complete: function() {
                        $btn.prop('disabled', false).text('Restaurar');
                    }
                });
            });
            
            // Delete backup
            $('.delete-backup').on('click', function() {
                const file = $(this).data('file');
                
                if (!confirm('Tem certeza que deseja excluir este backup?')) {
                    return;
                }
                
                const $btn = $(this);
                $btn.prop('disabled', true);
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'car_drive_delete_backup',
                        nonce: '<?php echo wp_create_nonce("car_drive_backup_nonce"); ?>',
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            $btn.closest('.backup-item').fadeOut();
                        } else {
                            alert('Erro ao excluir backup: ' + response.data);
                        }
                    },
                    error: function() {
                        alert('Erro de conexão ao excluir backup');
                    },
                    complete: function() {
                        $btn.prop('disabled', false);
                    }
                });
            });
        });
        </script>
        <?php
    }
    
    /**
     * Create backup via AJAX
     */
    public static function ajax_create_backup()
    {
        check_ajax_referer('car_drive_backup_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permissão negada');
        }
        
        $backup_type = sanitize_text_field($_POST['backup_type'] ?? 'full');
        $include_logs = !empty($_POST['include_logs']);
        $compress = !empty($_POST['compress']);
        
        try {
            $result = self::create_backup($backup_type, $include_logs, $compress);
            
            if ($result['success']) {
                wp_send_json_success($result);
            } else {
                wp_send_json_error($result['message']);
            }
        } catch (Exception $e) {
            CarDriveErrorHandler::critical('Backup creation failed', array(
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ));
            
            wp_send_json_error('Erro interno: ' . $e->getMessage());
        }
    }
    
    /**
     * Create backup
     */
    public static function create_backup($type = 'full', $include_logs = true, $compress = true, $auto = false)
    {
        global $wpdb;
        
        CarDriveErrorHandler::info('Starting backup creation', array(
            'type' => $type,
            'include_logs' => $include_logs,
            'compress' => $compress,
            'auto' => $auto
        ));
        
        $timestamp = date('Y-m-d_H-i-s');
        $filename = "car_drive_backup_{$type}_{$timestamp}";
        $filepath = self::$backup_dir . $filename . '.sql';
        
        // Start backup content
        $backup_content = "-- Car Drive Management System Backup\n";
        $backup_content .= "-- Created: " . date('Y-m-d H:i:s') . "\n";
        $backup_content .= "-- Type: {$type}\n";
        $backup_content .= "-- Version: " . CAR_DRIVE_VERSION . "\n\n";
        
        $backup_content .= "SET FOREIGN_KEY_CHECKS = 0;\n";
        $backup_content .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
        $backup_content .= "SET AUTOCOMMIT = 0;\n";
        $backup_content .= "START TRANSACTION;\n\n";
        
        try {
            // Get tables to backup
            $tables = self::$backup_tables;
            
            // Filter out logs if not included
            if (!$include_logs) {
                $tables = array_filter($tables, function($table) {
                    return !in_array($table, ['car_drive_error_log']);
                });
            }
            
            foreach ($tables as $table) {
                $table_name = $wpdb->prefix . $table;
                
                // Check if table exists
                $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;
                
                if (!$table_exists) {
                    continue;
                }
                
                $backup_content .= "-- Table structure for `{$table_name}`\n";
                
                if (in_array($type, ['full', 'structure'])) {
                    // Get table structure
                    $create_table = $wpdb->get_row("SHOW CREATE TABLE `{$table_name}`", ARRAY_N);
                    if ($create_table) {
                        $backup_content .= "DROP TABLE IF EXISTS `{$table_name}`;\n";
                        $backup_content .= $create_table[1] . ";\n\n";
                    }
                }
                
                if (in_array($type, ['full', 'data'])) {
                    // Get table data
                    $rows = $wpdb->get_results("SELECT * FROM `{$table_name}`", ARRAY_A);
                    
                    if (!empty($rows)) {
                        $backup_content .= "-- Data for table `{$table_name}`\n";
                        
                        foreach ($rows as $row) {
                            $columns = array_keys($row);
                            $values = array_map(function($value) use ($wpdb) {
                                return is_null($value) ? 'NULL' : "'" . $wpdb->_escape($value) . "'";
                            }, array_values($row));
                            
                            $backup_content .= "INSERT INTO `{$table_name}` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
                        }
                        
                        $backup_content .= "\n";
                    }
                }
            }
            
            // Add WordPress options if full backup
            if ($type === 'full') {
                $backup_content .= "-- Car Drive WordPress Options\n";
                $options = $wpdb->get_results(
                    "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'car_drive_%'",
                    ARRAY_A
                );
                
                foreach ($options as $option) {
                    $backup_content .= "INSERT INTO `{$wpdb->options}` (`option_name`, `option_value`) VALUES ('" . 
                        $wpdb->_escape($option['option_name']) . "', '" . 
                        $wpdb->_escape($option['option_value']) . "') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value);\n";
                }
                $backup_content .= "\n";
            }
            
            $backup_content .= "SET FOREIGN_KEY_CHECKS = 1;\n";
            $backup_content .= "COMMIT;\n";
            
            // Write backup file
            $result = file_put_contents($filepath, $backup_content);
            
            if ($result === false) {
                throw new Exception('Falha ao escrever arquivo de backup');
            }
            
            // Compress if requested
            if ($compress && extension_loaded('gzip')) {
                $compressed_filepath = $filepath . '.gz';
                $gz = gzopen($compressed_filepath, 'wb9');
                
                if ($gz) {
                    gzwrite($gz, $backup_content);
                    gzclose($gz);
                    
                    // Remove uncompressed file
                    unlink($filepath);
                    $filepath = $compressed_filepath;
                    $filename .= '.gz';
                }
            }
            
            // Clean old backups
            self::cleanup_old_backups();
            
            $file_size = filesize($filepath);
            
            CarDriveErrorHandler::info('Backup created successfully', array(
                'filename' => $filename,
                'size' => $file_size,
                'type' => $type
            ));
            
            // Send notification email for automatic backups
            if ($auto) {
                self::send_backup_notification($filename, $file_size, true);
            }
            
            return array(
                'success' => true,
                'filename' => $filename,
                'filepath' => $filepath,
                'size' => $file_size,
                'message' => 'Backup criado com sucesso'
            );
            
        } catch (Exception $e) {
            // Clean up partial file
            if (file_exists($filepath)) {
                unlink($filepath);
            }
            
            CarDriveErrorHandler::error('Backup creation failed', array(
                'error' => $e->getMessage(),
                'type' => $type
            ));
            
            return array(
                'success' => false,
                'message' => 'Erro ao criar backup: ' . $e->getMessage()
            );
        }
    }
    
    /**
     * Restore backup via AJAX
     */
    public static function ajax_restore_backup()
    {
        check_ajax_referer('car_drive_backup_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permissão negada');
        }
        
        $filename = sanitize_file_name($_POST['file'] ?? '');
        
        if (empty($filename)) {
            wp_send_json_error('Nome do arquivo inválido');
        }
        
        try {
            $result = self::restore_backup($filename);
            
            if ($result['success']) {
                wp_send_json_success($result);
            } else {
                wp_send_json_error($result['message']);
            }
        } catch (Exception $e) {
            CarDriveErrorHandler::critical('Backup restore failed', array(
                'error' => $e->getMessage(),
                'file' => $filename
            ));
            
            wp_send_json_error('Erro interno: ' . $e->getMessage());
        }
    }
    
    /**
     * Restore backup from file
     */
    public static function restore_backup($filename)
    {
        global $wpdb;
        
        $filepath = self::$backup_dir . $filename;
        
        if (!file_exists($filepath)) {
            return array(
                'success' => false,
                'message' => 'Arquivo de backup não encontrado'
            );
        }
        
        CarDriveErrorHandler::info('Starting backup restore', array('file' => $filename));
        
        try {
            // Create automatic backup before restore
            $pre_restore_backup = self::create_backup('full', true, true, false);
            
            if (!$pre_restore_backup['success']) {
                throw new Exception('Falha ao criar backup de segurança antes da restauração');
            }
            
            // Read backup content
            if (pathinfo($filepath, PATHINFO_EXTENSION) === 'gz') {
                $backup_content = gzfile($filepath);
                $backup_content = implode('', $backup_content);
            } else {
                $backup_content = file_get_contents($filepath);
            }
            
            if (empty($backup_content)) {
                throw new Exception('Arquivo de backup está vazio ou corrompido');
            }
            
            // Disable foreign key checks
            $wpdb->query('SET FOREIGN_KEY_CHECKS = 0');
            $wpdb->query('SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO"');
            
            // Split queries
            $queries = preg_split('/;\s*$/m', $backup_content);
            $queries = array_filter($queries, function($query) {
                $query = trim($query);
                return !empty($query) && !preg_match('/^--/', $query);
            });
            
            $executed = 0;
            $errors = array();
            
            foreach ($queries as $query) {
                $query = trim($query);
                
                if (empty($query) || strpos($query, '--') === 0) {
                    continue;
                }
                
                $result = $wpdb->query($query);
                
                if ($result === false) {
                    $errors[] = 'Query failed: ' . substr($query, 0, 100) . '... Error: ' . $wpdb->last_error;
                } else {
                    $executed++;
                }
                
                // Break if too many errors
                if (count($errors) > 10) {
                    break;
                }
            }
            
            // Re-enable foreign key checks
            $wpdb->query('SET FOREIGN_KEY_CHECKS = 1');
            
            if (!empty($errors)) {
                CarDriveErrorHandler::warning('Backup restore completed with errors', array(
                    'executed' => $executed,
                    'errors' => $errors
                ));
                
                return array(
                    'success' => false,
                    'message' => 'Restauração completada com erros. Verifique os logs para detalhes.'
                );
            }
            
            // Clear cache after restore
            CarDriveCache::clear_all();
            
            CarDriveErrorHandler::info('Backup restored successfully', array(
                'file' => $filename,
                'queries_executed' => $executed
            ));
            
            return array(
                'success' => true,
                'message' => "Backup restaurado com sucesso. {$executed} operações executadas.",
                'pre_restore_backup' => $pre_restore_backup['filename']
            );
            
        } catch (Exception $e) {
            // Re-enable foreign key checks on error
            $wpdb->query('SET FOREIGN_KEY_CHECKS = 1');
            
            CarDriveErrorHandler::error('Backup restore failed', array(
                'error' => $e->getMessage(),
                'file' => $filename
            ));
            
            return array(
                'success' => false,
                'message' => 'Erro ao restaurar backup: ' . $e->getMessage()
            );
        }
    }
    
    /**
     * Download backup file via AJAX
     */
    public static function ajax_download_backup()
    {
        check_ajax_referer('car_drive_backup_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die('Permissão negada');
        }
        
        $filename = sanitize_file_name($_GET['file'] ?? '');
        
        if (empty($filename)) {
            wp_die('Nome do arquivo inválido');
        }
        
        $filepath = self::$backup_dir . $filename;
        
        if (!file_exists($filepath)) {
            wp_die('Arquivo não encontrado');
        }
        
        // Set headers for download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        
        // Output file
        readfile($filepath);
        
        CarDriveErrorHandler::info('Backup downloaded', array('file' => $filename));
        
        exit;
    }
    
    /**
     * Delete backup via AJAX
     */
    public static function ajax_delete_backup()
    {
        check_ajax_referer('car_drive_backup_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permissão negada');
        }
        
        $filename = sanitize_file_name($_POST['file'] ?? '');
        
        if (empty($filename)) {
            wp_send_json_error('Nome do arquivo inválido');
        }
        
        $filepath = self::$backup_dir . $filename;
        
        if (!file_exists($filepath)) {
            wp_send_json_error('Arquivo não encontrado');
        }
        
        if (unlink($filepath)) {
            CarDriveErrorHandler::info('Backup deleted', array('file' => $filename));
            wp_send_json_success('Backup excluído com sucesso');
        } else {
            wp_send_json_error('Erro ao excluir arquivo');
        }
    }
    
    /**
     * List available backups
     */
    public static function list_backups()
    {
        $backups = array();
        
        if (!is_dir(self::$backup_dir)) {
            return $backups;
        }
        
        $files = glob(self::$backup_dir . 'car_drive_backup_*.{sql,gz}', GLOB_BRACE);
        
        foreach ($files as $file) {
            $filename = basename($file);
            $file_info = pathinfo($file);
            
            // Parse backup info from filename
            preg_match('/car_drive_backup_(\w+)_(\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2})/', $filename, $matches);
            
            $type = $matches[1] ?? 'unknown';
            $date_str = $matches[2] ?? '';
            
            if ($date_str) {
                $date = DateTime::createFromFormat('Y-m-d_H-i-s', $date_str);
                $formatted_date = $date ? $date->format('d/m/Y H:i:s') : $date_str;
            } else {
                $formatted_date = date('d/m/Y H:i:s', filemtime($file));
            }
            
            $backups[] = array(
                'file' => $filename,
                'name' => $filename,
                'date' => $formatted_date,
                'size' => self::format_bytes(filesize($file)),
                'type' => ucfirst($type),
                'timestamp' => filemtime($file)
            );
        }
        
        // Sort by timestamp, newest first
        usort($backups, function($a, $b) {
            return $b['timestamp'] - $a['timestamp'];
        });
        
        return $backups;
    }
    
    /**
     * Get backup information
     */
    public static function get_backup_info()
    {
        global $wpdb;
        
        $total_records = 0;
        $estimated_size = 0;
        $last_update = null;
        
        foreach (self::$backup_tables as $table) {
            $table_name = $wpdb->prefix . $table;
            
            // Check if table exists
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;
            
            if ($table_exists) {
                $count = $wpdb->get_var("SELECT COUNT(*) FROM `{$table_name}`");
                $total_records += intval($count);
                
                // Estimate size (rough calculation)
                $table_size = $wpdb->get_var("
                    SELECT ROUND(((data_length + index_length) / 1024 / 1024), 2)
                    FROM information_schema.TABLES
                    WHERE table_schema = DATABASE()
                    AND table_name = '{$table_name}'
                ");
                
                if ($table_size) {
                    $estimated_size += floatval($table_size) * 1024 * 1024; // Convert MB to bytes
                }
                
                // Get last update time
                $update_time = $wpdb->get_var("
                    SELECT update_time
                    FROM information_schema.tables
                    WHERE table_schema = DATABASE()
                    AND table_name = '{$table_name}'
                ");
                
                if ($update_time && (!$last_update || $update_time > $last_update)) {
                    $last_update = $update_time;
                }
            }
        }
        
        return array(
            'total_records' => $total_records,
            'estimated_size' => $estimated_size,
            'last_update' => $last_update ? date('d/m/Y H:i:s', strtotime($last_update)) : 'N/A'
        );
    }
    
    /**
     * Create automatic backup
     */
    public static function create_automatic_backup()
    {
        CarDriveErrorHandler::info('Starting automatic backup');
        
        $result = self::create_backup('full', false, true, true);
        
        if ($result['success']) {
            CarDriveErrorHandler::info('Automatic backup completed successfully');
        } else {
            CarDriveErrorHandler::error('Automatic backup failed', array('error' => $result['message']));
        }
    }
    
    /**
     * Clean up old backups
     */
    private static function cleanup_old_backups()
    {
        $backups = self::list_backups();
        
        if (count($backups) > self::$max_backups) {
            $backups_to_remove = array_slice($backups, self::$max_backups);
            
            foreach ($backups_to_remove as $backup) {
                $filepath = self::$backup_dir . $backup['file'];
                if (file_exists($filepath)) {
                    unlink($filepath);
                    CarDriveErrorHandler::debug('Old backup removed', array('file' => $backup['file']));
                }
            }
        }
    }
    
    /**
     * Send backup notification email
     */
    private static function send_backup_notification($filename, $size, $success)
    {
        $notification_email = get_option('car_drive_backup_notification_email', get_option('admin_email'));
        
        if (!$notification_email) {
            return;
        }
        
        $site_name = get_bloginfo('name');
        $subject = "[$site_name] Car Drive - " . ($success ? 'Backup Criado' : 'Falha no Backup');
        
        if ($success) {
            $message = "Backup automático criado com sucesso!\n\n";
            $message .= "Arquivo: {$filename}\n";
            $message .= "Tamanho: " . self::format_bytes($size) . "\n";
            $message .= "Data: " . date('d/m/Y H:i:s') . "\n\n";
            $message .= "Este é um e-mail automático do sistema Car Drive.";
        } else {
            $message = "Falha ao criar backup automático!\n\n";
            $message .= "Verifique os logs do sistema para mais detalhes.\n";
            $message .= "Data: " . date('d/m/Y H:i:s') . "\n\n";
            $message .= "Este é um e-mail automático do sistema Car Drive.";
        }
        
        wp_mail($notification_email, $subject, $message);
    }
    
    /**
     * Format bytes to human readable size
     */
    private static function format_bytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

// Initialize backup system
add_action('plugins_loaded', array('CarDriveBackup', 'init'));
