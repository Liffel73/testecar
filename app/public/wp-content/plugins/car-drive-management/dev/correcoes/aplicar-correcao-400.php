<?php
/**
 * APLICAR CORREÇÃO ERRO 400 - EXECUÇÃO RÁPIDA
 * Execute este arquivo para aplicar a correção automaticamente
 */

// Detectar se está sendo acessado via CLI ou Web
$is_cli = php_sapi_name() === 'cli';

if (!$is_cli) {
    // Acesso via Web - mostrar interface
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Aplicar Correção Erro 400</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 600px;
                margin: 50px auto;
                padding: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            .box {
                background: white;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            }
            h1 { color: #333; margin-top: 0; }
            .success { color: #28a745; padding: 15px; background: #d4edda; border-radius: 8px; margin: 20px 0; }
            .error { color: #721c24; padding: 15px; background: #f8d7da; border-radius: 8px; margin: 20px 0; }
            .info { color: #0c5460; padding: 15px; background: #d1ecf1; border-radius: 8px; margin: 20px 0; }
            .button {
                display: inline-block;
                padding: 12px 30px;
                background: #28a745;
                color: white;
                text-decoration: none;
                border-radius: 6px;
                margin: 10px 5px;
                font-weight: 500;
            }
            .button:hover { background: #218838; }
            pre { background: #f4f4f4; padding: 15px; border-radius: 6px; overflow-x: auto; }
        </style>
    </head>
    <body>
        <div class="box">
            <h1>🔧 Correção Rápida - Erro 400</h1>
            <?php
}

// Verificar se os arquivos necessários existem
$plugin_dir = dirname(__FILE__);
$fix_file = $plugin_dir . '/includes/fix-ajax-400-error.php';
$main_file = $plugin_dir . '/car-drive-management.php';

$messages = [];
$has_error = false;

// 1. Verificar arquivo de correção
if (file_exists($fix_file)) {
    $messages[] = ['success', '✅ Arquivo de correção existe'];
} else {
    $messages[] = ['error', '❌ Arquivo de correção não encontrado'];
    $has_error = true;
}

// 2. Verificar se está incluído no plugin principal
if (file_exists($main_file)) {
    $content = file_get_contents($main_file);
    if (strpos($content, 'fix-ajax-400-error.php') !== false) {
        $messages[] = ['success', '✅ Correção já está ativa no plugin'];
    } else {
        // Tentar adicionar
        $search = "// CORREÇÃO ERRO 400 AJAX - PRIORIDADE MÁXIMA";
        if (strpos($content, $search) === false) {
            // Adicionar o include
            $add_after = "// CORREÇÃO DEFINITIVA PARA DUPLICAÇÃO DE ROTAS v2.0.1";
            $new_include = "\n\n// CORREÇÃO ERRO 400 AJAX - PRIORIDADE MÁXIMA\nif (file_exists(plugin_dir_path(__FILE__) . 'includes/fix-ajax-400-error.php')) {\n    require_once plugin_dir_path(__FILE__) . 'includes/fix-ajax-400-error.php';\n}";
            
            $content = str_replace($add_after, $add_after . $new_include, $content);
            
            if (file_put_contents($main_file, $content)) {
                $messages[] = ['success', '✅ Correção aplicada ao plugin principal'];
            } else {
                $messages[] = ['error', '❌ Erro ao modificar plugin principal'];
                $has_error = true;
            }
        } else {
            $messages[] = ['info', 'ℹ️ Correção já estava presente'];
        }
    }
} else {
    $messages[] = ['error', '❌ Arquivo principal do plugin não encontrado'];
    $has_error = true;
}

// 3. Limpar cache se possível
if (function_exists('opcache_reset')) {
    opcache_reset();
    $messages[] = ['success', '✅ Cache de opcodes limpo'];
}

// Exibir mensagens
if ($is_cli) {
    // Saída para CLI
    echo "\n========================================\n";
    echo "  CORREÇÃO ERRO 400 - CAR DRIVE\n";
    echo "========================================\n\n";
    
    foreach ($messages as $msg) {
        echo $msg[1] . "\n";
    }
    
    if (!$has_error) {
        echo "\n✅ CORREÇÃO APLICADA COM SUCESSO!\n";
        echo "\nPróximos passos:\n";
        echo "1. Desative e reative o plugin\n";
        echo "2. Limpe o cache do navegador\n";
        echo "3. Teste o sistema\n";
    } else {
        echo "\n❌ HOUVE ERROS NA APLICAÇÃO\n";
        echo "Verifique as mensagens acima\n";
    }
    
    echo "\n========================================\n\n";
} else {
    // Saída para Web
    foreach ($messages as $msg) {
        echo "<div class='{$msg[0]}'>{$msg[1]}</div>";
    }
    
    if (!$has_error) {
        ?>
        <div class="success">
            <h2>✅ Correção Aplicada com Sucesso!</h2>
            <p>Agora você precisa:</p>
            <ol>
                <li><strong>Desativar e reativar</strong> o plugin Car Drive</li>
                <li><strong>Limpar o cache</strong> do navegador (Ctrl+F5)</li>
                <li><strong>Testar</strong> a mudança de status</li>
            </ol>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="teste-ajax-400.php" class="button">🧪 Testar Correção</a>
            <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="button">📋 Ver Rotas</a>
        </div>
        <?php
    } else {
        ?>
        <div class="error">
            <h2>❌ Erro na Aplicação</h2>
            <p>Verifique as mensagens acima e tente novamente.</p>
            <p>Se o problema persistir, aplique a correção manualmente.</p>
        </div>
        <?php
    }
    
    ?>
        <div class="info" style="margin-top: 30px;">
            <h3>📝 Instruções Manuais</h3>
            <p>Se preferir aplicar manualmente:</p>
            <ol>
                <li>Verifique se o arquivo <code>includes/fix-ajax-400-error.php</code> existe</li>
                <li>Adicione no arquivo <code>car-drive-management.php</code>:
                    <pre>// CORREÇÃO ERRO 400 AJAX
if (file_exists(plugin_dir_path(__FILE__) . 'includes/fix-ajax-400-error.php')) {
    require_once plugin_dir_path(__FILE__) . 'includes/fix-ajax-400-error.php';
}</pre>
                </li>
                <li>Desative e reative o plugin</li>
                <li>Limpe o cache e teste</li>
            </ol>
        </div>
        
        </div>
    </body>
    </html>
    <?php
}
