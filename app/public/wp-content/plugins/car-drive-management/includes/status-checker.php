<?php
/**
 * Car Drive - Status Checker
 */

if (!defined("ABSPATH")) {
    exit;
}

function car_drive_check_responsive_status() {
    $status = array(
        "css_responsive" => file_exists(plugin_dir_path(__FILE__) . "../assets/css/main-responsive.css"),
        "js_mobile" => file_exists(plugin_dir_path(__FILE__) . "../assets/js/mobile-functions.js"),
        "php_dashboard" => file_exists(plugin_dir_path(__FILE__) . "dashboard-responsive.php")
    );
    
    return $status;
}