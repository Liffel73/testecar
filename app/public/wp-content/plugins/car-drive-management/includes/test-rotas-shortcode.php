<?php
/**
 * Shortcode para teste do sistema de rotas
 * Adicione [car_drive_test] em qualquer página para testar
 */

// Registrar shortcode
add_shortcode('car_drive_test', 'car_drive_test_shortcode');

function car_drive_test_shortcode($atts) {
    // Verificar permissões
    if (!current_user_can('manage_options')) {
        return '<p style="color: red;">⚠️ Você precisa estar logado como administrador para ver este teste.</p>';
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    ob_start();
    ?>
    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: 20px 0;">
        <h2 style="color: #333; border-bottom: 3px solid #007cba; padding-bottom: 10px;">
            🔧 Teste do Sistema de Rotas - Car Drive
        </h2>
        
        <!-- Status Geral -->
        <div style="background: #f9f9f9; padding: 20px; margin: 20px 0; border-radius: 4px; border-left: 4px solid #007cba;">
            <h3>📊 Status Geral</h3>
            <?php
            if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
                $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
                $pendentes = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pendente'");
                $concluidas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida'");
                $canceladas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada'");
                
                echo "<p><strong>Total de Rotas:</strong> $total</p>";
                echo "<div style='display: flex; gap: 20px; margin: 10px 0;'>";
                echo "<div style='flex: 1; text-align: center; background: #ffc107; color: white; padding: 10px; border-radius: 4px;'>";
                echo "<strong style='font-size: 24px;'>$pendentes</strong><br>Pendentes";
                echo "</div>";
                echo "<div style='flex: 1; text-align: center; background: #28a745; color: white; padding: 10px; border-radius: 4px;'>";
                echo "<strong style='font-size: 24px;'>$concluidas</strong><br>Concluídas";
                echo "</div>";
                echo "<div style='flex: 1; text-align: center; background: #dc3545; color: white; padding: 10px; border-radius: 4px;'>";
                echo "<strong style='font-size: 24px;'>$canceladas</strong><br>Canceladas";
                echo "</div>";
                echo "</div>";
            } else {
                echo "<p style='color: red;'>❌ Tabela de rotas não encontrada</p>";
            }
            ?>
        </div>
        
        <!-- Verificação de Duplicatas -->
        <div style="background: #f9f9f9; padding: 20px; margin: 20px 0; border-radius: 4px; border-left: 4px solid #28a745;">
            <h3>🔍 Verificação de Duplicatas</h3>
            <?php
            $duplicates = $wpdb->get_var("
                SELECT COUNT(*) FROM (
                    SELECT 1 FROM $table_name 
                    GROUP BY origem, destino, data_hora, valor 
                    HAVING COUNT(*) > 1
                ) as d
            ");
            
            if ($duplicates > 0) {
                echo "<p style='color: #dc3545;'>⚠️ <strong>$duplicates</strong> grupos de rotas duplicadas encontrados</p>";
                echo "<p><a href='" . plugin_dir_url(dirname(__FILE__)) . "aplicar-correcao-rotas-duplicacao.php' target='_blank' style='display: inline-block; padding: 8px 16px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px;'>🧹 Limpar Duplicatas</a></p>";
            } else {
                echo "<p style='color: #28a745;'>✅ <strong>Nenhuma duplicata encontrada!</strong></p>";
            }
            ?>
        </div>
        
        <!-- Status da Correção -->
        <div style="background: #f9f9f9; padding: 20px; margin: 20px 0; border-radius: 4px; border-left: 4px solid #667eea;">
            <h3>⚙️ Status da Correção</h3>
            <?php
            $fix_file = plugin_dir_path(dirname(__FILE__)) . 'includes/fix-rotas-duplicacao-definitivo.php';
            $main_file = plugin_dir_path(dirname(__FILE__)) . 'car-drive-management.php';
            
            if (file_exists($fix_file)) {
                echo "<p style='color: #28a745;'>✅ Arquivo de correção existe</p>";
                
                if (file_exists($main_file)) {
                    $content = file_get_contents($main_file);
                    if (strpos($content, 'fix-rotas-duplicacao-definitivo.php') !== false) {
                        echo "<p style='color: #28a745;'>✅ Correção está ativa no plugin</p>";
                    } else {
                        echo "<p style='color: #ffc107;'>⚠️ Correção precisa ser ativada</p>";
                    }
                }
                
                if (function_exists('car_drive_save_rota_definitivo')) {
                    echo "<p style='color: #28a745;'>✅ Função de correção carregada</p>";
                }
            } else {
                echo "<p style='color: #dc3545;'>❌ Arquivo de correção não encontrado</p>";
            }
            ?>
        </div>
        
        <!-- Teste Rápido -->
        <div style="background: #f9f9f9; padding: 20px; margin: 20px 0; border-radius: 4px; border-left: 4px solid #17a2b8;">
            <h3>🧪 Teste Rápido de Toggle</h3>
            <?php
            $test_rota = $wpdb->get_row("SELECT * FROM $table_name WHERE status = 'pendente' LIMIT 1");
            if ($test_rota) {
                echo "<p><strong>Rota de Teste:</strong> #$test_rota->id</p>";
                echo "<p><strong>Status Atual:</strong> <span style='color: #ffc107;'>$test_rota->status</span></p>";
                echo "<button onclick='testToggle($test_rota->id, \"concluida\")' style='padding: 8px 16px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; margin: 5px;'>✅ Testar Concluir</button>";
                echo "<button onclick='testToggle($test_rota->id, \"cancelada\")' style='padding: 8px 16px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; margin: 5px;'>❌ Testar Cancelar</button>";
                echo "<div id='test-result' style='margin-top: 10px; padding: 10px; display: none;'></div>";
            } else {
                echo "<p>Nenhuma rota pendente para teste. <a href='" . home_url('/car-drive/rotas/create') . "'>Criar uma rota</a></p>";
            }
            ?>
        </div>
        
        <!-- Links Úteis -->
        <div style="margin-top: 30px; text-align: center;">
            <h3>🔗 Links Úteis</h3>
            <a href="<?php echo home_url('/car-drive/rotas'); ?>" style="display: inline-block; padding: 10px 20px; background: #007cba; color: white; text-decoration: none; border-radius: 4px; margin: 5px;">📋 Ver Rotas</a>
            <a href="<?php echo home_url('/car-drive/rotas/create'); ?>" style="display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; margin: 5px;">➕ Nova Rota</a>
            <a href="<?php echo plugin_dir_url(dirname(__FILE__)) . 'teste-correcao-rotas.php'; ?>" target="_blank" style="display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; margin: 5px;">🔬 Teste Completo</a>
            <a href="<?php echo plugin_dir_url(dirname(__FILE__)) . 'aplicar-correcao-rotas-duplicacao.php'; ?>" target="_blank" style="display: inline-block; padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px; margin: 5px;">🔧 Aplicar Correção</a>
        </div>
    </div>
    
    <script>
    function testToggle(rotaId, newStatus) {
        const resultDiv = document.getElementById('test-result');
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = '⏳ Testando...';
        resultDiv.style.background = '#f0f0f0';
        resultDiv.style.color = '#333';
        
        const formData = new FormData();
        formData.append('action', 'car_drive_toggle_rota_status');
        formData.append('rota_id', rotaId);
        formData.append('status', newStatus);
        formData.append('nonce', '<?php echo wp_create_nonce('car_drive_nonce'); ?>');
        
        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                resultDiv.innerHTML = '✅ ' + (data.data.message || 'Status alterado com sucesso!');
                resultDiv.style.background = '#d4edda';
                resultDiv.style.color = '#155724';
                setTimeout(() => location.reload(), 2000);
            } else {
                resultDiv.innerHTML = '❌ ' + (data.data || 'Erro ao alterar status');
                resultDiv.style.background = '#f8d7da';
                resultDiv.style.color = '#721c24';
            }
        })
        .catch(error => {
            resultDiv.innerHTML = '❌ Erro de conexão: ' + error.message;
            resultDiv.style.background = '#f8d7da';
            resultDiv.style.color = '#721c24';
        });
    }
    </script>
    <?php
    
    return ob_get_clean();
}

// Adicionar no admin também
add_action('admin_menu', 'car_drive_add_test_menu');

function car_drive_add_test_menu() {
    add_submenu_page(
        'car-drive',
        'Teste de Rotas',
        'Teste de Rotas',
        'manage_options',
        'car-drive-test',
        'car_drive_test_page'
    );
}

function car_drive_test_page() {
    echo '<div class="wrap">';
    echo '<h1>Teste do Sistema de Rotas</h1>';
    echo do_shortcode('[car_drive_test]');
    echo '</div>';
}
