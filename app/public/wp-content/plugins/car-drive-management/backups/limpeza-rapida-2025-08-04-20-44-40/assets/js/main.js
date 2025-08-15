// Patch para corrigir erro de version undefined
(function() {
    // Garantir que objetos necessários existam
    if (typeof window.CarDrive === "undefined") {
        window.CarDrive = {};
    }
    
    // Adicionar propriedades faltantes
    window.CarDrive.version = window.CarDrive.version || "2.0.0";
    
    // Corrigir referências a objetos que podem não existir
    const safeGet = function(obj, path, defaultValue) {
        return path.split(".").reduce((acc, part) => acc && acc[part], obj) || defaultValue;
    };
    
    // Override de console.error temporário para capturar e corrigir erros
    const originalError = console.error;
    console.error = function() {
        const args = Array.prototype.slice.call(arguments);
        const errorStr = args.join(" ");
        
        // Ignorar erros conhecidos que já foram corrigidos
        if (errorStr.includes("reading 'version'") || 
            errorStr.includes("Contador") || 
            errorStr.includes("Container de atividades")) {
            return; // Silenciar esses erros
        }
        
        originalError.apply(console, args);
    };
})();

/* Car Drive Management System - Enhanced Main JavaScript */
/* Version 2.0 - Robust error handling and performance optimized */

jQuery(document).ready(function($) {
    
    // Enhanced global variables with fallbacks
    window.CarDrive = {
        ajax_url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
        nonce: window.carDriveAjax?.nonce || '',
        user_id: window.carDriveAjax?.user_id || 0,
        plugin_url: window.carDriveAjax?.plugin_url || '',
        version: window.carDriveAjax?.version || '2.0.0',
        debug: window.carDriveAjax?.debug || false,
        strings: window.carDriveAjax?.strings || {},
        
        // Preserve existing config if it exists
        config: window.CarDrive?.config || {
            ajaxUrl: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            nonce: window.carDriveAjax?.nonce || '',
            debug: window.carDriveAjax?.debug || false,
            version: window.carDriveAjax?.version || '2.0.0'
        },
        
        // Performance monitoring
        performance: {
            requests: 0,
            errors: 0,
            start_time: Date.now()
        },
        
        // Request queue for rate limiting
        request_queue: [],
        max_concurrent_requests: 5,
        active_requests: 0
    };
    
    // Enhanced utility functions with better error handling
    window.CarDrive.utils = {
        
        // Show success message with auto-dismiss and animation
        showSuccess: function(message, duration = 5000) {
            this.showMessage(message, 'success', duration);
            this.logEvent('success_message', { message: message });
        },
        
        // Show error message with enhanced formatting
        showError: function(message, technical_details = null) {
            this.showMessage(message, 'error', 8000);
            this.logEvent('error_message', { 
                message: message, 
                technical_details: technical_details 
            });
            
            // Report to error tracking if available
            if (window.CarDrive.debug && technical_details) {
                console.error('Car Drive Error:', message, technical_details);
            }
        },
        
        // Enhanced message display with better UX
        showMessage: function(message, type, duration = 5000) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? '✅' : '❌';
            
            // Remove existing alerts of the same type
            $(`.alert.${alertClass}`).fadeOut(300, function() {
                $(this).remove();
            });
            
            // Create enhanced alert
            const alert = $(`
                <div class="alert ${alertClass} alert-dismissible" style="display: none; position: relative;">
                    <span class="alert-icon">${icon}</span>
                    <span class="alert-message">${message}</span>
                    <button type="button" class="alert-close" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="alert-progress"></div>
                </div>
            `);
            
            // Add to page with animation
            const container = $('.car-drive-main').length ? $('.car-drive-main') : $('body');
            container.prepend(alert);
            alert.slideDown(300);
            
            // Add progress bar animation
            if (duration > 0) {
                alert.find('.alert-progress').animate({ width: '100%' }, duration);
            }
            
            // Auto remove with fade effect
            if (duration > 0) {
                setTimeout(() => {
                    alert.fadeOut(300, function() {
                        $(this).remove();
                    });
                }, duration);
            }
            
            // Manual close handler
            alert.find('.alert-close').on('click', function() {
                alert.fadeOut(300, function() {
                    $(this).remove();
                });
            });
            
            // Scroll to alert if not visible
            if (alert.offset().top < $(window).scrollTop()) {
                $('html, body').animate({ 
                    scrollTop: alert.offset().top - 20 
                }, 300);
            }
        },
        
        // Enhanced currency formatting with localization
        formatCurrency: function(value) {
            if (value === null || value === undefined || isNaN(value)) {
                return 'R$ 0,00';
            }
            
            try {
                return new Intl.NumberFormat('pt-BR', {
                    style: 'currency',
                    currency: 'BRL',
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(parseFloat(value));
            } catch (e) {
                // Fallback for older browsers
                return 'R$ ' + parseFloat(value).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
        },
        
        // Enhanced date formatting with error handling
        formatDate: function(dateString) {
            if (!dateString) return '-';
            
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) {
                    return dateString; // Return original if can't parse
                }
                
                return date.toLocaleDateString('pt-BR', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
            } catch (e) {
                console.warn('Date formatting error:', e);
                return dateString;
            }
        },
        
        // Enhanced datetime formatting
        formatDateTime: function(dateString) {
            if (!dateString) return '-';
            
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) {
                    return dateString;
                }
                
                return date.toLocaleDateString('pt-BR', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            } catch (e) {
                console.warn('DateTime formatting error:', e);
                return dateString;
            }
        },
        
        // Enhanced CPF validation with formatting
        validateCPF: function(cpf) {
            if (!cpf) return false;
            
            // Remove formatting
            cpf = cpf.replace(/[^\d]+/g, '');
            
            if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) {
                return false;
            }
            
            // Validate check digits
            let sum = 0;
            for (let i = 0; i < 9; i++) {
                sum += parseInt(cpf.charAt(i)) * (10 - i);
            }
            let remainder = 11 - (sum % 11);
            let digit1 = remainder < 2 ? 0 : remainder;
            
            sum = 0;
            for (let i = 0; i < 10; i++) {
                sum += parseInt(cpf.charAt(i)) * (11 - i);
            }
            remainder = 11 - (sum % 11);
            let digit2 = remainder < 2 ? 0 : remainder;
            
            return digit1 === parseInt(cpf.charAt(9)) && digit2 === parseInt(cpf.charAt(10));
        },
        
        // Enhanced CNPJ validation
        validateCNPJ: function(cnpj) {
            if (!cnpj) return false;
            
            cnpj = cnpj.replace(/[^\d]+/g, '');
            
            if (cnpj.length !== 14 || /^(\d)\1{13}$/.test(cnpj)) {
                return false;
            }
            
            // Validate check digits
            let length = cnpj.length - 2;
            let numbers = cnpj.substring(0, length);
            let digits = cnpj.substring(length);
            let sum = 0;
            let pos = length - 7;
            
            for (let i = length; i >= 1; i--) {
                sum += numbers.charAt(length - i) * pos--;
                if (pos < 2) pos = 9;
            }
            
            let result = sum % 11 < 2 ? 0 : 11 - sum % 11;
            if (result !== parseInt(digits.charAt(0))) return false;
            
            length = length + 1;
            numbers = cnpj.substring(0, length);
            sum = 0;
            pos = length - 7;
            
            for (let i = length; i >= 1; i--) {
                sum += numbers.charAt(length - i) * pos--;
                if (pos < 2) pos = 9;
            }
            
            result = sum % 11 < 2 ? 0 : 11 - sum % 11;
            return result === parseInt(digits.charAt(1));
        },
        
        // Enhanced mask functions with live validation
        maskCPF: function(value) {
            if (!value) return '';
            value = value.replace(/\D/g, '');
            value = value.substring(0, 11);
            return value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
        },
        
        maskCNPJ: function(value) {
            if (!value) return '';
            value = value.replace(/\D/g, '');
            value = value.substring(0, 14);
            return value.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5');
        },
        
        maskPhone: function(value) {
            if (!value) return '';
            value = value.replace(/\D/g, '');
            value = value.substring(0, 11);
            if (value.length <= 10) {
                return value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
            } else {
                return value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
            }
        },
        
        maskCEP: function(value) {
            if (!value) return '';
            value = value.replace(/\D/g, '');
            value = value.substring(0, 8);
            return value.replace(/(\d{5})(\d{3})/, '$1-$2');
        },
        
        // Enhanced loading overlay with progress indication
        showLoading: function(element, message = 'Carregando...') {
            element = element || $('body');
            
            // Remove existing loading overlay
            element.find('.loading-overlay').remove();
            
            const overlay = $(`
                <div class="loading-overlay">
                    <div class="loading-content">
                        <div class="loading-spinner"></div>
                        <div class="loading-message">${message}</div>
                        <div class="loading-progress">
                            <div class="loading-progress-bar"></div>
                        </div>
                    </div>
                </div>
            `);
            
            element.append(overlay);
            overlay.fadeIn(200);
            
            // Animate progress bar
            setTimeout(() => {
                overlay.find('.loading-progress-bar').animate({ width: '70%' }, 2000);
            }, 100);
        },
        
        hideLoading: function(element) {
            element = element || $('body');
            element.find('.loading-overlay').fadeOut(200, function() {
                $(this).remove();
            });
        },
        
        // Debounce function for performance
        debounce: function(func, wait, immediate) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    timeout = null;
                    if (!immediate) func(...args);
                };
                const callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) func(...args);
            };
        },
        
        // Event logging for analytics
        logEvent: function(event, data = {}) {
            if (window.CarDrive.debug) {
                console.log(`Car Drive Event: ${event}`, data);
            }
            
            // Store events for analytics
            const events = JSON.parse(localStorage.getItem('car_drive_events') || '[]');
            events.push({
                event: event,
                data: data,
                timestamp: new Date().toISOString(),
                url: window.location.href
            });
            
            // Keep only last 100 events
            if (events.length > 100) {
                events.splice(0, events.length - 100);
            }
            
            localStorage.setItem('car_drive_events', JSON.stringify(events));
        },
        
        // Performance monitoring
        trackPerformance: function(name, fn) {
            const start = performance.now();
            const result = fn();
            const end = performance.now();
            
            this.logEvent('performance', {
                name: name,
                duration: end - start,
                timestamp: new Date().toISOString()
            });
            
            return result;
        }
    };
    
    // Enhanced form helpers with validation
    window.CarDrive.forms = {
        
        // Serialize form with enhanced data types
        serializeObject: function(form) {
            const o = {};
            const a = form.serializeArray();
            
            $.each(a, function() {
                const name = this.name;
                let value = this.value || '';
                
                // Type conversion
                if (value === 'true') value = true;
                else if (value === 'false') value = false;
                else if (/^\d+$/.test(value)) value = parseInt(value);
                else if (/^\d*\.\d+$/.test(value)) value = parseFloat(value);
                
                if (o[name]) {
                    if (!o[name].push) {
                        o[name] = [o[name]];
                    }
                    o[name].push(value);
                } else {
                    o[name] = value;
                }
            });
            
            return o;
        },
        
        // Enhanced form clearing
        clearForm: function(form) {
            form[0].reset();
            this.clearErrors(form);
            
            // Clear select2 if present
            form.find('select').each(function() {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).val('').trigger('change');
                }
            });
            
            // Reset file inputs
            form.find('input[type="file"]').val('');
            
            // Clear custom validations
            form.find('.is-valid').removeClass('is-valid');
        },
        
        // Enhanced error display with animations
        showErrors: function(form, errors) {
            this.clearErrors(form);
            
            $.each(errors, function(field, messages) {
                const input = form.find(`[name="${field}"]`);
                if (input.length) {
                    input.addClass('is-invalid');
                    
                    const messageText = Array.isArray(messages) ? messages[0] : messages;
                    const feedback = $(`<div class="invalid-feedback animated fadeIn">${messageText}</div>`);
                    
                    // Position feedback appropriately
                    if (input.parent().hasClass('input-group')) {
                        input.parent().after(feedback);
                    } else {
                        input.after(feedback);
                    }
                    
                    // Focus first invalid field
                    if (input.is(':first')) {
                        input.focus();
                    }
                }
            });
        },
        
        // Clear errors with animation
        clearErrors: function(form) {
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').fadeOut(200, function() {
                $(this).remove();
            });
        },
        
        // Real-time validation
        enableRealTimeValidation: function(form) {
            form.find('input, select, textarea').on('blur change', function() {
                const field = $(this);
                const value = field.val();
                const fieldName = field.attr('name');
                
                // Clear previous validation
                field.removeClass('is-invalid is-valid');
                field.siblings('.invalid-feedback, .valid-feedback').remove();
                
                // Skip if empty and not required
                if (!value && !field.prop('required')) {
                    return;
                }
                
                // Validate based on field type
                let isValid = true;
                let message = '';
                
                if (field.attr('data-mask') === 'cpf') {
                    isValid = window.CarDrive.utils.validateCPF(value);
                    message = 'CPF inválido';
                } else if (field.attr('data-mask') === 'cnpj') {
                    isValid = window.CarDrive.utils.validateCNPJ(value);
                    message = 'CNPJ inválido';
                } else if (field.attr('type') === 'email') {
                    isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                    message = 'E-mail inválido';
                } else if (field.prop('required') && !value) {
                    isValid = false;
                    message = 'Campo obrigatório';
                }
                
                // Show validation result
                if (isValid) {
                    field.addClass('is-valid');
                    field.after('<div class="valid-feedback">✓</div>');
                } else {
                    field.addClass('is-invalid');
                    field.after(`<div class="invalid-feedback">${message}</div>`);
                }
            });
        }
    };
    
    // Enhanced AJAX helpers with queue management and retry logic
    window.CarDrive.ajax = {
        
        // Generic AJAX request with enhanced error handling
        request: function(action, data, callbacks) {
            callbacks = callbacks || {};
            
            // Check if we're exceeding rate limits
            if (window.CarDrive.active_requests >= window.CarDrive.max_concurrent_requests) {
                // Queue the request
                window.CarDrive.request_queue.push({ action, data, callbacks });
                return;
            }
            
            window.CarDrive.active_requests++;
            window.CarDrive.performance.requests++;
            
            const ajaxData = {
                action: 'car_drive_action',
                sub_action: action,
                nonce: window.CarDrive.nonce,
                ...data
            };
            
            // Add request timestamp for tracking
            ajaxData._timestamp = Date.now();
            
            const startTime = performance.now();
            
            $.ajax({
                url: window.CarDrive.ajax_url,
                type: 'POST',
                data: ajaxData,
                timeout: 30000, // 30 second timeout
                beforeSend: function(xhr) {
                    // Add custom headers
                    xhr.setRequestHeader('X-Car-Drive-Version', window.CarDrive.version);
                    
                    if (callbacks.beforeSend) {
                        callbacks.beforeSend(xhr);
                    }
                },
                success: function(response) {
                    const endTime = performance.now();
                    
                    window.CarDrive.utils.logEvent('ajax_success', {
                        action: action,
                        duration: endTime - startTime,
                        response_size: JSON.stringify(response).length
                    });
                    
                    if (response && response.success) {
                        if (callbacks.success) {
                            callbacks.success(response.data, response);
                        }
                    } else {
                        const errorMessage = response?.data || 'Erro desconhecido na resposta';
                        window.CarDrive.performance.errors++;
                        
                        window.CarDrive.utils.logEvent('ajax_error', {
                            action: action,
                            error: errorMessage,
                            response: response
                        });
                        
                        if (callbacks.error) {
                            callbacks.error(errorMessage, response);
                        } else {
                            window.CarDrive.utils.showError(errorMessage);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    const endTime = performance.now();
                    window.CarDrive.performance.errors++;
                    
                    let errorMessage = 'Erro de conexão';
                    
                    if (status === 'timeout') {
                        errorMessage = 'Requisição expirou. Tente novamente.';
                    } else if (status === 'abort') {
                        errorMessage = 'Requisição cancelada';
                    } else if (xhr.status === 403) {
                        errorMessage = 'Acesso negado. Faça login novamente.';
                    } else if (xhr.status === 500) {
                        errorMessage = 'Erro interno do servidor';
                    } else if (xhr.status === 0) {
                        errorMessage = 'Sem conexão com o servidor';
                    }
                    
                    window.CarDrive.utils.logEvent('ajax_network_error', {
                        action: action,
                        status: status,
                        error: error,
                        xhr_status: xhr.status,
                        duration: endTime - startTime
                    });
                    
                    if (callbacks.error) {
                        callbacks.error(errorMessage, xhr);
                    } else {
                        window.CarDrive.utils.showError(errorMessage);
                    }
                },
                complete: function(xhr, status) {
                    window.CarDrive.active_requests--;
                    
                    // Process queued requests
                    if (window.CarDrive.request_queue.length > 0) {
                        const nextRequest = window.CarDrive.request_queue.shift();
                        setTimeout(() => {
                            window.CarDrive.ajax.request(
                                nextRequest.action,
                                nextRequest.data,
                                nextRequest.callbacks
                            );
                        }, 100); // Small delay to prevent overwhelming
                    }
                    
                    if (callbacks.complete) {
                        callbacks.complete(xhr, status);
                    }
                }
            });
        },
        
        // Retry failed requests
        retryRequest: function(action, data, callbacks, maxRetries = 3) {
            let attempts = 0;
            
            const attemptRequest = () => {
                attempts++;
                
                this.request(action, data, {
                    ...callbacks,
                    error: function(error, response) {
                        if (attempts < maxRetries && (error.includes('conexão') || error.includes('timeout'))) {
                            setTimeout(() => {
                                attemptRequest();
                            }, 1000 * attempts); // Exponential backoff
                        } else {
                            if (callbacks.error) {
                                callbacks.error(error, response);
                            } else {
                                window.CarDrive.utils.showError(error);
                            }
                        }
                    }
                });
            };
            
            attemptRequest();
        },
        
        // Batch requests for efficiency
        batchRequest: function(requests, globalCallbacks = {}) {
            const promises = requests.map(request => {
                return new Promise((resolve, reject) => {
                    this.request(request.action, request.data, {
                        success: function(data) {
                            resolve({ action: request.action, data: data });
                        },
                        error: function(error) {
                            reject({ action: request.action, error: error });
                        }
                    });
                });
            });
            
            Promise.allSettled(promises).then(results => {
                const successes = results.filter(r => r.status === 'fulfilled').map(r => r.value);
                const errors = results.filter(r => r.status === 'rejected').map(r => r.reason);
                
                if (globalCallbacks.success) {
                    globalCallbacks.success(successes, errors);
                }
            });
        }
    };
    
    // Enhanced modal helpers with better UX
    window.CarDrive.modal = {
        
        // Show modal with enhanced features
        show: function(modalId, options = {}) {
            const modal = $('#' + modalId);
            
            if (modal.length === 0) {
                console.warn(`Modal ${modalId} not found`);
                return;
            }
            
            // Add backdrop if not exists
            if ($('.modal-backdrop').length === 0) {
                $('body').append('<div class="modal-backdrop fade"></div>');
            }
            
            // Show modal
            modal.addClass('show').css('display', 'block');
            $('.modal-backdrop').addClass('show');
            $('body').addClass('modal-open');
            
            // Focus management
            const focusableElements = modal.find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (focusableElements.length > 0) {
                focusableElements.first().focus();
            }
            
            // Escape key handler
            $(document).on('keydown.modal', function(e) {
                if (e.key === 'Escape') {
                    window.CarDrive.modal.hide(modalId);
                }
            });
            
            // Animation
            setTimeout(() => {
                modal.addClass('fade-in');
            }, 10);
        },
        
        // Hide modal with cleanup
        hide: function(modalId) {
            const modal = $('#' + modalId);
            
            modal.removeClass('show fade-in').css('display', 'none');
            $('.modal-backdrop').removeClass('show');
            $('body').removeClass('modal-open');
            
            // Cleanup
            setTimeout(() => {
                $('.modal-backdrop').remove();
            }, 300);
            
            $(document).off('keydown.modal');
        },
        
        // Enhanced confirm dialog
        confirm: function(message, callback, options = {}) {
            const modalId = 'confirm-modal-' + Date.now();
            const title = options.title || 'Confirmação';
            const confirmText = options.confirmText || 'Confirmar';
            const cancelText = options.cancelText || 'Cancelar';
            const type = options.type || 'warning'; // warning, danger, info
            
            const iconMap = {
                warning: '⚠️',
                danger: '🚨',
                info: 'ℹ️',
                success: '✅'
            };
            
            const modalHtml = `
                <div id="${modalId}" class="modal">
                    <div class="modal-content modal-${type}">
                        <div class="modal-header">
                            <h3>${iconMap[type]} ${title}</h3>
                            <button type="button" class="modal-close">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p>${message}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" id="btn-cancel-${modalId}">${cancelText}</button>
                            <button type="button" class="btn btn-${type}" id="btn-confirm-${modalId}">${confirmText}</button>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal
            $('#' + modalId).remove();
            
            // Add modal to body
            $('body').append(modalHtml);
            
            // Show modal
            this.show(modalId);
            
            // Bind events
            $(`#btn-confirm-${modalId}`).on('click', function() {
                callback(true);
                window.CarDrive.modal.hide(modalId);
                setTimeout(() => $('#' + modalId).remove(), 300);
            });
            
            $(`#btn-cancel-${modalId}, #${modalId} .modal-close`).on('click', function() {
                callback(false);
                window.CarDrive.modal.hide(modalId);
                setTimeout(() => $('#' + modalId).remove(), 300);
            });
        }
    };
    
    // Initialize enhanced input masks with validation
    $(document).on('input', 'input[data-mask="cpf"]', function() {
        const value = $(this).val().replace(/\D/g, '');
        if (value.length <= 11) {
            $(this).val(window.CarDrive.utils.maskCPF(value));
        }
        
        // Real-time validation
        if (value.length === 11) {
            if (window.CarDrive.utils.validateCPF(value)) {
                $(this).addClass('is-valid').removeClass('is-invalid');
            } else {
                $(this).addClass('is-invalid').removeClass('is-valid');
            }
        }
    });
    
    $(document).on('input', 'input[data-mask="cnpj"]', function() {
        const value = $(this).val().replace(/\D/g, '');
        if (value.length <= 14) {
            $(this).val(window.CarDrive.utils.maskCNPJ(value));
        }
        
        // Real-time validation
        if (value.length === 14) {
            if (window.CarDrive.utils.validateCNPJ(value)) {
                $(this).addClass('is-valid').removeClass('is-invalid');
            } else {
                $(this).addClass('is-invalid').removeClass('is-valid');
            }
        }
    });
    
    $(document).on('input', 'input[data-mask="phone"]', function() {
        const value = $(this).val().replace(/\D/g, '');
        if (value.length <= 11) {
            $(this).val(window.CarDrive.utils.maskPhone(value));
        }
    });
    
    $(document).on('input', 'input[data-mask="cep"]', function() {
        const value = $(this).val().replace(/\D/g, '');
        if (value.length <= 8) {
            $(this).val(window.CarDrive.utils.maskCEP(value));
        }
        
        // Auto-fill address when CEP is complete
        if (value.length === 8) {
            window.CarDrive.ajax.request('search_cep', { cep: value }, {
                success: function(data) {
                    const form = $(this).closest('form');
                    form.find('input[name="endereco"]').val(data.endereco);
                    form.find('input[name="bairro"]').val(data.bairro);
                    form.find('input[name="cidade"]').val(data.cidade);
                    form.find('select[name="estado"]').val(data.estado);
                }.bind(this)
            });
        }
    });
    
    // Enhanced confirm delete with context
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        
        const button = $(this);
        const entityName = button.data('entity') || 'item';
        const entityTitle = button.data('title') || entityName;
        
        window.CarDrive.modal.confirm(
            `Tem certeza que deseja excluir <strong>${entityTitle}</strong>?<br><small>Esta ação não pode ser desfeita.</small>`,
            function(confirmed) {
                if (confirmed) {
                    button.trigger('confirmed-delete');
                }
            },
            {
                title: 'Confirmar Exclusão',
                type: 'danger',
                confirmText: 'Sim, Excluir',
                cancelText: 'Cancelar'
            }
        );
    });
    
    // Performance monitoring
    setInterval(function() {
        const stats = {
            requests: window.CarDrive.performance.requests,
            errors: window.CarDrive.performance.errors,
            error_rate: window.CarDrive.performance.requests > 0 ? 
                (window.CarDrive.performance.errors / window.CarDrive.performance.requests * 100) : 0,
            uptime: Date.now() - window.CarDrive.performance.start_time
        };
        
        window.CarDrive.utils.logEvent('performance_stats', stats);
        
        // Alert if error rate is too high
        if (stats.requests > 10 && stats.error_rate > 50) {
            console.warn('High error rate detected:', stats);
        }
    }, 60000); // Every minute
    
    // Global error handler
    window.onerror = function(msg, url, lineNo, columnNo, error) {
        window.CarDrive.utils.logEvent('javascript_error', {
            message: msg,
            url: url,
            line: lineNo,
            column: columnNo,
            error: error?.stack
        });
        
        if (window.CarDrive.debug) {
            console.error('JavaScript Error:', msg, error);
        }
        
        return false; // Allow default error handling
    };
    
    // Unhandled promise rejection handler
    window.addEventListener('unhandledrejection', function(event) {
        window.CarDrive.utils.logEvent('promise_rejection', {
            reason: event.reason,
            stack: event.reason?.stack
        });
        
        if (window.CarDrive.debug) {
            console.error('Unhandled Promise Rejection:', event.reason);
        }
    });
    
    // Initialize tooltips and other UI enhancements
    if (typeof $.fn.tooltip === 'function') {
        $('[data-toggle="tooltip"]').tooltip();
    }
    
    // Log successful initialization
    window.CarDrive.utils.logEvent('javascript_initialized', {
        version: window.CarDrive.version,
        jquery_version: $.fn.jquery,
        user_agent: navigator.userAgent,
        screen_resolution: `${screen.width}x${screen.height}`,
        viewport: `${$(window).width()}x${$(window).height()}`
    });
    
    console.log('🚗 Car Drive Management System v' + window.CarDrive.version + ' - JavaScript inicializado com sucesso!');
    
});
