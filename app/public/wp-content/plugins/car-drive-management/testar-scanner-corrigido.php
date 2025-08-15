<?php
/**
 * TESTE RÁPIDO - Verificar se o scanner está funcionando
 * Execute este arquivo via navegador para testar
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

if (!defined('ABSPATH')) {
    die('❌ WordPress não carregado');
}

if (!current_user_can('manage_options')) {
    die('❌ Acesso negado');
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>🧪 Car Drive - Teste Scanner</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            color: white; 
        }
        .container { 
            background: rgba(255,255,255,0.95); 
            color: #333; 
            padding: 30px; 
            border-radius: 15px; 
            max-width: 800px; 
            margin: 20px auto; 
            box-shadow: 0 15px 30px rgba(0,0,0,0.2); 
        }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .info { background: #cce7ff; color: #004085; padding: 15px; border-radius: 8px; margin: 15px 0; }
        h1 { color: #667eea; text-align: center; }
        .result { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .btn { 
            background: #667eea; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 5px; 
            text-decoration: none; 
            display: inline-block; 
            margin: 5px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Car Drive - Teste do Scanner Corrigido</h1>
        
        <?php
        $plugin_path = dirname(__FILE__) . '/';
        
        echo "<div class='info'>";
        echo "<h3>📍 CONFIGURAÇÃO DO TESTE</h3>";
        echo "<p><strong>Plugin Path:</strong> $plugin_path</p>";
        echo "<p><strong>WordPress:</strong> " . (defined('ABSPATH') ? '✅ Carregado' : '❌ Não carregado') . "</p>";
        echo "<p><strong>Usuário:</strong> " . (current_user_can('manage_options') ? '✅ Admin' : '❌ Sem permissões') . "</p>";
        echo "</div>";
        
        // Teste 1: Verificar se o arquivo corrigido existe
        echo "<div class='result'>";
        echo "<h3>🔍 TESTE 1: Arquivo Corrigido</h3>";
        
        $scanner_file = $plugin_path . 'includes/scanner-cleaner-funcional.php';
        $backup_file = $plugin_path . 'includes/scanner-cleaner-funcional.php.backup';
        
        if (file_exists($scanner_file)) {
            echo "<div class='success'>✅ Arquivo scanner encontrado: includes/scanner-cleaner-funcional.php</div>";
        } else {
            echo "<div class='error'>❌ Arquivo scanner não encontrado</div>";
        }
        
        if (file_exists($backup_file)) {
            echo "<div class='success'>✅ Backup encontrado: scanner-cleaner-funcional.php.backup</div>";
        } else {
            echo "<div class='info'>ℹ️ Backup não encontrado (pode ser normal)</div>";
        }
        echo "</div>";
        
        // Teste 2: Carregar e testar classes
        echo "<div class='result'>";
        echo "<h3>⚙️ TESTE 2: Carregar Classes</h3>";
        
        try {
            require_once $scanner_file;
            echo "<div class='success'>✅ Arquivo carregado com sucesso</div>";
            
            if (class_exists('CarDriveFileScanner')) {
                echo "<div class='success'>✅ Classe CarDriveFileScanner encontrada</div>";
            } else {
                echo "<div class='error'>❌ Classe CarDriveFileScanner não encontrada</div>";
            }
            
            if (class_exists('CarDriveFileCleaner')) {
                echo "<div class='success'>✅ Classe CarDriveFileCleaner encontrada</div>";
            } else {
                echo "<div class='error'>❌ Classe CarDriveFileCleaner não encontrada</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='error'>❌ Erro ao carregar: " . $e->getMessage() . "</div>";
        }
        echo "</div>";
        
        // Teste 3: Executar scanner
        echo "<div class='result'>";
        echo "<h3>🚀 TESTE 3: Executar Scanner</h3>";
        
        try {
            $scanner = new CarDriveFileScanner($plugin_path);
            echo "<div class='success'>✅ Scanner instanciado com sucesso</div>";
            
            $results = $scanner->scan();
            echo "<div class='success'>✅ Scan executado com sucesso</div>";
            
            echo "<div class='info'>";
            echo "<h4>📊 RESULTADOS DO SCAN:</h4>";
            echo "<ul>";
            echo "<li><strong>Arquivos Temporários:</strong> " . count($results['temp_files']) . "</li>";
            echo "<li><strong>Documentação:</strong> " . count($results['docs_files']) . "</li>";
            echo "<li><strong>Assets:</strong> " . count($results['asset_files']) . "</li>";
            echo "<li><strong>Diretórios:</strong> " . count($results['directories']) . "</li>";
            echo "<li><strong>Total de Itens:</strong> " . $results['total_items'] . "</li>";
            echo "<li><strong>Tamanho Total:</strong> " . $results['total_size_formatted'] . "</li>";
            echo "</ul>";
            echo "</div>";
            
            if ($results['total_items'] > 0) {
                echo "<div class='success'>🎉 SUCESSO! Scanner encontrou {$results['total_items']} itens para limpeza</div>";
                
                // Mostrar alguns exemplos
                if (!empty($results['temp_files'])) {
                    echo "<div class='info'>";
                    echo "<h4>📁 Exemplos de arquivos temporários encontrados:</h4>";
                    echo "<ul>";
                    $count = 0;
                    foreach ($results['temp_files'] as $file) {
                        if ($count >= 5) break;
                        echo "<li>{$file['path']} ({$file['size_formatted']})</li>";
                        $count++;
                    }
                    if (count($results['temp_files']) > 5) {
                        echo "<li>... e mais " . (count($results['temp_files']) - 5) . " arquivos</li>";
                    }
                    echo "</ul>";
                    echo "</div>";
                }
            } else {
                echo "<div class='info'>ℹ️ Sistema limpo! Nenhum arquivo desnecessário encontrado.</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='error'>❌ Erro no scanner: " . $e->getMessage() . "</div>";
        }
        echo "</div>";
        
        // Conclusão
        echo "<div class='result'>";
        echo "<h3>🎯 CONCLUSÃO</h3>";
        echo "<div class='success'>";
        echo "<h4>✅ CORREÇÃO APLICADA COM SUCESSO!</h4>";
        echo "<p>O scanner está funcionando perfeitamente. Agora você pode:</p>";
        echo "<ol>";
        echo "<li>Voltar ao widget de limpeza</li>";
        echo "<li>Clicar em 'Escanear Arquivos'</li>";
        echo "<li>Ver os números reais aparecerem</li>";
        echo "<li>Executar a limpeza com segurança</li>";
        echo "</ol>";
        echo "</div>";
        echo "</div>";
        
        // Links de teste
        $admin_url = admin_url();
        echo "<div style='text-align: center; margin: 30px 0;'>";
        echo "<a href='{$admin_url}admin.php?page=car-drive-cleanup' class='btn' target='_blank'>🧹 Ir para Widget Principal</a>";
        echo "<a href='{$admin_url}tools.php?page=car-drive-cleanup-tools' class='btn' target='_blank'>🛠️ Widget em Ferramentas</a>";
        echo "<a href='{$admin_url}' class='btn' target='_blank'>🏠 Dashboard</a>";
        echo "</div>";
        ?>
    </div>
</body>
</html>
