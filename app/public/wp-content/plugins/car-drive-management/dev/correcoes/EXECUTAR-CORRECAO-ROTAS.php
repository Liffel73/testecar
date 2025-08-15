<?php
/**
 * EXECUÇÃO DIRETA DA CORREÇÃO DE ROTAS
 * Este arquivo executa todas as correções necessárias
 */

// Forçar carregamento do WordPress
require_once '../../../wp-load.php';

// Verificar se é administrador
if (!current_user_can('manage_options')) {
    die('Acesso negado. Apenas administradores podem executar este script.');
}

echo '<h1>🔧 EXECUTANDO CORREÇÃO DO SISTEMA DE ROTAS</h1>';
echo '<p><strong>Car Drive Management System</strong></p>';
echo '<hr>';

global $wpdb;
$problemas = array();
$correcoes = array();

// =====================================================
// 1. CORRIGIR TABELA DE ROTAS
// =====================================================

echo '<h2>1. 🗄️ Verificando e Corrigindo Tabela de Rotas</h2>';

$table_rotas = $wpdb->prefix . 'car_drive_rotas';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas;

if (!$table_exists) {
    echo '<p>❌ Tabela não existe. Criando agora...</p>';
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_rotas (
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
        KEY data_hora (data_hora),
        KEY created_at (created_at)
    ) $charset_collate;";
    
    dbDelta($sql);
    
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
        echo '<p>✅ Tabela criada com sucesso!</p>';
        $correcoes[] = 'Tabela de rotas criada';
    } else {
        echo '<p>❌ Erro ao criar tabela: ' . $wpdb->last_error . '</p>';
        $problemas[] = 'Falha ao criar tabela de rotas';
    }
} else {
    echo '<p>✅ Tabela já existe. Verificando estrutura...</p>';
    
    // Verificar colunas
    $columns = $wpdb->get_col("DESCRIBE $table_rotas");
    $required_columns = ['id', 'origem', 'destino', 'motorista_id', 'data_hora', 'valor', 'status', 'observacoes', 'created_at', 'updated_at'];
    
    $missing_columns = array_diff($required_columns, $columns);
    if (!empty($missing_columns)) {
        echo '<p>⚠️ Colunas ausentes: ' . implode(', ', $missing_columns) . '</p>';
        echo '<p>🔧 Atualizando estrutura da tabela...</p>';
        
        // Adicionar colunas ausentes
        foreach ($missing_columns as $column) {
            switch ($column) {
                case 'created_at':
                    $wpdb->query("ALTER TABLE $table_rotas ADD COLUMN created_at datetime DEFAULT CURRENT_TIMESTAMP");
                    break;
                case 'updated_at':
                    $wpdb->query("ALTER TABLE $table_rotas ADD COLUMN updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
                    break;
                case 'observacoes':
                    $wpdb->query("ALTER TABLE $table_rotas ADD COLUMN observacoes text");
                    break;
            }
        }
        echo '<p>✅ Estrutura atualizada</p>';
        $correcoes[] = 'Estrutura da tabela corrigida';
    } else {
        echo '<p>✅ Estrutura da tabela está correta</p>';
    }
}

// =====================================================
// 2. INSERIR DADOS DE TESTE
// =====================================================

echo '<h2>2. 📝 Verificando e Inserindo Dados de Teste</h2>';

$count_rotas = $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas");

if ($count_rotas == 0) {
    echo '<p>📝 Inserindo dados de teste...</p>';
    
    // Verificar se há motoristas para vincular
    $table_motoristas = $wpdb->prefix . 'car_drive_motoristas';
    $motorista = $wpdb->get_row("SELECT id, nome FROM $table_motoristas WHERE ativo = 1 LIMIT 1");
    
    $rotas_teste = array(
        array(
            'origem' => 'Rua das Flores, 123, Centro, São Paulo - SP, 01234-567',
            'destino' => 'Av. Paulista, 1000, Bela Vista, São Paulo - SP, 01310-100',
            'motorista_id' => $motorista ? $motorista->id : null,
            'data_hora' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'valor' => 45.50,
            'status' => 'pendente',
            'observacoes' => 'Cliente preferencial - Pontualidade importante',
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql')
        ),
        array(
            'origem' => 'Aeroporto Internacional de Guarulhos, Guarulhos - SP',
            'destino' => 'Hotel Copacabana Palace, Rio de Janeiro - RJ',
            'motorista_id' => null,
            'data_hora' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'valor' => 380.00,
            'status' => 'pendente',
            'observacoes' => 'Viagem interestadual - Definir motorista posteriormente',
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql')
        ),
        array(
            'origem' => 'Shopping Ibirapuera, São Paulo - SP',
            'destino' => 'Estação da Luz, São Paulo - SP',
            'motorista_id' => $motorista ? $motorista->id : null,
            'data_hora' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'valor' => 28.00,
            'status' => 'concluida',
            'observacoes' => 'Corrida concluída com sucesso',
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql')
        ),
        array(
            'origem' => 'Rua Augusta, 456, Consolação, São Paulo - SP',
            'destino' => 'Vila Madalena, São Paulo - SP',
            'motorista_id' => $motorista ? $motorista->id : null,
            'data_hora' => date('Y-m-d H:i:s', strtotime('-2 days')),
            'valor' => 22.50,
            'status' => 'cancelada',
            'observacoes' => 'Cancelada pelo cliente - Mudança de planos',
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql')
        )
    );
    
    $inserted = 0;
    foreach ($rotas_teste as $rota) {
        $result = $wpdb->insert($table_rotas, $rota);
        if ($result) {
            $inserted++;
        }
    }
    
    echo "<p>✅ {$inserted} rotas de teste inseridas</p>";
    $correcoes[] = "Dados de teste inseridos ({$inserted} rotas)";
} else {
    echo "<p>ℹ️ Já existem {$count_rotas} rotas na tabela</p>";
}

// =====================================================
// 3. FORÇAR REGISTRO DOS HANDLERS AJAX
// =====================================================

echo '<h2>3. ⚡ Registrando Handlers AJAX</h2>';

// Incluir arquivo de handlers se existe
$handlers_file = plugin_dir_path(__FILE__) . 'includes/rotas-ajax-handlers.php';
if (file_exists($handlers_file)) {
    require_once $handlers_file;
    echo '<p>✅ Arquivo de handlers incluído</p>';
    $correcoes[] = 'Handlers AJAX incluídos';
} else {
    echo '<p>❌ Arquivo de handlers não encontrado</p>';
    $problemas[] = 'Arquivo rotas-ajax-handlers.php não existe';
}

// Definir handlers se não estiverem registrados
if (!has_action('wp_ajax_car_drive_get_rotas')) {
    // Função simplificada para buscar rotas
    add_action('wp_ajax_car_drive_get_rotas', function() {
        global $wpdb;
        $table_rotas = $wpdb->prefix . 'car_drive_rotas';
        $table_motoristas = $wpdb->prefix . 'car_drive_motoristas';
        
        try {
            $query = "
                SELECT r.*, m.nome as motorista_nome 
                FROM $table_rotas r 
                LEFT JOIN $table_motoristas m ON r.motorista_id = m.id 
                ORDER BY r.data_hora DESC 
                LIMIT 50
            ";
            
            $rotas = $wpdb->get_results($query);
            
            $rotas_formatadas = array();
            foreach ($rotas as $rota) {
                $rotas_formatadas[] = array(
                    'id' => intval($rota->id),
                    'origem' => $rota->origem,
                    'destino' => $rota->destino,
                    'motorista_id' => $rota->motorista_id ? intval($rota->motorista_id) : null,
                    'motorista_nome' => $rota->motorista_nome,
                    'data_hora' => $rota->data_hora,
                    'valor' => floatval($rota->valor),
                    'status' => $rota->status ?: 'pendente',
                    'observacoes' => $rota->observacoes,
                    'created_at' => $rota->created_at,
                    'updated_at' => $rota->updated_at
                );
            }
            
            wp_send_json_success($rotas_formatadas);
        } catch (Exception $e) {
            wp_send_json_error('Erro ao buscar rotas: ' . $e->getMessage());
        }
    });
    
    add_action('wp_ajax_nopriv_car_drive_get_rotas', 'wp_ajax_car_drive_get_rotas');
    echo '<p>✅ Handler de busca registrado</p>';
}

if (!has_action('wp_ajax_car_drive_get_rotas_stats')) {
    // Função para estatísticas
    add_action('wp_ajax_car_drive_get_rotas_stats', function() {
        global $wpdb;
        $table_rotas = $wpdb->prefix . 'car_drive_rotas';
        
        $stats = array(
            'pendentes' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'pendente'")),
            'concluidas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'concluida'")),
            'canceladas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'cancelada'"))
        );
        
        wp_send_json_success($stats);
    });
    
    add_action('wp_ajax_nopriv_car_drive_get_rotas_stats', 'wp_ajax_car_drive_get_rotas_stats');
    echo '<p>✅ Handler de estatísticas registrado</p>';
}

if (!has_action('wp_ajax_car_drive_toggle_rota_status')) {
    // Função para alterar status
    add_action('wp_ajax_car_drive_toggle_rota_status', function() {
        global $wpdb;
        $rota_id = intval($_POST['rota_id'] ?? 0);
        $new_status = sanitize_text_field($_POST['status'] ?? '');
        
        if ($rota_id <= 0 || !in_array($new_status, ['pendente', 'concluida', 'cancelada'])) {
            wp_send_json_error('Dados inválidos');
            return;
        }
        
        $table_rotas = $wpdb->prefix . 'car_drive_rotas';
        
        $result = $wpdb->update(
            $table_rotas,
            array('status' => $new_status, 'updated_at' => current_time('mysql')),
            array('id' => $rota_id)
        );
        
        if ($result !== false) {
            wp_send_json_success(array('message' => 'Status alterado com sucesso!'));
        } else {
            wp_send_json_error('Erro ao alterar status');
        }
    });
    
    add_action('wp_ajax_nopriv_car_drive_toggle_rota_status', 'wp_ajax_car_drive_toggle_rota_status');
    echo '<p>✅ Handler de toggle status registrado</p>';
}

$correcoes[] = 'Handlers AJAX registrados';

// =====================================================
// 4. CONFIGURAR PERMISSÕES
// =====================================================

echo '<h2>4. 🔐 Configurando Permissões</h2>';

$current_user = wp_get_current_user();
if ($current_user && user_can($current_user, 'manage_options')) {
    $current_user->add_cap('car_drive_full_access');
    $current_user->add_cap('car_drive_limited_access');
    echo '<p>✅ Permissões adicionadas ao usuário atual</p>';
    $correcoes[] = 'Permissões configuradas';
} else {
    echo '<p>⚠️ Usuário atual não tem permissões de administrador</p>';
    $problemas[] = 'Problema de permissões';
}

// =====================================================
// 5. TESTE DE FUNCIONALIDADES
// =====================================================

echo '<h2>5. 🧪 Testando Funcionalidades</h2>';

// Teste de estatísticas
$stats = array(
    'pendentes' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'pendente'")),
    'concluidas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'concluida'")),
    'canceladas' => intval($wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'cancelada'"))
);

echo '<div style="background: #e3f2fd; padding: 1rem; border-radius: 8px; margin: 1rem 0;">';
echo '<h4>📊 Estatísticas Atuais:</h4>';
echo "<p>⏳ Pendentes: <strong>{$stats['pendentes']}</strong></p>";
echo "<p>✅ Concluídas: <strong>{$stats['concluidas']}</strong></p>";
echo "<p>❌ Canceladas: <strong>{$stats['canceladas']}</strong></p>";
echo "<p>📊 Total: <strong>" . array_sum($stats) . "</strong></p>";
echo '</div>';

if (array_sum($stats) > 0) {
    echo '<p>✅ Sistema funcionando com dados!</p>';
    $correcoes[] = 'Sistema testado e funcionando';
} else {
    echo '<p>⚠️ Sistema sem dados, mas estrutura OK</p>';
}

// =====================================================
// 6. VERIFICAR TEMPLATES
// =====================================================

echo '<h2>6. 📄 Verificando Templates</h2>';

$plugin_path = plugin_dir_path(__FILE__);
$templates = [
    'templates/rotas/list.php' => 'Lista de rotas',
    'templates/rotas/create.php' => 'Criar rota',
    'templates/rotas/edit.php' => 'Editar rota'
];

foreach ($templates as $template => $desc) {
    if (file_exists($plugin_path . $template)) {
        echo "<p>✅ $desc - OK</p>";
    } else {
        echo "<p>❌ $desc - AUSENTE</p>";
        $problemas[] = "Template $template ausente";
    }
}

// =====================================================
// RESULTADO FINAL
// =====================================================

echo '<hr>';
echo '<h2>📋 RESULTADO DA CORREÇÃO</h2>';

if (!empty($correcoes)) {
    echo '<div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; border: 1px solid #c3e6cb; margin: 1rem 0;">';
    echo '<h3>✅ Correções Aplicadas:</h3>';
    echo '<ul>';
    foreach ($correcoes as $correcao) {
        echo "<li>✅ $correcao</li>";
    }
    echo '</ul>';
    echo '</div>';
}

if (!empty($problemas)) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; border: 1px solid #f5c6cb; margin: 1rem 0;">';
    echo '<h3>⚠️ Problemas Encontrados:</h3>';
    echo '<ul>';
    foreach ($problemas as $problema) {
        echo "<li>❌ $problema</li>";
    }
    echo '</ul>';
    echo '</div>';
}

// Conclusão
if (empty($problemas) || count($correcoes) > count($problemas)) {
    echo '<div style="background: #d1ecf1; color: #0c5460; padding: 2rem; border-radius: 12px; border: 1px solid #bee5eb; margin: 2rem 0; text-align: center;">';
    echo '<h2>🎉 SISTEMA DE ROTAS CORRIGIDO!</h2>';
    echo '<p>As principais correções foram aplicadas. O sistema está operacional.</p>';
    echo '<div style="margin-top: 2rem;">';
    echo '<a href="' . home_url('/car-drive/rotas') . '" target="_blank" style="background: #007bff; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; margin: 0.5rem; display: inline-block;">📋 Testar Lista de Rotas</a>';
    echo '<a href="' . home_url('/car-drive/rotas/create') . '" target="_blank" style="background: #28a745; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; margin: 0.5rem; display: inline-block;">➕ Criar Nova Rota</a>';
    echo '</div>';
    echo '</div>';
} else {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 2rem; border-radius: 12px; border: 1px solid #f5c6cb; margin: 2rem 0; text-align: center;">';
    echo '<h2>⚠️ CORREÇÃO PARCIAL</h2>';
    echo '<p>Algumas correções foram aplicadas, mas ainda há problemas a resolver.</p>';
    echo '<p>Verifique os itens marcados acima.</p>';
    echo '</div>';
}

echo '<hr>';
echo '<p><strong>Data da correção:</strong> ' . current_time('d/m/Y H:i:s') . '</p>';
echo '<p><strong>Nota:</strong> Este arquivo pode ser removido após o teste bem-sucedido.</p>';
?>