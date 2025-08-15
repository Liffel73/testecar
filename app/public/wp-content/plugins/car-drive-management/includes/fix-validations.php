<?php
/**
 * Car Drive Management - Correção de Validações
 * Remove todas as validações e obrigatoriedades dos campos
 */

// Hook para remover validações do lado do servidor
add_filter('car_drive_validate_empresa_data', '__return_true', 999);
add_filter('car_drive_validate_motorista_data', '__return_true', 999);
add_filter('car_drive_skip_validation', '__return_true', 999);

// Hook para permitir campos vazios
add_filter('car_drive_required_fields', function($fields) {
    return array(); // Retorna array vazio - nenhum campo obrigatório
}, 999);

// Hook para desabilitar validação de CPF/CNPJ
add_filter('car_drive_validate_cpf', '__return_true', 999);
add_filter('car_drive_validate_cnpj', '__return_true', 999);

// Hook para permitir duplicatas
add_filter('car_drive_allow_duplicate_cpf', '__return_true', 999);
add_filter('car_drive_allow_duplicate_cnpj', '__return_true', 999);
add_filter('car_drive_allow_duplicate_cnh', '__return_true', 999);

// Adicionar script inline para corrigir erros de JavaScript
add_action('wp_footer', function() {
    ?>
    <script>
    // Correção para erros de JavaScript
    jQuery(document).ready(function($) {
        // Garantir que window.CarDrive existe
        if (typeof window.CarDrive === 'undefined') {
            window.CarDrive = {};
        }
        
        // Adicionar funções de upload e availability se não existirem
        if (!window.CarDrive.upload) {
            window.CarDrive.upload = {
                init: function() {
                    console.log('Upload handler não carregado completamente');
                }
            };
        }
        
        if (!window.CarDrive.driverAvailability) {
            window.CarDrive.driverAvailability = {
                init: function() {
                    console.log('Driver availability handler não carregado completamente');
                }
            };
        }
        
        // Override da função serializeObject se não existir
        if (window.CarDrive.forms && !window.CarDrive.forms.serializeObject) {
            window.CarDrive.forms.serializeObject = function(form) {
                var o = {};
                var a = form.serializeArray();
                
                $.each(a, function() {
                    // Garantir que o valor não seja undefined
                    var value = this.value || '';
                    
                    if (o[this.name]) {
                        if (!o[this.name].push) {
                            o[this.name] = [o[this.name]];
                        }
                        o[this.name].push(value);
                    } else {
                        o[this.name] = value;
                    }
                });
                
                return o;
            };
        }
        
        // Remover validações inline de CPF/CNPJ
        $('input[data-mask="cpf"], input[data-mask="cnpj"]').off('blur');
        
        // Remover classes de validação
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        console.log('✅ Correções de validação aplicadas');
    });
    </script>
    <?php
}, 999);

// Hook para modificar as queries do banco para ignorar campos únicos
add_filter('query', function($query) {
    // Remover UNIQUE constraints das queries
    if (strpos($query, 'UNIQUE KEY') !== false) {
        $query = str_replace('UNIQUE KEY', 'KEY', $query);
    }
    return $query;
});

// Adicionar mensagem no admin
add_action('admin_notices', function() {
    if (current_user_can('manage_options')) {
        ?>
        <div class="notice notice-info">
            <p><strong>Car Drive:</strong> Modo de desenvolvimento ativado - Todas as validações foram desabilitadas para permitir testes rápidos.</p>
        </div>
        <?php
    }
});

// Log para debug
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Validações desabilitadas via fix-validations.php');
}
