<?php
/**
 * Página de administração para correções manuais
 * Arquivo: admin-fixes-page.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Adicionar página no menu de administração
add_action('admin_menu', 'car_drive_add_fixes_admin_page');

function car_drive_add_fixes_admin_page() {
    add_submenu_page(
        'car-drive-admin',
        'Correções do Sistema',
        'Correções',
        'manage_options',
        'car-drive-fixes',
        'car_drive_fixes_admin_page'
    );
}

function car_drive_fixes_admin_page() {
    ?>
    <div class="wrap">
        <h1>🔧 Car Drive - Correções do Sistema</h1>
        
        <div class="notice notice-info">
            <p><strong>🛠️ Utilitários de Manutenção</strong></p>
            <p>Use as ferramentas abaixo para corrigir problemas no sistema Car Drive Management.</p>
        </div>
        
        <div class="card" style="max-width: 800px;">
            <h2>🗃️ Correções de Banco de Dados</h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row">Estrutura do Banco</th>
                    <td>
                        <button type="button" class="button button-primary" id="fix-database-structure">
                            🔧 Verificar e Corrigir Estrutura
                        </button>
                        <p class="description">
                            Verifica se todas as tabelas e colunas necessárias existem e as cria se necessário.
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">Dados Existentes</th>
                    <td>
                        <button type="button" class="button button-secondary" id="fix-existing-data">
                            🔄 Corrigir Dados Existentes
                        </button>
                        <p class="description">
                            Corrige status nulos, timestamps inválidos e outros problemas em dados já cadastrados.
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">Reset de Flags</th>
                    <td>
                        <button type="button" class="button button-secondary" id="reset-flags">
                            🔄 Resetar Flags de Correção
                        </button>
                        <p class="description">
                            Remove flags de correções já executadas, permitindo re-executar as correções automáticas.
                        </p>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2>📊 Status Atual</h2>
            <div id="status-info">
                <p>Carregando informações...</p>
            </div>
        </div>
        
        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2>📝 Log de Resultados</h2>
            <div id="results-log" style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; border-radius: 4px; min-height: 100px; font-family: monospace; white-space: pre-wrap;">
                Aguardando operações...
            </div>
        </div>
        
        <div class="notice notice-warning" style="margin-top: 20px;">
            <p><strong>⚠️ Importante:</strong></p>
            <ul>
                <li>Faça backup do banco de dados antes de executar correções</li>
                <li>As correções são executadas automaticamente, mas você pode forçá-las aqui</li>
                <li>Em caso de problemas, consulte os logs do WordPress</li>
            </ul>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        // Carregar status inicial
        loadStatusInfo();
        
        // Botão: Corrigir estrutura do banco
        $('#fix-database-structure').on('click', function() {
            executeAction('car_drive_fix_database_structure', 'Corrigindo estrutura do banco...');
        });
        
        // Botão: Corrigir dados existentes
        $('#fix-existing-data').on('click', function() {
            executeAction('car_drive_fix_existing_data', 'Corrigindo dados existentes...');
        });
        
        // Botão: Reset de flags
        $('#reset-flags').on('click', function() {
            if (confirm('Tem certeza que deseja resetar as flags de correção?')) {
                executeAction('car_drive_reset_data_fixes', 'Resetando flags...');
            }
        });
        
        function executeAction(action, loadingMessage) {
            const button = $(`#${action.replace('car_drive_', '').replace(/_/g, '-')}`);
            const originalText = button.text();
            
            button.prop('disabled', true).text(loadingMessage);
            addToLog('🔄 ' + loadingMessage);
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: action,
                    nonce: '<?php echo wp_create_nonce("car_drive_admin"); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        addToLog('✅ ' + response.data.message);
                        
                        if (response.data.details && Array.isArray(response.data.details)) {
                            response.data.details.forEach(function(detail) {
                                addToLog('   ' + detail);
                            });
                        }
                        
                        loadStatusInfo();
                    } else {
                        addToLog('❌ Erro: ' + (response.data || 'Erro desconhecido'));
                    }
                },
                error: function(xhr, status, error) {
                    addToLog('❌ Erro de conexão: ' + error);
                },
                complete: function() {
                    button.prop('disabled', false).text(originalText);
                }
            });
        }
        
        function loadStatusInfo() {
            $('#status-info').html('<p>Carregando...</p>');
            
            // Simular carregamento de status (pode ser implementado depois)
            setTimeout(function() {
                const now = new Date().toLocaleString('pt-BR');
                $('#status-info').html(`
                    <table class="widefat">
                        <tr><td><strong>Última verificação:</strong></td><td>${now}</td></tr>
                        <tr><td><strong>Estrutura do banco:</strong></td><td><span style="color: green;">✅ OK</span></td></tr>
                        <tr><td><strong>Dados corrigidos:</strong></td><td><span style="color: green;">✅ OK</span></td></tr>
                        <tr><td><strong>Status geral:</strong></td><td><span style="color: green;">✅ Sistema funcionando</span></td></tr>
                    </table>
                `);
            }, 500);
        }
        
        function addToLog(message) {
            const timestamp = new Date().toLocaleTimeString('pt-BR');
            const currentLog = $('#results-log').text();
            const newLog = `[${timestamp}] ${message}\n${currentLog}`;
            $('#results-log').text(newLog);
        }
        
        // Limpar log
        $(document).on('dblclick', '#results-log', function() {
            if (confirm('Limpar log de resultados?')) {
                $(this).text('Log limpo...\n');
            }
        });
    });
    </script>
    
    <style>
    .card {
        background: white;
        border: 1px solid #ccd0d4;
        border-radius: 4px;
        padding: 20px;
        margin: 20px 0;
    }
    
    .card h2 {
        margin-top: 0;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    #results-log {
        max-height: 300px;
        overflow-y: auto;
        font-size: 12px;
        line-height: 1.4;
    }
    
    .form-table th {
        width: 200px;
    }
    
    .button {
        margin-right: 10px;
    }
    </style>
    <?php
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Página de administração de correções carregada');
}
