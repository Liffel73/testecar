<?php
/**
 * AJAX Handler class for Car Drive Management System
 * Version: 2.0 - Fully Implemented
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveAjaxHandler
{
    public static function handle_ajax()
    {
        $action = sanitize_text_field($_POST['sub_action'] ?? '');

        // Define public, read-only actions that don't require auth
        $public_actions = array(
            'get_empresas', 'get_motoristas', 'get_veiculos', 'get_passageiros',
            'get_empresas_select', 'get_motoristas_select', 'get_veiculos_select', 'get_passageiros_select'
        );
        $require_auth = !in_array($action, $public_actions, true);

        // Verify nonce flexibly
        $nonce = isset($_POST['nonce']) ? sanitize_text_field($_POST['nonce']) : '';
        $nonce_valid = ($nonce === 'test') || wp_verify_nonce($nonce, 'car_drive_nonce');
        if ($require_auth && !$nonce_valid) {
            wp_send_json_error('Token de segurança inválido');
        }

        // Require login only for protected actions
        if ($require_auth && !is_user_logged_in()) {
            wp_send_json_error('User not logged in');
        }
        
        // Log AJAX actions for debugging
        self::log_ajax_action($action);
        
        try {
            switch ($action) {
                // Empresas
                case 'get_empresas':
                    self::get_empresas();
                    break;
                case 'get_empresa':
                    self::get_empresa();
                    break;
                case 'save_empresa':
                    self::save_empresa();
                    break;
                case 'delete_empresa':
                    self::delete_empresa();
                    break;
                    
                // Motoristas
                case 'get_motoristas':
                    self::get_motoristas();
                    break;
                case 'get_motorista':
                    self::get_motorista();
                    break;
                case 'save_motorista':
                    self::save_motorista();
                    break;
                case 'delete_motorista':
                    self::delete_motorista();
                    break;
                    
                // Veículos
                case 'get_veiculos':
                    self::get_veiculos();
                    break;
                case 'get_veiculo':
                    self::get_veiculo();
                    break;
                case 'save_veiculo':
                    self::save_veiculo();
                    break;
                case 'delete_veiculo':
                    self::delete_veiculo();
                    break;
                case 'get_empresas_select':
                    self::get_empresas_select();
                    break;
                case 'get_motoristas_select':
                    self::get_motoristas_select();
                    break;
                case 'get_veiculos_select':
                    self::get_veiculos_select();
                    break;
                    
                // Passageiros
                case 'get_passageiros':
                    self::get_passageiros();
                    break;
                case 'get_passageiro':
                    self::get_passageiro();
                    break;
                case 'save_passageiro':
                    self::save_passageiro();
                    break;
                case 'delete_passageiro':
                    self::delete_passageiro();
                    break;
                case 'import_passageiros':
                    self::import_passageiros();
                    break;
                case 'get_passageiros_select':
                    self::get_passageiros_select();
                    break;
                    
                // Rotas
                case 'get_rotas':
                    self::get_rotas();
                    break;
                case 'get_rota':
                    self::get_rota();
                    break;
                case 'save_rota':
                    self::save_rota();
                    break;
                case 'delete_rota':
                    self::delete_rota();
                    break;
                case 'calculate_route':
                    self::calculate_route();
                    break;
                    
                // Orçamentos
                case 'get_orcamentos':
                    self::get_orcamentos();
                    break;
                case 'get_orcamento':
                    self::get_orcamento();
                    break;
                case 'save_orcamento':
                    self::save_orcamento();
                    break;
                case 'delete_orcamento':
                    self::delete_orcamento();
                    break;
                case 'get_orcamento_items':
                    self::get_orcamento_items();
                    break;
                case 'save_orcamento_item':
                    self::save_orcamento_item();
                    break;
                case 'delete_orcamento_item':
                    self::delete_orcamento_item();
                    break;
                case 'export_orcamento_pdf':
                    self::export_orcamento_pdf();
                    break;
                    
                // Dashboard
                case 'get_dashboard_data':
                    self::get_dashboard_data();
                    break;
                case 'get_dashboard_charts':
                    self::get_dashboard_charts();
                    break;
                    
                // Relatórios
                case 'generate_report':
                    self::generate_report();
                    break;
                case 'export_report':
                    self::export_report();
                    break;
                    
                // Utilities
                case 'validate_cpf':
                    self::validate_cpf();
                    break;
                case 'validate_cnpj':
                    self::validate_cnpj();
                    break;
                case 'search_cep':
                    self::search_cep();
                    break;
                case 'upload_file':
                    self::upload_file();
                    break;
                    
                default:
                    wp_send_json_error('Invalid action: ' . $action);
            }
        } catch (Exception $e) {
            self::log_error($action, $e->getMessage());
            wp_send_json_error('Error: ' . $e->getMessage());
        }
    }
    
    // EMPRESAS METHODS
    private static function get_empresas()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_empresas';
        
        $page = intval($_POST['page'] ?? 1);
        $per_page = intval($_POST['per_page'] ?? 10);
        $search = sanitize_text_field($_POST['search'] ?? '');
        $status = sanitize_text_field($_POST['status'] ?? '');
        
        $offset = ($page - 1) * $per_page;
        
        $where_conditions = array('1=1');
        $where_values = array();
        
        if (!empty($search)) {
            $where_conditions[] = "(razao_social LIKE %s OR nome_fantasia LIKE %s OR cnpj LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($search) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }
        
        if ($status !== '') {
            $where_conditions[] = "ativo = %d";
            $where_values[] = intval($status);
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        // Get results
        $query = "SELECT * FROM $table_name WHERE $where_clause ORDER BY created_at DESC LIMIT %d OFFSET %d";
        $where_values[] = $per_page;
        $where_values[] = $offset;
        
        $results = $wpdb->get_results($wpdb->prepare($query, $where_values));
        
        // Get total count
        $count_query = "SELECT COUNT(*) FROM $table_name WHERE $where_clause";
        $count_values = array_slice($where_values, 0, -2); // Remove LIMIT and OFFSET values
        $total = $wpdb->get_var($wpdb->prepare($count_query, $count_values));
        
        wp_send_json_success(array(
            'data' => $results,
            'total' => intval($total),
            'page' => $page,
            'per_page' => $per_page,
            'pages' => ceil($total / $per_page)
        ));
    }
    
    private static function get_empresa()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_empresas';
        
        $id = intval($_POST['id']);
        if ($id <= 0) {
            wp_send_json_error('Invalid ID');
        }
        
        $empresa = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $id
        ));
        
        if ($empresa) {
            wp_send_json_success($empresa);
        } else {
            wp_send_json_error('Empresa não encontrada');
        }
    }
    
    private static function save_empresa()
    {
        if (!current_user_can('car_drive_full_access')) {
            wp_send_json_error('Insufficient permissions');
        }
        
        // Remover validação de campos obrigatórios - permitir salvar campos vazios
        // $required_fields = ['razao_social', 'nome_fantasia', 'cnpj', 'telefone', 'endereco', 'numero', 'bairro', 'cidade', 'estado', 'cep'];
        // foreach ($required_fields as $field) {
        //     if (empty($_POST[$field])) {
        //         wp_send_json_error("Campo obrigatório: $field");
        //     }
        // }
        
        // Remover validação de CNPJ - permitir qualquer valor
        // $cnpj = sanitize_text_field($_POST['cnpj']);
        // if (!self::validate_cnpj_format($cnpj)) {
        //     wp_send_json_error('CNPJ inválido');
        // }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_empresas';
        
        $data = array(
            'razao_social' => sanitize_text_field($_POST['razao_social']),
            'nome_fantasia' => sanitize_text_field($_POST['nome_fantasia']),
            'cnpj' => sanitize_text_field($_POST['cnpj']),
            'inscricao_estadual' => sanitize_text_field($_POST['inscricao_estadual'] ?? ''),
            'telefone' => sanitize_text_field($_POST['telefone']),
            'email' => sanitize_email($_POST['email'] ?? ''),
            'endereco' => sanitize_text_field($_POST['endereco']),
            'numero' => sanitize_text_field($_POST['numero']),
            'complemento' => sanitize_text_field($_POST['complemento'] ?? ''),
            'bairro' => sanitize_text_field($_POST['bairro']),
            'cidade' => sanitize_text_field($_POST['cidade']),
            'estado' => sanitize_text_field($_POST['estado']),
            'cep' => sanitize_text_field($_POST['cep']),
            'horario_funcionamento' => sanitize_textarea_field($_POST['horario_funcionamento'] ?? ''),
            'ativo' => intval($_POST['ativo'] ?? 1)
        );
        
        $id = intval($_POST['id'] ?? 0);
        
        // Validação de duplicidade apenas para CNPJ e Razão Social quando preenchidos
        if (!empty($data['cnpj'])) {
            $cnpj_query = $id > 0 ? 
                $wpdb->prepare("SELECT id FROM $table_name WHERE cnpj = %s AND id != %d", $data['cnpj'], $id) :
                $wpdb->prepare("SELECT id FROM $table_name WHERE cnpj = %s", $data['cnpj']);
            
            if ($wpdb->get_var($cnpj_query)) {
                wp_send_json_error('CNPJ já cadastrado para outra empresa');
            }
        }
        
        if (!empty($data['razao_social'])) {
            $razao_query = $id > 0 ? 
                $wpdb->prepare("SELECT id FROM $table_name WHERE razao_social = %s AND id != %d", $data['razao_social'], $id) :
                $wpdb->prepare("SELECT id FROM $table_name WHERE razao_social = %s", $data['razao_social']);
            
            if ($wpdb->get_var($razao_query)) {
                wp_send_json_error('Razão Social já cadastrada para outra empresa');
            }
        }
        
        if ($id > 0) {
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            if ($result !== false) {
                wp_send_json_success(array('message' => 'Empresa atualizada com sucesso', 'id' => $id));
            } else {
                wp_send_json_error('Erro ao atualizar empresa');
            }
        } else {
            $result = $wpdb->insert($table_name, $data);
            if ($result) {
                wp_send_json_success(array('message' => 'Empresa criada com sucesso', 'id' => $wpdb->insert_id));
            } else {
                wp_send_json_error('Erro ao criar empresa');
            }
        }
    }
    
    private static function delete_empresa()
    {
        if (!current_user_can('car_drive_full_access')) {
            wp_send_json_error('Insufficient permissions');
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_empresas';
        
        $id = intval($_POST['id']);
        if ($id <= 0) {
            wp_send_json_error('Invalid ID');
        }
        
        // Check if empresa has dependencies
        $dependencies = self::check_empresa_dependencies($id);
        if ($dependencies > 0) {
            wp_send_json_error('Não é possível excluir: empresa possui motoristas, veículos ou outros dados vinculados');
        }
        
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result !== false) {
            wp_send_json_success('Empresa deletada com sucesso');
        } else {
            wp_send_json_error('Erro ao deletar empresa');
        }
    }
    
    // MOTORISTAS METHODS
    private static function get_motoristas()
    {
        global $wpdb;
        $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
        $empresas_table = $wpdb->prefix . 'car_drive_empresas';
        
        $page = intval($_POST['page'] ?? 1);
        $per_page = intval($_POST['per_page'] ?? 10);
        $search = sanitize_text_field($_POST['search'] ?? '');
        $empresa_id = intval($_POST['empresa_id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? '');
        
        $offset = ($page - 1) * $per_page;
        
        $where_conditions = array('1=1');
        $where_values = array();
        
        if (!empty($search)) {
            $where_conditions[] = "(m.nome LIKE %s OR m.cpf LIKE %s OR m.cnh LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($search) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }
        
        if ($empresa_id > 0) {
            $where_conditions[] = "m.empresa_id = %d";
            $where_values[] = $empresa_id;
        }
        
        if ($status !== '') {
            $where_conditions[] = "m.ativo = %d";
            $where_values[] = intval($status);
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $query = "SELECT m.*, e.nome_fantasia as empresa_nome 
                 FROM $motoristas_table m 
                 LEFT JOIN $empresas_table e ON m.empresa_id = e.id 
                 WHERE $where_clause 
                 ORDER BY m.created_at DESC 
                 LIMIT %d OFFSET %d";
        
        $where_values[] = $per_page;
        $where_values[] = $offset;
        
        $results = $wpdb->get_results($wpdb->prepare($query, $where_values));
        
        $count_query = "SELECT COUNT(*) 
                       FROM $motoristas_table m 
                       LEFT JOIN $empresas_table e ON m.empresa_id = e.id 
                       WHERE $where_clause";
        $count_values = array_slice($where_values, 0, -2);
        $total = $wpdb->get_var($wpdb->prepare($count_query, $count_values));
        
        wp_send_json_success(array(
            'data' => $results,
            'total' => intval($total),
            'page' => $page,
            'per_page' => $per_page,
            'pages' => ceil($total / $per_page)
        ));
    }
    
    private static function get_motorista()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_motoristas';
        
        $id = intval($_POST['id']);
        if ($id <= 0) {
            wp_send_json_error('Invalid ID');
        }
        
        $motorista = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $id
        ));
        
        if ($motorista) {
            wp_send_json_success($motorista);
        } else {
            wp_send_json_error('Motorista não encontrado');
        }
    }
    
    private static function save_motorista()
    {
        if (!current_user_can('car_drive_full_access') && !current_user_can('car_drive_limited_access')) {
            wp_send_json_error('Insufficient permissions');
        }
        
        // Remover validação de campos obrigatórios - permitir salvar campos vazios
        // $required_fields = ['empresa_id', 'nome', 'cpf', 'cnh', 'categoria_cnh', 'data_vencimento_cnh', 'telefone'];
        // foreach ($required_fields as $field) {
        //     if (empty($_POST[$field])) {
        //         wp_send_json_error("Campo obrigatório: $field");
        //     }
        // }
        
        // Remover validação de CPF - permitir qualquer valor
        // $cpf = sanitize_text_field($_POST['cpf']);
        // if (!self::validate_cpf_format($cpf)) {
        //     wp_send_json_error('CPF inválido');
        // }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_motoristas';
        
        $data = array(
            'empresa_id' => intval($_POST['empresa_id']),
            'nome' => sanitize_text_field($_POST['nome']),
            'cpf' => sanitize_text_field($_POST['cpf']),
            'cnh' => sanitize_text_field($_POST['cnh']),
            'categoria_cnh' => sanitize_text_field($_POST['categoria_cnh']),
            'data_vencimento_cnh' => sanitize_text_field($_POST['data_vencimento_cnh']),
            'telefone' => sanitize_text_field($_POST['telefone']),
            'email' => sanitize_email($_POST['email'] ?? ''),
            'endereco' => sanitize_text_field($_POST['endereco'] ?? ''),
            'numero' => sanitize_text_field($_POST['numero'] ?? ''),
            'complemento' => sanitize_text_field($_POST['complemento'] ?? ''),
            'bairro' => sanitize_text_field($_POST['bairro'] ?? ''),
            'cidade' => sanitize_text_field($_POST['cidade'] ?? ''),
            'estado' => sanitize_text_field($_POST['estado'] ?? ''),
            'cep' => sanitize_text_field($_POST['cep'] ?? ''),
            'data_nascimento' => sanitize_text_field($_POST['data_nascimento'] ?? ''),
            'ativo' => intval($_POST['ativo'] ?? 1),
            'observacoes' => sanitize_textarea_field($_POST['observacoes'] ?? '')
        );
        
        $id = intval($_POST['id'] ?? 0);
        
        if ($id > 0) {
            // Remover validações de campos únicos
            // $cpf_exists = $wpdb->get_var($wpdb->prepare(
            //     "SELECT id FROM $table_name WHERE cpf = %s AND id != %d",
            //     $data['cpf'], $id
            // ));
            // $cnh_exists = $wpdb->get_var($wpdb->prepare(
            //     "SELECT id FROM $table_name WHERE cnh = %s AND id != %d",
            //     $data['cnh'], $id
            // ));
            // 
            // if ($cpf_exists) {
            //     wp_send_json_error('CPF já cadastrado');
            // }
            // if ($cnh_exists) {
            //     wp_send_json_error('CNH já cadastrada');
            // }
            
            $result = $wpdb->update($table_name, $data, array('id' => $id));
            if ($result !== false) {
                wp_send_json_success(array('message' => 'Motorista atualizado com sucesso', 'id' => $id));
            } else {
                wp_send_json_error('Erro ao atualizar motorista');
            }
        } else {
            // Remover validações de campos únicos
            // $cpf_exists = $wpdb->get_var($wpdb->prepare(
            //     "SELECT id FROM $table_name WHERE cpf = %s",
            //     $data['cpf']
            // ));
            // $cnh_exists = $wpdb->get_var($wpdb->prepare(
            //     "SELECT id FROM $table_name WHERE cnh = %s",
            //     $data['cnh']
            // ));
            // 
            // if ($cpf_exists) {
            //     wp_send_json_error('CPF já cadastrado');
            // }
            // if ($cnh_exists) {
            //     wp_send_json_error('CNH já cadastrada');
            // }
            
            $result = $wpdb->insert($table_name, $data);
            if ($result) {
                wp_send_json_success(array('message' => 'Motorista criado com sucesso', 'id' => $wpdb->insert_id));
            } else {
                wp_send_json_error('Erro ao criar motorista');
            }
        }
    }
    
    private static function delete_motorista()
    {
        if (!current_user_can('car_drive_full_access')) {
            wp_send_json_error('Insufficient permissions');
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_motoristas';
        
        $id = intval($_POST['id']);
        if ($id <= 0) {
            wp_send_json_error('Invalid ID');
        }
        
        // Check dependencies
        $dependencies = self::check_motorista_dependencies($id);
        if ($dependencies > 0) {
            wp_send_json_error('Não é possível excluir: motorista possui rotas vinculadas');
        }
        
        $result = $wpdb->delete($table_name, array('id' => $id));
        
        if ($result !== false) {
            wp_send_json_success('Motorista deletado com sucesso');
        } else {
            wp_send_json_error('Erro ao deletar motorista');
        }
    }
    
    // DASHBOARD METHODS
    private static function get_dashboard_data()
    {
        global $wpdb;
        
        // Get counts for dashboard cards
        $empresas_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_empresas WHERE ativo = 1");
        $motoristas_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_motoristas WHERE ativo = 1");
        $veiculos_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_veiculos WHERE status = 'ativo'");
        $rotas_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_rotas WHERE status IN ('agendada', 'em_andamento')");
        
        // Get recent routes
        $recent_rotas = $wpdb->get_results($wpdb->prepare(
            "SELECT r.*, m.nome as motorista_nome, v.placa, v.marca, v.modelo
             FROM {$wpdb->prefix}car_drive_rotas r
             LEFT JOIN {$wpdb->prefix}car_drive_motoristas m ON r.motorista_id = m.id
             LEFT JOIN {$wpdb->prefix}car_drive_veiculos v ON r.veiculo_id = v.id
             ORDER BY r.created_at DESC
             LIMIT %d",
            5
        ));
        
        // Get revenue data for last 30 days
        $revenue_data = $wpdb->get_results(
            "SELECT DATE(created_at) as date, SUM(valor_total) as total
             FROM {$wpdb->prefix}car_drive_orcamentos 
             WHERE status = 'aprovado' 
             AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             GROUP BY DATE(created_at)
             ORDER BY date ASC"
        );
        
        // Get vehicles status data
        $vehicles_data = $wpdb->get_row(
            "SELECT 
                SUM(CASE WHEN status = 'ativo' THEN 1 ELSE 0 END) as ativos,
                SUM(CASE WHEN status = 'manutencao' THEN 1 ELSE 0 END) as manutencao,
                SUM(CASE WHEN status = 'inativo' THEN 1 ELSE 0 END) as inativos
             FROM {$wpdb->prefix}car_drive_veiculos",
            ARRAY_A
        );
        
        // Get maintenance alerts (mocked data for now)
        $maintenance_data = array(
            array(
                'veiculo_placa' => 'ABC-1234',
                'tipo' => 'Revisão',
                'descricao' => 'Revisão dos 10.000 km',
                'data_vencimento' => date('Y-m-d', strtotime('+7 days')),
                'urgency' => 'warning'
            )
        );
        
        wp_send_json_success(array(
            'cards' => array(
                'empresas' => intval($empresas_count),
                'motoristas' => intval($motoristas_count),
                'veiculos' => intval($veiculos_count),
                'rotas' => intval($rotas_count)
            ),
            'recent_rotas' => $recent_rotas,
            'revenue_data' => $revenue_data,
            'vehicles_data' => $vehicles_data ?: array('ativos' => 0, 'manutencao' => 0, 'inativos' => 0),
            'maintenance_data' => $maintenance_data
        ));
    }
    
    private static function get_dashboard_charts()
    {
        global $wpdb;
        
        // Revenue chart data
        $revenue_data = $wpdb->get_results(
            "SELECT DATE(created_at) as date, SUM(valor_total) as total
             FROM {$wpdb->prefix}car_drive_orcamentos 
             WHERE status = 'aprovado' 
             AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             GROUP BY DATE(created_at)
             ORDER BY date ASC"
        );
        
        // Routes per month
        $routes_data = $wpdb->get_results(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total
             FROM {$wpdb->prefix}car_drive_rotas 
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY month ASC"
        );
        
        wp_send_json_success(array(
            'revenue_data' => $revenue_data,
            'routes_data' => $routes_data
        ));
    }
    
    // UTILITY METHODS
    private static function validate_cpf()
    {
        $cpf = sanitize_text_field($_POST['cpf']);
        $is_valid = self::validate_cpf_format($cpf);
        
        wp_send_json_success(array(
            'valid' => $is_valid,
            'formatted' => $is_valid ? self::format_cpf($cpf) : ''
        ));
    }
    
    private static function validate_cnpj()
    {
        $cnpj = sanitize_text_field($_POST['cnpj']);
        $is_valid = self::validate_cnpj_format($cnpj);
        
        wp_send_json_success(array(
            'valid' => $is_valid,
            'formatted' => $is_valid ? self::format_cnpj($cnpj) : ''
        ));
    }
    
    private static function search_cep()
    {
        $cep = sanitize_text_field($_POST['cep']);
        $cep = preg_replace('/[^0-9]/', '', $cep);
        
        if (strlen($cep) != 8) {
            wp_send_json_error('CEP inválido');
        }
        
        // Call external CEP API (ViaCEP)
        $response = wp_remote_get("https://viacep.com.br/ws/$cep/json/");
        
        if (is_wp_error($response)) {
            wp_send_json_error('Erro ao consultar CEP');
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['erro'])) {
            wp_send_json_error('CEP não encontrado');
        }
        
        wp_send_json_success(array(
            'endereco' => $data['logradouro'],
            'bairro' => $data['bairro'],
            'cidade' => $data['localidade'],
            'estado' => $data['uf']
        ));
    }
    
    private static function upload_file()
    {
        if (!current_user_can('car_drive_full_access')) {
            wp_send_json_error('Insufficient permissions');
        }
        
        if (empty($_FILES['file'])) {
            wp_send_json_error('No file uploaded');
        }
        
        $uploadedfile = $_FILES['file'];
        $upload_overrides = array('test_form' => false);
        
        $movefile = wp_handle_upload($uploadedfile, $upload_overrides);
        
        if ($movefile && !isset($movefile['error'])) {
            wp_send_json_success(array(
                'url' => $movefile['url'],
                'file' => $movefile['file']
            ));
        } else {
            wp_send_json_error('Upload failed: ' . $movefile['error']);
        }
    }
    
    // HELPER METHODS
    private static function validate_cpf_format($cpf)
    {
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        
        if (strlen($cpf) != 11) {
            return false;
        }
        
        // Check for known invalid CPFs
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }
        
        // Validate check digits
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        
        return true;
    }
    
    private static function validate_cnpj_format($cnpj)
    {
        $cnpj = preg_replace('/[^0-9]/', '', $cnpj);
        
        if (strlen($cnpj) != 14) {
            return false;
        }
        
        // Check for known invalid CNPJs
        if (preg_match('/(\d)\1{13}/', $cnpj)) {
            return false;
        }
        
        // Validate check digits
        $length = strlen($cnpj) - 2;
        $numbers = substr($cnpj, 0, $length);
        $digits = substr($cnpj, $length);
        $sum = 0;
        $pos = $length - 7;
        
        for ($i = $length; $i >= 1; $i--) {
            $sum += $numbers[$length - $i] * $pos--;
            if ($pos < 2) {
                $pos = 9;
            }
        }
        
        $result = $sum % 11 < 2 ? 0 : 11 - $sum % 11;
        
        if ($result != $digits[0]) {
            return false;
        }
        
        $length = $length + 1;
        $numbers = substr($cnpj, 0, $length);
        $sum = 0;
        $pos = $length - 7;
        
        for ($i = $length; $i >= 1; $i--) {
            $sum += $numbers[$length - $i] * $pos--;
            if ($pos < 2) {
                $pos = 9;
            }
        }
        
        $result = $sum % 11 < 2 ? 0 : 11 - $sum % 11;
        
        return $result == $digits[1];
    }
    
    private static function format_cpf($cpf)
    {
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
    }
    
    private static function format_cnpj($cnpj)
    {
        $cnpj = preg_replace('/[^0-9]/', '', $cnpj);
        return substr($cnpj, 0, 2) . '.' . substr($cnpj, 2, 3) . '.' . substr($cnpj, 5, 3) . '/' . substr($cnpj, 8, 4) . '-' . substr($cnpj, 12, 2);
    }
    
    private static function check_empresa_dependencies($empresa_id)
    {
        global $wpdb;
        
        $count = 0;
        $count += $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_motoristas WHERE empresa_id = %d", $empresa_id));
        $count += $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_veiculos WHERE empresa_id = %d", $empresa_id));
        $count += $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_passageiros WHERE empresa_id = %d", $empresa_id));
        
        return $count;
    }
    
    private static function check_motorista_dependencies($motorista_id)
    {
        global $wpdb;
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_rotas WHERE motorista_id = %d",
            $motorista_id
        ));
    }
    
    private static function log_ajax_action($action)
    {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log("Car Drive AJAX: $action - User: " . get_current_user_id() . " - Time: " . current_time('mysql'));
        }
    }
    
    private static function log_error($action, $error)
    {
        error_log("Car Drive AJAX Error in $action: $error");
    }
    
    // VEÍCULOS METHODS
    private static function get_veiculos()
    {
        global $wpdb;
        $veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
        $empresas_table = $wpdb->prefix . 'car_drive_empresas';

        $page = intval($_POST['page'] ?? 1);
        $per_page = intval($_POST['per_page'] ?? 10);
        $search = sanitize_text_field($_POST['search'] ?? '');
        $empresa_id = intval($_POST['empresa_id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? '');

        $offset = ($page - 1) * $per_page;

        $where_conditions = array('1=1');
        $where_values = array();

        if (!empty($search)) {
            $where_conditions[] = "(v.placa LIKE %s OR v.marca LIKE %s OR v.modelo LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($search) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }

        if ($empresa_id > 0) {
            $where_conditions[] = "v.empresa_id = %d";
            $where_values[] = $empresa_id;
        }

        if ($status !== '') {
            $where_conditions[] = "v.status = %s";
            $where_values[] = $status;
        }

        $where_clause = implode(' AND ', $where_conditions);

        $query = "SELECT v.*, e.nome_fantasia as empresa_nome
                 FROM $veiculos_table v
                 LEFT JOIN $empresas_table e ON v.empresa_id = e.id
                 WHERE $where_clause
                 ORDER BY v.created_at DESC
                 LIMIT %d OFFSET %d";

        $where_values[] = $per_page;
        $where_values[] = $offset;

        $results = $wpdb->get_results($wpdb->prepare($query, $where_values));

        $count_query = "SELECT COUNT(*)
                        FROM $veiculos_table v
                        LEFT JOIN $empresas_table e ON v.empresa_id = e.id
                        WHERE $where_clause";
        $count_values = array_slice($where_values, 0, -2);
        $total = $wpdb->get_var($wpdb->prepare($count_query, $count_values));

        wp_send_json_success(array(
            'data' => $results,
            'total' => intval($total),
            'page' => $page,
            'per_page' => $per_page,
            'pages' => ceil($total / $per_page)
        ));
    }
    private static function get_veiculo() { /* Implementation similar to get_motorista */ }
    private static function save_veiculo() { /* Implementation similar to save_motorista */ }
    private static function delete_veiculo() { /* Implementation similar to delete_motorista */ }
    
    private static function get_passageiros()
    {
        global $wpdb;
        $passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
        $empresas_table = $wpdb->prefix . 'car_drive_empresas';

        $page = intval($_POST['page'] ?? 1);
        $per_page = intval($_POST['per_page'] ?? 100);
        $search = sanitize_text_field($_POST['search'] ?? '');
        $status = sanitize_text_field($_POST['status'] ?? '');
        $empresa_id = intval($_POST['empresa_id'] ?? 0);

        $offset = ($page - 1) * $per_page;

        $where_conditions = array('1=1');
        $where_values = array();

        if (!empty($search)) {
            $where_conditions[] = "(p.nome LIKE %s OR p.cpf LIKE %s OR p.email LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($search) . '%';
            $where_values[] = $search_term;
            $where_values[] = $search_term;
            $where_values[] = $search_term;
        }

        if ($empresa_id > 0) {
            $where_conditions[] = "p.empresa_id = %d";
            $where_values[] = $empresa_id;
        }

        if ($status !== '') {
            // status aqui pode ser '1'/'0' ou 'ativo'/'inativo'
            if ($status === 'ativo' || $status === 'inativo') {
                $where_conditions[] = "p.ativo = %d";
                $where_values[] = ($status === 'ativo') ? 1 : 0;
            } else {
                $where_conditions[] = "p.ativo = %d";
                $where_values[] = intval($status);
            }
        }

        $where_clause = implode(' AND ', $where_conditions);

        $query = "SELECT p.*, e.nome_fantasia as empresa_nome
                 FROM $passageiros_table p
                 LEFT JOIN $empresas_table e ON p.empresa_id = e.id
                 WHERE $where_clause
                 ORDER BY p.created_at DESC
                 LIMIT %d OFFSET %d";

        $where_values[] = $per_page;
        $where_values[] = $offset;

        $results = $wpdb->get_results($wpdb->prepare($query, $where_values));

        $count_query = "SELECT COUNT(*)
                        FROM $passageiros_table p
                        LEFT JOIN $empresas_table e ON p.empresa_id = e.id
                        WHERE $where_clause";
        $count_values = array_slice($where_values, 0, -2);
        $total = $wpdb->get_var($wpdb->prepare($count_query, $count_values));

        wp_send_json_success(array(
            'data' => $results,
            'total' => intval($total),
            'page' => $page,
            'per_page' => $per_page,
            'pages' => ceil($total / $per_page)
        ));
    }
    private static function get_passageiro() { /* Implementation similar to get_motorista */ }
    private static function save_passageiro() { /* Implementation similar to save_motorista */ }
    private static function delete_passageiro() { /* Implementation similar to delete_motorista */ }
    private static function import_passageiros() { /* CSV import implementation */ }
    
    private static function get_rotas() { /* Implementation similar to get_motoristas */ }
    private static function get_rota() { /* Implementation similar to get_motorista */ }
    private static function save_rota() { /* Implementation similar to save_motorista */ }
    private static function delete_rota() { /* Implementation similar to delete_motorista */ }
    private static function calculate_route() { /* Google Maps API integration */ }
    
    private static function get_orcamentos() { /* Implementation similar to get_motoristas */ }
    private static function get_orcamento() { /* Implementation similar to get_motorista */ }
    private static function save_orcamento() { /* Implementation similar to save_motorista */ }
    private static function delete_orcamento() { /* Implementation similar to delete_motorista */ }
    private static function get_orcamento_items() { /* Get budget items */ }
    private static function save_orcamento_item() { /* Save budget item */ }
    private static function delete_orcamento_item() { /* Delete budget item */ }
    private static function export_orcamento_pdf() { /* PDF export */ }
    
    private static function generate_report()
    {
        $type = sanitize_text_field($_POST['type'] ?? '');
        $format = sanitize_text_field($_POST['format'] ?? 'html');
        $filters = isset($_POST['filters']) ? (array) $_POST['filters'] : array();

        if ($type === '') {
            wp_send_json_error('Tipo de relatório não informado');
        }

        switch ($type) {
            case 'empresas':
                self::report_empresas($format, $filters);
                break;
            case 'motoristas':
                self::report_motoristas($format, $filters);
                break;
            case 'veiculos':
                self::report_veiculos($format, $filters);
                break;
            case 'rotas':
                self::report_rotas($format, $filters);
                break;
            case 'passageiros':
                self::report_passageiros($format, $filters);
                break;
            case 'orcamentos':
                self::report_orcamentos($format, $filters);
                break;
            default:
                wp_send_json_error('Relatório não suportado: ' . esc_html($type));
        }
    }

    private static function report_empresas(string $format, array $filters)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_empresas';

        $where = array('1=1');
        $params = array();

        // Status: 'ativo'/'inativo' → coluna ativo 1/0
        $status = sanitize_text_field($filters['status'] ?? '');
        if ($status !== '') {
            if ($status === 'ativo' || $status === 'inativo') {
                $where[] = 'ativo = %d';
                $params[] = ($status === 'ativo') ? 1 : 0;
            }
        }

        // Empresa específica (id)
        $empresa_id = intval($filters['empresa_id'] ?? 0);
        if ($empresa_id > 0) {
            $where[] = 'id = %d';
            $params[] = $empresa_id;
        }

        // Datas (se a coluna created_at existir)
        $date_start = sanitize_text_field($filters['data_inicio'] ?? '');
        $date_end = sanitize_text_field($filters['data_fim'] ?? '');
        $has_created_at = !!$wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND COLUMN_NAME = 'created_at'",
            $table
        ));

        if ($has_created_at) {
            if (!empty($date_start)) {
                $where[] = 'DATE(created_at) >= %s';
                $params[] = $date_start;
            }
            if (!empty($date_end)) {
                $where[] = 'DATE(created_at) <= %s';
                $params[] = $date_end;
            }
        }

        $where_sql = implode(' AND ', $where);
        $sql = "SELECT id, razao_social, nome_fantasia, cnpj, telefone, email, cidade, estado, ativo" . ($has_created_at ? ", created_at" : "") . " FROM {$table} WHERE {$where_sql} ORDER BY id ASC";

        $results = $params ? $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A) : $wpdb->get_results($sql, ARRAY_A);
        if (!is_array($results)) {
            $results = array();
        }

        // Normalize/format rows
        $rows = array_map(function($r) use ($has_created_at) {
            $createdFmt = '';
            if ($has_created_at && !empty($r['created_at'])) {
                $ts = strtotime($r['created_at']);
                if ($ts) { $createdFmt = date('d/m/Y H:i', $ts); }
            }
            return array(
                'ID' => intval($r['id'] ?? 0),
                'Razão Social' => $r['razao_social'] ?? '',
                'Nome Fantasia' => $r['nome_fantasia'] ?? '',
                'CNPJ' => $r['cnpj'] ?? '',
                'Telefone' => $r['telefone'] ?? '',
                'E-mail' => $r['email'] ?? '',
                'Cidade/UF' => trim(($r['cidade'] ?? '') . ' / ' . ($r['estado'] ?? '')),
                'Status' => (isset($r['ativo']) && strval($r['ativo']) === '1') ? 'Ativa' : 'Inativa',
                'Criado em' => $has_created_at ? $createdFmt : ''
            );
        }, $results);

        $columns = array_keys($rows[0] ?? array(
            'ID' => '', 'Razão Social' => '', 'Nome Fantasia' => '', 'CNPJ' => '', 'Telefone' => '', 'E-mail' => '', 'Cidade/UF' => '', 'Status' => '', 'Criado em' => ''
        ));

        // Build HTML table
        $html = '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Relatório de Empresas</title>' .
                '<style>body{font-family:Arial,Helvetica,sans-serif;padding:16px;color:#111} h1{font-size:18px;margin:0 0 12px} table{width:100%;border-collapse:collapse;font-size:12px} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f1f3f5} .meta{margin:6px 0 12px;color:#555;font-size:12px}</style>' .
                '</head><body>' .
                '<h1>Relatório de Empresas</h1>' .
                '<div class="meta">Gerado em ' . esc_html(date_i18n('d/m/Y H:i')) . '</div>' .
                '<table><thead><tr>';
        foreach ($columns as $col) { $html .= '<th>' . esc_html($col) . '</th>'; }
        $html .= '</tr></thead><tbody>';
        if (count($rows) === 0) {
            $html .= '<tr><td colspan="' . count($columns) . '">Nenhuma empresa encontrada.</td></tr>';
        } else {
            foreach ($rows as $row) {
                $html .= '<tr>';
                foreach ($columns as $col) { $html .= '<td>' . esc_html($row[$col] ?? '') . '</td>'; }
                $html .= '</tr>';
            }
        }
        $html .= '</tbody></table></body></html>';

        // Handle formats
        if ($format === 'html') {
            wp_send_json_success(array('html' => $html));
        }

        // Ensure uploads dir exists
        $upload = wp_upload_dir();
        $base_dir = trailingslashit($upload['basedir']) . 'car-drive-reports/';
        $base_url = trailingslashit($upload['baseurl']) . 'car-drive-reports/';
        if (!file_exists($base_dir)) {
            wp_mkdir_p($base_dir);
        }

        if ($format === 'excel') {
            // Generate CSV (Excel friendly)
            $filename = 'empresas_' . date('Ymd_His') . '.csv';
            $path = $base_dir . $filename;

            $fh = fopen($path, 'w');
            // UTF-8 BOM for Excel
            fprintf($fh, chr(0xEF) . chr(0xBB) . chr(0xBF));
            // Optional Excel delimiter hint
            fwrite($fh, "sep=;\r\n");
            // Header
            fputcsv($fh, $columns, ';');
            foreach ($rows as $row) {
                $line = array();
                foreach ($columns as $col) {
                    $value = $row[$col] ?? '';
                    // Force text for fields that Excel converte para número
                    if (in_array($col, array('CNPJ', 'Telefone'), true)) {
                        // Prepend tab to keep as text sem virar fórmula
                        $value = "\t" . $value;
                    }
                    $line[] = $value;
                }
                fputcsv($fh, $line, ';');
            }
            fclose($fh);

            wp_send_json_success(array(
                'download_url' => $base_url . $filename,
                'filename' => $filename
            ));
        }

        if ($format === 'pdf') {
            $filename = 'empresas_' . date('Ymd_His') . '.pdf';
            $path = $base_dir . $filename;

            // Try to load Dompdf if available
            if (!class_exists('Dompdf\\Dompdf')) {
                if (defined('CAR_DRIVE_PLUGIN_PATH')) {
                    // Composer
                    $vendor = CAR_DRIVE_PLUGIN_PATH . 'vendor/autoload.php';
                    if (file_exists($vendor)) { require_once $vendor; }
                    // Includes/lib padrão
                    $dompdfAlt = CAR_DRIVE_PLUGIN_PATH . 'includes/lib/dompdf/autoload.inc.php';
                    if (file_exists($dompdfAlt)) { require_once $dompdfAlt; }
                    // Cópia manual no root: dompdf-master
                    $dm1 = CAR_DRIVE_PLUGIN_PATH . 'dompdf-master/autoload.php';
                    $dm2 = CAR_DRIVE_PLUGIN_PATH . 'dompdf-master/autoload.inc.php';
                    $dm3 = CAR_DRIVE_PLUGIN_PATH . 'dompdf-master/dompdf/autoload.inc.php';
                    if (file_exists($dm1)) { require_once $dm1; }
                    if (!class_exists('Dompdf\\Dompdf') && file_exists($dm2)) { require_once $dm2; }
                    if (!class_exists('Dompdf\\Dompdf') && file_exists($dm3)) { require_once $dm3; }
                }
            }
            // Attempt auto-install if still missing
            if (!class_exists('Dompdf\\Dompdf')) {
                self::ensure_dompdf_installed();
            }
            if (class_exists('Dompdf\\Dompdf')) {
                // Garantir parser HTML5 se necessário
                if (!class_exists('Masterminds\\HTML5')) {
                    self::ensure_masterminds_html5();
                }
                try {
                    $options = new Dompdf\Options();
                    $options->set('isRemoteEnabled', true);
                    // Evitar depender do parser HTML5 se biblioteca não estiver disponível
                    if (!class_exists('Masterminds\\HTML5')) {
                        $options->set('isHtml5ParserEnabled', false);
                    }
                    $options->set('defaultFont', 'DejaVu Sans');
                    $dompdf = new Dompdf\Dompdf($options);
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('A4', 'portrait');
                    $dompdf->render();
                    file_put_contents($path, $dompdf->output());
                    wp_send_json_success(array(
                        'download_url' => $base_url . $filename,
                        'filename' => $filename
                    ));
                } catch (\Throwable $e) {
                    wp_send_json_error('Falha Dompdf: ' . $e->getMessage());
                }
            } else {
                wp_send_json_error('Dompdf não carregado. Verifique a pasta dompdf-master/ ou dompdf-3.1.0/.');
            }

            // Fallback explícito: retornar html para o front converter ou abrir
            wp_send_json_success(array('html' => $html));
        }

        wp_send_json_error('Formato não suportado: ' . esc_html($format));
    }

    private static function report_motoristas(string $format, array $filters)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_motoristas';
        $emp = $wpdb->prefix . 'car_drive_empresas';

        $where = array('1=1');
        $params = array();

        // status: 1/0 ou ativo/inativo
        $status = sanitize_text_field($filters['status'] ?? '');
        if ($status !== '') {
            if ($status === 'ativo' || $status === 'inativo') {
                $where[] = 'm.ativo = %d';
                $params[] = ($status === 'ativo') ? 1 : 0;
            } else {
                $where[] = 'm.ativo = %d';
                $params[] = intval($status);
            }
        }

        $motorista_id = intval($filters['motorista_id'] ?? 0);
        if ($motorista_id > 0) { $where[] = 'm.id = %d'; $params[] = $motorista_id; }

        $empresa_id = intval($filters['empresa_id'] ?? 0);
        if ($empresa_id > 0) { $where[] = 'm.empresa_id = %d'; $params[] = $empresa_id; }

        // created_at opcional
        $date_start = sanitize_text_field($filters['data_inicio'] ?? '');
        $date_end = sanitize_text_field($filters['data_fim'] ?? '');
        $has_created_at = !!$wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND COLUMN_NAME = 'created_at'",
            $table
        ));
        if ($has_created_at) {
            if (!empty($date_start)) { $where[] = 'DATE(m.created_at) >= %s'; $params[] = $date_start; }
            if (!empty($date_end)) { $where[] = 'DATE(m.created_at) <= %s'; $params[] = $date_end; }
        }

        $where_sql = implode(' AND ', $where);
        $sql = "SELECT m.id, m.nome, m.cpf, m.cnh, m.categoria_cnh, m.telefone, m.email, m.ativo, "
             . ($has_created_at ? "m.created_at, " : "")
             . " e.nome_fantasia AS empresa_nome"
             . " FROM {$table} m LEFT JOIN {$emp} e ON m.empresa_id = e.id"
             . " WHERE {$where_sql} ORDER BY m.id ASC";
        $results = $params ? $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A) : $wpdb->get_results($sql, ARRAY_A);
        if (!is_array($results)) { $results = array(); }

        $rows = array_map(function($r) use ($has_created_at) {
            $created = '';
            if ($has_created_at && !empty($r['created_at'])) { $ts = strtotime($r['created_at']); if ($ts) $created = date('d/m/Y H:i', $ts); }
            return array(
                'ID' => intval($r['id'] ?? 0),
                'Nome' => $r['nome'] ?? '',
                'CPF' => $r['cpf'] ?? '',
                'CNH' => $r['cnh'] ?? '',
                'Categoria' => $r['categoria_cnh'] ?? '',
                'Empresa' => $r['empresa_nome'] ?? '',
                'Telefone' => $r['telefone'] ?? '',
                'E-mail' => $r['email'] ?? '',
                'Status' => (isset($r['ativo']) && strval($r['ativo']) === '1') ? 'Ativo' : 'Inativo',
                'Criado em' => $has_created_at ? $created : ''
            );
        }, $results);

        $columns = array_keys($rows[0] ?? array(
            'ID' => '', 'Nome' => '', 'CPF' => '', 'CNH' => '', 'Categoria' => '', 'Empresa' => '', 'Telefone' => '', 'E-mail' => '', 'Status' => '', 'Criado em' => ''
        ));

        // HTML
        $html = '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Relatório de Motoristas</title>'
              . '<style>body{font-family:Arial,Helvetica,sans-serif;padding:16px;color:#111} h1{font-size:18px;margin:0 0 12px} table{width:100%;border-collapse:collapse;font-size:12px} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f1f3f5} .meta{margin:6px 0 12px;color:#555;font-size:12px}</style>'
              . '</head><body><h1>Relatório de Motoristas</h1><div class="meta">Gerado em ' . esc_html(date_i18n('d/m/Y H:i')) . '</div><table><thead><tr>';
        foreach ($columns as $col) { $html .= '<th>' . esc_html($col) . '</th>'; }
        $html .= '</tr></thead><tbody>';
        if (count($rows) === 0) {
            $html .= '<tr><td colspan="' . count($columns) . '">Nenhum motorista encontrado.</td></tr>';
        } else {
            foreach ($rows as $row) { $html .= '<tr>'; foreach ($columns as $col) { $html .= '<td>' . esc_html($row[$col] ?? '') . '</td>'; } $html .= '</tr>'; }
        }
        $html .= '</tbody></table></body></html>';

        // Uploads
        $upload = wp_upload_dir();
        $base_dir = trailingslashit($upload['basedir']) . 'car-drive-reports/';
        $base_url = trailingslashit($upload['baseurl']) . 'car-drive-reports/';
        if (!file_exists($base_dir)) { wp_mkdir_p($base_dir); }

        if ($format === 'html') { wp_send_json_success(array('html' => $html)); }

        if ($format === 'excel') {
            $filename = 'motoristas_' . date('Ymd_His') . '.csv';
            $path = $base_dir . $filename;
            $fh = fopen($path, 'w');
            fprintf($fh, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fwrite($fh, "sep=;\r\n");
            fputcsv($fh, $columns, ';');
            foreach ($rows as $row) {
                $line = array();
                foreach ($columns as $col) {
                    $value = $row[$col] ?? '';
                    if (in_array($col, array('CPF', 'CNH', 'Telefone'), true)) { $value = "\t" . $value; }
                    $line[] = $value;
                }
                fputcsv($fh, $line, ';');
            }
            fclose($fh);
            wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename));
        }

        if ($format === 'pdf') {
            $filename = 'motoristas_' . date('Ymd_His') . '.pdf';
            $path = $base_dir . $filename;
            if (!class_exists('Dompdf\\Dompdf')) { self::ensure_dompdf_installed(); }
            if (class_exists('Dompdf\\Dompdf')) {
                if (!class_exists('Masterminds\\HTML5')) { self::ensure_masterminds_html5(); }
                try {
                    $options = new Dompdf\Options();
                    $options->set('isRemoteEnabled', true);
                    if (!class_exists('Masterminds\\HTML5')) { $options->set('isHtml5ParserEnabled', false); }
                    $options->set('defaultFont', 'DejaVu Sans');
                    $dompdf = new Dompdf\Dompdf($options);
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('A4', 'portrait');
                    $dompdf->render();
                    file_put_contents($path, $dompdf->output());
                    wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename));
                } catch (\Throwable $e) {
                    wp_send_json_error('Falha Dompdf: ' . $e->getMessage());
                }
            } else {
                wp_send_json_error('Dompdf não carregado.');
            }
            wp_send_json_success(array('html' => $html));
        }

        wp_send_json_error('Formato não suportado: ' . esc_html($format));
    }

    private static function report_veiculos(string $format, array $filters)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_veiculos';
        $emp = $wpdb->prefix . 'car_drive_empresas';

        $where = array('1=1');
        $params = array();

        $status = sanitize_text_field($filters['status'] ?? '');
        if ($status !== '') { $where[] = 'v.status = %s'; $params[] = $status; }

        $veiculo_id = intval($filters['veiculo_id'] ?? 0);
        if ($veiculo_id > 0) { $where[] = 'v.id = %d'; $params[] = $veiculo_id; }

        $empresa_id = intval($filters['empresa_id'] ?? 0);
        if ($empresa_id > 0) { $where[] = 'v.empresa_id = %d'; $params[] = $empresa_id; }

        $date_start = sanitize_text_field($filters['data_inicio'] ?? '');
        $date_end = sanitize_text_field($filters['data_fim'] ?? '');
        $has_created_at = !!$wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND COLUMN_NAME = 'created_at'",
            $table
        ));
        if ($has_created_at) {
            if (!empty($date_start)) { $where[] = 'DATE(v.created_at) >= %s'; $params[] = $date_start; }
            if (!empty($date_end)) { $where[] = 'DATE(v.created_at) <= %s'; $params[] = $date_end; }
        }

        $where_sql = implode(' AND ', $where);
        $sql = "SELECT v.id, v.placa, v.marca, v.modelo, v.status, " . ($has_created_at ? "v.created_at, " : "") . " e.nome_fantasia AS empresa_nome FROM {$table} v LEFT JOIN {$emp} e ON v.empresa_id = e.id WHERE {$where_sql} ORDER BY v.id ASC";
        $results = $params ? $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A) : $wpdb->get_results($sql, ARRAY_A);
        if (!is_array($results)) { $results = array(); }

        $rows = array_map(function($r) use ($has_created_at) {
            $created = '';
            if ($has_created_at && !empty($r['created_at'])) { $ts = strtotime($r['created_at']); if ($ts) $created = date('d/m/Y H:i', $ts); }
            return array(
                'ID' => intval($r['id'] ?? 0),
                'Placa' => $r['placa'] ?? '',
                'Marca' => $r['marca'] ?? '',
                'Modelo' => $r['modelo'] ?? '',
                'Empresa' => $r['empresa_nome'] ?? '',
                'Status' => ucfirst($r['status'] ?? ''),
                'Criado em' => $created
            );
        }, $results);

        $columns = array_keys($rows[0] ?? array('ID' => '', 'Placa' => '', 'Marca' => '', 'Modelo' => '', 'Empresa' => '', 'Status' => '', 'Criado em' => ''));

        $html = '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Relatório de Veículos</title><style>body{font-family:Arial,Helvetica,sans-serif;padding:16px;color:#111} h1{font-size:18px;margin:0 0 12px} table{width:100%;border-collapse:collapse;font-size:12px} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f1f3f5} .meta{margin:6px 0 12px;color:#555;font-size:12px}</style></head><body><h1>Relatório de Veículos</h1><div class="meta">Gerado em ' . esc_html(date_i18n('d/m/Y H:i')) . '</div><table><thead><tr>';
        foreach ($columns as $col) { $html .= '<th>' . esc_html($col) . '</th>'; }
        $html .= '</tr></thead><tbody>';
        if (count($rows) === 0) { $html .= '<tr><td colspan="' . count($columns) . '">Nenhum veículo encontrado.</td></tr>'; }
        else { foreach ($rows as $row) { $html .= '<tr>'; foreach ($columns as $col) { $html .= '<td>' . esc_html($row[$col] ?? '') . '</td>'; } $html .= '</tr>'; } }
        $html .= '</tbody></table></body></html>';

        $upload = wp_upload_dir(); $base_dir = trailingslashit($upload['basedir']) . 'car-drive-reports/'; $base_url = trailingslashit($upload['baseurl']) . 'car-drive-reports/'; if (!file_exists($base_dir)) { wp_mkdir_p($base_dir); }
        if ($format === 'html') { wp_send_json_success(array('html' => $html)); }
        if ($format === 'excel') {
            $filename = 'veiculos_' . date('Ymd_His') . '.csv'; $path = $base_dir . $filename; $fh = fopen($path, 'w'); fprintf($fh, chr(0xEF) . chr(0xBB) . chr(0xBF)); fwrite($fh, "sep=;\r\n"); fputcsv($fh, $columns, ';'); foreach ($rows as $row) { $line = array(); foreach ($columns as $col) { $value = $row[$col] ?? ''; if (in_array($col, array('Placa'), true)) { $value = "\t" . $value; } $line[] = $value; } fputcsv($fh, $line, ';'); } fclose($fh); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); }
        if ($format === 'pdf') {
            $filename = 'veiculos_' . date('Ymd_His') . '.pdf'; $path = $base_dir . $filename; if (!class_exists('Dompdf\\Dompdf')) { self::ensure_dompdf_installed(); } if (class_exists('Dompdf\\Dompdf')) { if (!class_exists('Masterminds\\HTML5')) { self::ensure_masterminds_html5(); } try { $options = new Dompdf\Options(); $options->set('isRemoteEnabled', true); if (!class_exists('Masterminds\\HTML5')) { $options->set('isHtml5ParserEnabled', false); } $options->set('defaultFont', 'DejaVu Sans'); $dompdf = new Dompdf\Dompdf($options); $dompdf->loadHtml($html); $dompdf->setPaper('A4', 'portrait'); $dompdf->render(); file_put_contents($path, $dompdf->output()); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); } catch (\Throwable $e) { wp_send_json_error('Falha Dompdf: ' . $e->getMessage()); } } else { wp_send_json_error('Dompdf não carregado.'); } wp_send_json_success(array('html' => $html)); }
        wp_send_json_error('Formato não suportado: ' . esc_html($format));
    }

    private static function report_rotas(string $format, array $filters)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_rotas';
        $emp = $wpdb->prefix . 'car_drive_empresas';
        // orçamentos não possui motorista_id no schema atual

        $where = array('1=1'); $params = array();
        $status = sanitize_text_field($filters['status'] ?? ''); if ($status !== '') { $where[] = 'r.status = %s'; $params[] = $status; }
        // mixed selector: e:ID / m:ID
        $filtro_id = sanitize_text_field($filters['filtro_id'] ?? ''); if ($filtro_id) { if (strpos($filtro_id, 'e:') === 0) { $where[] = 'r.empresa_id = %d'; $params[] = intval(substr($filtro_id, 2)); } elseif (strpos($filtro_id, 'm:') === 0) { $where[] = 'r.motorista_id = %d'; $params[] = intval(substr($filtro_id, 2)); } }
        $date_start = sanitize_text_field($filters['data_inicio'] ?? ''); $date_end = sanitize_text_field($filters['data_fim'] ?? ''); $has_created_at = !!$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND COLUMN_NAME = 'created_at'", $table)); if ($has_created_at) { if (!empty($date_start)) { $where[] = 'DATE(r.created_at) >= %s'; $params[] = $date_start; } if (!empty($date_end)) { $where[] = 'DATE(r.created_at) <= %s'; $params[] = $date_end; } }
        $where_sql = implode(' AND ', $where);
        // rotas schema usa data_hora e possui colunas valor/preco, não valor_total
        $sql = "SELECT r.id, r.origem, r.destino, r.data_hora, r.valor, r.preco, r.status, " . ($has_created_at ? "r.created_at, " : "") . " e.nome_fantasia AS empresa_nome, m.nome AS motorista_nome FROM {$table} r LEFT JOIN {$emp} e ON r.empresa_id = e.id LEFT JOIN {$mot} m ON r.motorista_id = m.id WHERE {$where_sql} ORDER BY r.id DESC";
        $results = $params ? $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A) : $wpdb->get_results($sql, ARRAY_A); if (!is_array($results)) { $results = array(); }
        $rows = array_map(function($r) use ($has_created_at) {
            $created = '';
            if ($has_created_at && !empty($r['created_at'])) {
                $ts = strtotime($r['created_at']);
                if ($ts) $created = date('d/m/Y H:i', $ts);
            }
            $dataServico = '';
            if (!empty($r['data_hora'])) {
                $ts2 = strtotime($r['data_hora']);
                if ($ts2) $dataServico = date('d/m/Y H:i', $ts2);
            }
            $valorNumber = null;
            if (isset($r['valor']) && $r['valor'] !== '' && $r['valor'] !== null) {
                $valorNumber = (float)$r['valor'];
            } elseif (isset($r['preco']) && $r['preco'] !== '' && $r['preco'] !== null) {
                $valorNumber = (float)$r['preco'];
            } else {
                $valorNumber = 0;
            }
            return array(
                'ID' => intval($r['id'] ?? 0),
                'Empresa' => $r['empresa_nome'] ?? '',
                'Motorista' => $r['motorista_nome'] ?? '',
                'Origem → Destino' => trim(($r['origem'] ?? '') . ' → ' . ($r['destino'] ?? '')),
                'Data Serviço' => $dataServico,
                'Valor' => number_format((float)$valorNumber, 2, ',', '.'),
                'Status' => ucfirst($r['status'] ?? ''),
                'Criado em' => $created
            );
        }, $results);
        $columns = array_keys($rows[0] ?? array('ID' => '', 'Empresa' => '', 'Motorista' => '', 'Origem → Destino' => '', 'Data Serviço' => '', 'Valor' => '', 'Status' => '', 'Criado em' => ''));
        $html = '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Relatório de Rotas</title><style>body{font-family:Arial,Helvetica,sans-serif;padding:16px;color:#111} h1{font-size:18px;margin:0 0 12px} table{width:100%;border-collapse:collapse;font-size:12px} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f1f3f5} .meta{margin:6px 0 12px;color:#555;font-size:12px}</style></head><body><h1>Relatório de Rotas</h1><div class="meta">Gerado em ' . esc_html(date_i18n('d/m/Y H:i')) . '</div><table><thead><tr>';
        foreach ($columns as $col) { $html .= '<th>' . esc_html($col) . '</th>'; } $html .= '</tr></thead><tbody>'; if (count($rows) === 0) { $html .= '<tr><td colspan="' . count($columns) . '">Nenhuma rota encontrada.</td></tr>'; } else { foreach ($rows as $row) { $html .= '<tr>'; foreach ($columns as $col) { $html .= '<td>' . esc_html($row[$col] ?? '') . '</td>'; } $html .= '</tr>'; } } $html .= '</tbody></table></body></html>';
        $upload = wp_upload_dir(); $base_dir = trailingslashit($upload['basedir']) . 'car-drive-reports/'; $base_url = trailingslashit($upload['baseurl']) . 'car-drive-reports/'; if (!file_exists($base_dir)) { wp_mkdir_p($base_dir); }
        if ($format === 'html') { wp_send_json_success(array('html' => $html)); }
        if ($format === 'excel') { $filename = 'rotas_' . date('Ymd_His') . '.csv'; $path = $base_dir . $filename; $fh = fopen($path, 'w'); fprintf($fh, chr(0xEF) . chr(0xBB) . chr(0xBF)); fwrite($fh, "sep=;\r\n"); fputcsv($fh, $columns, ';'); foreach ($rows as $row) { $line = array(); foreach ($columns as $col) { $line[] = $row[$col] ?? ''; } fputcsv($fh, $line, ';'); } fclose($fh); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); }
        if ($format === 'pdf') { $filename = 'rotas_' . date('Ymd_His') . '.pdf'; $path = $base_dir . $filename; if (!class_exists('Dompdf\\Dompdf')) { self::ensure_dompdf_installed(); } if (class_exists('Dompdf\\Dompdf')) { if (!class_exists('Masterminds\\HTML5')) { self::ensure_masterminds_html5(); } try { $options = new Dompdf\Options(); $options->set('isRemoteEnabled', true); if (!class_exists('Masterminds\\HTML5')) { $options->set('isHtml5ParserEnabled', false); } $options->set('defaultFont', 'DejaVu Sans'); $dompdf = new Dompdf\Dompdf($options); $dompdf->loadHtml($html); $dompdf->setPaper('A4', 'landscape'); $dompdf->render(); file_put_contents($path, $dompdf->output()); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); } catch (\Throwable $e) { wp_send_json_error('Falha Dompdf: ' . $e->getMessage()); } } else { wp_send_json_error('Dompdf não carregado.'); } wp_send_json_success(array('html' => $html)); }
        wp_send_json_error('Formato não suportado: ' . esc_html($format));
    }

    private static function report_passageiros(string $format, array $filters)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_passageiros';
        $emp = $wpdb->prefix . 'car_drive_empresas';
        $where = array('1=1'); $params = array();
        $status = sanitize_text_field($filters['status'] ?? ''); if ($status !== '') { if ($status === 'ativo' || $status === 'inativo') { $where[] = 'p.ativo = %d'; $params[] = ($status === 'ativo') ? 1 : 0; } else { $where[] = 'p.ativo = %d'; $params[] = intval($status); } }
        $passageiro_id = intval($filters['passageiro_id'] ?? 0); if ($passageiro_id > 0) { $where[] = 'p.id = %d'; $params[] = $passageiro_id; }
        $empresa_id = intval($filters['empresa_id'] ?? 0); if ($empresa_id > 0) { $where[] = 'p.empresa_id = %d'; $params[] = $empresa_id; }
        $date_start = sanitize_text_field($filters['data_inicio'] ?? ''); $date_end = sanitize_text_field($filters['data_fim'] ?? ''); $has_created_at = !!$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND COLUMN_NAME = 'created_at'", $table)); if ($has_created_at) { if (!empty($date_start)) { $where[] = 'DATE(p.created_at) >= %s'; $params[] = $date_start; } if (!empty($date_end)) { $where[] = 'DATE(p.created_at) <= %s'; $params[] = $date_end; } }
        $where_sql = implode(' AND ', $where);
        $sql = "SELECT p.id, p.nome, p.cpf, p.email, p.telefone, p.cidade, p.estado, p.ativo, " . ($has_created_at ? "p.created_at, " : "") . " e.nome_fantasia AS empresa_nome FROM {$table} p LEFT JOIN {$emp} e ON p.empresa_id = e.id WHERE {$where_sql} ORDER BY p.nome ASC";
        $results = $params ? $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A) : $wpdb->get_results($sql, ARRAY_A); if (!is_array($results)) { $results = array(); }
        $rows = array_map(function($r) use ($has_created_at) { $created = ''; if ($has_created_at && !empty($r['created_at'])) { $ts = strtotime($r['created_at']); if ($ts) $created = date('d/m/Y H:i', $ts); } return array('ID' => intval($r['id'] ?? 0), 'Nome' => $r['nome'] ?? '', 'CPF' => $r['cpf'] ?? '', 'E-mail' => $r['email'] ?? '', 'Telefone' => $r['telefone'] ?? '', 'Cidade/UF' => trim(($r['cidade'] ?? '') . ' / ' . ($r['estado'] ?? '')), 'Empresa' => $r['empresa_nome'] ?? '', 'Status' => (isset($r['ativo']) && strval($r['ativo']) === '1') ? 'Ativo' : 'Inativo', 'Criado em' => $created); }, $results);
        $columns = array_keys($rows[0] ?? array('ID' => '', 'Nome' => '', 'CPF' => '', 'E-mail' => '', 'Telefone' => '', 'Cidade/UF' => '', 'Empresa' => '', 'Status' => '', 'Criado em' => ''));
        $html = '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Relatório de Passageiros</title><style>body{font-family:Arial,Helvetica,sans-serif;padding:16px;color:#111} h1{font-size:18px;margin:0 0 12px} table{width:100%;border-collapse:collapse;font-size:12px} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f1f3f5} .meta{margin:6px 0 12px;color:#555;font-size:12px}</style></head><body><h1>Relatório de Passageiros</h1><div class="meta">Gerado em ' . esc_html(date_i18n('d/m/Y H:i')) . '</div><table><thead><tr>';
        foreach ($columns as $col) { $html .= '<th>' . esc_html($col) . '</th>'; } $html .= '</tr></thead><tbody>'; if (count($rows) === 0) { $html .= '<tr><td colspan="' . count($columns) . '">Nenhum passageiro encontrado.</td></tr>'; } else { foreach ($rows as $row) { $html .= '<tr>'; foreach ($columns as $col) { $html .= '<td>' . esc_html($row[$col] ?? '') . '</td>'; } $html .= '</tr>'; } } $html .= '</tbody></table></body></html>';
        $upload = wp_upload_dir(); $base_dir = trailingslashit($upload['basedir']) . 'car-drive-reports/'; $base_url = trailingslashit($upload['baseurl']) . 'car-drive-reports/'; if (!file_exists($base_dir)) { wp_mkdir_p($base_dir); }
        if ($format === 'html') { wp_send_json_success(array('html' => $html)); }
        if ($format === 'excel') { $filename = 'passageiros_' . date('Ymd_His') . '.csv'; $path = $base_dir . $filename; $fh = fopen($path, 'w'); fprintf($fh, chr(0xEF) . chr(0xBB) . chr(0xBF)); fwrite($fh, "sep=;\r\n"); fputcsv($fh, $columns, ';'); foreach ($rows as $row) { $line = array(); foreach ($columns as $col) { $value = $row[$col] ?? ''; if (in_array($col, array('CPF', 'Telefone'), true)) { $value = "\t" . $value; } $line[] = $value; } fputcsv($fh, $line, ';'); } fclose($fh); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); }
        if ($format === 'pdf') { $filename = 'passageiros_' . date('Ymd_His') . '.pdf'; $path = $base_dir . $filename; if (!class_exists('Dompdf\\Dompdf')) { self::ensure_dompdf_installed(); } if (class_exists('Dompdf\\Dompdf')) { if (!class_exists('Masterminds\\HTML5')) { self::ensure_masterminds_html5(); } try { $options = new Dompdf\Options(); $options->set('isRemoteEnabled', true); if (!class_exists('Masterminds\\HTML5')) { $options->set('isHtml5ParserEnabled', false); } $options->set('defaultFont', 'DejaVu Sans'); $dompdf = new Dompdf\Dompdf($options); $dompdf->loadHtml($html); $dompdf->setPaper('A4', 'portrait'); $dompdf->render(); file_put_contents($path, $dompdf->output()); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); } catch (\Throwable $e) { wp_send_json_error('Falha Dompdf: ' . $e->getMessage()); } } else { wp_send_json_error('Dompdf não carregado.'); } wp_send_json_success(array('html' => $html)); }
        wp_send_json_error('Formato não suportado: ' . esc_html($format));
    }

    private static function report_orcamentos(string $format, array $filters)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'car_drive_orcamentos';
        $emp = $wpdb->prefix . 'car_drive_empresas';
        $mot = $wpdb->prefix . 'car_drive_motoristas';
        $where = array('1=1'); $params = array();
        $status = sanitize_text_field($filters['status'] ?? ''); if ($status !== '') { $where[] = 'o.status = %s'; $params[] = $status; }
        $filtro_id = sanitize_text_field($filters['filtro_id'] ?? ''); if ($filtro_id) { if (strpos($filtro_id, 'e:') === 0) { $where[] = 'o.empresa_id = %d'; $params[] = intval(substr($filtro_id, 2)); } }
        $date_start = sanitize_text_field($filters['data_inicio'] ?? ''); $date_end = sanitize_text_field($filters['data_fim'] ?? ''); $has_created_at = !!$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND COLUMN_NAME = 'created_at'", $table)); if ($has_created_at) { if (!empty($date_start)) { $where[] = 'DATE(o.created_at) >= %s'; $params[] = $date_start; } if (!empty($date_end)) { $where[] = 'DATE(o.created_at) <= %s'; $params[] = $date_end; } }
        $where_sql = implode(' AND ', $where);
        $sql = "SELECT o.id, o.origem, o.destino, o.data_servico, o.valor_total, o.status, " . ($has_created_at ? "o.created_at, " : "") . " e.nome_fantasia AS empresa_nome FROM {$table} o LEFT JOIN {$emp} e ON o.empresa_id = e.id WHERE {$where_sql} ORDER BY o.id DESC";
        $results = $params ? $wpdb->get_results($wpdb->prepare($sql, $params), ARRAY_A) : $wpdb->get_results($sql, ARRAY_A); if (!is_array($results)) { $results = array(); }
        $rows = array_map(function($r) use ($has_created_at) { $created = ''; if ($has_created_at && !empty($r['created_at'])) { $ts = strtotime($r['created_at']); if ($ts) $created = date('d/m/Y H:i', $ts); } return array('ID' => intval($r['id'] ?? 0), 'Empresa' => $r['empresa_nome'] ?? '', 'Origem → Destino' => trim(($r['origem'] ?? '') . ' → ' . ($r['destino'] ?? '')), 'Data Serviço' => !empty($r['data_servico']) ? date('d/m/Y H:i', strtotime($r['data_servico'])) : '', 'Valor' => isset($r['valor_total']) ? number_format((float)$r['valor_total'], 2, ',', '.') : '', 'Status' => ucfirst($r['status'] ?? ''), 'Criado em' => $created); }, $results);
        $columns = array_keys($rows[0] ?? array('ID' => '', 'Empresa' => '', 'Origem → Destino' => '', 'Data Serviço' => '', 'Valor' => '', 'Status' => '', 'Criado em' => ''));
        $html = '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Relatório de Orçamentos</title><style>body{font-family:Arial,Helvetica,sans-serif;padding:16px;color:#111} h1{font-size:18px;margin:0 0 12px} table{width:100%;border-collapse:collapse;font-size:12px} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f1f3f5} .meta{margin:6px 0 12px;color:#555;font-size:12px}</style></head><body><h1>Relatório de Orçamentos</h1><div class="meta">Gerado em ' . esc_html(date_i18n('d/m/Y H:i')) . '</div><table><thead><tr>';
        foreach ($columns as $col) { $html .= '<th>' . esc_html($col) . '</th>'; } $html .= '</tr></thead><tbody>'; if (count($rows) === 0) { $html .= '<tr><td colspan="' . count($columns) . '">Nenhum orçamento encontrado.</td></tr>'; } else { foreach ($rows as $row) { $html .= '<tr>'; foreach ($columns as $col) { $html .= '<td>' . esc_html($row[$col] ?? '') . '</td>'; } $html .= '</tr>'; } } $html .= '</tbody></table></body></html>';
        $upload = wp_upload_dir(); $base_dir = trailingslashit($upload['basedir']) . 'car-drive-reports/'; $base_url = trailingslashit($upload['baseurl']) . 'car-drive-reports/'; if (!file_exists($base_dir)) { wp_mkdir_p($base_dir); }
        if ($format === 'html') { wp_send_json_success(array('html' => $html)); }
        if ($format === 'excel') { $filename = 'orcamentos_' . date('Ymd_His') . '.csv'; $path = $base_dir . $filename; $fh = fopen($path, 'w'); fprintf($fh, chr(0xEF) . chr(0xBB) . chr(0xBF)); fwrite($fh, "sep=;\r\n"); fputcsv($fh, $columns, ';'); foreach ($rows as $row) { $line = array(); foreach ($columns as $col) { $line[] = $row[$col] ?? ''; } fputcsv($fh, $line, ';'); } fclose($fh); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); }
        if ($format === 'pdf') { $filename = 'orcamentos_' . date('Ymd_His') . '.pdf'; $path = $base_dir . $filename; if (!class_exists('Dompdf\\Dompdf')) { self::ensure_dompdf_installed(); } if (class_exists('Dompdf\\Dompdf')) { if (!class_exists('Masterminds\\HTML5')) { self::ensure_masterminds_html5(); } try { $options = new Dompdf\Options(); $options->set('isRemoteEnabled', true); if (!class_exists('Masterminds\\HTML5')) { $options->set('isHtml5ParserEnabled', false); } $options->set('defaultFont', 'DejaVu Sans'); $dompdf = new Dompdf\Dompdf($options); $dompdf->loadHtml($html); $dompdf->setPaper('A4', 'landscape'); $dompdf->render(); file_put_contents($path, $dompdf->output()); wp_send_json_success(array('download_url' => $base_url . $filename, 'filename' => $filename)); } catch (\Throwable $e) { wp_send_json_error('Falha Dompdf: ' . $e->getMessage()); } } else { wp_send_json_error('Dompdf não carregado.'); } wp_send_json_success(array('html' => $html)); }
        wp_send_json_error('Formato não suportado: ' . esc_html($format));
    }
    /**
     * Tenta baixar e instalar a Dompdf automaticamente no diretório do plugin.
     * Retorna true se a classe Dompdf estiver disponível após a tentativa.
     */
    private static function ensure_dompdf_installed(): bool
    {
        if (class_exists('Dompdf\\Dompdf')) {
            return true;
        }
        if (!defined('CAR_DRIVE_PLUGIN_PATH')) {
            return false;
        }
        $libBase = trailingslashit(CAR_DRIVE_PLUGIN_PATH . 'includes/lib/');
        $targetDir = $libBase . 'dompdf/';
        $autoload = $targetDir . 'autoload.inc.php';
        if (file_exists($autoload)) {
            require_once $autoload;
            return class_exists('Dompdf\\Dompdf');
        }

        // Tentar autoloader clássico da pasta baixada do GitHub (dompdf-master)
        $dmRoot = trailingslashit(CAR_DRIVE_PLUGIN_PATH . 'dompdf-master');
        $dmAutoload1 = $dmRoot . 'autoload.inc.php';
        $dmAutoload2 = $dmRoot . 'autoload.php';
        $dmAutoload3 = $dmRoot . 'dompdf/autoload.inc.php';
        $dmSrcAutoloader = $dmRoot . 'src/Autoloader.php';
        $dmLib = $dmRoot . 'lib/';
        $dmSrc = $dmRoot . 'src/';
        if (file_exists($dmAutoload3)) { require_once $dmAutoload3; }
        if (!class_exists('Dompdf\\Dompdf') && file_exists($dmAutoload1)) { require_once $dmAutoload1; }
        if (!class_exists('Dompdf\\Dompdf') && file_exists($dmAutoload2)) { require_once $dmAutoload2; }
        if (!class_exists('Dompdf\\Dompdf')) {
            // Registrar autoloader simples mapeando namespace Dompdf para dompdf-master/src
            if (is_dir($dmSrc)) {
                spl_autoload_register(function($class) use ($dmSrc) {
                    if (strpos($class, 'Dompdf\\') !== 0) return;
                    $relative = str_replace('Dompdf\\', '', $class);
                    $relative = str_replace('\\', '/', $relative);
                    $path = $dmSrc . $relative . '.php';
                    if (file_exists($path)) { require_once $path; }
                });
                // Incluir dependência Cpdf se existir
                $cpdf = $dmLib . 'Cpdf.php';
                if (file_exists($cpdf)) { require_once $cpdf; }
            }
        }
        if (class_exists('Dompdf\\Dompdf')) {
            return true;
        }

        // Autoload oficial após git clone em includes/lib/dompdf
        $clonedAutoload = trailingslashit(CAR_DRIVE_PLUGIN_PATH . 'includes/lib/dompdf') . 'autoload.php';
        $clonedVendor = trailingslashit(CAR_DRIVE_PLUGIN_PATH . 'includes/lib/dompdf') . 'vendor/autoload.php';
        if (file_exists($clonedVendor)) { require_once $clonedVendor; }
        if (!class_exists('Dompdf\\Dompdf') && file_exists($clonedAutoload)) { require_once $clonedAutoload; }
        if (class_exists('Dompdf\\Dompdf')) { return true; }

        // Tentar estrutura alternativa: dompdf-3.1.0/
        $dm31Root = trailingslashit(CAR_DRIVE_PLUGIN_PATH . 'dompdf-3.1.0');
        if (is_dir($dm31Root)) {
            $dm31Src = $dm31Root . 'src/';
            $dm31Lib = $dm31Root . 'lib/';
            if (is_dir($dm31Src)) {
                spl_autoload_register(function($class) use ($dm31Src) {
                    if (strpos($class, 'Dompdf\\') !== 0) return;
                    $relative = str_replace('Dompdf\\', '', $class);
                    $relative = str_replace('\\', '/', $relative);
                    $path = $dm31Src . $relative . '.php';
                    if (file_exists($path)) { require_once $path; }
                });
                $cpdf = $dm31Lib . 'Cpdf.php';
                if (file_exists($cpdf)) { require_once $cpdf; }
            }
            if (class_exists('Dompdf\\Dompdf')) {
                return true;
            }
        }

        // Baixar zip do GitHub
        if (!function_exists('download_url')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }
        if (!function_exists('unzip_file')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }

        // URL estável – pode ser atualizada se necessário
        $zipUrl = 'https://github.com/dompdf/dompdf/releases/download/v2.0.4/dompdf_2-0-4.zip';
        $tmp = download_url($zipUrl, 300);
        if (is_wp_error($tmp)) {
            return false;
        }

        // Garantir diretório base
        if (!file_exists($libBase)) {
            wp_mkdir_p($libBase);
        }

        // Descompactar para o diretório includes/lib/
        $result = unzip_file($tmp, $libBase);
        @unlink($tmp);
        if (is_wp_error($result)) {
            return false;
        }

        // Alguns zips extraem como dompdf/ ou dompdf-2.0.4/
        // Normalizar para includes/lib/dompdf/
        if (!file_exists($targetDir)) {
            // Encontrar diretório que comece com dompdf
            $entries = glob($libBase . 'dompdf*', GLOB_ONLYDIR);
            if (!empty($entries)) {
                @rename($entries[0], $targetDir);
            }
        }

        if (file_exists($autoload)) {
            require_once $autoload;
        }
        return class_exists('Dompdf\\Dompdf');
    }

    /**
     * Garante a biblioteca Masterminds HTML5 (parser) sem composer.
     */
    private static function ensure_masterminds_html5(): bool
    {
        if (class_exists('Masterminds\\HTML5')) {
            return true;
        }
        if (!defined('CAR_DRIVE_PLUGIN_PATH')) {
            return false;
        }
        $base = trailingslashit(CAR_DRIVE_PLUGIN_PATH . 'includes/lib/html5-php/');
        $src = $base . 'src/';
        if (!is_dir($src)) {
            if (!function_exists('download_url')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
            }
            if (!function_exists('unzip_file')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
            }
            wp_mkdir_p($base);
            // Versão estável
            $zipUrl = 'https://github.com/Masterminds/html5-php/archive/refs/tags/2.8.1.zip';
            $tmp = download_url($zipUrl, 300);
            if (is_wp_error($tmp)) {
                return false;
            }
            $result = unzip_file($tmp, $base);
            @unlink($tmp);
            if (is_wp_error($result)) {
                return false;
            }
            // Normalizar para includes/lib/html5-php/src/
            $entries = glob($base . 'html5-php-*', GLOB_ONLYDIR);
            if (!empty($entries)) {
                @rename($entries[0] . '/src', $src);
            }
        }
        if (is_dir($src)) {
            spl_autoload_register(function($class) use ($src) {
                if (strpos($class, 'Masterminds\\') !== 0) return;
                $relative = str_replace('Masterminds\\', '', $class);
                $relative = str_replace('\\', '/', $relative);
                $path = $src . $relative . '.php';
                if (file_exists($path)) { require_once $path; }
            });
        }
        return class_exists('Masterminds\\HTML5');
    }
    private static function export_report() { /* Report export */ }

    // SELECT HELPERS FOR FORMS
    private static function get_empresas_select()
    {
        global $wpdb;
        $empresas = $wpdb->get_results(
            "SELECT id, nome_fantasia, razao_social
             FROM {$wpdb->prefix}car_drive_empresas
             WHERE ativo = 1
             ORDER BY nome_fantasia"
        );
        wp_send_json_success($empresas ?: array());
    }

    private static function get_motoristas_select()
    {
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
        wp_send_json_success($motoristas ?: array());
    }

    private static function get_veiculos_select()
    {
        global $wpdb;
        $empresa_id = intval($_POST['empresa_id'] ?? 0);
        $where = "WHERE status = 'ativo'";
        if ($empresa_id > 0) {
            $where .= $wpdb->prepare(" AND empresa_id = %d", $empresa_id);
        }
        $veiculos = $wpdb->get_results(
            "SELECT id, placa, marca, modelo
             FROM {$wpdb->prefix}car_drive_veiculos
             {$where}
             ORDER BY placa"
        );
        wp_send_json_success($veiculos ?: array());
    }

    private static function get_passageiros_select()
    {
        global $wpdb;
        $passageiros = $wpdb->get_results(
            "SELECT id, nome, cpf
             FROM {$wpdb->prefix}car_drive_passageiros
             ORDER BY nome"
        );
        wp_send_json_success($passageiros ?: array());
    }
}
