<?php
/**
 * Car Drive Management - Executar Criação da Tabela de Upload
 * Execute este arquivo uma vez para criar a tabela automaticamente
 */

// Include WordPress
$wp_load_path = dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php';
if (file_exists($wp_load_path)) {
    require_once $wp_load_path;
} else {
    die('WordPress não encontrado. Verifique o caminho.');
}

echo "<h2>🚗 Car Drive Management - Criação da Tabela de Upload</h2>";

// Criar tabela de uploads
function create_car_drive_uploads_table() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'car_drive_uploads';
    
    echo "<h3>Criando tabela: $table_name</h3>";
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        entity_type varchar(50) NOT NULL,
        entity_id bigint(20) unsigned NOT NULL,
        file_type varchar(50) NOT NULL DEFAULT 'document',
        file_name varchar(255) NOT NULL,
        file_path varchar(500) NOT NULL,
        file_url varchar(500) NOT NULL,
        file_size bigint(20) unsigned DEFAULT 0,
        mime_type varchar(100) DEFAULT NULL,
        uploaded_by bigint(20) unsigned NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY entity_type_id (entity_type, entity_id),
        KEY uploaded_by (uploaded_by),
        KEY created_at (created_at)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    $result = dbDelta($sql);
    
    // Verificar se a tabela foi criada
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
        echo "✅ <strong>Tabela criada com sucesso!</strong><br>";
        
        // Mostrar estrutura da tabela
        $columns = $wpdb->get_results("DESCRIBE $table_name");
        echo "<h4>Estrutura da tabela:</h4>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Chave</th><th>Padrão</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>{$column->Field}</td>";
            echo "<td>{$column->Type}</td>";
            echo "<td>{$column->Null}</td>";
            echo "<td>{$column->Key}</td>";
            echo "<td>{$column->Default}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } else {
        echo "❌ <strong>Erro ao criar tabela!</strong><br>";
        echo "Erro do MySQL: " . $wpdb->last_error;
    }
    
    return $result;
}

// Executar criação
$result = create_car_drive_uploads_table();

echo "<h3>Próximos Passos:</h3>";
echo "<ol>";
echo "<li>✅ Tabela criada - sistema pronto para usar</li>";
echo "<li>📝 Edite uma empresa para testar o upload</li>";
echo "<li>📁 Arraste arquivos para a seção 'Documentos'</li>";
echo "<li>🔍 Execute test-upload-system.php para verificar tudo</li>";
echo "</ol>";

echo "<h3>🎉 Sistema de Upload Implementado!</h3>";
echo "<p><strong>O que foi feito:</strong></p>";
echo "<ul>";
echo "<li>✅ Tabela de uploads criada</li>";
echo "<li>✅ JavaScript de upload adicionado</li>";
echo "<li>✅ CSS de interface adicionado</li>";
echo "<li>✅ Template da empresa atualizado</li>";
echo "<li>✅ Scripts enfileirados no plugin principal</li>";
echo "</ul>";

echo "<p><strong>Funcionalidades disponíveis:</strong></p>";
echo "<ul>";
echo "<li>🎯 Drag & Drop de arquivos</li>";
echo "<li>📊 Barra de progresso</li>";
echo "<li>✅ Validação de tipos (PDF, JPG, PNG)</li>";
echo "<li>📏 Limite de 10MB por arquivo</li>";
echo "<li>👁 Preview de documentos</li>";
echo "<li>🗑 Exclusão com confirmação</li>";
echo "</ul>";

echo "<hr>";
echo "<p><em>Arquivo executado em: " . date('d/m/Y H:i:s') . "</em></p>";
echo "<p><strong>⚠️ Importante:</strong> Remova este arquivo após a execução por segurança.</p>";
?>