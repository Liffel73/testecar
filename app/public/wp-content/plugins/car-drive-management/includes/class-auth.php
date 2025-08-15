<?php
/**
 * Authentication class for Car Drive Management System
 * Enhanced with better security and validation
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveAuth
{
    /**
     * Login user with enhanced security
     */
    public static function login_user($username, $password, $remember = false)
    {
        // Sanitize inputs
        $username = sanitize_user($username);
        $password = trim($password);
        
        // Basic validation
        if (empty($username) || empty($password)) {
            return array(
                'success' => false,
                'message' => 'Nome de usuário e senha são obrigatórios'
            );
        }
        
        // Check for brute force attempts
        if (self::is_blocked_ip()) {
            return array(
                'success' => false,
                'message' => 'Muitas tentativas de login. Tente novamente em alguns minutos.'
            );
        }
        
        // Attempt login
        $credentials = array(
            'user_login'    => $username,
            'user_password' => $password,
            'remember'      => $remember
        );
        
        $user = wp_signon($credentials, false);
        
        if (is_wp_error($user)) {
            // Log failed attempt
            self::log_failed_attempt($username);
            
            $error_message = $user->get_error_message();
            
            // Customize error messages
            if (strpos($error_message, 'incorrect username') !== false) {
                $error_message = 'Nome de usuário não encontrado';
            } elseif (strpos($error_message, 'incorrect password') !== false) {
                $error_message = 'Senha incorreta';
            }
            
            return array(
                'success' => false,
                'message' => $error_message
            );
        }
        
        // Check if user has Car Drive access
        if (!self::user_has_car_drive_access($user)) {
            wp_logout();
            return array(
                'success' => false,
                'message' => 'Usuário não tem permissão para acessar o sistema'
            );
        }
        
        // Clear failed attempts on successful login
        self::clear_failed_attempts();
        
        // Log successful login
        self::log_successful_login($user);
        
        return array(
            'success' => true,
            'message' => 'Login realizado com sucesso',
            'user' => array(
                'id' => $user->ID,
                'username' => $user->user_login,
                'display_name' => $user->display_name,
                'email' => $user->user_email
            ),
            'redirect' => home_url('/car-drive/dashboard')
        );
    }
    
    /**
     * Check if user has Car Drive access
     */
    public static function user_has_car_drive_access($user = null)
    {
        if (!$user) {
            $user = wp_get_current_user();
        }
        
        if (!$user || !$user->exists()) {
            return false;
        }
        
        // Check capabilities
        return $user->has_cap('car_drive_full_access') || 
               $user->has_cap('car_drive_limited_access') || 
               $user->has_cap('car_drive_driver_access');
    }
    
    /**
     * Get user permissions
     */
    public static function get_user_permissions($user_id = null)
    {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return array();
        }
        
        $permissions = array();
        
        if ($user->has_cap('car_drive_full_access')) {
            $permissions = array(
                'empresas' => array('create', 'read', 'update', 'delete'),
                'motoristas' => array('create', 'read', 'update', 'delete'),
                'veiculos' => array('create', 'read', 'update', 'delete'),
                'passageiros' => array('create', 'read', 'update', 'delete'),
                'rotas' => array('create', 'read', 'update', 'delete'),
                'orcamentos' => array('create', 'read', 'update', 'delete'),
                'dashboard' => array('read'),
                'relatorios' => array('read')
            );
        } elseif ($user->has_cap('car_drive_limited_access')) {
            $permissions = array(
                'motoristas' => array('create', 'read', 'update'),
                'veiculos' => array('create', 'read', 'update'),
                'passageiros' => array('create', 'read', 'update'),
                'rotas' => array('create', 'read', 'update', 'delete'),
                'orcamentos' => array('create', 'read', 'update'),
                'dashboard' => array('read'),
                'relatorios' => array('read')
            );
        } elseif ($user->has_cap('car_drive_driver_access')) {
            $permissions = array(
                'rotas' => array('read'),
                'passageiros' => array('read'),
                'dashboard' => array('read')
            );
        }
        
        return $permissions;
    }
    
    /**
     * Check if user can perform action on module
     */
    public static function user_can($module, $action, $user_id = null)
    {
        $permissions = self::get_user_permissions($user_id);
        
        return isset($permissions[$module]) && in_array($action, $permissions[$module]);
    }
    
    /**
     * Brute force protection
     */
    private static function is_blocked_ip()
    {
        $ip = self::get_client_ip();
        $attempts = get_transient('car_drive_login_attempts_' . md5($ip));
        
        return $attempts && $attempts >= 5;
    }
    
    private static function log_failed_attempt($username)
    {
        $ip = self::get_client_ip();
        $key = 'car_drive_login_attempts_' . md5($ip);
        
        $attempts = get_transient($key) ?: 0;
        $attempts++;
        
        set_transient($key, $attempts, 15 * MINUTE_IN_SECONDS);
        
        // Log the attempt
        error_log("Car Drive: Failed login attempt for user '$username' from IP $ip (attempt $attempts)");
    }
    
    private static function clear_failed_attempts()
    {
        $ip = self::get_client_ip();
        $key = 'car_drive_login_attempts_' . md5($ip);
        
        delete_transient($key);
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
     * Log successful login
     */
    private static function log_successful_login($user)
    {
        $ip = self::get_client_ip();
        $timestamp = current_time('mysql');
        
        // Store in user meta
        update_user_meta($user->ID, 'car_drive_last_login', $timestamp);
        update_user_meta($user->ID, 'car_drive_last_login_ip', $ip);
        
        // Log for debugging
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log("Car Drive: Successful login for user '{$user->user_login}' (ID: {$user->ID}) from IP $ip");
        }
    }
    
    /**
     * Password strength validation
     */
    public static function validate_password_strength($password)
    {
        $errors = array();
        
        if (strlen($password) < 8) {
            $errors[] = 'A senha deve ter pelo menos 8 caracteres';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'A senha deve conter pelo menos uma letra minúscula';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'A senha deve conter pelo menos uma letra maiúscula';
        }
        
        if (!preg_match('/\d/', $password)) {
            $errors[] = 'A senha deve conter pelo menos um número';
        }
        
        if (!preg_match('/[^a-zA-Z\d]/', $password)) {
            $errors[] = 'A senha deve conter pelo menos um caractere especial';
        }
        
        return array(
            'valid' => empty($errors),
            'errors' => $errors,
            'strength' => self::calculate_password_strength($password)
        );
    }
    
    private static function calculate_password_strength($password)
    {
        $score = 0;
        
        if (strlen($password) >= 8) $score += 1;
        if (strlen($password) >= 12) $score += 1;
        if (preg_match('/[a-z]/', $password)) $score += 1;
        if (preg_match('/[A-Z]/', $password)) $score += 1;
        if (preg_match('/\d/', $password)) $score += 1;
        if (preg_match('/[^a-zA-Z\d]/', $password)) $score += 1;
        
        if ($score < 3) return 'weak';
        if ($score < 5) return 'medium';
        return 'strong';
    }
    
    /**
     * Two-factor authentication (future implementation)
     */
    public static function enable_2fa($user_id)
    {
        // Placeholder for 2FA implementation
        return array(
            'success' => false,
            'message' => '2FA será implementado em versão futura'
        );
    }
    
    /**
     * Session management
     */
    public static function extend_session($user_id)
    {
        $sessions = WP_Session_Tokens::get_instance($user_id);
        $token = wp_get_session_token();
        
        if ($token) {
            $sessions->update($token, array('expiration' => time() + (24 * HOUR_IN_SECONDS)));
            return true;
        }
        
        return false;
    }
    
    /**
     * Force logout from all sessions
     */
    public static function destroy_all_sessions($user_id)
    {
        $sessions = WP_Session_Tokens::get_instance($user_id);
        $sessions->destroy_all();
        
        return true;
    }
    
    /**
     * Check session validity
     */
    public static function is_session_valid()
    {
        if (!is_user_logged_in()) {
            return false;
        }
        
        $user_id = get_current_user_id();
        $sessions = WP_Session_Tokens::get_instance($user_id);
        $token = wp_get_session_token();
        
        return $token && $sessions->verify($token);
    }
    
    /**
     * Security headers
     */
    public static function set_security_headers()
    {
        if (!headers_sent()) {
            header('X-Frame-Options: SAMEORIGIN');
            header('X-Content-Type-Options: nosniff');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
        }
    }
    
    /**
     * Validate nonce with enhanced security
     */
    public static function verify_nonce($nonce, $action = 'car_drive_nonce')
    {
        $valid = wp_verify_nonce($nonce, $action);
        
        if (!$valid) {
            error_log('Car Drive: Invalid nonce attempt from IP ' . self::get_client_ip());
        }
        
        return $valid;
    }
    
    /**
     * Create secure nonce
     */
    public static function create_nonce($action = 'car_drive_nonce')
    {
        return wp_create_nonce($action);
    }
    
    /**
     * Audit log for security events
     */
    public static function log_security_event($event, $details = array())
    {
        $log_entry = array(
            'timestamp' => current_time('mysql'),
            'user_id' => get_current_user_id(),
            'ip' => self::get_client_ip(),
            'event' => $event,
            'details' => $details,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        );
        
        // Store in database or log file
        error_log('Car Drive Security Event: ' . json_encode($log_entry));
        
        // You could also store in a custom table for a security dashboard
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_security_log';
        
        // Create table if it doesn't exist
        $wpdb->query("CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            timestamp datetime NOT NULL,
            user_id bigint(20) unsigned,
            ip varchar(45) NOT NULL,
            event varchar(255) NOT NULL,
            details text,
            user_agent text,
            PRIMARY KEY (id),
            KEY timestamp (timestamp),
            KEY user_id (user_id),
            KEY event (event)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        
        $wpdb->insert($table_name, $log_entry);
    }
}
