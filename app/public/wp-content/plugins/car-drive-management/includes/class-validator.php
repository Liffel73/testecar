<?php
/**
 * Data Validation class for Car Drive Management System
 * Robust validation with detailed error reporting
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveValidator
{
    private static $errors = array();
    
    /**
     * Validate empresa data
     */
    public static function validate_empresa($data, $id = 0)
    {
        self::$errors = array();
        
        // Required fields
        self::required($data, 'razao_social', 'Razão Social é obrigatória');
        self::required($data, 'nome_fantasia', 'Nome Fantasia é obrigatório');
        self::required($data, 'cnpj', 'CNPJ é obrigatório');
        self::required($data, 'telefone', 'Telefone é obrigatório');
        self::required($data, 'endereco', 'Endereço é obrigatório');
        self::required($data, 'numero', 'Número é obrigatório');
        self::required($data, 'bairro', 'Bairro é obrigatório');
        self::required($data, 'cidade', 'Cidade é obrigatória');
        self::required($data, 'estado', 'Estado é obrigatório');
        self::required($data, 'cep', 'CEP é obrigatório');
        
        // Format validations
        if (!empty($data['cnpj'])) {
            self::validate_cnpj($data['cnpj']);
        }
        
        if (!empty($data['email'])) {
            self::validate_email($data['email']);
        }
        
        if (!empty($data['telefone'])) {
            self::validate_phone($data['telefone']);
        }
        
        if (!empty($data['cep'])) {
            self::validate_cep($data['cep']);
        }
        
        if (!empty($data['estado'])) {
            self::validate_estado($data['estado']);
        }
        
        // String length validations
        self::max_length($data, 'razao_social', 255, 'Razão Social muito longa');
        self::max_length($data, 'nome_fantasia', 255, 'Nome Fantasia muito longo');
        self::max_length($data, 'inscricao_estadual', 255, 'Inscrição Estadual muito longa');
        
        // Unique validations
        if (!empty($data['cnpj'])) {
            self::validate_unique_cnpj($data['cnpj'], $id);
        }
        
        return self::get_validation_result();
    }
    
    /**
     * Validate motorista data
     */
    public static function validate_motorista($data, $id = 0)
    {
        self::$errors = array();
        
        // Required fields
        self::required($data, 'empresa_id', 'Empresa é obrigatória');
        self::required($data, 'nome', 'Nome é obrigatório');
        self::required($data, 'cpf', 'CPF é obrigatório');
        self::required($data, 'cnh', 'CNH é obrigatória');
        self::required($data, 'categoria_cnh', 'Categoria da CNH é obrigatória');
        self::required($data, 'data_vencimento_cnh', 'Data de vencimento da CNH é obrigatória');
        self::required($data, 'telefone', 'Telefone é obrigatório');
        self::required($data, 'data_nascimento', 'Data de nascimento é obrigatória');
        
        // Format validations
        if (!empty($data['cpf'])) {
            self::validate_cpf($data['cpf']);
        }
        
        if (!empty($data['email'])) {
            self::validate_email($data['email']);
        }
        
        if (!empty($data['telefone'])) {
            self::validate_phone($data['telefone']);
        }
        
        if (!empty($data['cep'])) {
            self::validate_cep($data['cep']);
        }
        
        if (!empty($data['data_vencimento_cnh'])) {
            self::validate_date($data['data_vencimento_cnh'], 'Data de vencimento da CNH inválida');
            self::validate_future_date($data['data_vencimento_cnh'], 'CNH não pode estar vencida');
        }
        
        if (!empty($data['data_nascimento'])) {
            self::validate_date($data['data_nascimento'], 'Data de nascimento inválida');
            self::validate_age($data['data_nascimento'], 18, 'Motorista deve ter pelo menos 18 anos');
        }
        
        if (!empty($data['categoria_cnh'])) {
            self::validate_cnh_category($data['categoria_cnh']);
        }
        
        // Unique validations
        if (!empty($data['cpf'])) {
            self::validate_unique_cpf($data['cpf'], $id);
        }
        
        if (!empty($data['cnh'])) {
            self::validate_unique_cnh($data['cnh'], $id);
        }
        
        // Foreign key validation
        if (!empty($data['empresa_id'])) {
            self::validate_empresa_exists($data['empresa_id']);
        }
        
        return self::get_validation_result();
    }
    
    /**
     * Validate veiculo data
     */
    public static function validate_veiculo($data, $id = 0)
    {
        self::$errors = array();
        
        // Required fields
        self::required($data, 'empresa_id', 'Empresa é obrigatória');
        self::required($data, 'marca', 'Marca é obrigatória');
        self::required($data, 'modelo', 'Modelo é obrigatório');
        self::required($data, 'ano', 'Ano é obrigatório');
        self::required($data, 'placa', 'Placa é obrigatória');
        self::required($data, 'chassi', 'Chassi é obrigatório');
        self::required($data, 'renavam', 'Renavam é obrigatório');
        self::required($data, 'cor', 'Cor é obrigatória');
        self::required($data, 'capacidade_passageiros', 'Capacidade de passageiros é obrigatória');
        self::required($data, 'tipo_combustivel', 'Tipo de combustível é obrigatório');
        
        // Format validations
        if (!empty($data['placa'])) {
            self::validate_placa($data['placa']);
        }
        
        if (!empty($data['ano'])) {
            self::validate_year($data['ano']);
        }
        
        if (!empty($data['capacidade_passageiros'])) {
            self::validate_positive_integer($data['capacidade_passageiros'], 'Capacidade de passageiros deve ser um número positivo');
        }
        
        if (!empty($data['consumo_medio'])) {
            self::validate_positive_decimal($data['consumo_medio'], 'Consumo médio deve ser um número positivo');
        }
        
        if (!empty($data['valor_aquisicao'])) {
            self::validate_positive_decimal($data['valor_aquisicao'], 'Valor de aquisição deve ser um número positivo');
        }
        
        if (!empty($data['status'])) {
            self::validate_in_array($data['status'], array('ativo', 'manutencao', 'inativo'), 'Status inválido');
        }
        
        // Unique validations
        if (!empty($data['placa'])) {
            self::validate_unique_placa($data['placa'], $id);
        }
        
        if (!empty($data['chassi'])) {
            self::validate_unique_chassi($data['chassi'], $id);
        }
        
        if (!empty($data['renavam'])) {
            self::validate_unique_renavam($data['renavam'], $id);
        }
        
        return self::get_validation_result();
    }
    
    /**
     * Validate passageiro data
     */
    public static function validate_passageiro($data, $id = 0)
    {
        self::$errors = array();
        
        // Required fields
        self::required($data, 'empresa_id', 'Empresa é obrigatória');
        self::required($data, 'nome', 'Nome é obrigatório');
        self::required($data, 'telefone', 'Telefone é obrigatório');
        self::required($data, 'endereco', 'Endereço é obrigatório');
        self::required($data, 'numero', 'Número é obrigatório');
        self::required($data, 'bairro', 'Bairro é obrigatório');
        self::required($data, 'cidade', 'Cidade é obrigatória');
        self::required($data, 'estado', 'Estado é obrigatório');
        self::required($data, 'cep', 'CEP é obrigatório');
        
        // Format validations
        if (!empty($data['cpf'])) {
            self::validate_cpf($data['cpf']);
        }
        
        if (!empty($data['email'])) {
            self::validate_email($data['email']);
        }
        
        if (!empty($data['telefone'])) {
            self::validate_phone($data['telefone']);
        }
        
        if (!empty($data['cep'])) {
            self::validate_cep($data['cep']);
        }
        
        if (!empty($data['data_nascimento'])) {
            self::validate_date($data['data_nascimento'], 'Data de nascimento inválida');
        }
        
        return self::get_validation_result();
    }
    
    /**
     * Validate orcamento data
     */
    public static function validate_orcamento($data, $id = 0)
    {
        self::$errors = array();
        
        // Required fields
        self::required($data, 'empresa_id', 'Empresa é obrigatória');
        self::required($data, 'cliente_nome', 'Nome do cliente é obrigatório');
        self::required($data, 'cliente_telefone', 'Telefone do cliente é obrigatório');
        self::required($data, 'origem', 'Origem é obrigatória');
        self::required($data, 'destino', 'Destino é obrigatório');
        self::required($data, 'data_servico', 'Data do serviço é obrigatória');
        self::required($data, 'valor_total', 'Valor total é obrigatório');
        
        // Format validations
        if (!empty($data['cliente_email'])) {
            self::validate_email($data['cliente_email']);
        }
        
        if (!empty($data['cliente_telefone'])) {
            self::validate_phone($data['cliente_telefone']);
        }
        
        if (!empty($data['data_servico'])) {
            self::validate_date($data['data_servico'], 'Data do serviço inválida');
        }
        
        if (!empty($data['valor_total'])) {
            self::validate_positive_decimal($data['valor_total'], 'Valor total deve ser positivo');
        }
        
        if (!empty($data['passageiros'])) {
            self::validate_positive_integer($data['passageiros'], 'Número de passageiros deve ser positivo');
        }
        
        if (!empty($data['status'])) {
            self::validate_in_array($data['status'], array('pendente', 'aprovado', 'recusado', 'concluido'), 'Status inválido');
        }
        
        return self::get_validation_result();
    }
    
    // VALIDATION METHODS
    
    private static function required($data, $field, $message)
    {
        if (empty($data[$field]) || trim($data[$field]) === '') {
            self::$errors[$field] = $message;
        }
    }
    
    private static function max_length($data, $field, $max, $message)
    {
        if (!empty($data[$field]) && strlen($data[$field]) > $max) {
            self::$errors[$field] = $message;
        }
    }
    
    private static function validate_email($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            self::$errors['email'] = 'E-mail inválido';
        }
    }
    
    private static function validate_cpf($cpf)
    {
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        
        if (strlen($cpf) != 11) {
            self::$errors['cpf'] = 'CPF deve ter 11 dígitos';
            return;
        }
        
        // Check for known invalid CPFs
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            self::$errors['cpf'] = 'CPF inválido';
            return;
        }
        
        // Validate check digits
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                self::$errors['cpf'] = 'CPF inválido';
                return;
            }
        }
    }
    
    private static function validate_cnpj($cnpj)
    {
        $cnpj = preg_replace('/[^0-9]/', '', $cnpj);
        
        if (strlen($cnpj) != 14) {
            self::$errors['cnpj'] = 'CNPJ deve ter 14 dígitos';
            return;
        }
        
        // Check for known invalid CNPJs
        if (preg_match('/(\d)\1{13}/', $cnpj)) {
            self::$errors['cnpj'] = 'CNPJ inválido';
            return;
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
            self::$errors['cnpj'] = 'CNPJ inválido';
            return;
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
        
        if ($result != $digits[1]) {
            self::$errors['cnpj'] = 'CNPJ inválido';
        }
    }
    
    private static function validate_phone($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (strlen($phone) < 10 || strlen($phone) > 11) {
            self::$errors['telefone'] = 'Telefone inválido';
        }
    }
    
    private static function validate_cep($cep)
    {
        $cep = preg_replace('/[^0-9]/', '', $cep);
        
        if (strlen($cep) != 8) {
            self::$errors['cep'] = 'CEP deve ter 8 dígitos';
        }
    }
    
    private static function validate_estado($estado)
    {
        $estados_validos = array(
            'AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 
            'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 
            'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'
        );
        
        if (!in_array(strtoupper($estado), $estados_validos)) {
            self::$errors['estado'] = 'Estado inválido';
        }
    }
    
    private static function validate_placa($placa)
    {
        // Validate both old and new Brazilian license plates
        $placa = strtoupper(preg_replace('/[^A-Z0-9]/', '', $placa));
        
        // Old format: AAA9999
        $old_format = preg_match('/^[A-Z]{3}[0-9]{4}$/', $placa);
        
        // New format (Mercosul): AAA9A99
        $new_format = preg_match('/^[A-Z]{3}[0-9][A-Z][0-9]{2}$/', $placa);
        
        if (!$old_format && !$new_format) {
            self::$errors['placa'] = 'Placa inválida';
        }
    }
    
    private static function validate_date($date, $message)
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        
        if (!$d || $d->format('Y-m-d') !== $date) {
            self::$errors['data'] = $message;
        }
    }
    
    private static function validate_future_date($date, $message)
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        $today = new DateTime();
        
        if ($d && $d < $today) {
            self::$errors['data_vencimento_cnh'] = $message;
        }
    }
    
    private static function validate_age($birth_date, $min_age, $message)
    {
        $birth = DateTime::createFromFormat('Y-m-d', $birth_date);
        $today = new DateTime();
        
        if ($birth) {
            $age = $today->diff($birth)->y;
            
            if ($age < $min_age) {
                self::$errors['data_nascimento'] = $message;
            }
        }
    }
    
    private static function validate_year($year)
    {
        $current_year = date('Y');
        
        if (!is_numeric($year) || $year < 1900 || $year > ($current_year + 1)) {
            self::$errors['ano'] = 'Ano inválido';
        }
    }
    
    private static function validate_positive_integer($value, $message)
    {
        if (!is_numeric($value) || intval($value) <= 0) {
            self::$errors['numero'] = $message;
        }
    }
    
    private static function validate_positive_decimal($value, $message)
    {
        if (!is_numeric($value) || floatval($value) <= 0) {
            self::$errors['valor'] = $message;
        }
    }
    
    private static function validate_in_array($value, $valid_values, $message)
    {
        if (!in_array($value, $valid_values)) {
            self::$errors['status'] = $message;
        }
    }
    
    private static function validate_cnh_category($category)
    {
        $valid_categories = array('A', 'B', 'AB', 'C', 'D', 'E', 'AC', 'AD', 'AE');
        
        if (!in_array(strtoupper($category), $valid_categories)) {
            self::$errors['categoria_cnh'] = 'Categoria de CNH inválida';
        }
    }
    
    // UNIQUE VALIDATIONS
    
    private static function validate_unique_cnpj($cnpj, $exclude_id = 0)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_empresas';
        
        $query = "SELECT id FROM $table_name WHERE cnpj = %s";
        $params = array($cnpj);
        
        if ($exclude_id > 0) {
            $query .= " AND id != %d";
            $params[] = $exclude_id;
        }
        
        $exists = $wpdb->get_var($wpdb->prepare($query, $params));
        
        if ($exists) {
            self::$errors['cnpj'] = 'CNPJ já cadastrado';
        }
    }
    
    private static function validate_unique_cpf($cpf, $exclude_id = 0)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_motoristas';
        
        $query = "SELECT id FROM $table_name WHERE cpf = %s";
        $params = array($cpf);
        
        if ($exclude_id > 0) {
            $query .= " AND id != %d";
            $params[] = $exclude_id;
        }
        
        $exists = $wpdb->get_var($wpdb->prepare($query, $params));
        
        if ($exists) {
            self::$errors['cpf'] = 'CPF já cadastrado';
        }
    }
    
    private static function validate_unique_cnh($cnh, $exclude_id = 0)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_motoristas';
        
        $query = "SELECT id FROM $table_name WHERE cnh = %s";
        $params = array($cnh);
        
        if ($exclude_id > 0) {
            $query .= " AND id != %d";
            $params[] = $exclude_id;
        }
        
        $exists = $wpdb->get_var($wpdb->prepare($query, $params));
        
        if ($exists) {
            self::$errors['cnh'] = 'CNH já cadastrada';
        }
    }
    
    private static function validate_unique_placa($placa, $exclude_id = 0)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_veiculos';
        
        $query = "SELECT id FROM $table_name WHERE placa = %s";
        $params = array($placa);
        
        if ($exclude_id > 0) {
            $query .= " AND id != %d";
            $params[] = $exclude_id;
        }
        
        $exists = $wpdb->get_var($wpdb->prepare($query, $params));
        
        if ($exists) {
            self::$errors['placa'] = 'Placa já cadastrada';
        }
    }
    
    private static function validate_unique_chassi($chassi, $exclude_id = 0)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_veiculos';
        
        $query = "SELECT id FROM $table_name WHERE chassi = %s";
        $params = array($chassi);
        
        if ($exclude_id > 0) {
            $query .= " AND id != %d";
            $params[] = $exclude_id;
        }
        
        $exists = $wpdb->get_var($wpdb->prepare($query, $params));
        
        if ($exists) {
            self::$errors['chassi'] = 'Chassi já cadastrado';
        }
    }
    
    private static function validate_unique_renavam($renavam, $exclude_id = 0)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_veiculos';
        
        $query = "SELECT id FROM $table_name WHERE renavam = %s";
        $params = array($renavam);
        
        if ($exclude_id > 0) {
            $query .= " AND id != %d";
            $params[] = $exclude_id;
        }
        
        $exists = $wpdb->get_var($wpdb->prepare($query, $params));
        
        if ($exists) {
            self::$errors['renavam'] = 'Renavam já cadastrado';
        }
    }
    
    // FOREIGN KEY VALIDATIONS
    
    private static function validate_empresa_exists($empresa_id)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'car_drive_empresas';
        
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table_name WHERE id = %d AND ativo = 1",
            $empresa_id
        ));
        
        if (!$exists) {
            self::$errors['empresa_id'] = 'Empresa não encontrada ou inativa';
        }
    }
    
    // RESULT METHODS
    
    private static function get_validation_result()
    {
        return array(
            'valid' => empty(self::$errors),
            'errors' => self::$errors
        );
    }
    
    public static function get_errors()
    {
        return self::$errors;
    }
    
    public static function has_errors()
    {
        return !empty(self::$errors);
    }
    
    public static function clear_errors()
    {
        self::$errors = array();
    }
}
