
/**
 * ROTAS EMERGENCY FIX - Correção emergencial para rotas
 */
(function($) {
    "use strict";
    
    // Garantir que carDriveAjax existe
    if (typeof window.carDriveAjax === "undefined") {
        window.carDriveAjax = {
            ajax_url: "/wp-admin/admin-ajax.php",
            nonce: "test"
        };
        console.log("✅ carDriveAjax configurado");
    }
    
    // Correção para formulário de rotas
    $(document).on("submit", "#rota-form", function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = {};
        
        // Coletar dados do formulário
        form.find("input, select, textarea").each(function() {
            var field = $(this);
            var name = field.attr("name");
            if (name) {
                formData[name] = field.val() || "";
            }
        });
        
        // Validação básica
        if (!formData.origem || !formData.destino || !formData.data_hora || !formData.valor) {
            alert("Por favor, preencha todos os campos obrigatórios.");
            return;
        }
        
        // Submeter via AJAX
        var submitBtn = form.find("button[type=submit]");
        var originalText = submitBtn.text();
        
        submitBtn.prop("disabled", true).text("Salvando...");
        
        $.ajax({
        url: window.carDriveAjax.ajax_url,
        type: "POST",
        data: {
        action: "car_drive_save_rota",
        nonce: window.carDriveAjax.nonce,
        ...formData
        },
            success: function(response) {
                console.log("Resposta do save_rota:", response);
                
                if (response.success) {
                    alert("✅ " + (response.data.message || "Rota salva com sucesso!"));
                    if (response.data.redirect) {
                        window.location.href = response.data.redirect;
                    } else {
                        window.location.reload();
                    }
                } else {
                    alert("❌ Erro: " + (response.data?.message || response.data || "Erro desconhecido"));
                }
            },
            error: function(xhr, status, error) {
                console.error("Erro AJAX:", {xhr, status, error});
                alert("❌ Erro de conexão. Tente novamente.");
            },
            complete: function() {
                submitBtn.prop("disabled", false).text(originalText);
            }
        });
    });
    
    // Carregar motoristas para select
    function loadMotoristasSelect() {
        var select = $("#motorista_id");
        if (!select.length) return;
        
        $.ajax({
            url: window.carDriveAjax.ajax_url,
            type: "POST",
            data: {
                action: "car_drive_get_motoristas",
                nonce: window.carDriveAjax.nonce
            },
            success: function(response) {
                if (response.success && response.data) {
                    select.empty();
                    select.append("<option value=\"\">🕐 Escolher motorista depois</option>");
                    
                    response.data.forEach(function(motorista) {
                        select.append(`<option value="${motorista.id}">${motorista.nome}</option>`);
                    });
                    
                    console.log("✅ Motoristas carregados:", response.data.length);
                }
            },
            error: function() {
                console.log("⚠️ Erro ao carregar motoristas");
            }
        });
    }
    
    // Inicializar quando DOM estiver pronto
    $(document).ready(function() {
        loadMotoristasSelect();
        console.log("🗺️ Rotas Emergency Fix carregado!");
    });
    
})(jQuery);
