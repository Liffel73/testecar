<?php
// Arquivo movido para dev/diagnostico/ – diagnóstico de toggle de rotas
require_once(dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php');

echo '<h1>Diagnóstico rápido – Toggle de Rotas</h1>';

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_rotas';
$total = (int)$wpdb->get_var("SELECT COUNT(*) FROM $table_name");
echo "Total de rotas: <strong>{$total}</strong><br>";

$exists = has_action('wp_ajax_car_drive_toggle_rota_status');
echo 'Handler car_drive_toggle_rota_status: ' . ($exists ? '✅ Registrado' : '❌ Não encontrado');

?>

