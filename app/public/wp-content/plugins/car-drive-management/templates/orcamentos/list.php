<?php
// Listagem simples de orçamentos (Fase 4)
if (!defined('ABSPATH')) exit;
global $wpdb;
$table = $wpdb->prefix . 'car_drive_orcamentos';
$rows = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC LIMIT 50", ARRAY_A);

// Backend: resumos e listagem/espelho de rotas por motorista/empresa
$rotas_table = $wpdb->prefix . 'car_drive_rotas';
$motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
$empresas_table = $wpdb->prefix . 'car_drive_empresas';
// Sem recorte por mês para garantir exibição mesmo sem dados do mês atual

$resumo_motoristas = [];
if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
    $sql_m = (
        "SELECT r.motorista_id AS id, m.nome AS nome, COUNT(*) AS corridas, COALESCE(SUM(r.valor),0) AS total
         FROM $rotas_table r
         LEFT JOIN $motoristas_table m ON r.motorista_id = m.id
         WHERE r.status = 'concluida'
         GROUP BY r.motorista_id, m.nome
         ORDER BY total DESC"
    );
    $resumo_motoristas = $wpdb->get_results($sql_m, ARRAY_A) ?: [];
}

$has_empresa_id = (bool)$wpdb->get_var("SHOW COLUMNS FROM $rotas_table LIKE 'empresa_id'");
$resumo_empresas = [];
if ($has_empresa_id && $wpdb->get_var("SHOW TABLES LIKE '$empresas_table'") === $empresas_table) {
    $sql_e = (
        "SELECT r.empresa_id AS id, e.nome_fantasia AS nome, COUNT(*) AS corridas, COALESCE(SUM(r.valor),0) AS total
         FROM $rotas_table r
         LEFT JOIN $empresas_table e ON r.empresa_id = e.id
         WHERE r.status = 'concluida'
         GROUP BY r.empresa_id, e.nome_fantasia
         ORDER BY total DESC"
    );
    $resumo_empresas = $wpdb->get_results($sql_e, ARRAY_A) ?: [];
}

$view = sanitize_text_field($_GET['view'] ?? 'rotas'); // por padrão mostrar corridas
$motorista_id = intval($_GET['motorista_id'] ?? 0);
$empresa_id = intval($_GET['empresa_id'] ?? 0);
$status_filtro = strtolower(trim(sanitize_text_field($_GET['status'] ?? '')));
$empresa_filtro = intval($_GET['empresa'] ?? 0);
$data_inicio = sanitize_text_field($_GET['data_inicio'] ?? '');
$data_fim = sanitize_text_field($_GET['data_fim'] ?? '');
$search = sanitize_text_field($_GET['search'] ?? '');

// Período selecionado pelas abas (default: total)
$active_period = sanitize_text_field($_GET['period'] ?? 'total');
if (!in_array($active_period, array('day','week','month','6m','1y','2y','5y','future','total'), true)) {
    $active_period = 'total';
}

// Mapear ranges de datas conforme regras do usuário
$period_ranges = array();
// Hoje
$period_ranges['day'] = array(
    'start' => date('Y-m-d'),
    'end'   => date('Y-m-d')
);
// Semana: domingo a sábado da semana corrente (pega o último domingo e soma 6 dias)
$week_start_ts = strtotime('last sunday');
if (strtolower(date('l')) === 'sunday') { // se hoje for domingo, last sunday volta uma semana; queremos hoje
    $week_start_ts = strtotime('today');
}
$week_start = date('Y-m-d', $week_start_ts);
$week_end = date('Y-m-d', strtotime('+6 days', $week_start_ts));
$period_ranges['week'] = array('start' => $week_start, 'end' => $week_end);
// Mês atual
$period_ranges['month'] = array('start' => date('Y-m-01'), 'end' => date('Y-m-t'));
// 6 meses: mês atual + 5 anteriores (início do mês de 5 meses atrás até fim do mês atual)
$period_ranges['6m'] = array('start' => date('Y-m-01', strtotime('-5 months')), 'end' => date('Y-m-t'));
// 1, 2, 5 anos: do primeiro dia do mesmo mês N anos atrás até o último dia do mês atual
$period_ranges['1y'] = array('start' => date('Y-m-01', strtotime('-1 year')), 'end' => date('Y-m-t'));
$period_ranges['2y'] = array('start' => date('Y-m-01', strtotime('-2 years')), 'end' => date('Y-m-t'));
$period_ranges['5y'] = array('start' => date('Y-m-01', strtotime('-5 years')), 'end' => date('Y-m-t'));
// Futuros: a partir de amanhã
$period_ranges['future'] = array('start' => date('Y-m-d', strtotime('+1 day')), 'end' => null);

$rotas_detalhe = [];
if ($view === 'rotas' && $wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
    $where_parts = array();
    $params = array();
    // filtros GET
    if ($status_filtro !== '') { $where_parts[] = "LOWER(TRIM(r.status)) = %s"; $params[] = $status_filtro; }
    if ($motorista_id > 0) { $where_parts[] = "r.motorista_id = %d"; $params[] = $motorista_id; }
    $empresa_id_final = $empresa_id > 0 ? $empresa_id : $empresa_filtro;
    if ($has_empresa_id && $empresa_id_final > 0) { $where_parts[] = "r.empresa_id = %d"; $params[] = $empresa_id_final; }
    // recorte por PERÍODO (abas)
    if ($active_period !== 'total') {
        if ($active_period === 'future') {
            $where_parts[] = "DATE(r.data_hora) >= %s";
            $params[] = $period_ranges['future']['start'];
        } else {
            $where_parts[] = "DATE(r.data_hora) BETWEEN %s AND %s";
            $params[] = $period_ranges[$active_period]['start'];
            $params[] = $period_ranges[$active_period]['end'];
        }
    }
    if ($data_inicio !== '') { $where_parts[] = "DATE(r.data_hora) >= %s"; $params[] = $data_inicio; }
    if ($data_fim !== '') { $where_parts[] = "DATE(r.data_hora) <= %s"; $params[] = $data_fim; }
    if ($search !== '') {
        $like = '%' . $wpdb->esc_like($search) . '%';
        $where_parts[] = "(r.origem LIKE %s OR r.destino LIKE %s)"; 
        array_push($params, $like, $like);
    }
    $where_clause = !empty($where_parts) ? ('WHERE ' . implode(' AND ', $where_parts)) : '';
    $sql_r = "SELECT r.*, m.nome AS motorista_nome" . ($has_empresa_id ? ", e.nome_fantasia AS empresa_nome" : "") .
             " FROM $rotas_table r LEFT JOIN $motoristas_table m ON r.motorista_id = m.id " .
             ($has_empresa_id ? "LEFT JOIN $empresas_table e ON r.empresa_id = e.id " : "") .
             "$where_clause ORDER BY r.data_hora DESC, r.id DESC LIMIT 500";
    $rotas_detalhe = !empty($params) ? $wpdb->get_results($wpdb->prepare($sql_r, $params), ARRAY_A) : $wpdb->get_results($sql_r, ARRAY_A);
    // anexar paradas
    $paradas_table = $wpdb->prefix . 'car_drive_paradas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$paradas_table'") === $paradas_table) {
        foreach ($rotas_detalhe as &$r) {
            $pid = intval($r['id']);
            $plist = $wpdb->get_results($wpdb->prepare("SELECT endereco AS formatted FROM $paradas_table WHERE rota_id = %d ORDER BY ordem ASC", $pid), ARRAY_A);
            $r['paradas'] = $plist ?: array();
        }
        unset($r);
    }
}

// ================================
// Diagnóstico em PHP (ativar com ?debug_orc=1 ou ?debug_orc=json)
// ================================
if (isset($_GET['debug_orc'])) {
    $mode = strtolower(trim($_GET['debug_orc']));
    $diag = array(
        'env' => array(
            'php' => PHP_VERSION,
            'wp' => get_bloginfo('version')
        ),
        'tables' => array(
            'rotas' => $wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table,
            'paradas' => $wpdb->get_var("SHOW TABLES LIKE '".$wpdb->prefix."car_drive_paradas' ") === $wpdb->prefix.'car_drive_paradas'
        ),
        'filters' => array(
            'view' => $view,
            'motorista_id' => $motorista_id,
            'empresa_id' => $empresa_id,
            'status' => $status_filtro,
            'empresa_select' => $empresa_filtro,
            'data_inicio' => $data_inicio,
            'data_fim' => $data_fim,
            'search' => $search
        ),
        'cards' => null,
        'rotas_detalhe_count' => isset($rotas_detalhe) ? count($rotas_detalhe) : 0,
        'sample' => null
    );
    if (!empty($rotas_detalhe)) {
        $r = $rotas_detalhe[0];
        $paradas = isset($r['paradas']) ? $r['paradas'] : array();
        $diag['sample'] = array(
            'id' => (int)$r['id'],
            'origem' => $r['origem'],
            'destino' => $r['destino'],
            'motorista_nome' => $r['motorista_nome'] ?? null,
            'data_hora' => $r['data_hora'] ?? null,
            'valor' => isset($r['valor']) ? (float)$r['valor'] : null,
            'paradas_count' => is_array($paradas) ? count($paradas) : 0,
            'paradas' => $paradas,
            'encodings' => array(
                'data_enc' => rawurlencode((string)($r['data_hora'] ?? '')),
                'valor_enc' => rawurlencode(number_format((float)($r['valor'] ?? 0),2,',','.')),
                'paradas_enc' => rawurlencode(json_encode($paradas))
            )
        );
    }
    if ($mode === 'json') {
        echo json_encode($diag, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    } else {
        echo '<div style="background:#111;color:#0f0;padding:16px;margin:16px 0;border-radius:8px;font-family:monospace;white-space:pre-wrap;">';
        echo htmlspecialchars(print_r($diag, true));
        echo '</div>';
    }
}

// Calcular cards (contagens/valor) com base nos mesmos filtros, mesmo fora de view=rotas
$cards_where = array();
$cards_params = array();
    if ($status_filtro !== '') { $cards_where[] = "LOWER(TRIM(r.status)) = %s"; $cards_params[] = $status_filtro; }
if ($motorista_id > 0) { $cards_where[] = "r.motorista_id = %d"; $cards_params[] = $motorista_id; }
$empresa_id_final = $empresa_id > 0 ? $empresa_id : $empresa_filtro;
if ($has_empresa_id && $empresa_id_final > 0) { $cards_where[] = "r.empresa_id = %d"; $cards_params[] = $empresa_id_final; }
    // aplicar período também nos cards
    if ($active_period !== 'total') {
        if ($active_period === 'future') {
            $cards_where[] = "DATE(r.data_hora) >= %s"; $cards_params[] = $period_ranges['future']['start'];
        } else {
            $cards_where[] = "DATE(r.data_hora) BETWEEN %s AND %s";
            $cards_params[] = $period_ranges[$active_period]['start'];
            $cards_params[] = $period_ranges[$active_period]['end'];
        }
    }
if ($data_inicio !== '') { $cards_where[] = "DATE(r.data_hora) >= %s"; $cards_params[] = $data_inicio; }
if ($data_fim !== '') { $cards_where[] = "DATE(r.data_hora) <= %s"; $cards_params[] = $data_fim; }
if ($search !== '') { $like = '%' . $wpdb->esc_like($search) . '%'; $cards_where[] = "(r.origem LIKE %s OR r.destino LIKE %s)"; array_push($cards_params, $like, $like); }
$cards_wc = !empty($cards_where) ? ('WHERE ' . implode(' AND ', $cards_where)) : '';

$count_pendentes = 0; $count_aprovados = 0; $count_recusados = 0; $total_valor = 0.0;
$sum_pendentes = 0.0; $sum_concluidas = 0.0; $sum_canceladas = 0.0;
$count_pendentes_month = 0; $count_aprovados_month = 0; $count_recusados_month = 0;
$sum_pendentes_month = 0.0; $sum_concluidas_month = 0.0; $sum_canceladas_month = 0.0;
if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
    // Expressão robusta para somar valores armazenados como DECIMAL ou VARCHAR com separadores BR
    $sum_expr = "SUM(CASE WHEN r.valor REGEXP '^[0-9]+(\\\.[0-9]{3})*,[0-9]{2}$' THEN CAST(REPLACE(REPLACE(r.valor, '.', ''), ',', '.') AS DECIMAL(15,2)) WHEN r.valor REGEXP '^[0-9]+(\\\.[0-9]+)?$' THEN r.valor ELSE 0 END)";
    // Somatórios por status com os mesmos filtros (período ativo já aplicado acima)
    $where_base = $cards_wc ? $cards_wc . ' AND ' : 'WHERE ';
    $sql_sum_pen = "SELECT COALESCE($sum_expr,0) FROM $rotas_table r " . $where_base . " LOWER(TRIM(r.status)) IN ('pendente','agendada')";
    $sql_sum_con = "SELECT COALESCE($sum_expr,0) FROM $rotas_table r " . $where_base . " LOWER(TRIM(r.status)) = 'concluida'";
    $sql_sum_can = "SELECT COALESCE($sum_expr,0) FROM $rotas_table r " . $where_base . " LOWER(TRIM(r.status)) = 'cancelada'";
    $sum_pendentes = (float)(!empty($cards_params) ? $wpdb->get_var($wpdb->prepare($sql_sum_pen, $cards_params)) : $wpdb->get_var($sql_sum_pen));
    $sum_concluidas = (float)(!empty($cards_params) ? $wpdb->get_var($wpdb->prepare($sql_sum_con, $cards_params)) : $wpdb->get_var($sql_sum_con));
    $sum_canceladas = (float)(!empty($cards_params) ? $wpdb->get_var($wpdb->prepare($sql_sum_can, $cards_params)) : $wpdb->get_var($sql_sum_can));

    // Contagens por status
    $sql_pen_ct = "SELECT COUNT(*) FROM $rotas_table r " . $where_base . " LOWER(TRIM(r.status)) IN ('pendente','agendada')";
    $sql_con_ct = "SELECT COUNT(*) FROM $rotas_table r " . $where_base . " LOWER(TRIM(r.status)) = 'concluida'";
    $sql_can_ct = "SELECT COUNT(*) FROM $rotas_table r " . $where_base . " LOWER(TRIM(r.status)) = 'cancelada'";
    $count_pendentes = (int)(!empty($cards_params) ? $wpdb->get_var($wpdb->prepare($sql_pen_ct, $cards_params)) : $wpdb->get_var($sql_pen_ct));
    $count_aprovados = (int)(!empty($cards_params) ? $wpdb->get_var($wpdb->prepare($sql_con_ct, $cards_params)) : $wpdb->get_var($sql_con_ct));
    $count_recusados = (int)(!empty($cards_params) ? $wpdb->get_var($wpdb->prepare($sql_can_ct, $cards_params)) : $wpdb->get_var($sql_can_ct));

    // Valores e contagens do MÊS (com os mesmos filtros + recorte por data)
    $ini_mes = date('Y-m-01');
    $fim_mes = date('Y-m-t');
    $cards_wc_month = $cards_wc ? $cards_wc . ' AND DATE(r.data_hora) BETWEEN %s AND %s' : 'WHERE DATE(r.data_hora) BETWEEN %s AND %s';
    $cards_params_month = $cards_params;
    $cards_params_month[] = $ini_mes; $cards_params_month[] = $fim_mes;

    $sql_sum_pen_m = "SELECT COALESCE($sum_expr,0) FROM $rotas_table r $cards_wc_month AND LOWER(TRIM(r.status)) IN ('pendente','agendada')";
    $sql_sum_con_m = "SELECT COALESCE($sum_expr,0) FROM $rotas_table r $cards_wc_month AND LOWER(TRIM(r.status))='concluida'";
    $sql_sum_can_m = "SELECT COALESCE($sum_expr,0) FROM $rotas_table r $cards_wc_month AND LOWER(TRIM(r.status))='cancelada'";
    $sum_pendentes_month = (float)$wpdb->get_var($wpdb->prepare($sql_sum_pen_m, $cards_params_month));
    $sum_concluidas_month = (float)$wpdb->get_var($wpdb->prepare($sql_sum_con_m, $cards_params_month));
    $sum_canceladas_month = (float)$wpdb->get_var($wpdb->prepare($sql_sum_can_m, $cards_params_month));

    $sql_pen_ct_m = "SELECT COUNT(*) FROM $rotas_table r $cards_wc_month AND r.status IN ('pendente','agendada','em_andamento')";
    $sql_con_ct_m = "SELECT COUNT(*) FROM $rotas_table r $cards_wc_month AND r.status='concluida'";
    $sql_can_ct_m = "SELECT COUNT(*) FROM $rotas_table r $cards_wc_month AND r.status='cancelada'";
    $count_pendentes_month = (int)$wpdb->get_var($wpdb->prepare($sql_pen_ct_m, $cards_params_month));
    $count_aprovados_month = (int)$wpdb->get_var($wpdb->prepare($sql_con_ct_m, $cards_params_month));
    $count_recusados_month = (int)$wpdb->get_var($wpdb->prepare($sql_can_ct_m, $cards_params_month));
}

// ===== NOVO: estatísticas por período (diário / semanal / mensal / 6m / 1-2-5 anos / futuros / total) =====
$periods = array(
    'day' => $period_ranges['day'],
    'week' => $period_ranges['week'],
    'month' => $period_ranges['month'],
    '6m' => $period_ranges['6m'],
    '1y' => $period_ranges['1y'],
    '2y' => $period_ranges['2y'],
    '5y' => $period_ranges['5y'],
    'future' => $period_ranges['future'],
    'total' => null,
);

// status groups para estatísticas dos cards
// Observação: tratamos status vazio/NULL como pendente
$status_groups = array(
    'pendente' => "(r.status IS NULL OR TRIM(LOWER(r.status)) IN ('pendente','agendada',''))",
    'concluida' => "(TRIM(LOWER(r.status)) = 'concluida')",
    'cancelada' => "(TRIM(LOWER(r.status)) = 'cancelada')"
);

$stats = array();
if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
    foreach ($status_groups as $key => $cond) {
        $stats[$key] = array('count' => array(), 'sum' => array());
        foreach ($periods as $pkey => $range) {
            if ($pkey === 'total') {
                $wc = $cards_wc ? ($cards_wc . ' AND ' . $cond) : ('WHERE ' . $cond);
                $params = $cards_params;
            } elseif ($pkey === 'future') {
                // futuros: a partir de amanhã
                $dateFilter = 'DATE(r.data_hora) >= %s';
                $wc = $cards_wc ? ($cards_wc . ' AND ' . $dateFilter . ' AND ' . $cond) : ('WHERE ' . $dateFilter . ' AND ' . $cond);
                $params = $cards_params; $params[] = $period_ranges['future']['start'];
            } else {
                $dateFilter = 'DATE(r.data_hora) BETWEEN %s AND %s';
                $wc = $cards_wc ? ($cards_wc . ' AND ' . $dateFilter . ' AND ' . $cond) : ('WHERE ' . $dateFilter . ' AND ' . $cond);
                $params = $cards_params; $params[] = $range['start']; $params[] = $range['end'];
            }
            $qCount = "SELECT COUNT(*) FROM $rotas_table r $wc";
            $qSum = "SELECT COALESCE(SUM(valor),0) FROM $rotas_table r $wc";
            if (!empty($params)) {
                $stats[$key]['count'][$pkey] = (int)$wpdb->get_var($wpdb->prepare($qCount, $params));
                $stats[$key]['sum'][$pkey] = (float)$wpdb->get_var($wpdb->prepare($qSum, $params));
            } else {
                $stats[$key]['count'][$pkey] = (int)$wpdb->get_var($qCount);
                $stats[$key]['sum'][$pkey] = (float)$wpdb->get_var($qSum);
            }
        }
    }
}
?>
<script>window.ORCAMENTOS_BACKEND=1;</script>
<?php /* Removida a listagem inicial duplicada */ ?>

<div class="page-content">
    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Orçamentos</h1>
        <a href="/car-drive/orcamentos/create" class="btn-new-item">
            Novo Orçamento
        </a>
    </div>

    <!-- Cards de Status (valores por status) -->
    <div class="orcamentos-tabs">
        <?php $active = $active_period; ?>
        <a href="<?php echo esc_url(add_query_arg('period','day')); ?>" class="tab <?php echo $active==='day'?'active':''; ?>">Diário</a>
        <a href="<?php echo esc_url(add_query_arg('period','week')); ?>" class="tab <?php echo $active==='week'?'active':''; ?>">Semanal</a>
        <a href="<?php echo esc_url(add_query_arg('period','month')); ?>" class="tab <?php echo $active==='month'?'active':''; ?>">Mensal</a>
        <a href="<?php echo esc_url(add_query_arg('period','6m')); ?>" class="tab <?php echo $active==='6m'?'active':''; ?>">6 meses</a>
        <a href="<?php echo esc_url(add_query_arg('period','1y')); ?>" class="tab <?php echo $active==='1y'?'active':''; ?>">1 ano</a>
        <a href="<?php echo esc_url(add_query_arg('period','2y')); ?>" class="tab <?php echo $active==='2y'?'active':''; ?>">2 anos</a>
        <a href="<?php echo esc_url(add_query_arg('period','5y')); ?>" class="tab <?php echo $active==='5y'?'active':''; ?>">5 anos</a>
        <a href="<?php echo esc_url(add_query_arg('period','future')); ?>" class="tab <?php echo $active==='future'?'active':''; ?>">Futuros</a>
        <a href="<?php echo esc_url(add_query_arg('period','total')); ?>" class="tab <?php echo $active==='total'?'active':''; ?>">Total</a>
    </div>
    <div class="orcamentos-stats">
        <?php $p = $active; ?>
        <div class="stat-card theme-orange">
            <div class="stat-icon">📋</div>
            <div class="stat-content">
                <h3><?php echo (int)($stats['pendente']['count'][$p] ?? 0); ?></h3>
                <p>Pendentes • R$ <?php echo number_format((float)($stats['pendente']['sum'][$p] ?? 0),2,',','.'); ?></p>
            </div>
        </div>
        <div class="stat-card theme-green">
            <div class="stat-icon">✅</div>
            <div class="stat-content">
                <h3><?php echo (int)($stats['concluida']['count'][$p] ?? 0); ?></h3>
                <p>Concluídas • R$ <?php echo number_format((float)($stats['concluida']['sum'][$p] ?? 0),2,',','.'); ?></p>
            </div>
        </div>
        <div class="stat-card theme-red">
            <div class="stat-icon">❌</div>
            <div class="stat-content">
                <h3><?php echo (int)($stats['cancelada']['count'][$p] ?? 0); ?></h3>
                <p>Canceladas • R$ <?php echo number_format((float)($stats['cancelada']['sum'][$p] ?? 0),2,',','.'); ?></p>
            </div>
        </div>
    </div>

    <!-- Removido bloco de resumos em lista (pedido do usuário) -->

    <!-- Filtros --> 
    <div class="filters-container">
        <form class="filters-form" method="GET" action="">
            <div class="filters-row">
                <div class="filters-inputs">
                    <div class="filter-group filter-search">
                        <label for="search">Buscar</label>
                        <input type="text" id="search" name="search" placeholder="Buscar orçamentos..." value="<?php echo esc_attr($_GET['search'] ?? ''); ?>">
                    </div>

                    <div class="filter-group filter-select">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Todos os status</option>
                            <option value="pendente" <?php selected($_GET['status'] ?? '', 'pendente'); ?>>Pendentes</option>
                            <option value="aprovado" <?php selected($_GET['status'] ?? '', 'aprovado'); ?>>Aprovados</option>
                            <option value="recusado" <?php selected($_GET['status'] ?? '', 'recusado'); ?>>Recusados</option>
                            <option value="concluido" <?php selected($_GET['status'] ?? '', 'concluido'); ?>>Concluídos</option>
                        </select>
                    </div>

                    <div class="filter-group filter-select">
                        <label for="empresa">Empresa</label>
                        <select id="empresa" name="empresa">
                            <option value="">Todas as empresas</option>
                            <!-- Empresas serão carregadas via AJAX -->
                        </select>
                    </div>

                    <div class="filter-group filter-date">
                        <label for="data_inicio">Data Início</label>
                        <input type="date" id="data_inicio" name="data_inicio" value="<?php echo esc_attr($_GET['data_inicio'] ?? ''); ?>">
                    </div>

                    <div class="filter-group filter-date">
                        <label for="data_fim">Data Fim</label>
                        <input type="date" id="data_fim" name="data_fim" value="<?php echo esc_attr($_GET['data_fim'] ?? ''); ?>">
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter btn-filter-primary">Buscar</button>
                    <a href="<?php echo strtok($_SERVER['REQUEST_URI'], '?'); ?>" class="btn-filter btn-filter-secondary">Limpar</a>
                </div>
            </div>
        </form>
        <?php if ($view === 'rotas' && ($motorista_id > 0 || $empresa_id > 0 || $status_filtro !== '' || $empresa_filtro > 0 || $data_inicio !== '' || $data_fim !== '' || $search !== '')): ?>
            <div class="back-actions" style="margin: 10px 0 0 0;">
                <a class="btn btn-sm btn-secondary" href="<?php echo esc_url(remove_query_arg(array('view','motorista_id','empresa_id','status','empresa','data_inicio','data_fim','search'))); ?>">Voltar aos Orçamentos</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Tabela -->
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Motorista</th>
                        <?php if ($has_empresa_id): ?><th>Empresa</th><?php endif; ?>
                        <th>Origem → Destino</th>
                        <th>Data Serviço</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="orcamentos-tbody">
                    <?php if ($view === 'rotas'): ?>
                        
                        <?php if (empty($rotas_detalhe)): ?>
                            <tr><td colspan="7" style="text-align:center;padding:40px">Sem corridas neste período</td></tr>
                        <?php else: foreach ($rotas_detalhe as $r): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$r['id']; ?></strong></td>
                                <td><?php echo $r['motorista_id'] ? '<a href="?view=rotas&motorista_id='.(int)$r['motorista_id'].'&period='.urlencode($active_period).'">'.esc_html($r['motorista_nome'] ?: ('ID '.$r['motorista_id'])).'</a>' : 'A definir'; ?></td>
                                <?php if ($has_empresa_id): ?><td><?php echo isset($r['empresa_id']) && $r['empresa_id'] ? '<a href="?view=rotas&empresa_id='.(int)$r['empresa_id'].'&period='.urlencode($active_period).'">'.esc_html($r['empresa_nome'] ?: ('ID '.$r['empresa_id'])).'</a>' : 'A definir'; ?></td><?php endif; ?>
                                <td>
                                    <div class="rota-info">
                                        <div class="origem">📍 <?php echo esc_html($r['origem']); ?></div>
                                        <?php if (!empty($r['paradas']) && is_array($r['paradas'])): ?>
                                            <?php foreach ($r['paradas'] as $p): ?>
                                                <?php 
                                                    $ptext = isset($p['formatted']) ? $p['formatted'] : (isset($p['endereco']) ? $p['endereco'] : '');
                                                    if (!empty($ptext)):
                                                ?>
                                                    <div class="parada">🟡 <?php echo esc_html($ptext); ?></div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        <div class="destino">🎯 <?php echo esc_html($r['destino']); ?></div>
                            </div>
                                </td>
                                <td><?php echo esc_html(!empty($r['data_hora']) ? date_i18n('d/m/Y', strtotime($r['data_hora'])) : 'a definir'); ?></td>
                                <td><strong class="valor-destaque">R$ <?php echo number_format((float)$r['valor'],2,',','.'); ?></strong></td>
                                <td><?php $rst = $r['status'] ?: 'pendente'; ?><span class="status status-<?php echo esc_attr($rst); ?>"><?php echo esc_html(strtoupper($rst) === 'PENDENTE' ? 'PENDENTE' : ucfirst($rst)); ?></span></td>
                                <td>
                                <?php 
                                    $mnome_local = $r['motorista_nome'] ?? '';
                                    $paradas_json_enc = rawurlencode(json_encode($r['paradas'] ?? array()));
                                    $data_enc = rawurlencode((string)$r['data_hora']);
                                    $valor_enc = rawurlencode(number_format((float)$r['valor'],2,',','.'));
                                ?>
                                <button class="btn btn-sm btn-info" title="Ver rota" onclick="showLinkMotorista(<?php echo (int)$r['id']; ?>, '<?php echo esc_js($r['origem']); ?>', '<?php echo esc_js($r['destino']); ?>', '<?php echo esc_js($mnome_local); ?>', '<?php echo $data_enc; ?>', '<?php echo $valor_enc; ?>', '<?php echo $paradas_json_enc; ?>');">👁️</button>
                        </td>
                    </tr>
                        <?php endforeach; endif; ?>
                    <?php else: ?>
                        <?php if ($rows): foreach ($rows as $o): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$o['id']; ?></strong></td>
                                <td>
                                    <?php
                                    // Tentar cruzar por motorista/empresa se campos existirem
                                    $motorista_link = '-';
                                    if (!empty($o['motorista_id'])) {
                                        $mid = (int)$o['motorista_id'];
                                        $mnome = $wpdb->get_var($wpdb->prepare("SELECT nome FROM {$motoristas_table} WHERE id=%d", $mid));
                                        if ($mnome) $motorista_link = '<a href="?view=rotas&motorista_id=' . $mid . '&period='.urlencode($active_period).'">' . esc_html($mnome) . '</a>';
                                    }
                                    echo $motorista_link;
                                    ?>
                                </td>
                                <?php if ($has_empresa_id): ?><td>
                                    <?php
                                    $empresa_link = '-';
                                    if (!empty($o['empresa_id'])) {
                                        $eid = (int)$o['empresa_id'];
                                        $enome = $wpdb->get_var($wpdb->prepare("SELECT nome_fantasia FROM {$empresas_table} WHERE id=%d", $eid));
                                        if ($enome) $empresa_link = '<a href="?view=rotas&empresa_id=' . $eid . '&period='.urlencode($active_period).'">' . esc_html($enome) . '</a>';
                                    }
                                    echo $empresa_link;
                                    ?>
                                </td><?php endif; ?>
                                <td>
                                    <div>📍 <?php echo esc_html(wp_trim_words($o['origem'] ?: 'a definir', 12)); ?></div>
                                    <div>🎯 <?php echo esc_html(wp_trim_words($o['destino'] ?: 'a definir', 12)); ?></div>
                                </td>
                                <td><?php echo esc_html(!empty($o['data_servico']) ? date_i18n('d/m/Y', strtotime($o['data_servico'])) : 'a definir'); ?></td>
                                <td><strong><?php echo 'R$ ' . number_format((float)$o['valor_total'], 2, ',', '.'); ?></strong></td>
                                <td>
                                    <?php $st = $o['status'] ?: 'pendente'; ?>
                                    <span class="status status-<?php echo esc_attr($st); ?>"><?php echo esc_html(strtoupper($st) === 'PENDENTE' ? 'PENDENTE' : ucfirst($st)); ?></span>
                                </td>
                                <td>
                                    <?php
                                    $orig = esc_js($o['origem'] ?: '');
                                    $dest = esc_js($o['destino'] ?: '');
                                    $mid = !empty($o['motorista_id']) ? (int)$o['motorista_id'] : 0;
                                    $mnome_btn = $mid ? ($wpdb->get_var($wpdb->prepare("SELECT nome FROM {$motoristas_table} WHERE id=%d", $mid)) ?: '') : '';
                                    ?>
                                    <button class="btn btn-sm btn-info" title="Ver rota" onclick="if(window.showLinkMotorista){ showLinkMotorista(<?php echo (int)$o['id']; ?>, '<?php echo $orig; ?>', '<?php echo $dest; ?>', '<?php echo esc_js($mnome_btn); ?>'); }">👁️</button>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="7" style="text-align: center; padding: 40px;">
                            <div style="color: #6c757d;">
                                <div style="font-size: 48px; margin-bottom: 15px;">💰</div>
                                    <h4>Nenhum orçamento encontrado</h4>
                                    <p>Comece criando seu primeiro orçamento.</p>
                                    <a href="/car-drive/orcamentos/create" class="btn-new-item" style="margin-top: 15px;">Criar Primeiro Orçamento</a>
                            </div>
                            </td></tr>
                        <?php endif; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para Aprovar/Recusar -->
<div id="modal-status-orcamento" class="modal" style="display: none;">
    <div class="modal-backdrop"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modal-status-title">Alterar Status</h3>
            <button type="button" class="modal-close" onclick="closeModalStatus()">&times;</button>
        </div>
        <div class="modal-body">
            <p><strong>Orçamento:</strong> <span id="modal-orcamento-info"></span></p>
            <div class="status-options">
                <button onclick="updateOrcamentoStatus('aprovado')" class="btn btn-success btn-lg">
                    ✅ Aprovar Orçamento
                </button>
                <button onclick="updateOrcamentoStatus('recusado')" class="btn btn-danger btn-lg">
                    ❌ Recusar Orçamento
                </button>
                <button onclick="updateOrcamentoStatus('pendente')" class="btn btn-warning btn-lg">
                    📋 Voltar para Pendente
                </button>
            </div>
            <div class="form-group" style="margin-top: 1.5rem;">
                <label for="observacao-status">Observação (opcional):</label>
                <textarea id="observacao-status" class="form-control" rows="3" 
                          placeholder="Adicione uma observação sobre a alteração de status..."></textarea>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Garantir que o modal de Rotas está presente; se não, criar um mínimo funcional
    if ($('#modal-link-motorista').length === 0) {
        $('body').append(`
        <div id="modal-link-motorista" class="modal" style="display:none;">
            <div class="modal-backdrop"></div>
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Link para Motorista</h3>
                    <button type="button" class="modal-close" onclick="closeModalLink()">&times;</button>
                </div>
                <div class="modal-body">
                    <p><strong>Rota:</strong> <span id="modal-rota-info"></span></p>
                    <p><strong>Motorista:</strong> <span id="modal-motorista"></span></p>
                    <p><strong>Data/Hora:</strong> <span id="modal-data-hora"></span></p>
                    <p><strong>Valor:</strong> <span id="modal-valor"></span></p>
                    <div class="link-options">
                        <div class="link-group">
                            <label>Google Maps:</label>
                            <div class="link-input-group">
                                <input type="text" id="link-google-maps" readonly class="form-control">
                                <button onclick="copyLink('link-google-maps')" class="btn btn-copy">📋</button>
                            </div>
                        </div>
                        <div class="link-group">
                            <label>Waze:</label>
                            <div class="link-input-group">
                                <input type="text" id="link-waze" readonly class="form-control">
                                <button onclick="copyLink('link-waze')" class="btn btn-copy">📋</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-actions">
                        <button onclick="copyAllModalInfo && copyAllModalInfo()" class="btn btn-secondary">📋 Copiar Tudo</button>
                        <button onclick="openLink && openLink('google')" class="btn btn-primary">📱 Google Maps</button>
                        <button onclick="openLink && openLink('waze')" class="btn btn-secondary">🚗 Waze</button>
                    </div>
                </div>
            </div>
        </div>`);
    }
    // Funções utilitárias caso não estejam definidas
    if (typeof window.copyLink !== 'function') {
        window.copyLink = function(id){ var el=document.getElementById(id); if(!el) return; el.select(); document.execCommand('copy'); };
    }
    if (typeof window.openLink !== 'function') {
        window.openLink = function(type){ var link = type==='google' ? window.currentGoogleLink : window.currentWazeLink; if (link) window.open(link,'_blank'); };
    }
    if (typeof window.copyAllModalInfo !== 'function') {
        window.copyAllModalInfo = function(){ var txt = document.getElementById('modal-rota-info').innerText + '\n' + document.getElementById('link-google-maps').value + '\n' + document.getElementById('link-waze').value; navigator.clipboard && navigator.clipboard.writeText ? navigator.clipboard.writeText(txt) : null; };
    }
    // Definir showLinkMotorista aqui caso não esteja global
    if (typeof window.showLinkMotorista !== 'function') {
        window.showLinkMotorista = function(rotaId, origem, destino, motoristaNome, dataHoraEncoded, valorEncoded, paradasEncoded) {
            try {
                var dataHora = dataHoraEncoded ? decodeURIComponent(dataHoraEncoded) : '';
                var valor = valorEncoded ? decodeURIComponent(valorEncoded) : '';
                var paradas = [];
                if (paradasEncoded) { try { paradas = JSON.parse(decodeURIComponent(paradasEncoded)) || []; } catch(e) { paradas = []; } }
                var parts = [origem];
                (paradas||[]).forEach(function(p){ var a=(p&&(p.formatted||p.endereco))||''; if(a) parts.push(a); });
                parts.push(destino);
                var googleMapsLink = 'https://www.google.com/maps/dir/' + parts.map(function(s){return encodeURIComponent(s||'');}).join('/');
                var wazeLink = 'https://waze.com/ul?q=' + encodeURIComponent(destino||'') + '&navigate=yes';
                var paradasTexto = (paradas && paradas.length) ? (' → ' + paradas.map(function(p){return (p.formatted||p.endereco)||'';}).filter(Boolean).join(' → ') + ' → ') : ' ';
                $('#modal-rota-info').text((origem||'') + paradasTexto + (destino||''));
                $('#modal-motorista').text(motoristaNome || '—');
                $('#modal-data-hora').text(dataHora || '—');
                $('#modal-valor').text(valor || '—');
                $('#link-google-maps').val(googleMapsLink);
                $('#link-waze').val(wazeLink);
                window.currentGoogleLink = googleMapsLink; window.currentWazeLink = wazeLink; 
                $('#modal-link-motorista').show();
            } catch(err) { console.error('showLinkMotorista error', err); }
        };
    }
    // Garantir função de fechar modal
    if (typeof window.closeModalLink !== 'function') {
        window.closeModalLink = function(){ jQuery('#modal-link-motorista').hide(); };
    }
    // Se a página foi renderizada pelo backend (ORCAMENTOS_BACKEND), não precisamos de AJAX para o primeiro render
    if (window.ORCAMENTOS_BACKEND === 1) {
        return;
    }
    // Carregar dados via AJAX
    loadOrcamentos();
    loadEmpresasSelect();
    loadOrcamentosStats();
    
    function loadOrcamentos() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_orcamentos',
                nonce: window.carDriveAjax?.nonce || 'test',
                search: $('#search').val(),
                status: $('#status').val(),
                empresa: $('#empresa').val(),
                data_inicio: $('#data_inicio').val(),
                data_fim: $('#data_fim').val()
            },
            success: function(response) {
                console.log('Orçamentos Response:', response);
                if (response && response.success) {
                    const data = Array.isArray(response.data) ? response.data : (response.data?.orcamentos || []);
                    renderOrcamentos(data);
                } else {
                    showEmptyState();
                }
            },
            error: function(xhr, status, error) {
                console.error('Erro ao carregar orçamentos:', {xhr, status, error});
                showEmptyState();
            }
        });
    }
    
    function loadEmpresasSelect() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_empresas',
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                if (response.success && response.data) {
                    const empresaSelect = $('#empresa');
                    response.data.forEach(function(empresa) {
                        empresaSelect.append(`<option value="${empresa.id}">${empresa.nome || empresa.nome_fantasia}</option>`);
                    });
                }
            }
        });
    }
    
    function loadOrcamentosStats() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_orcamentos_stats',
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                if (response.success && response.data) {
                    $('#count-pendentes').text(response.data.pendentes || 0);
                    $('#count-aprovados').text(response.data.aprovados || 0);
                    $('#count-recusados').text(response.data.recusados || 0);
                    $('#valor-total-mes').text(response.data.valor_total_mes || 'R$ 0,00');

                    // Resumos (por motorista e por empresa)
                    renderResumoList('#resumo-motoristas', response.data.rotas_resumo?.por_motorista || [], 'motorista');
                    renderResumoList('#resumo-empresas', response.data.rotas_resumo?.por_empresa || [], 'empresa');
                }
            }
        });
    }
    
    function renderOrcamentos(orcamentos) {
        let html = '';
        
        if (orcamentos.length === 0) {
            showEmptyState();
            return;
        }
        
        orcamentos.forEach(function(orcamento) {
            const statusConfig = getStatusConfig(orcamento.status);
            const dataFormatada = formatDate(orcamento.data_servico);
            const valorFormatado = formatCurrency(orcamento.valor_total);
            
            html += `
                <tr>
                    <td><strong>#${orcamento.id}</strong></td>
                    <td>
                        <div class="cliente-info">
                            <strong>${orcamento.cliente_nome}</strong>
                            ${orcamento.cliente_telefone ? `<br><small>📞 ${orcamento.cliente_telefone}</small>` : ''}
                            ${orcamento.cliente_email ? `<br><small>📧 ${orcamento.cliente_email}</small>` : ''}
                        </div>
                    </td>
                    <td>
                        <div class="rota-info">
                            <div class="origem">📍 ${orcamento.origem}</div>
                            <div class="destino">🎯 ${orcamento.destino}</div>
                        </div>
                    </td>
                    <td>${dataFormatada}</td>
                    <td><strong class="valor-destaque">${valorFormatado}</strong></td>
                    <td><span class="status status-${orcamento.status}">${statusConfig.text}</span></td>
                    <td>
                        <div class="action-buttons">
                            ${orcamento.status === 'pendente' ? `
                                <button onclick="showStatusModal(${orcamento.id}, '${orcamento.cliente_nome}', '${valorFormatado}')" 
                                        class="btn btn-sm btn-primary" 
                                        title="Aprovar/Recusar">⚖️</button>
                            ` : ''}
                            ${orcamento.status === 'aprovado' ? `
                                <button onclick="convertToRota(${orcamento.id})" 
                                        class="btn btn-sm btn-success" 
                                        title="Converter em Rota">🗺️</button>
                            ` : ''}
                            <a href="/car-drive/orcamentos/view/${orcamento.id}" class="btn btn-sm btn-info" title="Visualizar">👁️</a>
                            <a href="/car-drive/orcamentos/edit/${orcamento.id}" class="btn btn-sm btn-warning" title="Editar">✏️</a>
                            <a href="/car-drive/orcamentos/pdf/${orcamento.id}" class="btn btn-sm btn-secondary" title="PDF" target="_blank">📄</a>
                        </div>
                    </td>
                </tr>
            `;
        });
        
        $('#orcamentos-tbody').html(html);
    }
    
    // Renderizar listas de resumo e ativar clique para detalhar
    function renderResumoList(containerSelector, items, tipo) {
        const $ul = jQuery(containerSelector);
        if (!items || items.length === 0) {
            $ul.html('<li class="muted">Sem dados</li>');
            return;
        }
        let html = '';
        items.forEach(function(it){
            const nome = it.nome || ('ID ' + (it.id || '-'));
            const corridas = it.corridas || 0;
            const total = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(parseFloat(it.total||0));
            html += `<li data-tipo="${tipo}" data-id="${it.id}"><span class="nome">${nome}</span><span class="num">${corridas} corridas</span><span class="valor">${total}</span></li>`;
        });
        $ul.html(html);
        $ul.find('li').off('click').on('click', function(){
            const id = jQuery(this).data('id');
            const t = jQuery(this).data('tipo');
            fetchRotasFinanceiro(t === 'motorista' ? {motorista_id: id} : {empresa_id: id});
        });
    }

    function fetchRotasFinanceiro(filters){
        jQuery.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: Object.assign({
                action: 'car_drive_get_rotas_financeiro',
                nonce: window.carDriveAjax?.nonce || 'test'
            }, filters || {}),
            success: function(resp){
                if (resp.success && resp.data) {
                    showRotasFinanceiroView(resp.data.lista || [], resp.data.totais || {corridas:0, valor:0});
                }
            }
        });
    }

    function showRotasFinanceiroView(lista, totais){
        let html = '';
        if (!lista || lista.length === 0) {
            html = `<tr><td colspan="7" style="text-align:center;padding:30px">Sem corridas neste período</td></tr>`;
        } else {
            lista.forEach(function(r){
                const data = formatDate(r.data_hora);
                const valor = formatCurrency(r.valor);
                html += `
                <tr>
                    <td>#${r.id}</td>
                    <td>${r.motorista_nome || '-'}</td>
                    <td>
                        <div class="rota-info">
                            <div class="origem">📍 ${r.origem}</div>
                            ${(Array.isArray(r.paradas) && r.paradas.length>0) ? r.paradas.map(function(px){
                                const txt = (px && (px.formatted || px.endereco)) || '';
                                return txt ? `<div class=\"parada\">🟡 ${txt}</div>` : '';
                            }).join('') : ''}
                            <div class="destino">🎯 ${r.destino}</div>
                        </div>
                    </td>
                    <td>${data}</td>
                    <td><strong class="valor-destaque">${valor}</strong></td>
                    <td><span class="status status-${r.status}">${r.status || '-'}</span></td>
                    <td></td>
                </tr>`;
            });
            // Linha de totais
            html += `
            <tr>
                <td colspan="4" style="text-align:right"><strong>Totais:</strong></td>
                <td><strong class="valor-destaque">${formatCurrency(totais.valor || 0)}</strong></td>
                <td colspan="2"><strong>${totais.corridas || 0} corridas</strong></td>
            </tr>`;
        }
        // Botão voltar
        const backRow = `
        <tr>
            <td colspan="7" style="text-align:right;padding:10px 0">
                <button class="btn btn-sm btn-secondary" id="btn-voltar-orcamentos">Voltar aos Orçamentos</button>
            </td>
        </tr>`;
        jQuery('#orcamentos-tbody').html(backRow + html);
        jQuery('#btn-voltar-orcamentos').on('click', function(){ loadOrcamentos(); });
    }
    
    function showEmptyState() {
        $('#orcamentos-tbody').html(`
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px;">
                    <div style="color: #6c757d;">
                        <div style="font-size: 48px; margin-bottom: 15px;">💰</div>
                        <h4>Nenhum orçamento encontrado</h4>
                        <p>Comece criando seu primeiro orçamento.</p>
                        <a href="/car-drive/orcamentos/create" class="btn-new-item" style="margin-top: 15px;">
                            Criar Primeiro Orçamento
                        </a>
                    </div>
                </td>
            </tr>
        `);
    }
    
    function getStatusConfig(status) {
        const configs = {
            'pendente': { text: 'Pendente', class: 'pendente' },
            'aprovado': { text: 'Aprovado', class: 'aprovado' },
            'recusado': { text: 'Recusado', class: 'recusado' },
            'concluido': { text: 'Concluído', class: 'concluido' }
        };
        return configs[status] || configs['pendente'];
    }
    
    function formatDate(date) {
        if (!date) return '-';
        const d = new Date(date);
        return d.toLocaleDateString('pt-BR');
    }
    
    function formatCurrency(value) {
        if (!value) return 'R$ 0,00';
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    }
    
    // Disponibilizar funções globalmente
    window.loadOrcamentos = loadOrcamentos;
    window.loadOrcamentosStats = loadOrcamentosStats;
    
    // Auto-submit em mudança de filtros
    $('.filter-select select, .filter-date input').on('change', function() {
        setTimeout(function() {
            loadOrcamentos();
        }, 300);
    });
    
    // Busca com delay 
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadOrcamentos();
        }, 500);
    });
});

// Modal de Status
let currentOrcamentoId = null;

function showStatusModal(orcamentoId, clienteNome, valor) {
    currentOrcamentoId = orcamentoId;
    $('#modal-orcamento-info').text(`${clienteNome} - ${valor}`);
    $('#observacao-status').val('');
    $('#modal-status-orcamento').show();
}

function closeModalStatus() {
    $('#modal-status-orcamento').hide();
    currentOrcamentoId = null;
}

function updateOrcamentoStatus(newStatus) {
    if (!currentOrcamentoId) return;
    
    const observacao = $('#observacao-status').val();
    
    // Garantir que carDriveAjax existe
    if (typeof window.carDriveAjax === 'undefined') {
        window.carDriveAjax = {
            ajax_url: '/wp-admin/admin-ajax.php',
            nonce: 'test'
        };
    }
    
    jQuery.ajax({
        url: window.carDriveAjax.ajax_url,
        type: 'POST',
        data: {
            action: 'car_drive_set_orcamento_status',
            nonce: window.carDriveAjax.nonce,
            orcamento_id: currentOrcamentoId,
            status: newStatus,
            observacao: observacao
        },
        success: function(response) {
            console.log('Update Status Response:', response);
            
            if (response.success) {
                closeModalStatus();
                showSuccessMessage(response.data.message);
                
                // Recarregar dados
                setTimeout(function() {
                    if (typeof window.loadOrcamentos === 'function') {
                        window.loadOrcamentos();
                    }
                    if (typeof window.loadOrcamentosStats === 'function') {
                        window.loadOrcamentosStats();
                    }
                }, 1000);
            } else {
                showErrorMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'));
            }
        },
        error: function(xhr, status, error) {
            console.error('Update Status Error:', {xhr, status, error});
            showErrorMessage('Erro de conexão');
        }
    });
}

// Converter orçamento em rota
function convertToRota(orcamentoId) {
    if (!confirm('Deseja converter este orçamento aprovado em uma rota?')) {
        return;
    }
    
    jQuery.ajax({
        url: window.carDriveAjax.ajax_url,
        type: 'POST',
        data: {
            action: 'car_drive_convert_orcamento_to_rota',
            nonce: window.carDriveAjax.nonce,
            orcamento_id: orcamentoId
        },
        success: function(response) {
            if (response.success) {
                showSuccessMessage(response.data.message);
                
                // Oferecer para ir para a rota criada
                if (response.data.rota_id) {
                    setTimeout(function() {
                        if (confirm('Rota criada! Deseja visualizar a nova rota?')) {
                            window.location.href = `/car-drive/rotas/view/${response.data.rota_id}`;
                        }
                    }, 1500);
                }
                
                // Recarregar dados
                setTimeout(function() {
                    if (typeof window.loadOrcamentos === 'function') {
                        window.loadOrcamentos();
                    }
                    if (typeof window.loadOrcamentosStats === 'function') {
                        window.loadOrcamentosStats();
                    }
                }, 1000);
            } else {
                showErrorMessage('Erro: ' + (response.data?.message || 'Erro ao converter orçamento'));
            }
        },
        error: function() {
            showErrorMessage('Erro de conexão ao converter orçamento');
        }
    });
}

// Funções de mensagens
function showSuccessMessage(message) {
    jQuery('.status-message').remove();
    const alertHtml = `
        <div class="status-message alert alert-success" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 0.375rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="font-size: 1.2rem;">✅</span>
            <span>${message}</span>
        </div>
    `;
    jQuery('.page-header').after(alertHtml);
    setTimeout(function() {
        jQuery('.status-message').fadeOut(300, function() {
            jQuery(this).remove();
        });
    }, 5000);
}

function showErrorMessage(message) {
    jQuery('.status-message').remove();
    const alertHtml = `
        <div class="status-message alert alert-danger" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 0.375rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="font-size: 1.2rem;">❌</span>
            <span>${message}</span>
        </div>
    `;
    jQuery('.page-header').after(alertHtml);
    setTimeout(function() {
        jQuery('.status-message').fadeOut(300, function() {
            jQuery(this).remove();
        });
    }, 8000);
}

// Fechar modal clicando no backdrop
jQuery(document).on('click', '.modal-backdrop', function() {
    closeModalStatus();
});
</script>

<style>
/* Modal styles (copiados do Rotas para manter consistência) */
.modal { position: fixed; top:0; left:0; right:0; bottom:0; display:none; z-index: 10000; }
.modal-backdrop { position:absolute; inset:0; background: rgba(0,0,0,0.5); }
.modal-content { position:relative; width: 95%; max-width: 720px; margin: 60px auto; background: #fff; border-radius: 12px; box-shadow: 0 12px 40px rgba(0,0,0,0.2); overflow:hidden; }
.modal-header { display:flex; justify-content:space-between; align-items:center; padding:16px 20px; background: linear-gradient(135deg, #5a67d8, #7f9cf5); color:#fff; }
.modal-header h3 { margin:0; font-weight:600; }
.modal-body { padding: 20px; color:#212529; }
.modal-close { background:none; border:0; color:#fff; font-size:22px; cursor:pointer; }
.link-options { display:grid; grid-template-columns: 1fr; gap:16px; margin-top:12px; }
.link-input-group { display:flex; gap:8px; align-items:center; }
.link-input-group input { flex:1; padding:10px 12px; border:1px solid #dee2e6; border-radius:6px; }
.btn-copy { padding:10px 12px; border-radius:6px; background:#f1f3f5; border:1px solid #dee2e6; cursor:pointer; }
.modal-actions { display:flex; gap:12px; margin-top:16px; }
.modal-actions .btn { flex:1; }
/* Orçamentos Stats Cards */
.orcamentos-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.orcamentos-tabs { display:flex; gap:8px; margin: 0 0 12px 0; }
.orcamentos-tabs .tab { padding:8px 12px; border-radius:20px; background:#eef2ff; color:#3730a3; text-decoration:none; font-weight:600; border:1px solid #c7d2fe; }
.orcamentos-tabs .tab.active { background:#3730a3; color:#fff; }

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.3s ease;
}
.stat-card:hover { transform: translateY(-2px); }

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: inherit;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
}

.stat-pendentes {
    background: linear-gradient(135deg, #ffa726 0%, #ff9800 100%);
    color: white;
}

.stat-aprovados {
    background: linear-gradient(135deg, #66bb6a 0%, #4caf50 100%);
    color: white;
}

.stat-recusados {
    background: linear-gradient(135deg, #ef5350 0%, #f44336 100%);
    color: white;
}

.stat-valor-total {
    background: linear-gradient(135deg, #42a5f5 0%, #1e88e5 100%);
    color: white;
}

.stat-icon { font-size: 2rem; opacity: .9; }
.stat-content h3 { font-size: 2rem; font-weight: bold; margin: 0; }
.stat-content p { margin: 0; opacity: .9; }

/* Cores de fundo padronizadas (iguais às de Rotas) */
.theme-orange { background: linear-gradient(135deg, #ffa726 0%, #ff9800 100%); color:#fff; }
.theme-green  { background: linear-gradient(135deg, #66bb6a 0%, #4caf50 100%); color:#fff; }
.theme-red    { background: linear-gradient(135deg, #ef5350 0%, #f44336 100%); color:#fff; }
.theme-orange .stat-content p,
.theme-green .stat-content p,
.theme-red .stat-content p { color: #fff; opacity: .95; }

/* Cliente e Rota Info */
.cliente-info {
    font-size: 0.9rem;
    line-height: 1.4;
}

.rota-info {
    font-size: 0.9rem;
    line-height: 1.4;
}

.origem {
    color: #28a745;
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.destino {
    color: #dc3545;
    font-weight: 500;
}

.parada {
    color: #d39e00;
    font-weight: 500;
}

.valor-destaque {
    color: #28a745;
    font-weight: bold;
    font-size: 1.1rem;
}

/* Status badges */
.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
    display: inline-block;
    min-width: 80px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pendente {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-aprovado {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-recusado {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.status-concluido {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

/* Modal específico para orçamentos */
.status-options {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin: 1.5rem 0;
}

.btn-lg {
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-lg:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .orcamentos-stats {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 4px;
    }
    
    .status-options {
        gap: 0.75rem;
    }
    
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
    }
}
</style>
