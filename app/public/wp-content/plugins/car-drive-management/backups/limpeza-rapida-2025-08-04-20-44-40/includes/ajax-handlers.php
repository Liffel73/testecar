<?php
/**
 * AJAX Handlers corrigidos para Car Drive Management
 * Conecta as requisições AJAX com operações reais do banco de dados
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Incluir login handler
require_once __DIR__ . '/login-handler.php';

// =====================================================
// EMPRESAS - Handlers AJAX
// =====================================================

// Listar Empresas
add_action('wp_ajax_car_drive_get_empresas', 'car_drive_ajax_get_empresas');
add_action('wp_ajax_nopriv_car_drive_get_empresas', 'car_drive_ajax_get_empresas');

function car_drive_ajax_get_empresas() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de empresas não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        $empresas = $wpdb->get_results("
            SELECT id, razao_social, nome_fantasia, cnpj, telefone, email, 
                   cidade, estado, ativo as status, created_at, updated_at 
            FROM $table_name 
            ORDER BY nome_fantasia ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        // Formatar dados para o frontend
        $empresas_formatadas = array();
        foreach ($empresas as $empresa) {
            $empresas_formatadas[] = array(
                'id' => intval($empresa->id),
                'nome' => $empresa->nome_fantasia,
                'razao_social' => $empresa->razao_social,
                'cnpj' => $empresa->cnpj,
                'telefone' => $empresa->telefone,
                'email' => $empresa->email,
                'cidade' => $empresa->cidade,
                'estado' => $empresa->estado,
                'status' => $empresa->status ? 'ativo' : 'inativo',
                'created_at' => $empresa->created_at,
                'updated_at' => $empresa->updated_at
            );
        }
        
        wp_send_json_success($empresas_formatadas);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar empresas: ' . $e->getMessage());
    }
}

// Salvar Empresa (Create/Update)
add_action('wp_ajax_car_drive_save_empresa', 'car_drive_save_empresa_ajax');
function car_drive_save_empresa_ajax() {
    // Verificar permissões
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    // Verificar nonce se disponível
    if (isset($_POST['nonce']) && !wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Token de segurança inválido');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    
    // Validar dados obrigatórios
    $errors = array();
    
    $razao_social = sanitize_text_field($_POST['razao_social'] ?? '');
    $nome_fantasia = sanitize_text_field($_POST['nome_fantasia'] ?? '');
    $cnpj = preg_replace('/\D/', '', $_POST['cnpj'] ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    
    if (empty($razao_social)) $errors['razao_social'] = 'Razão Social é obrigatória';
    if (empty($nome_fantasia)) $errors['nome_fantasia'] = 'Nome Fantasia é obrigatório';
    if (empty($cnpj) || strlen($cnpj) !== 14) $errors['cnpj'] = 'CNPJ deve ter 14 dígitos';
    if (empty($telefone)) $errors['telefone'] = 'Telefone é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    // Preparar dados para inserção/atualização
    $data = array(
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
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            // Atualizar empresa existente
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Empresa atualizada com sucesso!';
        } else {
            // Criar nova empresa
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Empresa cadastrada com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar empresa: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/empresas')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// Excluir Empresa
add_action('wp_ajax_car_drive_delete_empresa', 'car_drive_delete_empresa_ajax');
function car_drive_delete_empresa_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    
    try {
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result === false) {
            wp_send_json_error('Erro ao excluir empresa: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Empresa não encontrada');
        }
        
        wp_send_json_success('Empresa excluída com sucesso!');
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// Buscar Empresa por ID
add_action('wp_ajax_car_drive_get_empresa', 'car_drive_get_empresa_ajax');
function car_drive_get_empresa_ajax() {
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    
    try {
        $empresa = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
        
        if (!$empresa) {
            wp_send_json_error('Empresa não encontrada');
        }
        
        wp_send_json_success($empresa);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar empresa: ' . $e->getMessage());
    }
}

// =====================================================
// MOTORISTAS - Handlers AJAX
// =====================================================

add_action('wp_ajax_car_drive_get_motoristas', 'car_drive_ajax_get_motoristas');
add_action('wp_ajax_nopriv_car_drive_get_motoristas', 'car_drive_ajax_get_motoristas');

function car_drive_ajax_get_motoristas() {
    global $wpdb;
    $table_motoristas = $wpdb->prefix . 'car_drive_motoristas';
    $table_empresas = $wpdb->prefix . 'car_drive_empresas';
    
    try {
        $motoristas = $wpdb->get_results("
            SELECT m.*, e.nome_fantasia as empresa_nome 
            FROM $table_motoristas m 
            LEFT JOIN $table_empresas e ON m.empresa_id = e.id 
            ORDER BY m.nome ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        wp_send_json_success($motoristas ?: array());
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar motoristas: ' . $e->getMessage());
    }
}

// Salvar Motorista
add_action('wp_ajax_car_drive_save_motorista', 'car_drive_save_motorista_ajax');
function car_drive_save_motorista_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_motoristas';
    
    // Validação básica
    $nome = sanitize_text_field($_POST['nome'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $cnh = sanitize_text_field($_POST['cnh'] ?? '');
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    
    $errors = array();
    if (empty($nome)) $errors['nome'] = 'Nome é obrigatório';
    if (empty($cpf) || strlen($cpf) !== 11) $errors['cpf'] = 'CPF deve ter 11 dígitos';
    if (empty($cnh)) $errors['cnh'] = 'CNH é obrigatória';
    if ($empresa_id <= 0) $errors['empresa_id'] = 'Empresa é obrigatória';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    $data = array(
        'nome' => $nome,
        'cpf' => $cpf,
        'cnh' => $cnh,
        'empresa_id' => $empresa_id,
        'telefone' => sanitize_text_field($_POST['telefone'] ?? ''),
        'email' => sanitize_email($_POST['email'] ?? ''),
        'endereco' => sanitize_text_field($_POST['endereco'] ?? ''),
        'data_nascimento' => sanitize_text_field($_POST['data_nascimento'] ?? ''),
        'data_admissao' => sanitize_text_field($_POST['data_admissao'] ?? ''),
        'ativo' => intval($_POST['ativo'] ?? 1)
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Motorista atualizado com sucesso!';
        } else {
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Motorista cadastrado com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar motorista: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/motoristas')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// Excluir Motorista
add_action('wp_ajax_car_drive_delete_motorista', 'car_drive_delete_motorista_ajax');
function car_drive_delete_motorista_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_motoristas';
    
    try {
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result === false) {
            wp_send_json_error('Erro ao excluir motorista: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Motorista não encontrado');
        }
        
        wp_send_json_success('Motorista excluído com sucesso!');
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// VEÍCULOS - Handlers AJAX
// =====================================================

add_action('wp_ajax_car_drive_get_veiculos', 'car_drive_ajax_get_veiculos');
add_action('wp_ajax_nopriv_car_drive_get_veiculos', 'car_drive_ajax_get_veiculos');

function car_drive_ajax_get_veiculos() {
    global $wpdb;
    $table_veiculos = $wpdb->prefix . 'car_drive_veiculos';
    $table_empresas = $wpdb->prefix . 'car_drive_empresas';
    
    try {
        $veiculos = $wpdb->get_results("
            SELECT v.*, e.nome_fantasia as empresa_nome 
            FROM $table_veiculos v 
            LEFT JOIN $table_empresas e ON v.empresa_id = e.id 
            ORDER BY v.modelo ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        wp_send_json_success($veiculos ?: array());
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar veículos: ' . $e->getMessage());
    }
}

// Salvar Veículo
add_action('wp_ajax_car_drive_save_veiculo', 'car_drive_save_veiculo_ajax');
function car_drive_save_veiculo_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_veiculos';
    
    // Validação básica
    $placa = sanitize_text_field($_POST['placa'] ?? '');
    $modelo = sanitize_text_field($_POST['modelo'] ?? '');
    $marca = sanitize_text_field($_POST['marca'] ?? '');
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    
    $errors = array();
    if (empty($placa)) $errors['placa'] = 'Placa é obrigatória';
    if (empty($modelo)) $errors['modelo'] = 'Modelo é obrigatório';
    if (empty($marca)) $errors['marca'] = 'Marca é obrigatória';
    if ($empresa_id <= 0) $errors['empresa_id'] = 'Empresa é obrigatória';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    $data = array(
        'placa' => strtoupper($placa),
        'modelo' => $modelo,
        'marca' => $marca,
        'empresa_id' => $empresa_id,
        'ano' => intval($_POST['ano'] ?? 0),
        'cor' => sanitize_text_field($_POST['cor'] ?? ''),
        'capacidade' => intval($_POST['capacidade'] ?? 0),
        'ativo' => intval($_POST['ativo'] ?? 1)
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Veículo atualizado com sucesso!';
        } else {
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Veículo cadastrado com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar veículo: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/veiculos')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// Excluir Veículo
add_action('wp_ajax_car_drive_delete_veiculo', 'car_drive_delete_veiculo_ajax');
function car_drive_delete_veiculo_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_veiculos';
    
    try {
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result === false) {
            wp_send_json_error('Erro ao excluir veículo: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Veículo não encontrado');
        }
        
        wp_send_json_success('Veículo excluído com sucesso!');
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// PASSAGEIROS - Handlers AJAX
// =====================================================

add_action('wp_ajax_car_drive_get_passageiros', 'car_drive_ajax_get_passageiros');
add_action('wp_ajax_nopriv_car_drive_get_passageiros', 'car_drive_ajax_get_passageiros');

function car_drive_ajax_get_passageiros() {
    global $wpdb;
    $table_passageiros = $wpdb->prefix . 'car_drive_passageiros';
    
    try {
        $passageiros = $wpdb->get_results("
            SELECT * FROM $table_passageiros 
            ORDER BY nome ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        wp_send_json_success($passageiros ?: array());
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar passageiros: ' . $e->getMessage());
    }
}

// Salvar Passageiro
add_action('wp_ajax_car_drive_save_passageiro', 'car_drive_save_passageiro_ajax');
function car_drive_save_passageiro_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    
    // Validação básica
    $nome = sanitize_text_field($_POST['nome'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    
    $errors = array();
    if (empty($nome)) $errors['nome'] = 'Nome é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    $data = array(
        'nome' => $nome,
        'cpf' => $cpf,
        'telefone' => sanitize_text_field($_POST['telefone'] ?? ''),
        'email' => sanitize_email($_POST['email'] ?? ''),
        'endereco' => sanitize_textarea_field($_POST['endereco'] ?? ''),
        'ativo' => intval($_POST['ativo'] ?? 1)
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Passageiro atualizado com sucesso!';
        } else {
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Passageiro cadastrado com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar passageiro: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/passageiros')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// Excluir Passageiro
add_action('wp_ajax_car_drive_delete_passageiro', 'car_drive_delete_passageiro_ajax');
function car_drive_delete_passageiro_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    
    try {
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result === false) {
            wp_send_json_error('Erro ao excluir passageiro: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Passageiro não encontrado');
        }
        
        wp_send_json_success('Passageiro excluído com sucesso!');
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// ROTAS - Handlers AJAX
// =====================================================

add_action('wp_ajax_car_drive_get_rotas', 'car_drive_ajax_get_rotas');
add_action('wp_ajax_nopriv_car_drive_get_rotas', 'car_drive_ajax_get_rotas');

function car_drive_ajax_get_rotas() {
    global $wpdb;
    $table_rotas = $wpdb->prefix . 'car_drive_rotas';
    
    try {
        $rotas = $wpdb->get_results("
            SELECT * FROM $table_rotas 
            ORDER BY nome ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        wp_send_json_success($rotas ?: array());
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar rotas: ' . $e->getMessage());
    }
}

// Salvar Rota
add_action('wp_ajax_car_drive_save_rota', 'car_drive_save_rota_ajax');
function car_drive_save_rota_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    // Validação básica
    $nome = sanitize_text_field($_POST['nome'] ?? '');
    $origem = sanitize_text_field($_POST['origem'] ?? '');
    $destino = sanitize_text_field($_POST['destino'] ?? '');
    
    $errors = array();
    if (empty($nome)) $errors['nome'] = 'Nome é obrigatório';
    if (empty($origem)) $errors['origem'] = 'Origem é obrigatória';
    if (empty($destino)) $errors['destino'] = 'Destino é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    $data = array(
        'nome' => $nome,
        'origem' => $origem,
        'destino' => $destino,
        'distancia' => floatval($_POST['distancia'] ?? 0),
        'tempo_estimado' => sanitize_text_field($_POST['tempo_estimado'] ?? ''),
        'valor' => floatval($_POST['valor'] ?? 0),
        'ativo' => intval($_POST['ativo'] ?? 1)
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Rota atualizada com sucesso!';
        } else {
            $data['created_at'] = current_time('mysql');
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->insert($table_name, $data);
            $id = $wpdb->insert_id;
            $message = 'Rota cadastrada com sucesso!';
        }
        
        if ($result === false) {
            wp_send_json_error('Erro ao salvar rota: ' . $wpdb->last_error);
        }
        
        wp_send_json_success(array(
            'message' => $message,
            'id' => $id,
            'redirect' => home_url('/car-drive/rotas')
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// Excluir Rota
add_action('wp_ajax_car_drive_delete_rota', 'car_drive_delete_rota_ajax');
function car_drive_delete_rota_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    
    try {
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result === false) {
            wp_send_json_error('Erro ao excluir rota: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Rota não encontrada');
        }
        
        wp_send_json_success('Rota excluída com sucesso!');
        
    } catch (Exception $e) {
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// FUNÇÃO DE DEPURAÇÃO DO BANCO DE DADOS
// =====================================================

// Debug do banco de dados
add_action('wp_ajax_car_drive_debug_db', 'car_drive_debug_db');
function car_drive_debug_db() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão');
    }
    
    global $wpdb;
    
    $debug_info = array();
    
    // Verificar tabelas
    $tables_to_check = array(
        'car_drive_empresas',
        'car_drive_motoristas', 
        'car_drive_veiculos',
        'car_drive_passageiros',
        'car_drive_rotas'
    );
    
    foreach ($tables_to_check as $table) {
        $full_table_name = $wpdb->prefix . $table;
        $exists = $wpdb->get_var("SHOW TABLES LIKE '$full_table_name'") === $full_table_name;
        
        $debug_info['tables'][$table] = array(
            'exists' => $exists,
            'full_name' => $full_table_name
        );
        
        if ($exists) {
            $count = $wpdb->get_var("SELECT COUNT(*) FROM $full_table_name");
            $debug_info['tables'][$table]['count'] = intval($count);
        }
    }
    
    // Verificar últimos erros
    $debug_info['last_error'] = $wpdb->last_error;
    $debug_info['wp_version'] = get_bloginfo('version');
    $debug_info['php_version'] = PHP_VERSION;
    
    wp_send_json_success($debug_info);
}

// =====================================================
// INSTALAÇÃO/CRIAÇÃO DE TABELAS
// =====================================================

// Função para criar tabelas se não existirem
add_action('wp_ajax_car_drive_create_tables', 'car_drive_create_tables_ajax');
function car_drive_create_tables_ajax() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão');
    }
    
    global $wpdb;
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Criar tabela de empresas
    $table_empresas = $wpdb->prefix . 'car_drive_empresas';
    $sql_empresas = "CREATE TABLE $table_empresas (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        razao_social varchar(255) NOT NULL,
        nome_fantasia varchar(255) NOT NULL,
        cnpj varchar(18) NOT NULL,
        inscricao_estadual varchar(255),
        telefone varchar(255) NOT NULL,
        email varchar(255),
        endereco varchar(255),
        numero varchar(255),
        complemento varchar(255),
        bairro varchar(255),
        cidade varchar(255),
        estado varchar(2),
        cep varchar(9),
        horario_funcionamento text,
        ativo tinyint(1) DEFAULT 1,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY cnpj (cnpj)
    ) $charset_collate;";
    
    dbDelta($sql_empresas);
    
    // Criar tabela de motoristas
    $table_motoristas = $wpdb->prefix . 'car_drive_motoristas';
    $sql_motoristas = "CREATE TABLE $table_motoristas (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        empresa_id bigint(20) unsigned NOT NULL,
        nome varchar(255) NOT NULL,
        cpf varchar(14) NOT NULL,
        cnh varchar(255) NOT NULL,
        telefone varchar(255),
        email varchar(255),
        endereco text,
        data_nascimento date,
        data_admissao date,
        ativo tinyint(1) DEFAULT 1,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY cpf (cpf),
        KEY empresa_id (empresa_id)
    ) $charset_collate;";
    
    dbDelta($sql_motoristas);
    
    wp_send_json_success('Tabelas criadas com sucesso!');
}

// =====================================================
// DOCUMENTOS - Upload Handlers para Empresas
// =====================================================

add_action('wp_ajax_car_drive_upload_document', 'car_drive_upload_document_ajax');
function car_drive_upload_document_ajax() {
    if (!current_user_can('manage_options')) wp_send_json_error('Sem permissão');
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    if (!$empresa_id) wp_send_json_error('ID da empresa obrigatório');
    if (!isset($_FILES['documento'])) wp_send_json_error('Arquivo não enviado');

    $file = $_FILES['documento'];
    $allowed = ['pdf','jpg','jpeg','png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) wp_send_json_error('Tipo não permitido');
    if ($file['size'] > 10*1024*1024) wp_send_json_error('Arquivo muito grande');
    if ($file['error'] !== UPLOAD_ERR_OK) wp_send_json_error('Erro no upload');

    $upload_dir = wp_upload_dir();
    $dir = $upload_dir['basedir'] . '/car-drive/empresas/' . $empresa_id;
    if (!file_exists($dir)) wp_mkdir_p($dir);

    $filename = time() . '_' . substr(md5(uniqid()), 0, 8) . '_' . sanitize_file_name($file['name']);
    $file_path = $dir . '/' . $filename;
    $file_url = $upload_dir['baseurl'] . '/car-drive/empresas/' . $empresa_id . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $file_path)) wp_send_json_error('Erro ao mover arquivo');

    car_drive_ensure_documents_table();
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_empresa_documents';
    $result = $wpdb->insert($table, [
        'empresa_id' => $empresa_id,
        'original_name' => $file['name'],
        'file_name' => $filename,
        'file_path' => $file_path,
        'file_url' => $file_url,
        'file_size' => $file['size'],
        'mime_type' => $file['type'],
        'uploaded_by' => get_current_user_id(),
        'created_at' => current_time('mysql')
    ]);

    if ($result) wp_send_json_success(['message' => 'Upload realizado!', 'file_id' => $wpdb->insert_id]);
    else wp_send_json_error('Erro no banco: ' . $wpdb->last_error);
}

add_action('wp_ajax_car_drive_get_documents', 'car_drive_get_documents_ajax');
function car_drive_get_documents_ajax() {
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    if (!$empresa_id) wp_send_json_error('ID obrigatório');
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_empresa_documents';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table'") !== $table) wp_send_json_success([]);
    $docs = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE empresa_id = %d ORDER BY created_at DESC", $empresa_id));
    wp_send_json_success($docs ?: []);
}

add_action('wp_ajax_car_drive_delete_document', 'car_drive_delete_document_ajax');
function car_drive_delete_document_ajax() {
    if (!current_user_can('manage_options')) wp_send_json_error('Sem permissão');
    $file_id = intval($_POST['file_id'] ?? 0);
    if (!$file_id) wp_send_json_error('ID obrigatório');
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_empresa_documents';
    $doc = $wpdb->get_row($wpdb->prepare("SELECT file_path FROM $table WHERE id = %d", $file_id));
    if ($doc && file_exists($doc->file_path)) unlink($doc->file_path);
    $wpdb->delete($table, ['id' => $file_id], ['%d']);
    wp_send_json_success('Documento excluído');
}

add_action('wp_ajax_car_drive_action', 'car_drive_action_router');
function car_drive_action_router() {
    $sub = sanitize_text_field($_POST['sub_action'] ?? '');
    if ($sub === 'save_empresa') car_drive_save_empresa_ajax();
    else wp_send_json_error('Sub-ação inválida');
}

function car_drive_ensure_documents_table() {
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_empresa_documents';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table'") === $table) return;
    $sql = "CREATE TABLE $table (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        empresa_id mediumint(9) NOT NULL,
        original_name varchar(255) NOT NULL,
        file_name varchar(255) NOT NULL,
        file_path text NOT NULL,
        file_url text NOT NULL,
        file_size bigint NOT NULL,
        mime_type varchar(100),
        uploaded_by mediumint(9),
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id), INDEX (empresa_id)
    ) " . $wpdb->get_charset_collate() . ";";
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
