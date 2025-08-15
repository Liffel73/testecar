<div class="car-drive-orcamento-view">
    <div class="page-header">
        <h1>Visualizar Orçamento</h1>
        <div class="page-actions">
            <button class="btn btn-primary" onclick="exportPDF()">
                <i class="icon-download"></i> Exportar PDF
            </button>
            <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <div class="content-wrapper">
        <div id="orcamento-details">
            <!-- Detalhes do orçamento serão carregados via AJAX -->
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    const orcamentoId = getUrlParameter('id');
    if (orcamentoId) {
        loadOrcamentoDetails(orcamentoId);
    }
    
    // Definir funções no escopo global
    window.loadOrcamentoDetails = function(id) {
        $.ajax({
            url: carDriveAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'car_drive_action',
                sub_action: 'get_orcamento',
                nonce: carDriveAjax.nonce,
                id: id
            },
            success: function(response) {
                if (response.success) {
                    renderOrcamentoDetails(response.data);
                } else {
                    showMessage('Erro ao carregar orçamento: ' + response.data, 'error');
                }
            }
        });
    };
    
    window.renderOrcamentoDetails = function(orcamento) {
        const details = `
            <div class="orcamento-details">
                <div class="detail-section">
                    <h3>Informações do Cliente</h3>
                    <div class="detail-row">
                        <span class="label">Nome:</span>
                        <span class="value">${orcamento.cliente_nome}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Email:</span>
                        <span class="value">${orcamento.cliente_email || 'Não informado'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Telefone:</span>
                        <span class="value">${orcamento.cliente_telefone || 'Não informado'}</span>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3>Itens do Orçamento</h3>
                    <div class="items-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Descrição</th>
                                    <th>Quantidade</th>
                                    <th>Valor Unitário</th>
                                    <th>Valor Total</th>
                                </tr>
                            </thead>
                            <tbody id="items-tbody">
                                <!-- Itens serão carregados separadamente -->
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3>Resumo Financeiro</h3>
                    <div class="detail-row">
                        <span class="label">Valor Total:</span>
                        <span class="value">R$ ${parseFloat(orcamento.valor_total).toFixed(2)}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Status:</span>
                        <span class="value status-badge status-${orcamento.status}">${orcamento.status}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Data de Criação:</span>
                        <span class="value">${formatDate(orcamento.created_at)}</span>
                    </div>
                </div>
                
                ${orcamento.observacoes ? `
                <div class="detail-section">
                    <h3>Observações</h3>
                    <div class="observacoes">
                        ${orcamento.observacoes}
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        
        $('#orcamento-details').html(details);
        
        // Carregar itens do orçamento
        loadOrcamentoItems(id);
    };
    
    window.loadOrcamentoItems = function(orcamentoId) {
        $.ajax({
            url: carDriveAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'car_drive_action',
                sub_action: 'get_orcamento_items',
                nonce: carDriveAjax.nonce,
                orcamento_id: orcamentoId
            },
            success: function(response) {
                if (response.success) {
                    renderOrcamentoItems(response.data);
                }
            }
        });
    };
    
    window.renderOrcamentoItems = function(items) {
        const tbody = $('#items-tbody');
        tbody.empty();
        
        if (items.length === 0) {
            tbody.html('<tr><td colspan="4" class="text-center">Nenhum item encontrado</td></tr>');
            return;
        }
        
        items.forEach(function(item) {
            const row = `
                <tr>
                    <td>${item.descricao}</td>
                    <td>${item.quantidade}</td>
                    <td>R$ ${parseFloat(item.valor_unitario).toFixed(2)}</td>
                    <td>R$ ${parseFloat(item.valor_total).toFixed(2)}</td>
                </tr>
            `;
            tbody.append(row);
        });
    };
    
    window.exportPDF = function() {
        const orcamentoId = getUrlParameter('id');
        if (orcamentoId) {
            window.open(`<?php echo home_url('/car-drive/orcamentos/pdf'); ?>?id=${orcamentoId}`, '_blank');
        }
    };
    
    window.formatDate = function(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('pt-BR');
    };
});
</script> 