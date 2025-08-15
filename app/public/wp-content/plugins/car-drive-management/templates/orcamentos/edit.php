<?php
// Template de edição de orçamentos
// Será carregado via AJAX quando necessário
?>
<div class="car-drive-orcamento-edit">
    <div class="page-header">
        <h1>Editar Orçamento</h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <div class="content-wrapper">
        <div id="edit-form-container">
            <!-- Formulário será carregado via AJAX -->
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    const orcamentoId = getUrlParameter('id');
    if (orcamentoId) {
        loadOrcamentoForEdit(orcamentoId);
    }
    
    // Definir funções no escopo global
    window.loadOrcamentoForEdit = function(id) {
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
                    renderEditForm(response.data);
                } else {
                    showMessage('Erro ao carregar orçamento: ' + response.data, 'error');
                }
            }
        });
    };
    
    window.renderEditForm = function(orcamento) {
        // Implementar formulário de edição similar ao create.php
        // mas com dados pré-preenchidos
        $('#edit-form-container').html('<p>Formulário de edição será implementado aqui...</p>');
    };
});
</script> 