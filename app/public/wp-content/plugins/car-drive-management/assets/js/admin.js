/* Car Drive Management System - Admin JavaScript */
/* Version 2.0 - WordPress admin panel functionality */

jQuery(document).ready(function($) {
    
    // Admin manager object
    window.CarDriveAdmin = {
        
        // Configuration
        config: {
            ajax_url: window.carDriveAdmin?.ajax_url || ajaxurl,
            nonce: window.carDriveAdmin?.nonce || '',
            strings: window.carDriveAdmin?.strings || {}
        },
        
        // Initialize admin functionality
        init: function() {
            console.log('⚙️ Initializing Car Drive Admin...');
            
            this.initializeSystemStatus();
            this.initializeCacheManagement();
            this.initializeLogViewer();
            this.initializeBackupSystem();
            this.initializeSettings();
            this.initializeNotifications();
            this.bindGlobalEvents();
            
            console.log('✅ Admin panel initialized successfully');
        },
        
        // Initialize system status monitoring
        initializeSystemStatus: function() {
            this.loadSystemStatus();
            
            // Auto-refresh system status every 30 seconds
            setInterval(() => {
                this.loadSystemStatus();
            }, 30000);
            
            // Manual refresh button
            $('.refresh-status-btn').on('click', (e) => {
                e.preventDefault();
                this.loadSystemStatus(true);
            });
        },
        
        // Load system status data
        loadSystemStatus: function(showLoading = false) {
            if (showLoading) {
                $('.system-status-container').addClass('loading');
            }
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_get_system_status',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.renderSystemStatus(response.data);
                    }
                },
                error: () => {
                    this.showNotification('Erro ao carregar status do sistema', 'error');
                },
                complete: () => {
                    $('.system-status-container').removeClass('loading');
                }
            });
        },
        
        // Render system status
        renderSystemStatus: function(data) {
            // Update status indicators
            $('.status-php-version').text(data.php_version);
            $('.status-wp-version').text(data.wp_version);
            $('.status-plugin-version').text(data.plugin_version);
            $('.status-db-version').text(data.db_version);
            
            // Update database stats
            $('.db-total-records').text(data.database.total_records.toLocaleString());
            $('.db-total-size').text(data.database.total_size);
            $('.db-last-backup').text(data.database.last_backup || 'Nunca');
            
            // Update performance metrics
            $('.memory-usage').text(data.performance.memory_usage);
            $('.memory-limit').text(data.performance.memory_limit);
            $('.memory-percentage').css('width', data.performance.memory_percentage + '%');
            
            // Update error counts
            $('.error-count-24h').text(data.errors.last_24h);
            $('.error-count-7d').text(data.errors.last_7d);
            $('.error-rate').text(data.errors.error_rate + '%');
            
            // Update cache stats
            if (data.cache) {
                $('.cache-total-items').text(data.cache.total_items);
                $('.cache-active-items').text(data.cache.active_items);
                $('.cache-expired-items').text(data.cache.expired_items);
            }
            
            // Update last refresh time
            $('.last-refresh-time').text(new Date().toLocaleTimeString());
        },
        
        // Initialize cache management
        initializeCacheManagement: function() {
            // Clear all cache
            $('.clear-all-cache-btn').on('click', (e) => {
                e.preventDefault();
                this.clearCache('all');
            });
            
            // Clear specific cache types
            $('.clear-cache-btn').on('click', (e) => {
                e.preventDefault();
                const cacheType = $(e.target).data('cache-type');
                this.clearCache(cacheType);
            });
            
            // Optimize database
            $('.optimize-database-btn').on('click', (e) => {
                e.preventDefault();
                this.optimizeDatabase();
            });
            
            // Preload cache
            $('.preload-cache-btn').on('click', (e) => {
                e.preventDefault();
                this.preloadCache();
            });
        },
        
        // Clear cache
        clearCache: function(type = 'all') {
            const button = type === 'all' ? $('.clear-all-cache-btn') : $(`.clear-cache-btn[data-cache-type="${type}"]`);
            const originalText = button.text();
            
            button.prop('disabled', true).text('Limpando...');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_clear_cache',
                    cache_type: type,
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification(this.config.strings.cache_cleared || 'Cache limpo com sucesso', 'success');
                        this.loadSystemStatus();
                    } else {
                        this.showNotification('Erro ao limpar cache: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao limpar cache', 'error');
                },
                complete: () => {
                    button.prop('disabled', false).text(originalText);
                }
            });
        },
        
        // Optimize database
        optimizeDatabase: function() {
            const button = $('.optimize-database-btn');
            const originalText = button.text();
            
            button.prop('disabled', true).text('Otimizando...');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_optimize_database',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification('Banco de dados otimizado com sucesso', 'success');
                        this.loadSystemStatus();
                    } else {
                        this.showNotification('Erro ao otimizar banco: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao otimizar banco', 'error');
                },
                complete: () => {
                    button.prop('disabled', false).text(originalText);
                }
            });
        },
        
        // Preload cache
        preloadCache: function() {
            const button = $('.preload-cache-btn');
            const originalText = button.text();
            
            button.prop('disabled', true).text('Carregando...');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_preload_cache',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification('Cache pré-carregado com sucesso', 'success');
                        this.loadSystemStatus();
                    } else {
                        this.showNotification('Erro ao pré-carregar cache: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao pré-carregar cache', 'error');
                },
                complete: () => {
                    button.prop('disabled', false).text(originalText);
                }
            });
        },
        
        // Initialize log viewer
        initializeLogViewer: function() {
            // Load logs on page load
            this.loadLogs();
            
            // Refresh logs button
            $('.refresh-logs-btn').on('click', (e) => {
                e.preventDefault();
                this.loadLogs();
            });
            
            // Clear logs button
            $('.clear-logs-btn').on('click', (e) => {
                e.preventDefault();
                this.clearLogs();
            });
            
            // Log level filter
            $('.log-level-filter').on('change', (e) => {
                const level = $(e.target).val();
                this.filterLogs(level);
            });
            
            // Export logs button
            $('.export-logs-btn').on('click', (e) => {
                e.preventDefault();
                this.exportLogs();
            });
            
            // Auto-refresh logs every 10 seconds if enabled
            if ($('.auto-refresh-logs').is(':checked')) {
                this.startLogAutoRefresh();
            }
            
            $('.auto-refresh-logs').on('change', (e) => {
                if ($(e.target).is(':checked')) {
                    this.startLogAutoRefresh();
                } else {
                    this.stopLogAutoRefresh();
                }
            });
        },
        
        // Load logs
        loadLogs: function(level = '') {
            $('.log-viewer-container').addClass('loading');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_get_logs',
                    level: level,
                    limit: 100,
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.renderLogs(response.data);
                    } else {
                        this.showNotification('Erro ao carregar logs: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao carregar logs', 'error');
                },
                complete: () => {
                    $('.log-viewer-container').removeClass('loading');
                }
            });
        },
        
        // Render logs
        renderLogs: function(logs) {
            const container = $('.log-entries');
            container.empty();
            
            if (!logs || logs.length === 0) {
                container.append('<div class="no-logs">Nenhum log encontrado</div>');
                return;
            }
            
            logs.forEach((log, index) => {
                const logEntry = $(`
                    <div class="log-entry log-level-${log.level.toLowerCase()}" style="opacity: 0; transform: translateY(10px);">
                        <div class="log-meta">
                            <span class="log-level level-${log.level.toLowerCase()}">${log.level.toUpperCase()}</span>
                            <span class="log-timestamp">${log.timestamp}</span>
                            <span class="log-user">User: ${log.user_id || 'System'}</span>
                        </div>
                        <div class="log-message">${this.escapeHtml(log.message)}</div>
                        ${log.context ? `<div class="log-context"><pre>${this.escapeHtml(JSON.stringify(JSON.parse(log.context), null, 2))}</pre></div>` : ''}
                    </div>
                `);
                
                container.append(logEntry);
                
                // Animate entry
                setTimeout(() => {
                    logEntry.css({
                        opacity: 1,
                        transform: 'translateY(0)'
                    });
                }, index * 50);
            });
            
            // Update log count
            $('.total-logs-count').text(logs.length);
        },
        
        // Filter logs by level
        filterLogs: function(level) {
            if (level === '') {
                $('.log-entry').show();
            } else {
                $('.log-entry').hide();
                $(`.log-entry.log-level-${level.toLowerCase()}`).show();
            }
        },
        
        // Clear logs
        clearLogs: function() {
            if (!confirm('Tem certeza que deseja limpar todos os logs? Esta ação não pode ser desfeita.')) {
                return;
            }
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_clear_logs',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification('Logs limpos com sucesso', 'success');
                        this.loadLogs();
                    } else {
                        this.showNotification('Erro ao limpar logs: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao limpar logs', 'error');
                }
            });
        },
        
        // Export logs
        exportLogs: function() {
            window.location.href = this.config.ajax_url + '?action=car_drive_export_logs&nonce=' + this.config.nonce;
        },
        
        // Start log auto-refresh
        startLogAutoRefresh: function() {
            this.logRefreshInterval = setInterval(() => {
                this.loadLogs($('.log-level-filter').val());
            }, 10000);
        },
        
        // Stop log auto-refresh
        stopLogAutoRefresh: function() {
            if (this.logRefreshInterval) {
                clearInterval(this.logRefreshInterval);
                this.logRefreshInterval = null;
            }
        },
        
        // Initialize backup system
        initializeBackupSystem: function() {
            // Load backup list
            this.loadBackupList();
            
            // Refresh backup list
            $('.refresh-backups-btn').on('click', (e) => {
                e.preventDefault();
                this.loadBackupList();
            });
            
            // Test backup creation
            $('.test-backup-btn').on('click', (e) => {
                e.preventDefault();
                this.createTestBackup();
            });
            
            // Cleanup old backups
            $('.cleanup-backups-btn').on('click', (e) => {
                e.preventDefault();
                this.cleanupOldBackups();
            });
        },
        
        // Load backup list
        loadBackupList: function() {
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_get_backup_list',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.renderBackupList(response.data);
                    }
                },
                error: () => {
                    this.showNotification('Erro ao carregar lista de backups', 'error');
                }
            });
        },
        
        // Render backup list
        renderBackupList: function(backups) {
            const container = $('.backup-summary');
            
            if (!backups || backups.length === 0) {
                container.html('<p>Nenhum backup encontrado</p>');
                return;
            }
            
            const latestBackup = backups[0];
            const totalSize = backups.reduce((sum, backup) => sum + (backup.size_bytes || 0), 0);
            
            container.html(`
                <div class="backup-stats">
                    <div class="backup-stat">
                        <strong>Total de Backups:</strong> ${backups.length}
                    </div>
                    <div class="backup-stat">
                        <strong>Último Backup:</strong> ${latestBackup.date}
                    </div>
                    <div class="backup-stat">
                        <strong>Tamanho Total:</strong> ${this.formatBytes(totalSize)}
                    </div>
                </div>
            `);
        },
        
        // Create test backup
        createTestBackup: function() {
            const button = $('.test-backup-btn');
            const originalText = button.text();
            
            button.prop('disabled', true).text('Criando...');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_create_test_backup',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification('Backup de teste criado com sucesso', 'success');
                        this.loadBackupList();
                    } else {
                        this.showNotification('Erro ao criar backup: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao criar backup', 'error');
                },
                complete: () => {
                    button.prop('disabled', false).text(originalText);
                }
            });
        },
        
        // Cleanup old backups
        cleanupOldBackups: function() {
            if (!confirm('Tem certeza que deseja limpar backups antigos?')) {
                return;
            }
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_cleanup_backups',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification(`${response.data.cleaned} backups removidos`, 'success');
                        this.loadBackupList();
                    } else {
                        this.showNotification('Erro ao limpar backups: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao limpar backups', 'error');
                }
            });
        },
        
        // Initialize settings
        initializeSettings: function() {
            // Save settings
            $('.car-drive-settings-form').on('submit', (e) => {
                e.preventDefault();
                this.saveSettings($(e.target));
            });
            
            // Reset settings
            $('.reset-settings-btn').on('click', (e) => {
                e.preventDefault();
                this.resetSettings();
            });
            
            // Import/Export settings
            $('.export-settings-btn').on('click', (e) => {
                e.preventDefault();
                this.exportSettings();
            });
            
            $('.import-settings-btn').on('click', (e) => {
                e.preventDefault();
                this.importSettings();
            });
            
            // Test connection buttons
            $('.test-database-btn').on('click', (e) => {
                e.preventDefault();
                this.testDatabaseConnection();
            });
            
            $('.test-email-btn').on('click', (e) => {
                e.preventDefault();
                this.testEmailSettings();
            });
        },
        
        // Save settings
        saveSettings: function(form) {
            const button = form.find('input[type="submit"], button[type="submit"]');
            const originalText = button.text();
            
            button.prop('disabled', true).text('Salvando...');
            
            const formData = new FormData(form[0]);
            formData.append('action', 'car_drive_save_settings');
            formData.append('nonce', this.config.nonce);
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: (response) => {
                    if (response.success) {
                        this.showNotification('Configurações salvas com sucesso', 'success');
                    } else {
                        this.showNotification('Erro ao salvar: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro de conexão ao salvar configurações', 'error');
                },
                complete: () => {
                    button.prop('disabled', false).text(originalText);
                }
            });
        },
        
        // Test database connection
        testDatabaseConnection: function() {
            const button = $('.test-database-btn');
            const originalText = button.text();
            
            button.prop('disabled', true).text('Testando...');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_test_database',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification('Conexão com banco de dados OK', 'success');
                    } else {
                        this.showNotification('Erro na conexão: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro ao testar conexão', 'error');
                },
                complete: () => {
                    button.prop('disabled', false).text(originalText);
                }
            });
        },
        
        // Test email settings
        testEmailSettings: function() {
            const button = $('.test-email-btn');
            const originalText = button.text();
            
            button.prop('disabled', true).text('Enviando...');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_test_email',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotification('E-mail de teste enviado com sucesso', 'success');
                    } else {
                        this.showNotification('Erro ao enviar e-mail: ' + response.data, 'error');
                    }
                },
                error: () => {
                    this.showNotification('Erro ao testar e-mail', 'error');
                },
                complete: () => {
                    button.prop('disabled', false).text(originalText);
                }
            });
        },
        
        // Initialize notifications
        initializeNotifications: function() {
            // Check for admin notifications
            this.checkAdminNotifications();
            
            // Dismiss notification
            $(document).on('click', '.admin-notification .notice-dismiss', (e) => {
                const notification = $(e.target).closest('.admin-notification');
                const notificationId = notification.data('id');
                
                if (notificationId) {
                    this.dismissNotification(notificationId);
                }
                
                notification.fadeOut();
            });
        },
        
        // Check for admin notifications
        checkAdminNotifications: function() {
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_get_admin_notifications',
                    nonce: this.config.nonce
                },
                success: (response) => {
                    if (response.success && response.data.length > 0) {
                        this.renderAdminNotifications(response.data);
                    }
                }
            });
        },
        
        // Render admin notifications
        renderAdminNotifications: function(notifications) {
            const container = $('.car-drive-admin-notifications');
            
            if (!container.length) {
                return;
            }
            
            notifications.forEach(notification => {
                const notificationHtml = `
                    <div class="admin-notification notice notice-${notification.type}" data-id="${notification.id}">
                        <p><strong>${notification.title}</strong></p>
                        <p>${notification.message}</p>
                        <button type="button" class="notice-dismiss">
                            <span class="screen-reader-text">Dispensar esta notificação.</span>
                        </button>
                    </div>
                `;
                
                container.append(notificationHtml);
            });
        },
        
        // Dismiss notification
        dismissNotification: function(notificationId) {
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_dismiss_notification',
                    notification_id: notificationId,
                    nonce: this.config.nonce
                }
            });
        },
        
        // Global event bindings
        bindGlobalEvents: function() {
            // Confirm delete buttons
            $(document).on('click', '.confirm-delete', (e) => {
                const message = $(e.target).data('confirm-message') || 'Tem certeza que deseja excluir este item?';
                
                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            });
            
            // Copy to clipboard buttons
            $(document).on('click', '.copy-to-clipboard', (e) => {
                e.preventDefault();
                
                const text = $(e.target).data('copy-text') || $(e.target).text();
                
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text).then(() => {
                        this.showNotification('Copiado para a área de transferência', 'success');
                    });
                } else {
                    // Fallback for older browsers
                    const textArea = document.createElement('textarea');
                    textArea.value = text;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    
                    this.showNotification('Copiado para a área de transferência', 'success');
                }
            });
            
            // Toggle sections
            $(document).on('click', '.toggle-section', (e) => {
                e.preventDefault();
                
                const target = $($(e.target).data('target'));
                target.slideToggle();
                
                const icon = $(e.target).find('.toggle-icon');
                if (icon.length) {
                    icon.toggleClass('dashicons-arrow-down dashicons-arrow-up');
                }
            });
            
            // Auto-save forms
            $('.auto-save-form input, .auto-save-form select, .auto-save-form textarea').on('change', (e) => {
                const form = $(e.target).closest('form');
                
                if (form.hasClass('auto-save-form')) {
                    clearTimeout(form.data('save-timeout'));
                    
                    const timeout = setTimeout(() => {
                        this.saveSettings(form);
                    }, 2000);
                    
                    form.data('save-timeout', timeout);
                }
            });
        },
        
        // Utility functions
        showNotification: function(message, type = 'info') {
            const notificationClass = type === 'error' ? 'notice-error' : 
                                    type === 'success' ? 'notice-success' : 
                                    type === 'warning' ? 'notice-warning' : 'notice-info';
            
            const notification = $(`
                <div class="notice ${notificationClass} is-dismissible admin-notification-temp">
                    <p>${message}</p>
                    <button type="button" class="notice-dismiss">
                        <span class="screen-reader-text">Dispensar esta notificação.</span>
                    </button>
                </div>
            `);
            
            $('.car-drive-admin-page').prepend(notification);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                notification.fadeOut(() => {
                    notification.remove();
                });
            }, 5000);
            
            // Bind dismiss button
            notification.find('.notice-dismiss').on('click', () => {
                notification.fadeOut(() => {
                    notification.remove();
                });
            });
        },
        
        formatBytes: function(bytes) {
            if (bytes === 0) return '0 Bytes';
            
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },
        
        escapeHtml: function(text) {
            if (!text) return '';
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        },
        
        // Cleanup function
        destroy: function() {
            // Clear intervals
            if (this.logRefreshInterval) {
                clearInterval(this.logRefreshInterval);
            }
            
            // Clear timeouts
            $('.auto-save-form').each(function() {
                const timeout = $(this).data('save-timeout');
                if (timeout) {
                    clearTimeout(timeout);
                }
            });
            
            console.log('🗑️ Admin cleanup completed');
        }
    };
    
    // Initialize admin panel if we're on Car Drive admin pages
    if ($('.car-drive-admin-page').length) {
        window.CarDriveAdmin.init();
        
        // Cleanup on page unload
        $(window).on('beforeunload', function() {
            window.CarDriveAdmin.destroy();
        });
    }
    
    // Enhanced WordPress admin integration
    if (window.pagenow && window.pagenow.indexOf('car-drive') !== -1) {
        // Add Car Drive specific admin styles
        $('body').addClass('car-drive-admin');
        
        // Enhance WordPress notices
        $('.notice').addClass('car-drive-notice');
        
        // Add tooltips to help text
        $('.description').each(function() {
            const text = $(this).text();
            if (text.length > 50) {
                $(this).attr('title', text).addClass('admin-tooltip');
            }
        });
    }
    
    // Global admin utilities
    window.CarDriveAdminUtils = {
        showLoading: function(element, message = 'Carregando...') {
            const spinner = $('<span class="spinner is-active" style="float: none; margin-left: 10px;"></span>');
            element.append(spinner);
            
            if (message !== 'Carregando...') {
                element.append(`<span class="loading-message">${message}</span>`);
            }
        },
        
        hideLoading: function(element) {
            element.find('.spinner, .loading-message').remove();
        },
        
        confirmAction: function(message, callback) {
            if (confirm(message)) {
                callback();
            }
        }
    };
    
    console.log('⚙️ Car Drive Admin JavaScript loaded successfully');
    
});
