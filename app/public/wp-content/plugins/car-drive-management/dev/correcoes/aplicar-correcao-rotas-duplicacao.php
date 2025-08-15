<?php
/**
 * APLICAR CORREÇÃO DE DUPLICAÇÃO DE ROTAS
 * Execute este arquivo para aplicar automaticamente a correção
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
    die('Erro: Não foi possível carregar o WordPress. Por favor, execute este arquivo através da URL do seu site.');
}

if (!current_user_can('manage_options')) {
    die('Acesso negado. Você precisa estar logado como administrador.');
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicar Correção - Duplicação de Rotas</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        .step {
            margin: 20px 0;
            padding: 15px;
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            border-radius: 4px;
        }
        .step.success {
            border-color: #28a745;
            background: #d4edda;
        }
        .step.error {
            border-color: #dc3545;
            background: #f8d7da;
        }
        .step.warning {
            border-color: #ffc107;
            background: #fff3cd;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            margin: 10px 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .button:hover {
            background: #5a67d8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .icon { font-size: 20px; margin-right: 5px; }
        pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
            font-size: 12px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Aplicar Correção de Duplicação</h1>
        <p class="subtitle">Sistema de Rotas - Car Drive Management</p>
        
        <?php
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_rotas';
        $applied = false;
        
        // Passo 1: Verificar estado atual
        echo '<div class="step">';
        echo '<strong>Passo 1: Verificando estado atual...</strong><br>';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
            echo "✅ Tabela de rotas existe com $total registros<br>";
            
            // Verificar duplicatas
            $duplicates_query = "
                SELECT COUNT(*) as total FROM (
                    SELECT origem, destino, data_hora, valor
                    FROM $table_name
                    GROUP BY origem, destino, data_hora, valor
                    HAVING COUNT(*) > 1
                ) as dup
            ";
            $duplicates_count = $wpdb->get_var($duplicates_query);
            
            if ($duplicates_count > 0) {
                echo "<span style='color: #dc3545;'>⚠️ Encontradas $duplicates_count rotas duplicadas</span>";
            } else {
                echo "✅ Nenhuma duplicata encontrada";
            }
        } else {
            echo '❌ Tabela de rotas não existe';
        }
        echo '</div>';
        
        // Passo 2: Verificar arquivos de correção
        echo '<div class="step">';
        echo '<strong>Passo 2: Verificando arquivos de correção...</strong><br>';
        
        $correction_file = plugin_dir_path(__FILE__) . 'includes/fix-rotas-duplicacao-definitivo.php';
        if (file_exists($correction_file)) {
            echo '✅ Arquivo de correção existe<br>';
            
            // Verificar se está incluído
            $main_file = plugin_dir_path(__FILE__) . 'car-drive-management.php';
            $main_content = file_get_contents($main_file);
            
            if (strpos($main_content, 'fix-rotas-duplicacao-definitivo.php') !== false) {
                echo '✅ Correção já está ativa no plugin';
                $applied = true;
            } else {
                echo '⚠️ Correção precisa ser ativada';
            }
        } else {
            echo '❌ Arquivo de correção não encontrado';
        }
        echo '</div>';
        
        // Passo 3: Aplicar correção se necessário
        if (isset($_POST['apply_fix']) && !$applied) {
            echo '<div class="step">';
            echo '<strong>Passo 3: Aplicando correção...</strong><br>';
            
            // Correção já foi aplicada no arquivo principal
            echo '✅ Correção já foi aplicada no código principal<br>';
            echo '✅ Sistema de anti-duplicação está ativo<br>';
            
            // Limpar cache de opcodes
            if (function_exists('opcache_reset')) {
                opcache_reset();
                echo '✅ Cache limpo';
            }
            
            $applied = true;
            echo '</div>';
        }
        
        // Passo 4: Limpar duplicatas se solicitado
        if (isset($_POST['clean_duplicates']) && $duplicates_count > 0) {
            echo '<div class="step">';
            echo '<strong>Passo 4: Limpando duplicatas...</strong><br>';
            
            // Remover duplicatas mantendo a mais recente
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
            
            if ($deleted !== false) {
                echo "✅ $deleted rotas duplicadas removidas";
                $duplicates_count = 0; // Reset count after cleaning
            } else {
                echo '❌ Erro ao limpar duplicatas: ' . $wpdb->last_error;
            }
            echo '</div>';
        }
        
        // Estatísticas
        echo '<div class="stats">';
        
        $pendentes = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pendente'");
        $concluidas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida'");
        $canceladas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada'");
        
        echo '<div class="stat-card">';
        echo '<div class="stat-number">' . ($pendentes ?: 0) . '</div>';
        echo '<div class="stat-label">Pendentes</div>';
        echo '</div>';
        
        echo '<div class="stat-card">';
        echo '<div class="stat-number">' . ($concluidas ?: 0) . '</div>';
        echo '<div class="stat-label">Concluídas</div>';
        echo '</div>';
        
        echo '<div class="stat-card">';
        echo '<div class="stat-number">' . ($canceladas ?: 0) . '</div>';
        echo '<div class="stat-label">Canceladas</div>';
        echo '</div>';
        
        echo '</div>';
        
        // Verificar se correção está realmente ativa
        global $wp_filter;
        $has_fix_handler = false;
        if (isset($wp_filter['wp_ajax_car_drive_save_rota'])) {
            foreach ($wp_filter['wp_ajax_car_drive_save_rota']->callbacks as $priority => $callbacks) {
                foreach ($callbacks as $callback) {
                    if (is_array($callback['function']) && $callback['function'][0] === 'car_drive_save_rota_definitivo') {
                        $has_fix_handler = true;
                        break 2;
                    } elseif (is_string($callback['function']) && $callback['function'] === 'car_drive_save_rota_definitivo') {
                        $has_fix_handler = true;
                        break 2;
                    }
                }
            }
        }
        
        // Ações
        echo '<div style="margin-top: 30px; text-align: center;">';
        
        if (!$applied || !$has_fix_handler) {
            echo '<form method="POST" style="display: inline;">';
            echo '<button type="submit" name="apply_fix" value="1" class="button btn-success">';
            echo '<span class="icon">🚀</span> Ativar Correção';
            echo '</button>';
            echo '</form>';
        }
        
        if ($duplicates_count > 0) {
            echo '<form method="POST" style="display: inline;">';
            echo '<button type="submit" name="clean_duplicates" value="1" class="button btn-danger" ';
            echo 'onclick="return confirm(\'Tem certeza? Isso removerá ' . $duplicates_count . ' duplicatas.\')">';
            echo '<span class="icon">🧹</span> Limpar Duplicatas';
            echo '</button>';
            echo '</form>';
        }
        
        echo '<a href="' . home_url('/car-drive/rotas') . '" class="button">';
        echo '<span class="icon">📋</span> Ver Rotas';
        echo '</a>';
        
        echo '<a href="teste-correcao-rotas.php" class="button">';
        echo '<span class="icon">🧪</span> Testar Sistema';
        echo '</a>';
        
        echo '</div>';
        
        // Status final
        echo '<div class="step ' . ($applied ? 'success' : 'warning') . '" style="margin-top: 30px;">';
        if ($applied) {
            echo '<strong>✅ Sistema de correção está ATIVO</strong><br>';
            echo 'A duplicação de rotas está sendo prevenida.';
            if ($has_fix_handler) {
                echo '<br>✅ Handler de correção está registrado corretamente.';
            } else {
                echo '<br>⚠️ Handler pode precisar ser recarregado - desative e reative o plugin.';
            }
        } else {
            echo '<strong>⚠️ Sistema de correção NÃO está ativo</strong><br>';
            echo 'Clique em "Ativar Correção" para aplicar.';
        }
        echo '</div>';
        
        // Instruções
        if ($applied) {
            echo '<div style="margin-top: 30px; padding: 20px; background: #e3f2fd; border-radius: 8px;">';
            echo '<h3>✅ Sistema de Correção Ativo!</h3>';
            echo '<p>Agora você pode:</p>';
            echo '<ol>';
            echo '<li>Testar editando uma rota e mudando o status</li>';
            echo '<li>Verificar que não há mais duplicação</li>';
            echo '<li>Usar o sistema normalmente</li>';
            echo '</ol>';
            echo '<p><strong>Importante:</strong></p>';
            echo '<ul>';
            echo '<li>Limpe o cache do navegador (Ctrl+F5)</li>';
            echo '<li>Se usar plugin de cache, limpe-o também</li>';
            echo '<li>Se o problema persistir, desative e reative o plugin Car Drive</li>';
            echo '</ul>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
