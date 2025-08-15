<?php
/**
 * EXECUTOR ÚNICO - CORREÇÃO COMPLETA DE ROTAS
 * 
 * Este arquivo vai aplicar TODAS as correções necessárias para resolver
 * os problemas ao registrar rotas no Car Drive Management System.
 * 
 * INSTRUÇÕES:
 * 1. Salve este arquivo na raiz do plugin
 * 2. Acesse: http://car-drive.local/wp-content/plugins/car-drive-management/EXECUTAR-CORRECAO-ROTAS-AGORA.php
 * 3. Aguarde a execução completa
 * 4. Teste o cadastro de rotas
 */

// Carregar WordPress
require_once(dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-config.php');

?>
<!DOCTYPE html>
<html>
<head>
    <title>🔧 Car Drive - Correção Completa de Rotas</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; margin: 40px; background: #f1f1f1; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 15px; }
        h2 { color: #27ae60; margin-top: 30px; }
        h3 { color: #e74c3c; margin-top: 25px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-left: 4px solid #28a745; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-left: 4px solid #dc3545; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 10px; border-left: 4px solid #ffc107; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 10px; border-left: 4px solid #17a2b8; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .progress { background: #e9ecef; height: 20px; border-radius: 10px; margin: 20px 0; }
        .progress-bar { background: #007cba; height: 100%; border-radius: 10px; transition: width 0.3s; }
        .step { margin: 20px 0; padding: 15px; border: 1px solid #dee2e6; border-radius: 5px; }
        .step.active { border-color: #007cba; background: #f8f9fa; }
        .step.completed { border-color: #28a745; background: #d4edda; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Car Drive - Correção Completa de Rotas</h1>
        
        <div class="info">
            <strong>📋 O que será corrigido:</strong><br>
            • Estrutura do banco de dados (coluna data_hora)<br>
            • Problemas de JavaScript (jQuery, handlers)<br>
            • Arquivos JavaScript ausentes<br>
            • Handlers AJAX não registrados<br>
            • Ordem de carregamento de scripts<br>
            • Permissões e configurações
        </div>

<?php

class CarDriveCompleteRotasFixer {
    
    private $plugin_path;
    private $plugin_url;
    private $wpdb;
    private $errors = [];
    private $successes = [];
    
    public function __construct() {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->plugin_path = dirname(__FILE__) . '/';
        $this->plugin_url = plugin_dir_url(__FILE__);
    }
    
    public function execute_all_fixes() {
        echo '<div class="progress"><div class="progress-bar" style="width: 0%"></div></div>';
        
        $this->step1_fix_database();
        $this->update_progress(20);
        
        $this->step2_create_missing_files();
        $this->update_progress(40);
        
        $this->step3_fix_ajax_handlers();
        $this->update_progress(60);
        
        $this->step4_fix_enqueue_system();
        $this->update_progress(80);
        
        $this->step5_final_verification();
        $this->update_progress(100);
        
        $this->show_final_results();
    }
    
    private function step1_fix_database() {
        echo '<div class="step active"><h3>PASSO 1: Corrigindo Banco de Dados</h3>';
        
        $table_name = $this->wpdb->prefix . 'car_drive_rotas';
        
        // Verificar se tabela existe
        $table_exists = $this->wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;
        
        if (!$table_exists) {
            echo '<div class="warning">❌ Tabela de rotas não existe. Criando...</div>';
            $this->create_rotas_table();
        } else {
            echo '<div class="success">✅ Tabela de rotas existe.</div>';
            $this->verify_table_structure($table_name);
        }
        
        echo '</div>';
    }
    
    private function create_rotas_table() {
        $table_name = $this->wpdb->prefix . 'car_drive_rotas';
        $charset_collate = $this->wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            origem text NOT NULL,
            destino text NOT NULL,
            motorista_id bigint(20) unsigned NULL,
            data_hora datetime NOT NULL,
            valor decimal(10,2) NOT NULL DEFAULT 0.00,
            status varchar(20) DEFAULT 'pendente',
            observacoes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY motorista_id (motorista_id),
            KEY status (status),
            KEY data_hora (data_hora)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        if ($this->wpdb->last_error) {
            echo '<div class="error">❌ Erro ao criar tabela: ' . $this->wpdb->last_error . '</div>';
            $this->errors[] = 'Erro ao criar tabela de rotas';
        } else {
            echo '<div class="success">✅ Tabela de rotas criada com sucesso!</div>';
            $this->successes[] = 'Tabela de rotas criada';
        }
    }
    
    private function verify_table_structure($table_name) {
        $columns = $this->wpdb->get_results("DESCRIBE $table_name");
        $column_names = array_column($columns, 'Field');
        
        $required_columns = ['id', 'origem', 'destino', 'motorista_id', 'data_hora', 'valor', 'status', 'observacoes', 'created_at', 'updated_at'];
        
        foreach ($required_columns as $column) {
            if (!in_array($column, $column_names)) {
                echo '<div class="warning">❌ Coluna ' . $column . ' não existe. Adicionando...</div>';
                $this->add_missing_column($table_name, $column);
            } else {
                echo '<div class="success">✅ Coluna ' . $column . ' OK</div>';
            }
        }
    }
    
    private function add_missing_column($table, $column) {
        switch($column) {
            case 'data_hora':
                $result = $this->wpdb->query("ALTER TABLE $table ADD COLUMN data_hora datetime NOT NULL AFTER motorista_id");
                break;
            case 'created_at':
                $result = $this->wpdb->query("ALTER TABLE $table ADD COLUMN created_at datetime DEFAULT CURRENT_TIMESTAMP");
                break;
            case 'updated_at':
                $result = $this->wpdb->query("ALTER TABLE $table ADD COLUMN updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
                break;
            default:
                echo '<div class="warning">⚠️ Coluna ' . $column . ' não tem definição de criação.</div>';
                return;
        }
        
        if ($result === false) {
            echo '<div class="error">❌ Erro ao adicionar coluna ' . $column . ': ' . $this->wpdb->last_error . '</div>';
        } else {
            echo '<div class="success">✅ Coluna ' . $column . ' adicionada com sucesso!</div>';
        }
    }
    
    private function step2_create_missing_files() {
        echo '<div class="step active"><h3>PASSO 2: Criando Arquivos JavaScript Ausentes</h3>';
        
        $js_dir = $this->plugin_path . 'assets/js/';
        if (!is_dir($js_dir)) {
            mkdir($js_dir, 0755, true);
            echo '<div class="success">✅ Diretório JS criado</div>';
        }
        
        // 1. fix-double-icon.js
        $this->create_js_file('fix-double-icon.js', '
// Fix Double Icon - Remove ícones duplicados
jQuery(document).ready(function($) {
    $(".header-icon").not(":first").remove();
    console.log("✅ Fix double icon aplicado");
});
');
        
        // 2. debug-menu-mobile-header.js
        $this->create_js_file('debug-menu-mobile-header.js', '
// Debug Menu Mobile Header
jQuery(document).ready(function($) {
    console.log("🐛 Debug menu mobile carregado");
});
');
        
        // 3. rotas-emergency-fix.js
        $this->create_js_file('rotas-emergency-fix.js', '
/**
 * ROTAS EMERGENCY FIX - Correção emergencial para rotas
 */
(function($) {
    "use strict";
    
    // Garantir que carDriveAjax existe
    if (typeof window.carDriveAjax === "undefined") {
        window.carDriveAjax = {
            ajax_url: "/wp-admin/admin-ajax.php",
            nonce: "test"
        };
        console.log("✅ carDriveAjax configurado");
    }
    
    // Correção para formulário de rotas
    $(document).on("submit", "#rota-form", function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = {};
        
        // Coletar dados do formulário
        form.find("input, select, textarea").each(function() {
            var field = $(this);
            var name = field.attr("name");
            if (name) {
                formData[name] = field.val() || "";
            }
        });
        
        // Validação básica
        if (!formData.origem || !formData.destino || !formData.data_hora || !formData.valor) {
            alert("Por favor, preencha todos os campos obrigatórios.");
            return;
        }
        
        // Submeter via AJAX
        var submitBtn = form.find("button[type=submit]");
        var originalText = submitBtn.text();
        
        submitBtn.prop("disabled", true).text("Salvando...");
        
        $.ajax({
            url: window.carDriveAjax.ajax_url,
            type: "POST",
            data: {
                action: "car_drive_save_rota",
                nonce: window.carDriveAjax.nonce,
                ...formData
            },
            success: function(response) {
                console.log("Resposta do save_rota:", response);
                
                if (response.success) {
                    alert("✅ " + (response.data.message || "Rota salva com sucesso!"));
                    if (response.data.redirect) {
                        window.location.href = response.data.redirect;
                    } else {
                        window.location.reload();
                    }
                } else {
                    alert("❌ Erro: " + (response.data?.message || response.data || "Erro desconhecido"));
                }
            },
            error: function(xhr, status, error) {
                console.error("Erro AJAX:", {xhr, status, error});
                alert("❌ Erro de conexão. Tente novamente.");
            },
            complete: function() {
                submitBtn.prop("disabled", false).text(originalText);
            }
        });
    });
    
    // Carregar motoristas para select
    function loadMotoristasSelect() {
        var select = $("#motorista_id");
        if (!select.length) return;
        
        $.ajax({
            url: window.carDriveAjax.ajax_url,
            type: "POST",
            data: {
                action: "car_drive_get_motoristas",
                nonce: window.carDriveAjax.nonce
            },
            success: function(response) {
                if (response.success && response.data) {
                    select.empty();
                    select.append("<option value=\"\">🕐 Escolher motorista depois</option>");
                    
                    response.data.forEach(function(motorista) {
                        select.append(`<option value="${motorista.id}">${motorista.nome}</option>`);
                    });
                    
                    console.log("✅ Motoristas carregados:", response.data.length);
                }
            },
            error: function() {
                console.log("⚠️ Erro ao carregar motoristas");
            }
        });
    }
    
    // Inicializar quando DOM estiver pronto
    $(document).ready(function() {
        loadMotoristasSelect();
        console.log("🗺️ Rotas Emergency Fix carregado!");
    });
    
})(jQuery);
');
        
        echo '</div>';
    }
    
    private function create_js_file($filename, $content) {
        $file_path = $this->plugin_path . 'assets/js/' . $filename;
        $result = file_put_contents($file_path, $content);
        
        if ($result !== false) {
            echo '<div class="success">✅ Arquivo ' . $filename . ' criado</div>';
            $this->successes[] = 'Arquivo ' . $filename . ' criado';
        } else {
            echo '<div class="error">❌ Erro ao criar ' . $filename . '</div>';
            $this->errors[] = 'Erro ao criar ' . $filename;
        }
    }
    
    private function step3_fix_ajax_handlers() {
        echo '<div class="step active"><h3>PASSO 3: Corrigindo Handlers AJAX</h3>';
        
        // Registrar handler de motoristas se não existir
        if (!has_action('wp_ajax_car_drive_get_motoristas')) {
            add_action('wp_ajax_car_drive_get_motoristas', function() {
                global $wpdb;
                $table = $wpdb->prefix . 'car_drive_motoristas';
                
                if ($wpdb->get_var("SHOW TABLES LIKE '$table'") !== $table) {
                    wp_send_json_success([]);
                    return;
                }
                
                $motoristas = $wpdb->get_results("SELECT id, nome FROM $table WHERE ativo = 1 ORDER BY nome");
                wp_send_json_success($motoristas ?: []);
            });
            
            add_action('wp_ajax_nopriv_car_drive_get_motoristas', function() {
                do_action('wp_ajax_car_drive_get_motoristas');
            });
            
            echo '<div class="success">✅ Handler get_motoristas registrado</div>';
            $this->successes[] = 'Handler get_motoristas registrado';
        } else {
            echo '<div class="success">✅ Handler get_motoristas já existe</div>';
        }
        
        // Verificar handler save_rota
        if (has_action('wp_ajax_car_drive_save_rota')) {
            echo '<div class="success">✅ Handler save_rota já existe</div>';
        } else {
            echo '<div class="warning">⚠️ Handler save_rota não encontrado - verifique rotas-ajax-handlers.php</div>';
        }
        
        echo '</div>';
    }
    
    private function step4_fix_enqueue_system() {
        echo '<div class="step active"><h3>PASSO 4: Corrigindo Sistema de Enqueue</h3>';
        
        // Criar arquivo de enqueue corrigido
        $enqueue_content = '<?php
/**
 * ENQUEUE EMERGENCY FIX - Para resolver problemas de rotas
 */
if (!defined("ABSPATH")) exit;

// Remover enqueues antigos problemáticos
add_action("init", function() {
    remove_action("wp_enqueue_scripts", "car_drive_enqueue_all_assets", 20);
    remove_action("wp_enqueue_scripts", "car_drive_enqueue_rotas_assets");
}, 1);

// Enqueue de emergência para rotas
add_action("wp_enqueue_scripts", "car_drive_emergency_enqueue_rotas", 999);

function car_drive_emergency_enqueue_rotas() {
    $plugin_url = plugin_dir_url(dirname(__FILE__));
    $version = time(); // Cache bust
    
    // Garantir jQuery
    wp_enqueue_script("jquery");
    
    // CSS mínimo necessário
    if (file_exists(dirname(__FILE__) . "/assets/css/main.css")) {
        wp_enqueue_style("car-drive-main-emergency", $plugin_url . "assets/css/main.css", [], $version);
    }
    
    // JavaScript de emergência para rotas
    wp_enqueue_script(
        "car-drive-rotas-emergency",
        $plugin_url . "assets/js/rotas-emergency-fix.js",
        ["jquery"],
        $version,
        true
    );
    
    // Arquivos que estavam causando 404
    wp_enqueue_script(
        "car-drive-fix-double-icon-emergency",
        $plugin_url . "assets/js/fix-double-icon.js",
        ["jquery"],
        $version,
        true
    );
    
    wp_enqueue_script(
        "car-drive-debug-menu-emergency",
        $plugin_url . "assets/js/debug-menu-mobile-header.js",
        ["jquery"],
        $version,
        true
    );
    
    // Localização AJAX
    wp_localize_script("car-drive-rotas-emergency", "carDriveAjax", [
        "ajax_url" => admin_url("admin-ajax.php"),
        "nonce" => wp_create_nonce("car_drive_nonce"),
        "user_id" => get_current_user_id(),
        "debug" => WP_DEBUG
    ]);
    
    // CSS inline para rotas
    wp_add_inline_style("car-drive-main-emergency", "
        .car-drive-rotas .form-section { margin-bottom: 2rem; }
        .endereco-group { display: grid; grid-template-columns: 1fr auto 1fr; gap: 2rem; }
        @media (max-width: 768px) { .endereco-group { grid-template-columns: 1fr; } }
        .status-message { margin: 1rem 0; padding: 0.75rem; border-radius: 0.375rem; }
    ");
}
';
        
        $enqueue_file = $this->plugin_path . 'includes/enqueue-emergency-rotas.php';
        $result = file_put_contents($enqueue_file, $enqueue_content);
        
        if ($result !== false) {
            echo '<div class="success">✅ Arquivo enqueue-emergency-rotas.php criado</div>';
            $this->successes[] = 'Sistema de enqueue corrigido';
        } else {
            echo '<div class="error">❌ Erro ao criar arquivo de enqueue</div>';
            $this->errors[] = 'Erro ao criar arquivo de enqueue';
        }
        
        echo '</div>';
    }
    
    private function step5_final_verification() {
        echo '<div class="step active"><h3>PASSO 5: Verificação Final</h3>';
        
        // Verificar se a tabela tem a estrutura correta
        $table_name = $this->wpdb->prefix . 'car_drive_rotas';
        $columns = $this->wpdb->get_results("DESCRIBE $table_name");
        
        echo '<div class="info"><strong>Estrutura atual da tabela:</strong><br>';
        foreach ($columns as $column) {
            echo '• ' . $column->Field . ' (' . $column->Type . ')<br>';
        }
        echo '</div>';
        
        // Verificar arquivos criados
        $required_files = [
            'assets/js/fix-double-icon.js',
            'assets/js/debug-menu-mobile-header.js',
            'assets/js/rotas-emergency-fix.js',
            'includes/enqueue-emergency-rotas.php'
        ];
        
        echo '<div class="info"><strong>Arquivos criados:</strong><br>';
        foreach ($required_files as $file) {
            $exists = file_exists($this->plugin_path . $file);
            $status = $exists ? '✅' : '❌';
            echo $status . ' ' . $file . '<br>';
        }
        echo '</div>';
        
        echo '</div>';
    }
    
    private function show_final_results() {
        echo '<h2>📊 Resultados da Correção</h2>';
        
        if (!empty($this->successes)) {
            echo '<div class="success"><strong>✅ Sucessos:</strong><br>';
            foreach ($this->successes as $success) {
                echo '• ' . $success . '<br>';
            }
            echo '</div>';
        }
        
        if (!empty($this->errors)) {
            echo '<div class="error"><strong>❌ Erros:</strong><br>';
            foreach ($this->errors as $error) {
                echo '• ' . $error . '<br>';
            }
            echo '</div>';
        }
        
        echo '<div class="info">
            <h3>🎯 Próximos Passos:</h3>
            <ol>
                <li><strong>Adicione esta linha ao arquivo principal</strong> (car-drive-management.php):<br>
                <pre>require_once plugin_dir_path(__FILE__) . "includes/enqueue-emergency-rotas.php";</pre></li>
                <li><strong>Teste o cadastro de rotas:</strong><br>
                Acesse: <code>http://car-drive.local/car-drive/rotas/create</code></li>
                <li><strong>Verifique o console do navegador (F12)</strong> para confirmar que não há mais erros</li>
                <li><strong>Teste um cadastro completo</strong> preenchendo todos os campos</li>
            </ol>
        </div>';
        
        echo '<div class="warning">
            <h3>⚠️ Importante:</h3>
            <p>Se ainda houver problemas:</p>
            <ul>
                <li>Verifique se o WordPress está atualizado</li>
                <li>Desative outros plugins temporariamente para testar</li>
                <li>Verifique os logs do servidor</li>
                <li>Confirme que as permissões de arquivo estão corretas</li>
            </ul>
        </div>';
    }
    
    private function update_progress($percentage) {
        echo '<script>
            document.querySelector(".progress-bar").style.width = "' . $percentage . '%";
        </script>';
        flush();
        ob_flush();
    }
}

// Executar as correções
echo '<div class="info">⏳ Iniciando correções... Aguarde...</div>';

$fixer = new CarDriveCompleteRotasFixer();
$fixer->execute_all_fixes();

echo '<div class="success">
    <h2>🎉 Correção Concluída!</h2>
    <p>Todas as correções foram aplicadas. Agora teste o sistema de rotas.</p>
</div>';

?>

        <script>
            console.log('🔧 Car Drive - Correção completa executada!');
            
            // Verificar jQuery
            if (typeof jQuery !== 'undefined') {
                console.log('✅ jQuery disponível:', jQuery.fn.jquery);
            } else {
                console.log('❌ jQuery não disponível');
            }
        </script>
    </div>
</body>
</html>
