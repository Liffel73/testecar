<?php
/**
 * CORREÇÃO DEFINITIVA DA TABELA DE ROTAS
 * Solução específica para o erro "Unknown column 'data_hora'"
 */

// Forçar carregamento do WordPress
require_once '../../../wp-load.php';

if (!current_user_can('manage_options')) {
    die('Acesso negado');
}

echo '<h1>🔧 CORREÇÃO DEFINITIVA - TABELA DE ROTAS</h1>';
echo '<hr>';

global $wpdb;

// =====================================================
// 1. ANÁLISE DETALHADA DA TABELA
// =====================================================

echo '<h2>1. 🔍 Análise Detalhada da Tabela</h2>';

$table_rotas = $wpdb->prefix . 'car_drive_rotas';

// Verificar se a tabela existe
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas;

if ($table_exists) {
    echo '<p>✅ Tabela existe</p>';
    
    // Mostrar estrutura atual
    $columns = $wpdb->get_results("SHOW COLUMNS FROM $table_rotas");
    echo '<h3>Estrutura Atual:</h3>';
    echo '<table border="1" style="border-collapse: collapse; margin: 1rem 0;">';
    echo '<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Chave</th><th>Padrão</th></tr>';
    foreach ($columns as $col) {
        echo "<tr><td>{$col->Field}</td><td>{$col->Type}</td><td>{$col->Null}</td><td>{$col->Key}</td><td>{$col->Default}</td></tr>";
    }
    echo '</table>';
    
    // Verificar colunas específicas
    $column_names = array_column($columns, 'Field');
    $required_columns = ['id', 'origem', 'destino', 'motorista_id', 'data_hora', 'valor', 'status', 'observacoes', 'created_at', 'updated_at'];
    
    echo '<h3>Verificação de Colunas:</h3>';
    foreach ($required_columns as $col) {
        $exists = in_array($col, $column_names);
        echo '<p>' . ($exists ? '✅' : '❌') . " $col</p>";
    }
    
} else {
    echo '<p>❌ Tabela não existe</p>';
}

// =====================================================
// 2. RECRIAÇÃO COMPLETA DA TABELA
// =====================================================

echo '<h2>2. 🗄️ Recriação Completa da Tabela</h2>';

// Fazer backup dos dados existentes
$backup_data = array();
if ($table_exists) {
    echo '<p>📦 Fazendo backup dos dados existentes...</p>';
    $backup_data = $wpdb->get_results("SELECT * FROM $table_rotas", ARRAY_A);
    echo '<p>📊 ' . count($backup_data) . ' registros salvos em backup</p>';
}

// Dropar tabela existente
if ($table_exists) {
    echo '<p>🗑️ Removendo tabela antiga...</p>';
    $wpdb->query("DROP TABLE IF EXISTS $table_rotas");
}

// Criar nova tabela com estrutura correta
echo '<p>🔨 Criando nova tabela...</p>';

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

// Verificar se foi criada corretamente
$new_table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas;

if ($new_table_exists) {
    echo '<p>✅ Nova tabela criada com sucesso!</p>';
    
    // Mostrar nova estrutura
    $new_columns = $wpdb->get_results("SHOW COLUMNS FROM $table_rotas");
    echo '<h3>Nova Estrutura:</h3>';
    echo '<table border="1" style="border-collapse: collapse; margin: 1rem 0;">';
    echo '<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Chave</th><th>Padrão</th></tr>';
    foreach ($new_columns as $col) {
        echo "<tr><td>{$col->Field}</td><td>{$col->Type}</td><td>{$col->Null}</td><td>{$col->Key}</td><td>{$col->Default}</td></tr>";
    }
    echo '</table>';
    
} else {
    echo '<p>❌ Erro ao criar nova tabela</p>';
    echo '<p>Erro MySQL: ' . $wpdb->last_error . '</p>';
}

// =====================================================
// 3. RESTAURAR DADOS DO BACKUP
// =====================================================

echo '<h2>3. 📦 Restaurando Dados do Backup</h2>';

if (!empty($backup_data) && $new_table_exists) {
    echo '<p>🔄 Restaurando dados do backup...</p>';
    
    $restored = 0;
    foreach ($backup_data as $row) {
        // Remover o ID para evitar conflitos
        unset($row['id']);
        
        // Garantir que data_hora existe
        if (!isset($row['data_hora']) || empty($row['data_hora'])) {
            $row['data_hora'] = current_time('mysql');
        }
        
        // Garantir campos obrigatórios
        $row['created_at'] = $row['created_at'] ?? current_time('mysql');
        $row['updated_at'] = current_time('mysql');
        
        $result = $wpdb->insert($table_rotas, $row);
        if ($result) {
            $restored++;
        }
    }
    
    echo "<p>✅ {$restored} registros restaurados do backup</p>";
} else {
    echo '<p>ℹ️ Nenhum dado para restaurar</p>';
}

// =====================================================
// 4. INSERIR DADOS DE TESTE
// =====================================================

echo '<h2>4. 📝 Inserindo Dados de Teste</h2>';

// Verificar se há motoristas
$table_motoristas = $wpdb->prefix . 'car_drive_motoristas';
$motorista = $wpdb->get_row("SELECT id, nome FROM $table_motoristas WHERE ativo = 1 LIMIT 1");

$rotas_teste = array(
    array(
        'origem' => 'Rua das Flores, 123, Centro, São Paulo - SP, 01234-567',
        'destino' => 'Av. Paulista, 1000, Bela Vista, São Paulo - SP, 01310-100',
        'motorista_id' => $motorista ? $motorista->id : null,
        'data_hora' => date('Y-m-d H:i:s', strtotime('+1 day 10:00')),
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
        'data_hora' => date('Y-m-d H:i:s', strtotime('+2 days 14:30')),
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
        'data_hora' => date('Y-m-d H:i:s', strtotime('-1 day 09:15')),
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
        'data_hora' => date('Y-m-d H:i:s', strtotime('-2 days 16:45')),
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
        echo "<p>✅ Rota inserida: {$rota['origem']} → {$rota['destino']}</p>";
    } else {
        echo "<p>❌ Erro ao inserir rota: " . $wpdb->last_error . "</p>";
    }
}

echo "<p><strong>✅ {$inserted} rotas de teste inseridas com sucesso!</strong></p>";

// =====================================================
// 5. TESTE FINAL
// =====================================================

echo '<h2>5. 🧪 Teste Final</h2>';

// Testar query básica
$test_query = "SELECT id, origem, destino, status, data_hora, valor FROM $table_rotas ORDER BY created_at DESC LIMIT 5";
$test_results = $wpdb->get_results($test_query);

if ($test_results) {
    echo '<p>✅ Teste de query bem-sucedido!</p>';
    echo '<h3>Últimas Rotas:</h3>';
    echo '<table border="1" style="border-collapse: collapse; margin: 1rem 0;">';
    echo '<tr><th>ID</th><th>Origem</th><th>Destino</th><th>Data/Hora</th><th>Status</th><th>Valor</th></tr>';
    foreach ($test_results as $rota) {
        $origem_short = strlen($rota->origem) > 40 ? substr($rota->origem, 0, 40) . '...' : $rota->origem;
        $destino_short = strlen($rota->destino) > 40 ? substr($rota->destino, 0, 40) . '...' : $rota->destino;
        echo "<tr>";
        echo "<td>{$rota->id}</td>";
        echo "<td>{$origem_short}</td>";
        echo "<td>{$destino_short}</td>";
        echo "<td>{$rota->data_hora}</td>";
        echo "<td>{$rota->status}</td>";
        echo "<td>R$ " . number_format($rota->valor, 2, ',', '.') . "</td>";
        echo "</tr>";
    }
    echo '</table>';
} else {
    echo '<p>❌ Erro no teste de query: ' . $wpdb->last_error . '</p>';
}

// Estatísticas finais
$stats = array(
    'total' => $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas"),
    'pendentes' => $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'pendente'"),
    'concluidas' => $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'concluida'"),
    'canceladas' => $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE status = 'cancelada'")
);

echo '<div style="background: #e3f2fd; padding: 1rem; border-radius: 8px; margin: 1rem 0;">';
echo '<h3>📊 Estatísticas Finais:</h3>';
echo "<p>📊 Total de rotas: <strong>{$stats['total']}</strong></p>";
echo "<p>⏳ Pendentes: <strong>{$stats['pendentes']}</strong></p>";
echo "<p>✅ Concluídas: <strong>{$stats['concluidas']}</strong></p>";
echo "<p>❌ Canceladas: <strong>{$stats['canceladas']}</strong></p>";
echo '</div>';

// =====================================================
// CONCLUSÃO
// =====================================================

echo '<hr>';
echo '<h2>🎉 CONCLUSÃO</h2>';

if ($stats['total'] > 0) {
    echo '<div style="background: #d4edda; color: #155724; padding: 2rem; border-radius: 12px; border: 1px solid #c3e6cb; margin: 2rem 0; text-align: center;">';
    echo '<h2>✅ TABELA CORRIGIDA COM SUCESSO!</h2>';
    echo '<p>A tabela foi recriada completamente e está funcionando.</p>';
    echo '<div style="margin-top: 2rem;">';
    echo '<a href="' . home_url('/car-drive/rotas') . '" target="_blank" style="background: #007bff; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; margin: 0.5rem; display: inline-block;">📋 Testar Lista de Rotas</a>';
    echo '<a href="' . home_url('/car-drive/rotas/create') . '" target="_blank" style="background: #28a745; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; margin: 0.5rem; display: inline-block;">➕ Criar Nova Rota</a>';
    echo '</div>';
    echo '</div>';
} else {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 2rem; border-radius: 12px; border: 1px solid #f5c6cb; margin: 2rem 0; text-align: center;">';
    echo '<h2>⚠️ PROBLEMA PERSISTENTE</h2>';
    echo '<p>A tabela foi criada mas ainda há problemas com os dados.</p>';
    echo '</div>';
}

echo '<p><strong>Data da correção:</strong> ' . current_time('d/m/Y H:i:s') . '</p>';
?>