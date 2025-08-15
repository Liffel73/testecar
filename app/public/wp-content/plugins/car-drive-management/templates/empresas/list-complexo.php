<?php
/**
 * Template: Lista de Empresas - VERSÃO CORRIGIDA
 * Inclui funcionalidade completa de ativar/desativar empresas
 */
?>

<div class="page-content">
    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Empresas</h1>
        <div class="page-actions">
            <button onclick="checkSystemStatus()" class="btn-diagnostic">
                🔍 Verificar Sistema
            </button>
            <button onclick="createSampleData()" class="btn-sample">
                ➕ Criar Dados Exemplo
            </button>
            <a href="/car-drive/empresas/create" class="btn-new-item">
                Nova Empresa
            </a>
        </div>
    </div>

    <!-- Diagnóstico do Sistema -->
    <div id="system-diagnostic" class="alert" style="display: none;"></div>

    <!-- Filtros -->
    <div class="filters-container">
        <form class="filters-form">
            <div class="filters-row">
                <div class="filters-inputs">
                    <div class="filter-group filter-search">
                        <label for="search">Buscar</label>
                        <input type="text" id="search" name="search" placeholder="Buscar empresas...">
                    </div>

                    <div class="filter-group filter-select">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Todos os status</option>
                            <option value="ativo">✅ Ativo</option>
                            <option value="inativo">❌ Inativo</option>
                        </select>
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="button" onclick="loadEmpresas()" class="btn-filter btn-filter-primary">🔍 Buscar</button>
                    <button type="button" onclick="clearFilters()" class="btn-filter btn-filter-secondary">🔄 Limpar</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabela -->
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Razão Social</th>
                        <th>Nome Fantasia</th>
                        <th>CNPJ</th>
                        <th>Telefone</th>
                        <th>Cidade</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="empresas-tbody">
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px;">
                            <div style="color: #6c757d;">
                                <div style="font-size: 48px; margin-bottom: 15px;">⏳</div>
                                <h4>Carregando empresas...</h4>
                                <p>Aguarde enquanto os dados são carregados.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    console.log('🚀 Iniciando lista de empresas corrigida...');
    loadEmpresas();
});

function loadEmpresas() {
    console.log('📡 Carregando empresas via AJAX...');
    
    jQuery('#empresas-tbody').html(`
        <tr>
            <td colspan="8" style="text-align: center; padding: 40px;">
                <div style="color: #6c757d;">
                    <div class="spinner" style="font-size: 24px; margin-bottom: 15px;">⏳</div>
                    <h4>Carregando empresas...</h4>
                </div>
            </td>
        </tr>
    `);
    
    jQuery.ajax({
        url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
            action: 'car_drive_get_empresas',
            nonce: window.carDriveAjax?.nonce || 'test',
            search: jQuery('#search').val(),
            status: jQuery('#status').val()
        },
        success: function(response) {
            console.log('✅ Resposta recebida:', response);
            
            if (response.success && response.data) {
                if (Array.isArray(response.data) && response.data.length > 0) {
                    renderEmpresas(response.data);
                } else {
                    showEmptyState();
                }
            } else {
                showErrorState(response.data?.message || 'Dados não encontrados');
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Erro na requisição AJAX:', {xhr, status, error});
            showErrorState('Erro ao carregar dados: ' + error);
        }
    });
}

function renderEmpresas(empresas) {
    let html = '';
    
    empresas.forEach(function(empresa) {
        const isActive = parseInt(empresa.ativo) === 1;
        const statusClass = isActive ? 'ativo' : 'inativo';
        const statusText = isActive ? 'Ativo' : 'Inativo';
        const statusIcon = isActive ? '✅' : '❌';
        const toggleText = isActive ? 'Desativar' : 'Ativar';
        const toggleIcon = isActive ? '🔴' : '🟢';
        
        html += `
            <tr data-empresa-id="${empresa.id}">
                <td>${empresa.id}</td>
                <td>${empresa.razao_social || '-'}</td>
                <td>${empresa.nome_fantasia || '-'}</td>
                <td>${empresa.cnpj || '-'}</td>
                <td>${empresa.telefone || '-'}</td>
                <td>${empresa.cidade || '-'}</td>
                <td>
                    <span class="status status-${statusClass}">
                        ${statusIcon} ${statusText}
                    </span>
                </td>
                <td class="actions-cell">
                    <button onclick="toggleEmpresaStatus(${empresa.id}, ${isActive ? 0 : 1})" 
                            class="btn btn-sm ${isActive ? 'btn-warning' : 'btn-success'}" 
                            title="${toggleText}">
                        ${toggleIcon}
                    </button>
                    <a href="/car-drive/empresas/view/${empresa.id}" 
                       class="btn btn-sm btn-info" title="Visualizar">👁️</a>
                    <a href="/car-drive/empresas/edit/${empresa.id}" 
                       class="btn btn-sm btn-primary" title="Editar">✏️</a>
                </td>
            </tr>
        `;
    });
    
    jQuery('#empresas-tbody').html(html);
}

function showEmptyState() {
    jQuery('#empresas-tbody').html(`
        <tr>
            <td colspan="8" style="text-align: center; padding: 40px;">
                <div style="color: #6c757d;">
                    <div style="font-size: 48px; margin-bottom: 15px;">📋</div>
                    <h4>Nenhuma empresa encontrada</h4>
                    <p>Comece criando dados de exemplo.</p>
                    <button onclick="createSampleData()" class="btn-sample" style="margin-top: 15px;">
                        ➕ Criar Dados Exemplo
                    </button>
                </div>
            </td>
        </tr>
    `);
}

function showErrorState(message) {
    jQuery('#empresas-tbody').html(`
        <tr>
            <td colspan="8" style="text-align: center; padding: 40px;">
                <div style="color: #dc3545;">
                    <div style="font-size: 48px; margin-bottom: 15px;">⚠️</div>
                    <h4>Erro ao carregar empresas</h4>
                    <p>${message}</p>
                    <button onclick="loadEmpresas()" class="btn-filter btn-filter-primary" style="margin-top: 15px;">
                        🔄 Tentar Novamente
                    </button>
                </div>
            </td>
        </tr>
    `);
}

function toggleEmpresaStatus(empresaId, newStatus) {
    console.log(`🔄 Alterando status da empresa ${empresaId} para ${newStatus}`);
    
    const statusText = newStatus ? 'ativar' : 'desativar';
    
    if (!confirm(`Tem certeza que deseja ${statusText} esta empresa?`)) {
        return;
    }
    
    jQuery.ajax({
        url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
            action: 'car_drive_toggle_empresa_status',
            nonce: window.carDriveAjax?.nonce || 'test',
            empresa_id: empresaId,
            status: newStatus
        },
        success: function(response) {
            if (response.success) {
                showNotification(response.data.message, 'success');
                loadEmpresas(); // Recarregar lista
            } else {
                showNotification(response.data?.message || 'Erro ao alterar status', 'error');
            }
        },
        error: function(xhr, status, error) {
            showNotification('Erro na conexão: ' + error, 'error');
        }
    });
}

function checkSystemStatus() {
    showNotification('Verificando sistema...', 'info');
    
    jQuery.ajax({
        url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
            action: 'car_drive_check_empresas_status',
            nonce: window.carDriveAjax?.nonce || 'test'
        },
        success: function(response) {
            if (response.success) {
                const data = response.data;
                let message = `
                    <strong>Status do Sistema:</strong><br>
                    📊 Tabela existe: ${data.table_exists ? '✅ Sim' : '❌ Não'}<br>
                    📈 Total de empresas: ${data.total_empresas}<br>
                    🟢 Ativas: ${data.ativas}<br>
                    🔴 Inativas: ${data.inativas}
                `;
                
                jQuery('#system-diagnostic').html(`
                    <div class="alert alert-info">
                        <h4>🔍 Diagnóstico do Sistema</h4>
                        ${message}
                    </div>
                `).show();
                
                showNotification('Diagnóstico concluído!', 'success');
            } else {
                showNotification('Erro no diagnóstico', 'error');
            }
        },
        error: function() {
            showNotification('Erro na conexão', 'error');
        }
    });
}

function createSampleData() {
    if (!confirm('Deseja criar dados de exemplo?')) return;
    
    showNotification('Criando dados de exemplo...', 'info');
    
    jQuery.ajax({
        url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
            action: 'car_drive_create_sample_empresas',
            nonce: window.carDriveAjax?.nonce || 'test'
        },
        success: function(response) {
            if (response.success) {
                showNotification(response.data.message, 'success');
                setTimeout(loadEmpresas, 1500);
            } else {
                showNotification('Erro ao criar dados', 'error');
            }
        },
        error: function() {
            showNotification('Erro na conexão', 'error');
        }
    });
}

function clearFilters() {
    jQuery('#search').val('');
    jQuery('#status').val('');
    loadEmpresas();
}

function showNotification(message, type = 'info') {
    jQuery('.car-drive-notification').remove();
    
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger', 
        'warning': 'alert-warning',
        'info': 'alert-info'
    }[type] || 'alert-info';
    
    const notification = jQuery(`
        <div class="car-drive-notification alert ${alertClass}" style="
            position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        ">
            ${message}
            <button type="button" class="close" onclick="jQuery(this).parent().remove();" 
                    style="float: right; background: none; border: none; font-size: 18px; margin-left: 10px; cursor: pointer;">&times;</button>
        </div>
    `);
    
    jQuery('body').append(notification);
    
    setTimeout(function() {
        notification.fadeOut(function() { notification.remove(); });
    }, 5000);
}
</script>

<style>
.btn-sm {
    padding: 5px 8px; border: none; border-radius: 4px; cursor: pointer;
    font-size: 12px; margin: 0 2px; text-decoration: none; display: inline-block;
    min-width: 28px; height: 28px; line-height: 18px; text-align: center;
    transition: all 0.2s ease;
}

.btn-info { background: #17a2b8; color: white; }
.btn-primary { background: #007bff; color: white; }
.btn-warning { background: #ffc107; color: #212529; }
.btn-success { background: #28a745; color: white; }
.btn-danger { background: #dc3545; color: white; }
.btn-sm:hover { transform: scale(1.1); opacity: 0.9; }

.status {
    padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;
    text-align: center; display: inline-block; min-width: 80px;
}

.status-ativo {
    background: #d4edda; color: #155724; border: 1px solid #c3e6cb;
}

.status-inativo {
    background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;
}

.page-actions {
    display: flex; gap: 10px; align-items: center;
}

.btn-diagnostic, .btn-sample {
    border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;
    font-size: 14px; transition: all 0.2s ease; color: white;
}

.btn-diagnostic { background: #6f42c1; }
.btn-sample { background: #fd7e14; }
.btn-diagnostic:hover, .btn-sample:hover { opacity: 0.9; transform: translateY(-1px); }

.alert {
    padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px;
}

.alert-info { color: #0c5460; background-color: #d1ecf1; border-color: #bee5eb; }
.alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
.alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }

.spinner { animation: spin 2s linear infinite; }
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>
