<?php
/**
 * TESTE SIMPLES - Sistema de Rotas
 * Acesse via URL: http://seu-site.local/car-drive/teste-rotas
 */

// Este arquivo é para ser acessado via URL do WordPress, não diretamente
// Se você está vendo este erro, acesse: http://seu-site.local/car-drive/teste-rotas

if (!defined('ABSPATH')) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Como Usar o Teste</title>
        <style>
            body { font-family: Arial; max-width: 600px; margin: 50px auto; padding: 20px; }
            .box { background: #f0f0f0; padding: 20px; border-radius: 8px; }
            .url { background: #fff; padding: 10px; border: 1px solid #ddd; margin: 10px 0; font-family: monospace; }
            .button { display: inline-block; padding: 10px 20px; background: #007cba; color: white; text-decoration: none; border-radius: 4px; margin-top: 10px; }
        </style>
    </head>
    <body>
        <div class="box">
            <h1>📋 Como Testar o Sistema de Rotas</h1>
            <p>Este arquivo deve ser acessado através do WordPress, não diretamente.</p>
            
            <h2>Opção 1: Via URL do Site (Recomendado)</h2>
            <div class="url">http://seu-site.local/car-drive/teste-rotas</div>
            
            <h2>Opção 2: Via Plugin</h2>
            <div class="url">http://seu-site.local/wp-content/plugins/car-drive-management/teste-correcao-rotas.php</div>
            
            <h2>Opção 3: Criar Página de Teste</h2>
            <ol>
                <li>Faça login no WordPress como administrador</li>
                <li>Vá em Páginas > Adicionar Nova</li>
                <li>Título: "Teste Rotas"</li>
                <li>No conteúdo, adicione o shortcode: <code>[car_drive_test_rotas]</code></li>
                <li>Publique e acesse a página</li>
            </ol>
            
            <p><strong>Nota:</strong> Substitua "seu-site.local" pelo endereço real do seu site.</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Se chegou aqui, está dentro do WordPress
global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_rotas';

?>
<div class="car-drive-test-container" style="padding: 20px; background: white; border-radius: 8px; margin: 20px 0;">
    <h1>🔧 Teste Rápido - Sistema de Rotas</h1>
    
    <div style="background: #f9f9f9; padding: 15px; margin: 20px 0; border-left: 4px solid #007cba;">
        <h2>Status do Sistema</h2>
        <?php
        // Verificar tabela
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
            $pendentes = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pendente'");
            $concluidas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida'");
            $canceladas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada'");
            
            echo "<p style='color: green;'>✅ Tabela existe com $total rotas</p>";
            echo "<p>📊 Pendentes: $pendentes | Concluídas: $concluidas | Canceladas: $canceladas</p>";
            
            // Verificar duplicatas
            $dup_check = $wpdb->get_var("
                SELECT COUNT(*) FROM (
                    SELECT 1 FROM $table_name 
                    GROUP BY origem, destino, data_hora, valor 
                    HAVING COUNT(*) > 1
                ) as d
            ");
            
            if ($dup_check > 0) {
                echo "<p style='color: orange;'>⚠️ Existem rotas duplicadas ($dup_check grupos)</p>";
            } else {
                echo "<p style='color: green;'>✅ Nenhuma duplicata encontrada</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Tabela de rotas não existe</p>";
        }
        ?>
    </div>
    
    <div style="background: #f9f9f9; padding: 15px; margin: 20px 0; border-left: 4px solid #28a745;">
        <h2>Correção Aplicada?</h2>
        <?php
        $fix_file = plugin_dir_path(__FILE__) . 'includes/fix-rotas-duplicacao-definitivo.php';
        if (file_exists($fix_file)) {
            echo "<p style='color: green;'>✅ Arquivo de correção existe</p>";
            
            // Verificar se está sendo incluído
            if (function_exists('car_drive_save_rota_definitivo')) {
                echo "<p style='color: green;'>✅ Função de correção está ativa</p>";
            } else {
                echo "<p style='color: orange;'>⚠️ Função de correção pode não estar carregada</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Arquivo de correção não encontrado</p>";
        }
        ?>
    </div>
    
    <div style="margin-top: 30px;">
        <h2>Ações Disponíveis</h2>
        <p>
            <a href="<?php echo home_url('/car-drive/rotas'); ?>" 
               style="display: inline-block; padding: 10px 20px; background: #007cba; color: white; text-decoration: none; border-radius: 4px; margin: 5px;">
                📋 Ver Lista de Rotas
            </a>
            <a href="<?php echo home_url('/car-drive/rotas/create'); ?>" 
               style="display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; margin: 5px;">
                ➕ Criar Nova Rota
            </a>
            <a href="<?php echo plugin_dir_url(__FILE__) . 'teste-correcao-rotas.php'; ?>" 
               style="display: inline-block; padding: 10px 20px; background: #ffc107; color: #333; text-decoration: none; border-radius: 4px; margin: 5px;">
                🧪 Teste Completo
            </a>
        </p>
    </div>
</div>
