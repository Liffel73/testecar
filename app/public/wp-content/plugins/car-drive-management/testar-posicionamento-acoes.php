<?php
/**
 * TESTE EMERGENCIAL - POSICIONAMENTO AÇÕES RÁPIDAS
 * Correção para ações rápidas fixadas no canto inferior direito
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

function car_drive_testar_posicionamento_acoes() {
    $plugin_path = plugin_dir_path(dirname(__FILE__));
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    
    echo "<div style='background: #fff; padding: 2rem; margin: 1rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #dc3545; margin-top: 0;'>🚨 TESTE EMERGENCIAL - POSICIONAMENTO AÇÕES RÁPIDAS</h2>";
    
    echo "<div style='padding: 1rem; background: #f8d7da; border-left: 4px solid #dc3545; margin: 1rem 0;'>";
    echo "<h3 style='margin-top: 0; color: #721c24;'>PROBLEMA IDENTIFICADO:</h3>";
    echo "<p style='margin: 0; color: #721c24;'><strong>Ações Rápidas estão fixadas no canto inferior direito</strong> ao invés de estarem normalmente dentro da sidebar.</p>";
    echo "</div>";
    
    // 1. Verificar arquivos de correção
    echo "<h3>📁 Arquivos de Correção Emergencial:</h3>";
    $files = [
        'assets/css/motoristas-position-fix.css' => 'CSS - Reset Posicionamento',
        'assets/js/motoristas-position-fix.js' => 'JavaScript - Correção via DOM',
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
    
    // 2. CSS de emergência para aplicar direto
    echo "<h3>🆘 CSS DE EMERGÊNCIA - APLICAR NO DEVTOOLS:</h3>";
    echo "<div style='padding: 1rem; background: #fff3cd; border-left: 4px solid #ffc107; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #856404;'>COPIE E COLE ESTE CSS DIRETO NO DEVTOOLS:</h4>";
    echo "<textarea style='width: 100%; height: 400px; font-family: monospace; font-size: 11px; padding: 0.5rem; border: 1px solid #ddd;'>";
    echo "/* CORREÇÃO EMERGENCIAL - AÇÕES RÁPIDAS FIXADAS */

/* RESET TOTAL DO POSICIONAMENTO */
.car-drive-motoristas .quick-actions-card,
.car-drive-motoristas .quick-actions-card *,
.car-drive-motoristas .card-body,
.car-drive-motoristas .quick-actions,
.car-drive-motoristas .quick-actions * {
    position: static !important;
    top: auto !important;
    right: auto !important;
    bottom: auto !important;
    left: auto !important;
    transform: none !important;
    translate: none !important;
    z-index: auto !important;
    float: none !important;
    clear: none !important;
}

/* CARD PRINCIPAL */
.car-drive-motoristas .quick-actions-card {
    position: static !important;
    display: block !important;
    width: 100% !important;
    margin: 0 0 1.5rem 0 !important;
    padding: 0 !important;
    background: white !important;
    border: 3px solid #ff0000 !important;
    border-radius: 8px !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
}

/* CARD BODY */
.car-drive-motoristas .quick-actions-card .card-body {
    position: static !important;
    display: block !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 16px !important;
    background: rgba(255, 0, 0, 0.1) !important;
}

/* CONTAINER QUICK ACTIONS */
.car-drive-motoristas .quick-actions {
    position: static !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    gap: 8px !important;
}

/* BOTÕES */
.car-drive-motoristas .action-btn,
.car-drive-motoristas .quick-actions .btn {
    position: static !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 12px 16px !important;
    background: #007cba !important;
    color: white !important;
    border: 2px solid #0056b3 !important;
    border-radius: 6px !important;
    text-decoration: none !important;
    font-weight: 500 !important;
    font-size: 14px !important;
}

/* SIDEBAR CONTAINER */
.car-drive-motoristas .content-col-4 {
    position: static !important;
    display: block !important;
}

/* DEBUG - DESTACAR TUDO */
.car-drive-motoristas .quick-actions-card::before {
    content: '🚨 AÇÕES RÁPIDAS - DEVE ESTAR AQUI NA SIDEBAR!' !important;
    display: block !important;
    background: #ff0000 !important;
    color: white !important;
    padding: 10px !important;
    text-align: center !important;
    font-weight: bold !important;
    font-size: 14px !important;
}";
    echo "</textarea>";
    echo "</div>";
    
    // 3. JavaScript de emergência
    echo "<h3>📜 JAVASCRIPT DE EMERGÊNCIA - CONSOLE:</h3>";
    echo "<div style='padding: 1rem; background: #e7f3ff; border-left: 4px solid #007cba; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #004085;'>EXECUTE NO CONSOLE DO NAVEGADOR:</h4>";
    echo "<textarea style='width: 100%; height: 300px; font-family: monospace; font-size: 11px; padding: 0.5rem;'>";
    echo "// CORREÇÃO EMERGENCIAL VIA JAVASCRIPT
(function() {
    console.log('🚨 CORREÇÃO EMERGENCIAL: Removendo posicionamento fixo...');
    
    // Encontrar elementos
    const card = document.querySelector('.car-drive-motoristas .quick-actions-card');
    const cardBody = document.querySelector('.car-drive-motoristas .quick-actions-card .card-body');
    const quickActions = document.querySelector('.car-drive-motoristas .quick-actions');
    const buttons = document.querySelectorAll('.car-drive-motoristas .action-btn, .car-drive-motoristas .quick-actions .btn');
    
    console.log('Elementos encontrados:', {
        card: !!card,
        cardBody: !!cardBody,
        quickActions: !!quickActions,
        buttons: buttons.length
    });
    
    // Reset total do posicionamento
    [card, cardBody, quickActions, ...buttons].forEach(el => {
        if (el) {
            el.style.cssText = `
                position: static !important;
                top: auto !important;
                right: auto !important;
                bottom: auto !important;
                left: auto !important;
                transform: none !important;
                translate: none !important;
                z-index: auto !important;
                float: none !important;
            `;
        }
    });
    
    // Estilos específicos
    if (card) {
        card.style.cssText += `
            display: block !important;
            width: 100% !important;
            margin: 0 0 1.5rem 0 !important;
            background: white !important;
            border: 3px solid red !important;
            border-radius: 8px !important;
        `;
    }
    
    if (quickActions) {
        quickActions.style.cssText += `
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
        `;
    }
    
    buttons.forEach(btn => {
        btn.style.cssText += `
            display: flex !important;
            width: 100% !important;
            background: #007cba !important;
            color: white !important;
            padding: 12px 16px !important;
            border-radius: 6px !important;
        `;
    });
    
    console.log('✅ Correção aplicada! A seção deve estar agora na sidebar.');
})();";
    echo "</textarea>";
    echo "</div>";
    
    // 4. URLs de teste
    echo "<h3>🌐 URLs para Testar:</h3>";
    $test_urls = [
        home_url('/car-drive/motoristas/view/1') => 'Ver Motorista (APLICAR CORREÇÃO)',
        home_url('/car-drive/empresas/view/1') => 'Ver Empresa (COMPARAR)'
    ];
    
    foreach ($test_urls as $url => $description) {
        echo "<div style='padding: 0.5rem; background: #e7f3ff; color: #004085; margin: 0.25rem 0; border-radius: 4px;'>";
        echo "🔗 <strong>$description</strong>: <a href='$url' target='_blank' style='color: #004085;'>$url</a>";
        echo "</div>";
    }
    
    // 5. Passo a passo
    echo "<h3>🔧 PASSO A PASSO PARA CORRIGIR:</h3>";
    echo "<div style='padding: 1rem; background: #d4edda; border-left: 4px solid #28a745; margin: 1rem 0;'>";
    echo "<h4 style='margin-top: 0; color: #155724;'>INSTRUÇÕES:</h4>";
    echo "<ol style='margin: 0; color: #155724;'>";
    echo "<li><strong>Acesse:</strong> página de visualização de motorista</li>";
    echo "<li><strong>Abra:</strong> DevTools (F12) → aba Console</li>";
    echo "<li><strong>Cole:</strong> o JavaScript de emergência e pressione Enter</li>";
    echo "<li><strong>Vá para:</strong> aba Elements → aba Styles</li>";
    echo "<li><strong>Cole:</strong> o CSS de emergência na primeira regra</li>";
    echo "<li><strong>Verifique:</strong> se a seção aparece na sidebar com borda vermelha</li>";
    echo "<li><strong>Se funcionou:</strong> a correção foi aplicada com sucesso</li>";
    echo "</ol>";
    echo "</div>";
    
    // 6. Status final
    $css_exists = file_exists($plugin_path . 'assets/css/motoristas-position-fix.css');
    $js_exists = file_exists($plugin_path . 'assets/js/motoristas-position-fix.js');
    
    if ($css_exists && $js_exists) {
        echo "<div style='padding: 2rem; background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>⚠️ CORREÇÃO EMERGENCIAL PRONTA!</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Arquivos de correção criados, mas se ainda estiver fixado, use o CSS/JS de emergência acima!</p>";
        echo "<p style='margin: 0.5rem 0 0 0; font-size: 0.9rem; opacity: 0.9;'>Aplique direto no navegador via DevTools!</p>";
        echo "</div>";
    } else {
        echo "<div style='padding: 2rem; background: #dc3545; color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
        echo "<h2 style='margin: 0 0 1rem 0; color: white;'>🚨 ARQUIVOS NÃO ENCONTRADOS</h2>";
        echo "<p style='margin: 0; font-size: 1.1rem;'>Use o CSS e JavaScript de emergência diretamente no navegador!</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

// Executar teste
if (basename($_SERVER['SCRIPT_NAME']) === basename(__FILE__)) {
    add_action('wp_loaded', 'car_drive_testar_posicionamento_acoes');
}

// AJAX
if (is_admin() && current_user_can('manage_options')) {
    add_action('wp_ajax_car_drive_testar_posicionamento_acoes', 'car_drive_testar_posicionamento_acoes');
}
