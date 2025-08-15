<?php
/**
 * Login Handler - Integração com WordPress Users
 * Car Drive Management System
 */

if (!defined('ABSPATH')) {
    exit;
}

// Registrar handlers de login AJAX
add_action('wp_ajax_car_drive_login', 'car_drive_handle_login');
add_action('wp_ajax_nopriv_car_drive_login', 'car_drive_handle_login');

/**
 * Processar login via AJAX
 */
function car_drive_handle_login() {
    // Verificar se os dados foram enviados
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        wp_send_json_error('Dados de login incompletos');
        return;
    }
    
    // Incluir a classe de autenticação
    require_once CAR_DRIVE_PLUGIN_PATH . 'includes/class-auth.php';
    
    // Processar login
    $username = sanitize_user($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) && $_POST['remember'] == '1';
    
    // Usar a classe CarDriveAuth para fazer o login
    $result = CarDriveAuth::login_user($username, $password, $remember);
    
    if ($result['success']) {
        wp_send_json_success([
            'message' => $result['message'],
            'redirect' => $result['redirect'],
            'user' => $result['user']
        ]);
    } else {
        wp_send_json_error($result['message']);
    }
}

/**
 * Adicionar capabilities do Car Drive aos roles do WordPress
 */
function car_drive_add_capabilities() {
    // Obter o role de administrator
    $admin_role = get_role('administrator');
    
    if ($admin_role) {
        // Adicionar todas as capabilities do Car Drive ao admin
        $admin_role->add_cap('car_drive_full_access');
        $admin_role->add_cap('car_drive_limited_access');
        $admin_role->add_cap('car_drive_driver_access');
    }
    
    // Criar um novo role específico para o Car Drive (opcional)
    add_role('car_drive_manager', 'Gerente Car Drive', [
        'read' => true,
        'car_drive_full_access' => true
    ]);
    
    add_role('car_drive_operator', 'Operador Car Drive', [
        'read' => true,
        'car_drive_limited_access' => true
    ]);
    
    add_role('car_drive_driver', 'Motorista Car Drive', [
        'read' => true,
        'car_drive_driver_access' => true
    ]);
}

// Executar ao ativar o plugin
register_activation_hook(CAR_DRIVE_PLUGIN_PATH . 'car-drive-management.php', 'car_drive_add_capabilities');

/**
 * Criar usuário de teste (apenas para desenvolvimento)
 */
function car_drive_create_test_users() {
    // Verificar se os usuários já existem
    if (!username_exists('gerente_cardrive')) {
        $user_id = wp_create_user('gerente_cardrive', 'senha123!', 'gerente@cardrive.local');
        if (!is_wp_error($user_id)) {
            $user = new WP_User($user_id);
            $user->set_role('car_drive_manager');
        }
    }
    
    if (!username_exists('motorista_cardrive')) {
        $user_id = wp_create_user('motorista_cardrive', 'senha123!', 'motorista@cardrive.local');
        if (!is_wp_error($user_id)) {
            $user = new WP_User($user_id);
            $user->set_role('car_drive_driver');
        }
    }
}

// Remover esta linha em produção - apenas para testes
add_action('init', 'car_drive_create_test_users');

/**
 * Verificar e corrigir capabilities do usuário atual
 */
function car_drive_check_user_capabilities() {
    $current_user = wp_get_current_user();
    
    if ($current_user->ID > 0) {
        // Se for admin, garantir que tem acesso total
        if (in_array('administrator', $current_user->roles)) {
            $current_user->add_cap('car_drive_full_access');
        }
    }
}
add_action('init', 'car_drive_check_user_capabilities');

/**
 * Shortcode para exibir status de login
 */
function car_drive_login_status_shortcode() {
    if (is_user_logged_in()) {
        $current_user = wp_get_current_user();
        $output = '<div class="car-drive-login-status">';
        $output .= '<p>Usuário logado: <strong>' . esc_html($current_user->display_name) . '</strong></p>';
        
        // Verificar capabilities
        $capabilities = [];
        if (current_user_can('car_drive_full_access')) {
            $capabilities[] = 'Acesso Total';
        }
        if (current_user_can('car_drive_limited_access')) {
            $capabilities[] = 'Acesso Limitado';
        }
        if (current_user_can('car_drive_driver_access')) {
            $capabilities[] = 'Acesso Motorista';
        }
        
        if (!empty($capabilities)) {
            $output .= '<p>Permissões: ' . implode(', ', $capabilities) . '</p>';
        } else {
            $output .= '<p>Sem permissões do Car Drive</p>';
        }
        
        $output .= '</div>';
        return $output;
    } else {
        return '<p>Nenhum usuário logado</p>';
    }
}
add_shortcode('car_drive_status', 'car_drive_login_status_shortcode');
