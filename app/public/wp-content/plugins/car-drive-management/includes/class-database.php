<?php
/**
 * Database management class for Car Drive Management System
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveDatabase
{
    private $wpdb;
    private $charset_collate;
    
    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->charset_collate = $wpdb->get_charset_collate();
    }
    
    public function create_tables()
    {
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        $this->create_profiles_table();
        $this->create_empresas_table();
        $this->create_motoristas_table();
        $this->create_veiculos_table();
        $this->create_passageiros_table();
        $this->create_rotas_table_updated();
        $this->create_paradas_table();
        $this->create_manutencoes_table();
        $this->create_orcamentos_table();
        $this->create_orcamento_items_table();
        $this->create_motorista_veiculo_table();
        $this->create_rota_passageiro_table();
        $this->create_user_profiles_table();
        $this->create_uploads_table();
        
        // Insert default data
        $this->insert_default_data();
    }
    
    private function create_profiles_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_profiles';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            description text,
            permissions text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_empresas_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_empresas';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            razao_social varchar(255) NOT NULL,
            nome_fantasia varchar(255) NOT NULL,
            cnpj varchar(18) NOT NULL UNIQUE,
            inscricao_estadual varchar(255),
            telefone varchar(255) NOT NULL,
            email varchar(255),
            endereco varchar(255) NOT NULL,
            numero varchar(255) NOT NULL,
            complemento varchar(255),
            bairro varchar(255) NOT NULL,
            cidade varchar(255) NOT NULL,
            estado varchar(2) NOT NULL,
            cep varchar(9) NOT NULL,
            horario_funcionamento text,
            ativo tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY cnpj (cnpj)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_motoristas_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_motoristas';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            user_id bigint(20) unsigned,
            empresa_id bigint(20) unsigned NOT NULL,
            nome varchar(255) NOT NULL,
            cpf varchar(14) NOT NULL UNIQUE,
            cnh varchar(255) NOT NULL UNIQUE,
            categoria_cnh varchar(255) NOT NULL,
            data_vencimento_cnh date NOT NULL,
            telefone varchar(255) NOT NULL,
            email varchar(255),
            endereco varchar(255) NOT NULL,
            numero varchar(255) NOT NULL,
            complemento varchar(255),
            bairro varchar(255) NOT NULL,
            cidade varchar(255) NOT NULL,
            estado varchar(2) NOT NULL,
            cep varchar(9) NOT NULL,
            data_nascimento date NOT NULL,
            ativo tinyint(1) DEFAULT 1,
            disponivel tinyint(1) DEFAULT 1,
            disponivel_de datetime,
            disponivel_ate datetime,
            observacoes text,
            observacoes_disponibilidade text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY cpf (cpf),
            UNIQUE KEY cnh (cnh),
            KEY empresa_id (empresa_id),
            KEY user_id (user_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_veiculos_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_veiculos';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            empresa_id bigint(20) unsigned NOT NULL,
            marca varchar(255) NOT NULL,
            modelo varchar(255) NOT NULL,
            ano int NOT NULL,
            placa varchar(8) NOT NULL UNIQUE,
            chassi varchar(255) NOT NULL UNIQUE,
            renavam varchar(255) NOT NULL UNIQUE,
            cor varchar(255) NOT NULL,
            capacidade_passageiros int NOT NULL,
            capacidade_carga decimal(8,2),
            tipo_combustivel varchar(255) NOT NULL,
            consumo_medio decimal(5,2),
            data_aquisicao date,
            valor_aquisicao decimal(10,2),
            status enum('ativo','manutencao','inativo') DEFAULT 'ativo',
            observacoes text,
            documentos_vencimento date,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY placa (placa),
            UNIQUE KEY chassi (chassi),
            UNIQUE KEY renavam (renavam),
            KEY empresa_id (empresa_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_passageiros_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_passageiros';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            empresa_id bigint(20) unsigned NOT NULL,
            nome varchar(255) NOT NULL,
            cpf varchar(14),
            telefone varchar(255) NOT NULL,
            email varchar(255),
            endereco varchar(255) NOT NULL,
            numero varchar(255) NOT NULL,
            complemento varchar(255),
            bairro varchar(255) NOT NULL,
            cidade varchar(255) NOT NULL,
            estado varchar(2) NOT NULL,
            cep varchar(9) NOT NULL,
            data_nascimento date,
            observacoes text,
            ativo tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY empresa_id (empresa_id),
            KEY cpf (cpf)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_rotas_table_updated()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_rotas';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            origem text NOT NULL,
            destino text NOT NULL,
            motorista_id bigint(20) unsigned NULL,
            data_hora datetime NOT NULL,
            valor decimal(10,2) NOT NULL,
            status varchar(20) DEFAULT 'pendente',
            observacoes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY motorista_id (motorista_id),
            KEY status (status),
            KEY data_hora (data_hora)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_paradas_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_paradas';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            rota_id bigint(20) unsigned NOT NULL,
            endereco varchar(255) NOT NULL,
            latitude decimal(10,8),
            longitude decimal(11,8),
            ordem int NOT NULL,
            tempo_estimado int,
            observacoes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY rota_id (rota_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }

    // === Orçamentos (Fase 4) ===
    private function create_orcamentos_tables()
    {
        $orcamentos = $this->wpdb->prefix . 'car_drive_orcamentos';
        $itens = $this->wpdb->prefix . 'car_drive_orcamento_itens';
        
        $sql1 = "CREATE TABLE IF NOT EXISTS $orcamentos (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            empresa_id bigint(20) unsigned NULL,
            cliente_nome varchar(255) NULL,
            origem text NULL,
            destino text NULL,
            distancia_km decimal(10,2) NULL,
            tempo_estimado int NULL,
            valor_total decimal(12,2) DEFAULT 0,
            status enum('rascunho','enviado','aprovado','rejeitado') DEFAULT 'rascunho',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY empresa_id (empresa_id),
            KEY status (status)
        ) $this->charset_collate;";
        
        $sql2 = "CREATE TABLE IF NOT EXISTS $itens (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            orcamento_id bigint(20) unsigned NOT NULL,
            descricao varchar(255) NOT NULL,
            quantidade decimal(10,2) DEFAULT 1,
            preco_unit decimal(12,2) DEFAULT 0,
            total decimal(12,2) DEFAULT 0,
            PRIMARY KEY (id),
            KEY orcamento_id (orcamento_id)
        ) $this->charset_collate;";
        
        dbDelta($sql1);
        dbDelta($sql2);
    }
    
    private function create_manutencoes_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_manutencoes';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            veiculo_id bigint(20) unsigned NOT NULL,
            tipo enum('preventiva','corretiva','revisao') NOT NULL,
            descricao text NOT NULL,
            data_manutencao date NOT NULL,
            valor decimal(10,2),
            km_veiculo int,
            observacoes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY veiculo_id (veiculo_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_orcamentos_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_orcamentos';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            empresa_id bigint(20) unsigned NOT NULL,
            cliente_nome varchar(255) NOT NULL,
            cliente_email varchar(255),
            cliente_telefone varchar(255) NOT NULL,
            origem varchar(255) NOT NULL,
            destino varchar(255) NOT NULL,
            data_servico date NOT NULL,
            tipo_veiculo varchar(255),
            passageiros int,
            valor_total decimal(10,2) NOT NULL,
            status enum('pendente','aprovado','recusado','concluido') DEFAULT 'pendente',
            observacoes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY empresa_id (empresa_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_orcamento_items_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_orcamento_items';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            orcamento_id bigint(20) unsigned NOT NULL,
            descricao varchar(255) NOT NULL,
            quantidade int NOT NULL DEFAULT 1,
            valor_unitario decimal(10,2) NOT NULL,
            valor_total decimal(10,2) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY orcamento_id (orcamento_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_motorista_veiculo_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_motorista_veiculo';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            motorista_id bigint(20) unsigned NOT NULL,
            veiculo_id bigint(20) unsigned NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY motorista_id (motorista_id),
            KEY veiculo_id (veiculo_id),
            UNIQUE KEY motorista_veiculo (motorista_id, veiculo_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_rota_passageiro_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_rota_passageiro';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            rota_id bigint(20) unsigned NOT NULL,
            passageiro_id bigint(20) unsigned NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY rota_id (rota_id),
            KEY passageiro_id (passageiro_id),
            UNIQUE KEY rota_passageiro (rota_id, passageiro_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_user_profiles_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_user_profiles';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            user_id bigint(20) unsigned NOT NULL,
            profile_id bigint(20) unsigned NOT NULL,
            empresa_id bigint(20) unsigned,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY profile_id (profile_id),
            KEY empresa_id (empresa_id),
            UNIQUE KEY user_profile (user_id, profile_id)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    private function create_uploads_table()
    {
        $table_name = $this->wpdb->prefix . 'car_drive_uploads';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            entity_type varchar(50) NOT NULL,
            entity_id bigint(20) unsigned NOT NULL,
            file_type varchar(50) NOT NULL,
            file_name varchar(255) NOT NULL,
            file_path text NOT NULL,
            file_url text NOT NULL,
            file_size bigint(20) unsigned NOT NULL,
            mime_type varchar(100) NOT NULL,
            uploaded_by bigint(20) unsigned NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY entity_type_id (entity_type, entity_id),
            KEY uploaded_by (uploaded_by),
            KEY file_type (file_type)
        ) $this->charset_collate;";
        
        dbDelta($sql);
    }
    
    public function insert_default_data()
    {
        // Insert default profiles
        $this->insert_default_profiles();
        
        // Insert sample empresa if none exists
        $this->insert_sample_empresa();
    }
    
    private function insert_default_profiles()
    {
        $profiles_table = $this->wpdb->prefix . 'car_drive_profiles';
        
        $default_profiles = array(
            array(
                'name' => 'Administrador',
                'description' => 'Acesso total ao sistema',
                'permissions' => json_encode(array(
                    'empresas' => array('create', 'read', 'update', 'delete'),
                    'motoristas' => array('create', 'read', 'update', 'delete'),
                    'veiculos' => array('create', 'read', 'update', 'delete'),
                    'passageiros' => array('create', 'read', 'update', 'delete'),
                    'rotas' => array('create', 'read', 'update', 'delete'),
                    'orcamentos' => array('create', 'read', 'update', 'delete'),
                    'dashboard' => array('read'),
                    'relatorios' => array('read')
                ))
            ),
            array(
                'name' => 'Gerente',
                'description' => 'Gerenciamento de operações',
                'permissions' => json_encode(array(
                    'motoristas' => array('create', 'read', 'update'),
                    'veiculos' => array('create', 'read', 'update'),
                    'passageiros' => array('create', 'read', 'update'),
                    'rotas' => array('create', 'read', 'update', 'delete'),
                    'orcamentos' => array('create', 'read', 'update'),
                    'dashboard' => array('read'),
                    'relatorios' => array('read')
                ))
            ),
            array(
                'name' => 'Motorista',
                'description' => 'Acesso limitado para motoristas',
                'permissions' => json_encode(array(
                    'rotas' => array('read'),
                    'passageiros' => array('read'),
                    'dashboard' => array('read')
                ))
            )
        );
        
        foreach ($default_profiles as $profile) {
            $existing = $this->wpdb->get_var($this->wpdb->prepare(
                "SELECT id FROM $profiles_table WHERE name = %s",
                $profile['name']
            ));
            
            if (!$existing) {
                $this->wpdb->insert($profiles_table, $profile);
            }
        }
    }
    
    private function insert_sample_empresa()
    {
        $empresas_table = $this->wpdb->prefix . 'car_drive_empresas';
        
        $count = $this->wpdb->get_var("SELECT COUNT(*) FROM $empresas_table");
        
        if ($count == 0) {
            $sample_empresa = array(
                'razao_social' => 'Car Drive Transportes LTDA',
                'nome_fantasia' => 'Car Drive',
                'cnpj' => '12.345.678/0001-90',
                'telefone' => '(11) 99999-9999',
                'email' => 'contato@cardrive.com.br',
                'endereco' => 'Rua das Empresas',
                'numero' => '123',
                'bairro' => 'Centro',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '01234-567',
                'ativo' => 1
            );
            
            $this->wpdb->insert($empresas_table, $sample_empresa);
        }
    }
}
