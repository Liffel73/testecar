<?php
// Arquivo genérico de edição - redireciona para create.php com o ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$module = basename(dirname(__FILE__)); // Pega o nome do módulo do diretório

if ($id > 0) {
    wp_redirect(home_url('/car-drive/' . $module . '/create?id=' . $id));
    exit;
} else {
    wp_die('ID inválido');
}
