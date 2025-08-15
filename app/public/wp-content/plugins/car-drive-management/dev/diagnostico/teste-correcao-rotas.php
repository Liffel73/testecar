<?php
/**
 * Script de teste e verificação do sistema de rotas
 * Execute este arquivo para testar se a correção está funcionando
 */

// Tentar múltiplos caminhos para encontrar wp-load.php
$wp_load_paths = array(
    '../../../../wp-load.php',  // Caminho padrão no Local
    '../../../../../wp-load.php',
    '../../../../../../wp-load.php',
    '../../../../../../../wp-load.php',
    '../../../wp-load.php',
    $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php',
    dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php'
);

$wp_loaded = false;
foreach ($wp_load_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $wp_loaded = true;
        break;
    }
}

if (!$wp_loaded) {
    // Tentar encontrar wp-load.php de forma mais robusta
    $dir = dirname(__FILE__);
    for ($i = 0; $i < 10; $i++) {
        if (file_exists($dir . '/wp-load.php')) {
            require_once $dir . '/wp-load.php';
            $wp_loaded = true;
            break;
        }
        $dir = dirname($dir);
    }
}

if (!$wp_loaded) {
    die('Erro: Não foi possível carregar o WordPress. Por favor, execute este arquivo através da URL do seu site: http://seu-site.local/wp-content/plugins/car-drive-management/teste-correcao-rotas.php');
}

if (!current_user_can('manage_options')) {
    die('Acesso negado. Você precisa estar logado como administrador.');
}

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_rotas';

// Processar limpeza de duplicatas se solicitado
if (isset($_GET['car_drive_clean_duplicates']) && $_GET['car_drive_clean_duplicates'] == '1') {
    $clean_query = "
        DELETE t1 FROM $table_name t1
        INNER JOIN $table_name t2 
        WHERE 
            t1.origem = t2.origem 
            AND t1.destino = t2.destino 
            AND t1.data_hora = t2.data_hora
            AND t1.valor = t2.valor
            AND t1.id < t2.id
    ";
    
    $deleted = $wpdb->query($clean_query);
    $message = ($deleted !== false) ? "✅ $deleted rotas duplicadas foram removidas!" : "❌ Erro ao limpar duplicatas.";
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste - Sistema de Rotas Car Drive</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #007cba; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 30px; }
        .test-section { margin: 20px 0; padding: 20px; background: #f9f9f9; border-left: 4px solid #007cba; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .info { color: #17a2b8; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background: #007cba; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .button { display: inline-block; padding: 10px 20px; background: #007cba; color: white; text-decoration: none; border-radius: 4px; margin: 5px; border: none; cursor: pointer; }
        .button:hover { background: #005a87; }
        .btn-danger { background: #dc3545; }
        .btn-success { background: #28a745; }
        .btn-warning { background: #ffc107; color: #333; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .alert { padding: 15px; margin: 20px 0; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Teste do Sistema de Rotas - Car Drive</h1>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="test-section">
            <h2>1. Status do Sistema</h2>
            <?php
            // Verificar se a tabela existe
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;
            if ($table_exists) {
                echo '<p class="success">✅ Tabela de rotas existe</p>';
                
                // Contar registros
                $total_rotas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
                $pendentes = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pendente'");
                $concluidas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida'");
                $canceladas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada'");
                
                echo "<p>Total de rotas: <strong>$total_rotas</strong></p>";
                echo "<p>Pendentes: <strong>$pendentes</strong> | Concluídas: <strong>$concluidas</strong> | Canceladas: <strong>$canceladas</strong></p>";
            } else {
                echo '<p class="error">❌ Tabela de rotas não existe</p>';
            }
            
            // Verificar handlers AJAX
            global $wp_filter;
            $handlers = [
                'wp_ajax_car_drive_toggle_rota_status',
                'wp_ajax_car_drive_save_rota',
                'wp_ajax_car_drive_get_rotas'
            ];
            
            echo '<h3>Handlers AJAX Registrados:</h3>';
            echo '<ul>';
            foreach ($handlers as $handler) {
                if (isset($wp_filter[$handler]) && !empty($wp_filter[$handler]->callbacks)) {
                    $count = 0;
                    foreach ($wp_filter[$handler]->callbacks as $priority => $callbacks) {
                        $count += count($callbacks);
                    }
                    echo "<li class='success'>✅ $handler - $count callback(s)</li>";
                } else {
                    echo "<li class='warning'>⚠️ $handler - Não registrado</li>";
                }
            }
            echo '</ul>';
            ?>
        </div>
        
        <div class="test-section">
            <h2>2. Verificar Duplicatas</h2>
            <?php
            // Buscar possíveis duplicatas
            $duplicates_query = "
                SELECT origem, destino, data_hora, valor, status, COUNT(*) as count
                FROM $table_name
                GROUP BY origem, destino, data_hora, valor
                HAVING count > 1
            ";
            $duplicates = $wpdb->get_results($duplicates_query);
            
            if (empty($duplicates)) {
                echo '<p class="success">✅ Nenhuma rota duplicada encontrada!</p>';
            } else {
                echo '<p class="error">❌ Rotas duplicadas encontradas:</p>';
                echo '<table>';
                echo '<tr><th>Origem</th><th>Destino</th><th>Data/Hora</th><th>Valor</th><th>Status</th><th>Quantidade</th></tr>';
                foreach ($duplicates as $dup) {
                    echo '<tr>';
                    echo '<td>' . esc_html(substr($dup->origem, 0, 30)) . '...</td>';
                    echo '<td>' . esc_html(substr($dup->destino, 0, 30)) . '...</td>';
                    echo '<td>' . esc_html($dup->data_hora) . '</td>';
                    echo '<td>R$ ' . number_format($dup->valor, 2, ',', '.') . '</td>';
                    echo '<td>' . esc_html($dup->status) . '</td>';
                    echo '<td class="error"><strong>' . $dup->count . '</strong></td>';
                    echo '</tr>';
                }
                echo '</table>';
                
                echo '<p><a href="?car_drive_clean_duplicates=1" class="button btn-danger" onclick="return confirm(\'Tem certeza que deseja limpar as duplicatas?\')">🧹 Limpar Duplicatas</a></p>';
            }
            ?>
        </div>
        
        <div class="test-section">
            <h2>3. Teste de Toggle de Status</h2>
            <?php
            // Pegar uma rota aleatória para teste
            $test_rota = $wpdb->get_row("SELECT * FROM $table_name WHERE status = 'pendente' LIMIT 1");
            
            if ($test_rota) {
                echo '<p>Rota de teste: <strong>#' . $test_rota->id . '</strong></p>';
                echo '<p>Origem: ' . esc_html(substr($test_rota->origem, 0, 50)) . '</p>';
                echo '<p>Destino: ' . esc_html(substr($test_rota->destino, 0, 50)) . '</p>';
                echo '<p>Status atual: <strong>' . $test_rota->status . '</strong></p>';
                ?>
                
                <div style="margin: 20px 0;">
                    <button onclick="testToggleStatus(<?php echo $test_rota->id; ?>, 'concluida')" class="button btn-success">
                        ✅ Testar Marcar como Concluída
                    </button>
                    <button onclick="testToggleStatus(<?php echo $test_rota->id; ?>, 'cancelada')" class="button btn-danger">
                        ❌ Testar Cancelar
                    </button>
                    <button onclick="testToggleStatus(<?php echo $test_rota->id; ?>, 'pendente')" class="button btn-warning">
                        ⏳ Testar Voltar para Pendente
                    </button>
                </div>
                
                <div id="test-result" style="margin-top: 20px; padding: 10px; display: none;"></div>
                
                <?php
            } else {
                echo '<p class="warning">⚠️ Nenhuma rota pendente encontrada para teste. Crie uma rota primeiro.</p>';
                echo '<p><a href="' . home_url('/car-drive/rotas/create') . '" class="button btn-success">➕ Criar Nova Rota</a></p>';
            }
            ?>
        </div>
        
        <div class="test-section">
            <h2>4. Últimas 10 Rotas</h2>
            <?php
            $recent_rotas = $wpdb->get_results("SELECT * FROM $table_name ORDER BY updated_at DESC LIMIT 10");
            
            if (!empty($recent_rotas)) {
                echo '<table>';
                echo '<tr><th>ID</th><th>Origem</th><th>Destino</th><th>Status</th><th>Data/Hora</th><th>Atualizado em</th></tr>';
                foreach ($recent_rotas as $rota) {
                    $status_color = [
                        'pendente' => '#ffc107',
                        'concluida' => '#28a745',
                        'cancelada' => '#dc3545'
                    ][$rota->status] ?? '#6c757d';
                    
                    echo '<tr>';
                    echo '<td><strong>#' . $rota->id . '</strong></td>';
                    echo '<td>' . esc_html(substr($rota->origem, 0, 30)) . '...</td>';
                    echo '<td>' . esc_html(substr($rota->destino, 0, 30)) . '...</td>';
                    echo '<td style="color: ' . $status_color . '; font-weight: bold;">' . ucfirst($rota->status) . '</td>';
                    echo '<td>' . date('d/m/Y H:i', strtotime($rota->data_hora)) . '</td>';
                    echo '<td>' . date('d/m/Y H:i:s', strtotime($rota->updated_at)) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<p>Nenhuma rota encontrada.</p>';
            }
            ?>
        </div>
        
        <div class="test-section">
            <h2>5. Ações Disponíveis</h2>
            <p>
                <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="button">📋 Ver Lista de Rotas</a>
                <a href="<?php echo home_url('/car-drive/rotas/create'); ?>" class="button btn-success">➕ Criar Nova Rota</a>
                <a href="?refresh=1" class="button">🔄 Atualizar Página</a>
                <?php if (!empty($duplicates)): ?>
                    <a href="?car_drive_clean_duplicates=1" class="button btn-danger">🧹 Limpar Todas as Duplicatas</a>
                <?php endif; ?>
            </p>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #e3f2fd; border-radius: 4px;">
            <h3>ℹ️ Informações sobre a Correção</h3>
            <ul>
                <li>A correção previne que rotas sejam duplicadas ao mudar o status</li>
                <li>Ao editar uma rota, o sistema agora faz UPDATE ao invés de INSERT</li>
                <li>Handlers AJAX duplicados foram removidos</li>
                <li>Sistema anti-duplicação no frontend previne múltiplos cliques</li>
                <li>Transações são verificadas para evitar processamento duplicado</li>
            </ul>
        </div>
    </div>
    
    <script>
    function testToggleStatus(rotaId, newStatus) {
        const resultDiv = document.getElementById('test-result');
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = '🔄 Testando alteração de status...';
        resultDiv.className = 'alert alert-info';
        
        // Criar FormData para enviar como POST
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
            console.log('Resposta:', data);
            if (data.success) {
                resultDiv.className = 'alert alert-success';
                resultDiv.innerHTML = '✅ ' + data.data.message;
                setTimeout(() => location.reload(), 2000);
            } else {
                resultDiv.className = 'alert alert-danger';
                resultDiv.innerHTML = '❌ Erro: ' + (data.data?.message || data.data || 'Erro desconhecido');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            resultDiv.className = 'alert alert-danger';
            resultDiv.innerHTML = '❌ Erro de conexão: ' + error.message;
        });
    }
    </script>
</body>
</html>
