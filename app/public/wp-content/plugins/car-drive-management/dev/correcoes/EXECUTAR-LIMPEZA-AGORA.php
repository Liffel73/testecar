<?php
/**
 * LIMPEZA RÁPIDA E SEGURA
 * Execute este arquivo para limpar arquivos desnecessários
 */

// Tentar carregar WordPress de várias formas
if (!defined('ABSPATH')) {
    // Tentar caminhos possíveis para wp-config.php
    $config_paths = [
        dirname(__FILE__) . '/../../../../../wp-config.php',
        dirname(__FILE__) . '/../../../../wp-config.php',
        dirname(__FILE__) . '/../../../wp-config.php',
        dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/wp-config.php',
        $_SERVER['DOCUMENT_ROOT'] . '/wp-config.php'
    ];
    
    $wp_loaded = false;
    foreach ($config_paths as $config_path) {
        if (file_exists($config_path)) {
            require_once $config_path;
            $wp_loaded = true;
            break;
        }
    }
    
    // Se não conseguir carregar WordPress, continuar sem ele
    if (!$wp_loaded) {
        define('ABSPATH', dirname(__FILE__) . '/../../../../../');
    }
}

echo "<h1>🧹 Limpeza Rápida - Car Drive Management</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    .success { color: #28a745; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .danger { color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: #0c5460; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .warning { color: #856404; background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #ffeaa7; }
    .file-list { font-family: monospace; background: #f8f9fa; padding: 10px; border-radius: 5px; }
    .btn { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 10px 5px; text-decoration: none; display: inline-block; }
    .btn-danger { background: #dc3545; }
    .progress { background: #e9ecef; border-radius: 4px; overflow: hidden; margin: 10px 0; }
    .progress-bar { height: 20px; background: #007cba; transition: width 0.3s ease; }
    .summary { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 20px; margin: 20px 0; }
    .files-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px; margin: 20px 0; }
    .file-category { border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; }
    .file-category h4 { margin: 0 0 10px 0; color: #495057; }
    .file-item { padding: 2px 0; font-size: 12px; color: #6c757d; }
    table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #f8f9fa; font-weight: bold; }
    .size { text-align: right; }
</style>";

$plugin_path = dirname(__FILE__) . '/';
$execute = isset($_GET['execute']) && $_GET['execute'] === 'true';

// Lista de arquivos/diretórios específicos para excluir
$items_to_delete = [
    // Arquivos .bat e .ps1
    'aplicar-correcao-empresas.bat',
    'aplicar-correcoes-finais.bat',
    'aplicar-correcoes.sh',
    'aplicar-versao-simples.bat',
    'corrigir-botoes-emojis.bat',
    'corrigir-menu-mobile.bat',
    'corrigir-pagina-branca.bat',
    'css-final-aplicado.bat',
    'fix-definitivo-v2.bat',
    'fix-icon-rotation.bat',
    'fix-visual-menu.bat',
    'fix-zindex.bat',
    'icone-corrigido.bat',
    'limpar-cache-css.bat',
    'limpar-cache-final.bat',
    'limpar-cache-loop.bat',
    'limpar-cache-quick-actions.bat',
    'run-cleanup.bat',
    'SOLUCAO-FINAL-BOTOES-AZUIS.bat',
    'solucao-final-unificada.bat',
    'testar-filtros-responsivos.bat',
    'criar-dummy-files.ps1',
    'limpar-plugin.ps1',
    
    // Scripts PHP temporários
    'analisar-dependencias.php',
    'analisar-web.php',
    'aplicar-alteracoes-validacao.php',
    'auto-clean.php',
    'cleanup-plugin.php',
    'cleanup-script.php',
    'correcao-final-menu.php',
    'correcao-pos-limpeza.php',
    'desabilitar-nav-antigo.php',
    'diagnostico-botoes.php',
    'diagnostico-menu-mobile.php',
    'disable-old-mobile-scripts.php',
    'emergency-fix-quick-actions.php',
    'emergency-menu-fix.php',
    'fix-all-issues.php',
    'fix-close-button.php',
    'fix-console-errors.php',
    'fix-empresas-simple.php',
    'fix-empresas-status-complexo.php',
    'fix-loop-mobile-menu.php',
    'fix-margin-left.php',
    'fix-menu-desktop.php',
    'fix-menu-direto.php',
    'fix-menu-mobile-definitivo.php',
    'fix-mobile-menu-duplicate.php',
    'fix-pagina-branca.php',
    'fix-simples-espaco-top.php',
    'fix-version-error.php',
    'forcar-menu-mobile.php',
    'force-update-mobile-header.php',
    'implement-responsive.php',
    'limpar-css-nao-utilizados.php',
    'limpeza-manual.php',
    'mobile-menu-force.php',
    'quick-fix-validations.php',
    'regenerate-combined-js.php',
    'remover-arquivos.php',
    'status-melhorias.php',
    'system-diagnostic.php',
    'test-menu-mobile.php',
    'teste-botao-escondido.php',
    'teste-botoes.php',
    'teste-erro-console.php',
    'teste-erro-version.php',
    'teste-menu-corrigido.php',
    'teste-menu-mobile.php',
    'teste-validacao-duplicidade.php',
    'update-main-file.php',
    'verificacao-final-menu.php',
    'verificar-css.php',
    
    // Arquivos JavaScript temporários
    'debug-menu-mobile.js',
    'teste-empresas-console.js',
    'teste-validacao-duplicidade.js',
    
    // Arquivos HTML de teste
    'teste-emojis.html',
    'teste-filtros-responsivos.html',
    
    // Documentação desnecessária (seleção dos principais)
    'ACAO-IMEDIATA-BOTOES.md',
    'ACAO-IMEDIATA.txt',
    'ACAO-ZINDEX.txt',
    'ALTERACOES-VALIDACAO.md',
    'BUTTON-FIX-APPLIED.md',
    'BUTTONS-CENTERED.md',
    'CENTRALIZACAO-COMPLETA.txt',
    'CHECKLIST-FINAL.md',
    'checklist.md',
    'CONSOLE-ERRORS-FIXED.md',
    'CORRECAO-BOTOES-FINAL.md',
    'CORRECAO-BOTOES-TABELA.md',
    'CORRECAO-MENU-MOBILE.md',
    'CORRECAO-MOBILE-HEADER-DOCS.md',
    'CORRECAO-SIMPLES-ESPACO-TOP.md',
    'CORRECOES-APLICADAS.md',
    'CORRECOES-CSS-APLICADAS.md',
    'CSS-FINAL-APPLIED.md',
    'EXECUTE-AGORA.md',
    'FILTROS-RESPONSIVOS.md',
    'FIX-DEFINITIVO-MENU-MOBILE-V2.md',
    'FIX-DOUBLE-ICON-COMPLETE.md',
    'FIX-VISUAL-MENU.md',
    'FIX-ZINDEX-MENU.md',
    'IMPLEMENTACAO-COMPLETA.md',
    'IMPORTANTE-LIMPAR-CACHE.txt',
    'INSTRUCOES-CORRECAO-EMPRESAS.md',
    'INSTRUCOES-TESTE-MENU.md',
    'INSTRUCOES-TESTE-MOBILE-HEADER.md',
    'LEIA-AGORA-BOTOES.txt',
    'LEIA-CENTRALIZACAO.txt',
    'LOOP-MENU-MOBILE-CORRIGIDO.md',
    'MENU-DESKTOP-FIX.md',
    'MENU-MOBILE-FINAL-CORRIGIDO.md',
    'MENU-MOBILE-FIX.md',
    'MOBILE-FIX-README.md',
    'PRONTO-SIMPLES.md',
    'PRONTO.md',
    'QUICK-ACTIONS-CLEAN-CODE.md',
    'QUICK-ACTIONS-FIXED.md',
    'README-FINAL.md',
    'README-RESPONSIVO.md',
    'README-VERSAO-SIMPLES.md',
    'README2.md',
    'RESULTADO-FINAL-QUICK-ACTIONS.txt',
    'RESUMO-CORRECOES-CSS.md',
    'RESUMO-EXECUTIVO-FINAL.md',
    'RESUMO-FILTROS-RESPONSIVOS.md',
    'RESUMO-FINAL-BOTOES-AZUIS.md',
    'RESUMO-FINAL-CENTRALIZACAO.md',
    'RESUMO-FINAL-COMPLETO.md',
    'SOLUCAO-COMPLETA-BOTOES.md',
    'SOLUCAO-DEFINITIVA-BOTOES.md',
    'SOLUCAO-DEFINITIVA-V2-MENU.md',
    'SOLUCAO-FINAL-MENU-UNIFICADO.md',
    'SOLUCAO-FINAL-QUICK-ACTIONS.md',
    'SOLUCAO-MENU-MOBILE-FINAL.md',
    'STATUS-COMPLETO-FINAL.md',
    'STATUS-FINAL-CORRECOES.md',
    'STATUS-FINAL.txt',
    'TESTE-MOBILE-FINAL.md',
    'VALIDACOES-REMOVIDAS.md',
    'VERSION-ERROR-FIX.md',
    
    // Diretórios completos
    '_OLD_FILES',
    'cleanup',
    'logs',
    
    // CSS temporários específicos (manter apenas os essenciais)
    'assets/css/admin-responsive.css',
    'assets/css/car-drive-components.css',
    'assets/css/car-drive-mobile.css',
    'assets/css/color-fixes.css',
    'assets/css/config.css',
    'assets/css/filters-empresas.css',
    'assets/css/fix-button-icons.css',
    'assets/css/fix-double-icon.css',
    'assets/css/fix-emoji-buttons.css',
    'assets/css/force-button-colors.css',
    'assets/css/forms.css',
    'assets/css/layout-fix.css',
    'assets/css/menu-desktop-fix.css',
    'assets/css/menu-mobile-unified.css',
    'assets/css/minimal-button-fix.css',
    'assets/css/mobile-fix.css',
    'assets/css/mobile-menu-final-fix.css',
    'assets/css/mobile-menu-fix-header.css',
    'assets/css/mobile-menu-fix-v2.css',
    'assets/css/mobile-menu-fix-v2.css.disabled',
    'assets/css/mobile-menu-fix.css',
    'assets/css/mobile-menu-fix.css.disabled',
    'assets/css/mobile-menu-simple.css',
    'assets/css/mobile-menu-simple.css.disabled',
    'assets/css/mobile-menu-top-fix.css',
    'assets/css/mobile-menu-visual-fix.css',
    'assets/css/mobile-menu-zindex-fix.css',
    'assets/css/mobile-menu-zindex-fix.css.disabled',
    'assets/css/page-fix.css',
    'assets/css/quick-actions-centered.css',
    'assets/css/quick-actions-definitive-fix.css',
    'assets/css/quick-actions-fix-v2.css',
    'assets/css/quick-actions-fix.css',
    'assets/css/remove-blue-buttons.css',
    'assets/css/table-buttons-fix.css',
    'assets/css/upload-integration.css',
    'assets/css/visual-hack-buttons.css',
    
    // JS temporários
    'assets/js/analytics.js',
    'assets/js/debug-menu-mobile-header.js',
    'assets/js/fix-double-icon.js',
    'assets/js/force-button-colors.js',
    'assets/js/main-crud.js',
    'assets/js/maps.js',
    'assets/js/menu-mobile-unified.js',
    'assets/js/mobile-fix.js',
    'assets/js/mobile-functions.js',
    'assets/js/mobile-menu-fix-v2.js',
    'assets/js/mobile-menu-simple.js',
    'assets/js/service-worker.js',
    'assets/js/test-suite.js',
    'assets/js/upload-integration.js'
];

$deleted_count = 0;
$deleted_size = 0;
$errors = [];
$found_items = [];

// Primeiro, vamos verificar quais arquivos existem
echo "<div class='info'>🔍 <strong>Escaneando arquivos existentes...</strong></div>";

foreach ($items_to_delete as $item) {
    $full_path = $plugin_path . $item;
    
    if (is_dir($full_path)) {
        $size = getDirSize($full_path);
        $found_items[] = [
            'path' => $item,
            'type' => 'directory',
            'size' => $size,
            'exists' => true
        ];
    } elseif (file_exists($full_path)) {
        $size = filesize($full_path);
        $found_items[] = [
            'path' => $item,
            'type' => 'file',
            'size' => $size,
            'exists' => true
        ];
    }
}

$total_items = count($found_items);
$total_size = array_sum(array_column($found_items, 'size'));

echo "<div class='summary'>";
echo "<h3>📊 Resumo do Scan</h3>";
echo "<table>";
echo "<tr><th>Item</th><th>Valor</th></tr>";
echo "<tr><td>Itens encontrados para remoção</td><td><strong>{$total_items}</strong></td></tr>";
echo "<tr><td>Espaço total a liberar</td><td><strong>" . formatBytes($total_size) . "</strong></td></tr>";
echo "<tr><td>Tipos de arquivo</td><td>PHP, CSS, JS, MD, BAT, HTML</td></tr>";
echo "</table>";
echo "</div>";

if (!$execute) {
    echo "<div class='warning'>
        <h3>⚠️ MODO VISUALIZAÇÃO</h3>
        <p>Os itens abaixo serão removidos quando você executar a limpeza. <strong>Um backup automático será criado antes.</strong></p>
    </div>";
    
    if (!empty($found_items)) {
        echo "<div class='files-grid'>";
        
        // Agrupar por tipo
        $types = [
            'Scripts PHP' => array_filter($found_items, fn($item) => str_ends_with($item['path'], '.php')),
            'Scripts BAT/PS1' => array_filter($found_items, fn($item) => str_ends_with($item['path'], '.bat') || str_ends_with($item['path'], '.ps1')),
            'Documentação' => array_filter($found_items, fn($item) => str_ends_with($item['path'], '.md') || str_ends_with($item['path'], '.txt')),
            'CSS Temporários' => array_filter($found_items, fn($item) => str_contains($item['path'], 'assets/css/')),
            'JS Temporários' => array_filter($found_items, fn($item) => str_contains($item['path'], 'assets/js/')),
            'Diretórios' => array_filter($found_items, fn($item) => $item['type'] === 'directory'),
            'Outros' => array_filter($found_items, fn($item) => 
                !str_ends_with($item['path'], '.php') && 
                !str_ends_with($item['path'], '.bat') && 
                !str_ends_with($item['path'], '.ps1') && 
                !str_ends_with($item['path'], '.md') && 
                !str_ends_with($item['path'], '.txt') &&
                !str_contains($item['path'], 'assets/') &&
                $item['type'] !== 'directory'
            )
        ];
        
        foreach ($types as $type_name => $type_items) {
            if (empty($type_items)) continue;
            
            $type_size = array_sum(array_column($type_items, 'size'));
            
            echo "<div class='file-category'>";
            echo "<h4>🗂️ {$type_name} (" . count($type_items) . " itens - " . formatBytes($type_size) . ")</h4>";
            
            foreach (array_slice($type_items, 0, 10) as $item) {
                $icon = $item['type'] === 'directory' ? '📁' : '📄';
                echo "<div class='file-item'>{$icon} {$item['path']} (" . formatBytes($item['size']) . ")</div>";
            }
            
            if (count($type_items) > 10) {
                echo "<div class='file-item'>... e mais " . (count($type_items) - 10) . " itens</div>";
            }
            
            echo "</div>";
        }
        
        echo "</div>";
    }
    
    echo "<div class='info'>
        <h4>✅ Arquivos que serão MANTIDOS (não serão tocados):</h4>
        <ul>
            <li><strong>car-drive-management.php</strong> - Arquivo principal</li>
            <li><strong>includes/class-*.php</strong> - Classes principais</li>
            <li><strong>includes/enqueue-responsive.php</strong> - Carregamento de assets</li>
            <li><strong>templates/</strong> - Todos os templates</li>
            <li><strong>assets/css/main.css</strong> - CSS principal</li>
            <li><strong>assets/css/dashboard.css</strong> - CSS do dashboard</li>
            <li><strong>assets/css/header-modern.css</strong> - Header moderno</li>
            <li><strong>assets/js/main.js, combined.min.js</strong> - JavaScript principal</li>
            <li><strong>backups/</strong> - Estrutura mantida</li>
            <li><strong>readme.md</strong> - Documentação principal</li>
        </ul>
    </div>";
    
    echo "<div style='text-align: center; margin: 30px 0;'>";
    echo "<a href='?execute=true' class='btn btn-danger' onclick=\"return confirm('⚠️ ATENÇÃO: Esta ação removerá {$total_items} itens ({$total_size} bytes).\\n\\n✅ Um backup será criado automaticamente.\\n\\n🧪 Teste o sistema após a limpeza.\\n\\nDeseja continuar?')\">🧹 EXECUTAR LIMPEZA AGORA ({$total_items} itens)</a>";
    echo "</div>";
    
} else {
    // Fazer backup automático antes de executar
    echo "<div class='info'>💾 <strong>Criando backup automático...</strong></div>";
    
    $backup_name = 'car-drive-backup-' . date('Y-m-d-H-i-s');
    $backup_path = dirname($plugin_path) . '/' . $backup_name;
    
    // Tentar criar backup usando diferentes métodos
    $backup_created = false;
    
    // Método 1: PHP recursivo
    if (!$backup_created) {
        try {
            if (copyDirectory($plugin_path, $backup_path)) {
                echo "<div class='success'>✅ Backup criado com sucesso: {$backup_name}</div>";
                $backup_created = true;
            }
        } catch (Exception $e) {
            echo "<div class='danger'>❌ Erro no backup PHP: " . $e->getMessage() . "</div>";
        }
    }
    
    if (!$backup_created) {
        echo "<div class='danger'>❌ Não foi possível criar backup automático. Proceda com cuidado!</div>";
    }
    
    echo "<div class='info'>🚀 <strong>Iniciando limpeza de {$total_items} itens...</strong></div>";
    
    echo "<div class='progress'>";
    echo "<div class='progress-bar' id='progress-bar' style='width: 0%'></div>";
    echo "</div>";
    echo "<div id='progress-text'>Preparando...</div>";
    
    echo "<script>
        function updateProgress(current, total, item) {
            const percent = Math.round((current / total) * 100);
            document.getElementById('progress-bar').style.width = percent + '%';
            document.getElementById('progress-text').innerHTML = 'Processando: ' + item + ' (' + current + '/' + total + ')';
        }
    </script>";
    
    // Executar limpeza
    $counter = 0;
    foreach ($found_items as $item) {
        $counter++;
        $full_path = $plugin_path . $item['path'];
        
        echo "<script>updateProgress({$counter}, {$total_items}, '" . addslashes($item['path']) . "');</script>";
        flush();
        
        if ($item['type'] === 'directory') {
            if (deleteDirectory($full_path)) {
                $deleted_count++;
                $deleted_size += $item['size'];
                echo "<div class='success'>🗑️ Diretório removido: {$item['path']} (" . formatBytes($item['size']) . ")</div>";
            } else {
                $errors[] = "Erro ao remover diretório: {$item['path']}";
            }
        } else {
            if (unlink($full_path)) {
                $deleted_count++;
                $deleted_size += $item['size'];
                echo "<div class='success'>🗑️ Arquivo removido: {$item['path']} (" . formatBytes($item['size']) . ")</div>";
            } else {
                $errors[] = "Erro ao remover arquivo: {$item['path']}";
            }
        }
        
        // Pequena pausa para não sobrecarregar
        usleep(50000); // 50ms
    }
    
    // Limpar diretórios vazios
    echo "<div class='info'>🧹 Limpando diretórios vazios...</div>";
    cleanEmptyDirectories($plugin_path);
    
    echo "<script>updateProgress({$total_items}, {$total_items}, 'Concluído!');</script>";
    
    echo "<div class='summary'>";
    echo "<h3>✅ Limpeza Concluída!</h3>";
    echo "<table>";
    echo "<tr><th>Resultado</th><th>Valor</th></tr>";
    echo "<tr><td>Itens removidos com sucesso</td><td><strong>{$deleted_count}</strong></td></tr>";
    echo "<tr><td>Espaço liberado</td><td><strong>" . formatBytes($deleted_size) . "</strong></td></tr>";
    echo "<tr><td>Backup criado</td><td><strong>" . ($backup_created ? "✅ {$backup_name}" : "❌ Falhou") . "</strong></td></tr>";
    echo "<tr><td>Erros encontrados</td><td><strong>" . count($errors) . "</strong></td></tr>";
    echo "</table>";
    echo "</div>";
    
    if (!empty($errors)) {
        echo "<div class='danger'>";
        echo "<h4>⚠️ Erros encontrados (" . count($errors) . "):</h4>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>{$error}</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
    
    echo "<div class='info'>
        <h4>📝 Próximos passos importantes:</h4>
        <ol>
            <li><strong>🧪 Teste o sistema</strong> - Verifique se todas as funcionalidades estão funcionando</li>
            <li><strong>🔍 Teste o frontend</strong> - Navegue pelo sistema e teste funcionalidades principais</li>
            <li><strong>📱 Teste mobile</strong> - Verifique responsividade</li>
            <li><strong>🔄 Se houver problemas</strong> - Restaure do backup: {$backup_name}</li>
            <li><strong>🗑️ Remove este arquivo</strong> - Após confirmar que tudo funciona, delete este arquivo de limpeza</li>
        </ol>
    </div>";
    
    echo "<div style='text-align: center; margin: 30px 0;'>";
    echo "<a href='../' class='btn' target='_blank'>🌐 Testar Sistema</a> ";
    echo "<a href='?' class='btn btn-danger' onclick=\"return confirm('Tem certeza que deseja deletar este arquivo de limpeza?')\">🗑️ Deletar Este Arquivo</a>";
    echo "</div>";
    
    // Auto-deletar este arquivo se solicitado
    if (isset($_GET['delete_self'])) {
        unlink(__FILE__);
        echo "<div class='success'>✅ Arquivo de limpeza removido com sucesso!</div>";
    }
}

function deleteDirectory($dir) {
    if (!is_dir($dir)) return false;
    
    $files = array_diff(scandir($dir), array('.', '..'));
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        is_dir($path) ? deleteDirectory($path) : unlink($path);
    }
    return rmdir($dir);
}

function getDirSize($dir) {
    $size = 0;
    if (!is_dir($dir)) return 0;
    
    try {
        foreach (glob(rtrim($dir, '/').'/*', GLOB_NOSORT) as $each) {
            $size += is_file($each) ? filesize($each) : getDirSize($each);
        }
    } catch (Exception $e) {
        // Ignorar erros de acesso
    }
    
    return $size;
}

function copyDirectory($src, $dst) {
    if (!is_dir($src)) return false;
    
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    
    $files = scandir($src);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $src_path = $src . '/' . $file;
        $dst_path = $dst . '/' . $file;
        
        if (is_dir($src_path)) {
            copyDirectory($src_path, $dst_path);
        } else {
            copy($src_path, $dst_path);
        }
    }
    
    return true;
}

function cleanEmptyDirectories($dir) {
    if (!is_dir($dir)) return;
    
    $files = array_diff(scandir($dir), array('.', '..'));
    
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            cleanEmptyDirectories($path);
            if (count(array_diff(scandir($path), array('.', '..'))) === 0) {
                rmdir($path);
            }
        }
    }
}

function formatBytes($bytes, $precision = 2) {
    if ($bytes == 0) return '0 B';
    
    $units = array('B', 'KB', 'MB', 'GB');
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}

// Se não há argumentos e não é execução, mostrar link para testar
if (!$execute && !isset($_GET['delete_self'])) {
    echo "<div style='margin-top: 40px; padding: 20px; background: #e7f3ff; border-radius: 8px; text-align: center;'>";
    echo "<h4>🎯 Primeiro acesso?</h4>";
    echo "<p>Este arquivo vai escanear e mostrar exatamente o que será removido antes de fazer qualquer alteração.</p>";
    echo "<p><em>Clique no botão acima para ver a análise completa dos {$total_items} itens encontrados.</em></p>";
    echo "</div>";
}
?>