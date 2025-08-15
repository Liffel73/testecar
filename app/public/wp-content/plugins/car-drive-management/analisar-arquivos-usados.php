<?php
/**
 * Analisador de Arquivos Usados vs Não Usados
 * Car Drive Management Plugin
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    require_once '../../../../../wp-config.php';
}

class CarDriveFileAnalyzer {
    private $plugin_path;
    private $used_files = [];
    private $unused_files = [];
    private $file_types = [
        'core' => [],      // Arquivos principais
        'assets' => [],    // CSS/JS ativos
        'includes' => [],  // PHP includes usados
        'templates' => [], // Templates usados
        'temp' => [],      // Arquivos temporários
        'backup' => [],    // Backups
        'docs' => [],      // Documentação
        'test' => []       // Arquivos de teste
    ];
    
    public function __construct() {
        $this->plugin_path = plugin_dir_path(__FILE__);
    }
    
    public function analyze() {
        echo "<h1>🔍 Análise de Arquivos - Car Drive Management</h1>";
        echo "<style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .used { color: #28a745; background: #d4edda; padding: 5px; border-radius: 3px; }
            .unused { color: #dc3545; background: #f8d7da; padding: 5px; border-radius: 3px; }
            .temp { color: #ffc107; background: #fff3cd; padding: 5px; border-radius: 3px; }
            .file-list { margin: 10px 0; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
            .delete-btn { background: #dc3545; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; margin: 5px 0; }
            .category { margin: 20px 0; padding: 15px; border-left: 4px solid #007cba; }
            .stats { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
        </style>";
        
        $this->analyzeMainFile();
        $this->analyzeEnqueueFile();
        $this->analyzeDirectoryStructure();
        $this->categorizeFiles();
        $this->showResults();
        $this->generateCleanupScript();
    }
    
    private function analyzeMainFile() {
        echo "<div class='category'><h2>📄 Analisando arquivo principal...</h2>";
        
        $main_file = $this->plugin_path . 'car-drive-management.php';
        if (!file_exists($main_file)) {
            echo "<p>❌ Arquivo principal não encontrado!</p></div>";
            return;
        }
        
        $content = file_get_contents($main_file);
        
        // Arquivos requeridos no main file
        $includes_pattern = '/(?:require_once|include_once|require|include).*?[\'"]([^\'\"]+)[\'\"]/';
        preg_match_all($includes_pattern, $content, $matches);
        
        foreach ($matches[1] as $file) {
            $clean_file = str_replace('plugin_dir_path(__FILE__) . ', '', $file);
            $clean_file = str_replace('\' . \'', '', $clean_file);
            $this->used_files[] = ltrim($clean_file, './');
        }
        
        echo "<p>✅ Encontrados " . count($matches[1]) . " arquivos incluídos</p></div>";
    }
    
    private function analyzeEnqueueFile() {
        echo "<div class='category'><h2>🎨 Analisando assets carregados...</h2>";
        
        $enqueue_file = $this->plugin_path . 'includes/enqueue-responsive.php';
        if (!file_exists($enqueue_file)) {
            echo "<p>❌ Arquivo de enqueue não encontrado!</p></div>";
            return;
        }
        
        $content = file_get_contents($enqueue_file);
        
        // CSS e JS enfileirados
        $assets_pattern = '/[\'"](assets\/[^\'\"]+\.(?:css|js))[\'\"]/';
        preg_match_all($assets_pattern, $content, $matches);
        
        foreach ($matches[1] as $asset) {
            $this->used_files[] = $asset;
        }
        
        echo "<p>✅ Encontrados " . count($matches[1]) . " assets carregados</p></div>";
    }
    
    private function analyzeDirectoryStructure() {
        echo "<div class='category'><h2>📁 Analisando estrutura de diretórios...</h2>";
        
        $this->scanDirectory($this->plugin_path);
        
        echo "<p>✅ Estrutura analisada</p></div>";
    }
    
    private function scanDirectory($dir, $relative_path = '') {
        $files = scandir($dir);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            
            $full_path = $dir . '/' . $file;
            $relative_file = $relative_path ? $relative_path . '/' . $file : $file;
            
            if (is_dir($full_path)) {
                $this->scanDirectory($full_path, $relative_file);
            } else {
                $this->categorizeFile($relative_file);
            }
        }
    }
    
    private function categorizeFile($file) {
        // Arquivos principais
        if (in_array($file, ['car-drive-management.php', 'readme.md', 'config-example.php'])) {
            $this->file_types['core'][] = $file;
            return;
        }
        
        // Includes essenciais
        if (in_array($file, $this->used_files) || 
            (strpos($file, 'includes/') === 0 && 
             preg_match('/^includes\/(class-|ajax-|crud-|login-|pwa-|upload-)/', $file))) {
            $this->file_types['includes'][] = $file;
            return;
        }
        
        // Assets usados
        if (in_array($file, $this->used_files) || 
            (strpos($file, 'assets/') === 0 && 
             preg_match('/\.(css|js)$/', $file) && 
             !preg_match('/(fix-|mobile-menu-|emergency|test|temp)/', $file))) {
            $this->file_types['assets'][] = $file;
            return;
        }
        
        // Templates
        if (strpos($file, 'templates/') === 0) {
            $this->file_types['templates'][] = $file;
            return;
        }
        
        // Backups
        if (strpos($file, 'backups/') === 0 || preg_match('/\.(backup|bak|sql)$/', $file)) {
            $this->file_types['backup'][] = $file;
            return;
        }
        
        // Documentação
        if (preg_match('/\.(md|txt)$/', $file) || strpos($file, 'README') !== false) {
            $this->file_types['docs'][] = $file;
            return;
        }
        
        // Testes
        if (preg_match('/(teste|test|debug)/', $file)) {
            $this->file_types['test'][] = $file;
            return;
        }
        
        // Arquivos temporários/correções
        if (preg_match('/(fix-|correcao|emergency|temp|cleanup|bat$|ps1$|aplicar-|limpar-)/', $file)) {
            $this->file_types['temp'][] = $file;
            return;
        }
        
        // Resto é considerado não usado
        $this->unused_files[] = $file;
    }
    
    private function categorizeFiles() {
        // Mover arquivos específicos para categorias corretas
        foreach ($this->unused_files as $key => $file) {
            if (strpos($file, '_OLD_FILES/') === 0) {
                $this->file_types['temp'][] = $file;
                unset($this->unused_files[$key]);
            }
        }
        
        $this->unused_files = array_values($this->unused_files);
    }
    
    private function showResults() {
        echo "<div class='stats'>";
        echo "<h2>📊 Estatísticas</h2>";
        echo "<p><strong>Arquivos Principais:</strong> " . count($this->file_types['core']) . "</p>";
        echo "<p><strong>Includes Usados:</strong> " . count($this->file_types['includes']) . "</p>";
        echo "<p><strong>Assets Usados:</strong> " . count($this->file_types['assets']) . "</p>";
        echo "<p><strong>Templates:</strong> " . count($this->file_types['templates']) . "</p>";
        echo "<p><strong>Backups:</strong> " . count($this->file_types['backup']) . "</p>";
        echo "<p><strong>Documentação:</strong> " . count($this->file_types['docs']) . "</p>";
        echo "<p><strong>Testes:</strong> " . count($this->file_types['test']) . "</p>";
        echo "<p><strong>Temporários/Correções:</strong> " . count($this->file_types['temp']) . "</p>";
        echo "<p><strong>Não Categorizados:</strong> " . count($this->unused_files) . "</p>";
        echo "</div>";
        
        foreach ($this->file_types as $category => $files) {
            if (empty($files)) continue;
            
            $title = $this->getCategoryTitle($category);
            $class = $this->getCategoryClass($category);
            
            echo "<div class='category'>";
            echo "<h3>$title (" . count($files) . " arquivos)</h3>";
            echo "<div class='file-list'>";
            
            foreach ($files as $file) {
                echo "<div class='$class'>$file</div>";
            }
            
            echo "</div>";
            
            if (in_array($category, ['temp', 'test', 'docs'])) {
                echo "<button class='delete-btn' onclick=\"deleteCategory('$category')\">🗑️ Marcar categoria para exclusão</button>";
            }
            
            echo "</div>";
        }
        
        if (!empty($this->unused_files)) {
            echo "<div class='category'>";
            echo "<h3>❓ Arquivos Não Categorizados (" . count($this->unused_files) . ")</h3>";
            echo "<div class='file-list'>";
            
            foreach ($this->unused_files as $file) {
                echo "<div class='unused'>$file</div>";
            }
            
            echo "</div>";
            echo "<button class='delete-btn' onclick=\"deleteCategory('uncategorized')\">🗑️ Marcar para exclusão</button>";
            echo "</div>";
        }
    }
    
    private function getCategoryTitle($category) {
        $titles = [
            'core' => '🔧 Arquivos Principais (MANTER)',
            'includes' => '📦 Includes Usados (MANTER)',
            'assets' => '🎨 Assets Usados (MANTER)',
            'templates' => '📄 Templates (MANTER)',
            'backup' => '💾 Backups (REVISAR)',
            'docs' => '📚 Documentação (PODE EXCLUIR)',
            'test' => '🧪 Testes (PODE EXCLUIR)',
            'temp' => '🔄 Temporários/Correções (PODE EXCLUIR)'
        ];
        
        return $titles[$category] ?? $category;
    }
    
    private function getCategoryClass($category) {
        $classes = [
            'core' => 'used',
            'includes' => 'used',
            'assets' => 'used',
            'templates' => 'used',
            'backup' => 'temp',
            'docs' => 'unused',
            'test' => 'unused',
            'temp' => 'unused'
        ];
        
        return $classes[$category] ?? 'unused';
    }
    
    private function generateCleanupScript() {
        echo "<div class='category'>";
        echo "<h2>🧹 Script de Limpeza</h2>";
        echo "<textarea style='width: 100%; height: 200px; font-family: monospace; font-size: 12px;'>";
        
        echo "#!/bin/bash\n";
        echo "# Script de limpeza gerado automaticamente\n";
        echo "# Execute com cuidado!\n\n";
        
        echo "# Fazer backup primeiro\n";
        echo "cp -r . ../car-drive-backup-$(date +%Y%m%d-%H%M%S)\n\n";
        
        echo "# Excluir documentação desnecessária\n";
        foreach ($this->file_types['docs'] as $file) {
            if (strpos($file, 'readme.md') === false) { // Manter readme principal
                echo "rm -f \"$file\"\n";
            }
        }
        
        echo "\n# Excluir arquivos de teste\n";
        foreach ($this->file_types['test'] as $file) {
            echo "rm -f \"$file\"\n";
        }
        
        echo "\n# Excluir arquivos temporários\n";
        foreach ($this->file_types['temp'] as $file) {
            echo "rm -f \"$file\"\n";
        }
        
        echo "\n# Excluir diretórios vazios\n";
        echo "find . -type d -empty -delete\n";
        
        echo "\n# Limpar backups antigos (manter só os 3 mais recentes)\n";
        echo "cd backups/ && ls -t *.sql | tail -n +4 | xargs rm -f\n";
        
        echo "</textarea>";
        echo "<p><strong>⚠️ ATENÇÃO:</strong> Faça backup antes de executar qualquer script de limpeza!</p>";
        echo "</div>";
        
        echo "<script>
            function deleteCategory(category) {
                if (confirm('Tem certeza que deseja marcar esta categoria para exclusão?')) {
                    alert('Categoria ' + category + ' marcada para exclusão. Use o script gerado abaixo.');
                }
            }
        </script>";
    }
}

// Executar análise
$analyzer = new CarDriveFileAnalyzer();
$analyzer->analyze();
?>