<?php
/**
 * Car Drive - Analytics Handler
 * Versão 4.0 - Sistema de Analytics Avançado
 */

if (!defined("ABSPATH")) {
    exit;
}

class CarDriveAnalyticsHandler {
    
    private static $instance = null;
    private $table_name;
    private $max_events_per_batch = 100;
    private $retention_days = 90;
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'car_drive_analytics';
        
        $this->init();
    }
    
    private function init() {
        // Hooks AJAX
        add_action('wp_ajax_car_drive_analytics', array($this, 'handle_analytics_event'));
        add_action('wp_ajax_nopriv_car_drive_analytics', array($this, 'handle_analytics_event'));
        add_action('wp_ajax_car_drive_analytics_beacon', array($this, 'handle_analytics_beacon'));
        add_action('wp_ajax_nopriv_car_drive_analytics_beacon', array($this, 'handle_analytics_beacon'));
        
        // Cron jobs
        add_action('car_drive_analytics_cleanup', array($this, 'cleanup_old_data'));
        add_action('car_drive_analytics_aggregate', array($this, 'aggregate_daily_data'));
        
        // Agendar cron jobs se não existirem
        if (!wp_next_scheduled('car_drive_analytics_cleanup')) {
            wp_schedule_event(time(), 'daily', 'car_drive_analytics_cleanup');
        }
        
        if (!wp_next_scheduled('car_drive_analytics_aggregate')) {
            wp_schedule_event(time(), 'hourly', 'car_drive_analytics_aggregate');
        }
        
        // Admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Criar tabelas se necessário
        register_activation_hook(__FILE__, array($this, 'create_tables'));
    }
    
    /**
     * Manipular evento de analytics individual
     */
    public function handle_analytics_event() {
        // Verificar nonce se configurado
        if (isset($_POST['nonce']) && !empty($_POST['nonce'])) {
            if (!wp_verify_nonce($_POST['nonce'], 'car_drive_mobile_nonce')) {
                wp_die('Invalid nonce');
            }
        }
        
        // Decodificar evento
        $event_data = isset($_POST['event']) ? json_decode(stripslashes($_POST['event']), true) : null;
        
        if (!$event_data) {
            wp_send_json_error('Invalid event data');
            return;
        }
        
        // Validar e sanitizar dados
        $event = $this->sanitize_event($event_data);
        
        if (!$event) {
            wp_send_json_error('Event validation failed');
            return;
        }
        
        // Salvar evento
        $result = $this->save_event($event);
        
        if ($result) {
            wp_send_json_success(array('message' => 'Event saved'));
        } else {
            wp_send_json_error('Failed to save event');
        }
    }
    
    /**
     * Manipular beacon (múltiplos eventos)
     */
    public function handle_analytics_beacon() {
        // Ler dados do corpo da requisição
        $raw_data = file_get_contents('php://input');
        $data = json_decode($raw_data, true);
        
        if (!$data || !isset($data['events'])) {
            wp_die('Invalid beacon data');
        }
        
        $events = $data['events'];
        $session_id = $data['sessionId'] ?? null;
        
        $saved_count = 0;
        $total_events = count($events);
        
        // Limitar número de eventos por batch
        if ($total_events > $this->max_events_per_batch) {
            $events = array_slice($events, 0, $this->max_events_per_batch);
        }
        
        foreach ($events as $event_data) {
            $event = $this->sanitize_event($event_data);
            
            if ($event && $this->save_event($event)) {
                $saved_count++;
            }
        }
        
        // Log do resultado
        error_log(sprintf(
            'Car Drive Analytics: Beacon processed - %d/%d events saved for session %s',
            $saved_count,
            count($events),
            $session_id
        ));
        
        wp_die('OK'); // Beacon response
    }
    
    /**
     * Sanitizar e validar evento
     */
    private function sanitize_event($event_data) {
        if (!is_array($event_data)) {
            return false;
        }
        
        // Campos obrigatórios
        $required_fields = ['name', 'timestamp', 'sessionId'];
        foreach ($required_fields as $field) {
            if (!isset($event_data[$field])) {
                return false;
            }
        }
        
        // Sanitizar dados
        $event = array(
            'event_id' => sanitize_text_field($event_data['id'] ?? ''),
            'event_name' => sanitize_text_field($event_data['name']),
            'session_id' => sanitize_text_field($event_data['sessionId']),
            'timestamp' => intval($event_data['timestamp']),
            'url' => esc_url_raw($event_data['url'] ?? ''),
            'user_agent' => sanitize_text_field($_SERVER['HTTP_USER_AGENT'] ?? ''),
            'ip_address' => $this->get_client_ip(),
            'event_data' => $this->sanitize_event_data($event_data['data'] ?? array()),
            'device_info' => $this->sanitize_device_info($event_data['deviceInfo'] ?? array()),
            'created_at' => current_time('mysql')
        );
        
        // Validar timestamp (não pode ser muito antigo ou futuro)
        $now = time() * 1000; // timestamp em milliseconds
        $time_diff = abs($now - $event['timestamp']);
        
        if ($time_diff > 24 * 60 * 60 * 1000) { // 24 horas
            $event['timestamp'] = $now;
        }
        
        return $event;
    }
    
    /**
     * Sanitizar dados do evento
     */
    private function sanitize_event_data($data) {
        if (!is_array($data)) {
            return array();
        }
        
        $sanitized = array();
        
        foreach ($data as $key => $value) {
            $clean_key = sanitize_key($key);
            
            if (is_string($value)) {
                $sanitized[$clean_key] = sanitize_text_field($value);
            } elseif (is_numeric($value)) {
                $sanitized[$clean_key] = floatval($value);
            } elseif (is_bool($value)) {
                $sanitized[$clean_key] = $value;
            } elseif (is_array($value)) {
                // Recursão limitada a 2 níveis
                $sanitized[$clean_key] = $this->sanitize_array_shallow($value);
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Sanitizar array (shallow)
     */
    private function sanitize_array_shallow($array) {
        $sanitized = array();
        
        foreach ($array as $key => $value) {
            $clean_key = sanitize_key($key);
            
            if (is_string($value)) {
                $sanitized[$clean_key] = sanitize_text_field($value);
            } elseif (is_numeric($value)) {
                $sanitized[$clean_key] = floatval($value);
            } elseif (is_bool($value)) {
                $sanitized[$clean_key] = $value;
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Sanitizar informações do dispositivo
     */
    private function sanitize_device_info($device_info) {
        if (!is_array($device_info)) {
            return array();
        }
        
        $allowed_fields = array(
            'userAgent', 'platform', 'language', 'screenWidth', 'screenHeight',
            'windowWidth', 'windowHeight', 'pixelRatio', 'timezone',
            'isMobile', 'isOnline', 'cookieEnabled', 'doNotTrack'
        );
        
        $sanitized = array();
        
        foreach ($allowed_fields as $field) {
            if (isset($device_info[$field])) {
                $value = $device_info[$field];
                
                if (is_string($value)) {
                    $sanitized[$field] = sanitize_text_field($value);
                } elseif (is_numeric($value)) {
                    $sanitized[$field] = floatval($value);
                } elseif (is_bool($value)) {
                    $sanitized[$field] = $value;
                }
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Salvar evento no banco
     */
    private function save_event($event) {
        global $wpdb;
        
        try {
            $result = $wpdb->insert(
                $this->table_name,
                array(
                    'event_id' => $event['event_id'],
                    'event_name' => $event['event_name'],
                    'session_id' => $event['session_id'],
                    'timestamp' => $event['timestamp'],
                    'url' => $event['url'],
                    'user_agent' => $event['user_agent'],
                    'ip_address' => $event['ip_address'],
                    'event_data' => json_encode($event['event_data']),
                    'device_info' => json_encode($event['device_info']),
                    'created_at' => $event['created_at']
                ),
                array('%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s')
            );
            
            return $result !== false;
            
        } catch (Exception $e) {
            error_log('Car Drive Analytics Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obter IP do cliente
     */
    private function get_client_ip() {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR');
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    
                    if (filter_var($ip, FILTER_VALIDATE_IP, 
                        FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Criar tabelas do banco
     */
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Tabela principal de eventos
        $sql_events = "CREATE TABLE {$this->table_name} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            event_id varchar(100) NOT NULL,
            event_name varchar(100) NOT NULL,
            session_id varchar(100) NOT NULL,
            timestamp bigint(20) unsigned NOT NULL,
            url text,
            user_agent text,
            ip_address varchar(45),
            event_data longtext,
            device_info text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY event_name (event_name),
            KEY session_id (session_id),
            KEY timestamp (timestamp),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        // Tabela de agregação diária
        $sql_daily = "CREATE TABLE {$this->table_name}_daily (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            date_key date NOT NULL,
            event_name varchar(100) NOT NULL,
            event_count int(11) DEFAULT 0,
            unique_sessions int(11) DEFAULT 0,
            avg_value float DEFAULT NULL,
            metadata longtext,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_daily (date_key, event_name),
            KEY date_key (date_key)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_events);
        dbDelta($sql_daily);
        
        error_log('Car Drive Analytics: Tables created/updated');
    }
    
    /**
     * Limpeza de dados antigos
     */
    public function cleanup_old_data() {
        global $wpdb;
        
        $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$this->retention_days} days"));
        
        $deleted = $wpdb->query($wpdb->prepare(
            "DELETE FROM {$this->table_name} WHERE created_at < %s",
            $cutoff_date
        ));
        
        if ($deleted !== false) {
            error_log("Car Drive Analytics: Cleaned up {$deleted} old records");
        }
        
        // Otimizar tabela
        $wpdb->query("OPTIMIZE TABLE {$this->table_name}");
    }
    
    /**
     * Agregação diária de dados
     */
    public function aggregate_daily_data() {
        global $wpdb;
        
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        
        // Agregar eventos por tipo
        $events_sql = $wpdb->prepare("
            SELECT 
                event_name,
                COUNT(*) as event_count,
                COUNT(DISTINCT session_id) as unique_sessions,
                AVG(CASE 
                    WHEN event_name LIKE '%performance%' 
                    THEN CAST(JSON_EXTRACT(event_data, '$.value') AS DECIMAL(10,2))
                    ELSE NULL 
                END) as avg_value
            FROM {$this->table_name} 
            WHERE DATE(created_at) = %s 
            GROUP BY event_name
        ", $yesterday);
        
        $results = $wpdb->get_results($events_sql);
        
        foreach ($results as $row) {
            $wpdb->replace(
                $this->table_name . '_daily',
                array(
                    'date_key' => $yesterday,
                    'event_name' => $row->event_name,
                    'event_count' => $row->event_count,
                    'unique_sessions' => $row->unique_sessions,
                    'avg_value' => $row->avg_value,
                    'metadata' => json_encode(array(
                        'aggregated_at' => current_time('mysql')
                    ))
                ),
                array('%s', '%s', '%d', '%d', '%f', '%s')
            );
        }
        
        error_log("Car Drive Analytics: Aggregated data for {$yesterday}");
    }
    
    /**
     * Adicionar menu administrativo
     */
    public function add_admin_menu() {
        add_submenu_page(
            'car-drive-dashboard',
            'Analytics',
            'Analytics',
            'manage_options',
            'car-drive-analytics',
            array($this, 'admin_page')
        );
    }
    
    /**
     * Página administrativa
     */
    public function admin_page() {
        // Página será implementada posteriormente
        echo '<div class="wrap"><h1>🚗 Car Drive Analytics</h1><p>Dashboard em desenvolvimento...</p></div>';
    }
}

// Inicializar
CarDriveAnalyticsHandler::getInstance();

?>