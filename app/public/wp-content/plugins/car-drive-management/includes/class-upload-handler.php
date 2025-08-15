<?php
/**
 * Upload Handler class for Car Drive Management System
 * Version: 1.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveUploadHandler
{
    /**
     * Handle file upload
     */
    public static function handle_upload($file, $type = 'document', $entity_type = '', $entity_id = 0)
    {
        // Check if user has permission
        if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
            return array('success' => false, 'message' => 'Permissão negada');
        }
        
        // Validate file
        $allowed_types = self::get_allowed_types($type);
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($file_ext, $allowed_types)) {
            return array('success' => false, 'message' => 'Tipo de arquivo não permitido');
        }
        
        // Set upload directory
        $upload_dir = wp_upload_dir();
        $car_drive_dir = $upload_dir['basedir'] . '/car-drive';
        $entity_dir = $car_drive_dir . '/' . $entity_type;
        $year_month = date('Y/m');
        $final_dir = $entity_dir . '/' . $year_month;
        
        // Create directories if they don't exist
        if (!file_exists($final_dir)) {
            wp_mkdir_p($final_dir);
        }
        
        // Generate unique filename
        $filename = self::generate_unique_filename($file['name'], $entity_type, $entity_id);
        $destination = $final_dir . '/' . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Generate URL
            $file_url = $upload_dir['baseurl'] . '/car-drive/' . $entity_type . '/' . $year_month . '/' . $filename;
            
            // Save to database
            global $wpdb;
            $table_name = $wpdb->prefix . 'car_drive_uploads';
            
            $wpdb->insert($table_name, array(
                'entity_type' => $entity_type,
                'entity_id' => $entity_id,
                'file_type' => $type,
                'file_name' => $filename,
                'file_path' => $destination,
                'file_url' => $file_url,
                'file_size' => $file['size'],
                'mime_type' => $file['type'],
                'uploaded_by' => get_current_user_id(),
                'created_at' => current_time('mysql')
            ));
            
            return array(
                'success' => true,
                'file_id' => $wpdb->insert_id,
                'file_url' => $file_url,
                'file_name' => $filename,
                'message' => 'Arquivo enviado com sucesso'
            );
        }
        
        return array('success' => false, 'message' => 'Erro ao enviar arquivo');
    }
    
    /**
     * Get allowed file types by upload type
     */
    private static function get_allowed_types($type)
    {
        $types = array(
            'document' => array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'),
            'cnh' => array('pdf', 'jpg', 'jpeg', 'png'),
            'certificado' => array('pdf', 'jpg', 'jpeg', 'png'),
            'veiculo_foto' => array('jpg', 'jpeg', 'png'),
            'veiculo_documento' => array('pdf', 'jpg', 'jpeg', 'png')
        );
        
        return isset($types[$type]) ? $types[$type] : $types['document'];
    }
    
    /**
     * Generate unique filename
     */
    private static function generate_unique_filename($original_name, $entity_type, $entity_id)
    {
        $ext = pathinfo($original_name, PATHINFO_EXTENSION);
        $base_name = sanitize_file_name(pathinfo($original_name, PATHINFO_FILENAME));
        $timestamp = time();
        
        return sprintf('%s_%d_%d_%s.%s', 
            $entity_type, 
            $entity_id, 
            $timestamp, 
            substr(md5($base_name), 0, 8), 
            $ext
        );
    }
    
    /**
     * Get uploads for entity
     */
    public static function get_entity_uploads($entity_type, $entity_id)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_uploads';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name 
             WHERE entity_type = %s AND entity_id = %d 
             ORDER BY created_at DESC",
            $entity_type, $entity_id
        ));
    }
    
    /**
     * Delete upload
     */
    public static function delete_upload($upload_id)
    {
        if (!current_user_can('car_drive_full_access')) {
            return array('success' => false, 'message' => 'Permissão negada');
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_uploads';
        
        // Get upload info
        $upload = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $upload_id
        ));
        
        if (!$upload) {
            return array('success' => false, 'message' => 'Arquivo não encontrado');
        }
        
        // Delete physical file
        if (file_exists($upload->file_path)) {
            unlink($upload->file_path);
        }
        
        // Delete from database
        $wpdb->delete($table_name, array('id' => $upload_id));
        
        return array('success' => true, 'message' => 'Arquivo excluído com sucesso');
    }
}
