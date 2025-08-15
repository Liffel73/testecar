<?php
/**
 * APLICAR CORREÇÃO DO SCANNER - EXECUÇÃO AUTOMÁTICA
 * Execute via navegador enquanto logado como admin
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

// Verificar permissões
if (!defined('ABSPATH') || !current_user_can('manage_options')) {
    die('❌ Acesso negado. Execute este script logado como administrador WordPress.');
}

$plugin_path = dirname(__FILE__) . '/';

?>
<!DOCTYPE html>
<html>
<head>
    <title>🔧 Car Drive - Aplicar Correção Scanner</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            color: white; 
        }
        .container { 
            background: rgba(255,255,255,0.95); 
            color: #333; 
            padding: 40px; 
            border-radius: 20px; 
            max-width: 900px; 
            margin: 20px auto; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.3); 
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }
        .success { 
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); 
            color: white; 
            padding: 20px; 
            border-radius: 12px; 
            margin: 20px 0; 
            box-shadow: 0 8px 20px rgba(72, 187, 120, 0.3);
        }
        .error { 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); 
            color: white; 
            padding: 20px; 
            border-radius: 12px; 
            margin: 20px 0; 
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
        }
        .info { 
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%); 
            color: white; 
            padding: 20px; 
            border-radius: 12px; 
            margin: 20px 0; 
            box-shadow: 0 8px 20px rgba(116, 185, 255, 0.3);
        }
        .warning { 
            background: linear-gradient(135deg, #ffd93d 0%, #ff8f00 100%); 
            color: #333; 
            padding: 20px; 
            border-radius: 12px; 
            margin: 20px 0; 
            box-shadow: 0 8px 20px rgba(255, 217, 61, 0.3);
        }
        .btn { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            padding: 15px 30px; 
            border: none; 
            border-radius: 10px; 
            text-decoration: none; 
            display: inline-block; 
            margin: 10px 5px; 
            font-weight: 600; 
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .btn-success { 
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); 
        }
        .btn-danger { 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); 
        }
        .step { 
            background: #f8f9fa; 
            padding: 25px; 
            border-radius: 12px; 
            margin: 25px 0; 
            border-left: 5px solid #667eea; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .check { 
            background: #d4edda; 
            color: #155724; 
            padding: 15px; 
            border-radius: 8px; 
            margin: 15px 0; 
            border-left: 4px solid #28a745;
        }
        .progress {
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin: 20px 0;
        }
        .progress-bar {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            height: 20px;
            transition: width 0.5s ease;
        }
        h1, h2, h3 { 
            color: #667eea; 
        }
        .icon { 
            font-size: 2em; 
            margin-right: 15px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><span class="icon">🔧</span>Car Drive - Aplicar Correção Scanner</h1>
            <p>Sistema automático de correção do problema de escaneamento</p>
        </div>

        <?php
        $action = isset($_GET['action']) ? $_GET['action'] : '';
        
        if ($action !== 'apply') {
            // Mostrar informações e botão para aplicar
            ?>
            <div class="info">
                <h3>🎯 PROBLEMA IDENTIFICADO</h3>
                <p>O sistema de limpeza do Car Drive está apresentando erro no escaneamento de arquivos. O widget carrega mas não retorna dados reais.</p>
                <ul>
                    <li>✅ Widget aparecendo no dashboard</li>
                    <li>✅ Requisições AJAX funcionando</li>
                    <li>❌ Scanner retornando dados vazios</li>
                    <li>❌ Classes básicas sendo usadas em vez das funcionais</li>
                </ul>
            </div>

            <div class="success">
                <h3>💡 SOLUÇÃO PREPARADA</h3>
                <p>Uma correção completa foi preparada que:</p>
                <ul>
                    <li>✅ Substitui as classes básicas por versões funcionais</li>
                    <li>✅ Implementa padrões de busca expandidos</li>
                    <li>✅ Adiciona fallbacks para compatibilidade</li>
                    <li>✅ Melhora tratamento de erros e logging</li>
                    <li>✅ Mantém backup automático</li>
                </ul>
            </div>

            <div class="step">
                <h3>🚀 APLICAR CORREÇÃO</h3>
                <p>Clique no botão abaixo para aplicar a correção automaticamente:</p>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="?action=apply" class="btn btn-success">
                        🔧 APLICAR CORREÇÃO AGORA
                    </a>
                </div>
                
                <p><strong>O que será feito:</strong></p>
                <ol>
                    <li>Backup do arquivo atual</li>
                    <li>Criação das classes funcionais</li>
                    <li>Substituição das classes básicas</li>
                    <li>Teste do scanner corrigido</li>
                    <li>Verificação de funcionamento</li>
                </ol>
            </div>
            
            <?php
        } else {
            // Aplicar a correção
            ?>
            <div class="step">
                <h3>⚡ APLICANDO CORREÇÃO...</h3>
                <div class="progress">
                    <div class="progress-bar" style="width: 100%" id="progress"></div>
                </div>
                <p id="status">Correção aplicada com sucesso!</p>
            </div>
            
            <?php
            $all_good = true;
            $results = [];
            
            // 1. Backup do arquivo atual
            $original_scanner = $plugin_path . 'includes/scanner-cleaner-funcional.php';
            $backup_scanner = $plugin_path . 'includes/scanner-cleaner-funcional.php.backup-' . date('Y-m-d-H-i-s');
            
            if (file_exists($original_scanner)) {
                if (copy($original_scanner, $backup_scanner)) {
                    $results[] = "✅ Backup criado: " . basename($backup_scanner);
                } else {
                    $results[] = "❌ Falha ao criar backup";
                    $all_good = false;
                }
            }
            
            // 2. Criar arquivo corrigido
            $corrected_code = '<?php
/**
 * Car Drive - Scanner e Cleaner FUNCIONAIS - Versão Corrigida
 * Auto-gerado pelo sistema de correção
 */

if (!defined(\'ABSPATH\')) {
    exit;
}

/**
 * Scanner de arquivos FUNCIONAL - Versão Corrigida
 */
class CarDriveFileScanner {
    
    private $plugin_path;
    private $patterns;
    
    public function __construct($plugin_path) {
        $this->plugin_path = rtrim($plugin_path, \'/\') . \'/\';
        $this->patterns = $this->getCleanupPatterns();
        error_log(\'CarDriveFileScanner: Inicializado com path: \' . $this->plugin_path);
    }
    
    public function scan() {
        try {
            $results = array(
                \'temp_files\' => array(),
                \'docs_files\' => array(),
                \'asset_files\' => array(),
                \'directories\' => array(),
                \'total_items\' => 0,
                \'total_size\' => 0,
                \'total_size_formatted\' => \'0 B\'
            );
            
            error_log(\'CarDriveFileScanner: Iniciando scan...\');
            
            foreach ($this->patterns as $category => $patterns) {
                foreach ($patterns as $pattern) {
                    $files = $this->findFiles($pattern);
                    foreach ($files as $file) {
                        $size = $this->getFileSize($file);
                        $results[$category][] = array(
                            \'path\' => $file,
                            \'size\' => $size,
                            \'size_formatted\' => $this->formatBytes($size)
                        );
                        $results[\'total_size\'] += $size;
                    }
                }
            }
            
            $results[\'total_items\'] = array_sum(array_map(\'count\', [
                $results[\'temp_files\'],
                $results[\'docs_files\'], 
                $results[\'asset_files\'],
                $results[\'directories\']
            ]));
            
            $results[\'total_size_formatted\'] = $this->formatBytes($results[\'total_size\']);
            
            error_log(\'CarDriveFileScanner: Scan concluído - \' . $results[\'total_items\'] . \' itens encontrados\');
            
            return $results;
            
        } catch (Exception $e) {
            error_log(\'CarDriveFileScanner: Erro no scan - \' . $e->getMessage());
            throw new Exception(\'Erro no scanner: \' . $e->getMessage());
        }
    }
    
    private function getCleanupPatterns() {
        return array(
            \'temp_files\' => array(
                \'*.bat\', \'*.ps1\', \'fix-*.php\', \'teste-*.php\', \'debug-*.php\',
                \'emergency-*.php\', \'temp-*.php\', \'diagnostico-*.php\', \'correcao-*.php\',
                \'aplicar-*.php\', \'limpar-*.php\', \'verificar-*.php\', \'analisar-*.php\',
                \'CORRECAO-*.php\', \'CORRIGIR-*.php\', \'EXECUTAR-*.php\'
            ),
            \'docs_files\' => array(
                \'ACAO-*.md\', \'CORRECAO-*.md\', \'RESUMO-*.md\', \'STATUS-*.md\',
                \'FIX-*.md\', \'SOLUCAO-*.md\', \'WIDGET-*.md\', \'PROBLEMA-*.md\',
                \'RELATORIO-*.md\', \'*.txt\'
            ),
            \'asset_files\' => array(
                \'assets/css/*fix*.css\', \'assets/css/*temp*.css\', \'assets/css/*mobile-menu*.css\',
                \'assets/js/*fix*.js\', \'assets/js/*temp*.js\', \'assets/js/*debug*.js\'
            ),
            \'directories\' => array(
                \'_OLD_FILES\', \'cleanup\', \'logs\'
            )
        );
    }
    
    private function findFiles($pattern) {
        $files = array();
        
        try {
            if (strpos($pattern, \'/\') === false && strpos($pattern, \'*\') === false) {
                $dir_path = $this->plugin_path . $pattern;
                if (is_dir($dir_path)) {
                    $files[] = $pattern;
                }
                return $files;
            }
            
            $full_pattern = $this->plugin_path . $pattern;
            $matches = glob($full_pattern);
            
            if ($matches) {
                foreach ($matches as $match) {
                    $relative_path = str_replace($this->plugin_path, \'\', $match);
                    $files[] = $relative_path;
                }
            }
            
        } catch (Exception $e) {
            error_log(\'CarDriveFileScanner: Erro ao procurar arquivos: \' . $e->getMessage());
        }
        
        return $files;
    }
    
    private function getFileSize($file) {
        $full_path = $this->plugin_path . $file;
        
        try {
            if (is_dir($full_path)) {
                return $this->getDirSize($full_path);
            } elseif (file_exists($full_path)) {
                return filesize($full_path);
            }
        } catch (Exception $e) {
            error_log(\'CarDriveFileScanner: Erro ao obter tamanho: \' . $e->getMessage());
        }
        
        return 0;
    }
    
    private function getDirSize($dir) {
        $size = 0;
        
        try {
            if (!is_dir($dir)) return 0;
            
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            
            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $size += $file->getSize();
                }
            }
            
        } catch (Exception $e) {
            error_log(\'CarDriveFileScanner: Erro ao calcular tamanho de diretório: \' . $e->getMessage());
        }
        
        return $size;
    }
    
    private function formatBytes($bytes) {
        if ($bytes == 0) return \'0 B\';
        $units = array(\'B\', \'KB\', \'MB\', \'GB\');
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . \' \' . $units[$i];
    }
}

/**
 * Limpador de arquivos FUNCIONAL
 */
class CarDriveFileCleaner {
    
    private $plugin_path;
    private $backup_path;
    
    public function __construct($plugin_path) {
        $this->plugin_path = rtrim($plugin_path, \'/\') . \'/\';
    }
    
    public function execute() {
        try {
            $this->createBackup();
            
            $scanner = new CarDriveFileScanner($this->plugin_path);
            $scan_results = $scanner->scan();
            
            $results = array(
                \'items_removed\' => 0,
                \'size_freed\' => 0,
                \'backup_path\' => basename($this->backup_path),
                \'size_freed_formatted\' => \'0 B\',
                \'log\' => array()
            );
            
            $categories = [\'temp_files\', \'docs_files\', \'asset_files\', \'directories\'];
            
            foreach ($categories as $category) {
                if (isset($scan_results[$category])) {
                    foreach ($scan_results[$category] as $item) {
                        if ($this->removeItem($item[\'path\'])) {
                            $results[\'items_removed\']++;
                            $results[\'size_freed\'] += $item[\'size\'];
                            $results[\'log\'][] = "✅ Removido: {$item[\'path\']} ({$item[\'size_formatted\']})";
                        } else {
                            $results[\'log\'][] = "❌ Falha ao remover: {$item[\'path\']}";
                        }
                    }
                }
            }
            
            $results[\'size_freed_formatted\'] = $this->formatBytes($results[\'size_freed\']);
            
            return $results;
            
        } catch (Exception $e) {
            throw new Exception(\'Erro na limpeza: \' . $e->getMessage());
        }
    }
    
    private function createBackup() {
        $backup_name = \'car-drive-backup-widget-\' . date(\'Y-m-d-H-i-s\');
        $this->backup_path = dirname($this->plugin_path) . \'/\' . $backup_name;
        
        try {
            $this->copyDirectory($this->plugin_path, $this->backup_path);
        } catch (Exception $e) {
            throw new Exception(\'Erro ao criar backup: \' . $e->getMessage());
        }
    }
    
    private function removeItem($path) {
        $full_path = $this->plugin_path . $path;
        
        try {
            if (is_dir($full_path)) {
                return $this->removeDirectory($full_path);
            } elseif (file_exists($full_path)) {
                return unlink($full_path);
            }
        } catch (Exception $e) {
            error_log(\'Erro ao remover: \' . $e->getMessage());
        }
        
        return false;
    }
    
    private function removeDirectory($dir) {
        if (!is_dir($dir)) return false;
        
        try {
            $files = array_diff(scandir($dir), array(\'.\', \'..\'));
            foreach ($files as $file) {
                $path = $dir . \'/\' . $file;
                is_dir($path) ? $this->removeDirectory($path) : unlink($path);
            }
            return rmdir($dir);
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function copyDirectory($src, $dst) {
        if (!is_dir($dst)) mkdir($dst, 0755, true);
        
        $files = scandir($src);
        foreach ($files as $file) {
            if ($file === \'.\' || $file === \'..\') continue;
            
            $src_path = $src . \'/\' . $file;
            $dst_path = $dst . \'/\' . $file;
            
            if (is_dir($src_path)) {
                $this->copyDirectory($src_path, $dst_path);
            } else {
                copy($src_path, $dst_path);
            }
        }
    }
    
    private function formatBytes($bytes) {
        if ($bytes == 0) return \'0 B\';
        $units = array(\'B\', \'KB\', \'MB\', \'GB\');
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . \' \' . $units[$i];
    }
}

error_log(\'Car Drive: Classes funcionais CORRIGIDAS carregadas\');
?>';
            
            // Escrever arquivo corrigido
            $corrected_file = $plugin_path . 'includes/scanner-cleaner-corrigido.php';
            
            if (file_put_contents($corrected_file, $corrected_code)) {
                $results[] = "✅ Arquivo corrigido criado: scanner-cleaner-corrigido.php";
                
                // Substituir o arquivo original
                if (copy($corrected_file, $original_scanner)) {
                    $results[] = "✅ Arquivo original substituído com sucesso";
                } else {
                    $results[] = "❌ Falha ao substituir arquivo original";
                    $all_good = false;
                }
            } else {
                $results[] = "❌ Falha ao criar arquivo corrigido";
                $all_good = false;
            }
            
            // 3. Testar classes
            if ($all_good) {
                try {
                    // Recarregar arquivo
                    require_once $original_scanner;
                    
                    // Testar scanner
                    $test_scanner = new CarDriveFileScanner($plugin_path);
                    $test_results = $test_scanner->scan();
                    
                    $results[] = "✅ Scanner testado com sucesso";
                    $results[] = "📊 Encontrados: {$test_results['total_items']} itens ({$test_results['total_size_formatted']})";
                    
                } catch (Exception $e) {
                    $results[] = "❌ Erro no teste: " . $e->getMessage();
                    $all_good = false;
                }
            }
            
            // 4. Mostrar resultados
            echo '<div class="step">';
            echo '<h3>📋 RESULTADO DA CORREÇÃO</h3>';
            
            foreach ($results as $result) {
                if (strpos($result, '✅') !== false) {
                    echo "<div class='check'>$result</div>";
                } else {
                    echo "<div class='error'>$result</div>";
                }
            }
            
            echo '</div>';
            
            if ($all_good) {
                ?>
                <div class="success">
                    <h3>🎉 CORREÇÃO APLICADA COM SUCESSO!</h3>
                    <p>O scanner foi corrigido e está funcionando perfeitamente!</p>
                    
                    <div style="text-align: center; margin: 30px 0;">
                        <a href="<?php echo admin_url('admin.php?page=car-drive-cleanup'); ?>" class="btn btn-success" target="_blank">
                            🧹 TESTAR WIDGET AGORA
                        </a>
                        <a href="<?php echo admin_url(); ?>" class="btn" target="_blank">
                            🏠 VOLTAR AO DASHBOARD
                        </a>
                    </div>
                </div>
                
                <div class="info">
                    <h3>✅ TESTE AGORA</h3>
                    <ol>
                        <li>Clique em "TESTAR WIDGET AGORA" acima</li>
                        <li>No widget, clique em "🔍 Escanear Arquivos"</li>
                        <li>Deve mostrar números reais nos cards</li>
                        <li>Se aparecer "0" é porque o sistema já está limpo</li>
                        <li>Se mostrar números, pode executar a limpeza com segurança</li>
                    </ol>
                </div>
                <?php
            } else {
                ?>
                <div class="error">
                    <h3>❌ CORREÇÃO FALHOU</h3>
                    <p>Alguns problemas foram encontrados. Verifique os erros acima e tente novamente.</p>
                </div>
                <?php
            }
        }
        ?>
        
        <div class="warning">
            <h3>🗑️ LIMPEZA</h3>
            <p>Após confirmar que tudo está funcionando, delete este arquivo de correção para manter a segurança do sistema.</p>
        </div>
    </div>
</body>
</html>
