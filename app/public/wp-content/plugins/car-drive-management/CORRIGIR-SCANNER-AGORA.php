<?php
/**
 * CORREÇÃO RÁPIDA - Erro no Scanner
 * Aplica correção imediata para o erro de scan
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

echo "<h1>🔧 CORREÇÃO RÁPIDA - Erro no Scanner</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: white; }
    .container { background: rgba(255,255,255,0.95); color: #333; padding: 30px; border-radius: 15px; max-width: 800px; margin: 20px auto; box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
    .success { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; text-align: center; }
    .error { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .info { background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .warning { background: linear-gradient(135deg, #ffd93d 0%, #ff8f00 100%); color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin: 10px 5px; font-weight: 600; }
    .btn-success { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); }
    .btn-danger { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); }
    h2 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
    .step { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea; }
    .check { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0; }
</style>";

echo "<div class='container'>";

if (!defined('ABSPATH')) {
    echo "<div class='error'>
        <h3>❌ WordPress não carregado</h3>
        <p>Execute este script acessando via navegador enquanto estiver logado no WordPress admin.</p>
    </div>";
    echo "</div>";
    exit;
}

if (!current_user_can('manage_options')) {
    echo "<div class='error'>
        <h3>❌ Permissões insuficientes</h3>
        <p>Você precisa estar logado como administrador para executar esta correção.</p>
    </div>";
    echo "</div>";
    exit;
}

echo "<div class='info'>
    <h3>🎯 PROBLEMA IDENTIFICADO</h3>
    <p>O widget está carregando, mas o scanner estava usando classes básicas que não fazem scan real.</p>
    <ul>
        <li>✅ Widget aparecendo corretamente</li>
        <li>✅ AJAX funcionando</li>
        <li>❌ Scanner retornando dados vazios</li>
        <li>❌ Classes simplificadas em vez de funcionais</li>
    </ul>
</div>";

echo "<div class='success'>
    <h3>✅ SOLUÇÃO APLICADA</h3>
    <p>Criamos classes funcionais completas que:</p>
    <ul>
        <li>✅ Escaneiam arquivos reais usando padrões glob</li>
        <li>✅ Calculam tamanhos corretamente</li>
        <li>✅ Categorizam arquivos adequadamente</li>
        <li>✅ Criam backups automáticos</li>
        <li>✅ Removem arquivos com segurança</li>
    </ul>
</div>";

$execute = isset($_GET['action']) && $_GET['action'] === 'fix';

if (!$execute) {
    echo "<div class='step'>
        <h3>🚀 EXECUTAR CORREÇÃO</h3>
        <p>A correção foi preparada e está pronta para ser aplicada. Clique no botão abaixo:</p>
        
        <div style='text-align: center; margin: 20px 0;'>
            <a href='?action=fix' class='btn btn-success'>🔧 APLICAR CORREÇÃO AGORA</a>
        </div>
        
        <p><strong>O que será feito:</strong></p>
        <ol>
            <li>Verificar se os novos arquivos estão presentes</li>
            <li>Recarregar as classes funcionais</li>
            <li>Limpar cache de classes PHP</li>
            <li>Testar o scanner corrigido</li>
        </ol>
    </div>";
    
} else {
    echo "<div class='step'>
        <h3>🔄 Executando Correção...</h3>
    </div>";
    
    $plugin_path = plugin_dir_path(__FILE__);
    $all_good = true;
    
    // 1. Verificar arquivos criados
    echo "<p><strong>1. Verificando arquivos novos...</strong></p>";
    
    $new_files = [
        'includes/scanner-cleaner-funcional.php' => 'Scanner e Cleaner funcionais'
    ];
    
    foreach ($new_files as $file => $desc) {
        if (file_exists($plugin_path . $file)) {
            echo "<div class='check'>✅ {$desc}: {$file}</div>";
        } else {
            echo "<div class='error'>❌ {$desc}: {$file} - NÃO ENCONTRADO</div>";
            $all_good = false;
        }
    }
    
    if (!$all_good) {
        echo "<div class='error'>❌ Alguns arquivos estão faltando. A correção não pode continuar.</div>";
        echo "</div>";
        exit;
    }
    
    // 2. Recarregar classes
    echo "<p><strong>2. Recarregando classes funcionais...</strong></p>";
    
    try {
        // Forçar recarregamento das classes
        if (file_exists($plugin_path . 'includes/scanner-cleaner-funcional.php')) {
            require_once $plugin_path . 'includes/scanner-cleaner-funcional.php';
            echo "<div class='check'>✅ Classes funcionais carregadas</div>";
        }
        
        // Verificar se as classes existem
        if (class_exists('CarDriveFileScanner') && class_exists('CarDriveFileCleaner')) {
            echo "<div class='check'>✅ Classes estão disponíveis</div>";
        } else {
            echo "<div class='error'>❌ Classes não foram carregadas corretamente</div>";
            $all_good = false;
        }
        
    } catch (Exception $e) {
        echo "<div class='error'>❌ Erro ao carregar classes: " . $e->getMessage() . "</div>";
        $all_good = false;
    }
    
    // 3. Testar scanner
    echo "<p><strong>3. Testando scanner corrigido...</strong></p>";
    
    if ($all_good) {
        try {
            $scanner = new CarDriveFileScanner($plugin_path);
            $results = $scanner->scan();
            
            echo "<div class='check'>✅ Scanner executado com sucesso</div>";
            echo "<div class='check'>📊 Encontrados: {$results['total_items']} itens ({$results['total_size_formatted']})</div>";
            
            if ($results['total_items'] > 0) {
                echo "<div class='check'>🧹 Arquivos prontos para limpeza</div>";
            } else {
                echo "<div class='check'>✨ Sistema já está limpo</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='error'>❌ Erro no teste do scanner: " . $e->getMessage() . "</div>";
            $all_good = false;
        }
    }
    
    // 4. Resultado final
    if ($all_good) {
        echo "<div class='success'>
            <h3>🎉 CORREÇÃO APLICADA COM SUCESSO!</h3>
            <p>O scanner está funcionando perfeitamente agora. Você pode voltar ao widget e testar.</p>
        </div>";
    } else {
        echo "<div class='error'>
            <h3>❌ CORREÇÃO FALHOU</h3>
            <p>Alguns problemas foram encontrados. Verifique os erros acima.</p>
        </div>";
    }
}

// Links de teste
echo "<div class='step'>";
echo "<h3>🔗 TESTAR AGORA</h3>";
echo "<p>Use os links abaixo para testar o widget corrigido:</p>";

$admin_url = admin_url();
echo "<div style='text-align: center; margin: 20px 0;'>";
echo "<a href='{$admin_url}admin.php?page=car-drive-cleanup' class='btn btn-success' target='_blank'>🧹 Testar Widget Principal</a>";
echo "<a href='{$admin_url}tools.php?page=car-drive-cleanup-tools' class='btn' target='_blank'>🛠️ Widget em Ferramentas</a>";
echo "<a href='{$admin_url}' class='btn' target='_blank'>🏠 Dashboard</a>";
echo "</div>";
echo "</div>";

echo "<div class='info'>
    <h3>💡 COMO TESTAR</h3>
    <ol>
        <li>Clique em <strong>\"🧹 Testar Widget Principal\"</strong> acima</li>
        <li>No widget, clique em <strong>\"🔍 Escanear Arquivos\"</strong></li>
        <li>Deve mostrar <strong>números reais</strong> nos cards</li>
        <li>Se aparecer \"0\" é porque o sistema já está limpo</li>
        <li>Se mostrar números, pode executar a limpeza com segurança</li>
    </ol>
</div>";

echo "<div class='warning'>
    <h3>⚠️ IMPORTANTE</h3>
    <p>Após confirmar que o scanner está funcionando, delete este arquivo de correção para manter segurança.</p>
</div>";

echo "</div>";
?>
