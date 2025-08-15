<?php
/**
 * Template: Lista de Empresas - VERSÃO EMERGENCIAL
 * Máxima simplicidade para evitar páginas em branco
 */
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresas - Car Drive</title>
    <style>
    body { margin: 0; padding: 20px; background: white; font-family: Arial, sans-serif; }
    .container { max-width: 1200px; margin: 0 auto; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .page-title { font-size: 24px; margin: 0; }
    .btn-new-item { background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; }
    .filters-container { background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
    .filters-row { display: flex; gap: 15px; align-items: end; }
    .filter-group { display: flex; flex-direction: column; }
    .filter-group label { font-weight: bold; margin-bottom: 5px; }
    .filter-group input, .filter-group select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    .btn-filter { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; color: white; }
    .btn-filter-primary { background: #007cba; }
    .btn-filter-secondary { background: #6c757d; }
    .card { background: white; border: 1px solid #dee2e6; border-radius: 4px; }
    .table-responsive { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; }
    .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6; }
    .table th { background: #f8f9fa; font-weight: bold; }
    .btn-sm { padding: 5px 10px; margin: 2px; border: none; border-radius: 3px; cursor: pointer; font-size: 12px; }
    .btn-success { background: #28a745; color: white; }
    .btn-warning { background: #ffc107; color: black; }
    .btn-info { background: #17a2b8; color: white; }
    .btn-danger { background: #dc3545; color: white; }
    .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
    .status-ativo { background: #d4edda; color: #155724; }
    .status-inativo { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Empresas</h1>
        <a href="/car-drive/empresas/create" class="btn-new-item">Nova Empresa</a>
    </div>

    <!-- Filtros -->
    <div class="filters-container">
        <div class="filters-row">
            <div class="filter-group">
                <label for="search">Buscar</label>
                <input type="text" id="search" name="search" placeholder="Buscar empresas...">
            </div>

            <div class="filter-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Todos os status</option>
                    <option value="ativo">Ativo</option>
                    <option value="inativo">Inativo</option>
                </select>
            </div>

            <div class="filter-group">
                <button type="button" onclick="loadEmpresas()" class="btn-filter btn-filter-primary">Buscar</button>
                <button type="button" onclick="clearFilters()" class="btn-filter btn-filter-secondary">Limpar</button>
            </div>
        </div>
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

<!-- jQuery do WordPress -->
<script src="/wp-includes/js/jquery/jquery.min.js"></script>

<script>
console.log('🚨 Template emergencial carregado');

// Aguardar jQuery carregar
function waitForJQuery(callback) {
    if (typeof jQuery !== 'undefined') {
        callback(jQuery);
    } else {
        setTimeout(function() { waitForJQuery(callback); }, 100);
    }
}

waitForJQuery(function($) {
    console.log('✅ jQuery disponível, iniciando...');
    
    // Carregar empresas imediatamente
    loadEmpresas();
    
    // Fazer função global
    window.loadEmpresas = loadEmpresas;
    window.toggleStatus = toggleStatus;
    window.deleteEmpresa = deleteEmpresa;
    window.clearFilters = clearFilters;
});

function loadEmpresas() {
    console.log('📡 Carregando empresas (versão emergencial)...');
    
    jQuery('#empresas-tbody').html(`
        <tr>
            <td colspan="8" style="text-align: center; padding: 40px;">
                <div style="color: #6c757d;">
                    <div style="font-size: 24px; margin-bottom: 15px;">⏳</div>
                    <h4>Carregando empresas...</h4>
                </div>
            </td>
        </tr>
    `);
    
    jQuery.ajax({
        url: '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
            action: 'car_drive_get_empresas',
            nonce: 'test',
            search: jQuery('#search').val(),
            status: jQuery('#status').val()
        },
        success: function(response) {
            console.log('✅ Empresas carregadas:', response);
            
            if (response.success && response.data && response.data.length > 0) {
                renderEmpresas(response.data);
            } else {
                showEmptyState();
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Erro ao carregar empresas:', error);
            showErrorState('Erro: ' + error);
        }
    });
}

function renderEmpresas(empresas) {
    let html = '';
    
    empresas.forEach(function(empresa) {
        const ativo = empresa.ativo == 1;
        const statusText = ativo ? 'Ativo' : 'Inativo';
        const statusClass = ativo ? 'ativo' : 'inativo';
        
        html += `
            <tr>
                <td>${empresa.id}</td>
                <td>${empresa.razao_social || '-'}</td>
                <td>${empresa.nome_fantasia || '-'}</td>
                <td>${empresa.cnpj || '-'}</td>
                <td>${empresa.telefone || '-'}</td>
                <td>${empresa.cidade || '-'}</td>
                <td><span class="status status-${statusClass}">${statusText}</span></td>
                <td>
                    <button onclick="toggleStatus(${empresa.id}, ${ativo ? 0 : 1})" 
                            class="btn-sm ${ativo ? 'btn-warning' : 'btn-success'}" 
                            title="${ativo ? 'Desativar' : 'Ativar'}">
                        ${ativo ? 'Desativar' : 'Ativar'}
                    </button>
                    <a href="/car-drive/empresas/view/${empresa.id}" class="btn-sm btn-info" title="Ver">👁️</a>
                    <a href="/car-drive/empresas/edit/${empresa.id}" class="btn-sm btn-info" title="Editar">✏️</a>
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
                    <p>Clique em "Nova Empresa" para adicionar.</p>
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
                    <button onclick="loadEmpresas()" class="btn-filter btn-filter-primary">Tentar Novamente</button>
                </div>
            </td>
        </tr>
    `);
}

function toggleStatus(empresaId, newStatus) {
    const action = newStatus ? 'ativar' : 'desativar';
    
    if (!confirm(`Tem certeza que deseja ${action} esta empresa?`)) {
        return;
    }
    
    jQuery.ajax({
        url: '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
            action: 'car_drive_toggle_empresa_status',
            nonce: 'test',
            empresa_id: empresaId,
            status: newStatus
        },
        success: function(response) {
            if (response.success) {
                alert(response.data.message);
                loadEmpresas();
            } else {
                alert('Erro: ' + (response.data?.message || 'Erro desconhecido'));
            }
        },
        error: function() {
            alert('Erro de conexão');
        }
    });
}

function deleteEmpresa(id) {
    alert('Funcionalidade de exclusão será implementada em breve.');
}

function clearFilters() {
    jQuery('#search').val('');
    jQuery('#status').val('');
    loadEmpresas();
}

// Auto-submit nos filtros
jQuery(document).ready(function($) {
    $('#search').on('input', function() {
        clearTimeout(window.searchTimeout);
        window.searchTimeout = setTimeout(loadEmpresas, 500);
    });
    
    $('#status').on('change', function() {
        setTimeout(loadEmpresas, 300);
    });
});
</script>

</body>
</html>
