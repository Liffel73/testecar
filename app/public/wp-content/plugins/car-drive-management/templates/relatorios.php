<div class="car-drive-relatorios">
    <div class="page-header">
        <h1>Relatórios</h1>
        <p>Gere relatórios personalizados do sistema</p>
    </div>
    
    <div class="reports-grid">
        <!-- 1 - Relatório de Empresas -->
        <div class="card report-card mod-empresas">
            <div class="card-header"><h3>🏢 Relatório de Empresas</h3></div>
            <div class="card-body">
                <p>Listagem de empresas, contatos, status e métricas.</p>
                <form class="report-form" data-report="empresas">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="">Todos</option>
                                <option value="ativo">Ativas</option>
                                <option value="inativo">Inativas</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Empresa:</label>
                            <select name="empresa_id" class="form-control">
                                <option value="">Todas as empresas</option>
                            </select>
                        </div>
                    </div>
                    <div class="date-row">
                        <div class="form-group">
                            <label>Data Início:</label>
                            <input type="date" name="data_inicio" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Data Fim:</label>
                            <input type="date" name="data_fim" class="form-control">
                        </div>
                    </div>
                    <div class="form-actions triple">
                        <button type="button" class="btn btn-secondary" onclick="previewReport('empresas')">Ver Relatório</button>
                        <button type="submit" class="btn btn-primary">Gerar PDF</button>
                        <button type="button" class="btn btn-success" onclick="exportReport('empresas','excel')">Gerar Excel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2 - Relatório de Motoristas -->
        <div class="card report-card mod-motoristas">
            <div class="card-header">
                <h3>📊 Relatório de Motoristas</h3>
            </div>
            <div class="card-body">
                <p>Relatório completo dos motoristas com informações de CNH, rotas realizadas e performance.</p>
                
                <form class="report-form" data-report="motoristas">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="">Todos</option>
                                <option value="1">Ativos</option>
                                <option value="0">Inativos</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Motorista:</label>
                            <select name="motorista_id" class="form-control">
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>
                    <div class="date-row">
                        <div class="form-group">
                            <label>Data Início:</label>
                            <input type="date" name="data_inicio" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Data Fim:</label>
                            <input type="date" name="data_fim" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-actions triple">
                        <button type="button" class="btn btn-secondary" onclick="previewReport('motoristas')">Ver Relatório</button>
                        <button type="submit" class="btn btn-primary">Gerar PDF</button>
                        <button type="button" class="btn btn-success" onclick="exportReport('motoristas', 'excel')">Gerar Excel</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 3 - Relatório de Veículos -->
        <div class="card report-card mod-veiculos">
            <div class="card-header">
                <h3>🚗 Relatório de Veículos</h3>
            </div>
            <div class="card-body">
                <p>Relatório da frota com informações de manutenção, consumo e disponibilidade.</p>
                
                <form class="report-form" data-report="veiculos">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="">Todos</option>
                                <option value="ativo">Ativos</option>
                                <option value="manutencao">Manutenção</option>
                                <option value="inativo">Inativos</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Veículo:</label>
                            <select name="veiculo_id" class="form-control">
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>
                    <div class="date-row">
                        <div class="form-group">
                            <label>Data Início:</label>
                            <input type="date" name="data_inicio" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Data Fim:</label>
                            <input type="date" name="data_fim" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-actions triple">
                        <button type="button" class="btn btn-secondary" onclick="previewReport('veiculos')">Ver Relatório</button>
                        <button type="submit" class="btn btn-primary">Gerar PDF</button>
                        <button type="button" class="btn btn-success" onclick="exportReport('veiculos', 'excel')">Gerar Excel</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 5 - Relatório de Rotas -->
        <div class="card report-card mod-passageiros">
            <div class="card-header">
                <h3>🗺️ Relatório de Rotas</h3>
            </div>
            <div class="card-body">
                <p>Relatório de rotas realizadas com análise de tempo, distância e custos.</p>
                
                <form class="report-form" data-report="rotas">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="">Todos</option>
                                <option value="agendada">Agendadas</option>
                                <option value="em_andamento">Em Andamento</option>
                                <option value="concluida">Concluídas</option>
                                <option value="cancelada">Canceladas</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Filtrar por:</label>
                            <select name="filtro_id" class="form-control" data-mixed-selector>
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Data Início:</label>
                            <input type="date" name="data_inicio" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label>Data Fim:</label>
                            <input type="date" name="data_fim" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-actions triple">
                        <button type="button" class="btn btn-secondary" onclick="previewReport('rotas')">Ver Relatório</button>
                        <button type="submit" class="btn btn-primary">Gerar PDF</button>
                        <button type="button" class="btn btn-success" onclick="exportReport('rotas', 'excel')">Gerar Excel</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 4 - Relatório de Passageiros -->
        <div class="card report-card mod-rotas">
            <div class="card-header"><h3>👥 Relatório de Passageiros</h3></div>
            <div class="card-body">
                <p>Listagem de passageiros, empresas, cidades e status.</p>
                <form class="report-form" data-report="passageiros">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="">Todos</option>
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Passageiro:</label>
                            <select name="passageiro_id" class="form-control"><option value="">Todos</option></select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Data Início:</label>
                            <input type="date" name="data_inicio" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Data Fim:</label>
                            <input type="date" name="data_fim" class="form-control">
                        </div>
                    </div>
                    <div class="form-actions triple">
                        <button type="button" class="btn btn-secondary" onclick="previewReport('passageiros')">Ver Relatório</button>
                        <button type="submit" class="btn btn-primary">Gerar PDF</button>
                        <button type="button" class="btn btn-success" onclick="exportReport('passageiros','excel')">Gerar Excel</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 6 - Relatório de Orçamentos -->
        <div class="card report-card mod-orcamentos">
            <div class="card-header"><h3>💰 Relatório de Orçamentos</h3></div>
            <div class="card-body">
                <p>Orçamentos por período, empresa, motorista e status.</p>
                <form class="report-form" data-report="orcamentos">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="">Todos</option>
                                <option value="pendente">Pendentes</option>
                                <option value="concluido">Concluídos</option>
                                <option value="cancelado">Cancelados</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Filtrar por:</label>
                            <select name="filtro_id" class="form-control" data-mixed-selector><option value="">Todos</option></select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Data Início:</label>
                            <input type="date" name="data_inicio" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Data Fim:</label>
                            <input type="date" name="data_fim" class="form-control">
                        </div>
                    </div>
                    <div class="form-actions triple">
                        <button type="button" class="btn btn-secondary" onclick="previewReport('orcamentos')">Ver Relatório</button>
                        <button type="submit" class="btn btn-primary">Gerar PDF</button>
                        <button type="button" class="btn btn-success" onclick="exportReport('orcamentos','excel')">Gerar Excel</button>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>

<style>
.reports-grid { display:grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; align-items: stretch; width: 100%; max-width: 100%; }
.report-card { display:flex; flex-direction:column; min-height: 300px; }
.report-card .card-body { flex: 1; display:flex; flex-direction:column; padding: 1.25rem; }

.report-card {
    height: fit-content;
}

.report-card .card-header { background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); color: #111; border-bottom: 1px solid #e9ecef; padding: 1rem 1.25rem; }
.report-card .card-header h3 { color: #111 !important; margin: 0; font-weight: 700; }

.report-form { margin-top: 1rem; }
.report-form .form-row { display:flex; gap:1rem; flex-wrap: wrap; }
.report-form .form-group { flex:1 1 180px; min-width: 160px; }
.report-form .date-row { display:flex; gap:1rem; }
.report-form .date-row .form-group { flex:1; }

/* Melhorar contraste de textos dentro dos cards */
.report-card .card-body { color: #111 !important; }
.report-card .card-body p { color: #111 !important; opacity: 1; }
.report-form label { color: #111 !important; font-weight: 600; }
.report-form .form-control { color: #212529; background: #fff; }
.report-form .form-control::placeholder { color: #6c757d; opacity: 1; }

.form-actions { margin-top: auto; padding-top: 0.75rem; border-top: 1px solid #e9ecef; display:flex; gap:.5rem; justify-content:flex-end; }
.form-actions.triple { justify-content: space-between; }
.form-actions.triple .btn { flex: 1 1 0; min-width: 0; }

/* Botões simples e uniformes nesta página */
.car-drive-relatorios .btn {
  font-size: 0.82rem;
  height: 42px;
  min-height: 42px;
  padding: 0 0.75rem;
  letter-spacing: normal;
  text-transform: none;
  box-shadow: none;
  border: 1px solid #d9dee3;
  background-color: #f8f9fa;
  color: #111;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  line-height: 1;
  box-sizing: border-box;
}
.car-drive-relatorios .btn i { margin-right: 6px; }
.car-drive-relatorios .btn::before { display: none; }
.car-drive-relatorios .btn-primary,
.car-drive-relatorios .btn-success,
.car-drive-relatorios .btn-secondary {
  background-image: none !important;
  background-color: #f8f9fa !important;
  color: #111 !important;
  border-color: #d9dee3 !important;
  box-shadow: none !important;
}
.car-drive-relatorios .btn:focus,
.car-drive-relatorios .btn:active,
.car-drive-relatorios .btn.focus,
.car-drive-relatorios .btn-primary:focus,
.car-drive-relatorios .btn-primary.focus,
.car-drive-relatorios .btn-success:focus,
.car-drive-relatorios .btn-success.focus,
.car-drive-relatorios .btn-secondary:focus,
.car-drive-relatorios .btn-secondary.focus,
.car-drive-relatorios .btn:focus-visible,
.car-drive-relatorios .report-card .form-actions .btn:focus,
.car-drive-relatorios .report-card .form-actions .btn-primary:focus {
  outline: none !important;
  box-shadow: none !important;
  -webkit-box-shadow: none !important;
}
.car-drive-relatorios .btn:hover,
.car-drive-relatorios .btn-primary:hover,
.car-drive-relatorios .btn-success:hover,
.car-drive-relatorios .btn-secondary:hover {
  background-color: #eef1f4 !important;
  color: #111 !important;
  box-shadow: none !important;
}

/* Forçar remoção de halo azul específico de navegadores baseados em Bootstrap/WP */
.car-drive-relatorios .btn-primary:not(:disabled):not(.disabled).active,
.car-drive-relatorios .btn-primary:not(:disabled):not(.disabled):active,
.car-drive-relatorios .show > .btn-primary.dropdown-toggle {
  box-shadow: none !important;
}

/* Mata qualquer box-shadow herdado do Bootstrap */
.car-drive-relatorios .btn,
.car-drive-relatorios .btn:focus,
.car-drive-relatorios .btn:active,
.car-drive-relatorios .btn:hover,
.car-drive-relatorios .btn:focus-visible,
.car-drive-relatorios .btn-primary,
.car-drive-relatorios .btn-primary:focus,
.car-drive-relatorios .btn-primary:active,
.car-drive-relatorios .btn-primary:hover {
  box-shadow: none !important;
  outline: none !important;
}

/* Responsividade da grid e dos botões */
@media (max-width: 1360px) { .reports-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 1024px) { .reports-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 768px) { 
  .reports-grid { grid-template-columns: 1fr; }
  .form-actions.triple { flex-wrap: nowrap; }
  .form-actions.triple .btn { flex: 1 1 0; max-width: none; }
}

.checkbox-group {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.checkbox-group label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: normal;
    cursor: pointer;
}

.icon-download::before { content: '📥'; }
.icon-excel::before { content: '📊'; }

@media (max-width: 1024px) { .reports-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 768px) { 
  .reports-grid { grid-template-columns: 1fr; }
  .form-actions { flex-direction: column; }
  .form-actions .btn { width:100%; }
}

/* Cores temáticas discretas para cada módulo */
.mod-empresas .card-header { background: linear-gradient(135deg, #e8f5e9, #dcedc8); }
.mod-motoristas .card-header { background: linear-gradient(135deg, #e3f2fd, #bbdefb); }
.mod-veiculos .card-header { background: linear-gradient(135deg, #fff8e1, #ffecb3); }
.mod-passageiros .card-header { background: linear-gradient(135deg, #f3e5f5, #e1bee7); }
.mod-rotas .card-header { background: linear-gradient(135deg, #e0f7fa, #b2ebf2); }
.mod-orcamentos .card-header { background: linear-gradient(135deg, #ffebee, #ffcdd2); }

/* Evitar flicker ao passar o mouse sobre inputs/cards nesta página */
.car-drive-relatorios .card,
.car-drive-relatorios .form-control,
.car-drive-relatorios .btn {
  will-change: auto;
  backface-visibility: hidden;
}
.car-drive-relatorios .card:hover { transform: none !important; box-shadow: var(--box-shadow) !important; }
.car-drive-relatorios .form-control:focus { transform: none !important; }
.car-drive-relatorios .btn:hover { transform: none; }
.car-drive-relatorios .card, 
.car-drive-relatorios .form-control { transition: box-shadow 160ms ease, border-color 160ms ease, background-color 160ms ease; }
</style>

<script>
jQuery(document).ready(function($) {
    
    // Load select options
    loadSelectOptions();
    
    // Handle period change
    $('select[name="periodo"]').on('change', function() {
        var isCustom = $(this).val() === 'personalizado';
        $(this).closest('form').find('.periodo-personalizado').toggle(isCustom);
    });
    
    // Handle form submissions
    $('.report-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var reportType = form.data('report');
        var formData = window.CarDrive.forms.serializeObject(form);
        
        generateReport(reportType, formData, 'pdf');
    });
    
    function loadSelectOptions() {
        function normalizeList(payload) {
            if (!payload) return [];
            if (Array.isArray(payload)) return payload;
            if (Array.isArray(payload.data)) return payload.data;
            return [];
        }

        // Empresas
        window.CarDrive.ajax.request('get_empresas', { per_page: 100 }, {
            success: function(data) {
                var list = normalizeList(data);
                var html = '<option value="">Todas as empresas</option>';
                list.forEach(function(empresa) {
                    html += '<option value="' + empresa.id + '">' + (empresa.nome_fantasia || empresa.nome || empresa.razao_social || ('Empresa #' + empresa.id)) + '</option>';
                });
                $('select[name="empresa_id"]').each(function(){ $(this).html(html); });
            },
            error: function(err, resp) {
                console.error('[Relatórios] Falha ao carregar get_empresas', err, resp);
            }
        });

        // Motoristas: tentar endpoint dedicado, com fallback
        window.CarDrive.ajax.request('get_motoristas_select', {}, {
            success: function(data) {
                var list = normalizeList(data);
                var html = '<option value="">Todos</option>';
                list.forEach(function(motorista) {
                    html += '<option value="' + motorista.id + '">' + (motorista.nome || ('Motorista #' + motorista.id)) + '</option>';
                });
                $('select[name="motorista_id"]').each(function(){ $(this).html(html); });
            },
            error: function(err, resp) {
                console.warn('[Relatórios] get_motoristas_select falhou, tentando get_motoristas', err, resp);
                window.CarDrive.ajax.request('get_motoristas', { per_page: 100 }, {
                    success: function(data2) {
                        var list2 = normalizeList(data2);
                        var html2 = '<option value="">Todos</option>';
                        list2.forEach(function(motorista) {
                            html2 += '<option value="' + motorista.id + '">' + (motorista.nome || ('Motorista #' + motorista.id)) + '</option>';
                        });
                        $('select[name="motorista_id"]').each(function(){ $(this).html(html2); });
                    },
                    error: function(err2, resp2) {
                        console.error('[Relatórios] Falha ao carregar get_motoristas', err2, resp2);
                    }
                });
            }
        });

        // Veículos
        window.CarDrive.ajax.request('get_veiculos', { per_page: 100 }, {
            success: function(data) {
                var list = normalizeList(data);
                var html = '<option value="">Todos</option>';
                list.forEach(function(veiculo) {
                    var label = (veiculo.placa || '') + (veiculo.placa ? ' - ' : '') + [(veiculo.marca || ''), (veiculo.modelo || '')].join(' ').trim();
                    if (!label) label = 'Veículo #' + veiculo.id;
                    html += '<option value="' + veiculo.id + '">' + label + '</option>';
                });
                $('select[name="veiculo_id"]').each(function(){ $(this).html(html); });
            },
            error: function(err, resp) {
                console.error('[Relatórios] Falha ao carregar get_veiculos', err, resp);
            }
        });

        // Passageiros (com fallback para listagem completa)
        window.CarDrive.ajax.request('get_passageiros_select', {}, {
            success: function(data) {
                var list = normalizeList(data);
                var html = '<option value="">Todos</option>';
                list.forEach(function(p) {
                    html += '<option value="' + p.id + '">' + (p.nome || ('Passageiro #' + p.id)) + '</option>';
                });
                $('select[name="passageiro_id"]').each(function(){ $(this).html(html); });
            },
            error: function(err, resp) {
                console.warn('[Relatórios] get_passageiros_select falhou, tentando get_passageiros', err, resp);
                window.CarDrive.ajax.request('get_passageiros', { per_page: 100 }, {
                    success: function(data2) {
                        var list2 = normalizeList(data2);
                        var html2 = '<option value="">Todos</option>';
                        list2.forEach(function(p) {
                            html2 += '<option value="' + p.id + '">' + (p.nome || ('Passageiro #' + p.id)) + '</option>';
                        });
                        $('select[name="passageiro_id"]').each(function(){ $(this).html(html2); });
                    },
                    error: function(err2, resp2) {
                        console.error('[Relatórios] Falha ao carregar get_passageiros', err2, resp2);
                    }
                });
            }
        });

        // Mixed selector (empresas + motoristas)
        function buildMixedSelector() {
            var $mixed = $('select[data-mixed-selector]');
            if (!$mixed.length) return;
            var empresas = [];
            var motoristas = [];

            var done = { e: false, m: false };
            function maybeRender() {
                if (!done.e || !done.m) return;
                var html = '<option value="">Todos</option>';
                if (empresas.length) {
                    html += '<optgroup label="Empresas">';
                    empresas.forEach(function(empresa){
                        html += '<option value="e:' + empresa.id + '">' + (empresa.nome_fantasia || empresa.razao_social || ('Empresa #' + empresa.id)) + '</option>';
                    });
                    html += '</optgroup>';
                }
                if (motoristas.length) {
                    html += '<optgroup label="Motoristas">';
                    motoristas.forEach(function(m){
                        html += '<option value="m:' + m.id + '">' + (m.nome || ('Motorista #' + m.id)) + '</option>';
                    });
                    html += '</optgroup>';
                }
                $mixed.each(function(){ $(this).html(html); });
            }

            window.CarDrive.ajax.request('get_empresas', { per_page: 100 }, {
                success: function(d) { empresas = normalizeList(d); done.e = true; maybeRender(); },
                error: function(err, resp) { console.error('[Relatórios] Falha mixed get_empresas', err, resp); done.e = true; maybeRender(); }
            });
            window.CarDrive.ajax.request('get_motoristas', { per_page: 100 }, {
                success: function(d) { motoristas = normalizeList(d); done.m = true; maybeRender(); },
                error: function(err, resp) { console.error('[Relatórios] Falha mixed get_motoristas', err, resp); done.m = true; maybeRender(); }
            });
        }
        buildMixedSelector();
    }
    
    function generateReport(type, data, format) {
        var btn = $('form[data-report="' + type + '"] button[type="submit"]');
        var originalText = btn.html();
        
        btn.prop('disabled', true).html('<i class="icon-loading"></i> Gerando...');
        
        window.CarDrive.ajax.request('generate_report', {
            type: type,
            format: format,
            filters: data
        }, {
            success: function(response) {
                if (response.download_url) {
                    // Create temporary link to download
                    var link = document.createElement('a');
                    link.href = response.download_url;
                    link.download = response.filename || 'relatorio.pdf';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    window.CarDrive.utils.showSuccess('Relatório gerado com sucesso!');
                } else {
                    window.CarDrive.utils.showError('Erro ao gerar relatório');
                }
            },
            error: function(error) {
                window.CarDrive.utils.showError('Erro ao gerar relatório: ' + error);
            },
            complete: function() {
                btn.prop('disabled', false).html(originalText);
            }
        });
    }
    
});

function exportReport(type, format) {
    var form = jQuery('form[data-report="' + type + '"]');
    var formData = window.CarDrive.forms.serializeObject(form);
    var btn = form.find('.btn-success');
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="icon-loading"></i> Exportando...');
    var requestFormat = format;
    window.CarDrive.ajax.request('generate_report', {
        type: type,
        format: requestFormat,
        filters: formData
    }, {
        success: function(response) {
            if (format === 'pdf' && response.html && !response.download_url) {
                var filename = 'relatorio_' + type + '_' + (new Date()).toISOString().replace(/[:.]/g, '-').slice(0,19) + '.pdf';
                generatePdfFromHtml(response.html, filename).then(function(){
                    window.CarDrive.utils.showSuccess('PDF gerado com sucesso!');
                }).catch(function(e){
                    console.error('Falha ao gerar PDF no navegador', e);
                    window.CarDrive.utils.showError('Falha ao gerar PDF no navegador.');
                });
            } else if (response.download_url) {
                var link = document.createElement('a');
                link.href = response.download_url;
                link.download = response.filename || (format === 'excel' ? 'relatorio.csv' : 'relatorio.pdf');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.CarDrive.utils.showSuccess('Relatório exportado com sucesso!');
            } else if (response.html) {
                // Fallback para HTML download
                var blob = new Blob([response.html], { type: 'text/html' });
                var url = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url; a.download = 'relatorio.html';
                document.body.appendChild(a); a.click(); document.body.removeChild(a);
            } else {
                window.CarDrive.utils.showError('Erro ao exportar relatório');
            }
        },
        error: function(error) {
            window.CarDrive.utils.showError('Erro ao exportar relatório: ' + error);
        },
        complete: function() { btn.prop('disabled', false).html(originalText); }
    });
}

function previewReport(type) {
    var form = jQuery('form[data-report="' + type + '"]');
    var formData = window.CarDrive.forms.serializeObject(form);
    window.CarDrive.ajax.request('generate_report', {
        type: type,
        format: 'html',
        filters: formData
    }, {
        success: function(response) {
            if (response.preview_url) {
                window.open(response.preview_url, '_blank');
            } else if (response.html) {
                var blob = new Blob([response.html], { type: 'text/html' });
                var url = URL.createObjectURL(blob);
                window.open(url, '_blank');
            } else {
                window.CarDrive.utils.showError('Pré-visualização indisponível.');
            }
        },
        error: function(error) {
            window.CarDrive.utils.showError('Erro ao gerar visualização: ' + error);
        }
    });
}

function ensureHtml2PdfLoaded() {
    return new Promise(function(resolve, reject){
        if (window.html2pdf) return resolve();
        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js';
        script.onload = function(){ resolve(); };
        script.onerror = function(){ reject(new Error('Falha ao carregar html2pdf.js')); };
        document.head.appendChild(script);
    });
}

function extractBodyHtml(html) {
    try {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        return doc.body ? doc.body.innerHTML : html;
    } catch (e) { return html; }
}

function generatePdfFromHtml(html, filename) {
    return ensureHtml2PdfLoaded().then(function(){
        return new Promise(function(resolve, reject){
            var container = document.createElement('div');
            container.style.position = 'fixed';
            container.style.left = '-99999px';
            container.style.top = '0';
            container.style.width = '800px';
            container.innerHTML = extractBodyHtml(html);
            document.body.appendChild(container);
            var opt = {
                margin:       10,
                filename:     filename,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            window.html2pdf().set(opt).from(container).save().then(function(){
                document.body.removeChild(container);
                resolve();
            }).catch(function(err){
                document.body.removeChild(container);
                reject(err);
            });
        });
    });
}
</script>
