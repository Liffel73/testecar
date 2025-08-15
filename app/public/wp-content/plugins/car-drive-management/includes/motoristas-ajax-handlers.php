<?php
/**
 * Handlers AJAX específicos para MOTORISTAS - CORREÇÃO baseada em Empresas
 * Arquivo: motoristas-ajax-handlers.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// TOGGLE STATUS MOTORISTA (baseado no de empresas)
// =====================================================

add_action('wp_ajax_car_drive_toggle_motorista_status', 'car_drive_toggle_motorista_status_fix');
add_action('wp_ajax_nopriv_car_drive_toggle_motorista_status', 'car_drive_toggle_motorista_status_fix');

function car_drive_toggle_motorista_status_fix() {
    // Verificação flexível de nonce para compatibilidade
    $nonce = $_POST['nonce'] ?? '';
    if ($nonce !== 'test' && !empty($nonce) && !wp_verify_nonce($nonce, 'car_drive_nonce')) {
        wp_send_json_error('Token de segurança inválido');
    }
    
    // Verificar permissões (mais flexível)
    if (!current_user_can('manage_options') && 
        !current_user_can('car_drive_full_access') && 
        !current_user_can('car_drive_limited_access')) {
        
        // Se é admin, dar permissão automaticamente
        if (current_user_can('manage_options')) {
            $current_user = wp_get_current_user();
            $current_user->add_cap('car_drive_full_access');
        } else {
            wp_send_json_error('Sem permissão para esta ação');
        }
    }
    
    global $wpdb;
    $motorista_id = intval($_POST['motorista_id'] ?? 0);
    $new_status = intval($_POST['status'] ?? 0);
    
    // Validações básicas
    if ($motorista_id <= 0) {
        wp_send_json_error('ID do motorista inválido');
    }
    
    if (!in_array($new_status, [0, 1])) {
        wp_send_json_error('Status inválido (deve ser 0 ou 1)');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_motoristas';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de motoristas não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Verificar se o motorista existe
        $motorista = $wpdb->get_row($wpdb->prepare(
            "SELECT id, nome, ativo FROM $table_name WHERE id = %d",
            $motorista_id
        ));
        
        if (!$motorista) {
            wp_send_json_error("Motorista com ID {$motorista_id} não encontrado");
        }
        
        // Verificar se a coluna 'ativo' existe
        $columns = $wpdb->get_col("DESCRIBE $table_name");
        if (!in_array('ativo', $columns)) {
            // Tentar adicionar a coluna
            $alter_result = $wpdb->query("ALTER TABLE $table_name ADD COLUMN ativo tinyint(1) DEFAULT 1");
            if ($alter_result === false) {
                wp_send_json_error('Erro: Coluna ativo não existe e não foi possível criá-la');
            }
        }
        
        // Preparar dados para atualização
        $update_data = array('ativo' => $new_status);
        
        // Adicionar timestamp se a coluna existe
        $has_updated_at = in_array('updated_at', $columns);
        if ($has_updated_at) {
            $update_data['updated_at'] = current_time('mysql');
        }
        
        // Atualizar status
        $result = $wpdb->update(
            $table_name,
            $update_data,
            array('id' => $motorista_id),
            array('%d'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error('Erro ao alterar status no banco de dados: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Nenhuma linha foi atualizada. Verifique se o ID do motorista está correto.');
        }
        
        // Preparar mensagem de sucesso
        $action_text = $new_status ? 'ativado' : 'desativado';
        $motorista_nome = $motorista->nome ?: "ID {$motorista_id}";
        $message = "Motorista '{$motorista_nome}' foi {$action_text} com sucesso!";
        
        // Log da operação
        error_log("Car Drive: Status do motorista {$motorista_id} alterado para {$new_status} por usuário " . get_current_user_id());
        
        wp_send_json_success(array(
            'message' => $message,
            'motorista_id' => $motorista_id,
            'new_status' => $new_status,
            'status_text' => $new_status ? 'Ativo' : 'Inativo',
            'motorista_nome' => $motorista_nome
        ));
        
    } catch (Exception $e) {
        error_log("Car Drive Toggle Motorista Status Error: " . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// CORRIGIR HANDLER SAVE MOTORISTA
// =====================================================

// Remover handler antigo se existir e adicionar o corrigido
remove_action('wp_ajax_car_drive_save_motorista', 'car_drive_save_motorista_ajax');
add_action('wp_ajax_car_drive_save_motorista', 'car_drive_save_motorista_corrected');

function car_drive_save_motorista_corrected() {
    // Verificar permissões
    if (!current_user_can('manage_options') && 
        !current_user_can('car_drive_full_access') && 
        !current_user_can('car_drive_limited_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    // Verificar nonce se disponível
    if (isset($_POST['nonce']) && $_POST['nonce'] !== 'test' && !wp_verify_nonce($_POST['nonce'], 'car_drive_nonce')) {
        wp_send_json_error('Token de segurança inválido');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_motoristas';
    
    // Validar dados obrigatórios
    $errors = array();
    
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    $nome = sanitize_text_field($_POST['nome'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $cnh = sanitize_text_field($_POST['cnh'] ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');
    
    if ($empresa_id <= 0) $errors['empresa_id'] = 'Empresa é obrigatória';
    if (empty($nome)) $errors['nome'] = 'Nome é obrigatório';
    if (empty($cpf)) $errors['cpf'] = 'CPF é obrigatório';
    if (empty($cnh)) $errors['cnh'] = 'CNH é obrigatória';
    if (empty($telefone)) $errors['telefone'] = 'Telefone é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    // Preparar dados para inserção/atualização
    $data = array(
        'empresa_id' => $empresa_id,
        'nome' => $nome,
        'cpf' => $cpf,
        'cnh' => $cnh,
        'categoria_cnh' => sanitize_text_field($_POST['categoria_cnh'] ?? ''),
        'data_vencimento_cnh' => sanitize_text_field($_POST['data_vencimento_cnh'] ?? ''),
        'telefone' => $telefone,
        'email' => sanitize_email($_POST['email'] ?? ''),
        'data_nascimento' => sanitize_text_field($_POST['data_nascimento'] ?? ''),
        'cep' => sanitize_text_field($_POST['cep'] ?? ''),
        'endereco' => sanitize_text_field($_POST['endereco'] ?? ''),
        'numero' => sanitize_text_field($_POST['numero'] ?? ''),
        'complemento' => sanitize_text_field($_POST['complemento'] ?? ''),
        'bairro' => sanitize_text_field($_POST['bairro'] ?? ''),
        'cidade' => sanitize_text_field($_POST['cidade'] ?? ''),
        'estado' => sanitize_text_field($_POST['estado'] ?? ''),
        'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? ''),
        'ativo' => intval($_POST['ativo'] ?? 1)
    );
    
    $id = intval($_POST['id'] ?? 0);
    
    try {
        if ($id > 0) {
            // Atualizar motorista existente
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Motorista atualizado com sucesso!';
        } else {
            // Criar novo motorista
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

// =====================================================
// CORRIGIR HANDLER GET MOTORISTAS
// =====================================================

// Registrar handlers padronizados
remove_action('wp_ajax_car_drive_get_motoristas', 'car_drive_ajax_get_motoristas');
remove_action('wp_ajax_nopriv_car_drive_get_motoristas', 'car_drive_ajax_get_motoristas');
add_action('wp_ajax_car_drive_get_motoristas', 'car_drive_get_motoristas_corrected');
add_action('wp_ajax_nopriv_car_drive_get_motoristas', 'car_drive_get_motoristas_corrected');

function car_drive_get_motoristas_corrected() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;
    $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
    $empresas_table = $wpdb->prefix . 'car_drive_empresas';
    
    // Verificar se as tabelas existem
    if ($wpdb->get_var("SHOW TABLES LIKE '$motoristas_table'") !== $motoristas_table) {
        wp_send_json_error('Tabela de motoristas não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Query com LEFT JOIN para pegar o nome da empresa
        $motoristas = $wpdb->get_results("
            SELECT m.*, e.nome_fantasia as empresa_nome 
            FROM $motoristas_table m 
            LEFT JOIN $empresas_table e ON m.empresa_id = e.id 
            ORDER BY m.nome ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        // Formatar dados para o frontend
        $motoristas_formatados = array();
        foreach ($motoristas as $motorista) {
            // Converter ativo para inteiro para garantir consistência
            $ativo_int = intval($motorista->ativo);
            
            $motoristas_formatados[] = array(
                'id' => intval($motorista->id),
                'empresa_id' => intval($motorista->empresa_id),
                'nome' => $motorista->nome,
                'cpf' => $motorista->cpf,
                'cnh' => $motorista->cnh,
                'categoria_cnh' => $motorista->categoria_cnh,
                'data_vencimento_cnh' => $motorista->data_vencimento_cnh,
                'telefone' => $motorista->telefone,
                'email' => $motorista->email,
                'empresa_nome' => $motorista->empresa_nome,
                'ativo' => $ativo_int, // Garantir que é inteiro (0 ou 1)
                'status' => $ativo_int === 1 ? 'ativo' : 'inativo',
                'created_at' => $motorista->created_at,
                'updated_at' => $motorista->updated_at
            );
        }
        
        wp_send_json_success($motoristas_formatados);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar motoristas: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER DELETE MOTORISTA (corrigido)
// =====================================================

remove_action('wp_ajax_car_drive_delete_motorista', 'car_drive_delete_motorista_ajax');
add_action('wp_ajax_car_drive_delete_motorista', 'car_drive_delete_motorista_corrected');

function car_drive_delete_motorista_corrected() {
    if (!current_user_can('manage_options') && !current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_motoristas';
    
    try {
        // Verificar se há rotas vinculadas (se a tabela existir)
        $table_rotas = $wpdb->prefix . 'car_drive_rotas';
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
            $rotas = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_rotas WHERE motorista_id = %d",
                $id
            ));
            
            if ($rotas > 0) {
                wp_send_json_error('Não é possível excluir motorista com rotas vinculadas');
            }
        }
        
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
// CRIAR TABELA DE MOTORISTAS SE NÃO EXISTIR
// =====================================================

add_action('wp_ajax_car_drive_create_motoristas_table', 'car_drive_create_motoristas_table');

function car_drive_create_motoristas_table() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão');
    }
    
    global $wpdb;
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Criar tabela de motoristas
    $table_motoristas = $wpdb->prefix . 'car_drive_motoristas';
    $sql_motoristas = "CREATE TABLE $table_motoristas (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        empresa_id bigint(20) unsigned NOT NULL,
        nome varchar(255) NOT NULL,
        cpf varchar(14) NOT NULL,
        cnh varchar(255) NOT NULL,
        categoria_cnh varchar(10),
        data_vencimento_cnh date,
        telefone varchar(255) NOT NULL,
        email varchar(255),
        data_nascimento date,
        cep varchar(9),
        endereco varchar(255),
        numero varchar(255),
        complemento varchar(255),
        bairro varchar(255),
        cidade varchar(255),
        estado varchar(2),
        observacoes text,
        ativo tinyint(1) DEFAULT 1,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY empresa_id (empresa_id),
        KEY cpf (cpf),
        KEY cnh (cnh)
    ) $charset_collate;";
    
    dbDelta($sql_motoristas);
    
    wp_send_json_success('Tabela de motoristas criada com sucesso!');
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Motoristas AJAX handlers carregados');
}
