<?php
/**
 * Remove UNIQUE constraints das tabelas do Car Drive
 */

// Adicionar ao installer para remover constraints
add_action('init', function() {
    if (current_user_can('manage_options') && isset($_GET['car_drive_remove_constraints'])) {
        global $wpdb;
        
        // Tabelas que precisam ter UNIQUE removido
        $tables_constraints = array(
            'car_drive_empresas' => array('cnpj'),
            'car_drive_motoristas' => array('cpf', 'cnh'),
            'car_drive_veiculos' => array('placa', 'chassi', 'renavam')
        );
        
        foreach ($tables_constraints as $table => $constraints) {
            $table_name = $wpdb->prefix . $table;
            
            // Verificar se a tabela existe
            if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
                continue;
            }
            
            foreach ($constraints as $constraint) {
                // Tentar remover o índice UNIQUE
                $wpdb->query("ALTER TABLE $table_name DROP INDEX $constraint");
                
                // Adicionar índice normal (não único)
                $wpdb->query("ALTER TABLE $table_name ADD INDEX idx_$constraint ($constraint)");
            }
        }
        
        echo '<div class="notice notice-success"><p>✅ Constraints UNIQUE removidas com sucesso!</p></div>';
        
        // Redirecionar para evitar re-execução
        wp_redirect(admin_url('admin.php?page=car-drive-admin'));
        exit;
    }
});

// Adicionar botão no admin para remover constraints
add_action('car_drive_after_dashboard_load', function() {
    if (current_user_can('manage_options')) {
        ?>
        <div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; margin: 20px 0; border-radius: 5px;">
            <h3>🛠️ Modo Desenvolvimento</h3>
            <p>Para permitir duplicação de CPF, CNPJ e outros campos únicos:</p>
            <a href="<?php echo admin_url('admin.php?page=car-drive-admin&car_drive_remove_constraints=1'); ?>" 
               class="button button-primary"
               onclick="return confirm('Isso removerá as validações de campos únicos do banco. Continuar?')">
                Remover Restrições de Campos Únicos
            </a>
        </div>
        <?php
    }
});

// Modificar queries de INSERT/UPDATE para ignorar erros de duplicação
add_filter('query', function($query) {
    if (strpos($query, 'car_drive_') !== false) {
        // Adicionar IGNORE em INSERT para ignorar duplicações
        if (strpos($query, 'INSERT INTO') !== false && strpos($query, 'IGNORE') === false) {
            $query = str_replace('INSERT INTO', 'INSERT IGNORE INTO', $query);
        }
    }
    return $query;
}, 10);

// Adicionar script para remover validações client-side
add_action('wp_head', function() {
    ?>
    <style>
        /* Remover indicadores visuais de campos obrigatórios */
        .car-drive-form label:after {
            content: '' !important;
        }
        .required, .is-invalid {
            border-color: #ced4da !important;
        }
        .invalid-feedback {
            display: none !important;
        }
    </style>
    <?php
});
