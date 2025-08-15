<?php
/**
 * Car Drive Management - Teste de Funcionalidade Ativar/Desativar
 * Execute este arquivo para verificar se tudo está funcionando
 */

// Include WordPress
$wp_load_path = dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php';
if (file_exists($wp_load_path)) {
    require_once $wp_load_path;
} else {
    die('WordPress não encontrado. Verifique o caminho.');
}

echo "<h2>🚗 Car Drive Management - Teste Ativar/Desativar Empresa</h2>";

// 1. Verificar se o handler AJAX existe
echo "<h3>1. Verificação do Handler AJAX</h3>";
if (has_action('wp_ajax_car_drive_toggle_empresa_status')) {
    echo "✅ Handler AJAX 'car_drive_toggle_empresa_status' registrado<br>";
} else {
    echo "❌ Handler AJAX 'car_drive_toggle_empresa_status' NÃO encontrado<br>";
}

// 2. Verificar permissões do usuário atual
echo "<h3>2. Verificação de Permissões</h3>";
if (is_user_logged_in()) {
    $user = wp_get_current_user();
    echo "👤 Usuário logado: " . $user->display_name . " (ID: " . $user->ID . ")<br>";
    
    $permissions = [
        'manage_options' => 'Gerenciar opções (Admin)',
        'car_drive_full_access' => 'Acesso total Car Drive',
        'car_drive_limited_access' => 'Acesso limitado Car Drive'
    ];
    
    foreach ($permissions as $cap => $desc) {
        if (current_user_can($cap)) {
            echo "✅ $desc ($cap)<br>";
        } else {
            echo "❌ $desc ($cap)<br>";
        }
    }
} else {
    echo "❌ Nenhum usuário logado<br>";
}

// 3. Verificar se a tabela existe
echo "<h3>3. Verificação da Tabela</h3>";
global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_empresas';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;

if ($table_exists) {
    echo "✅ Tabela '$table_name' existe<br>";
    
    // Contar empresas
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    echo "📊 Total de empresas: $count<br>";
    
    // Listar algumas empresas
    $empresas = $wpdb->get_results("SELECT id, nome_fantasia, ativo FROM $table_name LIMIT 5");
    if ($empresas) {
        echo "<h4>Empresas de exemplo:</h4>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Nome</th><th>Status</th><th>Ação de Teste</th></tr>";
        foreach ($empresas as $empresa) {
            $status = $empresa->ativo ? 'Ativa' : 'Inativa';
            $new_status = $empresa->ativo ? 0 : 1;
            $action = $empresa->ativo ? 'desativar' : 'ativar';
            
            echo "<tr>";
            echo "<td>{$empresa->id}</td>";
            echo "<td>{$empresa->nome_fantasia}</td>";
            echo "<td>{$status}</td>";
            echo "<td><button onclick=\"testToggle({$empresa->id}, {$new_status})\" style=\"padding: 5px 10px; cursor: pointer;\">Testar {$action}</button></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "❌ Tabela '$table_name' NÃO existe<br>";
}

// 4. Verificar scripts carregados
echo "<h3>4. Scripts e Estilos</h3>";
global $wp_scripts, $wp_styles;

$scripts_to_check = [
    'jquery' => 'jQuery',
    'car-drive-main' => 'Car Drive Main JS',
    'car-drive-upload' => 'Car Drive Upload JS'
];

foreach ($scripts_to_check as $handle => $name) {
    if (wp_script_is($handle, 'registered')) {
        echo "✅ $name registrado<br>";
    } else {
        echo "❌ $name NÃO registrado<br>";
    }
}

// 5. JavaScript de teste
echo "<h3>5. Teste Interativo</h3>";
echo "<div id='test-result' style='margin: 1rem 0; padding: 1rem; border-radius: 5px; display: none;'></div>";
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Simular variáveis do WordPress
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
    
    showTestResult('Enviando requisição...', 'info');
    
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
            console.log('Resposta completa:', response);
            
            if (response.success) {
                showTestResult('✅ SUCESSO: ' + response.data.message, 'success');
                
                // Atualizar a página após 2 segundos
                setTimeout(function() {
                    location.reload();
                }, 2000);
            } else {
                showTestResult('❌ ERRO: ' + (response.data?.message || response.data || 'Erro desconhecido'), 'error');
                button.disabled = false;
                button.innerHTML = originalText;
            }
        },
        error: function(xhr, status, error) {
            console.error('Erro AJAX:', {xhr, status, error});
            
            let errorMessage = `Erro ${xhr.status}: `;
            if (xhr.status === 403) {
                errorMessage += 'Acesso negado (verifique permissões)';
            } else if (xhr.status === 404) {
                errorMessage += 'Handler AJAX não encontrado';
            } else if (xhr.status === 500) {
                errorMessage += 'Erro interno do servidor';
            } else {
                errorMessage += 'Erro de conexão';
            }
            
            showTestResult('❌ ' + errorMessage, 'error');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    });
}

function showTestResult(message, type) {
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

<?php
echo "<h3>6. Instruções de Uso</h3>";
echo "<ol>";
echo "<li><strong>Teste interativo:</strong> Use os botões na tabela acima para testar</li>";
echo "<li><strong>Verificar console:</strong> Abra F12 > Console para ver logs detalhados</li>";
echo "<li><strong>Verificar network:</strong> F12 > Network para ver requisições AJAX</li>";
echo "<li><strong>Testar permissões:</strong> Faça logout/login para testar diferentes usuários</li>";
echo "</ol>";

echo "<h3>7. Solução de Problemas</h3>";
echo "<ul>";
echo "<li><strong>Handler não encontrado:</strong> Verifique se o arquivo ajax-handlers.php está sendo carregado</li>";
echo "<li><strong>Erro de permissão:</strong> Verifique as capacidades do usuário</li>";
echo "<li><strong>Erro 500:</strong> Verifique logs do PHP/WordPress</li>";
echo "<li><strong>AJAX não funciona:</strong> Verifique se jQuery está carregado</li>";
echo "</ul>";

echo "<hr>";
echo "<p><em>Teste executado em: " . date('d/m/Y H:i:s') . "</em></p>";
echo "<p><strong>⚠️ Remova este arquivo após os testes por segurança.</strong></p>";
?>
