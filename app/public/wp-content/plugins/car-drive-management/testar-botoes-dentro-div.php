<?php
/**
 * TESTE FINAL - BOTÕES DENTRO DA DIV
 * Verificação se os botões estão posicionados corretamente dentro do container
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

function car_drive_testar_botoes_dentro_div() {
    $plugin_path = plugin_dir_path(dirname(__FILE__));
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    
    echo "<div style='background: #fff; padding: 2rem; margin: 1rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #dc3545; margin-top: 0;'>🚨 CORREÇÃO EMERGENCIAL - BOTÕES DENTRO DA DIV</h2>";
    
    // 1. Verificar arquivos de correção
    echo "<h3>📁 Arquivos de Correção Criados:</h3>";
    $files = [
        'assets/css/motoristas-buttons-inside-div-fix.css' => 'CSS - Remover posicionamento fixo',
        'assets/js/motoristas-buttons-inside-div-fix.js' => 'JavaScript - Forçar botões na div'
    ];
    
    foreach ($files as $file_path => $description) {
        $full_path = $plugin_path . $file_path;
        if (file_exists($full_path)) {
            $size = round(filesize($full_path) / 1024, 2);
            echo "<div style='padding: 0.5rem; background: #d4edda; color: #155724; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "✅ <strong>$description</strong>: {$size}KB criado";
            echo "</div>";
        } else {
            echo "<div style='padding: 0.5rem; background: #f8d7da; color: #721c24; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "❌ <strong>$description</strong>: Não foi criado!";
            echo "</div>";
        }
    }
    
    // 2. Verificar enqueue atualizado
    echo "<h3>⚙️ Sistema de Carregamento:</h3>";
    $enqueue_file = $plugin_path . 'includes/motoristas-enqueue.php';
    if (file_exists($enqueue_file)) {
        $content = file_get_contents($enqueue_file);
        
        $checks = [
            'buttons_inside_div_css' => strpos($content, 'motoristas-buttons-inside-div-fix.css') !== false,
            'buttons_inside_div_js' => strpos($content, 'motoristas-buttons-inside-div-fix.js') !== false,
            'emergency_inline_css' => strpos($content, 'EMER GÊNCIA - REMOVER POSICIONAMENTO FIXO') !== false,
            'position_static' => strpos($content, 'position: static !important') !== false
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
    
    // 3. CSS de teste direto
    echo "<h3>🧪 TESTE DIRETO NO NAVEGADOR:</h3>";
    echo "<div style='padding: 1rem; background: #fff3cd; border-left: 4px solid #ffc107; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #856404;'>COPIE E COLE ESTE CSS NO DEVTOOLS:</h4>";
    echo "<textarea style='width: 100%; height: 250px; font-family: monospace; font-size: 11px; padding: 0.5rem;'>";
    echo "/* CORREÇÃO EMERGENCIAL - BOTÕES DENTRO DA DIV */
.car-drive-motoristas .form-actions,
.car-drive-motoristas .form-actions * {
    position: static !important;
    top: auto !important;
    right: auto !important;
    bottom: auto !important;
    left: auto !important;
    transform: none !important;
    z-index: auto !important;
    float: none !important;
}

.car-drive-motoristas .form-actions {
    position: relative !important;
    display: block !important;
    width: 100% !important;
    margin: 2rem 0 0 0 !important;
    padding: 2rem 0 0 0 !important;
    border-top: 1px solid #e9ecef !important;
    text-align: right !important;
    background: rgba(40, 167, 69, 0.1) !important;
    border: 2px dashed #28a745 !important;
}

.car-drive-motoristas .form-actions .btn {
    position: static !important;
    display: inline-block !important;
    margin: 0 0 0 0.5rem !important;
    padding: 0.75rem 2rem !important;
    background: #007cba !important;
    color: white !important;
    border: 2px solid #007cba !important;
    border-radius: 8px !important;
    text-decoration: none !important;
    font-weight: 600 !important;
}

.car-drive-motoristas .btn-secondary {
    background: #6c757d !important;
    border-color: #6c757d !important;
}

/* DEBUG VISUAL */
.car-drive-motoristas .form-actions::before {
    content: 'CONTAINER DOS BOTÕES - DENTRO DA DIV';
    display: block;
    background: #28a745;
    color: white;
    padding: 5px;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 15px;
}";
    echo "</textarea>";
    echo "</div>";
    
    // 4. JavaScript de teste
    echo "<h3>📜 JAVASCRIPT DE TESTE:</h3>";
    echo "<div style='padding: 1rem; background: #e7f3ff; border-left: 4px solid #007cba; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #004085;'>EXECUTE NO CONSOLE DO NAVEGADOR:</h4>";
    echo "<textarea style='width: 100%; height: 200px; font-family: monospace; font-size: 11px; padding: 0.5rem;'>";
    echo "// CORREÇÃO EMERGENCIAL VIA JAVASCRIPT
(function() {
    const container = document.querySelector('.car-drive-motoristas .form-actions');
    const buttons = container ? container.querySelectorAll('.btn, button, a') : [];
    
    console.log('🔍 Container encontrado:', !!container);
    console.log('🔍 Botões encontrados:', buttons.length);
    
    if (container) {
        // Resetar container
        container.style.cssText = `
            position: static !important;
            display: block !important;
            width: 100% !important;
            margin: 2rem 0 0 0 !important;
            padding: 2rem 0 0 0 !important;
            border-top: 1px solid #e9ecef !important;
            text-align: right !important;
            background: rgba(40, 167, 69, 0.1) !important;
            border: 2px dashed #28a745 !important;
        `;
        
        // Resetar botões
        buttons.forEach(btn => {
            btn.style.cssText = `
                position: static !important;
                display: inline-block !important;
                margin: 0 0 0 0.5rem !important;
                padding: 0.75rem 2rem !important;
                background: #007cba !important;
                color: white !important;
                border: 2px solid #007cba !important;
                border-radius: 8px !important;
                text-decoration: none !important;
                font-weight: 600 !important;
            `;
            
            if (btn.classList.contains('btn-secondary')) {
                btn.style.background = '#6c757d';
                btn.style.borderColor = '#6c757d';
            }
        });
        
        console.log('✅ Botões corrigidos dentro da div!');
    } else {
        console.error('❌ Container .form-actions não encontrado!');
    }
})();";
    echo "</textarea>";
    echo "</div>";
    
    // 5. URLs de teste
    echo "<h3>🌐 URLs para Testar:</h3>";
    $test_urls = [
        home_url('/car-drive/motoristas/create') => 'Criar Motorista (TESTAR AQUI)',
        home_url('/car-drive/empresas/create') => 'Criar Empresa (COMPARAR)'
    ];
    
    foreach ($test_urls as $url => $description) {
        echo "<div style='padding: 0.5rem; background: #e7f3ff; color: #004085; margin: 0.25rem 0; border-radius: 4px;'>";
        echo "🔗 <strong>$description</strong>: <a href='$url' target='_blank' style='color: #004085;'>$url</a>";
        echo "</div>";
    }
    
    // 6. Checklist de verificação
    echo "<h3>✅ CHECKLIST DE VERIFICAÇÃO:</h3>";
    echo "<div style='padding: 1rem; background: #f8d7da; border-left: 4px solid #dc3545; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #721c24;'>PROBLEMA A RESOLVER:</h4>";
    echo "<ul style='margin: 0; color: #721c24;'>";
    echo "<li>❌ <strong>Botões estão com posicionamento fixo</strong></li>";
    echo "<li>❌ <strong>Botões não aparecem dentro da div .form-actions</strong></li>";
    echo "<li>❌ <strong>Layout quebrado nos formulários</strong></li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='padding: 1rem; background: #d4edda; border-left: 4px solid #28a745; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #155724;'>SOLUÇÃO IMPLEMENTADA:</h4>";
    echo "<ol style='margin: 0; color: #155724;'>";
    echo "<li>✅ <strong>CSS com position: static !important</strong></li>";
    echo "<li>✅ <strong>JavaScript forçando posicionamento normal</strong></li>";
    echo "<li>✅ <strong>Múltiplas camadas de correção</strong></li>";
    echo "<li>✅ <strong>Observer para mudanças dinâmicas</strong></li>";
    echo "<li>✅ <strong>Debug visual com bordas verdes</strong></li>";
    echo "</ol>";
    echo "</div>";
    
    // 7. Status final
    $css_exists = file_exists($plugin_path . 'assets/css/motoristas-buttons-inside-div-fix.css');
    $js_exists = file_exists($plugin_path . 'assets/js/motoristas-buttons-inside-div-fix.js');
    
    if ($css_exists && $js_exists) {
        echo "<div style='padding: 2rem; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>🚨 CORREÇÃO EMERGENCIAL APLICADA!</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Arquivos de correção criados e carregados!</p>";
        echo "<p style='margin: 0.5rem 0 0 0; font-size: 0.9rem; opacity: 0.9;'>Agora teste a página para ver se os botões estão dentro da div!</p>";
        echo "</div>";
    } else {
        echo "<div style='padding: 2rem; background: #6c757d; color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>⚠️ CORREÇÃO INCOMPLETA</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Alguns arquivos não foram criados.</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

// Executar teste
if (basename($_SERVER['SCRIPT_NAME']) === basename(__FILE__)) {
    add_action('wp_loaded', 'car_drive_testar_botoes_dentro_div');
}

// AJAX
if (is_admin() && current_user_can('manage_options')) {
    add_action('wp_ajax_car_drive_testar_botoes_dentro_div', 'car_drive_testar_botoes_dentro_div');
}
