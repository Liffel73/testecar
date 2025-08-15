<?php
/**
 * Diagnóstico do Widget - Page Not Found
 * Verifica por que o menu não está aparecendo
 */

// Carregar WordPress
if (!defined('ABSPATH')) {
    $config_paths = [
        dirname(__FILE__) . '/../../../../wp-config.php',
        dirname(__FILE__) . '/../../../wp-config.php',
        dirname(__FILE__) . '/../../wp-config.php'
    ];
    
    foreach ($config_paths as $config_path) {
        if (file_exists($config_path)) {
            require_once $config_path;
            break;
        }
    }
}

echo "<h1>🔍 Diagnóstico - Page Not Found</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    .success { color: #28a745; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .warning { color: #856404; background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0; }
    .info { color: #0c5460; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .code { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; overflow-x: auto; }
    h2 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
    .btn { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px; }
</style>";

$plugin_path = dirname(__FILE__) . '/../../';

echo "<h2>🔍 Verificando Problema...</h2>";

// 1. Verificar se WordPress está carregado
if (!defined('ABSPATH')) {
    echo "<div class='error'>❌ WordPress não carregado - Isso é normal neste script</div>";
} else {
    echo "<div class='success'>✅ WordPress carregado</div>";
    
    // 2. Verificar se o usuário está logado e tem permissões
    if (function_exists('is_user_logged_in') && is_user_logged_in()) {
        echo "<div class='success'>✅ Usuário logado</div>";
        
        if (current_user_can('manage_options')) {
            echo "<div class='success'>✅ Usuário tem permissões administrativas</div>";
        } else {
            echo "<div class='error'>❌ Usuário sem permissões administrativas</div>";
        }
    } else {
        echo "<div class='warning'>⚠️ Usuário não logado ou função não disponível</div>";
    }
    
    // 3. Verificar se o plugin está ativo
    if (function_exists('is_plugin_active')) {
        $plugin_file = 'car-drive-management/car-drive-management.php';
        if (is_plugin_active($plugin_file)) {
            echo "<div class='success'>✅ Plugin Car Drive está ativo</div>";
        } else {
            echo "<div class='error'>❌ Plugin Car Drive NÃO está ativo</div>";
            echo "<div class='warning'>⚠️ Vá para wp-admin → Plugins e ative o plugin 'Car Drive Management'</div>";
        }
    }
}

// 4. Verificar arquivos do widget
echo "<h2>📁 Verificando Arquivos do Widget...</h2>";

$widget_files = [
    'includes/admin-cleanup-widget.php' => 'Widget Principal',
    'assets/css/cleanup-admin.css' => 'CSS do Widget',
    'assets/js/cleanup-admin.js' => 'JavaScript do Widget'
];

$files_ok = true;
foreach ($widget_files as $file => $desc) {
    $full_path = $plugin_path . $file;
    if (file_exists($full_path)) {
        $size = round(filesize($full_path) / 1024, 1);
        echo "<div class='success'>✅ {$desc}: {$file} ({$size} KB)</div>";
    } else {
        echo "<div class='error'>❌ {$desc}: {$file} - ARQUIVO NÃO ENCONTRADO</div>";
        $files_ok = false;
    }
}

// 5. Verificar se o widget está incluído no arquivo principal
echo "<h2>🔗 Verificando Integração...</h2>";

$main_file = $plugin_path . 'car-drive-management.php';
if (file_exists($main_file)) {
    $main_content = file_get_contents($main_file);
    
    if (strpos($main_content, 'admin-cleanup-widget.php') !== false) {
        echo "<div class='success'>✅ Widget incluído no arquivo principal</div>";
    } else {
        echo "<div class='error'>❌ Widget NÃO incluído no arquivo principal</div>";
        echo "<div class='warning'>⚠️ O arquivo precisa ser adicionado à lista de includes</div>";
        $files_ok = false;
    }
    
    // Verificar se existe a classe
    if (strpos($main_content, 'CarDriveCleanupWidget') !== false) {
        echo "<div class='success'>✅ Referência à classe encontrada</div>";
    } else {
        echo "<div class='warning'>⚠️ Classe CarDriveCleanupWidget não referenciada</div>";
    }
} else {
    echo "<div class='error'>❌ Arquivo principal não encontrado</div>";
    $files_ok = false;
}

// 6. Verificar estrutura de hooks
echo "<h2>🎣 Verificando Hooks do WordPress...</h2>";

if (defined('ABSPATH')) {
    // Verificar se os hooks estão registrados
    global $wp_filter;
    
    $hooks_to_check = ['admin_menu', 'admin_enqueue_scripts', 'wp_dashboard_setup'];
    
    foreach ($hooks_to_check as $hook) {
        if (isset($wp_filter[$hook])) {
            echo "<div class='success'>✅ Hook '{$hook}' está registrado</div>";
        } else {
            echo "<div class='warning'>⚠️ Hook '{$hook}' não encontrado</div>";
        }
    }
}

// 7. Solução do problema
echo "<h2>🔧 SOLUÇÃO DO PROBLEMA</h2>";

if (!$files_ok) {
    echo "<div class='error'>
        <h3>❌ PROBLEMA: Arquivos do widget não encontrados ou não incluídos</h3>
        <p>Alguns arquivos essenciais estão faltando ou não foram incluídos corretamente.</p>
    </div>";
} else {
    echo "<div class='warning'>
        <h3>⚠️ PROBLEMA MAIS PROVÁVEL: Plugin não ativo ou hooks não carregados</h3>
        <p>Os arquivos existem, mas o plugin pode não estar ativo ou os hooks não estão sendo executados.</p>
    </div>";
}

echo "<h3>🛠️ Passos para Corrigir:</h3>";
echo "<div class='info'>";
echo "<ol>";
echo "<li><strong>Verificar Plugin Ativo:</strong>";
echo "<ul><li>Vá para wp-admin → Plugins</li>";
echo "<li>Procure por 'Car Drive Management'</li>";
echo "<li>Se estiver inativo, clique em 'Ativar'</li></ul></li>";

echo "<li><strong>Verificar Permissões:</strong>";
echo "<ul><li>Certifique-se de estar logado como administrador</li>";
echo "<li>Usuário deve ter capacidade 'manage_options'</li></ul></li>";

echo "<li><strong>Limpar Cache:</strong>";
echo "<ul><li>Se usar cache, limpe-o completamente</li>";
echo "<li>Tente acesso em aba anônima</li></ul></li>";

echo "<li><strong>Forçar Recarregamento:</strong>";
echo "<ul><li>Desative e reative o plugin</li>";
echo "<li>Isso força o recarregamento dos hooks</li></ul></li>";
echo "</ol>";
echo "</div>";

// 8. Criar correção automática
echo "<h2>🚀 Correção Automática</h2>";

if (defined('ABSPATH') && current_user_can('manage_options')) {
    echo "<div class='success'>✅ Ambiente adequado para correção automática</div>";
    
    // Verificar se a classe existe
    if (class_exists('CarDriveCleanupWidget')) {
        echo "<div class='success'>✅ Classe CarDriveCleanupWidget já carregada</div>";
        
        // Tentar adicionar o menu manualmente
        echo "<div class='info'>🔄 Tentando registrar menu manualmente...</div>";
        
        add_action('admin_menu', function() {
            add_submenu_page(
                'tools.php', // Usar ferramentas como pai temporário
                'Car Drive Limpeza (Temporário)',
                '🧹 Car Drive Limpeza',
                'manage_options',
                'car-drive-cleanup-temp',
                function() {
                    echo "<h1>🧹 Widget de Limpeza (Temporário)</h1>";
                    echo "<p>Este é o menu temporário. O widget principal deve aparecer em Car Drive → Limpeza</p>";
                    
                    if (class_exists('CarDriveCleanupWidget')) {
                        $widget = new CarDriveCleanupWidget();
                        $widget->admin_page();
                    } else {
                        echo "<p>Classe não encontrada. Reative o plugin.</p>";
                    }
                }
            );
        });
        
        echo "<div class='success'>✅ Menu temporário adicionado em Ferramentas → 🧹 Car Drive Limpeza</div>";
        
    } else {
        echo "<div class='error'>❌ Classe CarDriveCleanupWidget não encontrada</div>";
        echo "<div class='warning'>⚠️ O plugin precisa ser reativado para carregar a classe</div>";
    }
} else {
    echo "<div class='warning'>⚠️ Não é possível fazer correção automática (usuário sem permissões ou WP não carregado)</div>";
}

// 9. Links de teste
echo "<h2>🔗 Links de Teste</h2>";
echo "<div style='text-align: center; margin: 20px 0;'>";

if (defined('ABSPATH')) {
    $admin_url = admin_url();
    echo "<a href='{$admin_url}plugins.php' class='btn' target='_blank'>🔌 Ver Plugins</a>";
    echo "<a href='{$admin_url}tools.php?page=car-drive-cleanup-temp' class='btn' target='_blank'>🧹 Menu Temporário</a>";
    echo "<a href='{$admin_url}admin.php?page=car-drive-cleanup' class='btn' target='_blank'>🎯 Testar Menu Original</a>";
}

echo "</div>";

// 10. Script de correção definitiva
echo "<h2>📝 Script de Correção Definitiva</h2>";
echo "<div class='code'>";
echo "// Para corrigir definitivamente, execute este código no functions.php ou como plugin:\n";
echo "
add_action('plugins_loaded', function() {
    if (class_exists('CarDriveManagement')) {
        // Forçar carregamento do widget
        require_once plugin_dir_path(__FILE__) . '../../includes/admin-cleanup-widget.php';
        
        // Inicializar widget
        new CarDriveCleanupWidget();
    }
});
";
echo "</div>";

echo "<div class='warning'>";
echo "<h3>💡 DICA IMPORTANTE:</h3>";
echo "<p>Se o problema persistir, copie o código acima e adicione temporariamente no final do arquivo functions.php do seu tema ativo.</p>";
echo "<p>Isso forçará o carregamento do widget independentemente do plugin principal.</p>";
echo "</div>";

?>


