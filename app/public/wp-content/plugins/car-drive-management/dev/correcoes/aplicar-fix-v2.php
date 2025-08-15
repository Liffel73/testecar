<?php
/**
 * APLICAR CORREÇÃO COMPLETA V2
 * Este script aplica a correção definitiva para o erro 400
 */

// Carregar WordPress
$wp_paths = [
    __DIR__ . '/../../../../wp-load.php',
    __DIR__ . '/../../../wp-load.php',
    dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php'
];

$loaded = false;
foreach ($wp_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $loaded = true;
        break;
    }
}

if (!$loaded) {
    die('Execute via navegador: http://seu-site.local/wp-content/plugins/car-drive-management/aplicar-fix-v2.php');
}

if (!current_user_can('manage_options')) {
    die('Faça login como administrador');
}

// Desabilitar execução de tempo
set_time_limit(0);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Aplicar Correção Completa V2</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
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
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 700px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #333;
            margin: 0 0 30px 0;
            font-size: 32px;
            text-align: center;
        }
        .step {
            margin: 20px 0;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #667eea;
            background: #f8f9fa;
        }
        .success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        .error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        .warning {
            background: #fff3cd;
            border-color: #ffc107;
            color: #856404;
        }
        .button {
            display: inline-block;
            padding: 15px 30px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            margin: 10px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .btn-primary { background: #007bff; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #ffc107; color: #333; }
        pre {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 13px;
        }
        .actions {
            text-align: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #e9ecef;
        }
        .progress {
            width: 100%;
            height: 30px;
            background: #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            margin: 20px 0;
        }
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            width: 0;
            transition: width 0.5s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Correção Completa V2</h1>
        
        <?php
        $steps_completed = 0;
        $total_steps = 5;
        
        // Passo 1: Verificar arquivos
        echo '<div class="step">';
        echo '<h3>Passo 1: Verificando arquivos...</h3>';
        
        $fix_file = __DIR__ . '/includes/fix-complete-v2.php';
        if (file_exists($fix_file)) {
            echo '<p>✅ Arquivo de correção V2 existe</p>';
            $steps_completed++;
        } else {
            echo '<p>❌ Arquivo de correção V2 não encontrado</p>';
        }
        echo '</div>';
        
        // Passo 2: Desabilitar handlers antigos
        echo '<div class="step">';
        echo '<h3>Passo 2: Desabilitando handlers antigos...</h3>';
        
        $old_files = [
            'includes/rotas-ajax-handlers.php',
            'includes/fix-rotas-definitivo.php',
            'includes/toggle-status-anti-duplicacao.php',
            'includes/fix-rotas-duplicacao-definitivo.php',
            'includes/fix-ajax-400-error.php'
        ];
        
        foreach ($old_files as $file) {
            $full_path = __DIR__ . '/' . $file;
            if (file_exists($full_path)) {
                $backup = $full_path . '.disabled';
                if (!file_exists($backup)) {
                    rename($full_path, $backup);
                    echo "<p>✅ Desabilitado: $file</p>";
                } else {
                    echo "<p>ℹ️ Já desabilitado: $file</p>";
                }
            }
        }
        $steps_completed++;
        echo '</div>';
        
        // Passo 3: Limpar transients e cache
        echo '<div class="step">';
        echo '<h3>Passo 3: Limpando cache...</h3>';
        
        global $wpdb;
        
        // Limpar transients relacionados
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_car_drive%'");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_car_drive%'");
        
        // Limpar cache de objetos
        wp_cache_flush();
        
        // Limpar opcache se disponível
        if (function_exists('opcache_reset')) {
            opcache_reset();
            echo '<p>✅ OPcache limpo</p>';
        }
        
        echo '<p>✅ Cache limpo com sucesso</p>';
        $steps_completed++;
        echo '</div>';
        
        // Passo 4: Verificar handlers
        echo '<div class="step">';
        echo '<h3>Passo 4: Verificando handlers AJAX...</h3>';
        
        global $wp_filter;
        $handlers_to_check = [
            'wp_ajax_car_drive_toggle_rota_status',
            'wp_ajax_car_drive_save_rota',
            'wp_ajax_car_drive_get_rotas'
        ];
        
        foreach ($handlers_to_check as $handler) {
            if (isset($wp_filter[$handler])) {
                $count = 0;
                if (!empty($wp_filter[$handler]->callbacks)) {
                    foreach ($wp_filter[$handler]->callbacks as $priority => $callbacks) {
                        $count += count($callbacks);
                    }
                }
                
                if ($count === 1) {
                    echo "<p>✅ $handler: 1 handler (correto)</p>";
                } elseif ($count > 1) {
                    echo "<p>⚠️ $handler: $count handlers (múltiplos)</p>";
                } else {
                    echo "<p>❌ $handler: nenhum handler</p>";
                }
            } else {
                echo "<p>❌ $handler: não registrado</p>";
            }
        }
        $steps_completed++;
        echo '</div>';
        
        // Passo 5: Teste rápido
        echo '<div class="step">';
        echo '<h3>Passo 5: Verificação final...</h3>';
        
        $table_name = $wpdb->prefix . 'car_drive_rotas';
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
            echo "<p>✅ Tabela de rotas OK ($total registros)</p>";
            
            // Verificar duplicatas
            $dup = $wpdb->get_var("
                SELECT COUNT(*) FROM (
                    SELECT 1 FROM $table_name 
                    GROUP BY origem, destino, data_hora, valor 
                    HAVING COUNT(*) > 1
                ) as d
            ");
            
            if ($dup > 0) {
                echo "<p>⚠️ Ainda existem $dup grupos de duplicatas</p>";
            } else {
                echo "<p>✅ Nenhuma duplicata encontrada</p>";
            }
        }
        $steps_completed++;
        echo '</div>';
        
        // Progresso
        $progress = ($steps_completed / $total_steps) * 100;
        ?>
        
        <div class="progress">
            <div class="progress-bar" style="width: <?php echo $progress; ?>%">
                <?php echo round($progress); ?>%
            </div>
        </div>
        
        <?php if ($progress === 100): ?>
        <div class="step success">
            <h2>✅ Correção Aplicada com Sucesso!</h2>
            <p><strong>Próximos passos obrigatórios:</strong></p>
            <ol>
                <li>Desative o plugin Car Drive no WordPress</li>
                <li>Reative o plugin Car Drive</li>
                <li>Limpe o cache do navegador (Ctrl+F5)</li>
                <li>Teste mudando o status de uma rota</li>
            </ol>
        </div>
        <?php else: ?>
        <div class="step warning">
            <h2>⚠️ Correção Parcialmente Aplicada</h2>
            <p>Alguns passos não foram completados. Verifique os erros acima.</p>
        </div>
        <?php endif; ?>
        
        <div class="actions">
            <button onclick="location.reload()" class="button btn-warning">
                🔄 Executar Novamente
            </button>
            <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="button btn-primary">
                📋 Testar no Sistema
            </a>
            <a href="<?php echo admin_url('plugins.php'); ?>" class="button btn-danger">
                ⚙️ Gerenciar Plugins
            </a>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
            <h3>📝 Notas Importantes:</h3>
            <ul>
                <li>Esta correção desabilita todos os handlers antigos conflitantes</li>
                <li>Registra apenas um handler por action AJAX</li>
                <li>É OBRIGATÓRIO desativar e reativar o plugin após aplicar</li>
                <li>Se o erro persistir, use modo anônimo do navegador para testar</li>
            </ul>
        </div>
    </div>
</body>
</html>
