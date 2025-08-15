<?php
/**
 * Diagnóstico de Status das Empresas (movido para dev/)
 */

require_once(dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php');

echo "<h1>🔍 Diagnóstico - Status das Empresas</h1>";
echo "<div style='background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 5px;'>";

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_empresas';

if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
    echo "❌ Tabela '$table_name' não existe";
    exit;
}

$columns = $wpdb->get_results("DESCRIBE $table_name");
$has_ativo = array_reduce($columns, function($carry, $c){ return $carry || $c->Field === 'ativo'; }, false);
echo $has_ativo ? "✅ Coluna 'ativo' encontrada<br>" : "❌ Coluna 'ativo' não existe<br>";

$empresas = $wpdb->get_results("SELECT id, razao_social, nome_fantasia, ativo FROM $table_name ORDER BY id");
if ($empresas) {
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Nome</th><th>Ativo (RAW)</th><th>Interpretação</th></tr>";
    foreach ($empresas as $empresa) {
        $status_list = $empresa->ativo == 1 ? 'Ativo' : 'Inativo';
        echo "<tr>";
        echo "<td>{$empresa->id}</td>";
        echo "<td>{$empresa->nome_fantasia}</td>";
        echo "<td><strong>{$empresa->ativo}</strong></td>";
        echo "<td>{$status_list}</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "</div>";
?>


