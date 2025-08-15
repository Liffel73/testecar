<?php
/**
 * CRUD Handlers - Car Drive Management System
 * Handlers para Create, Read, Update e Delete de todos os módulos
 */

if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// EMPRESAS
// =====================================================

// Salvar Empresa (Create/Update)
add_action('wp_ajax_car_drive_save_empresa', 'car_drive_save_empresa');
function car_drive_save_empresa() {
    // Verificar permissões
    if (!current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    
    // Validar dados
    $errors = [];
    
    $razao_social = sanitize_text_field($_POST['razao_social'] ?? '');
    $nome_fantasia = sanitize_text_field($_POST['nome_fantasia'] ?? '');
    $cnpj = preg_replace('/\D/', '', $_POST['cnpj'] ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    
    if (empty($razao_social)) $errors['razao_social'] = 'Razão Social é obrigatória';
    if (empty($nome_fantasia)) $errors['nome_fantasia'] = 'Nome Fantasia é obrigatório';
    if (empty($cnpj) || strlen($cnpj) !== 14) $errors['cnpj'] = 'CNPJ inválido';
    if (empty($telefone)) $errors['telefone'] = 'Telefone é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(['errors' => $errors]);
    }
    
    // Preparar dados
    $data = [
        'razao_social' => $razao_social,
        'nome_fantasia' => $nome_fantasia,
        'cnpj' => $cnpj,
        'inscricao_estadual' => sanitize_text_field($_POST['inscricao_estadual'] ?? ''),
        'telefone' => $telefone,
        'email' => $email,
        'cep' => sanitize_text_field($_POST['cep'] ?? ''),
        'endereco' => sanitize_text_field($_POST['endereco'] ?? ''),
        'numero' => sanitize_text_field($_POST['numero'] ?? ''),
        'complemento' => sanitize_text_field($_POST['complemento'] ?? ''),
        'bairro' => sanitize_text_field($_POST['bairro'] ?? ''),
        'cidade' => sanitize_text_field($_POST['cidade'] ?? ''),
        'estado' => sanitize_text_field($_POST['estado'] ?? ''),
        'horario_funcionamento' => sanitize_textarea_field($_POST['horario_funcionamento'] ?? ''),
        'ativo' => intval($_POST['ativo'] ?? 1)
    ];
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id > 0) {
        // Update
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->update($table_name, $data, ['id' => $id]);
        $message = 'Empresa atualizada com sucesso';
    } else {
        // Insert
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->insert($table_name, $data);
        $id = $wpdb->insert_id;
        $message = 'Empresa cadastrada com sucesso';
    }
    
    if ($result === false) {
        wp_send_json_error('Erro ao salvar empresa: ' . $wpdb->last_error);
    }
    
    wp_send_json_success([
        'message' => $message,
        'id' => $id
    ]);
}

// Excluir Empresa
add_action('wp_ajax_car_drive_delete_empresa', 'car_drive_delete_empresa');
function car_drive_delete_empresa() {
    if (!current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    // Verificar se há motoristas vinculados
    $motoristas = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_motoristas WHERE empresa_id = %d",
        $id
    ));
    
    if ($motoristas > 0) {
        wp_send_json_error('Não é possível excluir empresa com motoristas vinculados');
    }
    
    $result = $wpdb->delete($wpdb->prefix . 'car_drive_empresas', ['id' => $id]);
    
    if ($result === false) {
        wp_send_json_error('Erro ao excluir empresa');
    }
    
    wp_send_json_success(['message' => 'Empresa excluída com sucesso']);
}

// =====================================================
// MOTORISTAS
// =====================================================

// Salvar Motorista
add_action('wp_ajax_car_drive_save_motorista', 'car_drive_save_motorista');
function car_drive_save_motorista() {
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_motoristas';
    
    // Validar dados
    $errors = [];
    
    $nome = sanitize_text_field($_POST['nome'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $cnh = sanitize_text_field($_POST['cnh'] ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    
    if (empty($nome)) $errors['nome'] = 'Nome é obrigatório';
    if (empty($cpf) || strlen($cpf) !== 11) $errors['cpf'] = 'CPF inválido';
    if (empty($cnh)) $errors['cnh'] = 'CNH é obrigatória';
    if (empty($telefone)) $errors['telefone'] = 'Telefone é obrigatório';
    if ($empresa_id <= 0) $errors['empresa_id'] = 'Empresa é obrigatória';
    
    if (!empty($errors)) {
        wp_send_json_error(['errors' => $errors]);
    }
    
    // Preparar dados
    $data = [
        'nome' => $nome,
        'cpf' => $cpf,
        'rg' => sanitize_text_field($_POST['rg'] ?? ''),
        'cnh' => $cnh,
        'categoria_cnh' => sanitize_text_field($_POST['categoria_cnh'] ?? ''),
        'validade_cnh' => sanitize_text_field($_POST['validade_cnh'] ?? ''),
        'telefone' => $telefone,
        'telefone_emergencia' => sanitize_text_field($_POST['telefone_emergencia'] ?? ''),
        'email' => sanitize_email($_POST['email'] ?? ''),
        'endereco' => sanitize_text_field($_POST['endereco'] ?? ''),
        'cidade' => sanitize_text_field($_POST['cidade'] ?? ''),
        'estado' => sanitize_text_field($_POST['estado'] ?? ''),
        'cep' => sanitize_text_field($_POST['cep'] ?? ''),
        'empresa_id' => $empresa_id,
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? ''),
        'ativo' => intval($_POST['ativo'] ?? 1)
    ];
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id > 0) {
        // Update
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->update($table_name, $data, ['id' => $id]);
        $message = 'Motorista atualizado com sucesso';
    } else {
        // Insert
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->insert($table_name, $data);
        $id = $wpdb->insert_id;
        $message = 'Motorista cadastrado com sucesso';
    }
    
    if ($result === false) {
        wp_send_json_error('Erro ao salvar motorista: ' . $wpdb->last_error);
    }
    
    wp_send_json_success([
        'message' => $message,
        'id' => $id
    ]);
}

// Excluir Motorista
add_action('wp_ajax_car_drive_delete_motorista', 'car_drive_delete_motorista');
function car_drive_delete_motorista() {
    if (!current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    // Verificar se há rotas vinculadas
    $rotas = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_rotas WHERE motorista_id = %d",
        $id
    ));
    
    if ($rotas > 0) {
        wp_send_json_error('Não é possível excluir motorista com rotas vinculadas');
    }
    
    $result = $wpdb->delete($wpdb->prefix . 'car_drive_motoristas', ['id' => $id]);
    
    if ($result === false) {
        wp_send_json_error('Erro ao excluir motorista');
    }
    
    wp_send_json_success(['message' => 'Motorista excluído com sucesso']);
}

// =====================================================
// VEÍCULOS
// =====================================================

// Salvar Veículo
add_action('wp_ajax_car_drive_save_veiculo', 'car_drive_save_veiculo');
function car_drive_save_veiculo() {
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_veiculos';
    
    // Validar dados
    $errors = [];
    
    $placa = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $_POST['placa'] ?? ''));
    $marca = sanitize_text_field($_POST['marca'] ?? '');
    $modelo = sanitize_text_field($_POST['modelo'] ?? '');
    $ano = intval($_POST['ano'] ?? 0);
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    
    if (empty($placa) || strlen($placa) !== 7) $errors['placa'] = 'Placa inválida';
    if (empty($marca)) $errors['marca'] = 'Marca é obrigatória';
    if (empty($modelo)) $errors['modelo'] = 'Modelo é obrigatório';
    if ($ano < 1900 || $ano > date('Y') + 1) $errors['ano'] = 'Ano inválido';
    if ($empresa_id <= 0) $errors['empresa_id'] = 'Empresa é obrigatória';
    
    if (!empty($errors)) {
        wp_send_json_error(['errors' => $errors]);
    }
    
    // Preparar dados
    $data = [
        'placa' => $placa,
        'marca' => $marca,
        'modelo' => $modelo,
        'ano' => $ano,
        'cor' => sanitize_text_field($_POST['cor'] ?? ''),
        'chassi' => sanitize_text_field($_POST['chassi'] ?? ''),
        'renavam' => sanitize_text_field($_POST['renavam'] ?? ''),
        'capacidade_passageiros' => intval($_POST['capacidade_passageiros'] ?? 0),
        'tipo_combustivel' => sanitize_text_field($_POST['tipo_combustivel'] ?? ''),
        'km_atual' => intval($_POST['km_atual'] ?? 0),
        'empresa_id' => $empresa_id,
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? ''),
        'status' => sanitize_text_field($_POST['status'] ?? 'ativo')
    ];
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id > 0) {
        // Update
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->update($table_name, $data, ['id' => $id]);
        $message = 'Veículo atualizado com sucesso';
    } else {
        // Insert
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->insert($table_name, $data);
        $id = $wpdb->insert_id;
        $message = 'Veículo cadastrado com sucesso';
    }
    
    if ($result === false) {
        wp_send_json_error('Erro ao salvar veículo: ' . $wpdb->last_error);
    }
    
    wp_send_json_success([
        'message' => $message,
        'id' => $id
    ]);
}

// Excluir Veículo
add_action('wp_ajax_car_drive_delete_veiculo', 'car_drive_delete_veiculo');
function car_drive_delete_veiculo() {
    if (!current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    // Verificar se há rotas vinculadas
    $rotas = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_rotas WHERE veiculo_id = %d",
        $id
    ));
    
    if ($rotas > 0) {
        wp_send_json_error('Não é possível excluir veículo com rotas vinculadas');
    }
    
    $result = $wpdb->delete($wpdb->prefix . 'car_drive_veiculos', ['id' => $id]);
    
    if ($result === false) {
        wp_send_json_error('Erro ao excluir veículo');
    }
    
    wp_send_json_success(['message' => 'Veículo excluído com sucesso']);
}

// =====================================================
// PASSAGEIROS
// =====================================================

// Salvar Passageiro
add_action('wp_ajax_car_drive_save_passageiro', 'car_drive_save_passageiro');
function car_drive_save_passageiro() {
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    
    // Validar dados
    $errors = [];
    
    $nome = sanitize_text_field($_POST['nome'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');
    
    if (empty($nome)) $errors['nome'] = 'Nome é obrigatório';
    if (empty($cpf) || strlen($cpf) !== 11) $errors['cpf'] = 'CPF inválido';
    if (empty($telefone)) $errors['telefone'] = 'Telefone é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(['errors' => $errors]);
    }
    
    // Preparar dados
    $data = [
        'nome' => $nome,
        'cpf' => $cpf,
        'rg' => sanitize_text_field($_POST['rg'] ?? ''),
        'data_nascimento' => sanitize_text_field($_POST['data_nascimento'] ?? ''),
        'telefone' => $telefone,
        'telefone_emergencia' => sanitize_text_field($_POST['telefone_emergencia'] ?? ''),
        'email' => sanitize_email($_POST['email'] ?? ''),
        'endereco' => sanitize_text_field($_POST['endereco'] ?? ''),
        'cidade' => sanitize_text_field($_POST['cidade'] ?? ''),
        'estado' => sanitize_text_field($_POST['estado'] ?? ''),
        'cep' => sanitize_text_field($_POST['cep'] ?? ''),
        'empresa_id' => intval($_POST['empresa_id'] ?? 0),
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? ''),
        'ativo' => intval($_POST['ativo'] ?? 1)
    ];
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id > 0) {
        // Update
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->update($table_name, $data, ['id' => $id]);
        $message = 'Passageiro atualizado com sucesso';
    } else {
        // Insert
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->insert($table_name, $data);
        $id = $wpdb->insert_id;
        $message = 'Passageiro cadastrado com sucesso';
    }
    
    if ($result === false) {
        wp_send_json_error('Erro ao salvar passageiro: ' . $wpdb->last_error);
    }
    
    wp_send_json_success([
        'message' => $message,
        'id' => $id
    ]);
}

// Excluir Passageiro
add_action('wp_ajax_car_drive_delete_passageiro', 'car_drive_delete_passageiro');
function car_drive_delete_passageiro() {
    if (!current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $result = $wpdb->delete($wpdb->prefix . 'car_drive_passageiros', ['id' => $id]);
    
    if ($result === false) {
        wp_send_json_error('Erro ao excluir passageiro');
    }
    
    wp_send_json_success(['message' => 'Passageiro excluído com sucesso']);
}

// =====================================================
// ROTAS
// =====================================================

// Salvar Rota
add_action('wp_ajax_car_drive_save_rota', 'car_drive_save_rota');
function car_drive_save_rota() {
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Validar dados
    $errors = [];
    
    $origem = sanitize_text_field($_POST['origem'] ?? '');
    $destino = sanitize_text_field($_POST['destino'] ?? '');
    $data_viagem = sanitize_text_field($_POST['data_viagem'] ?? '');
    $hora_saida = sanitize_text_field($_POST['hora_saida'] ?? '');
    $motorista_id = intval($_POST['motorista_id'] ?? 0);
    $veiculo_id = intval($_POST['veiculo_id'] ?? 0);
    
    if (empty($origem)) $errors['origem'] = 'Origem é obrigatória';
    if (empty($destino)) $errors['destino'] = 'Destino é obrigatório';
    if (empty($data_viagem)) $errors['data_viagem'] = 'Data da viagem é obrigatória';
    if (empty($hora_saida)) $errors['hora_saida'] = 'Hora de saída é obrigatória';
    if ($motorista_id <= 0) $errors['motorista_id'] = 'Motorista é obrigatório';
    if ($veiculo_id <= 0) $errors['veiculo_id'] = 'Veículo é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(['errors' => $errors]);
    }
    
    // Preparar dados
    $data = [
        'origem' => $origem,
        'destino' => $destino,
        'data_viagem' => $data_viagem,
        'hora_saida' => $hora_saida,
        'hora_chegada_prevista' => sanitize_text_field($_POST['hora_chegada_prevista'] ?? ''),
        'motorista_id' => $motorista_id,
        'veiculo_id' => $veiculo_id,
        'passageiros' => sanitize_textarea_field($_POST['passageiros'] ?? ''),
        'km_inicial' => intval($_POST['km_inicial'] ?? 0),
        'km_final' => intval($_POST['km_final'] ?? 0),
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? ''),
        'status' => sanitize_text_field($_POST['status'] ?? 'agendada')
    ];
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id > 0) {
        // Update
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->update($table_name, $data, ['id' => $id]);
        $message = 'Rota atualizada com sucesso';
    } else {
        // Insert
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->insert($table_name, $data);
        $id = $wpdb->insert_id;
        $message = 'Rota cadastrada com sucesso';
    }
    
    if ($result === false) {
        wp_send_json_error('Erro ao salvar rota: ' . $wpdb->last_error);
    }
    
    wp_send_json_success([
        'message' => $message,
        'id' => $id
    ]);
}

// Excluir Rota
add_action('wp_ajax_car_drive_delete_rota', 'car_drive_delete_rota');
function car_drive_delete_rota() {
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $result = $wpdb->delete($wpdb->prefix . 'car_drive_rotas', ['id' => $id]);
    
    if ($result === false) {
        wp_send_json_error('Erro ao excluir rota');
    }
    
    wp_send_json_success(['message' => 'Rota excluída com sucesso']);
}

// =====================================================
// ORÇAMENTOS
// =====================================================

// Salvar Orçamento
add_action('wp_ajax_car_drive_save_orcamento', 'car_drive_save_orcamento');
function car_drive_save_orcamento() {
    if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_orcamentos';
    
    // Validar dados
    $errors = [];
    
    $cliente_nome = sanitize_text_field($_POST['cliente_nome'] ?? '');
    $descricao = sanitize_textarea_field($_POST['descricao'] ?? '');
    $valor_total = floatval($_POST['valor_total'] ?? 0);
    
    if (empty($cliente_nome)) $errors['cliente_nome'] = 'Nome do cliente é obrigatório';
    if (empty($descricao)) $errors['descricao'] = 'Descrição é obrigatória';
    if ($valor_total <= 0) $errors['valor_total'] = 'Valor deve ser maior que zero';
    
    if (!empty($errors)) {
        wp_send_json_error(['errors' => $errors]);
    }
    
    // Gerar número do orçamento
    if (empty($_POST['id'])) {
        $year = date('Y');
        $last_number = $wpdb->get_var($wpdb->prepare(
            "SELECT MAX(CAST(SUBSTRING_INDEX(numero, '-', -1) AS UNSIGNED)) 
             FROM {$table_name} 
             WHERE numero LIKE %s",
            "ORC-{$year}-%"
        ));
        $next_number = ($last_number ?: 0) + 1;
        $numero = sprintf("ORC-%s-%03d", $year, $next_number);
    }
    
    // Preparar dados
    $data = [
        'cliente_nome' => $cliente_nome,
        'cliente_cpf_cnpj' => sanitize_text_field($_POST['cliente_cpf_cnpj'] ?? ''),
        'cliente_telefone' => sanitize_text_field($_POST['cliente_telefone'] ?? ''),
        'cliente_email' => sanitize_email($_POST['cliente_email'] ?? ''),
        'descricao' => $descricao,
        'itens' => sanitize_textarea_field($_POST['itens'] ?? ''),
        'valor_total' => $valor_total,
        'validade_dias' => intval($_POST['validade_dias'] ?? 30),
        'forma_pagamento' => sanitize_text_field($_POST['forma_pagamento'] ?? ''),
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? ''),
        'status' => sanitize_text_field($_POST['status'] ?? 'pendente')
    ];
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id > 0) {
        // Update
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->update($table_name, $data, ['id' => $id]);
        $message = 'Orçamento atualizado com sucesso';
    } else {
        // Insert
        $data['numero'] = $numero;
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $result = $wpdb->insert($table_name, $data);
        $id = $wpdb->insert_id;
        $message = 'Orçamento cadastrado com sucesso';
    }
    
    if ($result === false) {
        wp_send_json_error('Erro ao salvar orçamento: ' . $wpdb->last_error);
    }
    
    wp_send_json_success([
        'message' => $message,
        'id' => $id
    ]);
}

// Excluir Orçamento
add_action('wp_ajax_car_drive_delete_orcamento', 'car_drive_delete_orcamento');
function car_drive_delete_orcamento() {
    if (!current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $result = $wpdb->delete($wpdb->prefix . 'car_drive_orcamentos', ['id' => $id]);
    
    if ($result === false) {
        wp_send_json_error('Erro ao excluir orçamento');
    }
    
    wp_send_json_success(['message' => 'Orçamento excluído com sucesso']);
}

// =====================================================
// FUNÇÕES AUXILIARES
// =====================================================

// Buscar empresas para select
add_action('wp_ajax_car_drive_get_empresas_select', 'car_drive_get_empresas_select');
function car_drive_get_empresas_select() {
    global $wpdb;
    
    $empresas = $wpdb->get_results(
        "SELECT id, nome_fantasia, razao_social 
         FROM {$wpdb->prefix}car_drive_empresas 
         WHERE ativo = 1 
         ORDER BY nome_fantasia"
    );
    
    wp_send_json_success($empresas);
}

// Buscar motoristas para select
add_action('wp_ajax_car_drive_get_motoristas_select', 'car_drive_get_motoristas_select');
function car_drive_get_motoristas_select() {
    global $wpdb;
    
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    
    $where = "WHERE ativo = 1";
    if ($empresa_id > 0) {
        $where .= $wpdb->prepare(" AND empresa_id = %d", $empresa_id);
    }
    
    $motoristas = $wpdb->get_results(
        "SELECT id, nome, cnh 
         FROM {$wpdb->prefix}car_drive_motoristas 
         {$where}
         ORDER BY nome"
    );
    
    wp_send_json_success($motoristas);
}

// Buscar veículos para select
add_action('wp_ajax_car_drive_get_veiculos_select', 'car_drive_get_veiculos_select');
function car_drive_get_veiculos_select() {
    global $wpdb;
    
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    
    $where = "WHERE status = 'ativo'";
    if ($empresa_id > 0) {
        $where .= $wpdb->prepare(" AND empresa_id = %d", $empresa_id);
    }
    
    $veiculos = $wpdb->get_results(
        "SELECT id, placa, marca, modelo, capacidade_passageiros 
         FROM {$wpdb->prefix}car_drive_veiculos 
         {$where}
         ORDER BY placa"
    );
    
    wp_send_json_success($veiculos);
}

// Buscar passageiros para select
add_action('wp_ajax_car_drive_get_passageiros_select', 'car_drive_get_passageiros_select');
function car_drive_get_passageiros_select() {
    global $wpdb;
    
    $passageiros = $wpdb->get_results(
        "SELECT id, nome, cpf 
         FROM {$wpdb->prefix}car_drive_passageiros 
         WHERE ativo = 1 
         ORDER BY nome"
    );
    
    wp_send_json_success($passageiros);
}

// Validar CPF/CNPJ único
add_action('wp_ajax_car_drive_validate_cpf_cnpj', 'car_drive_validate_cpf_cnpj');
function car_drive_validate_cpf_cnpj() {
    global $wpdb;
    
    $value = preg_replace('/\D/', '', $_POST['value'] ?? '');
    $table = sanitize_text_field($_POST['table'] ?? '');
    $field = sanitize_text_field($_POST['field'] ?? '');
    $exclude_id = intval($_POST['exclude_id'] ?? 0);
    
    if (!in_array($table, ['empresas', 'motoristas', 'passageiros'])) {
        wp_send_json_error('Tabela inválida');
    }
    
    if (!in_array($field, ['cpf', 'cnpj'])) {
        wp_send_json_error('Campo inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_' . $table;
    
    $where = $wpdb->prepare("{$field} = %s", $value);
    if ($exclude_id > 0) {
        $where .= $wpdb->prepare(" AND id != %d", $exclude_id);
    }
    
    $exists = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name} WHERE {$where}");
    
    wp_send_json_success(['exists' => $exists > 0]);
}

// Buscar dados por CEP
add_action('wp_ajax_car_drive_buscar_cep', 'car_drive_buscar_cep');
add_action('wp_ajax_nopriv_car_drive_buscar_cep', 'car_drive_buscar_cep');
function car_drive_buscar_cep() {
    $cep = preg_replace('/\D/', '', $_POST['cep'] ?? '');
    
    if (strlen($cep) !== 8) {
        wp_send_json_error('CEP inválido');
    }
    
    // Buscar no ViaCEP
    $response = wp_remote_get("https://viacep.com.br/ws/{$cep}/json/");
    
    if (is_wp_error($response)) {
        wp_send_json_error('Erro ao buscar CEP');
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (isset($data['erro']) && $data['erro']) {
        wp_send_json_error('CEP não encontrado');
    }
    
    wp_send_json_success([
        'endereco' => $data['logradouro'] ?? '',
        'bairro' => $data['bairro'] ?? '',
        'cidade' => $data['localidade'] ?? '',
        'estado' => $data['uf'] ?? ''
    ]);
}
