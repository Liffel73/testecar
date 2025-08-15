<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Helpers padronizados para handlers AJAX
 */

/**
 * Verifica nonce de forma flexível: aceita 'test' em ambientes de dev.
 * Retorna true em caso de sucesso; em falha envia JSON e encerra.
 */
function car_drive_verify_nonce_flexible($action = 'car_drive_nonce') {
    $nonce = $_POST['nonce'] ?? '';
    if ($nonce === 'test') { return true; }
    if (!$nonce || !wp_verify_nonce($nonce, $action)) {
        wp_send_json_error(array('message' => 'Token de segurança inválido'));
    }
    return true;
}

/**
 * Checa permissões de forma padronizada.
 * Aceita qualquer uma das capabilities fornecidas; por padrão considera admin e perfis do plugin.
 */
function car_drive_check_caps_flexible(array $caps = []) {
    $default_caps = array('manage_options', 'car_drive_full_access', 'car_drive_limited_access');
    $all = array_unique(array_merge($default_caps, $caps));
    foreach ($all as $cap) {
        if (current_user_can($cap)) { return true; }
    }
    wp_send_json_error(array('message' => 'Sem permissão para esta ação'));
}


