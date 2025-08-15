// CORREÇÃO MÍNIMA - Apenas resolver problema de rotas
// NÃO INTERFERE COM CSS

jQuery(document).ready(function($) {
    console.log('🔧 Correção mínima de rotas carregada');
    
    // Interceptar APENAS o submit do formulário de rotas
    $('#rota-form').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = {};
        
        // Coletar dados
        form.find('input, select, textarea').each(function() {
            var name = $(this).attr('name');
            if (name) {
                formData[name] = $(this).val() || '';
            }
        });
        
        // Validação rápida
        if (!formData.origem || !formData.destino || !formData.data_hora || !formData.valor) {
            alert('Por favor, preencha todos os campos obrigatórios.');
            return;
        }
        
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.text();
        
        submitBtn.prop('disabled', true).text('Salvando...');
        
        // Usar handler fixo
        $.ajax({
            url: '/wp-admin/admin-ajax.php',
            type: 'POST', 
            data: {
                action: 'car_drive_save_rota_fixed',
                nonce: 'test',
                ...formData
            },
            success: function(response) {
                if (response.success) {
                    // Remover alert, redirecionar diretamente
                    window.location.href = '/car-drive/rotas';
                } else {
                    alert('❌ Erro: ' + (response.data || 'Erro desconhecido'));
                }
            },
            error: function() {
                alert('❌ Erro de conexão');
            },
            complete: function() {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
});
