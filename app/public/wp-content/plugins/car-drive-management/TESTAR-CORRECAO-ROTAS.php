<?php
/**
 * TESTAR CORREÇÃO DE ROTAS - Verificação Automática
 * Execute para verificar se a correção está funcionando
 */

if (!defined('ABSPATH')) {
    $wp_config_path = dirname(__FILE__) . '/../../../wp-config.php';
    if (file_exists($wp_config_path)) {
        require_once $wp_config_path;
    } else {
        die('WordPress não encontrado');
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Teste da Correção de Rotas - Car Drive</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 5px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin: 5px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 5px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; margin: 5px 0; }
        .stats { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        ul, ol { margin-left: 20px; }
        .test-result { margin: 10px 0; padding: 8px; border-left: 4px solid #ccc; }
    </style>
</head>
<body>

<h1>🧪 Teste da Correção de Rotas</h1>
<p><em>Executado em: <?php echo date('Y-m-d H:i:s'); ?></em></p>

<?php

$status = array('passed' => 0, 'failed' => 0, 'warnings' => 0);

// =====================================================
// TESTE 1: VERIFICAR SE A CORREÇÃO FOI INCLUÍDA
// =====================================================

echo "<h3>1️⃣ Verificando se correção foi incluída...</h3>";

$main_file = __DIR__ . '/car-drive-management.php';
$correcao_file = __DIR__ . '/CORRECAO-DEFINITIVA-ROTAS-DUPLICACAO.php';

if (file_exists($correcao_file)) {
    echo "<div class='success'>✅ Arquivo de correção existe</div>";
    $status['passed']++;
} else {
    echo "<div class='error'>❌ Arquivo de correção NÃO existe</div>";
    $status['failed']++;
}

if (file_exists($main_file)) {
    $main_content = file_get_contents($main_file);
    if (strpos($main_content, 'CORRECAO-DEFINITIVA-ROTAS-DUPLICACAO.php') !== false) {
        echo "<div class='success'>✅ Correção incluída no arquivo principal</div>";
        $status['passed']++;
    } else {
        echo "<div class='warning'>⚠️ Correção NÃO incluída no arquivo principal</div>";
        $status['warnings']++;
    }
} else {
    echo "<div class='error'>❌ Arquivo principal não encontrado</div>";
    $status['failed']++;
}

// =====================================================
// TESTE 2: VERIFICAR HANDLERS AJAX
// =====================================================

echo "<h3>2️⃣ Verificando handlers AJAX...</h3>";

global $wp_filter;

$actions_to_check = array(
    'wp_ajax_car_drive_toggle_rota_status',
    'wp_ajax_car_drive_save_rota'
);

foreach ($actions_to_check as $action) {
    if (isset($wp_filter[$action])) {
        $count = count($wp_filter[$action]->callbacks);
        if ($count === 1) {
            echo "<div class='success'>✅ {$action}: 1 handler (correto)</div>";
            $status['passed']++;
        } else {
            echo "<div class='warning'>⚠️ {$action}: {$count} handlers (pode haver duplicação)</div>";
            $status['warnings']++;
        }
    } else {
        echo "<div class='error'>❌ {$action}: nenhum handler registrado</div>";
        $status['failed']++;
    }
}

// =====================================================
// TESTE 3: VERIFICAR ESTRUTURA DO BANCO
// =====================================================

echo "<h3>3️⃣ Verificando banco de dados...</h3>";

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_rotas';

$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;

if ($table_exists) {
    echo "<div class='success'>✅ Tabela de rotas existe</div>";
    $status['passed']++;
    
    // Verificar estrutura
    $columns = $wpdb->get_results("DESCRIBE $table_name");
    $required_columns = array('id', 'origem', 'destino', 'status', 'created_at', 'updated_at');
    $existing_columns = array();
    foreach ($columns as $column) {
        $existing_columns[] = $column->Field;
    }
    
    $missing_columns = array_diff($required_columns, $existing_columns);
    if (empty($missing_columns)) {
        echo "<div class='success'>✅ Estrutura da tabela está correta</div>";
        $status['passed']++;
    } else {
        echo "<div class='warning'>⚠️ Colunas faltando: " . implode(', ', $missing_columns) . "</div>";
        $status['warnings']++;
    }
    
    // Verificar duplicatas
    $duplicates = $wpdb->get_results("
        SELECT origem, destino, data_hora, COUNT(*) as count 
        FROM $table_name 
        GROUP BY origem, destino, data_hora 
        HAVING COUNT(*) > 1
        LIMIT 5
    ");
    
    if (empty($duplicates)) {
        echo "<div class='success'>✅ Nenhuma duplicata encontrada</div>";
        $status['passed']++;
    } else {
        echo "<div class='warning'>⚠️ " . count($duplicates) . " possíveis duplicatas encontradas</div>";
        $status['warnings']++;
    }
    
} else {
    echo "<div class='error'>❌ Tabela de rotas NÃO existe</div>";
    $status['failed']++;
}

// =====================================================
// TESTE 4: VERIFICAR MIME TYPES
// =====================================================

echo "<h3>4️⃣ Verificando MIME types...</h3>";

$htaccess_file = __DIR__ . '/assets/.htaccess';
if (file_exists($htaccess_file)) {
    $htaccess_content = file_get_contents($htaccess_file);
    if (strpos($htaccess_content, 'AddType text/css .css') !== false) {
        echo "<div class='success'>✅ .htaccess configurado para MIME types corretos</div>";
        $status['passed']++;
    } else {
        echo "<div class='warning'>⚠️ .htaccess existe mas não tem configuração de MIME types</div>";
        $status['warnings']++;
    }
} else {
    echo "<div class='warning'>⚠️ .htaccess para assets não encontrado</div>";
    $status['warnings']++;
}

// =====================================================
// TESTE 5: VERIFICAR ARQUIVOS CSS/JS
// =====================================================

echo "<h3>5️⃣ Verificando assets...</h3>";

$assets_to_check = array(
    'assets/js/rotas.js',
    'assets/css/rotas-styles.css',
    'assets/js/combined.min.js'
);

foreach ($assets_to_check as $asset) {
    $asset_path = __DIR__ . '/' . $asset;
    if (file_exists($asset_path)) {
        echo "<div class='success'>✅ {$asset} existe</div>";
        $status['passed']++;
    } else {
        echo "<div class='warning'>⚠️ {$asset} não encontrado</div>";
        $status['warnings']++;
    }
}

// =====================================================
// TESTE 6: VERIFICAR FUNÇÕES
// =====================================================

echo "<h3>6️⃣ Testando funções...</h3>";

if (function_exists('car_drive_toggle_status_unico')) {
    echo "<div class='success'>✅ Função car_drive_toggle_status_unico existe</div>";
    $status['passed']++;
} else {
    echo "<div class='error'>❌ Função car_drive_toggle_status_unico NÃO encontrada</div>";
    $status['failed']++;
}

if (function_exists('car_drive_save_rota_unico')) {
    echo "<div class='success'>✅ Função car_drive_save_rota_unico existe</div>";
    $status['passed']++;
} else {
    echo "<div class='error'>❌ Função car_drive_save_rota_unico NÃO encontrada</div>";
    $status['failed']++;
}

// =====================================================
// TESTE 7: VERIFICAR LOGS
// =====================================================

echo "<h3>7️⃣ Verificando logs...</h3>";

$log_file = __DIR__ . '/logs/car-drive.log';
if (file_exists($log_file)) {
    $log_content = file_get_contents($log_file);
    if (strpos($log_content, 'Car Drive: Correção definitiva') !== false) {
        echo "<div class='success'>✅ Logs da correção encontrados</div>";
        $status['passed']++;
    } else {
        echo "<div class='info'>ℹ️ Logs existem mas não há registros da correção</div>";
    }
} else {
    echo "<div class='info'>ℹ️ Arquivo de log não encontrado (normal se não houve atividade)</div>";
}

// =====================================================
// RESULTADO FINAL
// =====================================================

echo "<hr>";
echo "<h2>📊 Resultado dos Testes</h2>";

$total_tests = $status['passed'] + $status['failed'] + $status['warnings'];
$success_rate = $total_tests > 0 ? round(($status['passed'] / $total_tests) * 100, 1) : 0;

echo "<div class='stats'>";
echo "<h3>📈 Estatísticas</h3>";
echo "<ul>";
echo "<li>✅ <strong>Passou:</strong> {$status['passed']} testes</li>";
echo "<li>⚠️ <strong>Avisos:</strong> {$status['warnings']} testes</li>";
echo "<li>❌ <strong>Falhou:</strong> {$status['failed']} testes</li>";
echo "<li>📊 <strong>Taxa de sucesso:</strong> {$success_rate}%</li>";
echo "</ul>";
echo "</div>";

// Diagnóstico
if ($status['failed'] > 0) {
    echo "<div class='error'>";
    echo "<h3>❌ Ação Necessária</h3>";
    echo "<p>Alguns testes falharam. A correção pode não estar funcionando completamente.</p>";
    echo "<p><strong>Próximos passos:</strong></p>";
    echo "<ol>";
    echo "<li>Execute novamente o script APLICAR-CORRECAO-ROTAS.php</li>";
    echo "<li>Verifique se não há erros no log do WordPress</li>";
    echo "<li>Teste manualmente criar/editar uma rota</li>";
    echo "</ol>";
    echo "</div>";
} else if ($status['warnings'] > 0) {
    echo "<div class='warning'>";
    echo "<h3>⚠️ Atenção</h3>";
    echo "<p>A correção parece estar funcionando, mas há alguns avisos.</p>";
    echo "<p><strong>Recomendações:</strong></p>";
    echo "<ul>";
    echo "<li>Teste o sistema manualmente</li>";
    echo "<li>Monitor logs por alguns dias</li>";
    echo "<li>Verifique se performance está OK</li>";
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div class='success'>";
    echo "<h3>✅ Excelente!</h3>";
    echo "<p>Todos os testes passaram. A correção está funcionando corretamente.</p>";
    echo "<p><strong>Sistema pronto para uso!</strong></p>";
    echo "<ul>";
    echo "<li>✅ Handlers únicos configurados</li>";
    echo "<li>✅ Anti-duplicação ativo</li>";
    echo "<li>✅ Banco de dados íntegro</li>";
    echo "<li>✅ Assets configurados</li>";
    echo "</ul>";
    echo "</div>";
}

// =====================================================
// TESTE MANUAL SUGERIDO
// =====================================================

echo "<h3>🎯 Teste Manual Recomendado</h3>";
echo "<div class='info'>";
echo "<p><strong>Para confirmar definitivamente:</strong></p>";
echo "<ol>";
echo "<li>Acesse <code>/car-drive/rotas</code></li>";
echo "<li>Escolha uma rota com status 'pendente'</li>";
echo "<li>Clique no botão ✅ para marcar como concluída</li>";
echo "<li>Aguarde o processamento</li>";
echo "<li><strong>Verifique:</strong> Apenas o status mudou (não criou nova rota)</li>";
echo "</ol>";
echo "<p><strong>Se funcionar = problema resolvido! 🎉</strong></p>";
echo "</div>";

// Salvar resultado do teste
$test_result = array(
    'timestamp' => date('Y-m-d H:i:s'),
    'passed' => $status['passed'],
    'failed' => $status['failed'], 
    'warnings' => $status['warnings'],
    'success_rate' => $success_rate,
    'status' => $status['failed'] > 0 ? 'FAILED' : ($status['warnings'] > 0 ? 'WARNING' : 'PASSED')
);

$result_file = __DIR__ . '/TESTE-CORRECAO-RESULTADO.json';
file_put_contents($result_file, json_encode($test_result, JSON_PRETTY_PRINT));

echo "<div class='info'>";
echo "<p><small>Resultado salvo em: TESTE-CORRECAO-RESULTADO.json</small></p>";
echo "<p><small>Data/hora: " . date('Y-m-d H:i:s') . "</small></p>";
echo "</div>";

?>

</body>
</html>
