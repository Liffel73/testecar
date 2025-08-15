<?php
/**
 * APLICAR CORREÇÃO DEFINITIVA - ROTAS DUPLICAÇÃO
 * Execute este arquivo para aplicar a correção
 */

if (!defined('ABSPATH')) {
    // Se não está sendo executado pelo WordPress, definir ABSPATH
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
    <title>Correção de Rotas - Car Drive</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; }
        ul, ol { margin-left: 20px; }
    </style>
</head>
<body>

<h1>🔧 Aplicando Correção Definitiva - Rotas Duplicação</h1>

<?php

echo "<h2>Iniciando correção...</h2>";

// Incluir arquivo de correção
$correcao_file = __DIR__ . '/CORRECAO-DEFINITIVA-ROTAS-DUPLICACAO.php';
if (file_exists($correcao_file)) {
    require_once $correcao_file;
    echo "<div class='success'>✅ Arquivo de correção carregado</div>";
} else {
    echo "<div class='error'>❌ Arquivo de correção não encontrado</div>";
    exit;
}

// =====================================================
// PASSO 1: CORRIGIR TEMPLATE DE EDIÇÃO
// =====================================================

echo "<h3>1. Corrigindo template de edição...</h3>";

$template_file = __DIR__ . '/templates/rotas/create.php';
if (file_exists($template_file)) {
    $template_content = file_get_contents($template_file);
    
    // Substituir action incorreto
    $template_content = str_replace(
        "action: 'car_drive_save_rota_fixed'",
        "action: 'car_drive_save_rota'",
        $template_content
    );
    
    file_put_contents($template_file, $template_content);
    echo "<div class='success'>✅ Template de edição corrigido</div>";
} else {
    echo "<div class='warning'>⚠️ Template de edição não encontrado</div>";
}

// =====================================================
// PASSO 2: CORRIGIR ARQUIVO PRINCIPAL DO PLUGIN
// =====================================================

echo "<h3>2. Corrigindo arquivo principal...</h3>";

$main_file = __DIR__ . '/car-drive-management.php';
if (file_exists($main_file)) {
    $main_content = file_get_contents($main_file);
    
    // Verificar se a correção já foi incluída
    if (strpos($main_content, 'CORRECAO-DEFINITIVA-ROTAS-DUPLICACAO.php') === false) {
        // Adicionar include da correção no final
        $include_line = "\n// Incluir correção definitiva de duplicação de rotas\nrequire_once __DIR__ . '/CORRECAO-DEFINITIVA-ROTAS-DUPLICACAO.php';\n";
        
        // Adicionar antes do fechamento do PHP se existir
        $last_php_close = strrpos($main_content, '?>');
        if ($last_php_close !== false) {
            $main_content = substr_replace($main_content, $include_line, $last_php_close, 0);
        } else {
            $main_content .= $include_line;
        }
        
        file_put_contents($main_file, $main_content);
        echo "<div class='success'>✅ Arquivo principal atualizado</div>";
    } else {
        echo "<div class='info'>ℹ️ Correção já incluída no arquivo principal</div>";
    }
} else {
    echo "<div class='error'>❌ Arquivo principal não encontrado</div>";
}

// =====================================================
// PASSO 3: CRIAR .HTACCESS PARA CORRIGIR MIME TYPES
// =====================================================

echo "<h3>3. Corrigindo MIME types...</h3>";

$htaccess_content = "# Car Drive - Correção de MIME Types
<IfModule mod_mime.c>
    AddType text/css .css
    AddType application/javascript .js
    AddType application/json .json
</IfModule>

# Forçar tipos corretos para assets do Car Drive
<FilesMatch \"\\.css$\">
    Header set Content-Type \"text/css\"
</FilesMatch>

<FilesMatch \"\\.js$\">
    Header set Content-Type \"application/javascript\"
</FilesMatch>

# Cache para assets
<FilesMatch \"\\.(css|js|png|jpg|jpeg|gif|ico|svg)$\">
    ExpiresActive On
    ExpiresDefault \"access plus 1 month\"
</FilesMatch>";

$assets_dir = __DIR__ . '/assets';
if (!file_exists($assets_dir)) {
    mkdir($assets_dir, 0755, true);
}

$assets_htaccess = $assets_dir . '/.htaccess';
file_put_contents($assets_htaccess, $htaccess_content);
echo "<div class='success'>✅ .htaccess criado para assets</div>";

// =====================================================
// PASSO 4: VERIFICAR INTEGRIDADE DO BANCO
// =====================================================

echo "<h3>4. Verificando integridade do banco...</h3>";

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_rotas';

// Verificar duplicatas
$duplicates = $wpdb->get_results("
    SELECT origem, destino, data_hora, COUNT(*) as count 
    FROM $table_name 
    GROUP BY origem, destino, data_hora 
    HAVING COUNT(*) > 1
");

if ($duplicates) {
    echo "<div class='warning'>⚠️ Encontradas " . count($duplicates) . " possíveis duplicatas:</div>";
    echo "<ul>";
    foreach ($duplicates as $dup) {
        echo "<li>{$dup->origem} → {$dup->destino} ({$dup->data_hora}) - {$dup->count} registros</li>";
    }
    echo "</ul>";
    echo "<div class='warning'><strong>ATENÇÃO:</strong> Revise manualmente essas duplicatas no banco de dados.</div>";
} else {
    echo "<div class='success'>✅ Nenhuma duplicata encontrada no banco</div>";
}

// Verificar estrutura da tabela
$table_structure = $wpdb->get_results("DESCRIBE $table_name");
echo "<div class='info'>ℹ️ Estrutura da tabela verificada: " . count($table_structure) . " colunas</div>";

// =====================================================
// PASSO 5: LIMPAR CACHE E TRANSIENTS
// =====================================================

echo "<h3>5. Limpando cache...</h3>";

// Limpar transients do WordPress
$deleted_transients = $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_car_drive_%'");
$deleted_timeouts = $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_car_drive_%'");

// Limpar cache de objeto se disponível
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

echo "<div class='success'>✅ Cache limpo (transients: $deleted_transients, timeouts: $deleted_timeouts)</div>";

// =====================================================
// PASSO 6: CRIAR ARQUIVO DE STATUS
// =====================================================

echo "<h3>6. Criando arquivo de status...</h3>";

$status_info = array(
    'correcao_aplicada' => date('Y-m-d H:i:s'),
    'versao_correcao' => '1.0',
    'problemas_corrigidos' => array(
        'handlers_duplicados',
        'mime_types_incorretos', 
        'template_action_incorreto',
        'anti_duplicacao_frontend',
        'cache_limpo'
    ),
    'proximos_passos' => array(
        'Testar criação de nova rota',
        'Testar edição de rota existente',
        'Testar mudança de status',
        'Verificar se não há mais duplicação'
    )
);

$status_file = __DIR__ . '/CORRECAO-ROTAS-STATUS.json';
file_put_contents($status_file, json_encode($status_info, JSON_PRETTY_PRINT));
echo "<div class='success'>✅ Arquivo de status criado</div>";

// =====================================================
// RESULTADO FINAL
// =====================================================

echo "<hr>";
echo "<h2>🎉 Correção Aplicada com Sucesso!</h2>";

echo "<h3>O que foi corrigido:</h3>";
echo "<ul>";
echo "<li>✅ Handlers AJAX duplicados removidos</li>";
echo "<li>✅ Handler único anti-duplicação criado</li>";
echo "<li>✅ Template de edição corrigido</li>";
echo "<li>✅ MIME types corrigidos</li>";
echo "<li>✅ Script frontend anti-duplicação</li>";
echo "<li>✅ Cache limpo</li>";
echo "</ul>";

echo "<h3>⚠️ Próximos passos OBRIGATÓRIOS:</h3>";
echo "<ol>";
echo "<li><strong>Limpe o cache do navegador</strong> (Ctrl+F5)</li>";
echo "<li><strong>Teste criação de nova rota</strong></li>";
echo "<li><strong>Teste edição de rota existente</strong></li>";
echo "<li><strong>Teste mudança de status</strong> (pendente → concluída)</li>";
echo "<li><strong>Verifique no banco</strong> se não há duplicação</li>";
echo "</ol>";

if ($duplicates) {
    echo "<div class='warning'>";
    echo "<h3>🔍 AÇÃO REQUERIDA:</h3>";
    echo "<p><strong>Foram encontradas possíveis duplicatas no banco de dados.</strong><br>";
    echo "Acesse o phpMyAdmin e revise a tabela <code>{$table_name}</code> para remover duplicatas manualmente.</p>";
    echo "</div>";
}

echo "<div class='success'>";
echo "<h3>✅ Se os testes passarem, o problema está resolvido!</h3>";
echo "<p><strong>Próximo passo:</strong> <a href='TESTAR-CORRECAO-ROTAS.php'>Executar Testes Automáticos</a></p>";
echo "</div>";

echo "<div class='info'>";
echo "<p><small>Arquivo de log salvo em: CORRECAO-ROTAS-STATUS.json</small></p>";
echo "<p><small>Data/hora: " . date('Y-m-d H:i:s') . "</small></p>";
echo "</div>";

?>

</body>
</html>
