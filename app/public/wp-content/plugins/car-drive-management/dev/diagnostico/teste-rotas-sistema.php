<?php
/**
 * TESTE RÁPIDO DO SISTEMA DE ROTAS
 * Use este arquivo para verificar se tudo está funcionando
 */

// Forçar carregamento do WordPress
require_once '../../../wp-load.php';

echo '<h1>🧪 TESTE RÁPIDO - SISTEMA DE ROTAS</h1>';
echo '<hr>';

global $wpdb;

// =====================================================
// 1. TESTE DE TABELA
// =====================================================

echo '<h2>1. 🗄️ Teste de Tabela</h2>';

$table_rotas = $wpdb->prefix . 'car_drive_rotas';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas;

if ($table_exists) {
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas");
    echo "<p>✅ Tabela existe com {$count} rotas</p>";
    
    if ($count > 0) {
        $stats = array(
            'pendentes' => $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'pendente'"),
            'concluidas' => $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'concluida'"),
            'canceladas' => $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'cancelada'")
        );
        
        echo '<ul>';
        echo "<li>⏳ Pendentes: {$stats['pendentes']}</li>";
        echo "<li>✅ Concluídas: {$stats['concluidas']}</li>";
        echo "<li>❌ Canceladas: {$stats['canceladas']}</li>";
        echo '</ul>';
    }
} else {
    echo '<p>❌ Tabela não existe</p>';
}

// =====================================================
// 2. TESTE DE HANDLERS
// =====================================================

echo '<h2>2. ⚡ Teste de Handlers AJAX</h2>';

$handlers = [
    'car_drive_get_rotas',
    'car_drive_get_rotas_stats',
    'car_drive_save_rota',
    'car_drive_toggle_rota_status'
];

echo '<ul>';
foreach ($handlers as $handler) {
    $registered = has_action('wp_ajax_' . $handler) || has_action('wp_ajax_nopriv_' . $handler);
    $status = $registered ? '✅' : '❌';
    echo "<li>$status $handler</li>";
}
echo '</ul>';

// =====================================================
// 3. TESTE DE ARQUIVOS
// =====================================================

echo '<h2>3. 📁 Teste de Arquivos</h2>';

$files = [
    'templates/rotas/list.php',
    'templates/rotas/create.php',
    'includes/rotas-ajax-handlers.php',
    'assets/css/rotas-styles.css',
    'assets/js/rotas.js'
];

echo '<ul>';
foreach ($files as $file) {
    $exists = file_exists(plugin_dir_path(__FILE__) . $file);
    $status = $exists ? '✅' : '❌';
    echo "<li>$status $file</li>";
}
echo '</ul>';

// =====================================================
// 4. TESTE JAVASCRIPT
// =====================================================

echo '<h2>4. 🧪 Teste JavaScript (AJAX)</h2>';

?>
<div id="teste-area" style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
    <p>Clique no botão para testar AJAX:</p>
    <button onclick="testarRotas()" style="background: #007bff; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer;">
        Testar AJAX
    </button>
    <div id="resultado" style="margin-top: 1rem;"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function testarRotas() {
    document.getElementById('resultado').innerHTML = '<p>🔄 Testando...</p>';
    
    jQuery.ajax({
        url: '<?php echo admin_url('admin-ajax.php'); ?>',
        type: 'POST',
        data: {
            action: 'car_drive_get_rotas_stats',
            nonce: 'test'
        },
        success: function(response) {
            if (response.success) {
                const stats = response.data;
                document.getElementById('resultado').innerHTML = 
                    '<div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px;">' +
                    '<h4>✅ AJAX Funcionando!</h4>' +
                    '<p>Pendentes: ' + stats.pendentes + '</p>' +
                    '<p>Concluídas: ' + stats.concluidas + '</p>' +
                    '<p>Canceladas: ' + stats.canceladas + '</p>' +
                    '</div>';
            } else {
                document.getElementById('resultado').innerHTML = 
                    '<div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px;">' +
                    '<h4>❌ Erro no AJAX</h4>' +
                    '<p>' + response.data + '</p>' +
                    '</div>';
            }
        },
        error: function(xhr, status, error) {
            document.getElementById('resultado').innerHTML = 
                '<div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px;">' +
                '<h4>❌ Erro de Conexão</h4>' +
                '<p>Status: ' + status + '</p>' +
                '<p>Erro: ' + error + '</p>' +
                '</div>';
        }
    });
}

// Teste automático após 2 segundos
setTimeout(testarRotas, 2000);
</script>

<?php

// =====================================================
// 5. LINKS PARA TESTE
// =====================================================

echo '<h2>5. 🔗 Links para Teste Manual</h2>';

echo '<div style="text-align: center; margin: 2rem 0; padding: 2rem; background: #e3f2fd; border-radius: 8px;">';
echo '<h3>Teste o Sistema Agora:</h3>';
echo '<div style="margin: 1rem 0;">';
echo '<a href="' . home_url('/car-drive/rotas') . '" target="_blank" style="background: #007bff; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; margin: 0.5rem; display: inline-block;">📋 Lista de Rotas</a>';
echo '<a href="' . home_url('/car-drive/rotas/create') . '" target="_blank" style="background: #28a745; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; margin: 0.5rem; display: inline-block;">➕ Criar Rota</a>';
echo '<a href="' . home_url('/car-drive/dashboard') . '" target="_blank" style="background: #6f42c1; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; margin: 0.5rem; display: inline-block;">📊 Dashboard</a>';
echo '</div>';
echo '</div>';

echo '<hr>';
echo '<p><strong>Data do teste:</strong> ' . current_time('d/m/Y H:i:s') . '</p>';
echo '<p><strong>Próximo passo:</strong> Teste os links acima para validar o funcionamento completo.</p>';
?>