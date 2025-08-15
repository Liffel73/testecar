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

function car_drive_ajax_get_empresas() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de empresas não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        $empresas = $wpdb->get_results("
            SELECT id, razao_social, nome_fantasia, cnpj, telefone, email, 
                   cidade, estado, ativo, created_at, updated_at 
            FROM $table_name 
            ORDER BY nome_fantasia ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        // Formatar dados para o frontend
        $empresas_formatadas = array();
        foreach ($empresas as $empresa) {
            // CORREÇÃO: Converter ativo para inteiro para garantir consistência
            $ativo_int = intval($empresa->ativo);
            
            $empresas_formatadas[] = array(
                'id' => intval($empresa->id),
                'nome' => $empresa->nome_fantasia,
                'razao_social' => $empresa->razao_social,
                'cnpj' => $empresa->cnpj,
                'telefone' => $empresa->telefone,
                'email' => $empresa->email,
                'cidade' => $empresa->cidade,
                'estado' => $empresa->estado,
                'ativo' => $ativo_int, // Garantir que é inteiro (0 ou 1)
                'status' => $ativo_int === 1 ? 'ativo' : 'inativo',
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
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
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
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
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

// Ativar/Desativar Empresa - CORRIGIDO
// Remover esta função pois será substituída pelo toggle-status-fix.php
// add_action('wp_ajax_car_drive_toggle_empresa_status', 'car_drive_toggle_empresa_status_ajax');
// add_action('wp_ajax_nopriv_car_drive_toggle_empresa_status', 'car_drive_toggle_empresa_status_ajax');

// Função original removida e substituída pela correção em toggle-status-fix.php
// Esta função foi movida para includes/toggle-status-fix.php com melhorias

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

// =====================================================
// ORÇAMENTOS - Handlers AJAX (Fase 4)
// =====================================================

add_action('wp_ajax_car_drive_get_orcamentos', 'car_drive_get_orcamentos');
function car_drive_get_orcamentos() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_orcamentos';

    // Filtros básicos
    $where = array();
    $params = array();
    $search = sanitize_text_field($_POST['search'] ?? '');
    $status = sanitize_text_field($_POST['status'] ?? '');
    $empresa = intval($_POST['empresa'] ?? 0);
    $data_inicio = sanitize_text_field($_POST['data_inicio'] ?? '');
    $data_fim = sanitize_text_field($_POST['data_fim'] ?? '');

    if ($search !== '') {
        $like = '%' . $wpdb->esc_like($search) . '%';
        $where[] = "(cliente_nome LIKE %s OR origem LIKE %s OR destino LIKE %s)";
        array_push($params, $like, $like, $like);
    }
    if ($status !== '') {
        $where[] = "status = %s";
        $params[] = $status;
    }
    if ($empresa > 0) {
        $where[] = "empresa_id = %d";
        $params[] = $empresa;
    }
    if ($data_inicio !== '') {
        $where[] = "DATE(created_at) >= %s";
        $params[] = $data_inicio;
    }
    if ($data_fim !== '') {
        $where[] = "DATE(created_at) <= %s";
        $params[] = $data_fim;
    }

    $where_clause = '';
    if (!empty($where)) {
        $where_clause = 'WHERE ' . implode(' AND ', $where);
    }

    $query = "SELECT * FROM $table $where_clause ORDER BY id DESC";
    if (!empty($params)) {
        $rows = $wpdb->get_results($wpdb->prepare($query, $params), ARRAY_A);
    } else {
        $rows = $wpdb->get_results($query, ARRAY_A);
    }

    // Também retornar um resumo simples de rotas concluídas (para cards)
    $rotas_table = $wpdb->prefix . 'car_drive_rotas';
    $meta = array('rotas_concluidas' => 0, 'valor_rotas_concluidas' => 0.0);
    if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
        $meta['rotas_concluidas'] = (int)($wpdb->get_var("SELECT COUNT(*) FROM $rotas_table WHERE status = 'concluida'")) ?: 0;
        $meta['valor_rotas_concluidas'] = (float)($wpdb->get_var("SELECT COALESCE(SUM(valor),0) FROM $rotas_table WHERE status = 'concluida'")) ?: 0.0;
    }

    wp_send_json_success(array(
        'orcamentos' => $rows ?: array(),
        'meta' => $meta
    ));
}

// Estatísticas de orçamentos + espelho de rotas (mês atual)
add_action('wp_ajax_car_drive_get_orcamentos_stats', 'car_drive_get_orcamentos_stats');
function car_drive_get_orcamentos_stats() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;

    $orc_table = $wpdb->prefix . 'car_drive_orcamentos';
    $rotas_table = $wpdb->prefix . 'car_drive_rotas';
    $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
    $empresas_table = $wpdb->prefix . 'car_drive_empresas';

    // Contadores por status
    $pendentes = (int)($wpdb->get_var("SELECT COUNT(*) FROM $orc_table WHERE status = 'pendente'")) ?: 0;
    $aprovados = (int)($wpdb->get_var("SELECT COUNT(*) FROM $orc_table WHERE status = 'aprovado'")) ?: 0;
    $recusados = (int)($wpdb->get_var("SELECT COUNT(*) FROM $orc_table WHERE status = 'recusado'")) ?: 0;

    // Valor do mês (orçamentos criados no mês atual)
    $inicio_mes = date('Y-m-01');
    $fim_mes = date('Y-m-t');
    $valor_total_mes = (float)($wpdb->get_var($wpdb->prepare(
        "SELECT COALESCE(SUM(valor_total),0) FROM $orc_table WHERE DATE(created_at) BETWEEN %s AND %s",
        $inicio_mes, $fim_mes
    ))) ?: 0.0;

    // Espelho de rotas (mês atual) por motorista e por empresa - status concluída
    $por_motorista = array();
    $por_empresa = array();
    if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
        // Por motorista
        $sql_motorista = $wpdb->prepare(
            "SELECT r.motorista_id AS id, m.nome AS nome, COUNT(*) AS corridas, COALESCE(SUM(r.valor),0) AS total
             FROM $rotas_table r
             LEFT JOIN $motoristas_table m ON r.motorista_id = m.id
             WHERE r.status = 'concluida' AND DATE(r.data_hora) BETWEEN %s AND %s
             GROUP BY r.motorista_id, m.nome
             ORDER BY total DESC",
            $inicio_mes, $fim_mes
        );
        $por_motorista = $wpdb->get_results($sql_motorista, ARRAY_A) ?: array();

        // Por empresa
        if ($wpdb->get_var("SHOW TABLES LIKE '$empresas_table'") === $empresas_table && $wpdb->get_var("SHOW COLUMNS FROM $rotas_table LIKE 'empresa_id'") ) {
            $sql_empresa = $wpdb->prepare(
                "SELECT r.empresa_id AS id, e.nome_fantasia AS nome, COUNT(*) AS corridas, COALESCE(SUM(r.valor),0) AS total
                 FROM $rotas_table r
                 LEFT JOIN $empresas_table e ON r.empresa_id = e.id
                 WHERE r.status = 'concluida' AND DATE(r.data_hora) BETWEEN %s AND %s
                 GROUP BY r.empresa_id, e.nome_fantasia
                 ORDER BY total DESC",
                $inicio_mes, $fim_mes
            );
            $por_empresa = $wpdb->get_results($sql_empresa, ARRAY_A) ?: array();
        }
    }

    wp_send_json_success(array(
        'pendentes' => $pendentes,
        'aprovados' => $aprovados,
        'recusados' => $recusados,
        'valor_total_mes' => 'R$ ' . number_format($valor_total_mes, 2, ',', '.'),
        'rotas_resumo' => array(
            'por_motorista' => $por_motorista,
            'por_empresa' => $por_empresa
        )
    ));
}

// Detalhe financeiro de rotas por motorista/empresa (com filtros opcionais)
add_action('wp_ajax_car_drive_get_rotas_financeiro', 'car_drive_get_rotas_financeiro');
function car_drive_get_rotas_financeiro() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;

    $rotas_table = $wpdb->prefix . 'car_drive_rotas';
    $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
    $empresas_table = $wpdb->prefix . 'car_drive_empresas';

    $motorista_id = intval($_POST['motorista_id'] ?? 0);
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? 'concluida');
    $data_inicio = sanitize_text_field($_POST['data_inicio'] ?? date('Y-m-01'));
    $data_fim = sanitize_text_field($_POST['data_fim'] ?? date('Y-m-t'));

    $where = array("r.status = %s", "DATE(r.data_hora) BETWEEN %s AND %s");
    $params = array($status, $data_inicio, $data_fim);
    if ($motorista_id > 0) { $where[] = "r.motorista_id = %d"; $params[] = $motorista_id; }
    if ($empresa_id > 0 && $wpdb->get_var("SHOW COLUMNS FROM $rotas_table LIKE 'empresa_id'")) { $where[] = "r.empresa_id = %d"; $params[] = $empresa_id; }

    $where_clause = 'WHERE ' . implode(' AND ', $where);
    $sql = "SELECT r.id, r.origem, r.destino, r.data_hora, r.valor, r.status,
                   m.nome AS motorista_nome, r.motorista_id,
                   r.empresa_id
            FROM $rotas_table r
            LEFT JOIN $motoristas_table m ON r.motorista_id = m.id
            $where_clause
            ORDER BY r.data_hora DESC";
    $rows = $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A);

    $total = 0.0; $count = 0;
    foreach ($rows as $r) { $total += floatval($r['valor']); $count++; }

    wp_send_json_success(array(
        'lista' => $rows ?: array(),
        'totais' => array('corridas' => $count, 'valor' => $total)
    ));
}

add_action('wp_ajax_car_drive_save_orcamento', 'car_drive_save_orcamento');
function car_drive_save_orcamento() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_orcamentos';
    $itens_table = $wpdb->prefix . 'car_drive_orcamento_itens';
    
    $id = intval($_POST['id'] ?? 0);
    $data = array(
        'empresa_id' => intval($_POST['empresa_id'] ?? 0) ?: null,
        'cliente_nome' => sanitize_text_field($_POST['cliente_nome'] ?? ''),
        'origem' => sanitize_textarea_field($_POST['origem'] ?? ''),
        'destino' => sanitize_textarea_field($_POST['destino'] ?? ''),
        'distancia_km' => isset($_POST['distancia_km']) ? floatval($_POST['distancia_km']) : null,
        'tempo_estimado' => isset($_POST['tempo_estimado']) ? intval($_POST['tempo_estimado']) : null,
        'valor_total' => isset($_POST['valor_total']) ? floatval($_POST['valor_total']) : 0,
        'status' => sanitize_text_field($_POST['status'] ?? 'rascunho')
    );
    
    if ($id > 0) {
        $data['updated_at'] = current_time('mysql');
        $ok = $wpdb->update($table, $data, array('id' => $id));
    } else {
        $data['created_at'] = current_time('mysql');
        $data['updated_at'] = current_time('mysql');
        $ok = $wpdb->insert($table, $data);
        $id = $wpdb->insert_id;
    }
    if ($ok === false) {
        wp_send_json_error('Erro ao salvar orçamento: ' . $wpdb->last_error);
    }
    
    // Itens (JSON opcional)
    $itens_json = wp_unslash($_POST['itens'] ?? '[]');
    $itens = json_decode($itens_json, true);
    if (is_array($itens)) {
        $wpdb->delete($itens_table, array('orcamento_id' => $id));
        foreach ($itens as $item) {
            $wpdb->insert($itens_table, array(
                'orcamento_id' => $id,
                'descricao' => sanitize_text_field($item['descricao'] ?? ''),
                'quantidade' => floatval($item['quantidade'] ?? 1),
                'preco_unit' => floatval($item['preco_unit'] ?? 0),
                'total' => floatval($item['total'] ?? 0)
            ));
        }
    }
    
    wp_send_json_success(array('id' => $id, 'message' => 'Orçamento salvo'));
}

add_action('wp_ajax_car_drive_set_orcamento_status', 'car_drive_set_orcamento_status');
function car_drive_set_orcamento_status() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;
    $table = $wpdb->prefix . 'car_drive_orcamentos';
    $id = intval($_POST['id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? 'rascunho');
    if (!$id) wp_send_json_error('ID inválido');
    $ok = $wpdb->update($table, array('status' => $status, 'updated_at' => current_time('mysql')), array('id' => $id));
    if ($ok === false) wp_send_json_error('Erro ao atualizar status');
    wp_send_json_success(array('message' => 'Status atualizado'));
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
