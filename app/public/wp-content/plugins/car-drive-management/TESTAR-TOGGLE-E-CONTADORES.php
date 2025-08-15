<?php
/**
 * TESTE RÁPIDO - Correção de Toggle Status + Contadores
 * Execute para testar se a correção funcionou
 */

require_once(dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-config.php');

?>
<!DOCTYPE html>
<html>
<head>
    <title>🧪 Teste - Toggle Status e Contadores</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f1f1f1; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        .test-card { background: #f8f9fa; padding: 20px; margin: 15px 0; border-radius: 8px; border-left: 4px solid #007cba; }
        .success { border-left-color: #28a745; background: #d4edda; }
        .error { border-left-color: #dc3545; background: #f8d7da; }
        .test-result { margin: 10px 0; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Teste - Toggle Status e Contadores de Rotas</h1>
        
        <div class="test-card">
            <h3>1. Testando Estrutura da Tabela</h3>
            <?php
            global $wpdb;
            $table_name = $wpdb->prefix . 'car_drive_rotas';
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;
            
            if ($table_exists) {
                echo '<div class="test-result success">✅ Tabela de rotas existe</div>';
                
                $columns = $wpdb->get_results("DESCRIBE $table_name");
                echo '<div class="test-result">📋 <strong>Colunas da tabela:</strong><br>';
                foreach ($columns as $column) {
                    echo "• {$column->Field} ({$column->Type})<br>";
                }
                echo '</div>';
                
                $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
                echo "<div class='test-result'>📊 <strong>Total de rotas:</strong> {$count}</div>";
                
                if ($count > 0) {
                    $status_counts = $wpdb->get_results("SELECT status, COUNT(*) as count FROM $table_name GROUP BY status");
                    echo '<div class="test-result">📈 <strong>Por status:</strong><br>';
                    foreach ($status_counts as $status_count) {
                        echo "• {$status_count->status}: {$status_count->count}<br>";
                    }
                    echo '</div>';
                }
            } else {
                echo '<div class="test-result error">❌ Tabela de rotas NÃO existe</div>';
            }
            ?>
        </div>
        
        <div class="test-card">
            <h3>2. Testando Handlers AJAX</h3>
            <?php
            $handlers_to_test = [
                'car_drive_toggle_rota_status' => 'Toggle de status de rotas',
                'car_drive_get_rotas_stats' => 'Estatísticas de rotas',
                'car_drive_get_dashboard_stats' => 'Estatísticas do dashboard'
            ];
            
            foreach ($handlers_to_test as $handler => $description) {
                $ajax_exists = has_action('wp_ajax_' . $handler);
                $nopriv_exists = has_action('wp_ajax_nopriv_' . $handler);
                
                if ($ajax_exists) {
                    echo "<div class='test-result success'>✅ Handler '{$handler}' registrado</div>";
                } else {
                    echo "<div class='test-result error'>❌ Handler '{$handler}' NÃO registrado</div>";
                }
            }
            ?>
        </div>
        
        <div class="test-card">
            <h3>3. Teste Simulado - Estatísticas</h3>
            <?php
            if ($table_exists) {
                // Simular chamada AJAX para estatísticas
                $_POST['action'] = 'car_drive_get_rotas_stats';
                $_POST['nonce'] = 'test';
                
                ob_start();
                try {
                    if (function_exists('car_drive_get_rotas_stats_fixed')) {
                        car_drive_get_rotas_stats_fixed();
                    } elseif (function_exists('car_drive_get_rotas_stats')) {
                        car_drive_get_rotas_stats();
                    } else {
                        echo '{"success":false,"data":"Função não encontrada"}';
                    }
                } catch (Exception $e) {
                    echo '{"success":false,"data":"Erro: ' . $e->getMessage() . '"}';
                }
                $response = ob_get_clean();
                
                echo '<div class="test-result">📊 <strong>Resposta das estatísticas:</strong><br>';
                echo '<pre>' . htmlspecialchars($response) . '</pre>';
                echo '</div>';
                
                // Tentar decodificar JSON
                $data = json_decode($response, true);
                if ($data && isset($data['success']) && $data['success']) {
                    echo '<div class="test-result success">✅ Estatísticas funcionando corretamente</div>';
                    if (isset($data['data'])) {
                        echo '<div class="test-result">📈 <strong>Dados:</strong><br>';
                        foreach ($data['data'] as $key => $value) {
                            echo "• {$key}: {$value}<br>";
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<div class="test-result error">❌ Erro nas estatísticas</div>';
                }
            }
            ?>
        </div>
        
        <div class="test-card">
            <h3>4. Teste Simulado - Dashboard Stats</h3>
            <?php
            // Limpar POST anterior
            unset($_POST['action']);
            $_POST['action'] = 'car_drive_get_dashboard_stats';
            
            ob_start();
            try {
                if (function_exists('car_drive_get_dashboard_stats_fixed')) {
                    car_drive_get_dashboard_stats_fixed();
                } else {
                    echo '{"success":false,"data":"Função não encontrada"}';
                }
            } catch (Exception $e) {
                echo '{"success":false,"data":"Erro: ' . $e->getMessage() . '"}';
            }
            $dashboard_response = ob_get_clean();
            
            echo '<div class="test-result">📊 <strong>Resposta do dashboard:</strong><br>';
            echo '<pre>' . htmlspecialchars($dashboard_response) . '</pre>';
            echo '</div>';
            
            $dashboard_data = json_decode($dashboard_response, true);
            if ($dashboard_data && isset($dashboard_data['success']) && $dashboard_data['success']) {
                echo '<div class="test-result success">✅ Dashboard stats funcionando</div>';
                if (isset($dashboard_data['data'])) {
                    echo '<div class="test-result">📈 <strong>Contadores:</strong><br>';
                    foreach ($dashboard_data['data'] as $key => $value) {
                        echo "• {$key}: {$value}<br>";
                    }
                    echo '</div>';
                }
            } else {
                echo '<div class="test-result error">❌ Erro nos stats do dashboard</div>';
            }
            ?>
        </div>
        
        <div class="test-card">
            <h3>5. Diagnóstico de Problemas Comuns</h3>
            <?php
            $diagnostics = [];
            
            // Verificar se existe rota duplicada
            if ($table_exists && $count > 0) {
                $duplicates = $wpdb->get_var("
                    SELECT COUNT(*) 
                    FROM $table_name a, $table_name b 
                    WHERE a.id != b.id 
                    AND a.origem = b.origem 
                    AND a.destino = b.destino 
                    AND a.data_hora = b.data_hora
                ");
                
                if ($duplicates > 0) {
                    $diagnostics[] = "⚠️ Encontradas {$duplicates} possíveis rotas duplicadas";
                } else {
                    $diagnostics[] = "✅ Nenhuma rota duplicada encontrada";
                }
                
                // Verificar rotas sem status válido
                $invalid_status = $wpdb->get_var("
                    SELECT COUNT(*) 
                    FROM $table_name 
                    WHERE status NOT IN ('agendada', 'em_andamento', 'concluida', 'cancelada')
                ");
                
                if ($invalid_status > 0) {
                    $diagnostics[] = "⚠️ {$invalid_status} rotas com status inválido";
                } else {
                    $diagnostics[] = "✅ Todos os status das rotas são válidos";
                }
                
                // Verificar coluna ativo
                $columns_list = array_column($columns, 'Field');
                if (in_array('ativo', $columns_list)) {
                    $inativas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE ativo = 0");
                    $diagnostics[] = "📊 Rotas inativas: {$inativas}";
                } else {
                    $diagnostics[] = "⚠️ Coluna 'ativo' não existe na tabela";
                }
            }
            
            foreach ($diagnostics as $diagnostic) {
                echo "<div class='test-result'>{$diagnostic}</div>";
            }
            ?>
        </div>
        
        <div class="test-card success">
            <h3>✅ Resumo e Próximos Passos</h3>
            <p><strong>Se todos os testes passaram:</strong></p>
            <ol>
                <li>Acesse <code>http://car-drive.local/car-drive/rotas</code></li>
                <li>Verifique se os contadores aparecem corretamente</li>
                <li>Teste mudar o status de uma rota</li>
                <li>Confirme que não há duplicação</li>
            </ol>
            
            <p><strong>Se ainda houver problemas:</strong></p>
            <ul>
                <li>Limpe o cache do navegador (Ctrl+F5)</li>
                <li>Verifique o console do navegador (F12)</li>
                <li>Confirme que não há conflitos de JavaScript</li>
            </ul>
        </div>
    </div>
</body>
</html>
