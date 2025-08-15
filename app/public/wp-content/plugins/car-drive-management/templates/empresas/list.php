<?php
/**
 * Template: Lista de Empresas - VERSÃO SIMPLES
 * Apenas adiciona botões ativar/desativar
 */
?>

<div class="page-content">
    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Empresas</h1>
        <a href="/car-drive/empresas/create" class="btn-new-item">
            Nova Empresa
        </a>
    </div>

    <!-- Filtros Inline Otimizados -->
    <div class="filters-container">
        <form class="filters-form" method="GET" action="">
            <div class="filters-row">
                <div class="filters-inputs">
                    <div class="filter-group filter-search">
                        <label for="search">Buscar</label>
                        <input type="text" id="search" name="search" placeholder="Buscar empresas..." value="<?php echo esc_attr($_GET['search'] ?? ''); ?>">
                    </div>

                    <div class="filter-group filter-select">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Todos os status</option>
                            <option value="ativo" <?php selected($_GET['status'] ?? '', 'ativo'); ?>>Ativo</option>
                            <option value="inativo" <?php selected($_GET['status'] ?? '', 'inativo'); ?>>Inativo</option>
                        </select>
                    </div>

                    <div class="filter-group filter-select">
                        <label for="per_page">Por página</label>
                        <select id="per_page" name="per_page">
                            <option value="10" <?php selected($_GET['per_page'] ?? '10', '10'); ?>>10 por página</option>
                            <option value="25" <?php selected($_GET['per_page'] ?? '10', '25'); ?>>25 por página</option>
                            <option value="50" <?php selected($_GET['per_page'] ?? '10', '50'); ?>>50 por página</option>
                        </select>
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
                                <div style="font-size: 48px; margin-bottom: 15px;">📋</div>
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
    // Carregar empresas via AJAX
    loadEmpresas();
    
    function loadEmpresas() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_empresas',
                nonce: window.carDriveAjax?.nonce || 'test',
                search: $('#search').val(),
                status: $('#status').val()
            },
            success: function(response) {
                if (response.success && response.data) {
                    renderEmpresas(response.data);
                } else {
                    showEmptyState();
                }
            },
            error: function() {
                showEmptyState();
            }
        });
    }
    
    function renderEmpresas(empresas) {
        let html = '';
        
        if (empresas.length === 0) {
            showEmptyState();
            return;
        }
        
        empresas.forEach(function(empresa) {
            // CORREÇÃO: Usar o campo 'ativo' com conversão consistente
            const ativo = parseInt(empresa.ativo) === 1;
            const statusText = ativo ? 'Ativo' : 'Inativo';
            const statusClass = ativo ? 'ativo' : 'inativo';
            
            // Debug para verificar os dados
            console.log(`Empresa ${empresa.id}: ativo=${empresa.ativo} (tipo: ${typeof empresa.ativo}), parseInt=${parseInt(empresa.ativo)}, resultado=${ativo}`);
            
            html += `
                <tr>
                    <td>${empresa.id}</td>
                    <td>${empresa.razao_social}</td>
                    <td>${empresa.nome_fantasia || '-'}</td>
                    <td>${empresa.cnpj || '-'}</td>
                    <td>${empresa.telefone || '-'}</td>
                    <td>${empresa.cidade || '-'}</td>
                    <td><span class="status status-${statusClass}">${statusText}</span></td>
                    <td>
                        <button onclick="toggleStatus(${empresa.id}, ${ativo ? 0 : 1})" 
                                class="btn btn-sm ${ativo ? 'btn-warning' : 'btn-success'}" 
                                title="${ativo ? 'Desativar' : 'Ativar'}"
                                data-empresa-id="${empresa.id}"
                                data-new-status="${ativo ? 0 : 1}">
                            ${ativo ? 'Desativar' : 'Ativar'}
                        </button>
                        <a href="/car-drive/empresas/view/${empresa.id}" class="btn btn-sm btn-info" title="Visualizar">👁️</a>
                        <a href="/car-drive/empresas/edit/${empresa.id}" class="btn btn-sm btn-warning" title="Editar">✏️</a>
                        <button onclick="deleteEmpresa(${empresa.id})" class="btn btn-sm btn-danger" title="Excluir">🗑️</button>
                    </td>
                </tr>
            `;
        });
        
        $('#empresas-tbody').html(html);
    }
    
    function showEmptyState() {
        $('#empresas-tbody').html(`
            <tr>
                <td colspan="8" style="text-align: center; padding: 40px;">
                    <div style="color: #6c757d;">
                        <div style="font-size: 48px; margin-bottom: 15px;">📋</div>
                        <h4>Nenhuma empresa encontrada</h4>
                        <p>Comece adicionando sua primeira empresa.</p>
                        <a href="/car-drive/empresas/create" class="btn-new-item" style="margin-top: 15px;">
                            Adicionar Primeira Empresa
                        </a>
                    </div>
                </td>
            </tr>
        `);
    }
    
    // Auto-submit em mudança de filtros
    $('.filter-select select').on('change', function() {
        setTimeout(function() {
            loadEmpresas();
        }, 300);
    });
    
    // Busca com delay
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadEmpresas();
        }, 500);
    });
    
    // Disponibilizar função globalmente
    window.loadEmpresas = loadEmpresas;
});

function toggleStatus(empresaId, newStatus) {
    const action = newStatus ? 'ativar' : 'desativar';
    const actionText = newStatus ? 'ativada' : 'desativada';
    
    if (!confirm(`Tem certeza que deseja ${action} esta empresa?`)) {
        return;
    }
    
    // Encontrar o botão e mostrar loading
    const button = jQuery(`button[onclick*="toggleStatus(${empresaId}, ${newStatus})"]`);
    const originalText = button.text();
    button.prop('disabled', true).text('Processando...');
    
    // Garantir que carDriveAjax existe
    if (typeof window.carDriveAjax === 'undefined') {
        window.carDriveAjax = {
            ajax_url: '/wp-admin/admin-ajax.php',
            nonce: 'test' // Fallback
        };
    }
    
    jQuery.ajax({
        url: window.carDriveAjax.ajax_url,
        type: 'POST',
        data: {
            action: 'car_drive_toggle_empresa_status',
            nonce: window.carDriveAjax.nonce,
            empresa_id: empresaId,
            status: newStatus
        },
        success: function(response) {
            console.log('Toggle Response:', response); // Debug
            
            if (response.success) {
                // Mostrar mensagem de sucesso
                showSuccessMessage(response.data.message);
                
                // Recarregar lista para atualizar o status
                setTimeout(function() {
                    if (typeof window.loadEmpresas === 'function') {
                        window.loadEmpresas();
                    } else {
                        location.reload(); // Fallback
                    }
                }, 1000);
            } else {
                showErrorMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'));
                button.prop('disabled', false).text(originalText);
            }
        },
        error: function(xhr, status, error) {
            console.error('Toggle Error:', {xhr, status, error}); // Debug
            
            let errorMessage = 'Erro de conexão';
            if (xhr.status === 403) {
                errorMessage = 'Acesso negado. Verifique suas permissões.';
            } else if (xhr.status === 500) {
                errorMessage = 'Erro interno do servidor';
            } else if (xhr.status === 404) {
                errorMessage = 'Função não encontrada';
            }
            
            showErrorMessage(errorMessage);
            button.prop('disabled', false).text(originalText);
        }
    });
}

// Funções para mostrar mensagens
function showSuccessMessage(message) {
    // Remover mensagens anteriores
    jQuery('.status-message').remove();
    
    const alertHtml = `
        <div class="status-message alert alert-success" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 0.375rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="font-size: 1.2rem;">✅</span>
            <span>${message}</span>
        </div>
    `;
    
    jQuery('.page-header').after(alertHtml);
    
    // Auto remover após 5 segundos
    setTimeout(function() {
        jQuery('.status-message').fadeOut(300, function() {
            jQuery(this).remove();
        });
    }, 5000);
}

function showErrorMessage(message) {
    // Remover mensagens anteriores
    jQuery('.status-message').remove();
    
    const alertHtml = `
        <div class="status-message alert alert-danger" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 0.375rem; display: flex; align-items: center; gap: 0.5rem;">
            <span style="font-size: 1.2rem;">❌</span>
            <span>${message}</span>
        </div>
    `;
    
    jQuery('.page-header').after(alertHtml);
    
    // Auto remover após 8 segundos
    setTimeout(function() {
        jQuery('.status-message').fadeOut(300, function() {
            jQuery(this).remove();
        });
    }, 8000);
}

function deleteEmpresa(id) {
    if (confirm('Tem certeza que deseja excluir esta empresa?')) {
        alert('Funcionalidade de exclusão será implementada em breve.');
    }
}
</script>

<style>
.btn-sm {
    padding: 5px 8px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    margin: 0 2px;
    text-decoration: none;
    display: inline-block;
    min-width: 28px;
    height: 28px;
    line-height: 18px;
    text-align: center;
}

.btn-info { background: var(--info-color); color: white; }
.btn-warning { background: var(--warning-color); color: #212529; }
.btn-danger { background: var(--danger-color); color: white; }
.btn-success { background: var(--success-color); color: white; }

.btn-sm:hover { transform: scale(1.1); }

.status {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    display: inline-block;
    min-width: 60px;
}

.status-ativo {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-inativo {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>
