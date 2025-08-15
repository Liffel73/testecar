<?php
/**
 * Template: Editar Motorista - Redirecionamento para create.php
 * Este template redireciona para create.php que já trata edição
 */

// Pegar ID do motorista da URL
$motorista_id = get_query_var('car_drive_id');

if (empty($motorista_id)) {
    wp_die('ID do motorista não informado');
}

// Incluir o template create.php que já tem lógica de edição
include CAR_DRIVE_PLUGIN_PATH . 'templates/motoristas/create.php';
