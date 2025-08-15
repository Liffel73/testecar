<?php
/**
 * Car Drive Management - Teste do Sistema de Upload
 * Execute este arquivo para verificar se o sistema está funcionando
 */

// Verificar se o WordPress está carregado
if (!defined('ABSPATH')) {
    die('Acesso direto não permitido');
}

echo "<h2>🚗 Car Drive Management - Teste do Sistema de Upload</h2>";

// 1. Verificar se a tabela existe
global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_uploads';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;

echo "<h3>1. Verificação da Tabela</h3>";
if ($table_exists) {
    echo "✅ Tabela '$table_name' existe<br>";
    
    // Verificar estrutura da tabela
    $columns = $wpdb->get_results("DESCRIBE $table_name");
    echo "<p><strong>Colunas da tabela:</strong></p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li>{$column->Field} ({$column->Type})</li>";
    }
    echo "</ul>";
} else {
    echo "❌ Tabela '$table_name' NÃO existe<br>";
    echo "<p><strong>Solução:</strong> Execute o SQL do arquivo 'create-uploads-table.sql'</p>";
}

// 2. Verificar arquivos JavaScript e CSS
echo "<h3>2. Verificação dos Arquivos</h3>";

$js_file = CAR_DRIVE_PLUGIN_PATH . 'assets/js/upload-documents.js';
$css_file = CAR_DRIVE_PLUGIN_PATH . 'assets/css/upload-documents.css';

if (file_exists($js_file)) {
    echo "✅ Arquivo JavaScript existe: " . basename($js_file) . "<br>";
} else {
    echo "❌ Arquivo JavaScript NÃO existe: $js_file<br>";
}

if (file_exists($css_file)) {
    echo "✅ Arquivo CSS existe: " . basename($css_file) . "<br>";
} else {
    echo "❌ Arquivo CSS NÃO existe: $css_file<br>";
}

// 3. Verificar handlers AJAX
echo "<h3>3. Verificação dos Handlers AJAX</h3>";

$ajax_handlers = array(
    'car_drive_upload_document',
    'car_drive_list_documents',
    'car_drive_delete_document'
);

foreach ($ajax_handlers as $handler) {
    if (has_action("wp_ajax_$handler")) {
        echo "✅ Handler '$handler' registrado<br>";
    } else {
        echo "❌ Handler '$handler' NÃO registrado<br>";
    }
}

// 4. Verificar classe de upload
echo "<h3>4. Verificação das Classes</h3>";

if (class_exists('CarDriveUploadHandler')) {
    echo "✅ Classe 'CarDriveUploadHandler' existe<br>";
} else {
    echo "❌ Classe 'CarDriveUploadHandler' NÃO existe<br>";
    echo "<p><strong>Solução:</strong> Verificar se o arquivo 'class-upload-handler.php' está sendo incluído</p>";
}

// 5. Verificar diretório de uploads
echo "<h3>5. Verificação do Diretório de Uploads</h3>";

$upload_dir = wp_upload_dir();
$car_drive_dir = $upload_dir['basedir'] . '/car-drive';

if (file_exists($car_drive_dir)) {
    echo "✅ Diretório de upload existe: $car_drive_dir<br>";
} else {
    echo "⚠️ Diretório de upload não existe: $car_drive_dir<br>";
    echo "<p><strong>Info:</strong> Será criado automaticamente no primeiro upload</p>";
}

// Verificar permissões
if (is_writable($upload_dir['basedir'])) {
    echo "✅ Diretório de uploads tem permissão de escrita<br>";
} else {
    echo "❌ Diretório de uploads NÃO tem permissão de escrita<br>";
    echo "<p><strong>Solução:</strong> Ajustar permissões do diretório {$upload_dir['basedir']}</p>";
}

// 6. Verificar se os scripts estão sendo carregados
echo "<h3>6. Scripts Carregados na Página</h3>";

global $wp_scripts, $wp_styles;

$upload_js_loaded = false;
$upload_css_loaded = false;

if (isset($wp_scripts->registered['car-drive-upload-js'])) {
    echo "✅ Script JavaScript de upload registrado<br>";
    $upload_js_loaded = true;
} else {
    echo "❌ Script JavaScript de upload NÃO registrado<br>";
}

if (isset($wp_styles->registered['car-drive-upload-css'])) {
    echo "✅ CSS de upload registrado<br>";
    $upload_css_loaded = true;
} else {
    echo "❌ CSS de upload NÃO registrado<br>";
}

// 7. Resumo e próximos passos
echo "<h3>7. Resumo</h3>";

$all_good = $table_exists && file_exists($js_file) && file_exists($css_file) && class_exists('CarDriveUploadHandler');

if ($all_good) {
    echo "<div style='background: #d4edda; padding: 1rem; border-radius: 6px; border: 1px solid #c3e6cb;'>";
    echo "✅ <strong>Sistema de Upload Configurado Corretamente!</strong><br>";
    echo "Agora você pode testar o upload editando uma empresa.";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 1rem; border-radius: 6px; border: 1px solid #f5c6cb;'>";
    echo "❌ <strong>Sistema de Upload Precisa de Correções</strong><br>";
    echo "Siga as soluções indicadas acima para corrigir os problemas.";
    echo "</div>";
}

echo "<h3>8. Próximos Passos</h3>";
echo "<ol>";
echo "<li>Se a tabela não existe, execute o SQL do arquivo 'create-uploads-table.sql'</li>";
echo "<li>Adicione o código de inicialização ao arquivo principal do plugin (veja INSTALL-UPLOAD-SYSTEM.php)</li>";
echo "<li>Teste editando uma empresa e enviando documentos</li>";
echo "<li>Verifique se os arquivos aparecem na seção 'Documentos'</li>";
echo "</ol>";

// 8. Código para adicionar ao plugin principal
echo "<h3>9. Código para Adicionar ao Plugin Principal</h3>";
echo "<p>Adicione este código ao final do arquivo <code>car-drive-management.php</code>:</p>";
echo "<pre><code>";
echo htmlspecialchars('
// Upload de Documentos - Inicialização
add_action(\'wp_enqueue_scripts\', function() {
    if (is_admin() || strpos($_SERVER[\'REQUEST_URI\'], \'/car-drive/\') === false) {
        return;
    }
    
    $plugin_url = plugin_dir_url(__FILE__);
    
    wp_enqueue_style(
        \'car-drive-upload-css\',
        $plugin_url . \'assets/css/upload-documents.css\',
        array(),
        \'1.0.0\'
    );
    
    wp_enqueue_script(
        \'car-drive-upload-js\',
        $plugin_url . \'assets/js/upload-documents.js\',
        array(\'jquery\'),
        \'1.0.0\',
        true
    );
});
');
echo "</code></pre>";
?>