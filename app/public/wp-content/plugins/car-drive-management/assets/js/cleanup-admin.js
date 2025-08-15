/**
 * Car Drive Cleanup Admin JavaScript
 * Funcionalidades completas do widget administrativo
 */

(function($) {
    'use strict';
    
    let scanData = null;
    let isExecuting = false;
    
    // Inicialização
    $(document).ready(function() {
        initializeCleanupAdmin();
    });
    
    function initializeCleanupAdmin() {
        // Event Listeners
        $('#scan-files').on('click', handleScanFiles);
        $('#execute-cleanup').on('click', handleExecuteCleanup);
        $('#view-details').on('click', toggleDetailsPanel);
        
        // Tab switching
        $('.tab-button').on('click', function() {
            const tabId = $(this).data('tab');
            switchTab(tabId);
        });
        
        // Auto-scan inicial para o widget do dashboard
        if ($('.car-drive-cleanup-widget').length > 0) {
            initializeDashboardWidget();
        }
        
        console.log('🧹 Car Drive Cleanup Admin initialized');
    }
    
    /**
     * Escanear arquivos
     */
    function handleScanFiles() {
        const $button = $('#scan-files');
        const $executeBtn = $('#execute-cleanup');
        const $viewBtn = $('#view-details');
        
        // Reset UI
        resetUI();
        
        // Loading state
        $button.prop('disabled', true).html('🔍 Escaneando...');
        
        // AJAX Request
        $.ajax({
            url: carDriveCleanup.ajax_url,
            type: 'POST',
            data: {
                action: 'car_drive_cleanup_scan',
                nonce: carDriveCleanup.nonce
            },
            success: function(response) {
                if (response.success) {
                    scanData = response.data;
                    updateScanResults(scanData);
                    
                    // Enable buttons
                    if (scanData.total_items > 0) {
                        $executeBtn.prop('disabled', false);
                        $viewBtn.prop('disabled', false);
                    }
                    
                    showNotification('✅ Scan concluído! ' + scanData.total_items + ' itens encontrados.', 'success');
                } else {
                    showNotification('❌ Erro no scan: ' + (response.data || 'Erro desconhecido'), 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotification('❌ Erro de conexão: ' + error, 'error');
                console.error('Scan error:', error);
            },
            complete: function() {
                $button.prop('disabled', false).html('🔍 Escanear Arquivos');
            }
        });
    }
    
    /**
     * Executar limpeza
     */
    function handleExecuteCleanup() {
        if (isExecuting) return;
        
        // Confirmação
        const message = `⚠️ ATENÇÃO: Esta ação removerá ${scanData.total_items} itens (${scanData.total_size_formatted}).\n\n✅ Um backup será criado automaticamente.\n\n🧪 Teste o sistema após a limpeza.\n\nDeseja continuar?`;
        
        if (!confirm(message)) {
            return;
        }
        
        isExecuting = true;
        
        // UI Updates
        const $button = $('#execute-cleanup');
        const $progress = $('#cleanup-progress');
        const $results = $('#cleanup-results');
        const $log = $('#log-panel');
        
        $button.prop('disabled', true).html('🧹 Executando...');
        $progress.show().addClass('fade-in');
        $results.hide();
        $log.show().addClass('fade-in');
        
        // Reset progress
        $('.progress-fill').css('width', '0%');
        $('.progress-text').text('Iniciando limpeza...');
        $('#log-content').empty();
        
        // Simular progresso inicial
        animateProgress(0, 10, 'Criando backup...');
        
        setTimeout(() => {
            // AJAX Request
            $.ajax({
                url: carDriveCleanup.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_cleanup_execute',
                    nonce: carDriveCleanup.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        
                        // Finalizar progresso
                        animateProgress(90, 100, 'Finalizando...');
                        
                        setTimeout(() => {
                            // Mostrar resultados
                            displayCleanupResults(data);
                            showNotification('✅ Limpeza concluída com sucesso!', 'success');
                            
                            // Reset scan data
                            scanData = null;
                            resetUI();
                            
                        }, 1000);
                        
                    } else {
                        animateProgress(0, 0, 'Erro na execução');
                        showNotification('❌ Erro na limpeza: ' + (response.data || 'Erro desconhecido'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    animateProgress(0, 0, 'Erro de conexão');
                    showNotification('❌ Erro de conexão: ' + error, 'error');
                    console.error('Cleanup error:', error);
                },
                complete: function() {
                    isExecuting = false;
                    $button.prop('disabled', false).html('🧹 Executar Limpeza');
                }
            });
        }, 1000);
    }
    
    /**
     * Atualizar resultados do scan
     */
    function updateScanResults(data) {
        // Update cards
        $('#temp-files-count').text(data.temp_files.length);
        $('#docs-count').text(data.docs_files.length);
        $('#assets-count').text(data.asset_files.length);
        $('#total-size').text(data.total_size_formatted);
        
        // Animate cards
        $('.cleanup-card').addClass('slide-in');
        
        // Populate details
        populateFileList('temp-files-list', data.temp_files);
        populateFileList('docs-files-list', data.docs_files);
        populateFileList('assets-files-list', data.asset_files);
        populateFileList('dirs-files-list', data.directories);
    }
    
    /**
     * Popular lista de arquivos
     */
    function populateFileList(containerId, files) {
        const $container = $('#' + containerId);
        $container.empty();
        
        if (files.length === 0) {
            $container.html('<div class="file-item"><span class="file-path">Nenhum arquivo encontrado</span></div>');
            return;
        }
        
        files.forEach(function(file) {
            const $item = $('<div class="file-item"></div>');
            $item.html(`
                <span class="file-path">${file.path}</span>
                <span class="file-size">${file.size_formatted}</span>
            `);
            $container.append($item);
        });
    }
    
    /**
     * Exibir resultados da limpeza
     */
    function displayCleanupResults(data) {
        const $progress = $('#cleanup-progress');
        const $results = $('#cleanup-results');
        
        // Hide progress, show results
        $progress.hide();
        $results.show().addClass('fade-in');
        
        // Update result values
        $('#result-removed').text(data.items_removed);
        $('#result-size').text(data.size_freed_formatted);
        $('#result-backup').text(data.backup_path ? '✅ Criado' : '❌ Falhou');
        
        // Add log entries
        if (data.log && data.log.length > 0) {
            const $logContent = $('#log-content');
            data.log.forEach(function(entry) {
                $logContent.append(`<div class="log-entry success">${entry}</div>`);
            });
            
            // Auto-scroll to bottom
            $logContent.scrollTop($logContent[0].scrollHeight);
        }
    }
    
    /**
     * Animar progresso
     */
    function animateProgress(from, to, text) {
        $('.progress-text').text(text);
        
        $({ width: from }).animate({ width: to }, {
            duration: 800,
            step: function(now) {
                $('.progress-fill').css('width', now + '%');
            }
        });
    }
    
    /**
     * Toggle details panel
     */
    function toggleDetailsPanel() {
        const $panel = $('#details-panel');
        
        if ($panel.is(':visible')) {
            $panel.hide();
            $('#view-details').html('📋 Ver Detalhes');
        } else {
            $panel.show().addClass('fade-in');
            $('#view-details').html('📋 Ocultar Detalhes');
        }
    }
    
    /**
     * Switch tabs
     */
    function switchTab(tabId) {
        // Update buttons
        $('.tab-button').removeClass('active');
        $(`.tab-button[data-tab="${tabId}"]`).addClass('active');
        
        // Update panels
        $('.tab-panel').removeClass('active');
        $(`#${tabId}`).addClass('active');
    }
    
    /**
     * Reset UI
     */
    function resetUI() {
        $('#cleanup-progress').hide();
        $('#cleanup-results').hide();
        $('#details-panel').hide();
        $('#log-panel').hide();
        $('#execute-cleanup').prop('disabled', true);
        $('#view-details').prop('disabled', true).html('📋 Ver Detalhes');
        
        // Reset cards
        $('#temp-files-count, #docs-count, #assets-count, #total-size').text('-');
    }
    
    /**
     * Show notification
     */
    function showNotification(message, type) {
        const $notification = $(`
            <div class="notice notice-${type} is-dismissible">
                <p>${message}</p>
                <button type="button" class="notice-dismiss">
                    <span class="screen-reader-text">Dispensar este aviso.</span>
                </button>
            </div>
        `);
        
        $('.car-drive-cleanup-admin h1').after($notification);
        
        // Auto dismiss
        setTimeout(() => {
            $notification.fadeOut(() => $notification.remove());
        }, 5000);
        
        // Manual dismiss
        $notification.find('.notice-dismiss').on('click', function() {
            $notification.fadeOut(() => $notification.remove());
        });
    }
    
    /**
     * Initialize Dashboard Widget
     */
    function initializeDashboardWidget() {
        const $widget = $('.car-drive-cleanup-widget');
        
        if ($widget.length === 0) return;
        
        // Auto-scan for widget (já implementado no PHP, mas pode ser chamado via JS também)
        console.log('🧹 Dashboard widget initialized');
    }
    
    /**
     * Format bytes helper
     */
    function formatBytes(bytes) {
        if (bytes === 0) return '0 B';
        
        const units = ['B', 'KB', 'MB', 'GB'];
        let i = 0;
        
        while (bytes >= 1024 && i < units.length - 1) {
            bytes /= 1024;
            i++;
        }
        
        return Math.round(bytes * 100) / 100 + ' ' + units[i];
    }
    
    /**
     * Debounce helper
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Global functions for external access
    window.carDriveCleanup = {
        scan: handleScanFiles,
        execute: handleExecuteCleanup,
        reset: resetUI,
        formatBytes: formatBytes
    };
    
})(jQuery);