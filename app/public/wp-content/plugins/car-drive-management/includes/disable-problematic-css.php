<?php
/**
 * Car Drive - Desativa CSS problemático temporariamente
 */

// Remove o CSS color-fixes que pode estar causando botões azuis
add_action('wp_enqueue_scripts', function() {
    wp_dequeue_style('car-drive-color-fixes');
    wp_deregister_style('car-drive-color-fixes');
}, 100);

// Adiciona apenas as correções necessárias via inline
add_action('wp_head', function() {
    if (strpos($_SERVER['REQUEST_URI'] ?? '', 'car-drive') === false) {
        return;
    }
    ?>
    <style id="car-drive-fix-colors-selective">
        /* Cores do texto - mantém apenas o essencial */
        .info-item label { color: #495057 !important; }
        .info-item span { color: #212529 !important; }
        .text-muted { color: #6c757d !important; }
        
        /* Status INATIVO */
        .status-inativo { color: #dc3545 !important; font-weight: 600 !important; }
        
        /* Botão Ver no Mapa - APENAS este */
        .address-actions a[href*="google.com/maps"] {
            background-color: #17a2b8 !important;
            color: white !important;
            padding: 10px 20px !important;
            margin-top: 20px !important;
            display: inline-block !important;
        }
    </style>
    <?php
}, 99999);