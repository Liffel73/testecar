/**
 * CORREÇÃO EMERGENCIAL - BOTÕES DENTRO DA DIV
 * Script para forçar botões a ficarem dentro do container .form-actions
 * Arquivo: motoristas-buttons-inside-div-fix.js
 */

(function($) {
    'use strict';
    
    // Executar imediatamente
    $(document).ready(function() {
        fixButtonsInsideDiv();
        
        // Também executar após um pequeno delay para garantir
        setTimeout(fixButtonsInsideDiv, 500);
        setTimeout(fixButtonsInsideDiv, 1000);
        setTimeout(fixButtonsInsideDiv, 2000);
    });
    
    // Executar quando a janela carregar completamente
    $(window).on('load', function() {
        setTimeout(fixButtonsInsideDiv, 100);
    });
    
    function fixButtonsInsideDiv() {
        // Verificar se estamos na página de motoristas
        if (!$('.car-drive-motoristas').length) {
            return;
        }
        
        console.log('🔧 Corrigindo posicionamento dos botões de ação...');
        
        const $formActions = $('.car-drive-motoristas .form-actions');
        const $buttons = $formActions.find('.btn, button, a');
        
        if (!$formActions.length) {
            console.warn('⚠️ Container .form-actions não encontrado');
            return;
        }
        
        if (!$buttons.length) {
            console.warn('⚠️ Botões não encontrados dentro de .form-actions');
            return;
        }
        
        // 1. RESETAR POSICIONAMENTO DO CONTAINER
        $formActions.css({
            'position': 'static',
            'top': 'auto',
            'right': 'auto', 
            'bottom': 'auto',
            'left': 'auto',
            'transform': 'none',
            'z-index': 'auto',
            'float': 'none',
            'clear': 'both',
            
            // Layout normal
            'display': 'block',
            'width': '100%',
            'margin': '2rem 0 0 0',
            'padding': '2rem 0 0 0',
            'border-top': '1px solid #e9ecef',
            'text-align': 'right',
            'background': 'transparent'
        });
        
        // 2. RESETAR POSICIONAMENTO DOS BOTÕES
        $buttons.css({
            'position': 'static',
            'top': 'auto',
            'right': 'auto',
            'bottom': 'auto', 
            'left': 'auto',
            'transform': 'none',
            'z-index': 'auto',
            'float': 'none',
            
            // Layout normal
            'display': 'inline-block',
            'vertical-align': 'middle',
            'margin': '0 0 0 0.5rem',
            'padding': '0.75rem 2rem',
            
            // Estilos visuais
            'border-radius': '8px',
            'font-weight': '600',
            'text-decoration': 'none',
            'cursor': 'pointer',
            'font-size': '0.95rem',
            'line-height': '1.5',
            'min-height': '44px',
            'white-space': 'nowrap',
            'text-align': 'center',
            'transition': 'all 0.3s ease'
        });
        
        // 3. APLICAR CORES ESPECÍFICAS
        $buttons.filter('.btn-primary, button[type=\"submit\"]').css({
            'background': '#007cba',
            'color': '#fff',
            'border': '2px solid #007cba'
        });
        
        $buttons.filter('.btn-secondary, a[href*=\"motoristas\"]').css({
            'background': '#6c757d',
            'color': '#fff', 
            'border': '2px solid #6c757d'
        });
        
        // 4. HOVER EFFECTS (SEM TRANSFORM QUE CAUSA POSICIONAMENTO)
        $buttons.off('mouseenter.insideDiv mouseleave.insideDiv');
        
        $buttons.filter('.btn-primary, button[type=\"submit\"]').on('mouseenter.insideDiv', function() {
            $(this).css({
                'background': '#005a87',
                'border-color': '#005a87', 
                'box-shadow': '0 4px 15px rgba(0, 124, 186, 0.3)'
            });
        }).on('mouseleave.insideDiv', function() {
            $(this).css({
                'background': '#007cba',
                'border-color': '#007cba',
                'box-shadow': 'none'
            });
        });
        
        $buttons.filter('.btn-secondary, a[href*=\"motoristas\"]').on('mouseenter.insideDiv', function() {
            $(this).css({
                'background': '#545b62',
                'border-color': '#545b62',
                'box-shadow': '0 3px 10px rgba(108, 117, 125, 0.2)'
            });
        }).on('mouseleave.insideDiv', function() {
            $(this).css({
                'background': '#6c757d',
                'border-color': '#6c757d',
                'box-shadow': 'none'
            });
        });
        
        // 5. VERIFICAR SE BOTÕES ESTÃO VISÍVEIS DENTRO DO CONTAINER
        setTimeout(function() {
            const containerOffset = $formActions.offset();
            const containerHeight = $formActions.outerHeight();
            const containerWidth = $formActions.outerWidth();
            
            $buttons.each(function() {
                const $btn = $(this);
                const btnOffset = $btn.offset();
                
                if (btnOffset) {
                    const isInsideVertically = btnOffset.top >= containerOffset.top && 
                                            btnOffset.top <= (containerOffset.top + containerHeight);
                    const isInsideHorizontally = btnOffset.left >= containerOffset.left && 
                                               btnOffset.left <= (containerOffset.left + containerWidth);
                    
                    if (!isInsideVertically || !isInsideHorizontally) {
                        console.warn('⚠️ Botão fora do container:', $btn.text());
                        
                        // Forçar reposicionamento
                        $btn.css({
                            'position': 'static',
                            'display': 'inline-block'
                        });
                    }
                }
            });
        }, 100);
        
        // 6. RESPONSIVE MOBILE
        if (window.innerWidth <= 768) {
            $formActions.css('text-align', 'center');
            $buttons.css({
                'display': 'block',
                'width': '100%',
                'max-width': '300px',
                'margin': '0.5rem auto'
            });
        }
        
        console.log('✅ Botões corrigidos dentro da div:', $buttons.length);
    }
    
    // Observer para reposicionamento automático quando DOM muda
    if (window.MutationObserver) {
        const observer = new MutationObserver(function(mutations) {
            let shouldFix = false;
            
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && 
                    (mutation.attributeName === 'style' || mutation.attributeName === 'class')) {
                    const target = $(mutation.target);
                    if (target.closest('.car-drive-motoristas .form-actions').length) {
                        shouldFix = true;
                    }
                } else if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                    for (let node of mutation.addedNodes) {
                        if (node.nodeType === 1) { // Element node
                            const $node = $(node);
                            if ($node.hasClass('form-actions') || $node.find('.form-actions').length) {
                                shouldFix = true;
                                break;
                            }
                        }
                    }
                }
            });
            
            if (shouldFix) {
                setTimeout(fixButtonsInsideDiv, 100);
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
        setTimeout(fixButtonsInsideDiv, 100);
    });
    
    // Debug: Adicionar bordas visuais temporárias
    if (window.location.search.includes('debug=buttons')) {
        $('head').append(`
            <style>
                .car-drive-motoristas .form-actions {
                    border: 3px solid #28a745 !important;
                    background: rgba(40, 167, 69, 0.1) !important;
                }
                .car-drive-motoristas .form-actions::before {
                    content: "FORM-ACTIONS CONTAINER";
                    display: block;
                    font-size: 12px;
                    color: #28a745;
                    font-weight: bold;
                    margin-bottom: 10px;
                }
                .car-drive-motoristas .form-actions .btn {
                    border: 2px dotted #007cba !important;
                }
            </style>
        `);
    }
    
})(jQuery);
