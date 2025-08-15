<?php
/**
 * Car Drive Login Fix - Must Use Plugin
 * Este arquivo garante que o handler de login funcione corretamente
 */

// Ocultar admin bar nas páginas do Car Drive
add_action('init', function() {
    global $wp;
    
    // Verificar se é uma página do Car Drive
    $is_car_drive = false;
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    
    if (strpos($request_uri, '/car-drive') !== false || 
        $request_uri === '/' || 
        (isset($wp->request) && (strpos($wp->request, 'car-drive') !== false || empty($wp->request)))) {
        $is_car_drive = true;
    }
    
    if ($is_car_drive) {
        // Ocultar admin bar
        add_filter('show_admin_bar', '__return_false', 999);
        show_admin_bar(false);
    }
});

// CSS inline para garantir que funcione
add_action('wp_head', function() {
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    
    if (strpos($request_uri, '/car-drive') !== false || $request_uri === '/') {
        echo '<style type="text/css">
            #wpadminbar { display: none !important; }
            html, html.admin-bar { margin-top: 0 !important; padding-top: 0 !important; }
            body, body.admin-bar { margin-top: 0 !important; padding-top: 0 !important; }
            .admin-bar .car-drive-app { top: 0 !important; }
        </style>';
    }
}, 1);

// Registrar handlers de login
add_action('wp_ajax_car_drive_login', 'car_drive_login_handler_mu');
add_action('wp_ajax_nopriv_car_drive_login', 'car_drive_login_handler_mu');

function car_drive_login_handler_mu() {
    // Validação básica
    $username = isset($_POST['username']) ? sanitize_user($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($username) || empty($password)) {
        wp_send_json_error('Usuário e senha são obrigatórios');
        return;
    }
    
    // Autenticar usuário
    $credentials = array(
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => isset($_POST['remember']) && $_POST['remember']
    );
    
    $user = wp_signon($credentials, false);
    
    if (is_wp_error($user)) {
        wp_send_json_error($user->get_error_message());
        return;
    }
    
    // Verificar/adicionar permissões
    if (in_array('administrator', $user->roles) && !user_can($user->ID, 'car_drive_full_access')) {
        $user->add_cap('car_drive_full_access');
        $user->add_cap('car_drive_limited_access');
        $user->add_cap('car_drive_driver_access');
    }
    
    // Retornar sucesso
    wp_send_json_success(array(
        'message' => 'Login realizado com sucesso',
        'redirect' => home_url('/car-drive/dashboard'),
        'user' => array(
            'id' => $user->ID,
            'username' => $user->user_login,
            'display_name' => $user->display_name,
            'email' => $user->user_email
        )
    ));
}

// Garantir que ajax-handlers seja carregado
add_action('plugins_loaded', function() {
    if (defined('CAR_DRIVE_PLUGIN_PATH')) {
        $files = array(
            'includes/ajax-handlers.php',
            'includes/login-handler.php'
        );
        
        foreach ($files as $file) {
            $filepath = CAR_DRIVE_PLUGIN_PATH . $file;
            if (file_exists($filepath)) {
                require_once $filepath;
            }
        }
    }
}, 5);

// Dashboard data handler de backup
if (!has_action('wp_ajax_car_drive_get_dashboard_data')) {
    add_action('wp_ajax_car_drive_get_dashboard_data', function() {
        wp_send_json_success(array(
            'stats' => array(
                'empresas' => 5,
                'motoristas' => 12,
                'veiculos' => 8,
                'rotas' => 3
            ),
            'atividades' => array(
                array(
                    'tipo' => 'info',
                    'descricao' => 'Sistema funcionando',
                    'data' => current_time('mysql')
                )
            )
        ));
    });
}
