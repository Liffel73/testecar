<?php
/**
 * Car Drive Management System - Installation and Migration Handler
 * Handles plugin installation, updates, and data migration
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveInstaller
{
    private static $current_version = CAR_DRIVE_VERSION;
    private static $db_version = CAR_DRIVE_DB_VERSION;
    private static $migration_steps = array();
    
    /**
     * Main installation routine
     */
    public static function install()
    {
        try {
            CarDriveErrorHandler::info('Starting Car Drive installation', array(
                'version' => self::$current_version,
                'wp_version' => get_bloginfo('version'),
                'php_version' => PHP_VERSION
            ));
            
            // Check system requirements
            self::check_system_requirements();
            
            // Create database tables
            self::create_database_tables();
            
            // Insert default data
            self::insert_default_data();
            
            // Create default roles and capabilities
            self::create_roles_and_capabilities();
            
            // Create necessary directories
            self::create_directories();
            
            // Set default options
            self::set_default_options();
            
            // Schedule cron jobs
            self::schedule_cron_jobs();
            
            // Set installation flag
            update_option('car_drive_installed', true);
            update_option('car_drive_installation_date', current_time('mysql'));
            update_option('car_drive_db_version', self::$db_version);
            
            // Run post-installation hooks
            do_action('car_drive_after_install');
            
            CarDriveErrorHandler::info('Car Drive installation completed successfully');
            
            return array(
                'success' => true,
                'message' => 'Car Drive Management System instalado com sucesso!'
            );
            
        } catch (Exception $e) {
            CarDriveErrorHandler::critical('Installation failed', array(
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ));
            
            // Cleanup on failure
            self::cleanup_failed_installation();
            
            return array(
                'success' => false,
                'message' => 'Falha na instalação: ' . $e->getMessage()
            );
        }
    }
    
    /**
     * Check system requirements
     */
    public static function check_system_requirements()
    {
        $requirements = array();
        
        // PHP Version
        if (version_compare(PHP_VERSION, CAR_DRIVE_MIN_PHP_VERSION, '<')) {
            $requirements[] = sprintf(
                'PHP %s ou superior necessário. Versão atual: %s',
                CAR_DRIVE_MIN_PHP_VERSION,
                PHP_VERSION
            );
        }
        
        // WordPress Version
        if (version_compare(get_bloginfo('version'), CAR_DRIVE_MIN_WP_VERSION, '<')) {
            $requirements[] = sprintf(
                'WordPress %s ou superior necessário. Versão atual: %s',
                CAR_DRIVE_MIN_WP_VERSION,
                get_bloginfo('version')
            );
        }
        
        // MySQL Version
        global $wpdb;
        $mysql_version = $wpdb->get_var('SELECT VERSION()');
        if (version_compare($mysql_version, '5.7.0', '<')) {
            $requirements[] = sprintf(
                'MySQL 5.7 ou superior necessário. Versão atual: %s',
                $mysql_version
            );
        }
        
        // PHP Extensions
        $required_extensions = array('mysqli', 'json', 'curl', 'openssl');
        foreach ($required_extensions as $extension) {
            if (!extension_loaded($extension)) {
                $requirements[] = "Extensão PHP necessária: {$extension}";
            }
        }
        
        // Memory Limit
        $memory_limit = ini_get('memory_limit');
        $memory_limit_bytes = self::convert_to_bytes($memory_limit);
        if ($memory_limit_bytes < 134217728) { // 128MB
            $requirements[] = sprintf(
                'Memória PHP mínima: 128M. Atual: %s',
                $memory_limit
            );
        }
        
        // File Permissions
        $upload_dir = wp_upload_dir();
        if (!is_writable($upload_dir['basedir'])) {
            $requirements[] = 'Diretório de upload não é gravável';
        }
        
        if (!empty($requirements)) {
            throw new Exception('Requisitos do sistema não atendidos: ' . implode(', ', $requirements));
        }
        
        CarDriveErrorHandler::info('System requirements check passed');
    }
    
    /**
     * Create database tables
     */
    public static function create_database_tables()
    {
        CarDriveErrorHandler::info('Creating database tables');
        
        $database = new CarDriveDatabase();
        $result = $database->create_tables();
        
        if (!$result) {
            throw new Exception('Falha ao criar tabelas do banco de dados');
        }
        
        // Create additional indexes for performance
        self::create_performance_indexes();
        
        CarDriveErrorHandler::info('Database tables created successfully');
    }
    
    /**
     * Create performance indexes
     */
    private static function create_performance_indexes()
    {
        global $wpdb;
        
        $indexes = array(
            // Empresas
            $wpdb->prefix . 'car_drive_empresas' => array(
                'idx_cnpj' => 'cnpj',
                'idx_ativo_created' => 'ativo, created_at',
                'idx_cidade_estado' => 'cidade, estado'
            ),
            
            // Motoristas
            $wpdb->prefix . 'car_drive_motoristas' => array(
                'idx_cpf' => 'cpf',
                'idx_empresa_ativo' => 'empresa_id, ativo',
                'idx_cnh_vencimento' => 'cnh_vencimento'
            ),
            
            // Veículos
            $wpdb->prefix . 'car_drive_veiculos' => array(
                'idx_placa' => 'placa',
                'idx_empresa_status' => 'empresa_id, status',
                'idx_marca_modelo' => 'marca, modelo'
            ),
            
            // Rotas
            $wpdb->prefix . 'car_drive_rotas' => array(
                'idx_motorista_data' => 'motorista_id, data_saida',
                'idx_veiculo_status' => 'veiculo_id, status',
                'idx_empresa_data' => 'empresa_id, data_saida',
                'idx_status_data' => 'status, data_saida'
            ),
            
            // Orçamentos
            $wpdb->prefix . 'car_drive_orcamentos' => array(
                'idx_empresa_data' => 'empresa_id, data_servico',
                'idx_status_valor' => 'status, valor_total',
                'idx_data_status' => 'data_servico, status'
            )
        );
        
        foreach ($indexes as $table => $table_indexes) {
            foreach ($table_indexes as $index_name => $columns) {
                // Check if index exists
                $existing = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
                     WHERE table_schema = DATABASE() 
                     AND table_name = %s 
                     AND index_name = %s",
                    $table,
                    $index_name
                ));
                
                if (!$existing) {
                    $wpdb->query("ALTER TABLE {$table} ADD INDEX {$index_name} ({$columns})");
                    CarDriveErrorHandler::debug("Created index {$index_name} on {$table}");
                }
            }
        }
    }
    
    /**
     * Insert default data
     */
    public static function insert_default_data()
    {
        CarDriveErrorHandler::info('Inserting default data');
        
        global $wpdb;
        
        // Insert default user profile for admin
        $admin_user = get_user_by('email', get_option('admin_email'));
        if ($admin_user) {
            $wpdb->insert(
                $wpdb->prefix . 'car_drive_user_profiles',
                array(
                    'user_id' => $admin_user->ID,
                    'role' => 'admin',
                    'permissions' => json_encode(array('full_access')),
                    'created_at' => current_time('mysql')
                )
            );
        }
        
        // Insert sample empresa if in development mode
        if (defined('WP_DEBUG') && WP_DEBUG) {
            $sample_empresa = $wpdb->get_var(
                "SELECT id FROM {$wpdb->prefix}car_drive_empresas WHERE cnpj = '00.000.000/0001-00'"
            );
            
            if (!$sample_empresa) {
                $wpdb->insert(
                    $wpdb->prefix . 'car_drive_empresas',
                    array(
                        'razao_social' => 'Empresa Demonstração Ltda',
                        'nome_fantasia' => 'Demo Car Drive',
                        'cnpj' => '00.000.000/0001-00',
                        'telefone' => '(11) 99999-9999',
                        'email' => 'demo@cardrive.com',
                        'endereco' => 'Rua da Demonstração',
                        'numero' => '123',
                        'bairro' => 'Centro',
                        'cidade' => 'São Paulo',
                        'estado' => 'SP',
                        'cep' => '01000-000',
                        'ativo' => 1,
                        'created_at' => current_time('mysql')
                    )
                );
                
                CarDriveErrorHandler::debug('Sample empresa created for development');
            }
        }
        
        CarDriveErrorHandler::info('Default data inserted successfully');
    }
    
    /**
     * Create roles and capabilities
     */
    public static function create_roles_and_capabilities()
    {
        CarDriveErrorHandler::info('Creating roles and capabilities');
        
        // Remove existing roles to recreate them
        $roles_to_remove = array('car_drive_manager', 'car_drive_employee', 'car_drive_driver');
        foreach ($roles_to_remove as $role) {
            remove_role($role);
        }
        
        // Car Drive Manager - Full access
        add_role('car_drive_manager', 'Car Drive Manager', array(
            'read' => true,
            'car_drive_full_access' => true,
            'car_drive_manage_empresas' => true,
            'car_drive_manage_motoristas' => true,
            'car_drive_manage_veiculos' => true,
            'car_drive_manage_rotas' => true,
            'car_drive_manage_orcamentos' => true,
            'car_drive_view_reports' => true,
            'car_drive_manage_settings' => true
        ));
        
        // Car Drive Employee - Limited access
        add_role('car_drive_employee', 'Car Drive Employee', array(
            'read' => true,
            'car_drive_limited_access' => true,
            'car_drive_view_empresas' => true,
            'car_drive_manage_motoristas' => true,
            'car_drive_manage_veiculos' => true,
            'car_drive_manage_rotas' => true,
            'car_drive_create_orcamentos' => true,
            'car_drive_view_reports' => true
        ));
        
        // Car Drive Driver - Very limited access
        add_role('car_drive_driver', 'Car Drive Driver', array(
            'read' => true,
            'car_drive_driver_access' => true,
            'car_drive_view_own_rotas' => true,
            'car_drive_update_rota_status' => true,
            'car_drive_view_own_profile' => true
        ));
        
        // Add capabilities to admin
        $admin_role = get_role('administrator');
        if ($admin_role) {
            $admin_capabilities = array(
                'car_drive_full_access',
                'car_drive_manage_empresas',
                'car_drive_manage_motoristas',
                'car_drive_manage_veiculos',
                'car_drive_manage_rotas',
                'car_drive_manage_orcamentos',
                'car_drive_view_reports',
                'car_drive_manage_settings',
                'car_drive_manage_users',
                'car_drive_manage_backup'
            );
            
            foreach ($admin_capabilities as $cap) {
                $admin_role->add_cap($cap);
            }
        }
        
        CarDriveErrorHandler::info('Roles and capabilities created successfully');
    }
    
    /**
     * Create necessary directories
     */
    public static function create_directories()
    {
        CarDriveErrorHandler::info('Creating necessary directories');
        
        $directories = array(
            CAR_DRIVE_PLUGIN_PATH . 'logs/',
            CAR_DRIVE_PLUGIN_PATH . 'backups/',
            CAR_DRIVE_PLUGIN_PATH . 'uploads/',
            CAR_DRIVE_PLUGIN_PATH . 'cache/',
            CAR_DRIVE_PLUGIN_PATH . 'temp/'
        );
        
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                wp_mkdir_p($dir);
                
                // Create security files
                file_put_contents($dir . '.htaccess', "deny from all\n");
                file_put_contents($dir . 'index.php', "<?php\n// Silence is golden\n");
            }
        }
        
        CarDriveErrorHandler::info('Directories created successfully');
    }
    
    /**
     * Set default options
     */
    public static function set_default_options()
    {
        CarDriveErrorHandler::info('Setting default options');
        
        $default_options = array(
            'car_drive_version' => self::$current_version,
            'car_drive_db_version' => self::$db_version,
            'car_drive_settings' => array(
                'company_name' => get_bloginfo('name'),
                'company_email' => get_option('admin_email'),
                'currency' => 'BRL',
                'date_format' => 'd/m/Y',
                'time_format' => 'H:i',
                'timezone' => get_option('timezone_string'),
                'maps_provider' => 'google',
                'cache_enabled' => true,
                'backup_frequency' => 'daily',
                'max_backups' => 10,
                'notification_email' => get_option('admin_email'),
                'security_level' => 'medium',
                'debug_mode' => defined('WP_DEBUG') && WP_DEBUG
            ),
            'car_drive_first_run' => true,
            'car_drive_setup_completed' => false,
            'car_drive_maintenance_mode' => false
        );
        
        foreach ($default_options as $option_name => $option_value) {
            if (!get_option($option_name)) {
                add_option($option_name, $option_value);
            }
        }
        
        CarDriveErrorHandler::info('Default options set successfully');
    }
    
    /**
     * Schedule cron jobs
     */
    public static function schedule_cron_jobs()
    {
        CarDriveErrorHandler::info('Scheduling cron jobs');
        
        // Daily cleanup
        if (!wp_next_scheduled('car_drive_daily_cleanup')) {
            wp_schedule_event(time(), 'daily', 'car_drive_daily_cleanup');
        }
        
        // Auto backup
        if (!wp_next_scheduled('car_drive_auto_backup')) {
            wp_schedule_event(time(), 'daily', 'car_drive_auto_backup');
        }
        
        // Cache cleanup
        if (!wp_next_scheduled('car_drive_clear_expired_cache')) {
            wp_schedule_event(time(), 'hourly', 'car_drive_clear_expired_cache');
        }
        
        // Log cleanup
        if (!wp_next_scheduled('car_drive_log_cleanup')) {
            wp_schedule_event(time(), 'weekly', 'car_drive_log_cleanup');
        }
        
        // Performance check
        if (!wp_next_scheduled('car_drive_performance_check')) {
            wp_schedule_event(time(), 'twicedaily', 'car_drive_performance_check');
        }
        
        CarDriveErrorHandler::info('Cron jobs scheduled successfully');
    }
    
    /**
     * Handle plugin updates
     */
    public static function update()
    {
        $current_version = get_option('car_drive_version', '1.0.0');
        $current_db_version = get_option('car_drive_db_version', '1.0');
        
        CarDriveErrorHandler::info('Starting plugin update', array(
            'from_version' => $current_version,
            'to_version' => self::$current_version,
            'from_db_version' => $current_db_version,
            'to_db_version' => self::$db_version
        ));
        
        try {
            // Check if update is needed
            if (version_compare($current_version, self::$current_version, '>=')) {
                CarDriveErrorHandler::info('No update needed');
                return array('success' => true, 'message' => 'Plugin já está atualizado');
            }
            
            // Create backup before update
            if (class_exists('CarDriveBackup')) {
                $backup_result = CarDriveBackup::create_backup('full', true, true, false);
                if ($backup_result['success']) {
                    CarDriveErrorHandler::info('Pre-update backup created', array(
                        'backup_file' => $backup_result['filename']
                    ));
                }
            }
            
            // Run migrations
            self::run_migrations($current_version, $current_db_version);
            
            // Update database tables if needed
            if (version_compare($current_db_version, self::$db_version, '<')) {
                self::update_database_tables();
            }
            
            // Update options
            update_option('car_drive_version', self::$current_version);
            update_option('car_drive_db_version', self::$db_version);
            update_option('car_drive_last_update', current_time('mysql'));
            
            // Clear all caches
            if (class_exists('CarDriveCache')) {
                CarDriveCache::clear_all();
            }
            
            // Run post-update hooks
            do_action('car_drive_after_update', $current_version, self::$current_version);
            
            CarDriveErrorHandler::info('Plugin update completed successfully');
            
            return array(
                'success' => true,
                'message' => 'Plugin atualizado com sucesso!',
                'from_version' => $current_version,
                'to_version' => self::$current_version
            );
            
        } catch (Exception $e) {
            CarDriveErrorHandler::critical('Plugin update failed', array(
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ));
            
            return array(
                'success' => false,
                'message' => 'Falha na atualização: ' . $e->getMessage()
            );
        }
    }
    
    /**
     * Run migrations
     */
    private static function run_migrations($from_version, $from_db_version)
    {
        CarDriveErrorHandler::info('Running migrations', array(
            'from_version' => $from_version,
            'from_db_version' => $from_db_version
        ));
        
        // Define migration steps
        $migrations = array(
            '1.0.0' => array('migrate_to_1_0_0'),
            '1.5.0' => array('migrate_to_1_5_0'),
            '2.0.0' => array('migrate_to_2_0_0')
        );
        
        foreach ($migrations as $version => $steps) {
            if (version_compare($from_version, $version, '<') && 
                version_compare(self::$current_version, $version, '>=')) {
                
                CarDriveErrorHandler::info("Running migration to version {$version}");
                
                foreach ($steps as $step) {
                    if (method_exists(__CLASS__, $step)) {
                        self::$step();
                        CarDriveErrorHandler::debug("Migration step completed: {$step}");
                    }
                }
            }
        }
        
        CarDriveErrorHandler::info('Migrations completed successfully');
    }
    
    /**
     * Migration to version 2.0.0
     */
    private static function migrate_to_2_0_0()
    {
        global $wpdb;
        
        CarDriveErrorHandler::info('Starting migration to version 2.0.0');
        
        // Add new columns to existing tables
        $table_updates = array(
            'car_drive_empresas' => array(
                'ADD COLUMN latitude DECIMAL(10,8) NULL AFTER cep',
                'ADD COLUMN longitude DECIMAL(11,8) NULL AFTER latitude',
                'ADD COLUMN logo_url VARCHAR(255) NULL AFTER longitude'
            ),
            'car_drive_motoristas' => array(
                'ADD COLUMN cnh_categoria VARCHAR(10) NULL AFTER cnh',
                'ADD COLUMN cnh_vencimento DATE NULL AFTER cnh_categoria',
                'ADD COLUMN foto_url VARCHAR(255) NULL AFTER telefone'
            ),
            'car_drive_veiculos' => array(
                'ADD COLUMN cor VARCHAR(50) NULL AFTER modelo',
                'ADD COLUMN combustivel VARCHAR(20) NULL AFTER cor',
                'ADD COLUMN capacidade_passageiros INT NULL AFTER combustivel'
            )
        );
        
        foreach ($table_updates as $table => $columns) {
            $table_name = $wpdb->prefix . $table;
            
            foreach ($columns as $column_sql) {
                // Check if column already exists
                $column_name = self::extract_column_name($column_sql);
                $column_exists = $wpdb->get_var($wpdb->prepare(
                    "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
                     WHERE TABLE_SCHEMA = DATABASE() 
                     AND TABLE_NAME = %s 
                     AND COLUMN_NAME = %s",
                    $table_name,
                    $column_name
                ));
                
                if (!$column_exists) {
                    $wpdb->query("ALTER TABLE {$table_name} {$column_sql}");
                    CarDriveErrorHandler::debug("Added column {$column_name} to {$table_name}");
                }
            }
        }
        
        // Migrate user roles
        self::migrate_user_roles_2_0_0();
        
        // Update settings format
        self::migrate_settings_2_0_0();
        
        CarDriveErrorHandler::info('Migration to version 2.0.0 completed');
    }
    
    /**
     * Migrate user roles for version 2.0.0
     */
    private static function migrate_user_roles_2_0_0()
    {
        // Get users with old capabilities
        $users = get_users(array(
            'meta_query' => array(
                array(
                    'key' => 'car_drive_role',
                    'compare' => 'EXISTS'
                )
            )
        ));
        
        foreach ($users as $user) {
            $old_role = get_user_meta($user->ID, 'car_drive_role', true);
            
            // Map old roles to new roles
            $role_mapping = array(
                'manager' => 'car_drive_manager',
                'employee' => 'car_drive_employee',
                'driver' => 'car_drive_driver'
            );
            
            if (isset($role_mapping[$old_role])) {
                $user->add_role($role_mapping[$old_role]);
                delete_user_meta($user->ID, 'car_drive_role');
            }
        }
    }
    
    /**
     * Migrate settings for version 2.0.0
     */
    private static function migrate_settings_2_0_0()
    {
        $old_settings = get_option('car_drive_options', array());
        
        if (!empty($old_settings)) {
            $new_settings = array(
                'company_name' => $old_settings['company_name'] ?? get_bloginfo('name'),
                'company_email' => $old_settings['company_email'] ?? get_option('admin_email'),
                'currency' => $old_settings['currency'] ?? 'BRL',
                'maps_api_key' => $old_settings['google_maps_key'] ?? '',
                'cache_enabled' => $old_settings['enable_cache'] ?? true
            );
            
            update_option('car_drive_settings', $new_settings);
            delete_option('car_drive_options');
        }
    }
    
    /**
     * Update database tables
     */
    private static function update_database_tables()
    {
        CarDriveErrorHandler::info('Updating database tables');
        
        $database = new CarDriveDatabase();
        $database->create_tables(); // This will update existing tables
        
        CarDriveErrorHandler::info('Database tables updated successfully');
    }
    
    /**
     * Cleanup failed installation
     */
    private static function cleanup_failed_installation()
    {
        CarDriveErrorHandler::warning('Cleaning up failed installation');
        
        // Remove created options
        $options_to_remove = array(
            'car_drive_version',
            'car_drive_db_version',
            'car_drive_settings',
            'car_drive_installed'
        );
        
        foreach ($options_to_remove as $option) {
            delete_option($option);
        }
        
        // Remove created roles
        $roles_to_remove = array('car_drive_manager', 'car_drive_employee', 'car_drive_driver');
        foreach ($roles_to_remove as $role) {
            remove_role($role);
        }
        
        // Clear scheduled events
        wp_clear_scheduled_hook('car_drive_daily_cleanup');
        wp_clear_scheduled_hook('car_drive_auto_backup');
        wp_clear_scheduled_hook('car_drive_clear_expired_cache');
        
        CarDriveErrorHandler::info('Cleanup completed');
    }
    
    /**
     * Uninstall plugin
     */
    public static function uninstall()
    {
        CarDriveErrorHandler::info('Starting plugin uninstall');
        
        // Check if user wants to remove data
        $remove_data = get_option('car_drive_remove_data_on_uninstall', false);
        
        if ($remove_data) {
            // Remove database tables
            self::remove_database_tables();
            
            // Remove uploaded files
            self::remove_uploaded_files();
        }
        
        // Remove options
        self::remove_options();
        
        // Remove roles and capabilities
        self::remove_roles_and_capabilities();
        
        // Clear scheduled events
        self::clear_scheduled_events();
        
        CarDriveErrorHandler::info('Plugin uninstall completed');
    }
    
    /**
     * Remove database tables
     */
    private static function remove_database_tables()
    {
        global $wpdb;
        
        $tables = array(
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
        );
        
        foreach ($tables as $table) {
            $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}{$table}");
        }
    }
    
    /**
     * Remove uploaded files
     */
    private static function remove_uploaded_files()
    {
        $directories = array(
            CAR_DRIVE_PLUGIN_PATH . 'logs/',
            CAR_DRIVE_PLUGIN_PATH . 'backups/',
            CAR_DRIVE_PLUGIN_PATH . 'uploads/',
            CAR_DRIVE_PLUGIN_PATH . 'cache/',
            CAR_DRIVE_PLUGIN_PATH . 'temp/'
        );
        
        foreach ($directories as $dir) {
            if (is_dir($dir)) {
                self::recursive_rmdir($dir);
            }
        }
    }
    
    /**
     * Remove options
     */
    private static function remove_options()
    {
        global $wpdb;
        
        // Remove all Car Drive options
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'car_drive_%'");
    }
    
    /**
     * Remove roles and capabilities
     */
    private static function remove_roles_and_capabilities()
    {
        // Remove roles
        remove_role('car_drive_manager');
        remove_role('car_drive_employee');
        remove_role('car_drive_driver');
        
        // Remove capabilities from admin
        $admin_role = get_role('administrator');
        if ($admin_role) {
            $capabilities = array(
                'car_drive_full_access',
                'car_drive_manage_empresas',
                'car_drive_manage_motoristas',
                'car_drive_manage_veiculos',
                'car_drive_manage_rotas',
                'car_drive_manage_orcamentos',
                'car_drive_view_reports',
                'car_drive_manage_settings',
                'car_drive_manage_users',
                'car_drive_manage_backup'
            );
            
            foreach ($capabilities as $cap) {
                $admin_role->remove_cap($cap);
            }
        }
    }
    
    /**
     * Clear scheduled events
     */
    private static function clear_scheduled_events()
    {
        $events = array(
            'car_drive_daily_cleanup',
            'car_drive_auto_backup',
            'car_drive_clear_expired_cache',
            'car_drive_log_cleanup',
            'car_drive_performance_check'
        );
        
        foreach ($events as $event) {
            wp_clear_scheduled_hook($event);
        }
    }
    
    /**
     * Utility functions
     */
    private static function convert_to_bytes($val)
    {
        $val = trim($val);
        $last = strtolower($val[strlen($val) - 1]);
        $val = intval($val);
        
        switch ($last) {
            case 'g':
                $val *= 1024;
            case 'm':
                $val *= 1024;
            case 'k':
                $val *= 1024;
        }
        
        return $val;
    }
    
    private static function extract_column_name($sql)
    {
        preg_match('/ADD COLUMN (\w+)/', $sql, $matches);
        return $matches[1] ?? '';
    }
    
    private static function recursive_rmdir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (is_dir($dir . "/" . $object)) {
                        self::recursive_rmdir($dir . "/" . $object);
                    } else {
                        unlink($dir . "/" . $object);
                    }
                }
            }
            rmdir($dir);
        }
    }
    
    /**
     * Get installation status
     */
    public static function get_installation_status()
    {
        return array(
            'installed' => get_option('car_drive_installed', false),
            'version' => get_option('car_drive_version', '0.0.0'),
            'db_version' => get_option('car_drive_db_version', '0.0'),
            'installation_date' => get_option('car_drive_installation_date'),
            'setup_completed' => get_option('car_drive_setup_completed', false),
            'first_run' => get_option('car_drive_first_run', true)
        );
    }
    
    /**
     * Setup wizard for first-time users
     */
    public static function run_setup_wizard()
    {
        // This will be called from admin interface
        update_option('car_drive_setup_completed', true);
        update_option('car_drive_first_run', false);
        
        return array(
            'success' => true,
            'message' => 'Configuração inicial concluída com sucesso!'
        );
    }
}

// Installation hooks
register_activation_hook(__FILE__, array('CarDriveInstaller', 'install'));
register_deactivation_hook(__FILE__, array('CarDriveInstaller', 'uninstall'));

// Update hook
add_action('plugins_loaded', function() {
    if (is_admin()) {
        $current_version = get_option('car_drive_version', '0.0.0');
        if (version_compare($current_version, CAR_DRIVE_VERSION, '<')) {
            CarDriveInstaller::update();
        }
    }
});
