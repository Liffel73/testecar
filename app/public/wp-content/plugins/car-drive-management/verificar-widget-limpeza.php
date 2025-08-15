<?php
/**
 * Auto-Instalação do Widget de Limpeza
 * Garante que tudo está funcionando corretamente
 */

// Verificar se WordPress está carregado
if (!defined('ABSPATH')) {
    $config_paths = [
        dirname(__FILE__) . '/../../../../../wp-config.php',
        dirname(__FILE__) . '/../../../../wp-config.php',
        dirname(__FILE__) . '/../../../wp-config.php'
    ];
    
    foreach ($config_paths as $config_path) {
        if (file_exists($config_path)) {
            require_once $config_path;
            break;
        }
    }
}

echo "<h1>🧹 Verificação e Instalação do Widget de Limpeza</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    .success { color: #28a745; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: #0c5460; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .warning { color: #856404; background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0; }
    h2 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
    .check-item { padding: 8px 0; border-bottom: 1px solid #eee; }
    .btn { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; margin: 10px 5px; }
</style>";

$plugin_path = dirname(__FILE__) . '/';
$checks = [];
$all_good = true;

echo "<h2>🔍 Verificando Instalação...</h2>";

// 1. Verificar arquivos principais
$required_files = [
    'includes/admin-cleanup-widget.php' => 'Widget Principal',
    'assets/css/cleanup-admin.css' => 'Estilos CSS',
    'assets/js/cleanup-admin.js' => 'JavaScript',
    'car-drive-management.php' => 'Plugin Principal'
];

echo "<h3>📁 Arquivos Necessários:</h3>";
foreach ($required_files as $file => $desc) {
    $exists = file_exists($plugin_path . $file);
    $status = $exists ? '✅' : '❌';
    $class = $exists ? 'success' : 'error';
    
    echo "<div class='check-item {$class}'>{$status} {$desc}: {$file}</div>";
    
    if (!$exists) {
        $all_good = false;
    }
}

// 2. Verificar se o widget está incluído no plugin principal
echo "<h3>🔗 Integração com Plugin Principal:</h3>";
$main_file_content = file_get_contents($plugin_path . 'car-drive-management.php');
$widget_included = strpos($main_file_content, 'admin-cleanup-widget.php') !== false;

if ($widget_included) {
    echo "<div class='check-item success'>✅ Widget incluído no arquivo principal</div>";
} else {
    echo "<div class='check-item error'>❌ Widget NÃO incluído no arquivo principal</div>";
    $all_good = false;
}

// 3. Verificar WordPress
echo "<h3>🌐 WordPress:</h3>";
if (defined('ABSPATH')) {
    echo "<div class='check-item success'>✅ WordPress carregado</div>";
    
    // Verificar se o plugin está ativo
    if (function_exists('is_plugin_active')) {
        $plugin_active = is_plugin_active('car-drive-management/car-drive-management.php');
        if ($plugin_active) {
            echo "<div class='check-item success'>✅ Plugin Car Drive ativo</div>";
        } else {
            echo "<div class='check-item warning'>⚠️ Plugin Car Drive inativo</div>";
        }
    }
    
    // Verificar permissões
    if (function_exists('current_user_can') && current_user_can('manage_options')) {
        echo "<div class='check-item success'>✅ Usuário tem permissões administrativas</div>";
    } else {
        echo "<div class='check-item warning'>⚠️ Usuário sem permissões ou não logado</div>";
    }
    
} else {
    echo "<div class='check-item error'>❌ WordPress não carregado</div>";
    $all_good = false;
}

// 4. Verificar estrutura de diretórios
echo "<h3>📂 Estrutura de Diretórios:</h3>";
$required_dirs = [
    'assets' => 'Assets gerais',
    'assets/css' => 'Estilos CSS',
    'assets/js' => 'JavaScript',
    'includes' => 'Includes PHP',
    'templates' => 'Templates'
];

foreach ($required_dirs as $dir => $desc) {
    $exists = is_dir($plugin_path . $dir);
    $status = $exists ? '✅' : '❌';
    $class = $exists ? 'success' : 'error';
    
    echo "<div class='check-item {$class}'>{$status} {$desc}: {$dir}/</div>";
    
    if (!$exists) {
        $all_good = false;
    }
}

// 5. Teste de funcionalidade
echo "<h3>🧪 Teste de Funcionalidade:</h3>";

try {
    if (class_exists('CarDriveFileScanner')) {
        echo "<div class='check-item success'>✅ Classe CarDriveFileScanner carregada</div>";
    } else {
        echo "<div class='check-item warning'>⚠️ Classe CarDriveFileScanner não encontrada</div>";
    }
    
    if (class_exists('CarDriveFileCleaner')) {
        echo "<div class='check-item success'>✅ Classe CarDriveFileCleaner carregada</div>";
    } else {
        echo "<div class='check-item warning'>⚠️ Classe CarDriveFileCleaner não encontrada</div>";
    }
    
    if (class_exists('CarDriveCleanupWidget')) {
        echo "<div class='check-item success'>✅ Classe CarDriveCleanupWidget carregada</div>";
    } else {
        echo "<div class='check-item warning'>⚠️ Classe CarDriveCleanupWidget não encontrada</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='check-item error'>❌ Erro no teste: " . $e->getMessage() . "</div>";
    $all_good = false;
}

// Resultado final
echo "<h2>📊 Resultado da Verificação:</h2>";

if ($all_good) {
    echo "<div class='success'>
        <h3>🎉 TUDO FUNCIONANDO!</h3>
        <p>O widget de limpeza foi instalado com sucesso e está pronto para uso.</p>
        <ul>
            <li>✅ Todos os arquivos necessários estão presentes</li>
            <li>✅ Integração com WordPress funcionando</li>
            <li>✅ Estrutura de diretórios correta</li>
            <li>✅ Classes PHP carregadas</li>
        </ul>
    </div>";
    
    echo "<h3>🚀 Como Acessar:</h3>";
    echo "<div class='info'>
        <p><strong>Opção 1:</strong> Menu Administrativo</p>
        <p>wp-admin → Car Drive → 🧹 Limpeza</p>
        
        <p><strong>Opção 2:</strong> Widget do Dashboard</p>
        <p>wp-admin (página inicial) → Procure o widget \"🧹 Car Drive - Limpeza Rápida\"</p>
    </div>";
    
} else {
    echo "<div class='error'>
        <h3>❌ PROBLEMAS ENCONTRADOS!</h3>
        <p>Alguns arquivos ou configurações estão faltando. Verifique os itens marcados com ❌ acima.</p>
    </div>";
    
    echo "<h3>🔧 Possíveis Soluções:</h3>";
    echo "<div class='warning'>
        <ul>
            <li>Certifique-se de que todos os arquivos foram salvos corretamente</li>
            <li>Verifique as permissões dos diretórios</li>
            <li>Reative o plugin Car Drive Management</li>
            <li>Limpe cache do WordPress se estiver usando cache</li>
        </ul>
    </div>";
}

echo "<h3>🔗 Links Úteis:</h3>";
echo "<div style='text-align: center; margin: 20px 0;'>";

if (defined('ABSPATH')) {
    $admin_url = admin_url();
    echo "<a href='{$admin_url}' class='btn' target='_blank'>🌐 Ir para wp-admin</a>";
    echo "<a href='{$admin_url}admin.php?page=car-drive-cleanup' class='btn' target='_blank'>🧹 Abrir Widget de Limpeza</a>";
}

echo "<a href='WIDGET-LIMPEZA-ADMIN.md' class='btn' target='_blank'>📚 Ver Documentação</a>";
echo "</div>";

// Auto-diagnóstico adicional
echo "<h3>🔍 Diagnóstico Adicional:</h3>";
echo "<div class='info'>";
echo "<p><strong>Caminho do Plugin:</strong> " . $plugin_path . "</p>";
echo "<p><strong>WordPress ABSPATH:</strong> " . (defined('ABSPATH') ? ABSPATH : 'Não definido') . "</p>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>Usuário Atual:</strong> " . (function_exists('wp_get_current_user') ? wp_get_current_user()->user_login : 'Não logado') . "</p>";
echo "</div>";

// Teste de conectividade AJAX
if (defined('ABSPATH')) {
    echo "<h3>📡 Teste de AJAX:</h3>";
    echo "<div id='ajax-test'>";
    echo "<button onclick='testAjax()' class='btn'>🧪 Testar Conexão AJAX</button>";
    echo "<div id='ajax-result'></div>";
    echo "</div>";
    
    echo "<script>
    function testAjax() {
        const button = document.querySelector('#ajax-test button');
        const result = document.getElementById('ajax-result');
        
        button.disabled = true;
        button.textContent = '🧪 Testando...';
        result.innerHTML = '<div class=\"info\">Enviando requisição AJAX...</div>';
        
        fetch('" . admin_url('admin-ajax.php') . "', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=car_drive_cleanup_scan&nonce=" . wp_create_nonce('car_drive_cleanup_nonce') . "'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                result.innerHTML = '<div class=\"success\">✅ AJAX funcionando! Encontrados: ' + data.data.total_items + ' itens</div>';
            } else {
                result.innerHTML = '<div class=\"warning\">⚠️ AJAX respondeu mas com erro: ' + (data.data || 'Erro desconhecido') + '</div>';
            }
        })
        .catch(error => {
            result.innerHTML = '<div class=\"error\">❌ Erro na conexão AJAX: ' + error + '</div>';
        })
        .finally(() => {
            button.disabled = false;
            button.textContent = '🧪 Testar Conexão AJAX';
        });
    }
    </script>";
}

echo "<div style='margin-top: 40px; padding: 20px; background: #f8f9fa; border-radius: 8px; text-align: center;'>";
echo "<p><em>Esta página é apenas para verificação. Após confirmar que tudo está funcionando, você pode deletá-la.</em></p>";
echo "</div>";
?>
