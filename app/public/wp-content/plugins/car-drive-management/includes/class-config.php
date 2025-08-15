<?php
/**
 * Car Drive Management System - Configuration and Constants
 * Central configuration file for the plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveConfig
{
    private static $config = null;
    private static $defaults = array();
    
    /**
     * Initialize configuration
     */
    public static function init()
    {
        self::load_defaults();
        self::load_user_config();
        self::validate_config();
        
        // Define additional constants
        self::define_constants();
        
        CarDriveErrorHandler::debug('Configuration initialized');
    }
    
    /**
     * Load default configuration
     */
    private static function load_defaults()
    {
        self::$defaults = array(
            // General Settings
            'general' => array(
                'company_name' => get_bloginfo('name'),
                'company_email' => get_option('admin_email'),
                'company_phone' => '',
                'company_address' => '',
                'currency' => 'BRL',
                'currency_symbol' => 'R$',
                'date_format' => 'd/m/Y',
                'time_format' => 'H:i',
                'timezone' => get_option('timezone_string') ?: 'America/Sao_Paulo',
                'language' => 'pt_BR',
                'items_per_page' => 20
            ),
            
            // Security Settings
            'security' => array(
                'enable_2fa' => false,
                'session_timeout' => 3600, // 1 hour
                'max_login_attempts' => 5,
                'lockout_duration' => 900, // 15 minutes
                'require_strong_passwords' => true,
                'enable_activity_log' => true,
                'enable_ip_whitelist' => false,
                'allowed_ips' => array(),
                'enable_captcha' => false,
                'captcha_provider' => 'recaptcha',
                'force_ssl' => false
            ),
            
            // Performance Settings
            'performance' => array(
                'enable_cache' => true,
                'cache_duration' => 3600,
                'enable_minification' => true,
                'enable_gzip' => true,
                'lazy_load_images' => true,
                'optimize_database' => true,
                'cleanup_logs_days' => 30,
                'max_log_entries' => 10000,
                'enable_query_cache' => true,
                'cache_provider' => 'transient' // transient, redis, memcached
            ),
            
            // Maps Integration
            'maps' => array(
                'provider' => 'google', // google, osm, mapbox
                'google_api_key' => '',
                'mapbox_token' => '',
                'default_zoom' => 12,
                'default_center' => array(
                    'lat' => -23.5505,
                    'lng' => -46.6333 // São Paulo
                ),
                'enable_geolocation' => true,
                'enable_route_optimization' => true,
                'enable_live_tracking' => false,
                'tracking_interval' => 30 // seconds
            ),
            
            // Email Settings
            'email' => array(
                'provider' => 'wp_mail', // wp_mail, smtp
                'smtp_host' => '',
                'smtp_port' => 587,
                'smtp_username' => '',
                'smtp_password' => '',
                'smtp_secure' => 'tls', // tls, ssl
                'from_email' => get_option('admin_email'),
                'from_name' => get_bloginfo('name'),
                'enable_notifications' => true,
                'notification_types' => array(
                    'new_booking' => true,
                    'route_completed' => true,
                    'payment_received' => true,
                    'maintenance_due' => true,
                    'system_errors' => true
                )
            ),
            
            // Backup Settings
            'backup' => array(
                'enable_auto_backup' => true,
                'backup_frequency' => 'daily', // daily, weekly, monthly
                'backup_time' => '02:00',
                'max_backups' => 10,
                'backup_compression' => true,
                'backup_location' => 'local', // local, cloud
                'include_uploads' => false,
                'include_logs' => false,
                'notification_email' => get_option('admin_email')
            ),
            
            // API Settings
            'api' => array(
                'enable_api' => false,
                'api_version' => 'v1',
                'require_authentication' => true,
                'rate_limit' => 1000, // requests per hour
                'enable_webhooks' => false,
                'webhook_secret' => '',
                'cors_enabled' => false,
                'allowed_origins' => array()
            ),
            
            // Integration Settings
            'integrations' => array(
                'enable_woocommerce' => false,
                'enable_elementor' => false,
                'enable_wpml' => false,
                'enable_yoast' => false,
                'payment_gateways' => array(
                    'stripe' => false,
                    'paypal' => false,
                    'pagseguro' => false,
                    'mercadopago' => false
                )
            ),
            
            // Advanced Settings
            'advanced' => array(
                'debug_mode' => defined('WP_DEBUG') && WP_DEBUG,
                'log_level' => 'info', // debug, info, warning, error, critical
                'enable_profiler' => false,
                'maintenance_mode' => false,
                'custom_css' => '',
                'custom_js' => '',
                'webhook_endpoints' => array(),
                'custom_fields' => array(),
                'enable_multisite' => false
            )
        );
    }
    
    /**
     * Load user configuration
     */
    private static function load_user_config()
    {
        $user_config = get_option('car_drive_settings', array());
        
        // Merge with defaults
        self::$config = self::deep_merge(self::$defaults, $user_config);
        
        // Apply filters for customization
        self::$config = apply_filters('car_drive_config', self::$config);
    }
    
    /**
     * Validate configuration
     */
    private static function validate_config()
    {
        // Validate required fields
        $required_fields = array(
            'general.company_name',
            'general.company_email',
            'general.currency'
        );
        
        foreach ($required_fields as $field) {
            $value = self::get($field);
            if (empty($value)) {
                CarDriveErrorHandler::warning("Required configuration field missing: {$field}");
            }
        }
        
        // Validate email addresses
        $email_fields = array(
            'general.company_email',
            'email.from_email',
            'backup.notification_email'
        );
        
        foreach ($email_fields as $field) {
            $email = self::get($field);
            if (!empty($email) && !is_email($email)) {
                CarDriveErrorHandler::warning("Invalid email in configuration: {$field} = {$email}");
                self::set($field, get_option('admin_email'));
            }
        }
        
        // Validate numeric fields
        $numeric_fields = array(
            'security.session_timeout' => array('min' => 300, 'max' => 86400),
            'security.max_login_attempts' => array('min' => 3, 'max' => 20),
            'performance.cache_duration' => array('min' => 60, 'max' => 86400),
            'maps.default_zoom' => array('min' => 1, 'max' => 20),
            'backup.max_backups' => array('min' => 1, 'max' => 100)
        );
        
        foreach ($numeric_fields as $field => $limits) {
            $value = self::get($field);
            if (!is_numeric($value) || $value < $limits['min'] || $value > $limits['max']) {
                CarDriveErrorHandler::warning("Invalid numeric value in configuration: {$field} = {$value}");
                self::set($field, self::get_default($field));
            }
        }
        
        // Validate coordinates
        $lat = self::get('maps.default_center.lat');
        $lng = self::get('maps.default_center.lng');
        
        if (!is_numeric($lat) || $lat < -90 || $lat > 90) {
            self::set('maps.default_center.lat', -23.5505);
        }
        
        if (!is_numeric($lng) || $lng < -180 || $lng > 180) {
            self::set('maps.default_center.lng', -46.6333);
        }
    }
    
    /**
     * Define additional constants
     */
    private static function define_constants()
    {
        // Define based on configuration
        if (!defined('CAR_DRIVE_DEBUG')) {
            define('CAR_DRIVE_DEBUG', self::get('advanced.debug_mode'));
        }
        
        if (!defined('CAR_DRIVE_CACHE_ENABLED')) {
            define('CAR_DRIVE_CACHE_ENABLED', self::get('performance.enable_cache'));
        }
        
        if (!defined('CAR_DRIVE_API_ENABLED')) {
            define('CAR_DRIVE_API_ENABLED', self::get('api.enable_api'));
        }
        
        if (!defined('CAR_DRIVE_FORCE_SSL') && self::get('security.force_ssl')) {
            define('CAR_DRIVE_FORCE_SSL', true);
        }
        
        // Upload directories
        if (!defined('CAR_DRIVE_UPLOAD_DIR')) {
            $upload_dir = wp_upload_dir();
            define('CAR_DRIVE_UPLOAD_DIR', $upload_dir['basedir'] . '/car-drive/');
        }
        
        if (!defined('CAR_DRIVE_UPLOAD_URL')) {
            $upload_dir = wp_upload_dir();
            define('CAR_DRIVE_UPLOAD_URL', $upload_dir['baseurl'] . '/car-drive/');
        }
        
        // Capability constants
        if (!defined('CAR_DRIVE_MANAGE_CAP')) {
            define('CAR_DRIVE_MANAGE_CAP', 'car_drive_full_access');
        }
        
        if (!defined('CAR_DRIVE_VIEW_CAP')) {
            define('CAR_DRIVE_VIEW_CAP', 'car_drive_limited_access');
        }
    }
    
    /**
     * Get configuration value
     */
    public static function get($key, $default = null)
    {
        if (self::$config === null) {
            self::init();
        }
        
        $keys = explode('.', $key);
        $value = self::$config;
        
        foreach ($keys as $k) {
            if (is_array($value) && isset($value[$k])) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
    
    /**
     * Set configuration value
     */
    public static function set($key, $value)
    {
        if (self::$config === null) {
            self::init();
        }
        
        $keys = explode('.', $key);
        $config = &self::$config;
        
        for ($i = 0; $i < count($keys) - 1; $i++) {
            $k = $keys[$i];
            if (!isset($config[$k]) || !is_array($config[$k])) {
                $config[$k] = array();
            }
            $config = &$config[$k];
        }
        
        $config[end($keys)] = $value;
        
        // Save to database
        self::save();
    }
    
    /**
     * Get default value
     */
    public static function get_default($key)
    {
        $keys = explode('.', $key);
        $value = self::$defaults;
        
        foreach ($keys as $k) {
            if (is_array($value) && isset($value[$k])) {
                $value = $value[$k];
            } else {
                return null;
            }
        }
        
        return $value;
    }
    
    /**
     * Get all configuration
     */
    public static function get_all()
    {
        if (self::$config === null) {
            self::init();
        }
        
        return self::$config;
    }
    
    /**
     * Save configuration to database
     */
    public static function save()
    {
        if (self::$config !== null) {
            update_option('car_drive_settings', self::$config);
            
            // Clear cache
            if (function_exists('wp_cache_delete')) {
                wp_cache_delete('car_drive_settings', 'options');
            }
            
            CarDriveErrorHandler::debug('Configuration saved');
        }
    }
    
    /**
     * Reset to defaults
     */
    public static function reset()
    {
        self::$config = self::$defaults;
        self::save();
        
        CarDriveErrorHandler::info('Configuration reset to defaults');
    }
    
    /**
     * Import configuration
     */
    public static function import($config)
    {
        if (is_array($config)) {
            self::$config = self::deep_merge(self::$defaults, $config);
            self::validate_config();
            self::save();
            
            CarDriveErrorHandler::info('Configuration imported');
            return true;
        }
        
        return false;
    }
    
    /**
     * Export configuration
     */
    public static function export($include_sensitive = false)
    {
        $config = self::get_all();
        
        if (!$include_sensitive) {
            // Remove sensitive data
            unset($config['maps']['google_api_key']);
            unset($config['maps']['mapbox_token']);
            unset($config['email']['smtp_password']);
            unset($config['api']['webhook_secret']);
        }
        
        return $config;
    }
    
    /**
     * Get configuration schema for form generation
     */
    public static function get_schema()
    {
        return array(
            'general' => array(
                'title' => 'Configurações Gerais',
                'icon' => 'dashicons-admin-settings',
                'fields' => array(
                    'company_name' => array(
                        'type' => 'text',
                        'label' => 'Nome da Empresa',
                        'required' => true
                    ),
                    'company_email' => array(
                        'type' => 'email',
                        'label' => 'E-mail da Empresa',
                        'required' => true
                    ),
                    'company_phone' => array(
                        'type' => 'tel',
                        'label' => 'Telefone da Empresa'
                    ),
                    'currency' => array(
                        'type' => 'select',
                        'label' => 'Moeda',
                        'options' => array(
                            'BRL' => 'Real (R$)',
                            'USD' => 'Dólar ($)',
                            'EUR' => 'Euro (€)'
                        )
                    ),
                    'timezone' => array(
                        'type' => 'select',
                        'label' => 'Fuso Horário',
                        'options' => self::get_timezone_options()
                    )
                )
            ),
            
            'security' => array(
                'title' => 'Segurança',
                'icon' => 'dashicons-shield',
                'fields' => array(
                    'enable_2fa' => array(
                        'type' => 'checkbox',
                        'label' => 'Ativar Autenticação de 2 Fatores'
                    ),
                    'max_login_attempts' => array(
                        'type' => 'number',
                        'label' => 'Máximo de Tentativas de Login',
                        'min' => 3,
                        'max' => 20
                    ),
                    'session_timeout' => array(
                        'type' => 'number',
                        'label' => 'Timeout de Sessão (segundos)',
                        'min' => 300,
                        'max' => 86400
                    ),
                    'require_strong_passwords' => array(
                        'type' => 'checkbox',
                        'label' => 'Exigir Senhas Fortes'
                    )
                )
            ),
            
            'maps' => array(
                'title' => 'Mapas',
                'icon' => 'dashicons-location',
                'fields' => array(
                    'provider' => array(
                        'type' => 'select',
                        'label' => 'Provedor de Mapas',
                        'options' => array(
                            'google' => 'Google Maps',
                            'osm' => 'OpenStreetMap',
                            'mapbox' => 'MapBox'
                        )
                    ),
                    'google_api_key' => array(
                        'type' => 'password',
                        'label' => 'Google Maps API Key',
                        'description' => 'Necessário para usar Google Maps'
                    ),
                    'default_zoom' => array(
                        'type' => 'range',
                        'label' => 'Zoom Padrão',
                        'min' => 1,
                        'max' => 20
                    )
                )
            ),
            
            'performance' => array(
                'title' => 'Performance',
                'icon' => 'dashicons-performance',
                'fields' => array(
                    'enable_cache' => array(
                        'type' => 'checkbox',
                        'label' => 'Ativar Cache'
                    ),
                    'cache_duration' => array(
                        'type' => 'number',
                        'label' => 'Duração do Cache (segundos)',
                        'min' => 60,
                        'max' => 86400
                    ),
                    'enable_minification' => array(
                        'type' => 'checkbox',
                        'label' => 'Minificar CSS/JS'
                    )
                )
            )
        );
    }
    
    /**
     * Utility functions
     */
    private static function deep_merge($array1, $array2)
    {
        $merged = $array1;
        
        foreach ($array2 as $key => $value) {
            if (is_array($value) && isset($merged[$key]) && is_array($merged[$key])) {
                $merged[$key] = self::deep_merge($merged[$key], $value);
            } else {
                $merged[$key] = $value;
            }
        }
        
        return $merged;
    }
    
    private static function get_timezone_options()
    {
        $timezones = array(
            'America/Sao_Paulo' => 'Brasília (UTC-3)',
            'America/Manaus' => 'Manaus (UTC-4)',
            'America/Rio_Branco' => 'Rio Branco (UTC-5)',
            'America/Noronha' => 'Fernando de Noronha (UTC-2)'
        );
        
        return $timezones;
    }
    
    /**
     * Get configuration constants for JavaScript
     */
    public static function get_js_config()
    {
        return array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('car_drive_nonce'),
            'pluginUrl' => CAR_DRIVE_PLUGIN_URL,
            'version' => CAR_DRIVE_VERSION,
            'debug' => self::get('advanced.debug_mode'),
            'currency' => self::get('general.currency'),
            'currencySymbol' => self::get('general.currency_symbol'),
            'dateFormat' => self::get('general.date_format'),
            'timeFormat' => self::get('general.time_format'),
            'itemsPerPage' => self::get('general.items_per_page'),
            'maps' => array(
                'provider' => self::get('maps.provider'),
                'defaultZoom' => self::get('maps.default_zoom'),
                'defaultCenter' => self::get('maps.default_center'),
                'apiKey' => self::get('maps.google_api_key')
            )
        );
    }
    
    /**
     * Check if configuration is complete
     */
    public static function is_configured()
    {
        $required_fields = array(
            'general.company_name',
            'general.company_email'
        );
        
        foreach ($required_fields as $field) {
            if (empty(self::get($field))) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Get configuration warnings
     */
    public static function get_warnings()
    {
        $warnings = array();
        
        // Check for missing Google Maps API key
        if (self::get('maps.provider') === 'google' && empty(self::get('maps.google_api_key'))) {
            $warnings[] = 'Google Maps API key não configurada. Funcionalidades de mapa não funcionarão.';
        }
        
        // Check for insecure settings
        if (!self::get('security.require_strong_passwords')) {
            $warnings[] = 'Senhas fortes não são obrigatórias. Considere ativar para maior segurança.';
        }
        
        // Check for performance settings
        if (!self::get('performance.enable_cache')) {
            $warnings[] = 'Cache desabilitado. O sistema pode ter performance reduzida.';
        }
        
        // Check for backup settings
        if (!self::get('backup.enable_auto_backup')) {
            $warnings[] = 'Backup automático desabilitado. Seus dados podem estar em risco.';
        }
        
        return $warnings;
    }
}

// Initialize configuration
add_action('plugins_loaded', array('CarDriveConfig', 'init'), 5);
