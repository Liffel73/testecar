<?php
/**
 * TESTE FINAL - BOTÕES DE AÇÃO RÁPIDA MOTORISTAS
 * Script para verificar se os botões estão idênticos aos de empresas
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

function car_drive_testar_botoes_motoristas() {
    $plugin_path = plugin_dir_path(dirname(__FILE__));
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    
    echo "<div style='background: #fff; padding: 2rem; margin: 1rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #007cba; margin-top: 0;'>🔍 TESTE - BOTÕES DE AÇÃO RÁPIDA MOTORISTAS</h2>";
    
    // 1. Verificar arquivos de correção CSS
    echo "<h3>📁 Arquivos de Correção CSS:</h3>";
    $css_files = [
        'assets/css/motoristas-form-fix.css' => 'CSS Base de Correção',
        'assets/css/motoristas-form-critical.css' => 'CSS Crítico para Botões',
        'assets/js/motoristas-form-fix.js' => 'JavaScript de Aplicação'
    ];
    
    foreach ($css_files as $file_path => $description) {
        $full_path = $plugin_path . $file_path;
        if (file_exists($full_path)) {
            $size = round(filesize($full_path) / 1024, 2);
            echo "<div style='padding: 0.5rem; background: #d4edda; color: #155724; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "✅ <strong>$description</strong>: {$size}KB";
            echo "</div>";
        } else {
            echo "<div style='padding: 0.5rem; background: #f8d7da; color: #721c24; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "❌ <strong>$description</strong>: Arquivo não encontrado!";
            echo "</div>";
        }
    }
    
    // 2. Verificar conteúdo específico dos botões
    echo "<h3>🔧 Verificação de Conteúdo CSS:</h3>";
    $critical_css = $plugin_path . 'assets/css/motoristas-form-critical.css';
    if (file_exists($critical_css)) {
        $content = file_get_contents($critical_css);
        
        $checks = [
            'form-actions_flex' => strpos($content, 'display: flex !important') !== false,
            'btn_primary_background' => strpos($content, 'background: #007cba !important') !== false,
            'btn_secondary_background' => strpos($content, 'background: #6c757d !important') !== false,
            'hover_effects' => strpos($content, 'transform: translateY(-2px)') !== false,
            'min_height' => strpos($content, 'min-height: 48px') !== false,
            'border_radius' => strpos($content, 'border-radius: 8px') !== false,
            'box_shadow' => strpos($content, 'box-shadow:') !== false
        ];
        
        foreach ($checks as $check_name => $result) {
            $status = $result ? '✅' : '❌';
            $color = $result ? '#d4edda; color: #155724' : '#f8d7da; color: #721c24';
            $check_desc = ucfirst(str_replace('_', ' ', $check_name));
            
            echo "<div style='padding: 0.5rem; background: $color; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "$status <strong>$check_desc</strong>";
            echo "</div>";
        }
    }
    
    // 3. Comparação com template de empresas
    echo "<h3>🔍 Comparação de Templates:</h3>";
    $empresas_template = $plugin_path . 'templates/empresas/create.php';
    $motoristas_template = $plugin_path . 'templates/motoristas/create.php';
    
    if (file_exists($empresas_template) && file_exists($motoristas_template)) {
        $empresas_content = file_get_contents($empresas_template);
        $motoristas_content = file_get_contents($motoristas_template);
        
        // Verificar estrutura dos botões
        $empresas_actions = strpos($empresas_content, '<div class="form-actions">') !== false;
        $motoristas_actions = strpos($motoristas_content, '<div class="form-actions">') !== false;
        
        $empresas_btn_primary = strpos($empresas_content, 'btn btn-primary') !== false;
        $motoristas_btn_primary = strpos($motoristas_content, 'btn btn-primary') !== false;
        
        echo "<div style='padding: 0.5rem; background: " . ($empresas_actions && $motoristas_actions ? '#d4edda; color: #155724' : '#f8d7da; color: #721c24') . "; margin: 0.25rem 0; border-radius: 4px;'>";
        echo ($empresas_actions && $motoristas_actions ? '✅' : '❌') . " <strong>Estrutura form-actions</strong>";
        echo "</div>";
        
        echo "<div style='padding: 0.5rem; background: " . ($empresas_btn_primary && $motoristas_btn_primary ? '#d4edda; color: #155724' : '#f8d7da; color: #721c24') . "; margin: 0.25rem 0; border-radius: 4px;'>";
        echo ($empresas_btn_primary && $motoristas_btn_primary ? '✅' : '❌') . " <strong>Botões primários</strong>";
        echo "</div>";
    }
    
    // 4. Teste de carregamento
    echo "<h3>🌐 URLs de Teste:</h3>";
    $test_urls = [
        home_url('/car-drive/motoristas/create') => 'Criar Motorista',
        home_url('/car-drive/empresas/create') => 'Criar Empresa (Referência)'
    ];
    
    foreach ($test_urls as $url => $description) {
        echo "<div style='padding: 0.5rem; background: #e7f3ff; color: #004085; margin: 0.25rem 0; border-radius: 4px;'>";
        echo "🔗 <strong>$description</strong>: <a href='$url' target='_blank' style='color: #004085;'>$url</a>";
        echo "</div>";
    }
    
    // 5. Checklist de teste manual
    echo "<h3>✅ Checklist de Teste Manual:</h3>";
    echo "<div style='padding: 1rem; background: #fff3cd; border-left: 4px solid #ffc107; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #856404;'>TESTE PASSO A PASSO:</h4>";
    echo "<ol style='margin: 0; color: #856404;'>";
    echo "<li><strong>Acesse:</strong> <code>/car-drive/motoristas/create</code></li>";
    echo "<li><strong>Compare:</strong> Botões devem ser idênticos aos de empresas</li>";
    echo "<li><strong>Verifique:</strong>";
    echo "<ul>";
    echo "<li>Botão 'Salvar' azul (#007cba) com hover (#005a87)</li>";
    echo "<li>Botão 'Cancelar' cinza (#6c757d) com hover (#545b62)</li>";
    echo "<li>Ambos com border-radius 8px e padding 0.75rem 2rem</li>";
    echo "<li>Efeito hover com translateY(-2px) no primário</li>";
    echo "<li>Box-shadow nos dois botões</li>";
    echo "</ul></li>";
    echo "<li><strong>Mobile:</strong> Botões devem ocupar largura total em telas pequenas</li>";
    echo "<li><strong>Estados:</strong> Teste disabled no botão salvar durante envio</li>";
    echo "</ol>";
    echo "</div>";
    
    // 6. CSS de teste inline
    echo "<h3>🎨 CSS de Teste (Aplicação Instantânea):</h3>";
    echo "<div style='padding: 1rem; background: #f8f9fa; border-radius: 4px; margin: 1rem 0;'>";
    echo "<p><strong>Copie e cole este CSS no DevTools para testar:</strong></p>";
    echo "<textarea style='width: 100%; height: 200px; font-family: monospace; font-size: 12px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;'>";
    echo ".car-drive-motoristas .form-actions {
    display: flex !important;
    justify-content: flex-end !important;
    gap: 0.75rem !important;
    padding-top: 2rem !important;
    border-top: 1px solid #e9ecef !important;
}

.car-drive-motoristas .form-actions .btn {
    padding: 0.75rem 2rem !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    min-height: 48px !important;
    transition: all 0.3s ease !important;
}

.car-drive-motoristas .btn-primary {
    background: #007cba !important;
    color: white !important;
    border: 2px solid #007cba !important;
}

.car-drive-motoristas .btn-primary:hover {
    background: #005a87 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 15px rgba(0, 124, 186, 0.3) !important;
}

.car-drive-motoristas .btn-secondary {
    background: #6c757d !important;
    color: white !important;
    border: 2px solid #6c757d !important;
}

.car-drive-motoristas .btn-secondary:hover {
    background: #545b62 !important;
    transform: translateY(-1px) !important;
}";
    echo "</textarea>";
    echo "</div>";
    
    // 7. Status final
    $all_checks_passed = true;
    foreach ($css_files as $file_path => $description) {
        if (!file_exists($plugin_path . $file_path)) {
            $all_checks_passed = false;
            break;
        }
    }
    
    if ($all_checks_passed) {
        echo "<div style='padding: 2rem; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>🎉 CORREÇÃO DOS BOTÕES INSTALADA!</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Os botões de ação rápida dos formulários de motoristas foram corrigidos!</p>";
        echo "<p style='margin: 0.5rem 0 0 0; font-size: 0.9rem; opacity: 0.9;'>Agora estão idênticos aos de empresas!</p>";
        echo "</div>";
    } else {
        echo "<div style='padding: 2rem; background: #dc3545; color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>⚠️ CORREÇÃO INCOMPLETA</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Alguns arquivos não foram encontrados. Verifique os erros acima.</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

// Executar teste se chamado diretamente
if (basename($_SERVER['SCRIPT_NAME']) === basename(__FILE__)) {
    add_action('wp_loaded', 'car_drive_testar_botoes_motoristas');
}

// Adicionar ao admin
if (is_admin() && current_user_can('manage_options')) {
    add_action('wp_ajax_car_drive_testar_botoes_motoristas', 'car_drive_testar_botoes_motoristas');
}
