/**
 * ROTAS EMERGENCY FIX FINAL - JavaScript corrigido para rotas
 * Versão compatível com a estrutura real da tabela
 */
(function($) {
    "use strict";
    
    console.log('🗺️ Rotas Emergency Fix FINAL carregando...');
    
    // Garantir que carDriveAjax existe
    if (typeof window.carDriveAjax === "undefined") {
        window.carDriveAjax = {
            ajax_url: "/wp-admin/admin-ajax.php",
            nonce: "test"
        };
        console.log("✅ carDriveAjax configurado");
    }
    
    // Configuração global de AJAX
    $.ajaxSetup({
        timeout: 30000,
        beforeSend: function() {
            console.log("🔄 Enviando requisição AJAX...");
        },
        error: function(xhr, status, error) {
            console.error("❌ Erro AJAX Global:", {status, error, response: xhr.responseText});
        }
    });
    
    // Handler do formulário de rotas
    $(document).on("submit", "#rota-form", function(e) {
        e.preventDefault();
        console.log("📝 Submetendo formulário de rota...");
        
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
        
        console.log("📊 Dados coletados:", formData);
        
        // Validação básica
        var errors = validateFormData(formData);
        if (errors.length > 0) {
            showErrorMessage("Erros encontrados: " + errors.join(", "));
            return;
        }
        
        // Preparar dados para envio
        var submitData = {
            action: "car_drive_save_rota",
            nonce: window.carDriveAjax.nonce
        };
        
        // Copiar todos os dados do formulário
        Object.keys(formData).forEach(function(key) {
            submitData[key] = formData[key];
        });
        
        // Submit via AJAX
        var submitBtn = form.find("button[type=submit]");
        var originalText = submitBtn.text();
        
        submitBtn.prop("disabled", true).text("Salvando...");
        
        $.ajax({
            url: window.carDriveAjax.ajax_url,
            type: "POST",
            data: submitData,
            success: function(response) {
                console.log("✅ Resposta do servidor:", response);
                
                if (response.success) {
                    showSuccessMessage(response.data.message || "Rota salva com sucesso!");
                    
                    // Redirecionar após delay
                    setTimeout(function() {
                        if (response.data.redirect) {
                            console.log("🔄 Redirecionando para:", response.data.redirect);
                            window.location.href = response.data.redirect;
                        } else {
                            console.log("🔄 Recarregando página...");
                            window.location.reload();
                        }
                    }, 1500);
                } else {
                    var errorMsg = "Erro desconhecido";
                    
                    if (response.data && typeof response.data === 'string') {
                        errorMsg = response.data;
                    } else if (response.data && response.data.message) {
                        errorMsg = response.data.message;
                    } else if (response.data && response.data.errors) {
                        errorMsg = "Erros de validação encontrados";
                        showFormErrors(response.data.errors);
                    }
                    
                    showErrorMessage("❌ " + errorMsg);
                }
            },
            error: function(xhr, status, error) {
                console.error("❌ Erro na submissão AJAX:", {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });
                
                var errorMessage = "Erro de conexão";
                
                if (xhr.status === 0) {
                    errorMessage = "Sem conexão com o servidor";
                } else if (xhr.status === 403) {
                    errorMessage = "Acesso negado - verifique permissões";
                } else if (xhr.status === 404) {
                    errorMessage = "Endpoint não encontrado";
                } else if (xhr.status === 500) {
                    errorMessage = "Erro interno do servidor";
                }
                
                showErrorMessage("❌ " + errorMessage + " (Código: " + xhr.status + ")");
            },
            complete: function() {
                submitBtn.prop("disabled", false).text(originalText);
            }
        });
    });
    
    // Carregar motoristas para select
    function loadMotoristasSelect() {
        var select = $("#motorista_id");
        if (!select.length) {
            console.log("⚠️ Select de motoristas não encontrado");
            return;
        }
        
        console.log("👥 Carregando motoristas...");
        
        $.ajax({
            url: window.carDriveAjax.ajax_url,
            type: "POST",
            data: {
                action: "car_drive_get_motoristas",
                nonce: window.carDriveAjax.nonce
            },
            success: function(response) {
                console.log("👥 Resposta motoristas:", response);
                
                if (response.success && response.data) {
                    select.empty();
                    select.append('<option value="">🕐 Escolher motorista depois</option>');
                    
                    if (Array.isArray(response.data)) {
                        response.data.forEach(function(motorista) {
                            select.append(`<option value="${motorista.id}">${motorista.nome}</option>`);
                        });
                        console.log("✅ " + response.data.length + " motoristas carregados");
                    } else {
                        console.log("⚠️ Dados de motoristas não são um array:", response.data);
                    }
                } else {
                    console.log("⚠️ Erro ao carregar motoristas:", response);
                    select.append('<option value="">Erro ao carregar motoristas</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error("❌ Erro ao carregar motoristas:", {status, error});
                select.append('<option value="">Erro ao carregar motoristas</option>');
            }
        });
    }
    
    // Validação de dados do formulário
    function validateFormData(data) {
        var errors = [];
        
        if (!data.origem || data.origem.trim() === "") {
            errors.push("Origem é obrigatória");
        }
        
        if (!data.destino || data.destino.trim() === "") {
            errors.push("Destino é obrigatório");
        }
        
        if (!data.data_hora || data.data_hora.trim() === "") {
            errors.push("Data e horário são obrigatórios");
        }
        
        if (!data.valor || parseFloat(data.valor) <= 0) {
            errors.push("Valor deve ser maior que zero");
        }
        
        return errors;
    }
    
    // Mostrar mensagem de sucesso
    function showSuccessMessage(message) {
        showMessage(message, "success");
    }
    
    // Mostrar mensagem de erro
    function showErrorMessage(message) {
        showMessage(message, "error");
    }
    
    // Mostrar mensagem genérica
    function showMessage(message, type) {
        // Remover mensagens anteriores
        $(".status-message").remove();
        
        var alertClass = type === "success" ? "alert-success" : "alert-danger";
        var icon = type === "success" ? "✅" : "❌";
        var bgColor = type === "success" ? "#d4edda" : "#f8d7da";
        var textColor = type === "success" ? "#155724" : "#721c24";
        var borderColor = type === "success" ? "#c3e6cb" : "#f5c6cb";
        
        var alertHtml = `
            <div class="status-message alert ${alertClass}" style="
                margin: 1rem 0; 
                padding: 0.75rem 1rem; 
                background: ${bgColor}; 
                color: ${textColor}; 
                border: 1px solid ${borderColor}; 
                border-radius: 0.375rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                animation: slideDown 0.3s ease;
            ">
                <span style="font-size: 1.2rem;">${icon}</span>
                <span>${message}</span>
            </div>
        `;
        
        // Inserir mensagem
        if ($(".page-header").length) {
            $(".page-header").after(alertHtml);
        } else if ($(".car-drive-rotas").length) {
            $(".car-drive-rotas").prepend(alertHtml);
        } else {
            $("body").prepend(alertHtml);
        }
        
        // Auto-remove
        setTimeout(function() {
            $(".status-message").fadeOut(300, function() {
                $(this).remove();
            });
        }, type === "success" ? 3000 : 6000);
        
        // Scroll para a mensagem
        if ($(".status-message").length) {
            $('html, body').animate({
                scrollTop: $(".status-message").offset().top - 100
            }, 500);
        }
    }
    
    // Mostrar erros de validação no formulário
    function showFormErrors(errors) {
        $(".form-error").remove();
        $(".is-invalid").removeClass("is-invalid");
        
        Object.keys(errors).forEach(function(field) {
            var fieldElement = $("#" + field);
            if (fieldElement.length) {
                fieldElement.addClass("is-invalid");
                fieldElement.after(`
                    <div class="form-error invalid-feedback" style="
                        color: #dc3545; 
                        font-size: 0.875em; 
                        margin-top: 0.25rem;
                        display: block;
                    ">
                        ${errors[field]}
                    </div>
                `);
            }
        });
    }
    
    // CSS para animações
    if (!$("#rotas-emergency-animations").length) {
        $('head').append(`
            <style id="rotas-emergency-animations">
                @keyframes slideDown {
                    from {
                        transform: translateY(-20px);
                        opacity: 0;
                    }
                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }
                
                .is-invalid {
                    border-color: #dc3545 !important;
                    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
                }
            </style>
        `);
    }
    
    // Inicializar quando DOM estiver pronto
    $(document).ready(function() {
        console.log("🚀 Inicializando Rotas Emergency Fix...");
        
        // Carregar motoristas
        loadMotoristasSelect();
        
        // Debug: mostrar informações do ambiente
        console.log("🔍 Debug Info:", {
            jQuery: typeof jQuery !== 'undefined' ? jQuery.fn.jquery : 'não disponível',
            carDriveAjax: window.carDriveAjax,
            formularioRotas: $("#rota-form").length > 0 ? 'encontrado' : 'não encontrado',
            selectMotoristas: $("#motorista_id").length > 0 ? 'encontrado' : 'não encontrado'
        });
        
        console.log("✅ Rotas Emergency Fix FINAL inicializado com sucesso!");
    });
    
})(jQuery);
