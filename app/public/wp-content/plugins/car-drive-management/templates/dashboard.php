<div class="car-drive-dashboard">
    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <p>Visão geral do sistema Car Drive</p>
    </div>
    
    <!-- Cards de estatísticas -->
    <div class="dashboard-cards">
        <div class="card" id="card-empresas">
            <div class="card-body">
                <div class="card-icon">
                    <i class="icon-building"></i>
                </div>
                <div class="card-content">
                    <h3 id="count-empresas">-</h3>
                    <p>Empresas</p>
                </div>
            </div>
        </div>
        
        <div class="card" id="card-motoristas">
            <div class="card-body">
                <div class="card-icon">
                    <i class="icon-user"></i>
                </div>
                <div class="card-content">
                    <h3 id="count-motoristas">-</h3>
                    <p>Motoristas</p>
                </div>
            </div>
        </div>
        
        <div class="card" id="card-veiculos">
            <div class="card-body">
                <div class="card-icon">
                    <i class="icon-car"></i>
                </div>
                <div class="card-content">
                    <h3 id="count-veiculos">-</h3>
                    <p>Veículos</p>
                </div>
            </div>
        </div>
        
        <div class="card" id="card-rotas">
            <div class="card-body">
                <div class="card-icon">
                    <i class="icon-route"></i>
                </div>
                <div class="card-content">
                    <h3 id="count-rotas">-</h3>
                    <p>Rotas Ativas</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Gráficos e tabelas -->
    <div class="dashboard-content">
        <div class="dashboard-row">
            <div class="dashboard-col-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Receitas dos Últimos 30 Dias</h3>
                    </div>
                    <div class="card-body">
                        <div id="revenue-chart" style="min-height:180px;display:flex;align-items:center;justify-content:center;color:#94a3b8">Carregando...</div>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-col-4">
                <div class="card">
                    <div class="card-header">
                        <h3>Status dos Veículos</h3>
                    </div>
                    <div class="card-body">
                        <div id="vehicles-status-chart" style="min-height:180px;display:flex;align-items:center;justify-content:center;color:#94a3b8">Carregando...</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="dashboard-row">
            <div class="dashboard-col-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Rotas Recentes</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        // Render estático das 5 últimas rotas (somente leitura)
                        global $wpdb;
                        $rotas_table = $wpdb->prefix . 'car_drive_rotas';
                        $motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
                        $paradas_table = $wpdb->prefix . 'car_drive_paradas';
                        $rows = [];
                        if ($wpdb->get_var("SHOW TABLES LIKE '$rotas_table'") === $rotas_table) {
                            $rows = $wpdb->get_results(
                                "SELECT r.id, r.data_hora, r.origem, r.destino, r.motorista_id, r.valor, r.status
                                 FROM $rotas_table r
                                 ORDER BY r.id DESC
                                 LIMIT 5",
                                ARRAY_A
                            );
                        }
                        ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Data/Hora</th>
                                        <th>Origem → Destino</th>
                                        <th>Motorista</th>
                                        <th>Valor</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($rows)):
                                    foreach ($rows as $rota):
                                        $motorista_nome = '';
                                        if (!empty($rota['motorista_id'])) {
                                            $motorista_nome = $wpdb->get_var($wpdb->prepare("SELECT nome FROM $motoristas_table WHERE id = %d", (int)$rota['motorista_id'])) ?: '';
                                        }
                                        $motorista_nome = $motorista_nome ?: 'A definir';
                                        $status = $rota['status'] ?: 'pendente';
                                        $dataFormatada = $rota['data_hora'] ? date_i18n('d/m/Y, H:i:s', strtotime($rota['data_hora'])) : '-';
                                        $valorFormatado = is_null($rota['valor']) ? 'R$ 0,00' : 'R$ ' . number_format((float)$rota['valor'], 2, ',', '.');
                                        // Coletar paradas
                                        $paradas = [];
                                        if ($wpdb->get_var("SHOW TABLES LIKE '$paradas_table'") === $paradas_table) {
                                            $paradas = $wpdb->get_col($wpdb->prepare("SELECT endereco FROM $paradas_table WHERE rota_id = %d ORDER BY ordem ASC", (int)$rota['id'])) ?: [];
                                        }
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo (int)$rota['id']; ?></strong></td>
                                        <td><?php echo esc_html($dataFormatada); ?></td>
                                        <td>
                                            <div class="rota-endereco">
                                                <div class="origem">📍 <?php echo esc_html($rota['origem']); ?></div>
                                                <?php foreach ($paradas as $p): ?>
                                                    <div class="parada">🟡 <?php echo esc_html($p); ?></div>
                                                <?php endforeach; ?>
                                                <div class="destino">🎯 <?php echo esc_html($rota['destino']); ?></div>
                                            </div>
                                        </td>
                                        <td><?php echo esc_html($motorista_nome); ?></td>
                                        <td><strong><?php echo esc_html($valorFormatado); ?></strong></td>
                                        <td><span class="status status-<?php echo esc_attr($status); ?>"><?php echo esc_html(ucfirst($status === 'concluida' ? 'Concluída' : ($status === 'cancelada' ? 'Cancelada' : 'Pendente'))); ?></span></td>
                                    </tr>
                                    <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Nenhuma rota encontrada</td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-col-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Manutenções Pendentes</h3>
                    </div>
                    <div class="card-body">
                        <div class="maintenance-list" id="maintenance-list">
                            <div class="text-center text-muted">Carregando...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
/* Remover recuos no dashboard e ocupar largura total, com respiro nas bordas */
.car-drive-dashboard{padding:12px 12px 0;max-width:100vw;overflow-x:hidden;box-sizing:border-box}
main.car-drive-main{padding-left:0!important;padding-right:0!important;box-sizing:border-box;max-width:100vw;overflow-x:hidden}

.dashboard-cards{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:12px;width:100%}
.dashboard-cards .card{background:#fff;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,.08);border:1px solid #e9ecef}
.dashboard-cards .card-body{display:flex;align-items:center;gap:10px;padding:16px}
.dashboard-cards .card-icon{width:44px;height:44px;border-radius:10px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#007cba}
.dashboard-cards .card-content h3{margin:0;font-size:22px;font-weight:800;color:#334155}
.dashboard-cards .card-content p{margin:0;color:#64748b;font-weight:600}
.dashboard-content .card{background:#fff;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,.08);border:1px solid #e9ecef;overflow:visible;margin:0}
.card-header{padding:14px 16px;border-bottom:1px solid #e9ecef}
.card-body{padding:16px}
.dashboard-row{display:grid;grid-template-columns:2fr 1fr;gap:12px;margin-bottom:12px;width:100%}
.dashboard-row:nth-of-type(2){grid-template-columns:1fr 1fr}
.text-center{text-align:center}
.text-muted{color:#6b7280}

@media (max-width:1024px){
  .dashboard-cards{grid-template-columns:repeat(2,1fr)}
  .dashboard-row,.dashboard-row:nth-of-type(2){grid-template-columns:1fr}
}
@media (max-width:768px){
  .dashboard-cards{grid-template-columns:1fr;gap:8px}
  .dashboard-row{grid-template-columns:1fr;gap:8px}
  .table-responsive{display:block;width:100%;max-width:100%;margin:0;padding:0 0 8px;position:relative;overflow-x:auto;overflow-y:hidden}
  .table{min-width:640px}
  .dashboard-content .card .card-body{padding-bottom:28px}
}

/* Correções específicas para o col-6 (evitar corte do final da tabela) */
.dashboard-col-6 .card{overflow:visible!important}
.dashboard-col-6 .card-body{padding-bottom:28px}
.dashboard-col-6 .table-responsive{position:relative;overflow-x:auto;overflow-y:hidden;padding-bottom:12px}
</style>
