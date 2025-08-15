/**
 * Car Drive Management - Upload de Documentos
 * Implementação completa para upload de arquivos
 */

jQuery(document).ready(function($) {
    
    // Configuração do upload de documentos
    window.CarDriveUpload = {
        
        // Configurações
        config: {
            maxFileSize: 10 * 1024 * 1024, // 10MB
            allowedTypes: ['pdf', 'jpg', 'jpeg', 'png'],
            maxFiles: 10,
            ajax_url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            nonce: window.carDriveAjax?.nonce || ''
        },
        
        // Inicializar upload
        init: function() {
            this.bindEvents();
            this.loadExistingFiles();
        },
        
        // Vincular eventos
        bindEvents: function() {
            // Click na área de upload
            $(document).on('click', '.upload-area', function(e) {
                if (!$(e.target).hasClass('file-input')) {
                    $(this).find('.file-input').click();
                }
            });
            
            // Drag and drop
            $(document).on('dragover dragenter', '.upload-area', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('drag-hover');
            });
            
            $(document).on('dragleave', '.upload-area', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('drag-hover');
            });
            
            $(document).on('drop', '.upload-area', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('drag-hover');
                
                const files = e.originalEvent.dataTransfer.files;
                const container = $(this).closest('.file-upload');
                CarDriveUpload.handleFiles(files, container);
            });
            
            // Mudança no input de arquivo
            $(document).on('change', '.file-input', function() {
                const files = this.files;
                const container = $(this).closest('.file-upload');
                CarDriveUpload.handleFiles(files, container);
            });
            
            // Excluir arquivo
            $(document).on('click', '.delete-file', function(e) {
                e.preventDefault();
                const fileId = $(this).data('file-id');
                const fileItem = $(this).closest('.file-item');
                CarDriveUpload.deleteFile(fileId, fileItem);
            });
            
            // Preview de arquivo
            $(document).on('click', '.preview-file', function(e) {
                e.preventDefault();
                const fileUrl = $(this).data('file-url');
                CarDriveUpload.previewFile(fileUrl);
            });
        },
        
        // Carregar arquivos existentes
        loadExistingFiles: function() {
            $('.file-upload').each(function() {
                const container = $(this);
                const entityId = container.data('entity-id');
                const entityType = container.data('entity-type') || 'empresa';
                
                if (entityId) {
                    CarDriveUpload.loadEntityFiles(entityId, entityType, container);
                }
            });
        },
        
        // Carregar arquivos de uma entidade
        loadEntityFiles: function(entityId, entityType, container) {
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_list_documents',
                    entity_id: entityId,
                    entity_type: entityType,
                    nonce: this.config.nonce
                },
                success: function(response) {
                    if (response.success) {
                        CarDriveUpload.renderFileList(response.data, container);
                    }
                },
                error: function() {
                    console.error('Erro ao carregar arquivos');
                }
            });
        },
        
        // Processar arquivos selecionados
        handleFiles: function(files, container) {
            if (!files || files.length === 0) return;
            
            const entityId = container.data('entity-id');
            const entityType = container.data('entity-type') || 'empresa';
            
            if (!entityId) {
                this.showError('Salve o registro antes de enviar documentos', container);
                return;
            }
            
            // Validar cada arquivo
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                if (!this.validateFile(file, container)) {
                    continue;
                }
                
                this.uploadFile(file, entityId, entityType, container);
            }
        },
        
        // Validar arquivo
        validateFile: function(file, container) {
            // Verificar tamanho
            if (file.size > this.config.maxFileSize) {
                this.showError(`Arquivo "${file.name}" é muito grande. Máximo: 10MB`, container);
                return false;
            }
            
            // Verificar tipo
            const extension = file.name.split('.').pop().toLowerCase();
            if (!this.config.allowedTypes.includes(extension)) {
                this.showError(`Tipo de arquivo "${extension}" não permitido`, container);
                return false;
            }
            
            return true;
        },
        
        // Fazer upload de um arquivo
        uploadFile: function(file, entityId, entityType, container) {
            const formData = new FormData();
            formData.append('action', 'car_drive_upload_document');
            formData.append('file', file);
            formData.append('entity_id', entityId);
            formData.append('entity_type', entityType);
            formData.append('document_type', 'general');
            formData.append('nonce', this.config.nonce);
            
            // Criar item de progresso
            const progressItem = this.createProgressItem(file.name, container);
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                xhr: function() {
                    const xhr = new window.XMLHttpRequest();
                    // Upload progress
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percentage = Math.round((e.loaded / e.total) * 100);
                            progressItem.find('.progress-bar').css('width', percentage + '%');
                            progressItem.find('.progress-text').text(percentage + '%');
                        }
                    }, false);
                    return xhr;
                },
                success: function(response) {
                    progressItem.remove();
                    
                    if (response.success) {
                        CarDriveUpload.addFileToList(response.data, container);
                        CarDriveUpload.showSuccess('Arquivo enviado com sucesso', container);
                    } else {
                        CarDriveUpload.showError(response.data || 'Erro ao enviar arquivo', container);
                    }
                },
                error: function() {
                    progressItem.remove();
                    CarDriveUpload.showError('Erro de conexão ao enviar arquivo', container);
                }
            });
        },
        
        // Criar item de progresso
        createProgressItem: function(fileName, container) {
            const progressHtml = `
                <div class="file-item progress-item">
                    <div class="file-info">
                        <span class="file-name">${fileName}</span>
                        <span class="file-status">Enviando...</span>
                    </div>
                    <div class="file-progress">
                        <div class="progress-bar"></div>
                        <span class="progress-text">0%</span>
                    </div>
                </div>
            `;
            
            const progressItem = $(progressHtml);
            container.find('.uploaded-files').append(progressItem);
            return progressItem;
        },
        
        // Adicionar arquivo à lista
        addFileToList: function(fileData, container) {
            const fileHtml = `
                <div class="file-item" data-file-id="${fileData.file_id}">
                    <div class="file-icon">
                        ${this.getFileIcon(fileData.file_name)}
                    </div>
                    <div class="file-info">
                        <span class="file-name">${fileData.file_name}</span>
                        <span class="file-size">${this.formatFileSize(fileData.file_size || 0)}</span>
                    </div>
                    <div class="file-actions">
                        <button type="button" class="btn-icon preview-file" 
                                data-file-url="${fileData.file_url}" title="Visualizar">
                            👁
                        </button>
                        <button type="button" class="btn-icon delete-file" 
                                data-file-id="${fileData.file_id}" title="Excluir">
                            🗑
                        </button>
                    </div>
                </div>
            `;
            
            container.find('.uploaded-files').append(fileHtml);
        },
        
        // Renderizar lista de arquivos
        renderFileList: function(files, container) {
            const filesList = container.find('.uploaded-files');
            filesList.empty();
            
            if (files && files.length > 0) {
                files.forEach(file => {
                    this.addFileToList(file, container);
                });
            } else {
                filesList.html('<p class="no-files">Nenhum documento enviado</p>');
            }
        },
        
        // Excluir arquivo
        deleteFile: function(fileId, fileItem) {
            if (!confirm('Tem certeza que deseja excluir este arquivo?')) {
                return;
            }
            
            fileItem.addClass('deleting');
            
            $.ajax({
                url: this.config.ajax_url,
                type: 'POST',
                data: {
                    action: 'car_drive_delete_document',
                    upload_id: fileId,
                    nonce: this.config.nonce
                },
                success: function(response) {
                    if (response.success) {
                        fileItem.fadeOut(300, function() {
                            $(this).remove();
                        });
                    } else {
                        fileItem.removeClass('deleting');
                        alert('Erro ao excluir arquivo: ' + (response.data || 'Erro desconhecido'));
                    }
                },
                error: function() {
                    fileItem.removeClass('deleting');
                    alert('Erro de conexão ao excluir arquivo');
                }
            });
        },
        
        // Preview de arquivo
        previewFile: function(fileUrl) {
            window.open(fileUrl, '_blank');
        },
        
        // Obter ícone do arquivo
        getFileIcon: function(fileName) {
            const extension = fileName.split('.').pop().toLowerCase();
            
            switch (extension) {
                case 'pdf':
                    return '📄';
                case 'jpg':
                case 'jpeg':
                case 'png':
                    return '🖼';
                default:
                    return '📁';
            }
        },
        
        // Formatar tamanho do arquivo
        formatFileSize: function(bytes) {
            if (bytes === 0) return '0 B';
            
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },
        
        // Mostrar erro
        showError: function(message, container) {
            this.showMessage(message, 'error', container);
        },
        
        // Mostrar sucesso
        showSuccess: function(message, container) {
            this.showMessage(message, 'success', container);
        },
        
        // Mostrar mensagem
        showMessage: function(message, type, container) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? '✅' : '❌';
            
            // Remover alertas existentes
            container.find('.upload-alert').remove();
            
            const alert = $(`
                <div class="upload-alert ${alertClass}">
                    ${icon} ${message}
                </div>
            `);
            
            container.prepend(alert);
            
            // Auto remover após 5 segundos
            setTimeout(() => {
                alert.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 5000);
        }
    };
    
    // Inicializar quando o documento estiver pronto
    CarDriveUpload.init();
    
});

// Utility global para reinicializar upload após carregamento dinâmico
window.initCarDriveUpload = function() {
    if (window.CarDriveUpload) {
        window.CarDriveUpload.init();
    }
};