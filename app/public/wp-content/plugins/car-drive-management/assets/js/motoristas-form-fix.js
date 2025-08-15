/**
 * SCRIPT DE CORREÇÃO DOS FORMULÁRIOS DE MOTORISTAS
 * Aplicação via JavaScript para garantir estilos corretos
 * Arquivo: motoristas-form-fix.js
 */

(function($) {
    'use strict';
    
    // Aguardar DOM carregar
    $(document).ready(function() {
        
        // Detectar se estamos em uma página de formulário de motoristas
        if (!$('.car-drive-motoristas').length) {
            return;
        }
        
        const isFormPage = window.location.pathname.includes('/create') || 
                          window.location.pathname.includes('/edit') ||
                          /\/motoristas\/\d+/.test(window.location.pathname);
        
        if (!isFormPage) {
            return;
        }
        
        console.log('🔧 Aplicando correções de CSS para formulários de motoristas...');
        
        // Aplicar correções via JavaScript
        applyFormStyles();
        
        // Reaplicar estilos após mudanças no DOM
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                    setTimeout(applyFormStyles, 100);
                }
            });
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
        
        console.log('✅ Correções aplicadas com sucesso!');
    });
    
    function applyFormStyles() {
        const $container = $('.car-drive-motoristas');
        
        if (!$container.length) return;
        
        // Content Card
        $container.find('.content-card').css({
            'background': '#fff',
            'border-radius': '12px',
            'box-shadow': '0 4px 20px rgba(0, 0, 0, 0.1)',
            'border': '1px solid rgba(0, 0, 0, 0.05)',
            'padding': '0',
            'margin': '0'
        });
        
        // Card Body
        $container.find('.card-body').css({
            'padding': '2rem'
        });
        
        // Form
        $container.find('.car-drive-form').css({
            'background': 'transparent',
            'padding': '0',
            'margin': '0',
            'border': 'none',
            'box-shadow': 'none',
            'max-width': 'none'
        });
        
        // Form Sections
        $container.find('.form-section').css({
            'margin-bottom': '2rem',
            'padding-bottom': '1.5rem',
            'border-bottom': '1px solid #e9ecef'
        });
        
        $container.find('.form-section:last-of-type').css({
            'border-bottom': 'none',
            'margin-bottom': '0'
        });
        
        // Form Section Headers
        $container.find('.form-section h3').css({
            'color': '#495057',
            'font-size': '1.2rem',
            'margin-bottom': '1rem',
            'padding-bottom': '0.5rem',
            'border-bottom': '2px solid #007cba',
            'font-weight': '600'
        });
        
        // Form Rows
        $container.find('.form-row').css({
            'display': 'flex',
            'gap': '1rem',
            'margin-bottom': '1rem',
            'flex-wrap': 'wrap'
        });
        
        // Form Groups
        $container.find('.form-group').css({
            'flex': '1',
            'min-width': '200px',
            'margin-bottom': '1rem'
        });
        
        // Labels
        $container.find('.form-group label').css({
            'display': 'block',
            'margin-bottom': '0.5rem',
            'font-weight': '600',
            'color': '#495057',
            'font-size': '0.95rem'
        });
        
        // Inputs
        $container.find('.form-group input, .form-group select, .form-group textarea').css({
            'width': '100%',
            'padding': '0.75rem 1rem',
            'border': '2px solid #e9ecef',
            'border-radius': '8px',
            'font-size': '0.95rem',
            'transition': 'all 0.3s ease',
            'background': '#fff',
            'color': '#495057',
            'box-sizing': 'border-box',
            'display': 'block',
            'font-family': 'inherit',
            'line-height': '1.5'
        });
        
        // Input Focus
        $container.find('.form-group input, .form-group select, .form-group textarea').on('focus', function() {
            $(this).css({
                'outline': 'none',
                'border-color': '#007cba',
                'box-shadow': '0 0 0 3px rgba(0, 124, 186, 0.1)'
            });
        }).on('blur', function() {
            if (!$(this).hasClass('is-invalid')) {
                $(this).css({
                    'border-color': '#e9ecef',
                    'box-shadow': 'none'
                });
            }
        });
        
        // Input Group
        $container.find('.input-group').css({
            'display': 'flex',
            'position': 'relative'
        });
        
        $container.find('.input-group input').css({
            'flex': '1',
            'border-top-right-radius': '0',
            'border-bottom-right-radius': '0'
        });
        
        $container.find('.input-group-text').css({
            'display': 'flex',
            'align-items': 'center',
            'padding': '0.75rem 1rem',
            'background': '#f8f9fa',
            'border': '2px solid #e9ecef',
            'border-left': 'none',
            'border-top-right-radius': '8px',
            'border-bottom-right-radius': '8px'
        });
        
        // Form Actions
        $container.find('.form-actions').css({
            'padding-top': '2rem',
            'border-top': '1px solid #e9ecef',
            'text-align': 'right',
            'margin-top': '2rem',
            'display': 'flex',
            'justify-content': 'flex-end',
            'align-items': 'center',
            'gap': '0.75rem',
            'flex-wrap': 'wrap',
            'min-height': '80px'
        });
        
        // Buttons - FOCO PRINCIPAL NOS BOTÕES DE AÇÃO
        $container.find('.form-actions .btn, .form-actions button, .form-actions a.btn').css({
            'margin': '0',
            'padding': '0.75rem 2rem',
            'border-radius': '8px',
            'font-weight': '600',
            'text-decoration': 'none',
            'border': '2px solid transparent',
            'cursor': 'pointer',
            'transition': 'all 0.3s ease',
            'display': 'inline-flex',
            'align-items': 'center',
            'justify-content': 'center',
            'font-size': '0.95rem',
            'line-height': '1.5',
            'min-height': '48px',
            'min-width': '120px',
            'white-space': 'nowrap',
            'text-align': 'center',
            'vertical-align': 'middle',
            'font-family': 'inherit',
            'appearance': 'none',
            '-webkit-appearance': 'none'
        });
        
        // Primary Button - ESTILO IGUAL AO DE EMPRESAS
        $container.find('.btn-primary, button[type="submit"]').css({
            'background': '#007cba',
            'background-color': '#007cba',
            'color': '#fff',
            'border-color': '#007cba',
            'border': '2px solid #007cba',
            'font-weight': '600',
            'box-shadow': '0 2px 4px rgba(0, 124, 186, 0.1)'
        }).on('mouseenter', function() {
            if (!$(this).prop('disabled')) {
                $(this).css({
                    'background': '#005a87',
                    'background-color': '#005a87',
                    'border-color': '#005a87',
                    'border': '2px solid #005a87',
                    'transform': 'translateY(-2px)',
                    'box-shadow': '0 4px 15px rgba(0, 124, 186, 0.3)',
                    'color': '#fff',
                    'text-decoration': 'none'
                });
            }
        }).on('mouseleave', function() {
            if (!$(this).prop('disabled')) {
                $(this).css({
                    'background': '#007cba',
                    'background-color': '#007cba',
                    'border-color': '#007cba',
                    'border': '2px solid #007cba',
                    'transform': 'none',
                    'box-shadow': '0 2px 4px rgba(0, 124, 186, 0.1)',
                    'color': '#fff'
                });
            }
        }).on('mousedown', function() {
            if (!$(this).prop('disabled')) {
                $(this).css({
                    'transform': 'translateY(0)',
                    'box-shadow': '0 2px 8px rgba(0, 124, 186, 0.2)'
                });
            }
        });
        
        // Secondary Button - ESTILO IGUAL AO DE EMPRESAS
        $container.find('.btn-secondary, a[href*="motoristas"]').css({
            'background': '#6c757d',
            'background-color': '#6c757d',
            'color': '#fff',
            'border-color': '#6c757d',
            'border': '2px solid #6c757d',
            'font-weight': '500',
            'box-shadow': '0 2px 4px rgba(108, 117, 125, 0.1)'
        }).on('mouseenter', function() {
            $(this).css({
                'background': '#545b62',
                'background-color': '#545b62',
                'border-color': '#545b62',
                'border': '2px solid #545b62',
                'color': '#fff',
                'text-decoration': 'none',
                'transform': 'translateY(-1px)',
                'box-shadow': '0 3px 10px rgba(108, 117, 125, 0.2)'
            });
        }).on('mouseleave', function() {
            $(this).css({
                'background': '#6c757d',
                'background-color': '#6c757d',
                'border-color': '#6c757d',
                'border': '2px solid #6c757d',
                'color': '#fff',
                'transform': 'none',
                'box-shadow': '0 2px 4px rgba(108, 117, 125, 0.1)'
            });
        }).on('mousedown', function() {
            $(this).css({
                'transform': 'translateY(0)',
                'box-shadow': '0 1px 4px rgba(108, 117, 125, 0.15)'
            });
        });
        
        // Page Header
        $container.find('.page-header').css({
            'display': 'flex',
            'justify-content': 'space-between',
            'align-items': 'center',
            'margin-bottom': '2rem',
            'padding-bottom': '1rem',
            'border-bottom': '1px solid #e9ecef',
            'flex-wrap': 'wrap',
            'gap': '1rem'
        });
        
        $container.find('.page-header h1').css({
            'color': '#1a252f',
            'font-size': '2rem',
            'font-weight': '700',
            'margin': '0'
        });
        
        $container.find('.page-actions').css({
            'display': 'flex',
            'gap': '0.5rem'
        });
        
        // Status Messages
        $container.find('.status-message').css({
            'margin': '1rem 0',
            'padding': '0.75rem 1rem',
            'border-radius': '8px',
            'display': 'flex',
            'align-items': 'center',
            'gap': '0.5rem',
            'font-weight': '500',
            'border': '1px solid transparent'
        });
        
        $container.find('.alert-success').css({
            'background': '#d4edda',
            'color': '#155724',
            'border-color': '#c3e6cb'
        });
        
        $container.find('.alert-danger').css({
            'background': '#f8d7da',
            'color': '#721c24',
            'border-color': '#f5c6cb'
        });
        
        // Responsividade
        if (window.innerWidth <= 768) {
            $container.find('.form-row').css({
                'flex-direction': 'column',
                'gap': '0'
            });
            
            $container.find('.form-group').css({
                'min-width': 'auto'
            });
            
            $container.find('.page-header').css({
                'flex-direction': 'column',
                'align-items': 'stretch',
                'text-align': 'center'
            });
            
            $container.find('.page-actions').css({
                'justify-content': 'center'
            });
            
            $container.find('.form-actions').css({
                'flex-direction': 'column',
                'align-items': 'stretch',
                'text-align': 'center',
                'gap': '1rem'
            });
            
            $container.find('.form-actions .btn, .form-actions button, .form-actions a.btn').css({
                'width': '100%',
                'max-width': '300px',
                'margin': '0 auto'
            });
            
            $container.find('.card-body').css({
                'padding': '1rem'
            });
        }
        
        console.log('🎨 Estilos do formulário aplicados via JavaScript');
    }
    
    // Aplicar estilos quando a janela for redimensionada
    $(window).on('resize', function() {
        setTimeout(applyFormStyles, 100);
    });
    
})(jQuery);
