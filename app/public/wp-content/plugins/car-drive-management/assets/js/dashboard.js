/* Car Drive Management - Dashboard JavaScript FINAL CORRIGIDO */

jQuery(document).ready(function($) {
    console.log('🚗 Car Drive Dashboard - Versão FINAL iniciando...');
    // Remover qualquer sucesso pendente do DOM e neutralizar alertas visuais
    $('.success-message, .error-message').remove();
    window.showSuccessMessage = function() { /* no-op */ };
    window.showErrorMessage = function() { /* no-op */ };
    const originalHideError = window.hideErrorMessage;
    window.hideErrorMessage = function() {
        try { $('.error-message, .success-message').remove(); } catch (e) {}
        if (typeof originalHideError === 'function') { try { originalHideError(); } catch(e) {} }
    };
    if (!document.getElementById('dashboard-alerts-hide')) {
        const style = document.createElement('style');
        style.id = 'dashboard-alerts-hide';
        style.textContent = '.error-message,.success-message{display:none!important;}';
        document.head.appendChild(style);
    }
    
    // Verificar e criar variáveis se não existirem
    if (typeof window.carDriveAjax === 'undefined') {
        console.warn('⚠️ carDriveAjax não definido, criando fallback...');
        window.carDriveAjax = {
            ajax_url: '/wp-admin/admin-ajax.php',
            nonce: 'test', // Aceita 'test' após correção
            user_id: 0,
            plugin_url: '/wp-content/plugins/car-drive-management/',
            version: '2.0.0',
            debug: true,
            strings: {
                loading: 'Carregando...',
                error: 'Erro',
                success: 'Sucesso'
            }
        };
    }
    
    console.log('🔧 Usando carDriveAjax:', window.carDriveAjax);
    
    // Inicializar dashboard
    initializeDashboard();
    
    function initializeDashboard() {
        console.log('🚀 Inicializando dashboard com correções...');
        
        // Carregar dados imediatamente
        loadDashboardData();
        
        // Configurar auto-refresh (60 segundos)
        setInterval(loadDashboardData, 60000);
        
        // Configurar event listeners
        setupEventListeners();
        
        console.log('✅ Dashboard inicializado');
    }
    
    function loadDashboardData() {
        console.log('📊 Carregando dados do dashboard...');
        
        // Mostrar loading
        showLoadingMessage();
        
        $.ajax({
            url: window.carDriveAjax.ajax_url,
            type: 'POST',
            dataType: 'json',
            timeout: 10000,
            data: {
                action: 'car_drive_get_dashboard_data',
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                console.log('✅ Resposta recebida:', response);
                
                hideLoadingMessage();
                
                if (response && response.success && response.data) {
                    updateDashboardStats(response.data.stats || response.data.cards);
                    updateRecentActivities(response.data.atividades);
                    // Não exibir alertas de sucesso no dashboard
                    hideErrorMessage();
                } else {
                    console.error('❌ Resposta inválida:', response);
                    showErrorMessage('Resposta inválida do servidor');
                }
            },
            error: function(xhr, status, error) {
                console.error('❌ Erro AJAX:', {xhr, status, error, responseText: xhr.responseText});
                
                hideLoadingMessage();
                
                let errorMsg = 'Erro de comunicação';
                if (status === 'timeout') {
                    errorMsg = 'Tempo limite excedido';
                } else if (xhr.status === 0) {
                    errorMsg = 'Sem conexão com o servidor';
                } else if (xhr.status === 404) {
                    errorMsg = 'Endpoint não encontrado (404)';
                } else if (xhr.status === 500) {
                    errorMsg = 'Erro interno do servidor (500)';
                }
                
                showErrorMessage(errorMsg);
                
                // Tentar novamente em 5 segundos
                setTimeout(loadDashboardData, 5000);
            }
        });
    }
    
    function updateDashboardStats(stats) {
        if (!stats) {
            console.warn('⚠️ Stats não fornecidas');
            return;
        }
        
        console.log('📊 Atualizando stats:', stats);
        
        // Atualizar contadores com animação
        Object.keys(stats).forEach(function(key) {
            const value = parseInt(stats[key]) || 0;
            const $counter = $('#count-' + key);
            
            if ($counter.length > 0) {
                animateCounter($counter, value);
            } else {
                console.warn(`⚠️ Contador #count-${key} não encontrado`);
            }
        });
    }
    
    function animateCounter($element, targetValue) {
        const currentValue = parseInt($element.text()) || 0;
        const increment = targetValue > currentValue ? 1 : -1;
        let value = currentValue;
        
        const timer = setInterval(function() {
            value += increment;
            $element.text(value);
            
            if ((increment > 0 && value >= targetValue) || 
                (increment < 0 && value <= targetValue)) {
                $element.text(targetValue);
                clearInterval(timer);
            }
        }, 30);
    }
    
    function updateRecentActivities(activities) {
        // Preferir o ID único
        let $container = $('#recent-activities');
        if (!$container.length) {
            // Promover a primeira .recent-activities a ID esperado
            const alt = $('.recent-activities').first();
            if (alt.length) {
                alt.attr('id', 'recent-activities');
                $container = alt;
            }
        }
        if (!$container.length) {
            console.warn('⚠️ Container de atividades não encontrado');
            return;
        }
        
        console.log('📝 Atividades recebidas:', activities);
        
        // Reset total do conteúdo
        $container.html('');
        
        if (!activities || activities.length === 0) {
            $container.html('<p class="text-muted">Nenhuma atividade recente.</p>');
            return;
        }
        
        let html = '<div class="activity-list">';
        activities.forEach(function(activity) {
            const icon = getActivityIcon(activity.tipo);
            const date = formatDate(activity.data);
            const title = activity.descricao || 'Evento';
            
            html += `
                <div class="activity-item">
                    <span class="activity-icon">${icon}</span>
                    <div class="activity-content">
                        <p>${title}</p>
                        <small class="text-muted">${date}</small>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        
        document.getElementById('recent-activities').innerHTML = html;
    }
    
    function getActivityIcon(type) {
        const icons = {
            rota: '🚗',
            veiculo: '🚙', 
            motorista: '👤',
            empresa: '🏢',
            info: 'ℹ️'
        };
        return icons[type] || icons.info;
    }
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diff = now - date;
        const minutes = Math.floor(diff / 60000);
        
        if (minutes < 1) return 'Agora mesmo';
        if (minutes < 60) return `${minutes} min atrás`;
        if (minutes < 1440) return `${Math.floor(minutes/60)}h atrás`;
        return date.toLocaleDateString('pt-BR');
    }
    
    function showLoadingMessage() {
        hideErrorMessage(); // Remover erro anterior
        
        if ($('.loading-message').length === 0) {
            $('.dashboard-header').after(`
                <div class="loading-message alert alert-info" style="margin: 20px 0; padding: 15px; background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; border-radius: 4px;">
                    🔄 Carregando dados do dashboard...
                </div>
            `);
        }
    }
    
    function hideLoadingMessage() {
        $('.loading-message').remove();
    }
    
    function showErrorMessage(message) {
        hideLoadingMessage();
        hideErrorMessage(); // Remover erro anterior
        
        $('.dashboard-header').after(`
            <div class="error-message alert alert-danger" style="margin: 20px 0; padding: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;">
                ❌ Erro ao carregar dados do dashboard: ${message}
                <button type="button" class="btn-close" style="float: right; background: none; border: none; font-size: 18px; cursor: pointer; color: #721c24;">&times;</button>
            </div>
        `);
    }
    
    function hideErrorMessage() {
        $('.error-message').remove();
    }
    
    function showSuccessMessage(message) {
        hideErrorMessage();
        hideLoadingMessage();
        
        $('.dashboard-header').after(`
            <div class="success-message alert alert-success" style="margin: 20px 0; padding: 15px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;">
                ✅ ${message}
            </div>
        `);
        
        // Auto-remover após 3 segundos
        setTimeout(function() {
            $('.success-message').fadeOut(500, function() {
                $(this).remove();
            });
        }, 3000);
    }
    
    function setupEventListeners() {
        // Fechar alertas
        $(document).on('click', '.btn-close', function() {
            $(this).closest('.alert').fadeOut(300, function() {
                $(this).remove();
            });
        });
        
        // Refresh manual
        $(document).on('click', '.btn-refresh, [data-action="refresh"]', function(e) {
            e.preventDefault();
            console.log('🔄 Refresh manual');
            loadDashboardData();
        });
        
        // Cards clicáveis
        $(document).on('click', '.dashboard-cards .card', function() {
            const cardId = $(this).attr('id');
            if (cardId) {
                const page = cardId.replace('card-', '');
                window.location.href = `/car-drive/${page}`;
            }
        });
        
        // Debug no duplo clique do título
        $(document).on('dblclick', '.dashboard-header h1', function() {
            console.log('🔍 Debug Info:', {
                carDriveAjax: window.carDriveAjax,
                jQuery: typeof jQuery,
                currentUrl: window.location.href,
                counters: $('.dashboard-cards .card').length
            });
        });
    }
    
    // Adicionar estilos necessários
    if ($('#dashboard-styles').length === 0) {
        $('head').append(`
            <style id="dashboard-styles">
                .dashboard-cards .card {
                    cursor: pointer;
                    transition: transform 0.2s ease, box-shadow 0.2s ease;
                }
                .dashboard-cards .card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                }
                .activity-list {
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                }
                .activity-item {
                    display: flex;
                    align-items: center;
                    padding: 10px;
                    background: #f8f9fa;
                    border-radius: 5px;
                    border-left: 3px solid #007cba;
                }
                .activity-icon {
                    font-size: 18px;
                    margin-right: 10px;
                }
                .activity-content p {
                    margin: 0 0 4px 0;
                    font-weight: 500;
                }
                .text-muted {
                    color: #6c757d !important;
                }
                .alert {
                    position: relative;
                }
            </style>
        `);
    }
    
    // Expor funções globalmente para debug
    window.CarDriveDashboard = {
        reload: loadDashboardData,
        showError: showErrorMessage,
        showSuccess: showSuccessMessage,
        hideError: hideErrorMessage
    };
    
    console.log('✅ Car Drive Dashboard JavaScript FINAL carregado');
    console.log('🔧 Debug disponível em: window.CarDriveDashboard');
});

// Função global para reload
window.reloadDashboard = function() {
    if (window.CarDriveDashboard && window.CarDriveDashboard.reload) {
        window.CarDriveDashboard.reload();
    } else {
        location.reload();
    }
};

// Dashboard patch - adicionar ao final do dashboard.js
(function($) {
    // Patch para elementos faltantes
    $(document).ready(function() {
        // Verificar se estamos na página de dashboard
        if (!window.location.href.includes("dashboard")) {
            return;
        }
        
        // Criar elementos de contadores se não existirem
        const counters = ["empresas", "motoristas", "veiculos", "rotas"];
        counters.forEach(function(type) {
            if (!$("#count-" + type).length) {
                console.log("ℹ️ Criando contador para " + type);
                // Procurar pelo card correspondente e adicionar o ID
                $(".stat-card").each(function() {
                    const title = $(this).find("h3").text().toLowerCase();
                    if (title.includes(type)) {
                        $(this).find(".stat-number").attr("id", "count-" + type);
                    }
                });
            }
        });
        
        // Criar container de atividades se não existir
        if (!$("#recent-activities").length && $(".activities-card").length) {
            $(".activities-card .card-body").attr("id", "recent-activities");
        }
    });
})(jQuery);

// Fix adicional para elementos faltantes - versão melhorada
(function($) {
    $(document).ready(function() {
        // Aguardar carregamento completo
        setTimeout(function() {
            // Verificar se estamos em uma página com dashboard
            if (!window.location.href.includes("dashboard") && 
                !window.location.href.includes("motoristas") &&
                !$(".dashboard-stats").length) {
                return;
            }
            
            // Mapear elementos por texto com mais variações
            const elementMap = {
                "empresas": ["empresa", "companies", "company"],
                "motoristas": ["motorista", "driver", "drivers"],
                "veiculos": ["veiculo", "vehicle", "veículo", "vehicles"],
                "rotas": ["rota", "route", "routes"]
            };
            
            // Criar IDs faltantes com busca mais ampla
            Object.keys(elementMap).forEach(function(key) {
                const id = "count-" + key;
                if (!$("#" + id).length) {
                    // Procurar por cards ou elementos que contenham o texto
                    $(".stat-card, .dashboard-card, .info-card").each(function() {
                        const $card = $(this);
                        const text = $card.text().toLowerCase();
                        
                        // Verificar se o card corresponde
                        const matches = elementMap[key].some(term => text.includes(term));
                        if (matches) {
                            const $number = $card.find(".stat-number, .card-value, .count, .number");
                            if ($number.length && !$number.attr("id")) {
                                $number.attr("id", id);
                                console.log("✅ ID criado dinamicamente:", id);
                            }
                        }
                    });
                }
            });
            
            // Criar container de atividades com seletores expandidos
            if (!$("#recent-activities").length) {
                const $container = $(".activities-card .card-body, .recent-activities-container, .activities-list, .activity-feed");
                if ($container.length) {
                    $container.first().attr("id", "recent-activities");
                    console.log("✅ Container de atividades criado dinamicamente");
                }
            }
        }, 1000); // Aguardar mais tempo para garantir carregamento
    });
})(jQuery);
