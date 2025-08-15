/**
 * CORREÇÃO EMERGENCIAL - POSICIONAMENTO AÇÕES RÁPIDAS
 * JavaScript para forçar posicionamento normal via DOM
 * Remove qualquer posicionamento fixo/absoluto
 */

(function($) {
    'use strict';
    
    // Executar imediatamente
    $(document).ready(function() {
        fixPositioning();
        
        // Executar múltiplas vezes para garantir
        setTimeout(fixPositioning, 100);
        setTimeout(fixPositioning, 500);
        setTimeout(fixPositioning, 1000);
        setTimeout(fixPositioning, 2000);
    });
    
    // Executar quando a janela carregar
    $(window).on('load', function() {
        setTimeout(fixPositioning, 100);
    });
    
    function fixPositioning() {
        // Verificar se estamos na página de motoristas
        if (!$('.car-drive-motoristas').length) {
            return;
        }
        
        console.log('🔧 CORREÇÃO EMERGENCIAL: Removendo posicionamento fixo das ações rápidas...');
        
        // Elementos alvo
        const $actionsCard = $('.car-drive-motoristas .quick-actions-card');
        const $cardBody = $('.car-drive-motoristas .quick-actions-card .card-body');
        const $quickActions = $('.car-drive-motoristas .quick-actions');
        const $actionBtns = $('.car-drive-motoristas .action-btn, .car-drive-motoristas .quick-actions .btn');
        
        if (!$actionsCard.length) {
            console.warn('⚠️ Card de ações rápidas não encontrado');
            return;
        }
        
        // 1. RESETAR CARD PRINCIPAL
        $actionsCard.css({
            'position': 'static',
            'top': 'auto',
            'right': 'auto',
            'bottom': 'auto',
            'left': 'auto',
            'transform': 'none',
            'translate': 'none',
            'z-index': 'auto',
            'float': 'none',
            'clear': 'none',
            
            'display': 'block',
            'width': '100%',
            'margin': '0 0 1.5rem 0',
            'padding': '0',
            'background': '#fff',
            'border': '1px solid #dee2e6',
            'border-radius': '8px',
            'box-shadow': '0 2px 4px rgba(0, 0, 0, 0.1)',
            'visibility': 'visible',
            'opacity': '1'
        });
        
        // 2. RESETAR CARD BODY
        $cardBody.css({
            'position': 'static',
            'top': 'auto',
            'right': 'auto',
            'bottom': 'auto',
            'left': 'auto',
            'transform': 'none',
            'translate': 'none',
            'z-index': 'auto',
            'float': 'none',
            
            'display': 'block',
            'width': '100%',
            'margin': '0',
            'padding': '16px',
            'background': '#fff',
            'border-radius': '0 0 8px 8px'
        });
        
        // 3. RESETAR CONTAINER QUICK ACTIONS
        $quickActions.css({
            'position': 'static',
            'top': 'auto',
            'right': 'auto',
            'bottom': 'auto',
            'left': 'auto',
            'transform': 'none',
            'translate': 'none',
            'z-index': 'auto',
            'float': 'none',
            
            'display': 'flex',
            'flex-direction': 'column',
            'width': '100%',
            'margin': '0',
            'padding': '0',
            'gap': '8px',
            'align-items': 'stretch',
            'justify-content': 'flex-start'
        });
        
        // 4. RESETAR BOTÕES
        $actionBtns.css({
            'position': 'static',
            'top': 'auto',
            'right': 'auto',
            'bottom': 'auto',
            'left': 'auto',
            'transform': 'none',
            'translate': 'none',
            'z-index': 'auto',
            'float': 'none',
            
            'display': 'flex',
            'align-items': 'center',
            'justify-content': 'space-between',
            'width': '100%',
            'margin': '0',
            'padding': '12px 16px',
            'border': 'none',
            'border-radius': '6px',
            'text-decoration': 'none',
            'font-weight': '500',
            'font-size': '14px',
            'cursor': 'pointer',
            'transition': 'all 0.3s ease',
            'box-sizing': 'border-box'
        });
        
        // 5. APLICAR CORES ESPECÍFICAS
        $actionBtns.filter('.action-btn').css({
            'background': '#007cba',
            'color': '#fff'
        });
        
        $actionBtns.filter('.btn-success').css({
            'background': '#28a745',
            'color': '#fff'
        });
        
        $actionBtns.filter('.btn-info').css({
            'background': '#17a2b8',
            'color': '#fff'
        });
        
        $actionBtns.filter('.btn-secondary').css({
            'background': '#6c757d',
            'color': '#fff'
        });
        
        // 6. VERIFICAR SE ESTÁ NA POSIÇÃO CORRETA
        setTimeout(function() {
            const cardOffset = $actionsCard.offset();
            const sidebarOffset = $('.car-drive-motoristas .content-col-4').offset();
            
            if (cardOffset && sidebarOffset) {
                const isInCorrectPosition = Math.abs(cardOffset.left - sidebarOffset.left) < 50;
                
                if (!isInCorrectPosition) {
                    console.warn('⚠️ Card ainda fora de posição, aplicando correção adicional...');
                    
                    // Forçar reposicionamento mais agressivo
                    $actionsCard.css({
                        'position': 'static !important',
                        'left': 'auto !important',
                        'right': 'auto !important',
                        'top': 'auto !important',
                        'bottom': 'auto !important'
                    });
                    
                    // Mover para posição correta se necessário
                    const $sidebar = $('.car-drive-motoristas .content-col-4');
                    if ($sidebar.length && !$sidebar.find('.quick-actions-card').length) {
                        $actionsCard.prependTo($sidebar);
                    }
                }
            }
        }, 100);
        
        console.log('✅ Posicionamento corrigido:', {
            'Card encontrado': $actionsCard.length > 0,
            'Body encontrado': $cardBody.length > 0, 
            'Quick actions encontrado': $quickActions.length > 0,
            'Botões encontrados': $actionBtns.length
        });
    }
    
    // Observer para reposicionamento automático
    if (window.MutationObserver) {
        const observer = new MutationObserver(function(mutations) {
            let shouldFix = false;
            
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && 
                    (mutation.attributeName === 'style' || mutation.attributeName === 'class')) {
                    const target = $(mutation.target);
                    if (target.closest('.car-drive-motoristas .quick-actions-card').length) {
                        shouldFix = true;
                    }
                }
            });
            
            if (shouldFix) {
                setTimeout(fixPositioning, 100);
            }
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['style', 'class']
        });
    }
    
    // Reagir a mudanças de tamanho da janela
    $(window).on('resize', function() {
        setTimeout(fixPositioning, 100);
    });
    
    // Debug global para testar no console
    window.fixMotoristaActions = fixPositioning;
    
})(jQuery);
