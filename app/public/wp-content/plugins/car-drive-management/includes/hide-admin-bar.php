<?php
/**
 * Hide Admin Bar on Car Drive Pages
 * Este arquivo garante que a barra de administração seja ocultada
 */

// Hook para ocultar admin bar nas páginas do Car Drive
add_action('init', function() {
    // Verificar se estamos em uma página do Car Drive
    global $wp;
    
    if (isset($wp->request) && (strpos($wp->request, 'car-drive') !== false || empty($wp->request))) {
        // Ocultar admin bar
        add_filter('show_admin_bar', '__return_false');
    }
});

// Adicionar CSS inline como fallback
add_action('wp_head', function() {
    global $wp;
    
    // Verificar se estamos em uma página do Car Drive
    if (isset($wp->request) && (strpos($wp->request, 'car-drive') !== false || empty($wp->request))) {
        ?>
        <style type="text/css">
            /* Hide WordPress Admin Bar on Car Drive pages */
            #wpadminbar {
                display: none !important;
            }
            
            /* Reset body margin */
            html {
                margin-top: 0 !important;
            }
            
            body {
                margin-top: 0 !important;
            }
            
            /* Fix for any admin bar related spacing */
            .admin-bar #wpadminbar {
                display: none !important;
            }
            
            html.admin-bar {
                margin-top: 0 !important;
            }
            
            body.admin-bar {
                margin-top: 0 !important;
            }
        </style>
        <?php
    }
}, 999);

// Hook adicional para template_redirect
add_action('template_redirect', function() {
    global $wp;
    
    if (isset($wp->request) && (strpos($wp->request, 'car-drive') !== false || empty($wp->request))) {
        // Forçar remoção da admin bar
        show_admin_bar(false);
        
        // Remover classes CSS da admin bar
        add_filter('body_class', function($classes) {
            // Remove admin-bar class
            $classes = array_diff($classes, array('admin-bar'));
            return $classes;
        });
        
        // Remover admin bar CSS e JS
        add_action('wp_enqueue_scripts', function() {
            wp_dequeue_style('admin-bar');
            wp_dequeue_script('admin-bar');
        }, 999);
    }
});

// Para páginas de login do Car Drive
add_action('wp_head', function() {
    if (is_page('car-drive/login') || is_page('car-drive')) {
        ?>
        <style type="text/css">
            #wpadminbar { display: none !important; }
            html { margin-top: 0 !important; }
            body { margin-top: 0 !important; }
        </style>
        <?php
    }
}, 1);
