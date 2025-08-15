<?php
/**
 * Car Drive - Enqueue Responsivo Corrigido
 * Versão limpa sem conflitos
 */

if (!defined("ABSPATH")) {
    exit;
}

function car_drive_enqueue_all_assets() {
    // Restringir ao frontend das páginas do Car Drive
    if (is_admin() || strpos($_SERVER["REQUEST_URI"] ?? '', '/car-drive/') === false) {
        return;
    }

    // URLs e versão
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    $version = defined("CAR_DRIVE_VERSION") ? CAR_DRIVE_VERSION : time();
    
    // CSS Principal
    wp_enqueue_style(
        "car-drive-main",
        $plugin_url . "assets/css/main.css",
        array(),
        $version
    );
    
    // CSS de Estilos Customizados (tabelas, status, etc)
    wp_enqueue_style(
        "car-drive-styles",
        $plugin_url . "assets/car-drive-styles.css",
        array("car-drive-main"),
        $version . ".2"
    );
    
    // CSS Responsivo
    wp_enqueue_style(
        "car-drive-responsive",
        $plugin_url . "assets/css/main-responsive.css",
        array("car-drive-main"),
        $version
    );
    
    // CSS de correção global para botões
    wp_enqueue_style(
        "car-drive-global-button-fix",
        $plugin_url . "assets/css/global-button-fix.css",
        array("car-drive-main"),
        $version . ".1"
    );
    
    // CSS do Header Moderno (DEVE SER O ÚLTIMO para sobrescrever outros)
    wp_enqueue_style(
        "car-drive-header-modern",
        $plugin_url . "assets/css/header-modern.css",
        array("car-drive-main", "car-drive-responsive"),
        $version . ".header.final"
    );
    
    // CSS de correções específicas do mobile header (DESATIVADO para evitar MIME/404)
    // CSS para corrigir ícone duplicado (DESATIVADO)
    
    // CSS de correções de cores e espaçamento - DESATIVADO TEMPORARIAMENTE
    /*
    wp_enqueue_style(
        "car-drive-color-fixes",
        $plugin_url . "assets/css/color-fixes.css",
        array("car-drive-main"),
        time() . ".colors.global"
    );
    */
    
    // CSS de correção para botões da tabela - DESATIVADO
    /*
    wp_enqueue_style(
        "car-drive-table-buttons-fix",
        $plugin_url . "assets/css/table-buttons-fix.css",
        array("car-drive-main", "car-drive-color-fixes"),
        time() . ".buttons.fix"
    );
    */
    
    // CSS FORÇADO para correção definitiva dos botões - DESATIVADO TEMPORARIAMENTE
    /*
    wp_enqueue_style(
        "car-drive-force-button-colors",
        $plugin_url . "assets/css/force-button-colors.css",
        array(),
        time() . ".force.final",
        "all"
    );
    */
    
    // CSS para remover azul dos botões - DESATIVADO TEMPORARIAMENTE
    /*
    wp_enqueue_style(
        "car-drive-remove-blue-buttons",
        $plugin_url . "assets/css/remove-blue-buttons.css",
        array(),
        time() . ".remove.blue",
        "all"
    );
    */
    
    // CSS com hack visual para botões (NUCLEAR OPTION) - DESATIVADO, estava quebrando ícones
    /*
    wp_enqueue_style(
        "car-drive-visual-hack-buttons",
        $plugin_url . "assets/css/visual-hack-buttons.css",
        array(),
        time() . ".visual.hack",
        "all"
    );
    */
    
    // CSS para corrigir ícones dos botões - DESATIVADO
    /*
    wp_enqueue_style(
        "car-drive-fix-button-icons",
        $plugin_url . "assets/css/fix-button-icons.css",
        array(),
        time() . ".fix.icons",
        "all"
    );
    */
    
    // CSS para corrigir emojis dos botões - DESATIVADO
    /*
    wp_enqueue_style(
        "car-drive-fix-emoji-buttons",
        $plugin_url . "assets/css/fix-emoji-buttons.css",
        array(),
        time() . ".fix.emoji",
        "all"
    );
    */
    
    // CSS SIMPLES para corrigir botões
    wp_enqueue_style(
        "car-drive-simple-button-fix",
        $plugin_url . "assets/css/simple-button-fix.css",
        array(),
        time() . ".simple",
        "all"
    );
    
    // CSS para filtros responsivos
    wp_enqueue_style(
        "car-drive-filters-responsive",
        $plugin_url . "assets/css/filters-responsive.css",
        array("car-drive-main"),
        time() . ".filters",
        "all"
    );
    
    // CSS específico para filtros de empresas
    if (strpos($_SERVER["REQUEST_URI"] ?? "", "empresas") !== false) {
        wp_enqueue_style(
            "car-drive-filters-empresas",
            $plugin_url . "assets/css/filters-empresas.css",
            array("car-drive-filters-responsive"),
            time() . ".empresas",
            "all"
        );
    }
    
    // CSSs de menu mobile (DESATIVADOS para evitar MIME/404)
    
    // CSS do Dashboard
    if (strpos($_SERVER["REQUEST_URI"] ?? "", "dashboard") !== false) {
        wp_enqueue_style(
            "car-drive-dashboard",
            $plugin_url . "assets/css/dashboard.css",
            array("car-drive-main"),
            $version
        );
    }
    
    // CSS de correção para botões de ação rápida
    if (strpos($_SERVER["REQUEST_URI"] ?? "", "empresas/view") !== false || 
        strpos($_SERVER["REQUEST_URI"] ?? "", "empresas/") !== false) {
        // CSS final para view de empresas
        wp_enqueue_style(
            "car-drive-empresa-view-final",
            $plugin_url . "assets/css/empresa-view-final.css",
            array("car-drive-main", "car-drive-responsive"),
            $version . ".2"
        );
        
        // CSS único e final para quick actions
        wp_enqueue_style(
            "car-drive-quick-actions-centered-final",
            $plugin_url . "assets/css/quick-actions-centered-final.css",
            array("car-drive-main"),
            time() . ".clean"
        );
    }
    
    // JavaScript Principal
    wp_enqueue_script(
        "car-drive-main",
        $plugin_url . "assets/js/combined.min.js",
        array("jquery"),
        $version,
        true
    );
    // Evitar erro de init quando módulos não existem
    wp_add_inline_script(
        "car-drive-main",
        "window.CarDrive=window.CarDrive||{};\nwindow.CarDrive.masks=window.CarDrive.masks||{init:function(){}};\nwindow.CarDrive.cep=window.CarDrive.cep||{init:function(){}};",
        "before"
    );
    
    // JavaScript do Header Moderno
    wp_enqueue_script(
        "car-drive-header-modern",
        $plugin_url . "assets/js/header-modern.js",
        array("jquery"),
        $version . ".header",
        true
    );
    
    // JavaScript para corrigir ícone duplicado (DESATIVADO)
    
    // JavaScript para filtros responsivos
    wp_enqueue_script(
        "car-drive-filters-responsive",
        $plugin_url . "assets/js/filters-responsive.js",
        array(),
        time() . ".filters",
        true
    );
    
    // DEBUG: Script para debug do menu mobile (DESATIVADO)
    
    // Localização de scripts
    wp_localize_script("car-drive-main", "carDriveAjax", array(
        "ajax_url" => admin_url("admin-ajax.php"),
        "nonce" => wp_create_nonce("car_drive_nonce"),
        "user_id" => get_current_user_id(),
        "plugin_url" => $plugin_url,
        "version" => $version,
        "debug" => WP_DEBUG,
        "strings" => array(
            "error" => __("Ocorreu um erro.", "car-drive"),
            "success" => __("Operação realizada com sucesso.", "car-drive"),
            "confirm_delete" => __("Tem certeza que deseja excluir?", "car-drive"),
            "loading" => __("Carregando...", "car-drive")
        )
    ));
    
    // JavaScript forçado para corrigir cores dos botões - DESATIVADO
    /*
    wp_enqueue_script(
        "car-drive-force-button-colors",
        $plugin_url . "assets/js/force-button-colors.js",
        array(),
        time() . ".force",
        true
    );
    */
    
    // Definir ajaxurl globalmente (compatibilidade)
    wp_add_inline_script("car-drive-main", "
        if (typeof ajaxurl === 'undefined') {
            var ajaxurl = '" . admin_url("admin-ajax.php") . "';
        }
    ", "before");
}

// Remover enqueues antigos
remove_action("wp_enqueue_scripts", "car_drive_enqueue_responsive_assets", 10);
remove_action("wp_enqueue_scripts", "car_drive_enqueue_mobile_assets", 999);
remove_action("admin_enqueue_scripts", "car_drive_enqueue_responsive_assets", 10);
remove_action("admin_enqueue_scripts", "car_drive_enqueue_mobile_assets", 999);

// Adicionar novo enqueue somente no frontend
add_action("wp_enqueue_scripts", "car_drive_enqueue_all_assets", 20);