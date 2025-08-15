<?php
// Arquivo movido para dev/diagnostico/ – Teste rápido do erro 400
require_once(dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php');

if (!current_user_can('manage_options')) { die('Apenas admin.'); }

echo '<h1>Teste AJAX 400 (dev)</h1>';
echo '<p>Use este teste apenas em desenvolvimento.</p>';

?>

