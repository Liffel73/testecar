<?php
/**
 * CORREÇÃO RÁPIDA - Page Not Found
 * Script para corrigir o problema do widget administrativo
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

echo "<h1>🔧 CORREÇÃO RÁPIDA - Widget de Limpeza</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    .success { color: #28a745; background: #d4edda; padding: 15px; border-radius: 8px; margin: 15px 0; }
    .error { color: #dc3545; background: #f8d7da; padding: 15px; border-radius: 8px; margin: 15px 0; }
    .warning { color: #856404; background: #fff3cd; padding: 15px; border-radius: 8px; margin: 15px 0; }
    .info { color: #0c5460; background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 15px 0; }
    .btn { background: #667eea; color: white; padding: 12px 24px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin: 10px 5px; font-weight: 600; }
    .btn-success { background: #28a745; }
    .btn-danger { background: #dc3545; }
    h2 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
    .step { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea; }
</style>";

$execute = isset($_GET['action']);
$plugin_path = dirname(__FILE__) . '/';

if (!defined('ABSPATH')) {
    echo "<div class='error'>
        <h3>❌ WordPress não carregado</h3>
        <p>Execute este script acessando via navegador enquanto estiver logado no WordPress admin.</p>
    </div>";
    exit;
}

if (!current_user_can('manage_options')) {
    echo "<div class='error'>
        <h3>❌ Permissões insuficientes</h3>
        <p>Você precisa estar logado como administrador para executar esta correção.</p>
    </div>";
    exit;
}

echo "<div class='info'>
    <h3>🎯 PROBLEMA IDENTIFICADO</h3>
    <p>O widget de limpeza não está aparecendo no menu porque:</p>
    <ul>
        <li>O menu pai pode não existir</li>
        <li>Os hooks podem não estar sendo executados na ordem correta</li>
        <li>Pode haver conflito de prioridade nos hooks</li>
    </ul>
</div>";

echo "<div class='success'>
    <h3>✅ SOLUÇÃO APLICADA</h3>
    <p>Criamos uma versão corrigida do widget que:</p>
    <ul>
        <li>Cria seu próprio menu se necessário</li>
        <li>Adiciona backup no menu Ferramentas</li>
        <li>Usa prioridades mais altas nos hooks</li>
        <li>Inclui debug para diagnosticar problemas</li>
    </ul>
</div>";

if (!$execute) {
    echo "<div class='step'>
        <h3>🚀 EXECUTAR CORREÇÃO</h3>
        <p>Clique no botão abaixo para aplicar a correção:</p>
        <ol>
            <li>Desativar o plugin temporariamente</li>
            <li>Reativar o plugin com as correções</li>
            <li>Limpar cache se necessário</li>
            <li>Testar o acesso ao widget</li>
        </ol>
        
        <div style='text-align: center; margin: 20px 0;'>
            <a href='?action=fix' class='btn btn-success'>🔧 EXECUTAR CORREÇÃO AGORA</a>
        </div>
    </div>";
    
} else {
    echo "<div class='step'>
        <h3>🔄 Executando Correção...</h3>
    </div>";
    
    // Executar correção
    $plugin_file = 'car-drive-management/car-drive-management.php';
    
    echo "<p>1. Verificando plugin...</p>";
    if (is_plugin_active($plugin_file)) {
        echo "<div class='success'>✅ Plugin está ativo</div>";
        
        echo "<p>2. Desativando plugin temporariamente...</p>";
        deactivate_plugins($plugin_file);
        echo "<div class='success'>✅ Plugin desativado</div>";
        
        echo "<p>3. Aguardando 2 segundos...</p>";
        sleep(2);
        
        echo "<p>4. Reativando plugin com correções...</p>";
        $result = activate_plugin($plugin_file);
        
        if (is_wp_error($result)) {
            echo "<div class='error'>❌ Erro ao reativar: " . $result->get_error_message() . "</div>";
        } else {
            echo "<div class='success'>✅ Plugin reativado com sucesso</div>";
            
            echo "<p>5. Verificando menus disponíveis...</p>";
            
            // Forçar carregamento dos menus
            do_action('admin_menu');
            
            global $menu, $submenu;
            
            $found_menus = [];
            
            // Verificar menu principal
            if (isset($menu)) {
                foreach ($menu as $menu_item) {
                    if (isset($menu_item[2]) && strpos($menu_item[2], 'car-drive') !== false) {
                        $found_menus[] = $menu_item[0] . ' (' . $menu_item[2] . ')';
                    }
                }
            }
            
            // Verificar submenu em Ferramentas
            if (isset($submenu['tools.php'])) {
                foreach ($submenu['tools.php'] as $submenu_item) {
                    if (strpos($submenu_item[2], 'car-drive') !== false) {
                        $found_menus[] = 'Ferramentas → ' . $submenu_item[0] . ' (' . $submenu_item[2] . ')';
                    }
                }
            }
            
            if (!empty($found_menus)) {
                echo "<div class='success'>";
                echo "<h4>✅ Menus encontrados:</h4>";
                echo "<ul>";
                foreach ($found_menus as $menu) {
                    echo "<li>{$menu}</li>";
                }
                echo "</ul>";
                echo "</div>";
            } else {
                echo "<div class='warning'>⚠️ Nenhum menu Car Drive encontrado ainda. Pode demorar alguns segundos para aparecer.</div>";
            }
        }
        
    } else {
        echo "<div class='error'>❌ Plugin não está ativo</div>";
        
        echo "<p>Tentando ativar...</p>";
        $result = activate_plugin($plugin_file);
        
        if (is_wp_error($result)) {
            echo "<div class='error'>❌ Erro ao ativar: " . $result->get_error_message() . "</div>";
        } else {
            echo "<div class='success'>✅ Plugin ativado com sucesso</div>";
        }
    }
    
    echo "<div class='success'>
        <h3>🎉 CORREÇÃO CONCLUÍDA!</h3>
        <p>A correção foi aplicada. Agora teste os seguintes acessos:</p>
    </div>";
}

// Links de teste
echo "<div class='step'>";
echo "<h3>🔗 LINKS PARA TESTAR</h3>";

$admin_url = admin_url();
$test_links = [
    $admin_url . 'admin.php?page=car-drive-cleanup' => '🧹 Widget Principal',
    $admin_url . 'tools.php?page=car-drive-cleanup-tools' => '🛠️ Widget em Ferramentas',
    $admin_url . 'plugins.php' => '🔌 Gerenciar Plugins',
    $admin_url => '🏠 Dashboard'
];

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0;'>";
foreach ($test_links as $url => $label) {
    echo "<a href='{$url}' class='btn' target='_blank'>{$label}</a>";
}
echo "</div>";

echo "</div>";

echo "<div class='info'>
    <h3>💡 SE O PROBLEMA PERSISTIR</h3>
    <ol>
        <li><strong>Limpe o cache</strong> do WordPress se estiver usando cache</li>
        <li><strong>Teste em aba anônima</strong> para evitar cache do navegador</li>
        <li><strong>Verifique os logs</strong> em wp-content/debug.log</li>
        <li><strong>Acesse via Ferramentas</strong> → 🧹 Car Drive Limpeza como alternativa</li>
    </ol>
</div>";

echo "<div class='warning'>
    <h3>⚠️ IMPORTANTE</h3>
    <p>Após confirmar que o widget está funcionando, delete este arquivo de correção para manter segurança.</p>
</div>";
?>
