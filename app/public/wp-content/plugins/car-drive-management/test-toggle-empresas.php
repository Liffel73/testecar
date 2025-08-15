<?php
/**
 * Teste Rápido - Ativar/Desativar Empresas
 * Arquivo: test-toggle-empresas.php
 * 
 * Execute este arquivo para testar a funcionalidade
 * Acesse: http://seu-site.local/wp-content/plugins/car-drive-management/test-toggle-empresas.php
 */

// Include WordPress
$wp_load_path = dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php';
if (file_exists($wp_load_path)) {
    require_once $wp_load_path;
} else {
    die('WordPress não encontrado. Verifique o caminho.');
}

echo "<h1>🚗 Car Drive - Teste Ativar/Desativar Empresas</h1>";
echo "<div style='background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 5px;'>";

// 1. Verificar handler AJAX
echo "<h2>1. Handler AJAX</h2>";
if (has_action('wp_ajax_car_drive_toggle_empresa_status')) {
    echo "✅ Handler AJAX registrado<br>";
} else {
    echo "❌ Handler AJAX NÃO registrado<br>";
}

// 2. Verificar permissões
echo "<h2>2. Permissões</h2>";
if (is_user_logged_in()) {
    $user = wp_get_current_user();
    echo "👤 Usuário: " . $user->display_name . "<br>";
    
    if (current_user_can('manage_options')) {
        echo "✅ Admin<br>";
    }
    if (current_user_can('car_drive_full_access')) {
        echo "✅ Car Drive Full Access<br>";
    }
} else {
    echo "❌ Usuário não logado<br>";
}

// 3. Verificar tabela
echo "<h2>3. Tabela de Empresas</h2>";
global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_empresas';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;

if ($table_exists) {
    echo "✅ Tabela existe<br>";
    
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    echo "📊 Total: $count empresas<br>";
    
    if ($count > 0) {
        $empresas = $wpdb->get_results("SELECT id, nome_fantasia, ativo FROM $table_name LIMIT 3");
        
        echo "<h3>Teste com Empresas:</h3>";
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Nome</th><th>Status</th><th>Teste</th></tr>";
        
        foreach ($empresas as $empresa) {
            $status = $empresa->ativo ? 'Ativo' : 'Inativo';
            $new_status = $empresa->ativo ? 0 : 1;
            $action = $empresa->ativo ? 'Desativar' : 'Ativar';
            
            echo "<tr>";
            echo "<td>{$empresa->id}</td>";
            echo "<td>{$empresa->nome_fantasia}</td>";
            echo "<td>{$status}</td>";
            echo "<td><button onclick=\"testToggle({$empresa->id}, {$new_status})\" style='padding: 8px 12px; cursor: pointer; background: #007cba; color: white; border: none; border-radius: 4px;'>{$action}</button></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "❌ Tabela não existe<br>";
}

echo "<div id='test-result' style='margin: 20px 0; padding: 15px; border-radius: 5px; display: none;'></div>";

echo "</div>";
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Configurar variáveis
window.carDriveAjax = {
    ajax_url: '/wp-admin/admin-ajax.php',
    nonce: '<?php echo wp_create_nonce("car_drive_nonce"); ?>'
};

function testToggle(empresaId, newStatus) {
    const action = newStatus ? 'ativar' : 'desativar';
    
    if (!confirm(`Testar ${action} empresa ID ${empresaId}?`)) {
        return;
    }
    
    const button = event.target;
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = 'Testando...';
    
    showResult('🔄 Enviando requisição...', 'info');
    
    jQuery.ajax({
        url: window.carDriveAjax.ajax_url,
        type: 'POST',
        data: {
            action: 'car_drive_toggle_empresa_status',
            nonce: window.carDriveAjax.nonce,
            empresa_id: empresaId,
            status: newStatus
        },
        success: function(response) {
            console.log('Resposta:', response);
            
            if (response.success) {
                showResult('✅ SUCESSO: ' + response.data.message, 'success');
                
                // Recarregar após 2 segundos
                setTimeout(function() {
                    location.reload();
                }, 2000);
            } else {
                showResult('❌ ERRO: ' + (response.data?.message || response.data || 'Erro desconhecido'), 'error');
                button.disabled = false;
                button.innerHTML = originalText;
            }
        },
        error: function(xhr, status, error) {
            console.error('Erro:', {xhr, status, error});
            
            let errorMessage = `Erro ${xhr.status}: `;
            if (xhr.status === 403) {
                errorMessage += 'Acesso negado';
            } else if (xhr.status === 404) {
                errorMessage += 'Handler não encontrado';
            } else if (xhr.status === 500) {
                errorMessage += 'Erro interno do servidor';
            } else {
                errorMessage += 'Erro de conexão';
            }
            
            showResult('❌ ' + errorMessage, 'error');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    });
}

function showResult(message, type) {
    const resultDiv = document.getElementById('test-result');
    
    const colors = {
        success: {bg: '#d4edda', color: '#155724', border: '#c3e6cb'},
        error: {bg: '#f8d7da', color: '#721c24', border: '#f5c6cb'},
        info: {bg: '#d1ecf1', color: '#0c5460', border: '#bee5eb'}
    };
    
    const style = colors[type] || colors.info;
    
    resultDiv.style.background = style.bg;
    resultDiv.style.color = style.color;
    resultDiv.style.border = `1px solid ${style.border}`;
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = message;
}
</script>

<style>
table {
    margin: 15px 0;
}
th, td {
    text-align: center;
    padding: 8px;
}
th {
    background: #f0f0f0;
    font-weight: bold;
}
button:hover {
    transform: scale(1.05);
}
</style>

<?php
echo "<hr>";
echo "<h3>📋 Instruções:</h3>";
echo "<ol>";
echo "<li>Verifique se todos os itens acima têm ✅</li>";
echo "<li>Use os botões de teste na tabela</li>";
echo "<li>Veja o resultado no painel abaixo</li>";
echo "<li>Teste também na página real de empresas</li>";
echo "<li><strong>Remova este arquivo após os testes</strong></li>";
echo "</ol>";
?>
