<?php
/**
 * Template: Lista de Passageiros - CORRIGIDO baseado em Empresas/Motoristas/Veículos
 */
?>

<div class="page-content">
    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Passageiros</h1>
        <div class="header-actions">
            <a href="/car-drive/passageiros/create" class="btn-new-item">
                Novo Passageiro
            </a>
        </div>
    </div>

    <!-- Filtros Inline Otimizados --> 
    <div class="filters-container">
        <form class="filters-form" method="GET" action="">
            <div class="filters-row">
                <div class="filters-inputs">
                    <div class="filter-group filter-search">
                        <label for="search">Buscar</label>
                        <input type="text" id="search" name="search" placeholder="Buscar passageiros..." value="<?php echo esc_attr($_GET['search'] ?? ''); ?>">
                    </div>

                    <div class="filter-group filter-select">
                        <label for="empresa">Empresa</label>
                        <select id="empresa" name="empresa">
                            <option value="">Todas as empresas</option>
                            <!-- Empresas serão carregadas via AJAX -->
                        </select>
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
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Cidade</th>
                        <th>Empresa</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="passageiros-tbody">
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px;">
                            <div style="color: #6c757d;">
                                <div style="font-size: 48px; margin-bottom: 15px;">👥</div>
                                <h4>Carregando passageiros...</h4>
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
    // Carregar passageiros e empresas
    loadPassageiros();
    loadEmpresasSelect();
    
    function loadPassageiros() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_passageiros',
                nonce: window.carDriveAjax?.nonce || 'test',
                search: $('#search').val(),
                empresa: $('#empresa').val(),
                status: $('#status').val()
            },
            success: function(response) {
                console.log('Passageiros Response:', response);
                if (response.success && response.data) {
                    renderPassageiros(response.data);
                } else {
                    showEmptyState();
                }
            },
            error: function(xhr, status, error) {
                console.error('Erro ao carregar passageiros:', {xhr, status, error});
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
    
    function renderPassageiros(passageiros) {
        let html = '';
        
        if (passageiros.length === 0) {
            showEmptyState();
            return;
        }
        
        passageiros.forEach(function(passageiro) {
            // Usar o campo 'ativo' com conversão consistente
            const ativo = parseInt(passageiro.ativo) === 1;
            const statusText = ativo ? 'Ativo' : 'Inativo';
            const statusClass = ativo ? 'ativo' : 'inativo';
            
            html += `
                <tr>
                    <td>${passageiro.id}</td>
                    <td>${passageiro.nome}</td>
                    <td>${passageiro.cpf || '-'}</td>
                    <td>${passageiro.telefone || '-'}</td>
                    <td>${passageiro.email || '-'}</td>
                    <td>${passageiro.cidade || '-'}</td>
                    <td>${passageiro.empresa_nome || '-'}</td>
                    <td><span class="status status-${statusClass}">${statusText}</span></td>
                    <td>
                        <button onclick="togglePassageiroStatus(${passageiro.id}, ${ativo ? 0 : 1})" 
                                class="btn btn-sm ${ativo ? 'btn-warning' : 'btn-success'}" 
                                title="${ativo ? 'Desativar' : 'Ativar'}"
                                data-passageiro-id="${passageiro.id}"
                                data-new-status="${ativo ? 0 : 1}">
                            ${ativo ? 'Desativar' : 'Ativar'}
                        </button>
                        <a href="/car-drive/passageiros/view/${passageiro.id}" class="btn btn-sm btn-info" title="Visualizar">👁️</a>
                        <a href="/car-drive/passageiros/edit/${passageiro.id}" class="btn btn-sm btn-warning" title="Editar">✏️</a>
                        <button onclick="deletePassageiro(${passageiro.id})" class="btn btn-sm btn-danger" title="Excluir">🗑️</button>
                    </td>
                </tr>
            `;
        });
        
        $('#passageiros-tbody').html(html);
    }
    
    function showEmptyState() {
        $('#passageiros-tbody').html(`
            <tr>
                <td colspan="9" style="text-align: center; padding: 40px;">
                    <div style="color: #6c757d;">
                        <div style="font-size: 48px; margin-bottom: 15px;">👥</div>
                        <h4>Nenhum passageiro encontrado</h4>
                        <p>Comece adicionando seu primeiro passageiro.</p>
                        <div style="margin-top: 15px;">
                            <a href="/car-drive/passageiros/create" class="btn-new-item" style="margin-right: 10px;">
                                Adicionar Primeiro Passageiro
                            </a>
                            
                        </div>
                    </div>
                </td>
            </tr>
        `);
    }
    
    // Disponibilizar função globalmente
    window.loadPassageiros = loadPassageiros;
    
    // Auto-submit em mudança de filtros
    $('.filter-select select').on('change', function() {
        setTimeout(function() {
            loadPassageiros();
        }, 300);
    });
    
    // Busca com delay 
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadPassageiros();
        }, 500);
    });
});

function togglePassageiroStatus(passageiroId, newStatus) {
    const action = newStatus ? 'ativar' : 'desativar';
    const actionText = newStatus ? 'ativado' : 'desativado';
    
    if (!confirm(`Tem certeza que deseja ${action} este passageiro?`)) {
        return;
    }
    
    // Encontrar o botão e mostrar loading
    const button = jQuery(`button[onclick*="togglePassageiroStatus(${passageiroId}, ${newStatus})"]`);
    const originalText = button.text();
    button.prop('disabled', true).text('Processando...');
    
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
            action: 'car_drive_toggle_passageiro_status',
            nonce: window.carDriveAjax.nonce,
            passageiro_id: passageiroId,
            status: newStatus
        },
        success: function(response) {
            console.log('Toggle Passageiro Response:', response);
            
            if (response.success) {
                showSuccessMessage(response.data.message);
                
                // Recarregar lista para atualizar o status
                setTimeout(function() {
                    if (typeof window.loadPassageiros === 'function') {
                        window.loadPassageiros();
                    } else {
                        location.reload();
                    }
                }, 1000);
            } else {
                showErrorMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'));
                button.prop('disabled', false).text(originalText);
            }
        },
        error: function(xhr, status, error) {
            console.error('Toggle Passageiro Error:', {xhr, status, error});
            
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

// Funções para mostrar mensagens (reaproveitadas dos módulos anteriores)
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

function deletePassageiro(id) {
    if (confirm('Tem certeza que deseja excluir este passageiro?')) {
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
    transition: all 0.2s ease;
}

.btn-info { background: var(--info-color, #17a2b8); color: white; }
.btn-warning { background: var(--warning-color, #ffc107); color: #212529; }
.btn-danger { background: var(--danger-color, #dc3545); color: white; }
.btn-success { background: var(--success-color, #28a745); color: white; }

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

/* Header actions */
.header-actions { display: flex; gap: 1rem; align-items: center; }
</style>
