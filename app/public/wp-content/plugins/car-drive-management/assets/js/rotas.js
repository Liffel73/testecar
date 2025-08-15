/**
 * Car Drive Management - Rotas JavaScript
 * Sistema Simples de Controle de Rotas
 */

jQuery(document).ready(function($) {
    console.log('🗺️ Car Drive Rotas: JavaScript carregado');
    
    // Garantir que carDriveAjax existe
    if (typeof window.carDriveAjax === 'undefined') {
        window.carDriveAjax = {
            ajax_url: '/wp-admin/admin-ajax.php',
            nonce: 'test'
        };
    }
    
    // Funções globais para formatação
    window.formatCurrency = function(value) {
        if (!value) return 'R$ 0,00';
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    };
    
    window.formatDateTime = function(datetime) {
        if (!datetime) return '-';
        const date = new Date(datetime);
        return date.toLocaleString('pt-BR', {
            day: '2-digit',
            month: '2-digit', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    };
    
    // Função para gerar links de navegação
    window.generateNavigationLinks = function(origem, destino) {
        const googleMapsLink = `https://www.google.com/maps/dir/${encodeURIComponent(origem)}/${encodeURIComponent(destino)}`;
        // Para Waze, usar consulta por destino com navegação
        const wazeLink = `https://waze.com/ul?q=${encodeURIComponent(destino)}&navigate=yes`;
        
        return {
            google: googleMapsLink,
            waze: wazeLink
        };
    };
    
    // Função para copiar texto para clipboard
    window.copyToClipboard = function(text, successMessage = 'Copiado!') {
        if (navigator.clipboard && window.isSecureContext) {
            // Método moderno para HTTPS
            navigator.clipboard.writeText(text).then(function() {
                showSuccessMessage(successMessage);
            }, function() {
                fallbackCopyTextToClipboard(text, successMessage);
            });
        } else {
            // Fallback para HTTP ou navegadores antigos
            fallbackCopyTextToClipboard(text, successMessage);
        }
    };
    
    function fallbackCopyTextToClipboard(text, successMessage) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.top = '0';
        textArea.style.left = '0';
        textArea.style.position = 'fixed';
        textArea.style.opacity = '0';
        
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            const successful = document.execCommand('copy');
            if (successful) {
                showSuccessMessage(successMessage);
            } else {
                showErrorMessage('Erro ao copiar. Tente selecionar manualmente.');
            }
        } catch (err) {
            showErrorMessage('Erro ao copiar: ' + err);
        }
        
        document.body.removeChild(textArea);
    }
    
    // Função para buscar CEP via ViaCEP
    window.buscarCEPViaCEP = function(cep, callback) {
        const cepLimpo = cep.replace(/\D/g, '');
        
        if (cepLimpo.length !== 8) {
            callback(false, 'CEP deve ter 8 dígitos');
            return;
        }
        
        $.ajax({
            url: `https://viacep.com.br/ws/${cepLimpo}/json/`,
            type: 'GET',
            dataType: 'json',
            timeout: 10000,
            success: function(data) {
                if (data.erro) {
                    callback(false, 'CEP não encontrado');
                } else {
                    const endereco = {
                        logradouro: data.logradouro || '',
                        bairro: data.bairro || '',
                        cidade: data.localidade || '',
                        uf: data.uf || '',
                        endereco_completo: `${data.logradouro || ''}, ${data.bairro || ''}, ${data.localidade || ''} - ${data.uf || ''}, ${cepLimpo}`
                    };
                    callback(true, endereco);
                }
            },
            error: function() {
                callback(false, 'Erro na consulta do CEP');
            }
        });
    };
    
    // Função para validar formulário de rota
    window.validateRotaForm = function(formData) {
        const errors = {};
        
        if (!formData.origem || formData.origem.trim() === '') {
            errors.origem = 'Origem é obrigatória';
        }
        
        if (!formData.destino || formData.destino.trim() === '') {
            errors.destino = 'Destino é obrigatório';
        }
        
        if (!formData.data_hora || formData.data_hora.trim() === '') {
            errors.data_hora = 'Data e horário são obrigatórios';
        }
        
        if (!formData.valor || parseFloat(formData.valor) <= 0) {
            errors.valor = 'Valor deve ser maior que zero';
        }
        
        // Validar se a data não está no passado (só para novas rotas)
        if (formData.data_hora && !formData.id) {
            const dataRota = new Date(formData.data_hora);
            const agora = new Date();
            
            if (dataRota < agora) {
                errors.data_hora = 'Data e horário não podem estar no passado';
            }
        }
        
        return {
            isValid: Object.keys(errors).length === 0,
            errors: errors
        };
    };
    
    // Função para carregar select de motoristas
    window.loadMotoristasSelect = function(selectElement, selectedId = null) {
        $.ajax({
            url: window.carDriveAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'car_drive_get_motoristas',
                nonce: window.carDriveAjax.nonce
            },
            success: function(response) {
                if (response.success && response.data) {
                    selectElement.empty();
                    selectElement.append('<option value="">🕐 Escolher motorista depois</option>');
                    
                    response.data.forEach(function(motorista) {
                        const isSelected = selectedId && selectedId == motorista.id;
                        selectElement.append(`<option value="${motorista.id}" ${isSelected ? 'selected' : ''}>${motorista.nome}</option>`);
                    });
                }
            },
            error: function() {
                console.error('Erro ao carregar motoristas');
                selectElement.append('<option value="">Erro ao carregar motoristas</option>');
            }
        });
    };
    
    // Função para debounce
    window.debounce = function(func, wait, immediate) {
        let timeout;
        return function executedFunction() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    };
    
    // Função para confirmar ações
    window.confirmAction = function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    };
    
    // Função para scroll suave até elemento
    window.scrollToElement = function(element, offset = 0) {
        if (element.length) {
            $('html, body').animate({
                scrollTop: element.offset().top - offset
            }, 500);
        }
    };
    
    // Função para validar email (se necessário)
    window.isValidEmail = function(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    };
    
    // Função para formatar CEP
    window.formatCEP = function(cep) {
        const cepLimpo = cep.replace(/\D/g, '');
        if (cepLimpo.length === 8) {
            return cepLimpo.replace(/(\d{5})(\d{3})/, '$1-$2');
        }
        return cep;
    };
    
    // Auto-formatação de campos
    $(document).on('input', 'input[data-mask="cep"]', function() {
        const value = $(this).val().replace(/\D/g, '');
        if (value.length <= 8) {
            $(this).val(value.replace(/(\d{5})(\d{3})/, '$1-$2'));
        }
    });
    
    // Formatação de valor monetário
    $(document).on('input', 'input[data-mask="currency"]', function() {
        let value = $(this).val().replace(/\D/g, '');
        value = (value / 100).toFixed(2);
        $(this).val(value);
    });
    
    // Mensagens de sucesso e erro
    window.showSuccessMessage = function(message) {
        $('.status-message').remove();
        
        const alertHtml = `
            <div class="status-message alert alert-success" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 0.375rem; display: flex; align-items: center; gap: 0.5rem; animation: slideDown 0.3s ease;">
                <span style="font-size: 1.2rem;">✅</span>
                <span>${message}</span>
            </div>
        `;
        
        $('.page-header').after(alertHtml);
        
        setTimeout(function() {
            $('.status-message').fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    };
    
    window.showErrorMessage = function(message) {
        $('.status-message').remove();
        
        const alertHtml = `
            <div class="status-message alert alert-danger" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 0.375rem; display: flex; align-items: center; gap: 0.5rem; animation: slideDown 0.3s ease;">
                <span style="font-size: 1.2rem;">❌</span>
                <span>${message}</span>
            </div>
        `;
        
        $('.page-header').after(alertHtml);
        
        setTimeout(function() {
            $('.status-message').fadeOut(300, function() {
                $(this).remove();
            });
        }, 8000);
    };
    
    // CSS para animações
    if (!$('#car-drive-animations').length) {
        $('<style id="car-drive-animations">@keyframes slideDown{from{transform:translateY(-20px);opacity:0}to{transform:translateY(0);opacity:1}}@keyframes fadeIn{from{opacity:0}to{opacity:1}}</style>').appendTo('head');
    }
    
    // Logging para debug
    if (window.carDriveAjax?.debug) {
        console.log('🗺️ Car Drive Rotas: Debug mode ativo');
        console.log('AJAX URL:', window.carDriveAjax.ajax_url);
        console.log('Nonce:', window.carDriveAjax.nonce);
    }
    
    console.log('🗺️ Car Drive Rotas: Todas as funções carregadas');
});

// Função global para status da rota
window.getRotaStatusConfig = function(status) {
    const configs = {
        'pendente': { 
            text: 'Pendente', 
            class: 'pendente',
            icon: '⏳',
            color: '#ffa726',
            nextActions: ['concluida', 'cancelada']
        },
        'concluida': { 
            text: 'Concluída', 
            class: 'concluida',
            icon: '✅',
            color: '#4caf50',
            nextActions: []
        },
        'cancelada': { 
            text: 'Cancelada', 
            class: 'cancelada',
            icon: '❌',
            color: '#f44336',
            nextActions: ['pendente']
        }
    };
    return configs[status] || configs['pendente'];
};

// Função global para tratar erros AJAX
window.handleAjaxError = function(xhr, status, error) {
    console.error('Erro AJAX:', {xhr, status, error});
    
    let errorMessage = 'Erro de conexão';
    
    if (xhr.status === 403) {
        errorMessage = 'Acesso negado. Verifique suas permissões.';
    } else if (xhr.status === 500) {
        errorMessage = 'Erro interno do servidor';
    } else if (xhr.status === 404) {
        errorMessage = 'Função não encontrada';
    } else if (xhr.status === 0) {
        errorMessage = 'Problema de conectividade. Verifique sua internet.';
    }
    
    window.showErrorMessage(errorMessage);
    return errorMessage;
};

// Inicializar tooltips se estiver usando Bootstrap (compatível com noConflict do WP)
jQuery(document).ready(function() {
    if (jQuery.fn.tooltip) {
        jQuery('[data-toggle="tooltip"]').tooltip();
    }
});
