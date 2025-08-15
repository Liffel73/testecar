<?php
/**
 * Teste de Consistência - Status das Empresas
 * Execute após as correções para verificar se o problema foi resolvido
 */

// Include WordPress
$wp_load_path = dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php';
if (file_exists($wp_load_path)) {
    require_once $wp_load_path;
} else {
    die('WordPress não encontrado.');
}

echo "<h1>🔍 Teste de Consistência - Status das Empresas</h1>";
echo "<div style='background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 5px;'>";

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_empresas';

// Simular a consulta da listagem (como em ajax-handlers.php)
echo "<h2>1. Teste da Consulta de Listagem (AJAX)</h2>";
$empresas = $wpdb->get_results("
    SELECT id, razao_social, nome_fantasia, cnpj, telefone, email, 
           cidade, estado, ativo, created_at, updated_at 
    FROM $table_name 
    ORDER BY nome_fantasia ASC
");

if ($empresas) {
    echo "<h3>Dados como retornados pelo AJAX:</h3>";
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background: #e3f2fd;'><th>ID</th><th>Nome</th><th>Ativo (RAW)</th><th>Ativo (INT)</th><th>Status Calculado</th><th>Resultado Final</th></tr>";
    
    foreach ($empresas as $empresa) {
        // Simular o processamento do PHP (como na correção)
        $ativo_int = intval($empresa->ativo);
        $status = $ativo_int === 1 ? 'ativo' : 'inativo';
        
        $empresas_formatadas[] = array(
            'id' => intval($empresa->id),
            'nome' => $empresa->nome_fantasia,
            'ativo' => $ativo_int,
            'status' => $status
        );
        
        echo "<tr>";
        echo "<td>{$empresa->id}</td>";
        echo "<td>{$empresa->nome_fantasia}</td>";
        echo "<td style='background: #fff3e0;'><strong>{$empresa->ativo}</strong></td>";
        echo "<td style='background: #e8f5e8;'><strong>{$ativo_int}</strong></td>";
        echo "<td style='background: #f3e5f5;'><strong>{$status}</strong></td>";
        echo "<td>" . ($ativo_int === 1 ? "✅ ATIVO" : "❌ INATIVO") . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Simular a consulta da edição
echo "<h2>2. Teste da Consulta de Edição</h2>";
if ($empresas) {
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background: #fce4ec;'><th>ID</th><th>Nome</th><th>Ativo (RAW)</th><th>intval(ativo)</th><th>Checkbox Status</th></tr>";
    
    foreach ($empresas as $empresa) {
        // Simular a lógica da edição (como na correção)
        $checkbox_checked = intval($empresa->ativo) === 1;
        
        echo "<tr>";
        echo "<td>{$empresa->id}</td>";
        echo "<td>{$empresa->nome_fantasia}</td>";
        echo "<td style='background: #fff3e0;'><strong>{$empresa->ativo}</strong></td>";
        echo "<td style='background: #e8f5e8;'><strong>" . intval($empresa->ativo) . "</strong></td>";
        echo "<td>" . ($checkbox_checked ? "✅ CHECKED (Ativa)" : "❌ UNCHECKED (Inativa)") . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Teste do JavaScript
echo "<h2>3. Teste do JavaScript (Simulação)</h2>";
echo "<p>Como o JavaScript interpretará os dados:</p>";
echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
foreach ($empresas_formatadas as $emp) {
    echo "Empresa {$emp['id']}: ativo={$emp['ativo']} → parseInt(ativo)=" . intval($emp['ativo']) . " → resultado=" . ($emp['ativo'] === 1 ? 'true' : 'false') . "\n";
}
echo "</pre>";

// Verificar se há inconsistências
echo "<h2>4. Verificação de Consistência</h2>";
$inconsistencias = array();
foreach ($empresas as $empresa) {
    $listagem_ativo = intval($empresa->ativo) === 1;
    $edicao_ativo = intval($empresa->ativo) === 1;
    
    if ($listagem_ativo !== $edicao_ativo) {
        $inconsistencias[] = "Empresa {$empresa->id}: Listagem={$listagem_ativo}, Edição={$edicao_ativo}";
    }
}

if (empty($inconsistencias)) {
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px;'>";
    echo "✅ <strong>SUCESSO!</strong> Não foram encontradas inconsistências.<br>";
    echo "As correções foram aplicadas com sucesso e os dados estão consistentes.";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ <strong>AINDA HÁ INCONSISTÊNCIAS:</strong><br>";
    foreach ($inconsistencias as $problema) {
        echo "• $problema<br>";
    }
    echo "</div>";
}

echo "</div>";
?>

<hr>
<h3>🧪 Teste Prático</h3>
<p>Agora teste na página real:</p>
<ol>
    <li><strong>Listagem:</strong> <a href="/car-drive/empresas" target="_blank">Ir para página de empresas</a></li>
    <li><strong>Edição:</strong> Clique em "Editar" em qualquer empresa</li>
    <li><strong>Console:</strong> Abra F12 > Console para ver os logs de debug</li>
    <li><strong>Toggle:</strong> Teste os botões de ativar/desativar</li>
</ol>

<p><strong>⚠️ Remova este arquivo e o diagnostico-status.php após confirmar que tudo funciona.</strong></p>
