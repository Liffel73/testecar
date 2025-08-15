<?php
/**
 * Template: Lista de Empresas - Responsivo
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
                nonce: window.carDriveAjax?.nonce || 'test'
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
            const status = empresa.ativo ? 'ativo' : 'inativo';
            const statusText = empresa.ativo ? 'Ativo' : 'Inativo';
            
            html += `
                <tr>
                    <td>${empresa.id}</td>
                    <td>${empresa.nome}</td>
                    <td>${empresa.nome_fantasia || '-'}</td>
                    <td>${empresa.cnpj || '-'}</td>
                    <td>${empresa.telefone || '-'}</td>
                    <td>${empresa.cidade || '-'}</td>
                    <td><span class="status status-${status}">${statusText}</span></td>
                    <td>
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
            $('.filters-form').submit();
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
});

function deleteEmpresa(id) {
    if (confirm('Tem certeza que deseja excluir esta empresa?')) {
        // Implementar delete via AJAX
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

.btn-sm:hover { transform: scale(1.1); }
</style>
