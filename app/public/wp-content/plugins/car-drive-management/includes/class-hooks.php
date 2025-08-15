<?php
/**
 * Car Drive Management System - Hooks and Filters
 * Complete reference and implementation of WordPress hooks and filters
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Car Drive Hooks and Filters Registry
 * 
 * This class provides a centralized way to manage all hooks and filters
 * used throughout the Car Drive Management System.
 */
class CarDriveHooks
{
    /**
     * Initialize all hooks and filters
     */
    public static function init()
    {
        self::register_core_hooks();
        self::register_data_hooks();
        self::register_ui_hooks();
        self::register_api_hooks();
        self::register_notification_hooks();
        self::register_security_hooks();
        self::register_performance_hooks();
        
        CarDriveErrorHandler::debug('Car Drive hooks and filters initialized');
    }
    
    /**
     * Register core system hooks
     */
    private static function register_core_hooks()
    {
        // Plugin lifecycle hooks
        add_action('car_drive_after_install', array(__CLASS__, 'on_after_install'));
        add_action('car_drive_after_update', array(__CLASS__, 'on_after_update'), 10, 2);
        add_action('car_drive_before_uninstall', array(__CLASS__, 'on_before_uninstall'));
        
        // System initialization hooks
        add_action('car_drive_system_ready', array(__CLASS__, 'on_system_ready'));
        add_action('car_drive_config_updated', array(__CLASS__, 'on_config_updated'));
        add_action('car_drive_maintenance_mode_toggle', array(__CLASS__, 'on_maintenance_toggle'), 10, 2);
    }
    
    /**
     * Register data management hooks
     */
    private static function register_data_hooks()
    {
        // Empresa hooks
        add_action('car_drive_before_empresa_save', array(__CLASS__, 'before_empresa_save'), 10, 2);
        add_action('car_drive_after_empresa_save', array(__CLASS__, 'after_empresa_save'), 10, 2);
        add_action('car_drive_before_empresa_delete', array(__CLASS__, 'before_empresa_delete'), 10, 1);
        add_action('car_drive_after_empresa_delete', array(__CLASS__, 'after_empresa_delete'), 10, 1);
        
        // Motorista hooks
        add_action('car_drive_before_motorista_save', array(__CLASS__, 'before_motorista_save'), 10, 2);
        add_action('car_drive_after_motorista_save', array(__CLASS__, 'after_motorista_save'), 10, 2);
        add_action('car_drive_motorista_document_expiring', array(__CLASS__, 'on_motorista_document_expiring'), 10, 2);
        
        // Veículo hooks
        add_action('car_drive_before_veiculo_save', array(__CLASS__, 'before_veiculo_save'), 10, 2);
        add_action('car_drive_after_veiculo_save', array(__CLASS__, 'after_veiculo_save'), 10, 2);
        add_action('car_drive_veiculo_maintenance_due', array(__CLASS__, 'on_veiculo_maintenance_due'), 10, 2);
        
        // Rota hooks
        add_action('car_drive_rota_created', array(__CLASS__, 'on_rota_created'), 10, 2);
        add_action('car_drive_rota_started', array(__CLASS__, 'on_rota_started'), 10, 2);
        add_action('car_drive_rota_completed', array(__CLASS__, 'on_rota_completed'), 10, 2);
        add_action('car_drive_rota_cancelled', array(__CLASS__, 'on_rota_cancelled'), 10, 2);
        
        // Orçamento hooks
        add_action('car_drive_orcamento_created', array(__CLASS__, 'on_orcamento_created'), 10, 2);
        add_action('car_drive_orcamento_approved', array(__CLASS__, 'on_orcamento_approved'), 10, 2);
        add_action('car_drive_orcamento_rejected', array(__CLASS__, 'on_orcamento_rejected'), 10, 2);
        
        // Payment hooks
        add_action('car_drive_payment_received', array(__CLASS__, 'on_payment_received'), 10, 2);
        add_action('car_drive_payment_failed', array(__CLASS__, 'on_payment_failed'), 10, 2);
        add_action('car_drive_payment_refunded', array(__CLASS__, 'on_payment_refunded'), 10, 2);
    }
    
    /**
     * Register UI and template hooks
     */
    private static function register_ui_hooks()
    {
        // Dashboard hooks
        add_action('car_drive_dashboard_before_cards', array(__CLASS__, 'dashboard_before_cards'));
        add_action('car_drive_dashboard_after_cards', array(__CLASS__, 'dashboard_after_cards'));
        add_action('car_drive_dashboard_sidebar', array(__CLASS__, 'dashboard_sidebar'));
        
        // Form hooks
        add_action('car_drive_form_before_fields', array(__CLASS__, 'form_before_fields'), 10, 2);
        add_action('car_drive_form_after_fields', array(__CLASS__, 'form_after_fields'), 10, 2);
        add_action('car_drive_form_additional_fields', array(__CLASS__, 'form_additional_fields'), 10, 2);
        
        // List view hooks
        add_action('car_drive_list_before_table', array(__CLASS__, 'list_before_table'), 10, 1);
        add_action('car_drive_list_after_table', array(__CLASS__, 'list_after_table'), 10, 1);
        add_action('car_drive_list_additional_columns', array(__CLASS__, 'list_additional_columns'), 10, 1);
        
        // Script and style hooks
        add_action('car_drive_enqueue_scripts', array(__CLASS__, 'enqueue_custom_scripts'));
        add_action('car_drive_enqueue_styles', array(__CLASS__, 'enqueue_custom_styles'));
    }
    
    /**
     * Register API hooks
     */
    private static function register_api_hooks()
    {
        // API authentication hooks
        add_filter('car_drive_api_authenticate', array(__CLASS__, 'api_authenticate'), 10, 2);
        add_action('car_drive_api_before_request', array(__CLASS__, 'api_before_request'), 10, 3);
        add_action('car_drive_api_after_request', array(__CLASS__, 'api_after_request'), 10, 4);
        
        // API data hooks
        add_filter('car_drive_api_empresa_data', array(__CLASS__, 'api_empresa_data'), 10, 2);
        add_filter('car_drive_api_motorista_data', array(__CLASS__, 'api_motorista_data'), 10, 2);
        add_filter('car_drive_api_veiculo_data', array(__CLASS__, 'api_veiculo_data'), 10, 2);
        add_filter('car_drive_api_rota_data', array(__CLASS__, 'api_rota_data'), 10, 2);
        
        // Webhook hooks
        add_action('car_drive_webhook_triggered', array(__CLASS__, 'webhook_triggered'), 10, 3);
        add_filter('car_drive_webhook_payload', array(__CLASS__, 'webhook_payload'), 10, 3);
    }
    
    /**
     * Register notification hooks
     */
    private static function register_notification_hooks()
    {
        // Email hooks
        add_filter('car_drive_email_subject', array(__CLASS__, 'email_subject'), 10, 3);
        add_filter('car_drive_email_content', array(__CLASS__, 'email_content'), 10, 3);
        add_filter('car_drive_email_headers', array(__CLASS__, 'email_headers'), 10, 3);
        add_action('car_drive_before_send_email', array(__CLASS__, 'before_send_email'), 10, 3);
        add_action('car_drive_after_send_email', array(__CLASS__, 'after_send_email'), 10, 4);
        
        // SMS hooks
        add_filter('car_drive_sms_message', array(__CLASS__, 'sms_message'), 10, 3);
        add_action('car_drive_before_send_sms', array(__CLASS__, 'before_send_sms'), 10, 3);
        add_action('car_drive_after_send_sms', array(__CLASS__, 'after_send_sms'), 10, 4);
        
        // Push notification hooks
        add_filter('car_drive_push_payload', array(__CLASS__, 'push_payload'), 10, 3);
        add_action('car_drive_before_send_push', array(__CLASS__, 'before_send_push'), 10, 3);
        add_action('car_drive_after_send_push', array(__CLASS__, 'after_send_push'), 10, 4);
    }
    
    /**
     * Register security hooks
     */
    private static function register_security_hooks()
    {
        // Authentication hooks
        add_action('car_drive_login_attempt', array(__CLASS__, 'login_attempt'), 10, 3);
        add_action('car_drive_login_success', array(__CLASS__, 'login_success'), 10, 2);
        add_action('car_drive_login_failed', array(__CLASS__, 'login_failed'), 10, 2);
        add_action('car_drive_logout', array(__CLASS__, 'user_logout'), 10, 1);
        
        // Security events
        add_action('car_drive_security_breach_detected', array(__CLASS__, 'security_breach_detected'), 10, 2);
        add_action('car_drive_suspicious_activity', array(__CLASS__, 'suspicious_activity'), 10, 2);
        add_action('car_drive_failed_permission_check', array(__CLASS__, 'failed_permission_check'), 10, 3);
        
        // Data validation hooks
        add_filter('car_drive_validate_input', array(__CLASS__, 'validate_input'), 10, 3);
        add_filter('car_drive_sanitize_output', array(__CLASS__, 'sanitize_output'), 10, 2);
    }
    
    /**
     * Register performance hooks
     */
    private static function register_performance_hooks()
    {
        // Cache hooks
        add_action('car_drive_cache_cleared', array(__CLASS__, 'cache_cleared'), 10, 1);
        add_action('car_drive_cache_warmed', array(__CLASS__, 'cache_warmed'), 10, 1);
        add_filter('car_drive_cache_key', array(__CLASS__, 'cache_key'), 10, 2);
        add_filter('car_drive_cache_duration', array(__CLASS__, 'cache_duration'), 10, 2);
        
        // Performance monitoring
        add_action('car_drive_slow_query_detected', array(__CLASS__, 'slow_query_detected'), 10, 3);
        add_action('car_drive_high_memory_usage', array(__CLASS__, 'high_memory_usage'), 10, 2);
        add_action('car_drive_performance_check', array(__CLASS__, 'performance_check'));
    }
    
    /**
     * Hook implementations
     */
    
    // System hooks
    public static function on_after_install()
    {
        CarDriveErrorHandler::info('Car Drive installation completed - hook triggered');
        do_action('car_drive_system_ready');
    }
    
    public static function on_after_update($old_version, $new_version)
    {
        CarDriveErrorHandler::info('Car Drive updated', array(
            'old_version' => $old_version,
            'new_version' => $new_version
        ));
        
        // Clear all caches after update
        if (class_exists('CarDriveCache')) {
            CarDriveCache::clear_all();
        }
    }
    
    public static function on_system_ready()
    {
        // System is fully initialized and ready
        CarDriveErrorHandler::info('Car Drive system ready');
        
        // Trigger third-party integrations
        do_action('car_drive_integrations_init');
    }
    
    // Data hooks
    public static function before_empresa_save($empresa_id, $data)
    {
        // Log empresa changes for audit trail
        CarDriveErrorHandler::info('Empresa being saved', array(
            'empresa_id' => $empresa_id,
            'user_id' => get_current_user_id()
        ));
    }
    
    public static function after_empresa_save($empresa_id, $data)
    {
        // Clear empresa-related caches
        CarDriveCache::delete_pattern('empresas_*');
        
        // Trigger integrations
        do_action('car_drive_empresa_updated', $empresa_id, $data);
    }
    
    public static function on_rota_created($rota_id, $data)
    {
        // Send notifications
        do_action('car_drive_send_notification', 'booking_created', array(
            'rota_id' => $rota_id,
            'data' => $data
        ));
        
        // Update statistics
        do_action('car_drive_update_statistics', 'rota_created');
    }
    
    public static function on_rota_started($rota_id, $data)
    {
        // Send real-time notifications
        do_action('car_drive_send_notification', 'route_started', array(
            'rota_id' => $rota_id,
            'data' => $data
        ), 'high');
        
        // Start tracking
        do_action('car_drive_start_tracking', $rota_id);
    }
    
    public static function on_payment_received($payment_id, $data)
    {
        // Send receipt
        do_action('car_drive_send_notification', 'payment_received', array(
            'payment_id' => $payment_id,
            'data' => $data
        ));
        
        // Update financial records
        do_action('car_drive_update_finances', 'payment_received', $data);
    }
    
    // Security hooks
    public static function login_attempt($username, $ip, $success)
    {
        CarDriveErrorHandler::info('Login attempt', array(
            'username' => $username,
            'ip' => $ip,
            'success' => $success,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ));
        
        if (!$success) {
            // Track failed attempts
            do_action('car_drive_track_failed_login', $username, $ip);
        }
    }
    
    public static function security_breach_detected($type, $data)
    {
        CarDriveErrorHandler::critical('Security breach detected', array(
            'type' => $type,
            'data' => $data,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'timestamp' => current_time('mysql')
        ));
        
        // Send immediate alert
        do_action('car_drive_send_security_alert', $type, $data);
    }
    
    // Performance hooks
    public static function slow_query_detected($query, $duration, $context)
    {
        CarDriveErrorHandler::warning('Slow query detected', array(
            'query' => substr($query, 0, 200),
            'duration' => $duration,
            'context' => $context
        ));
        
        // Suggest optimization
        do_action('car_drive_suggest_optimization', 'database', array(
            'query' => $query,
            'duration' => $duration
        ));
    }
    
    public static function cache_cleared($cache_type)
    {
        CarDriveErrorHandler::info('Cache cleared', array('type' => $cache_type));
        
        // Trigger cache warming if enabled
        if (CarDriveConfig::get('performance.auto_warm_cache')) {
            do_action('car_drive_warm_cache', $cache_type);
        }
    }
    
    /**
     * Filter implementations
     */
    
    // API filters
    public static function api_empresa_data($data, $empresa)
    {
        // Add computed fields
        $data['full_address'] = trim(
            $empresa->endereco . ', ' . 
            $empresa->numero . ' - ' . 
            $empresa->bairro . ', ' . 
            $empresa->cidade . '/' . 
            $empresa->estado
        );
        
        $data['formatted_cnpj'] = self::format_cnpj($empresa->cnpj);
        
        return $data;
    }
    
    public static function email_subject($subject, $type, $data)
    {
        $company_name = CarDriveConfig::get('general.company_name');
        
        // Add company name prefix if not present
        if (strpos($subject, $company_name) === false) {
            $subject = "[$company_name] " . $subject;
        }
        
        return $subject;
    }
    
    public static function validate_input($value, $type, $context)
    {
        switch ($type) {
            case 'cpf':
                return CarDriveValidator::validate_cpf($value);
            case 'cnpj':
                return CarDriveValidator::validate_cnpj($value);
            case 'phone':
                return CarDriveValidator::validate_phone($value);
            case 'email':
                return is_email($value);
            default:
                return true;
        }
    }
    
    /**
     * Integration helpers
     */
    
    /**
     * Register a new notification type
     */
    public static function register_notification_type($type, $config)
    {
        add_filter('car_drive_notification_types', function($types) use ($type, $config) {
            $types[$type] = $config;
            return $types;
        });
    }
    
    /**
     * Register a new dashboard widget
     */
    public static function register_dashboard_widget($id, $title, $callback, $position = 'normal')
    {
        add_action('car_drive_dashboard_widgets', function() use ($id, $title, $callback, $position) {
            echo "<div class='dashboard-widget dashboard-widget-{$position}' id='widget-{$id}'>";
            echo "<h3>{$title}</h3>";
            echo "<div class='widget-content'>";
            call_user_func($callback);
            echo "</div>";
            echo "</div>";
        });
    }
    
    /**
     * Register a new payment gateway
     */
    public static function register_payment_gateway($id, $name, $handler_class)
    {
        add_filter('car_drive_payment_gateways', function($gateways) use ($id, $name, $handler_class) {
            $gateways[$id] = array(
                'name' => $name,
                'handler' => $handler_class
            );
            return $gateways;
        });
    }
    
    /**
     * Register a new export format
     */
    public static function register_export_format($format, $name, $handler)
    {
        add_filter('car_drive_export_formats', function($formats) use ($format, $name, $handler) {
            $formats[$format] = array(
                'name' => $name,
                'handler' => $handler
            );
            return $formats;
        });
    }
    
    /**
     * Utility functions
     */
    private static function format_cnpj($cnpj)
    {
        $cnpj = preg_replace('/\D/', '', $cnpj);
        if (strlen($cnpj) === 14) {
            return substr($cnpj, 0, 2) . '.' . 
                   substr($cnpj, 2, 3) . '.' . 
                   substr($cnpj, 5, 3) . '/' . 
                   substr($cnpj, 8, 4) . '-' . 
                   substr($cnpj, 12, 2);
        }
        return $cnpj;
    }
    
    /**
     * Get all available hooks
     */
    public static function get_available_hooks()
    {
        return array(
            'actions' => array(
                'car_drive_after_install' => 'Triggered after plugin installation',
                'car_drive_after_update' => 'Triggered after plugin update',
                'car_drive_system_ready' => 'Triggered when system is fully initialized',
                'car_drive_empresa_saved' => 'Triggered after empresa is saved',
                'car_drive_rota_created' => 'Triggered when a new route is created',
                'car_drive_payment_received' => 'Triggered when payment is received',
                // ... more actions
            ),
            'filters' => array(
                'car_drive_config' => 'Filter configuration before loading',
                'car_drive_api_empresa_data' => 'Filter empresa data in API responses',
                'car_drive_email_subject' => 'Filter email subjects',
                'car_drive_validate_input' => 'Filter input validation',
                // ... more filters
            )
        );
    }
    
    /**
     * Get hook usage statistics
     */
    public static function get_hook_stats()
    {
        global $wp_filter;
        
        $car_drive_hooks = array();
        
        foreach ($wp_filter as $hook => $callbacks) {
            if (strpos($hook, 'car_drive_') === 0) {
                $car_drive_hooks[$hook] = count($callbacks->callbacks);
            }
        }
        
        return $car_drive_hooks;
    }
}

/**
 * Third-party Integration API
 */
class CarDriveIntegrations
{
    private static $integrations = array();
    
    /**
     * Register a new integration
     */
    public static function register($id, $config)
    {
        self::$integrations[$id] = $config;
        
        // Auto-initialize if enabled
        if ($config['auto_init'] ?? false) {
            add_action('car_drive_integrations_init', array($config['class'], 'init'));
        }
    }
    
    /**
     * Get registered integrations
     */
    public static function get_integrations()
    {
        return self::$integrations;
    }
    
    /**
     * Check if integration is active
     */
    public static function is_active($id)
    {
        return isset(self::$integrations[$id]) && 
               (self::$integrations[$id]['enabled'] ?? false);
    }
}

// Initialize hooks system
add_action('plugins_loaded', array('CarDriveHooks', 'init'), 1);

/**
 * Convenience functions for developers
 */

/**
 * Fire a Car Drive action
 */
function car_drive_do_action($action, ...$args)
{
    do_action("car_drive_{$action}", ...$args);
}

/**
 * Apply a Car Drive filter
 */
function car_drive_apply_filters($filter, $value, ...$args)
{
    return apply_filters("car_drive_{$filter}", $value, ...$args);
}

/**
 * Check if Car Drive hook exists
 */
function car_drive_has_hook($hook)
{
    return has_action("car_drive_{$hook}") || has_filter("car_drive_{$hook}");
}

/**
 * Add Car Drive action
 */
function car_drive_add_action($action, $callback, $priority = 10, $accepted_args = 1)
{
    return add_action("car_drive_{$action}", $callback, $priority, $accepted_args);
}

/**
 * Add Car Drive filter
 */
function car_drive_add_filter($filter, $callback, $priority = 10, $accepted_args = 1)
{
    return add_filter("car_drive_{$filter}", $callback, $priority, $accepted_args);
}

/**
 * Example usage for developers:
 * 
 * // Add custom validation
 * car_drive_add_filter('validate_input', function($value, $type, $context) {
 *     if ($type === 'custom_field') {
 *         return strlen($value) > 5;
 *     }
 *     return $value;
 * }, 10, 3);
 * 
 * // Add custom notification type
 * CarDriveHooks::register_notification_type('custom_alert', array(
 *     'title' => 'Custom Alert',
 *     'description' => 'Custom alert notification',
 *     'default_enabled' => true,
 *     'supports_email' => true,
 *     'supports_sms' => false,
 *     'supports_push' => true
 * ));
 * 
 * // Register custom integration
 * CarDriveIntegrations::register('my_integration', array(
 *     'name' => 'My Integration',
 *     'class' => 'MyIntegrationClass',
 *     'auto_init' => true,
 *     'enabled' => true
 * ));
 */
