/**
 * Fix Z-Index Menu Mobile
 */

document.addEventListener('DOMContentLoaded', function() {
    // Adicionar estilos inline críticos
    const style = document.createElement('style');
    style.innerHTML = `
        /* Fix Z-Index Definitivo */
        .mobile-menu-toggle {
            z-index: 10001 !important;
            position: fixed !important;
        }
        
        .car-drive-nav {
            z-index: 10000 !important;
            box-sizing: border-box !important;
        }
        
        .mobile-backdrop,
        .mobile-backdrop-simple {
            z-index: 9999 !important;
        }
        
        /* Garantir que o botão seja sempre clicável */
        .mobile-menu-toggle {
            pointer-events: auto !important;
            isolation: isolate !important;
        }
        
        /* Ajuste visual do menu */
        .car-drive-nav h2:first-child,
        .car-drive-nav .nav-header:first-child {
            margin-top: 0 !important;
        }
    `;
    document.head.appendChild(style);
    
    // Verificar z-index após um delay
    setTimeout(function() {
        const button = document.querySelector('.mobile-menu-toggle');
        const nav = document.querySelector('.car-drive-nav');
        
        if (button && nav) {
            const buttonZ = window.getComputedStyle(button).zIndex;
            const navZ = window.getComputedStyle(nav).zIndex;
            
            console.log('Z-Index - Botão:', buttonZ, 'Menu:', navZ);
            
            // Forçar correção se necessário
            if (parseInt(navZ) >= parseInt(buttonZ)) {
                button.style.zIndex = '10001';
                nav.style.zIndex = '10000';
                console.log('✅ Z-Index corrigido!');
            }
        }
    }, 500);
});