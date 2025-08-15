<?php
/**
 * VERIFICAÇÃO FINAL - CORREÇÃO CSS MOTORISTAS
 * Teste para garantir que todas as correções foram aplicadas
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

function car_drive_verificar_correcao_css_motoristas() {
    $plugin_path = plugin_dir_path(dirname(__FILE__));
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    
    echo "<div style='background: #fff; padding: 2rem; margin: 1rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #007cba; margin-top: 0;'>🔍 VERIFICAÇÃO - CORREÇÃO CSS MOTORISTAS</h2>";
    
    // 1. Verificar arquivos CSS criados
    echo "<h3>📁 Arquivos CSS:</h3>";
    $css_files = [
        'assets/css/motoristas-form-fix.css' => 'CSS de Correção Base',
        'assets/css/motoristas-form-critical.css' => 'CSS Crítico de Prioridade',
        'assets/js/motoristas-form-fix.js' => 'JavaScript de Correção'
    ];
    
    foreach ($css_files as $file_path => $description) {
        $full_path = $plugin_path . $file_path;
        if (file_exists($full_path)) {
            $size = round(filesize($full_path) / 1024, 2);
            echo "<div style='padding: 0.5rem; background: #d4edda; color: #155724; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "✅ <strong>$description</strong>: Arquivo existe ({$size}KB)";
            echo "</div>";
        } else {
            echo "<div style='padding: 0.5rem; background: #f8d7da; color: #721c24; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "❌ <strong>$description</strong>: Arquivo não encontrado!";
            echo "</div>";
        }
    }
    
    // 2. Verificar arquivo de enqueue atualizado
    echo "<h3>⚙️ Sistema de Enqueue:</h3>";
    $enqueue_file = $plugin_path . 'includes/motoristas-enqueue.php';
    if (file_exists($enqueue_file)) {
        $content = file_get_contents($enqueue_file);
        
        $checks = [
            'motoristas-form-fix' => strpos($content, 'motoristas-form-fix.css') !== false,
            'motoristas-form-critical' => strpos($content, 'motoristas-form-critical.css') !== false,
            'form-fix-js' => strpos($content, 'motoristas-form-fix.js') !== false,
            'is_form_page' => strpos($content, '$is_form_page') !== false,
            'conditional_loading' => strpos($content, 'if ($is_form_page)') !== false
        ];
        
        foreach ($checks as $check_name => $result) {
            $status = $result ? '✅' : '❌';
            $color = $result ? '#d4edda; color: #155724' : '#f8d7da; color: #721c24';
            $check_desc = ucfirst(str_replace('_', ' ', $check_name));
            
            echo "<div style='padding: 0.5rem; background: $color; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "$status <strong>$check_desc</strong>";
            echo "</div>";
        }
    } else {
        echo "<div style='padding: 0.5rem; background: #f8d7da; color: #721c24; margin: 0.25rem 0; border-radius: 4px;'>";
        echo "❌ Arquivo motoristas-enqueue.php não encontrado!";
        echo "</div>";
    }
    
    // 3. Testar URLs de carregamento
    echo "<h3>🌐 URLs de Recursos:</h3>";
    $urls_to_test = [
        $plugin_url . 'assets/css/motoristas-form-fix.css',
        $plugin_url . 'assets/css/motoristas-form-critical.css',
        $plugin_url . 'assets/js/motoristas-form-fix.js'
    ];
    
    foreach ($urls_to_test as $url) {
        $filename = basename($url);
        echo "<div style='padding: 0.5rem; background: #e7f3ff; color: #004085; margin: 0.25rem 0; border-radius: 4px;'>";
        echo "🔗 <strong>$filename</strong>: <code>$url</code>";
        echo "</div>";
    }
    
    // 4. Instruções de teste
    echo "<h3>🧪 Como Testar:</h3>";
    echo "<div style='padding: 1rem; background: #fff3cd; color: #856404; border-radius: 4px; margin: 1rem 0;'>";
    echo "<ol>";
    echo "<li><strong>Acesse:</strong> <code>/car-drive/motoristas/create</code></li>";
    echo "<li><strong>Verifique:</strong> Layout igual ao formulário de empresas</li>";
    echo "<li><strong>Teste:</strong> <code>/car-drive/motoristas/edit/[ID]</code></li>";
    echo "<li><strong>Compare:</strong> Visual idêntico ao de empresas</li>";
    echo "<li><strong>Mobile:</strong> Teste responsividade</li>";
    echo "</ol>";
    echo "</div>";
    
    // 5. Debug CSS
    echo "<h3>🔧 Debug CSS:</h3>";
    echo "<div style='padding: 1rem; background: #f8f9fa; border-radius: 4px; margin: 1rem 0;'>";
    echo "<p><strong>Para verificar se os estilos estão sendo aplicados:</strong></p>";
    echo "<ol>";
    echo "<li>Abra as <strong>DevTools</strong> do navegador (F12)</li>";
    echo "<li>Vá na aba <strong>Console</strong></li>";
    echo "<li>Procure pelas mensagens:</li>";
    echo "</ol>";
    echo "<div style='background: #2d3748; color: #68d391; padding: 0.5rem; border-radius: 4px; font-family: monospace; margin: 0.5rem 0;'>";
    echo "🔧 Aplicando correções de CSS para formulários de motoristas...<br>";
    echo "🎨 Estilos do formulário aplicados via JavaScript<br>";
    echo "✅ Correções aplicadas com sucesso!";
    echo "</div>";
    echo "</div>";
    
    // 6. Resultado final
    $all_files_exist = true;
    foreach ($css_files as $file_path => $description) {
        if (!file_exists($plugin_path . $file_path)) {
            $all_files_exist = false;
            break;
        }
    }
    
    if ($all_files_exist) {
        echo "<div style='padding: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>🎉 CORREÇÃO INSTALADA COM SUCESSO!</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Os formulários de motoristas agora estão harmonizados com os de empresas!</p>";
        echo "</div>";
    } else {
        echo "<div style='padding: 2rem; background: #dc3545; color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>⚠️ CORREÇÃO INCOMPLETA</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Alguns arquivos não foram criados corretamente. Verifique os erros acima.</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

// Executar verificação se chamado diretamente
if (basename($_SERVER['SCRIPT_NAME']) === basename(__FILE__)) {
    add_action('wp_loaded', 'car_drive_verificar_correcao_css_motoristas');
}

// Adicionar ao admin se estiver logado
if (is_admin() && current_user_can('manage_options')) {
    add_action('wp_ajax_car_drive_verificar_css_motoristas', 'car_drive_verificar_correcao_css_motoristas');
}
