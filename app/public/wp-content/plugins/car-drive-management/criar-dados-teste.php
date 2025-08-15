<?php
/**
 * SCRIPT DE CRIAÇÃO DE DADOS DE TESTE
 * Cria veículos e passageiros para testar o sistema
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

function car_drive_criar_dados_teste() {
    // Verificação flexível de permissão/nonce para rodar via frontend
    if (!is_user_logged_in() || !current_user_can('manage_options')) {
        if (defined('DOING_AJAX') && DOING_AJAX) { wp_send_json_error('Permissão negada'); } else { wp_die('Permissão negada'); }
        return;
    }
    global $wpdb;
    
    echo "<div style='background: #fff; padding: 2rem; margin: 1rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #007cba; margin-top: 0;'>🚗 CRIAÇÃO DE DADOS DE TESTE</h2>";
    
    // Verificar se há empresas para associar
    $empresas_table = $wpdb->prefix . 'car_drive_empresas';
    $empresas = $wpdb->get_results("SELECT id, nome_fantasia FROM $empresas_table WHERE ativo = 1 LIMIT 5");
    
    if (empty($empresas)) {
        echo "<div style='padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 4px; margin: 1rem 0;'>";
        echo "❌ <strong>Erro:</strong> Nenhuma empresa encontrada. Crie pelo menos uma empresa primeiro.";
        echo "</div>";
    echo "</div>";
    if (defined('DOING_AJAX') && DOING_AJAX) { wp_send_json_success(['html'=>ob_get_clean()]); } else { /* fall-through */ }
    }
    
    $empresa_id = $empresas[0]->id;
    echo "<div style='padding: 0.5rem; background: #d4edda; color: #155724; margin: 0.5rem 0; border-radius: 4px;'>";
    echo "✅ Usando empresa: <strong>{$empresas[0]->nome_fantasia}</strong> (ID: {$empresa_id})";
    echo "</div>";
    if (defined('DOING_AJAX') && DOING_AJAX) { wp_die(); }
    
    // 1. CRIAR VEÍCULOS
    echo "<h3>🚗 Criando Veículos de Teste:</h3>";
    
    $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
    $veiculos_columns = $wpdb->get_col("SHOW COLUMNS FROM $veiculos_table", 0) ?: [];
    
    $veiculos_teste = [
        [
            'empresa_id' => $empresa_id,
            'marca' => 'Volkswagen',
            'modelo' => 'Sprinter 415',
            'ano' => 2022,
            'placa' => 'ABC1234',
            'chassi' => '9BWAB07A5DP123456',
            'renavam' => '12345678901',
            'cor' => 'Branco',
            'capacidade' => 15,
            'capacidade_carga' => 1500.00,
            'tipo_combustivel' => 'Diesel',
            'consumo_medio' => 8.5,
            'data_aquisicao' => '2022-01-15',
            'valor_aquisicao' => 185000.00,
            'status' => 'ativo',
            'observacoes' => 'Veículo para transporte de passageiros - Van executiva',
            'documentos_vencimento' => '2025-01-15'
        ],
        [
            'empresa_id' => $empresa_id,
            'marca' => 'Mercedes-Benz',
            'modelo' => 'Sprinter 516',
            'ano' => 2023,
            'placa' => 'DEF5678',
            'chassi' => '8BWAB07A5EP789012',
            'renavam' => '98765432109',
            'cor' => 'Prata',
            'capacidade' => 19,
            'capacidade_carga' => 1800.00,
            'tipo_combustivel' => 'Diesel',
            'consumo_medio' => 9.2,
            'data_aquisicao' => '2023-03-20',
            'valor_aquisicao' => 220000.00,
            'status' => 'ativo',
            'observacoes' => 'Veículo premium para viagens executivas',
            'documentos_vencimento' => '2025-03-20'
        ],
        [
            'empresa_id' => $empresa_id,
            'marca' => 'Iveco',
            'modelo' => 'Daily 55C16',
            'ano' => 2021,
            'placa' => 'GHI9012',
            'chassi' => '93ZF041B0M1234567',
            'renavam' => '11122233445',
            'cor' => 'Azul',
            'capacidade' => 23,
            'capacidade_carga' => 2000.00,
            'tipo_combustivel' => 'Diesel',
            'consumo_medio' => 7.8,
            'data_aquisicao' => '2021-08-10',
            'valor_aquisicao' => 165000.00,
            'status' => 'ativo',
            'observacoes' => 'Micro-ônibus para rotas urbanas',
            'documentos_vencimento' => '2025-08-10'
        ],
        [
            'empresa_id' => $empresa_id,
            'marca' => 'Fiat',
            'modelo' => 'Ducato Minibus',
            'ano' => 2020,
            'placa' => 'JKL3456',
            'chassi' => '93W22A00205123456',
            'renavam' => '55566677889',
            'cor' => 'Cinza',
            'capacidade' => 16,
            'capacidade_carga' => 1200.00,
            'tipo_combustivel' => 'Diesel',
            'consumo_medio' => 9.8,
            'data_aquisicao' => '2020-12-05',
            'valor_aquisicao' => 145000.00,
            'status' => 'manutencao',
            'observacoes' => 'Em manutenção preventiva - Troca de embreagem',
            'documentos_vencimento' => '2024-12-05'
        ],
        [
            'empresa_id' => $empresa_id,
            'marca' => 'Toyota',
            'modelo' => 'Hiace',
            'ano' => 2019,
            'placa' => 'MNO7890',
            'chassi' => 'JTFHZ04J9K2123456',
            'renavam' => '99988877766',
            'cor' => 'Branco',
            'capacidade' => 12,
            'capacidade_carga' => 800.00,
            'tipo_combustivel' => 'Flex',
            'consumo_medio' => 11.2,
            'data_aquisicao' => '2019-07-22',
            'valor_aquisicao' => 125000.00,
            'status' => 'ativo',
            'observacoes' => 'Van compacta para grupos menores',
            'documentos_vencimento' => '2025-07-22'
        ]
    ];
    
    foreach ($veiculos_teste as $veiculo) {
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $veiculos_table WHERE placa = %s",
            $veiculo['placa']
        ));
        
        if (!$existing) {
            // Adaptar campos ao esquema atual da tabela
            $record = $veiculo;
            if (in_array('capacidade', $veiculos_columns) && !in_array('capacidade_passageiros', $veiculos_columns)) {
                if (isset($record['capacidade_passageiros'])) {
                    $record['capacidade'] = intval($record['capacidade_passageiros']);
                    unset($record['capacidade_passageiros']);
                }
            }
            // Remover quaisquer colunas inexistentes
            if (!empty($veiculos_columns)) {
                $record = array_intersect_key($record, array_flip($veiculos_columns));
            }
            $result = $wpdb->insert($veiculos_table, $record);
            if ($result) {
                echo "<div style='padding: 0.5rem; background: #d4edda; color: #155724; margin: 0.25rem 0; border-radius: 4px;'>";
                echo "✅ <strong>{$veiculo['marca']} {$veiculo['modelo']}</strong> - Placa: {$veiculo['placa']}";
                echo "</div>";
            } else {
                echo "<div style='padding: 0.5rem; background: #f8d7da; color: #721c24; margin: 0.25rem 0; border-radius: 4px;'>";
                echo "❌ Erro ao criar: {$veiculo['marca']} {$veiculo['modelo']} - {$wpdb->last_error}";
                echo "</div>";
            }
        } else {
            echo "<div style='padding: 0.5rem; background: #fff3cd; color: #856404; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "⚠️ <strong>{$veiculo['marca']} {$veiculo['modelo']}</strong> - Placa {$veiculo['placa']} já existe";
            echo "</div>";
        }
    }
    
    // 2. CRIAR PASSAGEIROS
    echo "<h3>👥 Criando Passageiros de Teste:</h3>";
    
    $passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
    
    $passageiros_teste = [
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Ana Silva Santos',
            'cpf' => '123.456.789-01',
            'telefone' => '(11) 98765-4321',
            'email' => 'ana.silva@email.com',
            'endereco' => 'Rua das Flores',
            'numero' => '123',
            'complemento' => 'Apto 45',
            'bairro' => 'Jardim das Rosas',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01234-567',
            'data_nascimento' => '1985-03-15',
            'observacoes' => 'Cliente VIP - Prefere assento da frente',
            'ativo' => 1
        ],
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Carlos Eduardo Oliveira',
            'cpf' => '987.654.321-09',
            'telefone' => '(11) 91234-5678',
            'email' => 'carlos.oliveira@email.com',
            'endereco' => 'Avenida Paulista',
            'numero' => '987',
            'complemento' => 'Sala 1201',
            'bairro' => 'Bela Vista',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01311-000',
            'data_nascimento' => '1978-11-22',
            'observacoes' => 'Executivo - Viagens frequentes para o aeroporto',
            'ativo' => 1
        ],
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Maria José Costa',
            'cpf' => '456.789.123-45',
            'telefone' => '(11) 95555-1234',
            'email' => 'maria.costa@email.com',
            'endereco' => 'Rua da Consolação',
            'numero' => '456',
            'complemento' => '',
            'bairro' => 'Consolação',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01302-001',
            'data_nascimento' => '1990-07-08',
            'observacoes' => 'Utiliza cadeira de rodas - Veículo adaptado necessário',
            'ativo' => 1
        ],
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Roberto Ferreira Lima',
            'cpf' => '789.123.456-78',
            'telefone' => '(11) 97777-8888',
            'email' => 'roberto.lima@email.com',
            'endereco' => 'Rua Augusta',
            'numero' => '789',
            'complemento' => 'Loja 12',
            'bairro' => 'Centro',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01305-100',
            'data_nascimento' => '1965-12-30',
            'observacoes' => 'Cliente idoso - Necessita auxílio para embarque',
            'ativo' => 1
        ],
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Fernanda Martins Souza',
            'cpf' => '321.654.987-32',
            'telefone' => '(11) 93333-4444',
            'email' => 'fernanda.souza@email.com',
            'endereco' => 'Alameda Santos',
            'numero' => '321',
            'complemento' => 'Apto 678',
            'bairro' => 'Cerqueira César',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01418-000',
            'data_nascimento' => '1992-05-18',
            'observacoes' => 'Estudante universitária - Viagens regulares',
            'ativo' => 1
        ],
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Pedro Henrique Alves',
            'cpf' => '654.321.098-76',
            'telefone' => '(11) 96666-7777',
            'email' => 'pedro.alves@email.com',
            'endereco' => 'Rua Vergueiro',
            'numero' => '654',
            'complemento' => 'Casa 2',
            'bairro' => 'Vila Mariana',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '04101-000',
            'data_nascimento' => '1988-09-12',
            'observacoes' => 'Funcionário de empresa parceira - Desconto corporativo',
            'ativo' => 1
        ],
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Luciana Ribeiro Gomes',
            'cpf' => '111.222.333-44',
            'telefone' => '(11) 94444-5555',
            'email' => 'luciana.gomes@email.com',
            'endereco' => 'Rua Oscar Freire',
            'numero' => '111',
            'complemento' => 'Cobertura',
            'bairro' => 'Jardins',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01426-001',
            'data_nascimento' => '1975-02-25',
            'observacoes' => 'Médica - Emergências podem alterar horários',
            'ativo' => 1
        ],
        [
            'empresa_id' => $empresa_id,
            'nome' => 'Marcos Antonio Silva',
            'cpf' => '555.666.777-88',
            'telefone' => '(11) 92222-3333',
            'email' => 'marcos.silva@email.com',
            'endereco' => 'Avenida Faria Lima',
            'numero' => '555',
            'complemento' => 'Andar 15',
            'bairro' => 'Itaim Bibi',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '04538-132',
            'data_nascimento' => '1980-08-03',
            'observacoes' => 'Advogado - Pontualidade extremamente importante',
            'ativo' => 1
        ]
    ];
    
    foreach ($passageiros_teste as $passageiro) {
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $passageiros_table WHERE cpf = %s",
            $passageiro['cpf']
        ));
        
        if (!$existing) {
            $result = $wpdb->insert($passageiros_table, $passageiro);
            if ($result) {
                echo "<div style='padding: 0.5rem; background: #d4edda; color: #155724; margin: 0.25rem 0; border-radius: 4px;'>";
                echo "✅ <strong>{$passageiro['nome']}</strong> - Tel: {$passageiro['telefone']}";
                echo "</div>";
            } else {
                echo "<div style='padding: 0.5rem; background: #f8d7da; color: #721c24; margin: 0.25rem 0; border-radius: 4px;'>";
                echo "❌ Erro ao criar: {$passageiro['nome']} - {$wpdb->last_error}";
                echo "</div>";
            }
        } else {
            echo "<div style='padding: 0.5rem; background: #fff3cd; color: #856404; margin: 0.25rem 0; border-radius: 4px;'>";
            echo "⚠️ <strong>{$passageiro['nome']}</strong> - CPF {$passageiro['cpf']} já existe";
            echo "</div>";
        }
    }
    
    // 3. ESTATÍSTICAS FINAIS
    echo "<h3>📊 Estatísticas dos Dados Criados:</h3>";
    
    $total_veiculos = $wpdb->get_var("SELECT COUNT(*) FROM $veiculos_table WHERE empresa_id = $empresa_id");
    $total_passageiros = $wpdb->get_var("SELECT COUNT(*) FROM $passageiros_table WHERE empresa_id = $empresa_id");
    $veiculos_ativos = $wpdb->get_var("SELECT COUNT(*) FROM $veiculos_table WHERE empresa_id = $empresa_id AND status = 'ativo'");
    $passageiros_ativos = $wpdb->get_var("SELECT COUNT(*) FROM $passageiros_table WHERE empresa_id = $empresa_id AND ativo = 1");
    
    echo "<div style='display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin: 1rem 0;'>";
    
    echo "<div style='padding: 1rem; background: linear-gradient(135deg, #007cba 0%, #005a87 100%); color: white; border-radius: 8px; text-align: center;'>";
    echo "<h4 style='margin: 0 0 0.5rem 0; color: white;'>🚗 VEÍCULOS</h4>";
    echo "<p style='margin: 0; font-size: 2rem; font-weight: bold;'>$total_veiculos</p>";
    echo "<small style='opacity: 0.9;'>$veiculos_ativos ativos</small>";
    echo "</div>";
    if (defined('DOING_AJAX') && DOING_AJAX) { wp_die(); }
    
    echo "<div style='padding: 1rem; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 8px; text-align: center;'>";
    echo "<h4 style='margin: 0 0 0.5rem 0; color: white;'>👥 PASSAGEIROS</h4>";
    echo "<p style='margin: 0; font-size: 2rem; font-weight: bold;'>$total_passageiros</p>";
    echo "<small style='opacity: 0.9;'>$passageiros_ativos ativos</small>";
    echo "</div>";
    if (defined('DOING_AJAX') && DOING_AJAX) { wp_die(); }
    
    echo "</div>";
    
    // 4. LINKS DE TESTE
    echo "<h3>🔗 Links para Testar:</h3>";
    
    $test_urls = [
        home_url('/car-drive/veiculos') => '🚗 Ver Lista de Veículos',
        home_url('/car-drive/passageiros') => '👥 Ver Lista de Passageiros',
        home_url('/car-drive/veiculos/create') => '➕ Criar Novo Veículo',
        home_url('/car-drive/passageiros/create') => '➕ Criar Novo Passageiro'
    ];
    
    echo "<div style='display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem; margin: 1rem 0;'>";
    foreach ($test_urls as $url => $description) {
        echo "<a href='$url' target='_blank' style='padding: 0.75rem; background: #e7f3ff; color: #004085; text-decoration: none; border-radius: 4px; border: 1px solid #b8daff; text-align: center; font-weight: 500;'>";
        echo "$description";
        echo "</a>";
    }
    echo "</div>";
    
    // 5. STATUS FINAL
    echo "<div style='padding: 2rem; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 8px; text-align: center; margin: 2rem 0;'>";
    echo "<h2 style='margin: 0 0 1rem 0; color: white;'>🎉 DADOS DE TESTE CRIADOS!</h2>";
    echo "<p style='margin: 0; font-size: 1.1rem;'>Sistema populado com <strong>$total_veiculos veículos</strong> e <strong>$total_passageiros passageiros</strong> para teste!</p>";
    echo "<p style='margin: 0.5rem 0 0 0; font-size: 0.9rem; opacity: 0.9;'>Agora você pode testar todas as funcionalidades!</p>";
    echo "</div>";
    
    echo "</div>";
}

// AJAX seguro (admin-ajax)
add_action('wp_ajax_car_drive_criar_dados_teste', 'car_drive_criar_dados_teste');
