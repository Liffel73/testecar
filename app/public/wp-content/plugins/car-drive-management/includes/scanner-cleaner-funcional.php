<?php
/**
 * Car Drive - Scanner e Cleaner FUNCIONAIS - Versão Corrigida
 * Substitui completamente as classes básicas por versões funcionais
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Scanner de arquivos FUNCIONAL - Versão Corrigida
 */
class CarDriveFileScanner {
    
    private $plugin_path;
    private $patterns;
    
    public function __construct($plugin_path) {
        $this->plugin_path = rtrim($plugin_path, '/') . '/';
        $this->patterns = $this->getCleanupPatterns();
        error_log('CarDriveFileScanner: Inicializado com path: ' . $this->plugin_path);
    }
    
    /**
     * Executar scan completo - VERSÃO FUNCIONAL
     */
    public function scan() {
        try {
            $results = array(
                'temp_files' => array(),
                'docs_files' => array(),
                'asset_files' => array(),
                'directories' => array(),
                'total_items' => 0,
                'total_size' => 0,
                'total_size_formatted' => '0 B'
            );
            
            error_log('CarDriveFileScanner: Iniciando scan...');
            
            foreach ($this->patterns as $category => $patterns) {
                error_log("CarDriveFileScanner: Escaneando categoria: $category");
                
                foreach ($patterns as $pattern) {
                    $files = $this->findFiles($pattern);
                    
                    foreach ($files as $file) {
                        $size = $this->getFileSize($file);
                        $results[$category][] = array(
                            'path' => $file,
                            'size' => $size,
                            'size_formatted' => $this->formatBytes($size)
                        );
                        $results['total_size'] += $size;
                        
                        error_log("CarDriveFileScanner: Arquivo encontrado: $file (" . $this->formatBytes($size) . ")");
                    }
                }
            }
            
            // Calcular totais
            $results['total_items'] = array_sum(array_map('count', [
                $results['temp_files'],
                $results['docs_files'], 
                $results['asset_files'],
                $results['directories']
            ]));
            
            $results['total_size_formatted'] = $this->formatBytes($results['total_size']);
            
            error_log('CarDriveFileScanner: Scan concluído - ' . $results['total_items'] . ' itens encontrados');
            
            return $results;
            
        } catch (Exception $e) {
            error_log('CarDriveFileScanner: Erro no scan - ' . $e->getMessage());
            throw new Exception('Erro no scanner: ' . $e->getMessage());
        }
    }
    
    /**
     * Padrões de arquivos para limpeza - EXPANDIDO
     */
    private function getCleanupPatterns() {
        return array(
            'temp_files' => array(
                // Scripts de correção
                '*.bat',
                '*.ps1', 
                'fix-*.php',
                'teste-*.php',
                'debug-*.php',
                'emergency-*.php',
                'temp-*.php',
                'diagnostico-*.php',
                'correcao-*.php',
                'aplicar-*.php',
                'limpar-*.php',
                'verificar-*.php',
                'analisar-*.php',
                'system-*.php',
                'auto-*.php',
                'cleanup-*.php',
                'implementar-*.php',
                'force-*.php',
                'mobile-menu-*.php',
                'quick-fix-*.php',
                'status-*.php',
                'update-*.php',
                'CORRECAO-*.php',
                'CORRIGIR-*.php',
                'EXECUTAR-*.php',
                'test-*.php',
                'demo-*.php',
                'sample-*.php',
                'example-*.php',
                '*.backup',
                '*.bak',
                '*.old'
            ),
            'docs_files' => array(
                // Documentação temporária
                'ACAO-*.md',
                'ACAO-*.txt',
                'ALTERACOES-*.md',
                'BUTTON-*.md',
                'CENTRALIZACAO-*.txt',
                'CHECKLIST-*.md',
                'CONSOLE-*.md',
                'CORRECAO-*.md',
                'CORRECOES-*.md',
                'CSS-*.md',
                'EXECUTE-*.md',
                'FILTROS-*.md',
                'FIX-*.md',
                'IMPLEMENTACAO-*.md',
                'IMPORTANTE-*.txt',
                'INSTRUCOES-*.md',
                'LEIA-*.txt',
                'LOOP-*.md',
                'MENU-*.md',
                'MOBILE-*.md',
                'PRONTO*.md',
                'QUICK-*.md',
                'README-*.md',
                'RELATORIO-*.md',
                'RESULTADO-*.txt',
                'RESUMO-*.md',
                'SOLUCAO-*.md',
                'STATUS-*.md',
                'STATUS-*.txt',
                'TESTE-*.md',
                'VALIDACOES-*.md',
                'VERSION-*.md',
                'WIDGET-*.md',
                'PROBLEMA-*.md',
                'readme2.md',
                'checklist.md',
                'notes.txt',
                'todo.txt'
            ),
            'asset_files' => array(
                // CSS e JS temporários
                'assets/css/*fix*.css',
                'assets/css/*temp*.css',
                'assets/css/*mobile-menu*.css',
                'assets/css/*emergency*.css',
                'assets/css/*debug*.css',
                'assets/css/*test*.css',
                'assets/css/*backup*.css',
                'assets/css/*old*.css',
                'assets/css/*disabled*.css',
                'assets/css/*.disabled',
                'assets/js/*fix*.js',
                'assets/js/*temp*.js',
                'assets/js/*debug*.js',
                'assets/js/*test*.js',
                'assets/js/*mobile-menu*.js',
                'assets/js/*emergency*.js',
                'assets/js/*backup*.js',
                'assets/js/*old*.js'
            ),
            'directories' => array(
                // Diretórios temporários
                '_OLD_FILES',
                'cleanup',
                'temp',
                'test',
                'debug',
                'backup_temp',
                'cache'
            )
        );
    }
    
    /**
     * Encontrar arquivos baseado em padrão - VERSÃO ROBUSTA
     */
    private function findFiles($pattern) {
        $files = array();
        
        try {
            // Caso especial: diretório específico
            if (strpos($pattern, '/') === false && strpos($pattern, '*') === false) {
                $dir_path = $this->plugin_path . $pattern;
                if (is_dir($dir_path)) {
                    $files[] = $pattern;
                    error_log("CarDriveFileScanner: Diretório encontrado: $pattern");
                }
                return $files;
            }
            
            // Usar glob para padrões com wildcards
            $full_pattern = $this->plugin_path . $pattern;
            
            // Tentar diferentes métodos para maior compatibilidade
            $matches = @glob($full_pattern, GLOB_BRACE | GLOB_NOSORT);
            
            if (!$matches) {
                $matches = @glob($full_pattern);
            }
            
            if ($matches && is_array($matches)) {
                foreach ($matches as $match) {
                    if (file_exists($match)) {
                        $relative_path = str_replace($this->plugin_path, '', $match);
                        $files[] = $relative_path;
                        error_log("CarDriveFileScanner: Arquivo encontrado via glob: $relative_path");
                    }
                }
            }
            
            // Fallback manual se glob falhar
            if (empty($matches) && strpos($pattern, '*') !== false) {
                $files = array_merge($files, $this->manualSearch($pattern));
            }
            
        } catch (Exception $e) {
            error_log('CarDriveFileScanner: Erro ao procurar arquivos para padrão ' . $pattern . ': ' . $e->getMessage());
        }
        
        return $files;
    }
    
    /**
     * Busca manual como fallback do glob
     */
    private function manualSearch($pattern) {
        $files = array();
        
        try {
            // Separar diretório base do padrão de arquivo
            $pattern_parts = explode('/', $pattern);
            $dir_parts = array();
            $file_pattern = '';
            
            foreach ($pattern_parts as $part) {
                if (strpos($part, '*') !== false) {
                    $file_pattern = $part;
                    break;
                } else {
                    $dir_parts[] = $part;
                }
            }
            
            $search_dir = $this->plugin_path . implode('/', $dir_parts);
            
            if (is_dir($search_dir)) {
                $dir_files = @scandir($search_dir);
                if ($dir_files) {
                    foreach ($dir_files as $file) {
                        if ($file === '.' || $file === '..') continue;
                        
                        // Converter wildcard para regex
                        $regex_pattern = str_replace('*', '.*', $file_pattern);
                        
                        if (preg_match('/^' . $regex_pattern . '$/', $file)) {
                            $relative_path = implode('/', $dir_parts) . '/' . $file;
                            $files[] = $relative_path;
                            error_log("CarDriveFileScanner: Arquivo encontrado via busca manual: $relative_path");
                        }
                    }
                }
            }
            
        } catch (Exception $e) {
            error_log('CarDriveFileScanner: Erro na busca manual: ' . $e->getMessage());
        }
        
        return $files;
    }
    
    /**
     * Obter tamanho do arquivo ou diretório - VERSÃO ROBUSTA
     */
    private function getFileSize($file) {
        $full_path = $this->plugin_path . $file;
        
        try {
            if (!file_exists($full_path)) {
                return 0;
            }
            
            if (is_dir($full_path)) {
                return $this->getDirSize($full_path);
            } elseif (is_file($full_path)) {
                $size = @filesize($full_path);
                return $size !== false ? $size : 0;
            }
        } catch (Exception $e) {
            error_log('CarDriveFileScanner: Erro ao obter tamanho de ' . $file . ': ' . $e->getMessage());
        }
        
        return 0;
    }
    
    /**
     * Calcular tamanho de diretório recursivamente
     */
    private function getDirSize($dir) {
        $size = 0;
        
        try {
            if (!is_dir($dir) || !is_readable($dir)) {
                return 0;
            }
            
            // Método otimizado
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );
            
            foreach ($iterator as $file) {
                try {
                    if ($file->isFile() && $file->isReadable()) {
                        $size += $file->getSize();
                    }
                } catch (Exception $e) {
                    // Ignorar arquivos ilegíveis individualmente
                    continue;
                }
            }
            
        } catch (Exception $e) {
            error_log('CarDriveFileScanner: Erro ao calcular tamanho do diretório ' . $dir . ': ' . $e->getMessage());
            
            // Fallback usando scandir
            try {
                $size = $this->getDirSizeFallback($dir);
            } catch (Exception $e2) {
                error_log('CarDriveFileScanner: Fallback também falhou: ' . $e2->getMessage());
            }
        }
        
        return $size;
    }
    
    /**
     * Fallback para cálculo de tamanho de diretório
     */
    private function getDirSizeFallback($dir) {
        $size = 0;
        
        if (!is_dir($dir)) {
            return 0;
        }
        
        $files = @scandir($dir);
        if (!$files) {
            return 0;
        }
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            
            $path = $dir . '/' . $file;
            
            try {
                if (is_file($path)) {
                    $fileSize = @filesize($path);
                    $size += ($fileSize !== false) ? $fileSize : 0;
                } elseif (is_dir($path)) {
                    $size += $this->getDirSizeFallback($path);
                }
            } catch (Exception $e) {
                continue;
            }
        }
        
        return $size;
    }
    
    /**
     * Formatar bytes em formato legível
     */
    private function formatBytes($bytes) {
        if ($bytes == 0) return '0 B';
        
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        $factor = floor(log($bytes, 1024));
        
        return sprintf("%.2f %s", $bytes / pow(1024, $factor), $units[$factor]);
    }
}

/**
 * Limpador de arquivos FUNCIONAL
 */
class CarDriveFileCleaner {
    
    private $plugin_path;
    private $backup_path;
    
    public function __construct($plugin_path) {
        $this->plugin_path = rtrim($plugin_path, '/') . '/';
        error_log('CarDriveFileCleaner: Inicializado com path: ' . $this->plugin_path);
    }
    
    /**
     * Executar limpeza completa
     */
    public function execute() {
        try {
            error_log('CarDriveFileCleaner: Iniciando limpeza...');
            
            // Criar backup primeiro
            $this->createBackup();
            
            // Executar scan para obter lista atual
            $scanner = new CarDriveFileScanner($this->plugin_path);
            $scan_results = $scanner->scan();
            
            $results = array(
                'items_removed' => 0,
                'size_freed' => 0,
                'backup_path' => basename($this->backup_path),
                'size_freed_formatted' => '0 B',
                'log' => array(),
                'errors' => array()
            );
            
            error_log('CarDriveFileCleaner: Scan retornou ' . $scan_results['total_items'] . ' itens');
            
            // Remover arquivos por categoria
            $categories = ['temp_files', 'docs_files', 'asset_files', 'directories'];
            
            foreach ($categories as $category) {
                if (isset($scan_results[$category]) && is_array($scan_results[$category])) {
                    foreach ($scan_results[$category] as $item) {
                        if (isset($item['path'])) {
                            $success = $this->removeItem($item['path']);
                            
                            if ($success) {
                                $results['items_removed']++;
                                $results['size_freed'] += $item['size'];
                                $results['log'][] = "✅ Removido: {$item['path']} ({$item['size_formatted']})";
                                error_log("CarDriveFileCleaner: Removido: {$item['path']}");
                            } else {
                                $results['errors'][] = "❌ Falha ao remover: {$item['path']}";
                                $results['log'][] = "❌ Falha ao remover: {$item['path']}";
                                error_log("CarDriveFileCleaner: Falha ao remover: {$item['path']}");
                            }
                        }
                    }
                }
            }
            
            $results['size_freed_formatted'] = $this->formatBytes($results['size_freed']);
            
            error_log('CarDriveFileCleaner: Limpeza concluída - ' . $results['items_removed'] . ' itens removidos');
            
            return $results;
            
        } catch (Exception $e) {
            error_log('CarDriveFileCleaner: Erro na limpeza - ' . $e->getMessage());
            throw new Exception('Erro na limpeza: ' . $e->getMessage());
        }
    }
    
    /**
     * Criar backup do plugin
     */
    private function createBackup() {
        $backup_name = 'car-drive-backup-auto-' . date('Y-m-d-H-i-s');
        $backup_dir = dirname($this->plugin_path);
        $this->backup_path = $backup_dir . '/' . $backup_name;
        
        try {
            if (!is_dir($backup_dir)) {
                throw new Exception('Diretório de backup não acessível');
            }
            
            $this->copyDirectory($this->plugin_path, $this->backup_path);
            error_log('CarDriveFileCleaner: Backup criado em ' . $this->backup_path);
            
        } catch (Exception $e) {
            error_log('CarDriveFileCleaner: Erro ao criar backup - ' . $e->getMessage());
            throw new Exception('Erro ao criar backup: ' . $e->getMessage());
        }
    }
    
    /**
     * Remover item (arquivo ou diretório)
     */
    private function removeItem($path) {
        $full_path = $this->plugin_path . $path;
        
        try {
            if (!file_exists($full_path)) {
                error_log("CarDriveFileCleaner: Arquivo não existe: $full_path");
                return false;
            }
            
            if (is_dir($full_path)) {
                return $this->removeDirectory($full_path);
            } elseif (is_file($full_path)) {
                return @unlink($full_path);
            }
            
        } catch (Exception $e) {
            error_log('CarDriveFileCleaner: Erro ao remover ' . $path . ': ' . $e->getMessage());
        }
        
        return false;
    }
    
    /**
     * Remover diretório recursivamente
     */
    private function removeDirectory($dir) {
        if (!is_dir($dir)) {
            return false;
        }
        
        try {
            $files = @scandir($dir);
            if (!$files) {
                return false;
            }
            
            $files = array_diff($files, array('.', '..'));
            
            foreach ($files as $file) {
                $path = $dir . '/' . $file;
                
                if (is_dir($path)) {
                    if (!$this->removeDirectory($path)) {
                        return false;
                    }
                } else {
                    if (!@unlink($path)) {
                        return false;
                    }
                }
            }
            
            return @rmdir($dir);
            
        } catch (Exception $e) {
            error_log('CarDriveFileCleaner: Erro ao remover diretório ' . $dir . ': ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Copiar diretório recursivamente
     */
    private function copyDirectory($src, $dst) {
        if (!is_dir($src)) {
            throw new Exception('Diretório fonte não existe: ' . $src);
        }
        
        if (!is_dir($dst)) {
            if (!@mkdir($dst, 0755, true)) {
                throw new Exception('Não foi possível criar diretório de backup: ' . $dst);
            }
        }
        
        $files = @scandir($src);
        if (!$files) {
            throw new Exception('Não foi possível ler diretório fonte: ' . $src);
        }
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            
            $src_path = $src . '/' . $file;
            $dst_path = $dst . '/' . $file;
            
            try {
                if (is_dir($src_path)) {
                    $this->copyDirectory($src_path, $dst_path);
                } else {
                    if (!@copy($src_path, $dst_path)) {
                        error_log("CarDriveFileCleaner: Falha ao copiar: $src_path -> $dst_path");
                    }
                }
            } catch (Exception $e) {
                error_log("CarDriveFileCleaner: Erro ao copiar: {$e->getMessage()}");
            }
        }
    }
    
    /**
     * Formatar bytes
     */
    private function formatBytes($bytes) {
        if ($bytes == 0) return '0 B';
        
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        $factor = floor(log($bytes, 1024));
        
        return sprintf("%.2f %s", $bytes / pow(1024, $factor), $units[$factor]);
    }
}

// Log de carregamento das classes funcionais
error_log('Car Drive: Classes FUNCIONAIS CORRIGIDAS carregadas com sucesso');
?>