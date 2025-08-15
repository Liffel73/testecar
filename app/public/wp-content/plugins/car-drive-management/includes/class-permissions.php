<?php
/**
 * Permissions class for Car Drive Management System
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDrivePermissions
{
    private static $permissions_cache = array();
    
    public static function get_user_permissions($user_id)
    {
        if (isset(self::$permissions_cache[$user_id])) {
            return self::$permissions_cache[$user_id];
        }
        
        $profile = CarDriveAuth::get_user_profile($user_id);
        
        if (!$profile) {
            return array();
        }
        
        $permissions = json_decode($profile->permissions, true);
        self::$permissions_cache[$user_id] = $permissions;
        
        return $permissions;
    }
    
    public static function user_can($user_id, $module, $action)
    {
        // Admin always has access
        if (user_can($user_id, 'manage_options')) {
            return true;
        }
        
        $permissions = self::get_user_permissions($user_id);
        
        if (!isset($permissions[$module])) {
            return false;
        }
        
        return in_array($action, $permissions[$module]);
    }
    
    public static function check_permission($module, $action)
    {
        $user_id = get_current_user_id();
        
        if (!$user_id) {
            return false;
        }
        
        return self::user_can($user_id, $module, $action);
    }
    
    public static function require_permission($module, $action)
    {
        if (!self::check_permission($module, $action)) {
            wp_die('Você não tem permissão para realizar esta ação.');
        }
    }
    
    public static function get_available_permissions()
    {
        return array(
            'empresas' => array(
                'label' => 'Empresas',
                'actions' => array('create', 'read', 'update', 'delete')
            ),
            'motoristas' => array(
                'label' => 'Motoristas',
                'actions' => array('create', 'read', 'update', 'delete')
            ),
            'veiculos' => array(
                'label' => 'Veículos',
                'actions' => array('create', 'read', 'update', 'delete')
            ),
            'passageiros' => array(
                'label' => 'Passageiros',
                'actions' => array('create', 'read', 'update', 'delete')
            ),
            'rotas' => array(
                'label' => 'Rotas',
                'actions' => array('create', 'read', 'update', 'delete')
            ),
            'orcamentos' => array(
                'label' => 'Orçamentos',
                'actions' => array('create', 'read', 'update', 'delete')
            ),
            'dashboard' => array(
                'label' => 'Dashboard',
                'actions' => array('read')
            ),
            'relatorios' => array(
                'label' => 'Relatórios',
                'actions' => array('read')
            )
        );
    }
    
    public static function create_profile($name, $description, $permissions)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_profiles';
        
        $result = $wpdb->insert($table_name, array(
            'name' => $name,
            'description' => $description,
            'permissions' => json_encode($permissions)
        ));
        
        return $result !== false ? $wpdb->insert_id : false;
    }
    
    public static function update_profile($id, $name, $description, $permissions)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_profiles';
        
        $result = $wpdb->update($table_name, array(
            'name' => $name,
            'description' => $description,
            'permissions' => json_encode($permissions)
        ), array('id' => $id));
        
        return $result !== false;
    }
    
    public static function delete_profile($id)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_profiles';
        
        // Check if profile is in use
        $users_table = $wpdb->prefix . 'car_drive_user_profiles';
        $in_use = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $users_table WHERE profile_id = %d",
            $id
        ));
        
        if ($in_use > 0) {
            return array(
                'success' => false,
                'message' => 'Não é possível deletar perfil em uso por usuários'
            );
        }
        
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        return array(
            'success' => $result !== false,
            'message' => $result !== false ? 'Perfil deletado com sucesso' : 'Erro ao deletar perfil'
        );
    }
    
    public static function get_all_profiles()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_profiles';
        
        return $wpdb->get_results("SELECT * FROM $table_name ORDER BY name ASC");
    }
    
    public static function get_profile($id)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_profiles';
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $id
        ));
    }
}
