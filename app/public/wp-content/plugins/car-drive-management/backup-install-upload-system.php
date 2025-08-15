<?php
/**
 * Car Drive Management - Inicialização do Upload de Documentos
 * Adicione este código ao arquivo principal car-drive-management.php
 */

// 1. Adicionar scripts de upload nas páginas do Car Drive
add_action('wp_enqueue_scripts', 'car_drive_enqueue_upload_scripts');

function car_drive_enqueue_upload_scripts() {
    // Verificar se estamos em uma página do Car Drive
    if (is_admin() || strpos($_SERVER['REQUEST_URI'], '/car-drive/') === false) {
        return;
    }
    
    $plugin_url = plugin_dir_url(__FILE__);
    
    // CSS do upload
    wp_enqueue_style(
        'car-drive-upload-css',
        $plugin_url . 'assets/css/upload-documents.css',
        array(),
        '1.0.0'
    );
    
    // JavaScript do upload
    wp_enqueue_script(
        'car-drive-upload-js',
        $plugin_url . 'assets/js/upload-documents.js',
        array('jquery'),
        '1.0.0',
        true
    );
}

// 2. Criar tabela de uploads na ativação do plugin
register_activation_hook(__FILE__, 'car_drive_create_uploads_table');

function car_drive_create_uploads_table() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'car_drive_uploads';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        entity_type varchar(50) NOT NULL,
        entity_id bigint(20) unsigned NOT NULL,
        file_type varchar(50) NOT NULL DEFAULT 'document',
        file_name varchar(255) NOT NULL,
        file_path varchar(500) NOT NULL,
        file_url varchar(500) NOT NULL,
        file_size bigint(20) unsigned DEFAULT 0,
        mime_type varchar(100) DEFAULT NULL,
        uploaded_by bigint(20) unsigned NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY entity_type_id (entity_type, entity_id),
        KEY uploaded_by (uploaded_by),
        KEY created_at (created_at)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// 3. Verificar se a tabela existe e criar se necessário
add_action('init', 'car_drive_check_uploads_table');

function car_drive_check_uploads_table() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'car_drive_uploads';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        car_drive_create_uploads_table();
    }
}

/**
 * INSTRUÇÕES DE INSTALAÇÃO:
 * 
 * 1. Copie o conteúdo desta função e adicione ao final do arquivo 
 *    car-drive-management.php (antes da tag de fechamento ?>)
 * 
 * 2. Execute o SQL do arquivo create-uploads-table.sql no phpMyAdmin
 * 
 * 3. Teste o upload editando uma empresa e enviando documentos
 */

// Exemplo de como adicionar ao arquivo principal:
/*
// No final do arquivo car-drive-management.php, adicione:

// Upload de Documentos - Inicialização
add_action('wp_enqueue_scripts', function() {
    if (is_admin() || strpos($_SERVER['REQUEST_URI'], '/car-drive/') === false) {
        return;
    }
    
    $plugin_url = plugin_dir_url(__FILE__);
    
    wp_enqueue_style(
        'car-drive-upload-css',
        $plugin_url . 'assets/css/upload-documents.css',
        array(),
        '1.0.0'
    );
    
    wp_enqueue_script(
        'car-drive-upload-js',
        $plugin_url . 'assets/js/upload-documents.js',
        array('jquery'),
        '1.0.0',
        true
    );
});

// Criar tabela na ativação
register_activation_hook(__FILE__, function() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'car_drive_uploads';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        entity_type varchar(50) NOT NULL,
        entity_id bigint(20) unsigned NOT NULL,
        file_type varchar(50) NOT NULL DEFAULT 'document',
        file_name varchar(255) NOT NULL,
        file_path varchar(500) NOT NULL,
        file_url varchar(500) NOT NULL,
        file_size bigint(20) unsigned DEFAULT 0,
        mime_type varchar(100) DEFAULT NULL,
        uploaded_by bigint(20) unsigned NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY entity_type_id (entity_type, entity_id),
        KEY uploaded_by (uploaded_by),
        KEY created_at (created_at)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
});
*/
?>