<?php
/**
 * TESTE - SIDEBAR AÇÕES RÁPIDAS MOTORISTAS
 * Verificar se as ações rápidas estão aparecendo corretamente
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

function car_drive_testar_sidebar_motoristas() {
    $plugin_path = plugin_dir_path(dirname(__FILE__));
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    
    echo "<div style='background: #fff; padding: 2rem; margin: 1rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #007cba; margin-top: 0;'>🔍 TESTE - SIDEBAR AÇÕES RÁPIDAS MOTORISTAS</h2>";
    
    // 1. Verificar arquivos de correção
    echo "<h3>📁 Arquivos de Correção:</h3>";
    $files = [
        'assets/css/motoristas-actions-fix.css' => 'CSS - Ações Rápidas Fix',
        'includes/motoristas-enqueue.php' => 'Sistema de Carregamento'
    ];
    
    foreach ($files as $file_path => $description) {
        $full_path = $plugin_path . $file_path;
        if (file_exists($full_path)) {
            $size = round(filesize($full_path) / 1024, 2);
            echo "<div style='padding: 0.5rem; background: #d4edda; color: #155724; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "✅ <strong>$description</strong>: {$size}KB";
            echo "</div>";
        } else {
            echo "<div style='padding: 0.5rem; background: #f8d7da; color: #721c24; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "❌ <strong>$description</strong>: Não encontrado!";
            echo "</div>";
        }
    }
    
    // 2. Verificar CSS inline
    echo "<h3>⚙️ CSS Inline Aplicado:</h3>";
    $enqueue_file = $plugin_path . 'includes/motoristas-enqueue.php';
    if (file_exists($enqueue_file)) {
        $content = file_get_contents($enqueue_file);
        
        $checks = [
            'actions_fix_css' => strpos($content, 'motoristas-actions-fix.css') !== false,
            'inline_css' => strpos($content, 'FORÇAR EXIBIÇÃO DAS AÇÕES RÁPIDAS') !== false,
            'debug_border' => strpos($content, 'border: 2px solid #28a745') !== false,
            'action_btn_style' => strpos($content, '.action-btn') !== false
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
    
    // 3. URLs de teste
    echo "<h3>🌐 URLs para Testar:</h3>";
    $test_urls = [
        home_url('/car-drive/motoristas/view/1') => 'Ver Motorista (TESTAR AQUI)',
        home_url('/car-drive/empresas/view/1') => 'Ver Empresa (COMPARAR)'
    ];
    
    foreach ($test_urls as $url => $description) {
        echo "<div style='padding: 0.5rem; background: #e7f3ff; color: #004085; margin: 0.25rem 0; border-radius: 4px;'>";
        echo "🔗 <strong>$description</strong>: <a href='$url' target='_blank' style='color: #004085;'>$url</a>";
        echo "</div>";
    }
    
    // 4. CSS de teste direto
    echo "<h3>🧪 TESTE DIRETO NO NAVEGADOR:</h3>";
    echo "<div style='padding: 1rem; background: #fff3cd; border-left: 4px solid #ffc107; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #856404;'>COPIE E COLE ESTE CSS NO DEVTOOLS:</h4>";
    echo "<textarea style='width: 100%; height: 200px; font-family: monospace; font-size: 11px; padding: 0.5rem;'>";
    echo "/* FORÇAR AÇÕES RÁPIDAS - TESTE DIRETO */
.car-drive-motoristas .quick-actions-card {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    border: 3px solid #ff0000 !important;
    background: rgba(255, 0, 0, 0.1) !important;
}

.car-drive-motoristas .quick-actions {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.5rem !important;
}

.car-drive-motoristas .action-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    background: #007cba !important;
    color: white !important;
    padding: 12px 16px !important;
    border-radius: 6px !important;
    text-decoration: none !important;
}

/* DEBUG - MOSTRAR TODAS AS SEÇÕES */
.car-drive-motoristas .content-col-4 > * {
    border: 2px dashed #28a745 !important;
    margin: 10px 0 !important;
}";
    echo "</textarea>";
    echo "</div>";
    
    // 5. JavaScript de teste
    echo "<h3>📜 JAVASCRIPT DE TESTE:</h3>";
    echo "<div style='padding: 1rem; background: #e7f3ff; border-left: 4px solid #007cba; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #004085;'>EXECUTE NO CONSOLE:</h4>";
    echo "<textarea style='width: 100%; height: 150px; font-family: monospace; font-size: 11px; padding: 0.5rem;'>";
    echo "// VERIFICAR SIDEBAR AÇÕES RÁPIDAS
(function() {
    console.log('🔍 Verificando sidebar de motoristas...');
    
    const sidebar = document.querySelector('.car-drive-motoristas .content-col-4');
    const actionsCard = document.querySelector('.car-drive-motoristas .quick-actions-card');
    const actionBtns = document.querySelectorAll('.car-drive-motoristas .action-btn');
    
    console.log('✅ Sidebar encontrada:', !!sidebar);
    console.log('✅ Card de ações encontrado:', !!actionsCard);
    console.log('✅ Botões de ação encontrados:', actionBtns.length);
    
    if (actionsCard) {
        console.log('🎨 Estilos do card:', window.getComputedStyle(actionsCard).display);
        console.log('👁️ Visibilidade:', window.getComputedStyle(actionsCard).visibility);
        console.log('🔍 Opacidade:', window.getComputedStyle(actionsCard).opacity);
    }
    
    if (actionBtns.length === 0) {
        console.error('❌ PROBLEMA: Botões de ação não encontrados!');
    } else {
        console.log('✅ Tudo OK - Ações rápidas estão funcionando!');
    }
})();";
    echo "</textarea>";
    echo "</div>";
    
    // 6. Checklist
    echo "<h3>✅ CHECKLIST DE VERIFICAÇÃO:</h3>";
    echo "<div style='padding: 1rem; background: #d4edda; border-left: 4px solid #28a745; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #155724;'>O QUE VERIFICAR:</h4>";
    echo "<ol style='margin: 0; color: #155724;'>";
    echo "<li><strong>Acessar:</strong> página de visualização de motorista</li>";
    echo "<li><strong>Verificar:</strong> se há uma seção 'Ações Rápidas' na sidebar direita</li>";
    echo "<li><strong>Conferir:</strong> se há botões azuis (VER ROTAS, VER VEÍCULOS, etc.)</li>";
    echo "<li><strong>Testar:</strong> se há botões verdes (NOVA ROTA)</li>";
    echo "<li><strong>Confirmar:</strong> se há botões de contato (LIGAR, E-MAIL) quando aplicável</li>";
    echo "<li><strong>Comparar:</strong> com a sidebar da empresa para verificar similaridade</li>";
    echo "</ol>";
    echo "</div>";
    
    // 7. Status final
    $css_exists = file_exists($plugin_path . 'assets/css/motoristas-actions-fix.css');
    $enqueue_updated = file_exists($plugin_path . 'includes/motoristas-enqueue.php');
    
    if ($css_exists && $enqueue_updated) {
        echo "<div style='padding: 2rem; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>🎉 CORREÇÃO APLICADA!</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Sistema de correção da sidebar instalado com sucesso!</p>";
        echo "<p style='margin: 0.5rem 0 0 0; font-size: 0.9rem; opacity: 0.9;'>Agora teste a página de motorista para verificar!</p>";
        echo "</div>";
    } else {
        echo "<div style='padding: 2rem; background: #dc3545; color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>⚠️ CORREÇÃO INCOMPLETA</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Alguns arquivos não foram encontrados.</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

// Executar teste
if (basename($_SERVER['SCRIPT_NAME']) === basename(__FILE__)) {
    add_action('wp_loaded', 'car_drive_testar_sidebar_motoristas');
}

// AJAX
if (is_admin() && current_user_can('manage_options')) {
    add_action('wp_ajax_car_drive_testar_sidebar_motoristas', 'car_drive_testar_sidebar_motoristas');
}
