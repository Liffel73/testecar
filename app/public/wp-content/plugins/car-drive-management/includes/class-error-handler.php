<?php
/**
 * Error Handling and Logging class for Car Drive Management System
 * Comprehensive error tracking and logging system
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveErrorHandler
{
    private static $log_file;
    private static $max_log_size = 10485760; // 10MB
    private static $max_log_files = 5;
    
    /**
     * Initialize error handler
     */
    public static function init()
    {
        self::$log_file = CAR_DRIVE_PLUGIN_PATH . 'logs/car-drive.log';
        
        // Create logs directory if it doesn't exist
        $log_dir = dirname(self::$log_file);
        if (!file_exists($log_dir)) {
            wp_mkdir_p($log_dir);
        }
        
        // Set error handlers
        if (defined('WP_DEBUG') && WP_DEBUG) {
            set_error_handler(array(__CLASS__, 'handle_error'));
            set_exception_handler(array(__CLASS__, 'handle_exception'));
            register_shutdown_function(array(__CLASS__, 'handle_fatal_error'));
        }
    }
    
    /**
     * Log different types of messages
     */
    public static function log($level, $message, $context = array())
    {
        $timestamp = current_time('Y-m-d H:i:s');
        $user_id = get_current_user_id();
        $ip = self::get_client_ip();
        $request_uri = $_SERVER['REQUEST_URI'] ?? '';
        
        $log_entry = array(
            'timestamp' => $timestamp,
            'level' => strtoupper($level),
            'message' => $message,
            'user_id' => $user_id,
            'ip' => $ip,
            'uri' => $request_uri,
            'context' => $context
        );
        
        // Format log entry
        $formatted_entry = self::format_log_entry($log_entry);
        
        // Write to file
        self::write_to_file($formatted_entry);
        
        // Also store critical errors in database
        if (in_array($level, array('error', 'critical', 'alert', 'emergency'))) {
            self::store_in_database($log_entry);
        }
        
        // Send email for critical errors
        if (in_array($level, array('critical', 'alert', 'emergency'))) {
            self::send_error_email($log_entry);
        }
    }
    
    /**
     * Specific logging methods
     */
    public static function debug($message, $context = array())
    {
        self::log('debug', $message, $context);
    }
    
    public static function info($message, $context = array())
    {
        self::log('info', $message, $context);
    }
    
    public static function notice($message, $context = array())
    {
        self::log('notice', $message, $context);
    }
    
    public static function warning($message, $context = array())
    {
        self::log('warning', $message, $context);
    }
    
    public static function error($message, $context = array())
    {
        self::log('error', $message, $context);
    }
    
    public static function critical($message, $context = array())
    {
        self::log('critical', $message, $context);
    }
    
    public static function alert($message, $context = array())
    {
        self::log('alert', $message, $context);
    }
    
    public static function emergency($message, $context = array())
    {
        self::log('emergency', $message, $context);
    }
    
    /**
     * Log AJAX actions
     */
    public static function log_ajax_action($action, $user_id, $data = array(), $result = 'success')
    {
        self::info("AJAX Action: $action", array(
            'user_id' => $user_id,
            'action' => $action,
            'data' => $data,
            'result' => $result,
            'type' => 'ajax'
        ));
    }
    
    /**
     * Log user authentication events
     */
    public static function log_auth_event($event, $username, $success = true, $details = array())
    {
        $level = $success ? 'info' : 'warning';
        $message = "Auth Event: $event for user $username";
        
        self::log($level, $message, array(
            'event' => $event,
            'username' => $username,
            'success' => $success,
            'details' => $details,
            'type' => 'auth'
        ));
    }
    
    /**
     * Log database operations
     */
    public static function log_database_operation($operation, $table, $data = array(), $success = true)
    {
        $level = $success ? 'debug' : 'error';
        $message = "Database $operation on $table";
        
        self::log($level, $message, array(
            'operation' => $operation,
            'table' => $table,
            'data' => $data,
            'success' => $success,
            'type' => 'database'
        ));
    }
    
    /**
     * Log security events
     */
    public static function log_security_event($event, $severity = 'warning', $details = array())
    {
        self::log($severity, "Security Event: $event", array(
            'event' => $event,
            'details' => $details,
            'type' => 'security',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ));
    }
    
    /**
     * Error handlers
     */
    public static function handle_error($errno, $errstr, $errfile, $errline)
    {
        // Don't log suppressed errors
        if (!(error_reporting() & $errno)) {
            return false;
        }
        
        $error_types = array(
            E_ERROR => 'ERROR',
            E_WARNING => 'WARNING',
            E_PARSE => 'PARSE',
            E_NOTICE => 'NOTICE',
            E_CORE_ERROR => 'CORE_ERROR',
            E_CORE_WARNING => 'CORE_WARNING',
            E_COMPILE_ERROR => 'COMPILE_ERROR',
            E_COMPILE_WARNING => 'COMPILE_WARNING',
            E_USER_ERROR => 'USER_ERROR',
            E_USER_WARNING => 'USER_WARNING',
            E_USER_NOTICE => 'USER_NOTICE',
            E_STRICT => 'STRICT',
            E_RECOVERABLE_ERROR => 'RECOVERABLE_ERROR',
            E_DEPRECATED => 'DEPRECATED',
            E_USER_DEPRECATED => 'USER_DEPRECATED'
        );
        
        $error_type = $error_types[$errno] ?? 'UNKNOWN';
        
        $message = "PHP $error_type: $errstr in $errfile on line $errline";
        
        $level = in_array($errno, array(E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR)) ? 'error' : 'warning';
        
        self::log($level, $message, array(
            'errno' => $errno,
            'errstr' => $errstr,
            'errfile' => $errfile,
            'errline' => $errline,
            'type' => 'php_error'
        ));
        
        return false; // Let PHP handle the error normally
    }
    
    public static function handle_exception($exception)
    {
        $message = "Uncaught Exception: " . $exception->getMessage();
        
        self::critical($message, array(
            'exception' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'type' => 'exception'
        ));
    }
    
    public static function handle_fatal_error()
    {
        $error = error_get_last();
        
        if ($error && in_array($error['type'], array(E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE))) {
            $message = "PHP Fatal Error: {$error['message']} in {$error['file']} on line {$error['line']}";
            
            self::critical($message, array(
                'error' => $error,
                'type' => 'fatal_error'
            ));
        }
    }
    
    /**
     * Helper methods
     */
    private static function format_log_entry($entry)
    {
        $context_string = '';
        if (!empty($entry['context'])) {
            $context_string = ' Context: ' . json_encode($entry['context'], JSON_UNESCAPED_UNICODE);
        }
        
        return sprintf(
            "[%s] %s: %s (User: %s, IP: %s, URI: %s)%s\n",
            $entry['timestamp'],
            $entry['level'],
            $entry['message'],
            $entry['user_id'] ?: 'guest',
            $entry['ip'],
            $entry['uri'],
            $context_string
        );
    }
    
    private static function write_to_file($content)
    {
        // Check file size and rotate if necessary
        if (file_exists(self::$log_file) && filesize(self::$log_file) > self::$max_log_size) {
            self::rotate_log_files();
        }
        
        // Write to file
        file_put_contents(self::$log_file, $content, FILE_APPEND | LOCK_EX);
    }
    
    private static function rotate_log_files()
    {
        // Rotate existing log files
        for ($i = self::$max_log_files - 1; $i > 0; $i--) {
            $old_file = self::$log_file . '.' . $i;
            $new_file = self::$log_file . '.' . ($i + 1);
            
            if (file_exists($old_file)) {
                if ($i == self::$max_log_files - 1) {
                    unlink($old_file); // Delete oldest file
                } else {
                    rename($old_file, $new_file);
                }
            }
        }
        
        // Move current log to .1
        if (file_exists(self::$log_file)) {
            rename(self::$log_file, self::$log_file . '.1');
        }
    }
    
    private static function store_in_database($entry)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_error_log';
        
        // Create table if it doesn't exist
        $wpdb->query("CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            timestamp datetime NOT NULL,
            level varchar(20) NOT NULL,
            message text NOT NULL,
            user_id bigint(20) unsigned,
            ip varchar(45),
            uri text,
            context longtext,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY timestamp (timestamp),
            KEY level (level),
            KEY user_id (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        
        $wpdb->insert($table_name, array(
            'timestamp' => $entry['timestamp'],
            'level' => $entry['level'],
            'message' => $entry['message'],
            'user_id' => $entry['user_id'] ?: null,
            'ip' => $entry['ip'],
            'uri' => $entry['uri'],
            'context' => json_encode($entry['context'])
        ));
    }
    
    private static function send_error_email($entry)
    {
        // Only send emails for critical errors and limit frequency
        $last_email_key = 'car_drive_last_error_email';
        $last_email_time = get_transient($last_email_key);
        
        // Don't send more than one email per hour
        if ($last_email_time && (time() - $last_email_time) < 3600) {
            return;
        }
        
        $admin_email = get_option('admin_email');
        $site_name = get_bloginfo('name');
        
        $subject = "[$site_name] Car Drive - Erro Crítico";
        $message = "Um erro crítico foi detectado no sistema Car Drive:\n\n";
        $message .= "Nível: {$entry['level']}\n";
        $message .= "Mensagem: {$entry['message']}\n";
        $message .= "Usuário: {$entry['user_id']}\n";
        $message .= "IP: {$entry['ip']}\n";
        $message .= "URI: {$entry['uri']}\n";
        $message .= "Data: {$entry['timestamp']}\n\n";
        
        if (!empty($entry['context'])) {
            $message .= "Contexto:\n" . print_r($entry['context'], true);
        }
        
        wp_mail($admin_email, $subject, $message);
        
        // Set transient to prevent spam
        set_transient($last_email_key, time(), 3600);
    }
    
    private static function get_client_ip()
    {
        $ip_keys = array('HTTP_CF_CONNECTING_IP', 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR');
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    
    /**
     * Log viewer methods
     */
    public static function get_recent_logs($limit = 100, $level = null)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_error_log';
        
        $where = '';
        $params = array();
        
        if ($level) {
            $where = 'WHERE level = %s';
            $params[] = $level;
        }
        
        $query = "SELECT * FROM $table_name $where ORDER BY timestamp DESC LIMIT %d";
        $params[] = $limit;
        
        return $wpdb->get_results($wpdb->prepare($query, $params));
    }
    
    public static function get_error_stats($days = 7)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_error_log';
        
        $stats = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                level,
                COUNT(*) as count,
                DATE(timestamp) as date
             FROM $table_name 
             WHERE timestamp >= DATE_SUB(NOW(), INTERVAL %d DAY)
             GROUP BY level, DATE(timestamp)
             ORDER BY date DESC, level",
            $days
        ));
        
        return $stats;
    }
    
    public static function clear_old_logs($days = 30)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_error_log';
        
        $deleted = $wpdb->query($wpdb->prepare(
            "DELETE FROM $table_name WHERE timestamp < DATE_SUB(NOW(), INTERVAL %d DAY)",
            $days
        ));
        
        self::info("Cleaned up old logs", array('deleted_rows' => $deleted));
        
        return $deleted;
    }
    
    /**
     * Performance monitoring
     */
    public static function start_timer($name)
    {
        global $car_drive_timers;
        $car_drive_timers[$name] = microtime(true);
    }
    
    public static function end_timer($name, $log_slow = true, $threshold = 1.0)
    {
        global $car_drive_timers;
        
        if (!isset($car_drive_timers[$name])) {
            return false;
        }
        
        $execution_time = microtime(true) - $car_drive_timers[$name];
        
        if ($log_slow && $execution_time > $threshold) {
            self::warning("Slow operation detected: $name", array(
                'execution_time' => $execution_time,
                'threshold' => $threshold,
                'type' => 'performance'
            ));
        }
        
        unset($car_drive_timers[$name]);
        
        return $execution_time;
    }
    
    /**
     * Memory usage monitoring
     */
    public static function log_memory_usage($context = '')
    {
        $memory_usage = memory_get_usage(true);
        $memory_peak = memory_get_peak_usage(true);
        
        self::debug("Memory usage" . ($context ? " ($context)" : ''), array(
            'current' => self::format_bytes($memory_usage),
            'peak' => self::format_bytes($memory_peak),
            'type' => 'memory'
        ));
    }
    
    private static function format_bytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
    
    /**
     * Exception context capture
     */
    public static function capture_context()
    {
        return array(
            'memory_usage' => memory_get_usage(true),
            'memory_peak' => memory_get_peak_usage(true),
            'time' => microtime(true),
            'server' => array(
                'PHP_VERSION' => PHP_VERSION,
                'WORDPRESS_VERSION' => get_bloginfo('version'),
                'PLUGIN_VERSION' => CAR_DRIVE_VERSION
            ),
            'request' => array(
                'method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown',
                'uri' => $_SERVER['REQUEST_URI'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            )
        );
    }
}

// Initialize error handler
add_action('plugins_loaded', array('CarDriveErrorHandler', 'init'));
