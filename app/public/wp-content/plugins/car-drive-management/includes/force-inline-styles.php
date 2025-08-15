<?php
/**
 * Car Drive - Força CSS Inline para Botões
 * Solução nuclear para botões azuis persistentes
 */

if (!defined('ABSPATH')) {
    exit;
}

// Adiciona CSS inline com máxima prioridade
function car_drive_force_button_styles_inline() {
    // Verifica se estamos em uma página do Car Drive
    if (!is_car_drive_page()) {
        return;
    }
    ?>
    <style id="car-drive-force-button-colors-inline">
        /* FORÇA BRUTA - Correção definitiva dos botões */
        
        /* Remove QUALQUER background azul genérico */
        .car-drive-empresas .btn:not(.address-actions .btn),
        .car-drive-empresas a.btn:not(.address-actions a),
        .car-drive-empresas .table .btn,
        .car-drive-empresas .table a.btn,
        body.car-drive-page .btn:not(.address-actions .btn),
        body.car-drive-page .table .btn {
            background-image: none !important;
            filter: none !important;
        }
        
        /* BOTÃO VISUALIZAR - Azul Turquesa */
        .btn-info,
        a.btn-info,
        .btn.btn-info,
        a.btn.btn-info,
        .table .btn-info,
        .table a.btn-info,
        body .table .btn-info,
        body .table a.btn-info,
        .car-drive-empresas .table .btn-info,
        .car-drive-empresas .table a.btn-info {
            background-color: #17a2b8 !important;
            border: 1px solid #17a2b8 !important;
            color: #ffffff !important;
        }
        
        .btn-info:hover,
        a.btn-info:hover,
        .table .btn-info:hover,
        .table a.btn-info:hover {
            background-color: #138496 !important;
            border-color: #117a8b !important;
            color: #ffffff !important;
        }
        
        /* BOTÃO EDITAR - Amarelo */
        .btn-warning,
        a.btn-warning,
        .btn.btn-warning,
        a.btn.btn-warning,
        .table .btn-warning,
        .table a.btn-warning,
        body .table .btn-warning,
        body .table a.btn-warning,
        .car-drive-empresas .table .btn-warning,
        .car-drive-empresas .table a.btn-warning {
            background-color: #ffc107 !important;
            border: 1px solid #ffc107 !important;
            color: #212529 !important;
        }
        
        .btn-warning:hover,
        a.btn-warning:hover,
        .table .btn-warning:hover,
        .table a.btn-warning:hover {
            background-color: #e0a800 !important;
            border-color: #d39e00 !important;
            color: #212529 !important;
        }
        
        /* BOTÃO EXCLUIR - Vermelho */
        .btn-danger,
        a.btn-danger,
        .btn.btn-danger,
        a.btn.btn-danger,
        .table .btn-danger,
        .table a.btn-danger,
        body .table .btn-danger,
        body .table a.btn-danger,
        .car-drive-empresas .table .btn-danger,
        .car-drive-empresas .table a.btn-danger {
            background-color: #dc3545 !important;
            border: 1px solid #dc3545 !important;
            color: #ffffff !important;
        }
        
        .btn-danger:hover,
        a.btn-danger:hover,
        .table .btn-danger:hover,
        .table a.btn-danger:hover {
            background-color: #c82333 !important;
            border-color: #bd2130 !important;
            color: #ffffff !important;
        }
        
        /* Garante que os ícones tenham as cores corretas */
        .btn-info i,
        .btn-info svg,
        .btn-danger i,
        .btn-danger svg {
            color: #ffffff !important;
            fill: #ffffff !important;
        }
        
        .btn-warning i,
        .btn-warning svg {
            color: #212529 !important;
            fill: #212529 !important;
        }
        
        /* Remove qualquer CSS que possa estar forçando azul em todos os botões */
        .table a[href]:not(.address-actions a) {
            color: inherit !important;
        }
        
        /* Botão Ver no Mapa - mantém azul apenas este */
        .address-actions a,
        .address-actions .btn,
        a[href*="google.com/maps"].btn {
            background-color: #17a2b8 !important;
            border-color: #17a2b8 !important;
            color: #ffffff !important;
            margin-top: 20px !important;
            padding: 10px 20px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }
    </style>
    <?php
}

// TEMPORARIAMENTE DESATIVADO - pode estar interferindo com botões
// add_action('wp_head', 'car_drive_force_button_styles_inline', 999999);

// Função auxiliar para verificar se é página do Car Drive
function is_car_drive_page() {
    // Verifica se a URL contém 'car-drive'
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($request_uri, 'car-drive') !== false) {
        return true;
    }
    
    // Verifica body class
    if (function_exists('get_body_class')) {
        $body_classes = get_body_class();
        foreach ($body_classes as $class) {
            if (strpos($class, 'car-drive') !== false) {
                return true;
            }
        }
    }
    
    return false;
}