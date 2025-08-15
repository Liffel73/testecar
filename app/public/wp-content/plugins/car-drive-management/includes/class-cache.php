<?php
/**
 * Cache and Performance optimization class for Car Drive Management System
 * Implements multiple caching strategies and performance optimizations
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveCache
{
    private static $cache_group = 'car_drive';
    private static $cache_prefix = 'cd_';
    private static $default_expiration = 3600; // 1 hour
    
    /**
     * Initialize cache system
     */
    public static function init()
    {
        // Add cache actions
        add_action('car_drive_clear_cache', array(__CLASS__, 'clear_all'));
        add_action('car_drive_clear_expired_cache', array(__CLASS__, 'clear_expired'));
        
        // Schedule cache cleanup
        if (!wp_next_scheduled('car_drive_clear_expired_cache')) {
            wp_schedule_event(time(), 'hourly', 'car_drive_clear_expired_cache');
        }
        
        // Clear cache on data changes
        add_action('car_drive_empresa_saved', array(__CLASS__, 'clear_empresa_cache'));
        add_action('car_drive_motorista_saved', array(__CLASS__, 'clear_motorista_cache'));
        add_action('car_drive_veiculo_saved', array(__CLASS__, 'clear_veiculo_cache'));
        add_action('car_drive_passageiro_saved', array(__CLASS__, 'clear_passageiro_cache'));
        add_action('car_drive_rota_saved', array(__CLASS__, 'clear_rota_cache'));
        add_action('car_drive_orcamento_saved', array(__CLASS__, 'clear_orcamento_cache'));
    }
    
    /**
     * Get cached data
     */
    public static function get($key, $default = false)
    {
        $cache_key = self::$cache_prefix . $key;
        
        // Try object cache first (if available)
        if (function_exists('wp_cache_get')) {
            $value = wp_cache_get($cache_key, self::$cache_group);
            if ($value !== false) {
                CarDriveErrorHandler::debug("Cache hit: $key");
                return $value;
            }
        }
        
        // Try transient cache
        $value = get_transient($cache_key);
        if ($value !== false) {
            CarDriveErrorHandler::debug("Transient cache hit: $key");
            
            // Also store in object cache if available
            if (function_exists('wp_cache_set')) {
                wp_cache_set($cache_key, $value, self::$cache_group, self::$default_expiration);
            }
            
            return $value;
        }
        
        CarDriveErrorHandler::debug("Cache miss: $key");
        return $default;
    }
    
    /**
     * Set cached data
     */
    public static function set($key, $value, $expiration = null)
    {
        if ($expiration === null) {
            $expiration = self::$default_expiration;
        }
        
        $cache_key = self::$cache_prefix . $key;
        
        // Store in object cache if available
        if (function_exists('wp_cache_set')) {
            wp_cache_set($cache_key, $value, self::$cache_group, $expiration);
        }
        
        // Store in transient cache
        set_transient($cache_key, $value, $expiration);
        
        CarDriveErrorHandler::debug("Cache set: $key", array('expiration' => $expiration));
        
        return true;
    }
    
    /**
     * Delete cached data
     */
    public static function delete($key)
    {
        $cache_key = self::$cache_prefix . $key;
        
        // Delete from object cache
        if (function_exists('wp_cache_delete')) {
            wp_cache_delete($cache_key, self::$cache_group);
        }
        
        // Delete from transient cache
        delete_transient($cache_key);
        
        CarDriveErrorHandler::debug("Cache deleted: $key");
        
        return true;
    }
    
    /**
     * Get or set cached data (cache-aside pattern)
     */
    public static function remember($key, $callback, $expiration = null)
    {
        $value = self::get($key);
        
        if ($value === false) {
            CarDriveErrorHandler::start_timer("cache_callback_$key");
            $value = call_user_func($callback);
            $execution_time = CarDriveErrorHandler::end_timer("cache_callback_$key", false);
            
            if ($value !== false && $value !== null) {
                self::set($key, $value, $expiration);
                
                CarDriveErrorHandler::debug("Cache callback executed: $key", array(
                    'execution_time' => $execution_time
                ));
            }
        }
        
        return $value;
    }
    
    /**
     * Cache database queries
     */
    public static function get_empresas($args = array())
    {
        $cache_key = 'empresas_' . md5(serialize($args));
        
        return self::remember($cache_key, function() use ($args) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'car_drive_empresas';
            
            $page = intval($args['page'] ?? 1);
            $per_page = intval($args['per_page'] ?? 10);
            $search = sanitize_text_field($args['search'] ?? '');
            $status = sanitize_text_field($args['status'] ?? '');
            
            $offset = ($page - 1) * $per_page;
            
            $where_conditions = array('1=1');
            $where_values = array();
            
            if (!empty($search)) {
                $where_conditions[] = "(razao_social LIKE %s OR nome_fantasia LIKE %s OR cnpj LIKE %s)";
                $search_term = '%' . $wpdb->esc_like($search) . '%';
                $where_values[] = $search_term;
                $where_values[] = $search_term;
                $where_values[] = $search_term;
            }
            
            if ($status !== '') {
                $where_conditions[] = "ativo = %d";
                $where_values[] = intval($status);
            }
            
            $where_clause = implode(' AND ', $where_conditions);
            
            // Get results
            $query = "SELECT * FROM $table_name WHERE $where_clause ORDER BY created_at DESC LIMIT %d OFFSET %d";
            $where_values[] = $per_page;
            $where_values[] = $offset;
            
            $results = $wpdb->get_results($wpdb->prepare($query, $where_values));
            
            // Get total count
            $count_query = "SELECT COUNT(*) FROM $table_name WHERE $where_clause";
            $count_values = array_slice($where_values, 0, -2);
            $total = $wpdb->get_var($wpdb->prepare($count_query, $count_values));
            
            return array(
                'data' => $results,
                'total' => intval($total),
                'page' => $page,
                'per_page' => $per_page,
                'pages' => ceil($total / $per_page)
            );
        }, 1800); // 30 minutes
    }
    
    public static function get_motoristas($args = array())
    {
        $cache_key = 'motoristas_' . md5(serialize($args));
        
        return self::remember($cache_key, function() use ($args) {
            global $wpdb;
            $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
            $empresas_table = $wpdb->prefix . 'car_drive_empresas';
            
            $page = intval($args['page'] ?? 1);
            $per_page = intval($args['per_page'] ?? 10);
            $search = sanitize_text_field($args['search'] ?? '');
            $empresa_id = intval($args['empresa_id'] ?? 0);
            $status = sanitize_text_field($args['status'] ?? '');
            
            $offset = ($page - 1) * $per_page;
            
            $where_conditions = array('1=1');
            $where_values = array();
            
            if (!empty($search)) {
                $where_conditions[] = "(m.nome LIKE %s OR m.cpf LIKE %s OR m.cnh LIKE %s)";
                $search_term = '%' . $wpdb->esc_like($search) . '%';
                $where_values[] = $search_term;
                $where_values[] = $search_term;
                $where_values[] = $search_term;
            }
            
            if ($empresa_id > 0) {
                $where_conditions[] = "m.empresa_id = %d";
                $where_values[] = $empresa_id;
            }
            
            if ($status !== '') {
                $where_conditions[] = "m.ativo = %d";
                $where_values[] = intval($status);
            }
            
            $where_clause = implode(' AND ', $where_conditions);
            
            $query = "SELECT m.*, e.nome_fantasia as empresa_nome 
                     FROM $motoristas_table m 
                     LEFT JOIN $empresas_table e ON m.empresa_id = e.id 
                     WHERE $where_clause 
                     ORDER BY m.created_at DESC 
                     LIMIT %d OFFSET %d";
            
            $where_values[] = $per_page;
            $where_values[] = $offset;
            
            $results = $wpdb->get_results($wpdb->prepare($query, $where_values));
            
            $count_query = "SELECT COUNT(*) 
                           FROM $motoristas_table m 
                           LEFT JOIN $empresas_table e ON m.empresa_id = e.id 
                           WHERE $where_clause";
            $count_values = array_slice($where_values, 0, -2);
            $total = $wpdb->get_var($wpdb->prepare($count_query, $count_values));
            
            return array(
                'data' => $results,
                'total' => intval($total),
                'page' => $page,
                'per_page' => $per_page,
                'pages' => ceil($total / $per_page)
            );
        }, 1800); // 30 minutes
    }
    
    /**
     * Cache dashboard data
     */
    public static function get_dashboard_data()
    {
        return self::remember('dashboard_data', function() {
            global $wpdb;
            
            // Get counts for dashboard cards
            $empresas_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_empresas WHERE ativo = 1");
            $motoristas_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_motoristas WHERE ativo = 1");
            $veiculos_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_veiculos WHERE status = 'ativo'");
            $rotas_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_rotas WHERE status IN ('agendada', 'em_andamento')");
            
            // Get recent routes
            $recent_rotas = $wpdb->get_results($wpdb->prepare(
                "SELECT r.*, m.nome as motorista_nome, v.placa, v.marca, v.modelo
                 FROM {$wpdb->prefix}car_drive_rotas r
                 LEFT JOIN {$wpdb->prefix}car_drive_motoristas m ON r.motorista_id = m.id
                 LEFT JOIN {$wpdb->prefix}car_drive_veiculos v ON r.veiculo_id = v.id
                 ORDER BY r.created_at DESC
                 LIMIT %d",
                5
            ));
            
            // Get revenue data for last 30 days
            $revenue_data = $wpdb->get_results(
                "SELECT DATE(created_at) as date, SUM(valor_total) as total
                 FROM {$wpdb->prefix}car_drive_orcamentos 
                 WHERE status = 'aprovado' 
                 AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                 GROUP BY DATE(created_at)
                 ORDER BY date ASC"
            );
            
            // Get vehicles status data
            $vehicles_data = $wpdb->get_row(
                "SELECT 
                    SUM(CASE WHEN status = 'ativo' THEN 1 ELSE 0 END) as ativos,
                    SUM(CASE WHEN status = 'manutencao' THEN 1 ELSE 0 END) as manutencao,
                    SUM(CASE WHEN status = 'inativo' THEN 1 ELSE 0 END) as inativos
                 FROM {$wpdb->prefix}car_drive_veiculos",
                ARRAY_A
            );
            
            return array(
                'cards' => array(
                    'empresas' => intval($empresas_count),
                    'motoristas' => intval($motoristas_count),
                    'veiculos' => intval($veiculos_count),
                    'rotas' => intval($rotas_count)
                ),
                'recent_rotas' => $recent_rotas,
                'revenue_data' => $revenue_data,
                'vehicles_data' => $vehicles_data ?: array('ativos' => 0, 'manutencao' => 0, 'inativos' => 0)
            );
        }, 900); // 15 minutes
    }
    
    /**
     * Cache clearing methods
     */
    public static function clear_empresa_cache()
    {
        self::delete_pattern('empresas_*');
        self::delete('dashboard_data');
        CarDriveErrorHandler::debug("Empresa cache cleared");
    }
    
    public static function clear_motorista_cache()
    {
        self::delete_pattern('motoristas_*');
        self::delete('dashboard_data');
        CarDriveErrorHandler::debug("Motorista cache cleared");
    }
    
    public static function clear_veiculo_cache()
    {
        self::delete_pattern('veiculos_*');
        self::delete('dashboard_data');
        CarDriveErrorHandler::debug("Veiculo cache cleared");
    }
    
    public static function clear_passageiro_cache()
    {
        self::delete_pattern('passageiros_*');
        CarDriveErrorHandler::debug("Passageiro cache cleared");
    }
    
    public static function clear_rota_cache()
    {
        self::delete_pattern('rotas_*');
        self::delete('dashboard_data');
        CarDriveErrorHandler::debug("Rota cache cleared");
    }
    
    public static function clear_orcamento_cache()
    {
        self::delete_pattern('orcamentos_*');
        self::delete('dashboard_data');
        CarDriveErrorHandler::debug("Orcamento cache cleared");
    }
    
    /**
     * Clear cache by pattern
     */
    public static function delete_pattern($pattern)
    {
        global $wpdb;
        
        // Clear transients that match pattern
        $sql = "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s";
        $like_pattern = '_transient_' . self::$cache_prefix . str_replace('*', '%', $pattern);
        $wpdb->query($wpdb->prepare($sql, $like_pattern));
        
        // Also clear timeout transients
        $timeout_pattern = '_transient_timeout_' . self::$cache_prefix . str_replace('*', '%', $pattern);
        $wpdb->query($wpdb->prepare($sql, $timeout_pattern));
        
        CarDriveErrorHandler::debug("Cache pattern cleared: $pattern");
    }
    
    /**
     * Clear all cache
     */
    public static function clear_all()
    {
        global $wpdb;
        
        // Clear all Car Drive transients
        $sql = "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s";
        $wpdb->query($wpdb->prepare($sql, '_transient_' . self::$cache_prefix . '%', '_transient_timeout_' . self::$cache_prefix . '%'));
        
        // Clear object cache group if available
        if (function_exists('wp_cache_flush_group')) {
            wp_cache_flush_group(self::$cache_group);
        }
        
        CarDriveErrorHandler::info("All cache cleared");
    }
    
    /**
     * Clear expired cache
     */
    public static function clear_expired()
    {
        global $wpdb;
        
        // Remove expired transients
        $sql = "DELETE a, b FROM {$wpdb->options} a, {$wpdb->options} b 
                WHERE a.option_name LIKE %s
                AND a.option_name = REPLACE(b.option_name, '_transient_timeout_', '_transient_')
                AND b.option_value < %d";
        
        $wpdb->query($wpdb->prepare($sql, '_transient_timeout_' . self::$cache_prefix . '%', time()));
        
        CarDriveErrorHandler::debug("Expired cache cleared");
    }
    
    /**
     * Cache statistics
     */
    public static function get_cache_stats()
    {
        global $wpdb;
        
        $transient_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s",
            '_transient_' . self::$cache_prefix . '%'
        ));
        
        $expired_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->options} a, {$wpdb->options} b 
             WHERE a.option_name LIKE %s
             AND a.option_name = REPLACE(b.option_name, '_transient_timeout_', '_transient_')
             AND b.option_value < %d",
            '_transient_timeout_' . self::$cache_prefix . '%',
            time()
        ));
        
        return array(
            'total_cached_items' => intval($transient_count),
            'expired_items' => intval($expired_count),
            'active_items' => intval($transient_count) - intval($expired_count),
            'cache_group' => self::$cache_group,
            'cache_prefix' => self::$cache_prefix
        );
    }
    
    /**
     * Database query optimization
     */
    public static function optimize_database_queries()
    {
        global $wpdb;
        
        // Add indexes for better performance
        $tables_indexes = array(
            'car_drive_empresas' => array(
                'idx_cnpj' => 'cnpj',
                'idx_ativo' => 'ativo',
                'idx_created' => 'created_at'
            ),
            'car_drive_motoristas' => array(
                'idx_cpf' => 'cpf',
                'idx_cnh' => 'cnh',
                'idx_empresa' => 'empresa_id',
                'idx_ativo' => 'ativo',
                'idx_created' => 'created_at'
            ),
            'car_drive_veiculos' => array(
                'idx_placa' => 'placa',
                'idx_chassi' => 'chassi',
                'idx_renavam' => 'renavam',
                'idx_empresa' => 'empresa_id',
                'idx_status' => 'status',
                'idx_created' => 'created_at'
            ),
            'car_drive_rotas' => array(
                'idx_motorista' => 'motorista_id',
                'idx_veiculo' => 'veiculo_id',
                'idx_empresa' => 'empresa_id',
                'idx_status' => 'status',
                'idx_data_saida' => 'data_saida',
                'idx_created' => 'created_at'
            ),
            'car_drive_orcamentos' => array(
                'idx_empresa' => 'empresa_id',
                'idx_status' => 'status',
                'idx_data_servico' => 'data_servico',
                'idx_created' => 'created_at'
            )
        );
        
        foreach ($tables_indexes as $table => $indexes) {
            $table_name = $wpdb->prefix . $table;
            
            foreach ($indexes as $index_name => $columns) {
                // Check if index exists
                $index_exists = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
                     WHERE table_schema = DATABASE() 
                     AND table_name = %s 
                     AND index_name = %s",
                    $table_name,
                    $index_name
                ));
                
                if (!$index_exists) {
                    $wpdb->query("ALTER TABLE $table_name ADD INDEX $index_name ($columns)");
                    CarDriveErrorHandler::debug("Added index $index_name to $table_name");
                }
            }
        }
    }
    
    /**
     * Minify and cache CSS/JS
     */
    public static function optimize_assets()
    {
        $css_files = array(
            CAR_DRIVE_PLUGIN_PATH . 'assets/css/main.css',
            CAR_DRIVE_PLUGIN_PATH . 'assets/css/dashboard.css'
        );
        
        $js_files = array(
            CAR_DRIVE_PLUGIN_PATH . 'assets/js/main.js',
            CAR_DRIVE_PLUGIN_PATH . 'assets/js/dashboard.js',
            CAR_DRIVE_PLUGIN_PATH . 'assets/js/maps.js'
        );
        
        // Combine and minify CSS
        $combined_css = '';
        foreach ($css_files as $file) {
            if (file_exists($file)) {
                $css_content = file_get_contents($file);
                $combined_css .= self::minify_css($css_content);
            }
        }
        
        if (!empty($combined_css)) {
            $css_file = CAR_DRIVE_PLUGIN_PATH . 'assets/css/combined.min.css';
            file_put_contents($css_file, $combined_css);
        }
        
        // Combine and minify JS
        $combined_js = '';
        foreach ($js_files as $file) {
            if (file_exists($file)) {
                $js_content = file_get_contents($file);
                $combined_js .= self::minify_js($js_content) . ";\n";
            }
        }
        
        if (!empty($combined_js)) {
            $js_file = CAR_DRIVE_PLUGIN_PATH . 'assets/js/combined.min.js';
            file_put_contents($js_file, $combined_js);
        }
        
        CarDriveErrorHandler::info("Assets optimized and minified");
    }
    
    /**
     * Simple CSS minification
     */
    private static function minify_css($css)
    {
        // Remove comments
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
        
        // Remove whitespace
        $css = str_replace(array("\r\n", "\r", "\n", "\t"), '', $css);
        $css = preg_replace('/\s+/', ' ', $css);
        $css = str_replace(array(' {', '{ ', ' }', '} ', ': ', ' :', '; ', ' ;'), array('{', '{', '}', '}', ':', ':', ';', ';'), $css);
        
        return trim($css);
    }
    
    /**
     * Simple JS minification
     */
    private static function minify_js($js)
    {
        // Remove single line comments (but preserve URLs)
        $js = preg_replace('/(?<!:)\/\/.*$/m', '', $js);
        
        // Remove multi-line comments
        $js = preg_replace('/\/\*[\s\S]*?\*\//', '', $js);
        
        // Remove extra whitespace
        $js = preg_replace('/\s+/', ' ', $js);
        
        return trim($js);
    }
    
    /**
     * Preload critical resources
     */
    public static function preload_resources()
    {
        add_action('wp_head', function() {
            if (strpos($_SERVER['REQUEST_URI'], '/car-drive') !== false) {
                // Preload apenas se os arquivos existirem
                if (file_exists(CAR_DRIVE_PLUGIN_PATH . 'assets/css/combined.min.css')) {
                    echo '<link rel="preload" href="' . CAR_DRIVE_PLUGIN_URL . 'assets/css/combined.min.css" as="style">';
                }
                if (file_exists(CAR_DRIVE_PLUGIN_PATH . 'assets/js/combined.min.js')) {
                    echo '<link rel="preload" href="' . CAR_DRIVE_PLUGIN_URL . 'assets/js/combined.min.js" as="script">';
                }
            }
        });
    }
}

// Initialize cache system
add_action('plugins_loaded', array('CarDriveCache', 'init'));
