<?php
// Diagnóstico simples do Car Drive Management
// Acesso: /wp-content/plugins/car-drive-management/diagnostico.php

// Carregar WordPress – tentar múltiplos níveis
$candidates = array(
    dirname(__FILE__, 4) . DIRECTORY_SEPARATOR . 'wp-load.php', // .../public/wp-load.php
    dirname(__FILE__, 3) . DIRECTORY_SEPARATOR . 'wp-load.php', // .../wp-content/wp-load.php (geralmente não existe)
    dirname(__FILE__, 5) . DIRECTORY_SEPARATOR . 'wp-load.php', // fallback extra
);
$loaded = false;
foreach ($candidates as $wp_load) {
    if (file_exists($wp_load)) {
        require_once $wp_load;
        $loaded = true;
        break;
    }
}
if (!$loaded) {
    header('Content-Type: text/plain; charset=utf-8');
    http_response_code(500);
    echo "wp-load.php não encontrado. Tentativas:\n" . implode("\n", $candidates);
    exit;
}

// Apenas usuários logados podem usar (idealmente admin)
if (!is_user_logged_in()) {
    auth_redirect();
}

// Checar permissão (admin) – se não tiver, ainda permite ver informações básicas
$is_admin = current_user_can('manage_options');

global $wpdb;
$prefix = $wpdb->prefix;

$resp = array(
    'plugin' => array(
        'version' => defined('CAR_DRIVE_VERSION') ? CAR_DRIVE_VERSION : 'desconhecida',
        'path' => plugin_dir_path(__FILE__),
        'url' => plugin_dir_url(__FILE__),
    ),
    'wp' => array(
        'site_url' => site_url(),
        'home_url' => home_url(),
        'wp_version' => get_bloginfo('version'),
        'php_version' => PHP_VERSION,
        'user' => array(
            'id' => get_current_user_id(),
            'is_admin' => $is_admin,
        ),
    ),
    'database' => array(
        'prefix' => $prefix,
    ),
    'checks' => array(),
);

// Helper para executar checagens com captura de erro
function cdm_try(callable $fn)
{
    try { return $fn(); } catch (Throwable $e) { return array('error' => $e->getMessage()); }
}

// Tabelas esperadas
$tables = array(
    'empresas' => $prefix . 'car_drive_empresas',
    'motoristas' => $prefix . 'car_drive_motoristas',
    'veiculos' => $prefix . 'car_drive_veiculos',
    'rotas' => $prefix . 'car_drive_rotas',
    'paradas' => $prefix . 'car_drive_paradas',
);

foreach ($tables as $key => $table) {
    $exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table)) === $table;
    $resp['checks']['tables'][$key] = array('name' => $table, 'exists' => (bool) $exists);
}

// Contagens básicas (com fallback quando tabela não existe)
$resp['checks']['counts'] = array(
    'empresas_ativas' => cdm_try(function() use ($wpdb, $tables) {
        if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tables['empresas'])) !== $tables['empresas']) return null;
        return (int) ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['empresas']} WHERE ativo = 1") ?: 0);
    }),
    'motoristas_ativos' => cdm_try(function() use ($wpdb, $tables) {
        if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tables['motoristas'])) !== $tables['motoristas']) return null;
        return (int) ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['motoristas']} WHERE ativo = 1") ?: 0);
    }),
    'veiculos_ativos' => cdm_try(function() use ($wpdb, $tables) {
        if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tables['veiculos'])) !== $tables['veiculos']) return null;
        return (int) ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['veiculos']} WHERE status = 'ativo'") ?: 0);
    }),
    'rotas_ativas' => cdm_try(function() use ($wpdb, $tables) {
        if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tables['rotas'])) !== $tables['rotas']) return null;
        return (int) ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['rotas']} WHERE status IN ('agendada','em_andamento')") ?: 0);
    }),
);

// Descrever colunas de rotas
$resp['checks']['rotas']['columns'] = cdm_try(function() use ($wpdb, $tables) {
    if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tables['rotas'])) !== $tables['rotas']) return null;
    return $wpdb->get_results("DESCRIBE {$tables['rotas']}", ARRAY_A);
});

// Últimas 5 rotas (por ID desc) – mostra campos relevantes
$resp['checks']['rotas']['latest'] = cdm_try(function() use ($wpdb, $tables) {
    if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tables['rotas'])) !== $tables['rotas']) return null;
    return $wpdb->get_results(
        "SELECT id, origem, destino, status, created_at, updated_at, data_hora
         FROM {$tables['rotas']}
         ORDER BY id DESC
         LIMIT 5",
        ARRAY_A
    );
});

// Veículos por status
$resp['checks']['veiculos']['por_status'] = cdm_try(function() use ($wpdb, $tables) {
    if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tables['veiculos'])) !== $tables['veiculos']) return null;
    return $wpdb->get_row(
        "SELECT 
            SUM(CASE WHEN status = 'ativo' THEN 1 ELSE 0 END) AS ativos,
            SUM(CASE WHEN status = 'manutencao' THEN 1 ELSE 0 END) AS manutencao,
            SUM(CASE WHEN status = 'inativo' THEN 1 ELSE 0 END) AS inativos
         FROM {$tables['veiculos']}",
        ARRAY_A
    );
});

// Formato de saída
$as_json = isset($_GET['format']) && strtolower($_GET['format']) === 'json';

if ($as_json) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($resp, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// HTML simples
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <title>Diagnóstico – Car Drive</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:20px;color:#334155}
    h1{margin:0 0 16px}
    .card{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:16px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
    code,pre{background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;padding:8px;display:block;overflow:auto}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border-bottom:1px solid #e2e8f0;text-align:left}
    .ok{color:#16a34a;font-weight:700}
    .no{color:#dc2626;font-weight:700}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:12px}
  </style>
  </head>
<body>
  <h1>Diagnóstico – Car Drive</h1>

  <div class="card">
    <strong>Ambiente</strong>
    <div class="grid" style="margin-top:8px">
      <div>WP: <?php echo esc_html($resp['wp']['wp_version']); ?></div>
      <div>PHP: <?php echo esc_html($resp['wp']['php_version']); ?></div>
      <div>Plugin v<?php echo esc_html($resp['plugin']['version']); ?></div>
      <div>User ID: <?php echo (int)$resp['wp']['user']['id']; ?> (admin: <?php echo $resp['wp']['user']['is_admin']? 'sim':'não'; ?>)</div>
    </div>
  </div>

  <div class="card">
    <strong>Tabelas</strong>
    <table>
      <thead><tr><th>Nome</th><th>Existe?</th></tr></thead>
      <tbody>
      <?php foreach ($resp['checks']['tables'] as $row): ?>
        <tr><td><?php echo esc_html($row['name']); ?></td><td><?php echo $row['exists']? '<span class="ok">SIM</span>' : '<span class="no">NÃO</span>'; ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card">
    <strong>Contagens</strong>
    <pre><?php echo esc_html(json_encode($resp['checks']['counts'], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)); ?></pre>
  </div>

  <div class="card">
    <strong>Rotas – Colunas</strong>
    <pre><?php echo esc_html(json_encode($resp['checks']['rotas']['columns'], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)); ?></pre>
  </div>

  <div class="card">
    <strong>Rotas – Últimas 5</strong>
    <pre><?php echo esc_html(json_encode($resp['checks']['rotas']['latest'], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)); ?></pre>
  </div>

  <div class="card">
    <strong>Veículos – Por status</strong>
    <pre><?php echo esc_html(json_encode($resp['checks']['veiculos']['por_status'], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)); ?></pre>
  </div>

  <div class="card">
    <strong>Formato JSON</strong>
    <div>Adicione <code>?format=json</code> à URL para ver o JSON bruto.</div>
  </div>
</body>
</html>


