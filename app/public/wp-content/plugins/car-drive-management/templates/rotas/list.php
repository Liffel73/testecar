<?php
/**
 * Template: Lista de Rotas - Sistema Simples de Controle
 */
?>

<div class="page-content" style="padding:12px;box-sizing:border-box;max-width:100vw;">
    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Rotas</h1>
        <a href="/car-drive/rotas/create" class="btn-new-item">Nova Rota</a>
    </div>

    <!-- Cards de Status (padronizado com tema global) -->
    <div class="rotas-stats">
        <div class="stat-card theme-orange">
            <div class="stat-icon">⏳</div>
            <div class="stat-content">
                <h3 id="count-pendentes">-</h3>
                <p>Pendentes</p>
            </div>
        </div>
        <div class="stat-card theme-green">
            <div class="stat-icon">✅</div>
            <div class="stat-content">
                <h3 id="count-concluidas">-</h3>
                <p>Concluídas</p>
            </div>
        </div>
        <div class="stat-card theme-red">
            <div class="stat-icon">❌</div>
            <div class="stat-content">
                <h3 id="count-canceladas">-</h3>
                <p>Canceladas</p>
            </div>
        </div>
    </div>

    <!-- Filtros Otimizados --> 
    <div class="filters-container">
        <form class="filters-form" method="GET" action="">
            <div class="filters-row">
                <div class="filters-inputs">
                    <div class="filter-group filter-search">
                        <label for="search">Buscar</label>
                        <input type="text" id="search" name="search" placeholder="Buscar rotas..." value="<?php echo esc_attr($_GET['search'] ?? ''); ?>">
                    </div>

                    <div class="filter-group filter-select">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Todos os status</option>
                            <option value="pendente" <?php selected($_GET['status'] ?? '', 'pendente'); ?>>Pendentes</option>
                            <option value="concluida" <?php selected($_GET['status'] ?? '', 'concluida'); ?>>Concluídas</option>
                            <option value="cancelada" <?php selected($_GET['status'] ?? '', 'cancelada'); ?>>Canceladas</option>
                        </select>
                    </div>

                    <div class="filter-group filter-select">
                        <label for="motorista">Motorista</label>
                        <select id="motorista" name="motorista">
                            <option value="">Todos os motoristas</option>
                            <!-- Motoristas serão carregados via AJAX -->
                        </select>
                    </div>

                    <div class="filter-group filter-date">
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data" value="<?php echo esc_attr($_GET['data'] ?? ''); ?>">
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter btn-filter-primary">Buscar</button>
                    <a href="<?php echo strtok($_SERVER['REQUEST_URI'], '?'); ?>" class="btn-filter btn-filter-secondary">Limpar</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabela -->
    <div class="card" style="margin:0;">
        <div class="table-responsive" style="width:100%;max-width:100%;overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Data/Hora</th>
                        <th>Origem → Destino</th>
                        <th>Motorista</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="rotas-tbody">
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">
                            <div style="color: #6c757d;">
                                <div style="font-size: 48px; margin-bottom: 15px;">🗺️</div>
                                <h4>Carregando rotas...</h4>
                                <p>Aguarde enquanto os dados são carregados.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para Link do Motorista -->
<div id="modal-link-motorista" class="modal" style="display: none;">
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
                <button onclick="copyAllModalInfo()" class="btn btn-secondary" style="min-width: 32%;">📋 Copiar Tudo</button>
                <button onclick="openLink('google')" class="btn btn-primary" style="min-width: 32%;">📱 Abrir Google Maps</button>
                <button onclick="openLink('waze')" class="btn btn-secondary" style="min-width: 32%;">🚗 Abrir Waze</button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Carregar dados
    loadRotas();
    loadMotoristasSelect();
    loadRotasStats();
    
    function loadRotas() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_rotas',
                nonce: window.carDriveAjax?.nonce || 'test',
                search: $('#search').val(),
                status: $('#status').val(),
                motorista: $('#motorista').val(),
                data: $('#data').val()
            },
            success: function(response) {
                console.log('Rotas Response:', response);
                if (response.success && response.data) {
                    renderRotas(response.data);
                } else {
                    showEmptyState();
                }
            },
            error: function(xhr, status, error) {
                console.error('Erro ao carregar rotas:', {xhr, status, error});
                showEmptyState();
            }
        });
    }
    
    function loadMotoristasSelect() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_motoristas',
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                if (response.success && response.data) {
                    const motoristaSelect = $('#motorista');
                    response.data.forEach(function(motorista) {
                        motoristaSelect.append(`<option value="${motorista.id}">${motorista.nome}</option>`);
                    });
                }
            }
        });
    }
    
    function loadRotasStats() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_rotas_stats',
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                if (response.success && response.data) {
                    $('#count-pendentes').text(response.data.pendentes || 0);
                    $('#count-concluidas').text(response.data.concluidas || 0);
                    $('#count-canceladas').text(response.data.canceladas || 0);
                }
            }
        });
    }
    
    function renderRotas(rotas) {
        let html = '';
        
        if (rotas.length === 0) {
            showEmptyState();
            return;
        }
        
            rotas.forEach(function(rota) {
            const statusConfig = getStatusConfig(rota.status);
            const dataFormatada = formatDateTime(rota.data_hora);
            const valorFormatado = formatCurrency(rota.valor);
            const motoristaInfo = rota.motorista_nome || 'A definir';
                const paradasHtml = Array.isArray(rota.paradas) && rota.paradas.length
                    ? rota.paradas.map(p => `<div class="parada">🟡 ${p.formatted}</div>`).join('')
                    : '';
            
            html += `
                <tr>
                    <td><strong>#${rota.id}</strong></td>
                    <td>${dataFormatada}</td>
                    <td>
                        <div class="rota-endereco">
                            <div class="origem">📍 ${rota.origem}</div>
                            ${paradasHtml}
                            <div class="destino">🎯 ${rota.destino}</div>
                        </div>
                    </td>
                    <td>${motoristaInfo}</td>
                    <td><strong>${valorFormatado}</strong></td>
                    <td><span class="status status-${rota.status}">${statusConfig.text}</span></td>
                    <td>
                        <div class="action-buttons">
                            ${rota.status === 'pendente' ? `
                                <button onclick="toggleRotaStatus(${rota.id}, 'concluida')" 
                                        class="btn btn-sm btn-success" 
                                        title="Marcar como concluída">✅</button>
                                <button onclick="toggleRotaStatus(${rota.id}, 'cancelada')" 
                                        class="btn btn-sm btn-danger" 
                                        title="Cancelar rota">❌</button>
                            ` : ''}
                            ${rota.status === 'cancelada' ? `
                                <button onclick="toggleRotaStatus(${rota.id}, 'pendente')" 
                                        class="btn btn-sm btn-warning" 
                                        title="Voltar para pendente">⏳</button>
                            ` : ''}
                            ${rota.motorista_id ? `
                                <button onclick="showLinkMotorista(${rota.id}, '${rota.origem}', '${rota.destino}', '${rota.motorista_nome}', '${encodeURIComponent(dataFormatada)}', '${encodeURIComponent(valorFormatado)}', '${encodeURIComponent(JSON.stringify(rota.paradas || []))}')" 
                                        class="btn btn-sm btn-info" 
                                        title="Link para motorista">📱</button>
                            ` : ''}
                            <a href="/car-drive/rotas/edit/${rota.id}" class="btn btn-sm btn-warning" title="Editar">✏️</a>
                        </div>
                    </td>
                </tr>
            `;
        });
        
        $('#rotas-tbody').html(html);
    }
    
    function showEmptyState() {
        $('#rotas-tbody').html(`
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px;">
                    <div style="color: #6c757d;">
                        <div style="font-size: 48px; margin-bottom: 15px;">🗺️</div>
                        <h4>Nenhuma rota encontrada</h4>
                        <p>Comece adicionando sua primeira rota.</p>
                        <a href="/car-drive/rotas/create" class="btn-new-item" style="margin-top: 15px;">
                            Adicionar Primeira Rota
                        </a>
                    </div>
                </td>
            </tr>
        `);
    }
    
    function getStatusConfig(status) {
        const configs = {
            'pendente': { text: 'Pendente', class: 'pendente' },
            'concluida': { text: 'Concluída', class: 'concluida' },
            'cancelada': { text: 'Cancelada', class: 'cancelada' }
        };
        return configs[status] || configs['pendente'];
    }
    
    function formatDateTime(datetime) {
        if (!datetime) return '-';
        const date = new Date(datetime);
        return date.toLocaleString('pt-BR');
    }
    
    function formatCurrency(value) {
        if (!value) return 'R$ 0,00';
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    }
    
    // Disponibilizar funções globalmente
    window.loadRotas = loadRotas;
    window.loadRotasStats = loadRotasStats;
    
    // Auto-submit em mudança de filtros
    $('.filter-select select, .filter-date input').on('change', function() {
        setTimeout(function() {
            loadRotas();
        }, 300);
    });
    
    // Busca com delay 
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadRotas();
        }, 500);
    });
});

// Toggle Status da Rota
function toggleRotaStatus(rotaId, newStatus) {
    const actionText = {
        'pendente': 'retornar para pendente',
        'concluida': 'marcar como concluída',
        'cancelada': 'cancelar'
    }[newStatus] || 'alterar status da';
    
    if (!confirm(`Tem certeza que deseja ${actionText} esta rota?`)) {
        return;
    }
    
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
            action: 'car_drive_toggle_rota_status',
            nonce: window.carDriveAjax.nonce,
            rota_id: rotaId,
            status: newStatus
        },
        success: function(response) {
            console.log('Toggle Rota Response:', response);
            
            if (response.success) {
                showSuccessMessage(response.data.message);
                
                // Recarregar dados
                setTimeout(function() {
                    if (typeof window.loadRotas === 'function') {
                        window.loadRotas();
                    }
                    if (typeof window.loadRotasStats === 'function') {
                        window.loadRotasStats();
                    }
                }, 1000);
            } else {
                showErrorMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'));
            }
        },
        error: function(xhr, status, error) {
            console.error('Toggle Rota Error:', {xhr, status, error});
            showErrorMessage('Erro de conexão');
        }
    });
}

// Modal de Link para Motorista
function showLinkMotorista(rotaId, origem, destino, motoristaNome, dataHoraEncoded, valorEncoded, paradasEncoded) {
    const dataHora = dataHoraEncoded ? decodeURIComponent(dataHoraEncoded) : '';
    const valor = valorEncoded ? decodeURIComponent(valorEncoded) : '';
    let paradas = [];
    try { paradas = paradasEncoded ? JSON.parse(decodeURIComponent(paradasEncoded)) : []; } catch (e) { paradas = []; }
    const parts = [origem].concat((paradas||[]).map(p => p.formatted)).concat([destino]);
    const googleMapsLink = `https://www.google.com/maps/dir/${parts.map(p=>encodeURIComponent(p)).join('/')}`;
    const wazeLink = `https://waze.com/ul?q=${encodeURIComponent(destino)}&navigate=yes`;
    
    // usar jQuery explicitamente para evitar conflitos com noConflict
    const paradasTexto = (paradas && paradas.length) ? (' → ' + paradas.map(p=>p.formatted).join(' → ') + ' → ') : ' ';
    jQuery('#modal-rota-info').text(`${origem}${paradasTexto}${destino}`);
    jQuery('#modal-motorista').text(motoristaNome || '—');
    jQuery('#modal-data-hora').text(dataHora || '—');
    jQuery('#modal-valor').text(valor || '—');
    jQuery('#link-google-maps').val(googleMapsLink);
    jQuery('#link-waze').val(wazeLink);
    
    // Armazenar links globalmente para as funções de abrir
    window.currentGoogleLink = googleMapsLink;
    window.currentWazeLink = wazeLink;
    window.currentRotaInfo = { id: rotaId, origem, destino, motoristaNome, dataHora, valor, paradas, googleMapsLink, wazeLink };
    
    jQuery('#modal-link-motorista').show();
}

function closeModalLink() {
    jQuery('#modal-link-motorista').hide();
}

function copyLink(inputId) {
    const input = document.getElementById(inputId);
    input.select();
    input.setSelectionRange(0, 99999); // Para mobile
    
    try {
        document.execCommand('copy');
        showSuccessMessage('Link copiado para a área de transferência!');
    } catch (err) {
        showErrorMessage('Erro ao copiar link. Tente selecionar manualmente.');
    }
}

function openLink(type) {
    const link = type === 'google' ? window.currentGoogleLink : window.currentWazeLink;
    if (link) {
        window.open(link, '_blank');
    }
}

function copyAllModalInfo() {
    const info = window.currentRotaInfo || {};
    const mensagem = [
        `🛣️ Rota #${info.id ?? ''}`.trim(),
        `🟢 Saída: ${info.origem || ''}`,
        `🔴 Chegada: ${info.destino || ''}`,
        info.dataHora ? `🕒 Data/Hora: ${info.dataHora}` : null,
        info.valor ? `💵 Valor: ${info.valor}` : null,
        '',
        '🗺️ Google Maps:',
        info.googleMapsLink || '',
        '',
        '🚗 Waze:',
        info.wazeLink || ''
    ].filter(Boolean).join('\n');
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(mensagem).then(function() {
            showSuccessMessage('Informações copiadas para enviar no WhatsApp');
        }, function() {
            fallbackCopyModal(mensagem);
        });
    } else {
        fallbackCopyModal(mensagem);
    }
}

function fallbackCopyModal(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    document.body.appendChild(textArea);
    textArea.select();
    try {
        document.execCommand('copy');
        showSuccessMessage('Informações copiadas para enviar');
    } catch (e) {
        prompt('Copie as informações abaixo:', text);
    }
    document.body.removeChild(textArea);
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
    closeModalLink();
});
</script>

<style>
/* Rotas Stats Cards */
.rotas-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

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

.stat-card:hover {
    transform: translateY(-2px);
}

/* Cores padronizadas do tema (iguais às páginas globais) */
.theme-orange { background: linear-gradient(135deg, #ffa726 0%, #ff9800 100%); color:#fff; }
.theme-green  { background: linear-gradient(135deg, #66bb6a 0%, #4caf50 100%); color:#fff; }
.theme-red    { background: linear-gradient(135deg, #ef5350 0%, #f44336 100%); color:#fff; }

.stat-icon {
    font-size: 2.5rem;
    opacity: 0.9;
}

.stat-content h3 {
    font-size: 2rem;
    font-weight: bold;
    margin: 0;
}

.stat-content p {
    margin: 0;
    opacity: 0.9;
}

/* Status badges específicos para rotas */
.status {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    display: inline-block;
    min-width: 80px;
}

.status-pendente {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-concluida {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-cancelada {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Endereços na tabela */
.rota-endereco {
    font-size: 0.9rem;
    line-height: 1.4;
}
.rota-endereco .parada { color: #fb8c00; }

.origem {
    color: #28a745;
    font-weight: 500;
}

.destino {
    color: #dc3545;
    font-weight: 500;
}

/* Botões de ação */
.action-buttons {
    display: flex;
    gap: 4px;
    flex-wrap: wrap;
}

.btn-sm {
    padding: 5px 8px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    text-decoration: none;
    display: inline-block;
    min-width: 28px;
    height: 28px;
    line-height: 18px;
    text-align: center;
    transition: all 0.2s ease;
}

.btn-info { background: #17a2b8; color: white; }
.btn-warning { background: #ffc107; color: #212529; }
.btn-danger { background: #dc3545; color: white; }
.btn-success { background: #28a745; color: white; }

.btn-sm:hover { transform: scale(1.1); }

/* Modal para links */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
}

.modal-content {
    background: white;
    border-radius: 12px;
    padding: 0;
    max-width: 500px;
    width: 90%;
    position: relative;
    z-index: 1001;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: #333;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #666;
}

.modal-body {
    padding: 1.5rem;
    color: #212529;
}

.link-options {
    margin: 1rem 0;
}

.link-group {
    margin-bottom: 1rem;
}

.link-group label {
    display: block;
    font-weight: 500;
    margin-bottom: 0.5rem;
    color: #333;
}

.link-input-group {
    display: flex;
    gap: 0.5rem;
}

.link-input-group input {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid #dfe3e6;
    border-radius: 8px;
    font-size: 0.95rem;
    background: #fff;
}

.btn-copy {
    background: #e9ecef;
    color: #343a40;
    border: 1px solid #dfe3e6;
    padding: 0.5rem;
    border-radius: 8px;
    cursor: pointer;
    min-width: 44px;
}

.btn-copy:hover {
    background: #dde2e6;
}

.modal-actions {
    margin-top: 1.5rem;
    display: flex;
    gap: 0.75rem;
    align-items: stretch;
}

.modal-actions .btn {
    flex: 1;
    height: 44px;
    padding: 0 14px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: transform .15s ease, filter .15s ease;
    min-width: 0; /* permite encolher sem cortar layout */
    white-space: normal; /* permite quebrar linha se necessário */
    text-align: center;
    font-size: 14px;
    box-shadow: none;
}

.modal-actions .btn:focus { outline: none; box-shadow: none; }
.modal-actions .btn:focus-visible { outline: none; box-shadow: none; }

.modal-actions .btn:hover { transform: translateY(-1px); }

.btn-primary { background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: #fff; border: 1px solid #0b5ed7; }
.btn-primary:hover { filter: brightness(1.05); }

.btn-secondary { background: #6c757d; color: #fff; border: 1px solid #6c757d; }
.btn-secondary:hover { background: #5a6268; }

.modal-body p strong { color: #212529; }

/* Responsive */
@media (max-width: 768px) {
    .rotas-stats {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        justify-content: center;
    }
    
    .modal-content {
        width: 95%;
        margin: 1rem;
    }
    
    .modal-actions {
        flex-direction: column;
    }
}
</style>
