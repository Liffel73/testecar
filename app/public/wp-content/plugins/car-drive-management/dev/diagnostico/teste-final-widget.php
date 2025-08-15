<?php
/**
 * TESTE FINAL - Verificar se Widget está funcionando
 * Script de verificação completa pós-correção
 */

// Carregar WordPress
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

echo "<h1>🧪 TESTE FINAL - Widget de Limpeza</h1>";
echo "<style>
    body { font-family: 'Segoe UI', Arial, sans-serif; margin: 20px; line-height: 1.6; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: white; }
    .container { background: rgba(255,255,255,0.95); color: #333; padding: 40px; border-radius: 20px; max-width: 900px; margin: 20px auto; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    .success { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .error { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .warning { background: linear-gradient(135deg, #ffd93d 0%, #ff8f00 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .info { background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .test-item { background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #667eea; }
    .btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin: 8px; font-weight: 600; transition: transform 0.2s; }
    .btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
    .btn-success { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); }
    .btn-danger { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); }
    h2 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
    .check-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin: 20px 0; }
    .check-card { background: white; padding: 20px; border-radius: 10px; border-left: 4px solid #667eea; }
    .status-ok { border-left-color: #48bb78; }
    .status-error { border-left-color: #ff6b6b; }
    .status-warning { border-left-color: #ffd93d; }
</style>";

echo "<div class='container'>";

if (!defined('ABSPATH')) {
    echo "<div class='error'>
        <h3>❌ WordPress não carregado</h3>
        <p>Execute este teste acessando via navegador enquanto logado no wp-admin.</p>
    </div>";
    echo "</div>";
    exit;
}

$plugin_path = dirname(__FILE__) . '/';
$all_tests_passed = true;

echo "<div class='info'>
    <h2>🎯 TESTE COMPLETO DO WIDGET</h2>
    <p>Verificando se todas as correções foram aplicadas e o widget está funcionando perfeitamente.</p>
</div>";

// TESTE 1: Arquivos essenciais
echo "<h2>📁 Teste 1: Arquivos Essenciais</h2>";
$essential_files = [
    'includes/admin-cleanup-widget-corrigido.php' => 'Widget Corrigido',
    'assets/css/cleanup-admin.css' => 'CSS do Widget',
    'assets/js/cleanup-admin.js' => 'JavaScript do Widget',
    'car-drive-management.php' => 'Plugin Principal'
];

$files_ok = true;
echo "<div class='check-grid'>";
foreach ($essential_files as $file => $desc) {
    $exists = file_exists($plugin_path . $file);
    $class = $exists ? 'status-ok' : 'status-error';
    $icon = $exists ? '✅' : '❌';
    
    echo "<div class='check-card {$class}'>";
    echo "<strong>{$icon} {$desc}</strong><br>";
    echo "<small>{$file}</small>";
    echo "</div>";
    
    if (!$exists) $files_ok = false;
}
echo "</div>";

if ($files_ok) {
    echo "<div class='success'>✅ Todos os arquivos essenciais estão presentes!</div>";
} else {
    echo "<div class='error'>❌ Alguns arquivos essenciais estão faltando!</div>";
    $all_tests_passed = false;
}

// TESTE 2: Plugin ativo e classes carregadas
echo "<h2>🔌 Teste 2: Plugin e Classes</h2>";
echo "<div class='check-grid'>";

$plugin_active = is_plugin_active('car-drive-management/car-drive-management.php');
echo "<div class='check-card " . ($plugin_active ? 'status-ok' : 'status-error') . "'>";
echo "<strong>" . ($plugin_active ? '✅' : '❌') . " Plugin Ativo</strong><br>";
echo "<small>car-drive-management</small>";
echo "</div>";

$class_exists = class_exists('CarDriveCleanupWidget');
echo "<div class='check-card " . ($class_exists ? 'status-ok' : 'status-error') . "'>";
echo "<strong>" . ($class_exists ? '✅' : '❌') . " Classe Principal</strong><br>";
echo "<small>CarDriveCleanupWidget</small>";
echo "</div>";

$scanner_exists = class_exists('CarDriveFileScanner');
echo "<div class='check-card " . ($scanner_exists ? 'status-ok' : 'status-error') . "'>";
echo "<strong>" . ($scanner_exists ? '✅' : '❌') . " Scanner</strong><br>";
echo "<small>CarDriveFileScanner</small>";
echo "</div>";

$cleaner_exists = class_exists('CarDriveFileCleaner');
echo "<div class='check-card " . ($cleaner_exists ? 'status-ok' : 'status-error') . "'>";
echo "<strong>" . ($cleaner_exists ? '✅' : '❌') . " Cleaner</strong><br>";
echo "<small>CarDriveFileCleaner</small>";
echo "</div>";

echo "</div>";

if (!$plugin_active || !$class_exists) {
    $all_tests_passed = false;
}

// TESTE 3: Menus disponíveis
echo "<h2>📋 Teste 3: Menus Administrativos</h2>";

// Forçar carregamento dos menus se ainda não carregados
if (!did_action('admin_menu')) {
    do_action('admin_menu');
}

global $menu, $submenu;
$found_menus = [];

// Verificar menu principal
if (isset($menu) && is_array($menu)) {
    foreach ($menu as $menu_item) {
        if (isset($menu_item[2]) && strpos($menu_item[2], 'car-drive') !== false) {
            $found_menus[] = [
                'title' => $menu_item[0],
                'slug' => $menu_item[2],
                'type' => 'Menu Principal'
            ];
        }
    }
}

// Verificar submenus
if (isset($submenu) && is_array($submenu)) {
    foreach ($submenu as $parent => $items) {
        foreach ($items as $item) {
            if (isset($item[2]) && strpos($item[2], 'car-drive') !== false) {
                $parent_name = ($parent === 'tools.php') ? 'Ferramentas' : $parent;
                $found_menus[] = [
                    'title' => $item[0],
                    'slug' => $item[2], 
                    'type' => "Submenu de {$parent_name}"
                ];
            }
        }
    }
}

echo "<div class='check-grid'>";
if (!empty($found_menus)) {
    foreach ($found_menus as $menu_item) {
        echo "<div class='check-card status-ok'>";
        echo "<strong>✅ {$menu_item['title']}</strong><br>";
        echo "<small>{$menu_item['type']}<br>Slug: {$menu_item['slug']}</small>";
        echo "</div>";
    }
} else {
    echo "<div class='check-card status-error'>";
    echo "<strong>❌ Nenhum menu encontrado</strong><br>";
    echo "<small>Menus não foram carregados ainda</small>";
    echo "</div>";
    $all_tests_passed = false;
}
echo "</div>";

// TESTE 4: AJAX endpoints
echo "<h2>📡 Teste 4: Endpoints AJAX</h2>";
echo "<div class='test-item'>";
echo "<p><strong>Testando conectividade AJAX...</strong></p>";
echo "<button id='test-ajax' class='btn'>🧪 Testar AJAX</button>";
echo "<div id='ajax-results'></div>";
echo "</div>";

// TESTE 5: Permissões do usuário
echo "<h2>👤 Teste 5: Permissões do Usuário</h2>";
echo "<div class='check-grid'>";

$is_logged = is_user_logged_in();
echo "<div class='check-card " . ($is_logged ? 'status-ok' : 'status-error') . "'>";
echo "<strong>" . ($is_logged ? '✅' : '❌') . " Usuário Logado</strong><br>";
echo "<small>" . ($is_logged ? wp_get_current_user()->user_login : 'Não logado') . "</small>";
echo "</div>";

$has_perms = current_user_can('manage_options');
echo "<div class='check-card " . ($has_perms ? 'status-ok' : 'status-error') . "'>";
echo "<strong>" . ($has_perms ? '✅' : '❌') . " Permissões Admin</strong><br>";
echo "<small>manage_options</small>";
echo "</div>";

echo "</div>";

if (!$is_logged || !$has_perms) {
    $all_tests_passed = false;
}

// RESULTADO FINAL
echo "<h2>🎯 Resultado Final</h2>";

if ($all_tests_passed) {
    echo "<div class='success'>
        <h3>🎉 TODOS OS TESTES APROVADOS!</h3>
        <p>O widget está funcionando perfeitamente. Você pode acessá-lo agora!</p>
    </div>";
} else {
    echo "<div class='warning'>
        <h3>⚠️ ALGUNS TESTES FALHARAM</h3>
        <p>Verifique os itens marcados com ❌ acima e execute a correção automática.</p>
    </div>";
}

// Links de acesso
echo "<h2>🔗 Links de Acesso</h2>";
echo "<div style='text-align: center; margin: 30px 0;'>";

$admin_url = admin_url();
if (!empty($found_menus)) {
    foreach ($found_menus as $menu_item) {
        $url = $admin_url . 'admin.php?page=' . $menu_item['slug'];
        echo "<a href='{$url}' class='btn btn-success' target='_blank'>🧹 {$menu_item['title']}</a>";
    }
} else {
    echo "<a href='{$admin_url}tools.php?page=car-drive-cleanup-tools' class='btn' target='_blank'>🛠️ Tentar Ferramentas</a>";
}

echo "<a href='{$admin_url}' class='btn' target='_blank'>🏠 Dashboard</a>";
echo "<a href='CORRECAO-RAPIDA-WIDGET.php' class='btn btn-danger' target='_blank'>🔧 Executar Correção</a>";

echo "</div>";

echo "<div class='info'>
    <h3>💡 PRÓXIMOS PASSOS</h3>
    <ol>
        <li>Se todos os testes passaram, <strong>acesse o widget</strong> pelos links acima</li>
        <li>Se alguns falharam, <strong>execute a correção automática</strong></li>
        <li>Teste o <strong>scan de arquivos</strong> no widget</li>
        <li><strong>Delete arquivos de teste</strong> após confirmar funcionamento</li>
    </ol>
</div>";

echo "</div>";

// JavaScript para teste AJAX
echo "<script>
document.getElementById('test-ajax').addEventListener('click', function() {
    const button = this;
    const results = document.getElementById('ajax-results');
    
    button.disabled = true;
    button.textContent = '🧪 Testando...';
    results.innerHTML = '<p>Enviando requisição AJAX...</p>';
    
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
            results.innerHTML = '<div style=\"background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0;\">✅ AJAX funcionando! Scanner respondeu corretamente.</div>';
        } else {
            results.innerHTML = '<div style=\"background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin: 10px 0;\">⚠️ AJAX respondeu mas com erro: ' + (data.data || 'Erro desconhecido') + '</div>';
        }
    })
    .catch(error => {
        results.innerHTML = '<div style=\"background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 10px 0;\">❌ Erro na conexão AJAX: ' + error + '</div>';
    })
    .finally(() => {
        button.disabled = false;
        button.textContent = '🧪 Testar AJAX';
    });
});
</script>";
?>
