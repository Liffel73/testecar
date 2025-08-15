<?php
/**
 * Enqueue mínimo - apenas para corrigir rotas, sem interferir com CSS
 */

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function() {
    // SÓ carregar se estivermos na página de rotas
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/rotas') !== false) {
        wp_enqueue_script(
            'car-drive-minimal-rotas-fix',
            plugin_dir_url(dirname(__FILE__)) . 'assets/js/minimal-rotas-fix.js',
            ['jquery'],
            time(),
            true
        );
    }
}, 999); // Prioridade alta para carregar por último
