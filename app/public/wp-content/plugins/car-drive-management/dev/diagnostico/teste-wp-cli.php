<?php
/**
 * TESTE ALTERNATIVO - Execute este comando para testar
 * Via WP-CLI: wp eval-file wp-content/plugins/car-drive-management/teste-wp-cli.php
 * Via PHP: php wp-content/plugins/car-drive-management/teste-wp-cli.php
 */

// Carregar WordPress
$wp_paths = [
    __DIR__ . '/../../../../wp-load.php',
    __DIR__ . '/../../../wp-load.php', 
    __DIR__ . '/../../wp-load.php',
    dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php',
    $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php'
];

$loaded = false;
foreach ($wp_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $loaded = true;
        break;
    }
}

if (!$loaded) {
    echo "❌ Não foi possível carregar o WordPress\n";
    echo "Execute este comando da raiz do WordPress:\n";
    echo "wp eval-file wp-content/plugins/car-drive-management/teste-wp-cli.php\n";
    exit(1);
}

// Cores para terminal
$green = "\033[32m";
$red = "\033[31m";
$yellow = "\033[33m";
$blue = "\033[34m";
$reset = "\033[0m";

echo "\n{$blue}========================================{$reset}\n";
echo "{$blue}   TESTE DO SISTEMA DE ROTAS CAR DRIVE {$reset}\n";
echo "{$blue}========================================{$reset}\n\n";

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_rotas';

// 1. Verificar tabela
echo "{$yellow}1. VERIFICANDO TABELA:{$reset}\n";
if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
    $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    $pendentes = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'pendente'");
    $concluidas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'concluida'");
    $canceladas = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE status = 'cancelada'");
    
    echo "{$green}✅ Tabela existe{$reset}\n";
    echo "   Total: $total rotas\n";
    echo "   Pendentes: $pendentes\n";
    echo "   Concluídas: $concluidas\n";
    echo "   Canceladas: $canceladas\n";
} else {
    echo "{$red}❌ Tabela não existe{$reset}\n";
}

// 2. Verificar duplicatas
echo "\n{$yellow}2. VERIFICANDO DUPLICATAS:{$reset}\n";
$duplicates = $wpdb->get_var("
    SELECT COUNT(*) FROM (
        SELECT 1 FROM $table_name 
        GROUP BY origem, destino, data_hora, valor 
        HAVING COUNT(*) > 1
    ) as d
");

if ($duplicates > 0) {
    echo "{$red}⚠️  $duplicates grupos de duplicatas encontrados{$reset}\n";
    
    // Mostrar exemplos
    $examples = $wpdb->get_results("
        SELECT origem, destino, COUNT(*) as qtd
        FROM $table_name 
        GROUP BY origem, destino, data_hora, valor 
        HAVING COUNT(*) > 1
        LIMIT 3
    ");
    
    foreach ($examples as $ex) {
        echo "   - " . substr($ex->origem, 0, 30) . " → " . substr($ex->destino, 0, 30) . " ({$ex->qtd}x)\n";
    }
} else {
    echo "{$green}✅ Nenhuma duplicata encontrada!{$reset}\n";
}

// 3. Verificar correção
echo "\n{$yellow}3. VERIFICANDO CORREÇÃO:{$reset}\n";
$fix_file = __DIR__ . '/includes/fix-rotas-duplicacao-definitivo.php';
if (file_exists($fix_file)) {
    echo "{$green}✅ Arquivo de correção existe{$reset}\n";
    
    // Verificar se está incluído
    $main_file = __DIR__ . '/car-drive-management.php';
    if (file_exists($main_file)) {
        $content = file_get_contents($main_file);
        if (strpos($content, 'fix-rotas-duplicacao-definitivo.php') !== false) {
            echo "{$green}✅ Correção está ativa no plugin{$reset}\n";
        } else {
            echo "{$yellow}⚠️  Correção não está incluída no plugin principal{$reset}\n";
        }
    }
} else {
    echo "{$red}❌ Arquivo de correção não encontrado{$reset}\n";
}

// 4. Verificar handlers
echo "\n{$yellow}4. VERIFICANDO HANDLERS AJAX:{$reset}\n";
global $wp_filter;
$handlers = [
    'wp_ajax_car_drive_toggle_rota_status',
    'wp_ajax_car_drive_save_rota'
];

foreach ($handlers as $handler) {
    if (isset($wp_filter[$handler]) && !empty($wp_filter[$handler]->callbacks)) {
        $count = 0;
        foreach ($wp_filter[$handler]->callbacks as $priority => $callbacks) {
            $count += count($callbacks);
        }
        echo "{$green}✅ $handler ({$count} callbacks){$reset}\n";
    } else {
        echo "{$yellow}⚠️  $handler não registrado{$reset}\n";
    }
}

// 5. Resumo
echo "\n{$blue}========================================{$reset}\n";
echo "{$blue}              RESUMO                    {$reset}\n";
echo "{$blue}========================================{$reset}\n";

$issues = 0;
if ($duplicates > 0) {
    echo "{$red}⚠️  Existem duplicatas - execute limpeza{$reset}\n";
    $issues++;
}

if (!file_exists($fix_file)) {
    echo "{$red}⚠️  Correção não está instalada{$reset}\n";
    $issues++;
}

if ($issues == 0) {
    echo "{$green}✅ SISTEMA FUNCIONANDO CORRETAMENTE!{$reset}\n";
} else {
    echo "{$yellow}⚠️  $issues problema(s) encontrado(s){$reset}\n";
    echo "\nPara corrigir:\n";
    echo "1. Acesse: http://seu-site.local/wp-content/plugins/car-drive-management/aplicar-correcao-rotas-duplicacao.php\n";
    echo "2. Clique em 'Aplicar Correção' e 'Limpar Duplicatas'\n";
}

echo "\n{$blue}========================================{$reset}\n\n";

// Limpar duplicatas se solicitado
if (isset($argv[1]) && $argv[1] == '--clean') {
    echo "{$yellow}Limpando duplicatas...{$reset}\n";
    
    $deleted = $wpdb->query("
        DELETE t1 FROM $table_name t1
        INNER JOIN $table_name t2 
        WHERE 
            t1.origem = t2.origem 
            AND t1.destino = t2.destino 
            AND t1.data_hora = t2.data_hora
            AND t1.valor = t2.valor
            AND t1.id < t2.id
    ");
    
    if ($deleted !== false) {
        echo "{$green}✅ $deleted duplicatas removidas!{$reset}\n";
    } else {
        echo "{$red}❌ Erro ao limpar duplicatas{$reset}\n";
    }
}
