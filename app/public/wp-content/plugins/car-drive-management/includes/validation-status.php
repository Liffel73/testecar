<?php
/**
 * Status de Validações - Car Drive
 */

// Adicionar shortcode para mostrar status
add_shortcode('car_drive_validation_status', function() {
    ob_start();
    
    $dev_mode = get_option('car_drive_development_mode', false);
    $validations_disabled = get_option('car_drive_disable_validations', false);
    
    ?>
    <div style="background: #f8f9fa; border: 2px solid #007cba; padding: 20px; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin-top: 0;">🛠️ Status do Sistema - Car Drive</h3>
        
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #dee2e6;"><strong>Modo Desenvolvimento:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                    <?php echo $dev_mode ? '<span style="color: green;">✅ Ativo</span>' : '<span style="color: red;">❌ Inativo</span>'; ?>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #dee2e6;"><strong>Validações:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                    <?php echo $validations_disabled ? '<span style="color: orange;">⚠️ Desabilitadas</span>' : '<span style="color: green;">✅ Ativas</span>'; ?>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #dee2e6;"><strong>Campos Obrigatórios:</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                    <span style="color: orange;">⚠️ Removidos</span>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px;"><strong>Duplicação Permitida:</strong></td>
                <td style="padding: 8px;">
                    <span style="color: green;">✅ Sim (CPF, CNPJ, CNH)</span>
                </td>
            </tr>
        </table>
        
        <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border: 1px solid #ffeeba; border-radius: 4px;">
            <strong>⚠️ Atenção:</strong> O sistema está configurado para desenvolvimento. Você pode:
            <ul style="margin: 10px 0;">
                <li>Salvar formulários com campos vazios</li>
                <li>Usar qualquer valor para CPF/CNPJ</li>
                <li>Duplicar registros</li>
                <li>Ignorar validações</li>
            </ul>
        </div>
        
        <?php if (current_user_can('manage_options')): ?>
        <div style="margin-top: 20px;">
            <a href="<?php echo plugin_dir_url(dirname(__FILE__)) . 'quick-fix-validations.php'; ?>" 
               class="button button-primary" 
               target="_blank">
                🔧 Reaplicar Correções
            </a>
        </div>
        <?php endif; ?>
    </div>
    <?php
    
    return ob_get_clean();
});

// Status do dashboard removido - sistema pessoal sem necessidade de mostrar modo desenvolvimento
// add_action('car_drive_dashboard_before_content', function() {
//     echo do_shortcode('[car_drive_validation_status]');
// });

// Mensagem de modo desenvolvimento removida - sistema pessoal sem validações, exceto duplicidade

// Adicionar validação apenas para duplicidade
add_action('wp_footer', function() {
    if (strpos($_SERVER['REQUEST_URI'], '/car-drive/') !== false) {
        ?>
        <script>
        jQuery(document).ready(function($) {
            // Remover asteriscos de campos obrigatórios (campos opcionais)
            $('label').each(function() {
                var text = $(this).text();
                $(this).text(text.replace(' *', ''));
            });
            
            // Validação apenas para duplicidade de empresas
            $('#empresa-form').on('submit', function(e) {
                var form = $(this);
                var razao_social = form.find('#razao_social').val().trim();
                var cnpj = form.find('#cnpj').val().replace(/\D/g, '');
                var empresa_id = form.find('input[name="id"]').val();
                
                // Verificar duplicidade apenas se houver dados para verificar
                if (razao_social || cnpj) {
                    // Esta validação será implementada no backend
                    // Por enquanto permitimos o envio
                }
            });
        });
        </script>
        <?php
    }
});
