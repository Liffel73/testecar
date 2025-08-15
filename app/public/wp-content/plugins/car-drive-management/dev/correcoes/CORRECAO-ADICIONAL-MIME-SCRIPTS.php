<?php
/**
 * CORREÇÃO ADICIONAL - Resolver problemas de MIME types e scripts duplicados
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
    <title>Correção Adicional - Car Drive</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 5px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin: 5px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 5px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; margin: 5px 0; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; font-size: 12px; }
    </style>
</head>
<body>

<h1>🔧 Correção Adicional - Problemas Restantes</h1>

<?php

echo "<h2>Resolvendo problemas de MIME types e scripts...</h2>";

// =====================================================
// 1. CRIAR .HTACCESS MAIS ROBUSTO
// =====================================================

echo "<h3>1. Criando .htaccess robusto...</h3>";

$htaccess_content = "# Car Drive - Correção MIME Types FORÇADA
RewriteEngine On

# Forçar MIME types corretos
<IfModule mod_mime.c>
    # Remove handlers existentes
    RemoveHandler .css
    RemoveHandler .js
    
    # Define tipos corretos
    AddType text/css .css
    AddType application/javascript .js
    AddType application/json .json
</IfModule>

# Headers forçados para CSS e JS
<FilesMatch \"\\.css$\">
    Header always set Content-Type \"text/css\"
    Header unset X-Content-Type-Options
    Header always set X-Content-Type-Options \"nosniff\"
</FilesMatch>

<FilesMatch \"\\.js$\">
    Header always set Content-Type \"application/javascript\"
    Header unset X-Content-Type-Options
    Header always set X-Content-Type-Options \"nosniff\"
</FilesMatch>

# Desabilitar PHP em assets
<Files \"*.css\">
    SetHandler none
    ForceType text/css
</Files>

<Files \"*.js\">
    SetHandler none
    ForceType application/javascript
</Files>

# Cache agressivo para assets
<FilesMatch \"\\.(css|js|png|jpg|jpeg|gif|ico|svg)$\">
    ExpiresActive On
    ExpiresDefault \"access plus 1 month\"
    Header always set Cache-Control \"public, max-age=2592000\"
</FilesMatch>";

// Criar .htaccess no diretório assets
$assets_dir = __DIR__ . '/assets';
if (!file_exists($assets_dir)) {
    mkdir($assets_dir, 0755, true);
}

$assets_htaccess = $assets_dir . '/.htaccess';
file_put_contents($assets_htaccess, $htaccess_content);
echo "<div class='success'>✅ .htaccess robusto criado em /assets/</div>";

// Criar também no diretório CSS
$css_dir = $assets_dir . '/css';
if (!file_exists($css_dir)) {
    mkdir($css_dir, 0755, true);
}

$css_htaccess_content = "# Forçar CSS
<Files \"*.css\">
    ForceType text/css
    Header always set Content-Type \"text/css\"
</Files>";

file_put_contents($css_dir . '/.htaccess', $css_htaccess_content);
echo "<div class='success'>✅ .htaccess específico criado em /assets/css/</div>";

// =====================================================
// 2. DESABILITAR SCRIPTS DUPLICADOS
// =====================================================

echo "<h3>2. Criando script para desabilitar duplicados...</h3>";

$disable_duplicates_content = "<?php
/**
 * Desabilitar scripts duplicados - Car Drive
 */

if (!defined('ABSPATH')) {
    exit;
}

// Hook com prioridade alta para remover scripts duplicados
add_action('wp_enqueue_scripts', 'car_drive_remove_duplicate_scripts', 999);

function car_drive_remove_duplicate_scripts() {
    // Se não estamos nas páginas do Car Drive, não fazer nada
    if (strpos(\$_SERVER['REQUEST_URI'] ?? '', '/car-drive/') === false) {
        return;
    }
    
    // Lista de scripts que podem estar duplicados
    \$scripts_to_remove = [
        'car-drive-combined',
        'car-drive-dashboard', 
        'car-drive-main',
        'car-drive-admin'
    ];
    
    foreach (\$scripts_to_remove as \$script) {
        wp_dequeue_script(\$script);
        wp_deregister_script(\$script);
    }
    
    // Garantir que jQuery está carregado corretamente
    wp_enqueue_script('jquery');
    
    // Registrar apenas o script de rotas quando necessário
    if (strpos(\$_SERVER['REQUEST_URI'] ?? '', '/rotas') !== false) {
        wp_enqueue_script(
            'car-drive-rotas-only',
            plugin_dir_url(__FILE__) . 'assets/js/rotas.js',
            ['jquery'],
            time(),
            true
        );
        
        // Localizar variáveis AJAX
        wp_localize_script('car-drive-rotas-only', 'carDriveAjax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('car_drive_nonce'),
            'debug' => defined('WP_DEBUG') && WP_DEBUG
        ]);
    }
    
    error_log('Car Drive: Scripts duplicados removidos, apenas necessários carregados');
}

// CSS - remover duplicados também
add_action('wp_enqueue_scripts', 'car_drive_remove_duplicate_styles', 999);

function car_drive_remove_duplicate_styles() {
    if (strpos(\$_SERVER['REQUEST_URI'] ?? '', '/car-drive/') === false) {
        return;
    }
    
    // Remover estilos problemáticos
    \$styles_to_remove = [
        'menu-desktop-fix',
        'fix-double-icon', 
        'mobile-menu-top-fix',
        'mobile-menu-fix-header'
    ];
    
    foreach (\$styles_to_remove as \$style) {
        wp_dequeue_style(\$style);
        wp_deregister_style(\$style);
    }
    
    error_log('Car Drive: Estilos problemáticos removidos');
}
";

file_put_contents(__DIR__ . '/disable-duplicates.php', $disable_duplicates_content);
echo "<div class='success'>✅ Script para desabilitar duplicados criado</div>";

// =====================================================
// 3. LIMPAR DUPLICATAS DO BANCO
// =====================================================

echo "<h3>3. Limpando duplicatas do banco de dados...</h3>";

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_rotas';

// Encontrar duplicatas
$duplicates = $wpdb->get_results("
    SELECT origem, destino, data_hora, COUNT(*) as count, GROUP_CONCAT(id ORDER BY id) as ids
    FROM $table_name 
    GROUP BY origem, destino, data_hora 
    HAVING COUNT(*) > 1
");

$cleaned = 0;
foreach ($duplicates as $duplicate) {
    $ids = explode(',', $duplicate->ids);
    // Manter o primeiro ID, remover os outros
    $keep_id = array_shift($ids);
    $remove_ids = $ids;
    
    foreach ($remove_ids as $remove_id) {
        $result = $wpdb->delete($table_name, ['id' => $remove_id]);
        if ($result) {
            $cleaned++;
            echo "<div class='info'>🗑️ Removida duplicata ID: $remove_id</div>";
        }
    }
}

if ($cleaned > 0) {
    echo "<div class='success'>✅ $cleaned registros duplicados removidos</div>";
} else {
    echo "<div class='info'>ℹ️ Nenhuma duplicata encontrada para remover</div>";
}

// =====================================================
// 4. INCLUIR CORREÇÕES NO ARQUIVO PRINCIPAL
// =====================================================

echo "<h3>4. Incluindo correções no arquivo principal...</h3>";

$main_file = __DIR__ . '/car-drive-management.php';
$main_content = file_get_contents($main_file);

// Verificar se já tem as correções
if (strpos($main_content, 'disable-duplicates.php') === false) {
    $include_line = "\n// Incluir correção de scripts duplicados\nrequire_once __DIR__ . '/disable-duplicates.php';\n";
    
    $last_php_close = strrpos($main_content, '?>');
    if ($last_php_close !== false) {
        $main_content = substr_replace($main_content, $include_line, $last_php_close, 0);
    } else {
        $main_content .= $include_line;
    }
    
    file_put_contents($main_file, $main_content);
    echo "<div class='success'>✅ Correção incluída no arquivo principal</div>";
} else {
    echo "<div class='info'>ℹ️ Correção já incluída</div>";
}

// =====================================================
// 5. TESTAR MIME TYPES
// =====================================================

echo "<h3>5. Testando MIME types...</h3>";

$test_css_file = $assets_dir . '/css/test-mime.css';
file_put_contents($test_css_file, '/* Teste MIME type CSS */');

$test_css_url = str_replace($_SERVER['DOCUMENT_ROOT'], '', $test_css_file);
$test_css_url = 'http://' . $_SERVER['HTTP_HOST'] . $test_css_url;

echo "<div class='info'>📝 Arquivo de teste criado: <a href='$test_css_url' target='_blank'>$test_css_url</a></div>";
echo "<div class='info'>👉 Clique no link acima e verifique se o Content-Type é 'text/css'</div>";

// =====================================================
// 6. INSTRUÇÕES FINAIS
// =====================================================

echo "<hr>";
echo "<h2>🎯 Próximos Passos OBRIGATÓRIOS</h2>";

echo "<div class='warning'>";
echo "<h3>1. Reiniciar Servidor Web</h3>";
echo "<p>Para que as mudanças no .htaccess tenham efeito:</p>";
echo "<ul>";
echo "<li><strong>XAMPP:</strong> Pare e inicie o Apache</li>";
echo "<li><strong>Local by Flywheel:</strong> Restart site</li>";
echo "<li><strong>Outro:</strong> Reinicie seu servidor web</li>";
echo "</ul>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>2. Limpar Cache do Navegador</h3>";
echo "<ul>";
echo "<li>Pressione <strong>Ctrl+Shift+Delete</strong></li>";
echo "<li>Ou <strong>Ctrl+F5</strong> várias vezes</li>";
echo "<li>Ou abra uma aba anônima/privada</li>";
echo "</ul>";
echo "</div>";

echo "<div class='success'>";
echo "<h3>3. Testar o Sistema</h3>";
echo "<ol>";
echo "<li>Acesse <code>/car-drive/rotas</code></li>";
echo "<li>Abra o DevTools (F12)</li>";
echo "<li>Vá na aba <strong>Console</strong></li>";
echo "<li>Verifique se NÃO há mais erros de MIME type</li>";
echo "<li>Teste mudança de status de uma rota</li>";
echo "</ol>";
echo "</div>";

echo "<h3>🔍 Verificações Esperadas</h3>";
echo "<ul>";
echo "<li>✅ CSS deve carregar sem erros de MIME type</li>";
echo "<li>✅ JavaScript deve funcionar sem '$ is not a function'</li>";
echo "<li>✅ combined.min.js deve aparecer apenas UMA vez</li>";
echo "<li>✅ Mudança de status deve funcionar sem duplicar rotas</li>";
echo "</ul>";

if ($cleaned > 0) {
    echo "<div class='success'>";
    echo "<h3>🗑️ Limpeza do Banco Concluída</h3>";
    echo "<p>Foram removidos <strong>$cleaned registros duplicados</strong> do banco de dados.</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><strong>Data/hora:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>Próximo:</strong> <a href='TESTAR-CORRECAO-ROTAS.php'>Executar Testes Automáticos</a></p>";

?>

</body>
</html>
