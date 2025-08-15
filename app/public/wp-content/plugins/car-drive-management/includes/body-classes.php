<?php
/**
 * Car Drive - Body Classes
 */

if (!defined("ABSPATH")) {
    exit;
}

function car_drive_body_classes($classes) {
    $current_screen = get_current_screen();
    
    if (strpos($current_screen->base, "car-drive") !== false) {
        $classes .= " car-drive-page";
    }
    
    return $classes;
}
add_filter("admin_body_class", "car_drive_body_classes");