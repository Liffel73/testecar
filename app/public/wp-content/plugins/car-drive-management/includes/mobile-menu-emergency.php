<?php
/**
 * Car Drive - CSS Inline de Emergência para Menu Mobile
 */

add_action('wp_head', function() {
    // Só aplicar em páginas do Car Drive
    if (strpos($_SERVER['REQUEST_URI'] ?? '', 'car-drive') === false) {
        return;
    }
    ?>
    <style id="car-drive-mobile-menu-emergency">
        /* FORÇA MENU MOBILE A FUNCIONAR */
        @media (max-width: 768px) {
            /* Garantir que o botão apareça */
            .car-drive-header .header-mobile-toggle {
                display: block !important;
                position: relative !important;
                z-index: 99999 !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
            
            /* Esconder menu desktop */
            .car-drive-header > .header-nav {
                display: none !important;
            }
        }
        
        /* Menu Mobile - Estado inicial */
        .header-mobile-menu {
            display: block !important;
            position: fixed !important;
            top: 70px !important;
            left: 0 !important;
            right: 0 !important;
            background: #2c3e50 !important;
            z-index: 99999 !important;
            transform: translateY(-150%) !important;
            transition: transform 0.3s ease !important;
            max-height: calc(100vh - 70px) !important;
            overflow-y: auto !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        
        /* Menu Mobile - Quando aberto */
        .header-mobile-menu.show {
            transform: translateY(0) !important;
        }
        
        /* Garantir que o conteúdo seja visível */
        .header-mobile-menu .header-nav,
        .header-mobile-menu .header-menu,
        .header-mobile-menu .header-menu li,
        .header-mobile-menu .header-menu a,
        .header-mobile-menu .header-user-mobile {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        
        /* Estilo dos itens do menu */
        .header-mobile-menu .header-menu {
            list-style: none !important;
            padding: 1rem !important;
            margin: 0 !important;
        }
        
        .header-mobile-menu .header-menu li {
            margin: 0.5rem 0 !important;
        }
        
        .header-mobile-menu .header-menu a {
            display: flex !important;
            align-items: center !important;
            padding: 0.75rem 1rem !important;
            background: rgba(255, 255, 255, 0.05) !important;
            color: white !important;
            text-decoration: none !important;
            border-radius: 8px !important;
            gap: 0.75rem !important;
        }
        
        .header-mobile-menu .header-menu a:hover {
            background: rgba(255, 255, 255, 0.1) !important;
        }
        
        /* Área do usuário */
        .header-user-mobile {
            padding: 1rem !important;
            border-top: 1px solid rgba(255, 255, 255, 0.2) !important;
        }
        
        .header-user-mobile .header-user-name {
            color: white !important;
            display: block !important;
            text-align: center !important;
            margin-bottom: 1rem !important;
        }
        
        .header-user-mobile .header-user-actions {
            display: flex !important;
            gap: 0.5rem !important;
        }
        
        .header-user-mobile .header-user-actions a {
            flex: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0.75rem !important;
            background: rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            text-decoration: none !important;
            border-radius: 8px !important;
            gap: 0.5rem !important;
        }
    </style>
    
    <script>
        // Script inline de emergência
        document.addEventListener('DOMContentLoaded', function() {
            console.log('=== MENU MOBILE EMERGENCY SCRIPT ===');
            
            const toggle = document.querySelector('.header-mobile-toggle');
            const menu = document.querySelector('.header-mobile-menu');
            
            if (toggle && menu) {
                // Remover listeners antigos
                const newToggle = toggle.cloneNode(true);
                toggle.parentNode.replaceChild(newToggle, toggle);
                
                // Adicionar novo listener
                newToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    console.log('Emergency toggle clicked');
                    
                    if (menu.classList.contains('show')) {
                        menu.classList.remove('show');
                        console.log('Menu fechado (emergency)');
                    } else {
                        menu.classList.add('show');
                        console.log('Menu aberto (emergency)');
                    }
                });
                
                console.log('Emergency script attached');
            } else {
                console.error('Toggle ou menu não encontrado');
            }
        });
    </script>
    <?php
}, 999999);