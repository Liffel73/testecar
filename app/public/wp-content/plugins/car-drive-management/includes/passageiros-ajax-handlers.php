<?php
/**
 * Handlers AJAX específicos para PASSAGEIROS - CORREÇÃO baseada em Empresas/Motoristas/Veículos
 * Arquivo: passageiros-ajax-handlers.php
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// =====================================================
// TOGGLE STATUS PASSAGEIRO (baseado nos outros módulos)
// =====================================================

add_action('wp_ajax_car_drive_toggle_passageiro_status', 'car_drive_toggle_passageiro_status_fix');

function car_drive_toggle_passageiro_status_fix() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $passageiro_id = intval($_POST['passageiro_id'] ?? 0);
    $new_status = intval($_POST['status'] ?? 0);
    
    // Validações básicas
    if ($passageiro_id <= 0) {
        wp_send_json_error('ID do passageiro inválido');
    }
    
    if (!in_array($new_status, [0, 1])) {
        wp_send_json_error('Status inválido (deve ser 0 ou 1)');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        wp_send_json_error('Tabela de passageiros não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Verificar se o passageiro existe
        $passageiro = $wpdb->get_row($wpdb->prepare(
            "SELECT id, nome, ativo FROM $table_name WHERE id = %d",
            $passageiro_id
        ));
        
        if (!$passageiro) {
            wp_send_json_error("Passageiro com ID {$passageiro_id} não encontrado");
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
            array('id' => $passageiro_id),
            array('%d'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error('Erro ao alterar status no banco de dados: ' . $wpdb->last_error);
        }
        
        if ($result === 0) {
            wp_send_json_error('Nenhuma linha foi atualizada. Verifique se o ID do passageiro está correto.');
        }
        
        // Preparar mensagem de sucesso
        $action_text = $new_status ? 'ativado' : 'desativado';
        $passageiro_nome = $passageiro->nome ?: "ID {$passageiro_id}";
        $message = "Passageiro '{$passageiro_nome}' foi {$action_text} com sucesso!";
        
        // Log da operação
        error_log("Car Drive: Status do passageiro {$passageiro_id} alterado para {$new_status} por usuário " . get_current_user_id());
        
        wp_send_json_success(array(
            'message' => $message,
            'passageiro_id' => $passageiro_id,
            'new_status' => $new_status,
            'status_text' => $new_status ? 'Ativo' : 'Inativo',
            'passageiro_nome' => $passageiro_nome
        ));
        
    } catch (Exception $e) {
        error_log("Car Drive Toggle Passageiro Status Error: " . $e->getMessage());
        wp_send_json_error('Erro no sistema: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER SAVE PASSAGEIRO
// =====================================================

add_action('wp_ajax_car_drive_save_passageiro', 'car_drive_save_passageiro_corrected');

function car_drive_save_passageiro_corrected() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    
    // Validar dados obrigatórios
    $errors = array();
    
    $empresa_id = intval($_POST['empresa_id'] ?? 0);
    $nome = sanitize_text_field($_POST['nome'] ?? '');
    $telefone = sanitize_text_field($_POST['telefone'] ?? '');
    
    if ($empresa_id <= 0) $errors['empresa_id'] = 'Empresa é obrigatória';
    if (empty($nome)) $errors['nome'] = 'Nome é obrigatório';
    if (empty($telefone)) $errors['telefone'] = 'Telefone é obrigatório';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors));
    }
    
    // Preparar dados para inserção/atualização
    $data = array(
        'empresa_id' => $empresa_id,
        'nome' => $nome,
        'data_nascimento' => sanitize_text_field($_POST['data_nascimento'] ?? ''),
        'cpf' => preg_replace('/\D/', '', $_POST['cpf'] ?? ''),
        'telefone' => $telefone,
        'email' => sanitize_email($_POST['email'] ?? ''),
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
            // Atualizar passageiro existente
            $data['updated_at'] = current_time('mysql');
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            $message = 'Passageiro atualizado com sucesso!';
        } else {
            // Criar novo passageiro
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

// =====================================================
// HANDLER GET PASSAGEIROS
// =====================================================

add_action('wp_ajax_car_drive_get_passageiros', 'car_drive_get_passageiros_corrected');

function car_drive_get_passageiros_corrected() {
    global $wpdb;
    $passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
    $empresas_table = $wpdb->prefix . 'car_drive_empresas';
    
    // Verificar se as tabelas existem
    if ($wpdb->get_var("SHOW TABLES LIKE '$passageiros_table'") !== $passageiros_table) {
        wp_send_json_error('Tabela de passageiros não encontrada. Plugin pode não estar instalado corretamente.');
    }
    
    try {
        // Query com LEFT JOIN para pegar o nome da empresa
        $passageiros = $wpdb->get_results("
            SELECT p.*, e.nome_fantasia as empresa_nome 
            FROM $passageiros_table p 
            LEFT JOIN $empresas_table e ON p.empresa_id = e.id 
            ORDER BY p.nome ASC
        ");
        
        if ($wpdb->last_error) {
            wp_send_json_error('Erro no banco de dados: ' . $wpdb->last_error);
        }
        
        // Formatar dados para o frontend
        $passageiros_formatados = array();
        foreach ($passageiros as $passageiro) {
            // Converter ativo para inteiro para garantir consistência
            $ativo_int = intval($passageiro->ativo);
            
            $passageiros_formatados[] = array(
                'id' => intval($passageiro->id),
                'empresa_id' => intval($passageiro->empresa_id),
                'nome' => $passageiro->nome,
                'data_nascimento' => $passageiro->data_nascimento,
                'cpf' => $passageiro->cpf,
                'telefone' => $passageiro->telefone,
                'email' => $passageiro->email,
                'cep' => $passageiro->cep,
                'endereco' => $passageiro->endereco,
                'numero' => $passageiro->numero,
                'complemento' => $passageiro->complemento,
                'bairro' => $passageiro->bairro,
                'cidade' => $passageiro->cidade,
                'estado' => $passageiro->estado,
                'empresa_nome' => $passageiro->empresa_nome,
                'observacoes' => $passageiro->observacoes,
                'ativo' => $ativo_int, // Garantir que é inteiro (0 ou 1)
                'status' => $ativo_int === 1 ? 'ativo' : 'inativo',
                'created_at' => $passageiro->created_at,
                'updated_at' => $passageiro->updated_at
            );
        }
        
        wp_send_json_success($passageiros_formatados);
        
    } catch (Exception $e) {
        wp_send_json_error('Erro ao buscar passageiros: ' . $e->getMessage());
    }
}

// =====================================================
// HANDLER DELETE PASSAGEIRO
// =====================================================

add_action('wp_ajax_car_drive_delete_passageiro', 'car_drive_delete_passageiro_corrected');

function car_drive_delete_passageiro_corrected() {
    car_drive_verify_nonce_flexible();
    car_drive_check_caps_flexible();
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        wp_send_json_error('ID inválido');
    }
    
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    
    try {
        // Verificar se há rotas vinculadas (se a tabela existir)
        $table_rotas = $wpdb->prefix . 'car_drive_rotas';
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
            $rotas = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_rotas WHERE passageiro_id = %d",
                $id
            ));
            
            if ($rotas > 0) {
                wp_send_json_error('Não é possível excluir passageiro com rotas vinculadas');
            }
        }
        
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
// HANDLER IMPORTAR PASSAGEIROS VIA CSV
// =====================================================

add_action('wp_ajax_car_drive_import_passageiros_csv', 'car_drive_import_passageiros_csv');

function car_drive_import_passageiros_csv() {
    if (!current_user_can('manage_options') && !current_user_can('car_drive_full_access')) {
        wp_send_json_error('Sem permissão para esta ação');
    }
    
    if (!isset($_FILES['csv_file'])) {
        wp_send_json_error('Nenhum arquivo enviado');
    }
    
    $file = $_FILES['csv_file'];
    
    // Validar arquivo
    if ($file['error'] !== UPLOAD_ERR_OK) {
        wp_send_json_error('Erro no upload do arquivo');
    }
    
    if (!in_array($file['type'], ['text/csv', 'application/csv', 'text/plain'])) {
        wp_send_json_error('Arquivo deve ser do tipo CSV');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    
    try {
        $imported = 0;
        $errors = 0;
        
        if (($handle = fopen($file['tmp_name'], 'r')) !== false) {
            // Pular header se existir
            fgetcsv($handle);
            
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                // Mapear colunas do CSV
                $passageiro_data = array(
                    'empresa_id' => intval($data[0] ?? 1), // Empresa padrão
                    'nome' => sanitize_text_field($data[1] ?? ''),
                    'cpf' => preg_replace('/\D/', '', $data[2] ?? ''),
                    'telefone' => sanitize_text_field($data[3] ?? ''),
                    'email' => sanitize_email($data[4] ?? ''),
                    'cidade' => sanitize_text_field($data[5] ?? ''),
                    'ativo' => 1,
                    'created_at' => current_time('mysql'),
                    'updated_at' => current_time('mysql')
                );
                
                // Validar dados obrigatórios
                if (empty($passageiro_data['nome']) || empty($passageiro_data['telefone'])) {
                    $errors++;
                    continue;
                }
                
                $result = $wpdb->insert($table_name, $passageiro_data);
                
                if ($result) {
                    $imported++;
                } else {
                    $errors++;
                }
            }
            
            fclose($handle);
        }
        
        wp_send_json_success(array(
            'message' => "Importação concluída: {$imported} passageiros importados, {$errors} erros",
            'imported' => $imported,
            'errors' => $errors
        ));
        
    } catch (Exception $e) {
        wp_send_json_error('Erro na importação: ' . $e->getMessage());
    }
}

// =====================================================
// CRIAR TABELA DE PASSAGEIROS SE NÃO EXISTIR
// =====================================================

add_action('wp_ajax_car_drive_create_passageiros_table', 'car_drive_create_passageiros_table');

function car_drive_create_passageiros_table() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Sem permissão');
    }
    
    global $wpdb;
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Criar tabela de passageiros
    $table_passageiros = $wpdb->prefix . 'car_drive_passageiros';
    $sql_passageiros = "CREATE TABLE $table_passageiros (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        empresa_id bigint(20) unsigned NOT NULL,
        nome varchar(255) NOT NULL,
        data_nascimento date,
        cpf varchar(14),
        telefone varchar(255) NOT NULL,
        email varchar(255),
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
        KEY telefone (telefone),
        KEY cidade (cidade)
    ) $charset_collate;";
    
    dbDelta($sql_passageiros);
    
    wp_send_json_success('Tabela de passageiros criada com sucesso!');
}

// Log de inicialização
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Car Drive: Passageiros AJAX handlers carregados');
}
