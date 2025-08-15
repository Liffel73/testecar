<?php
$empresa_id = get_query_var('car_drive_id');

if (empty($empresa_id)) {
    wp_die('ID da empresa não informado');
}

global $wpdb;
$table_name = $wpdb->prefix . 'car_drive_empresas';
$empresa = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $empresa_id));

if (!$empresa) {
    wp_die('Empresa não encontrada');
}

// Get related data with proper error handling
$motoristas_count = 0;
$veiculos_count = 0;
$rotas_count = 0;

try {
    // Count motoristas
    $table_motoristas = $wpdb->prefix . 'car_drive_motoristas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_motoristas'") === $table_motoristas) {
        $motoristas_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_motoristas WHERE empresa_id = %d AND ativo = 1",
            $empresa_id
        ));
    }
    
    // Count veículos - corrigido o campo status para ativo
    $table_veiculos = $wpdb->prefix . 'car_drive_veiculos';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_veiculos'") === $table_veiculos) {
        $veiculos_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_veiculos WHERE empresa_id = %d AND ativo = 1",
            $empresa_id
        ));
    }
    
    // Count rotas - usando todas as rotas ativas (sem filtro de empresa por enquanto)
    $table_rotas = $wpdb->prefix . 'car_drive_rotas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
        $rotas_count = $wpdb->get_var("SELECT COUNT(*) FROM $table_rotas WHERE ativo = 1");
    }
    
} catch (Exception $e) {
    // Se houver erro, manter os contadores em 0
    error_log('Erro ao contar registros relacionados: ' . $e->getMessage());
}
?>

<div class="car-drive-view-wrapper clearfix">
<div class="car-drive-empresas">
    <div class="page-header">
        <h1><?php echo esc_html($empresa->nome_fantasia); ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/empresas/edit/' . $empresa->id); ?>" class="btn btn-warning">
                <i class="icon-edit"></i> EDITAR
            </a>
            <a href="<?php echo home_url('/car-drive/empresas'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> VOLTAR
            </a>
        </div>
    </div>
    
    <!-- Status Badge -->
    <div class="status-header">
        <span class="badge <?php echo $empresa->ativo ? 'badge-success' : 'badge-danger'; ?>" id="status-badge">
            <?php echo $empresa->ativo ? '✅ Ativa' : '❌ Inativa'; ?>
        </span>
        <div class="status-actions">
            <button onclick="toggleEmpresaStatus(<?php echo $empresa->id; ?>, <?php echo $empresa->ativo ? 0 : 1; ?>)" 
                    class="btn btn-sm <?php echo $empresa->ativo ? 'btn-warning' : 'btn-success'; ?>" 
                    id="toggle-status-btn"
                    title="<?php echo $empresa->ativo ? 'Desativar empresa' : 'Ativar empresa'; ?>">
                <i class="icon-toggle"></i> <?php echo $empresa->ativo ? 'Desativar' : 'Ativar'; ?>
            </button>
        </div>
        <small class="text-muted">
            Criada em <?php echo date('d/m/Y \à\s H:i', strtotime($empresa->created_at)); ?>
        </small>
    </div>
    
    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="stat-item">
            <h3><?php echo intval($motoristas_count); ?></h3>
            <p>MOTORISTAS</p>
        </div>
        <div class="stat-item">
            <h3><?php echo intval($veiculos_count); ?></h3>
            <p>VEÍCULOS</p>
        </div>
        <div class="stat-item">
            <h3><?php echo intval($rotas_count); ?></h3>
            <p>ROTAS</p>
        </div>
    </div>
    
    <div class="content-row">
        <div class="content-col-8">
            <!-- Dados da Empresa -->
            <div class="card">
                <div class="card-header">
                    <h3>Dados da Empresa</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Razão Social:</label>
                            <span><?php echo esc_html($empresa->razao_social); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Nome Fantasia:</label>
                            <span><?php echo esc_html($empresa->nome_fantasia); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>CNPJ:</label>
                            <span><?php echo esc_html($empresa->cnpj); ?></span>
                        </div>
                        
                        <?php if (!empty($empresa->inscricao_estadual)): ?>
                        <div class="info-item">
                            <label>Inscrição Estadual:</label>
                            <span><?php echo esc_html($empresa->inscricao_estadual); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Contato -->
            <div class="card">
                <div class="card-header">
                    <h3>Informações de Contato</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Telefone:</label>
                            <span>
                                <?php if (!empty($empresa->telefone)): ?>
                                    <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $empresa->telefone); ?>">
                                        <?php echo esc_html($empresa->telefone); ?>
                                    </a>
                                <?php else: ?>
                                    <em>Não informado</em>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <label>E-mail:</label>
                            <span>
                                <?php if (!empty($empresa->email)): ?>
                                    <a href="mailto:<?php echo esc_attr($empresa->email); ?>">
                                        <?php echo esc_html($empresa->email); ?>
                                    </a>
                                <?php else: ?>
                                    <em>Não informado</em>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Endereço -->
            <?php if (!empty($empresa->endereco) || !empty($empresa->cidade)): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Endereço</h3>
                </div>
                <div class="card-body">
                    <div class="address-info">
                        <?php if (!empty($empresa->endereco)): ?>
                        <p>
                            <?php echo esc_html($empresa->endereco); ?>
                            <?php if (!empty($empresa->numero)): ?>
                                , <?php echo esc_html($empresa->numero); ?>
                            <?php endif; ?>
                            <?php if (!empty($empresa->complemento)): ?>
                                - <?php echo esc_html($empresa->complemento); ?>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($empresa->bairro) || !empty($empresa->cidade)): ?>
                        <p>
                            <?php if (!empty($empresa->bairro)): ?>
                                <?php echo esc_html($empresa->bairro); ?>
                                <?php if (!empty($empresa->cidade)): ?> - <?php endif; ?>
                            <?php endif; ?>
                            <?php if (!empty($empresa->cidade)): ?>
                                <?php echo esc_html($empresa->cidade); ?>
                                <?php if (!empty($empresa->estado)): ?>/<?php echo esc_html($empresa->estado); ?><?php endif; ?>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($empresa->cep)): ?>
                        <p>CEP: <?php echo esc_html($empresa->cep); ?></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($empresa->endereco) && !empty($empresa->cidade)): ?>
                        <div class="address-actions">
                            <a href="https://www.google.com/maps/search/?api=1&query=<?php 
                                echo urlencode($empresa->endereco . ', ' . $empresa->numero . ', ' . $empresa->bairro . ', ' . $empresa->cidade . '/' . $empresa->estado); 
                            ?>" target="_blank" class="btn btn-sm btn-info">
                                <i class="icon-map"></i> Ver no Mapa
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Documentos -->
            <div class="card documents-card">
                <div class="card-header">
                    <h3>📁 Documentos</h3>
                    <div class="documents-actions">
                        <a href="<?php echo home_url('/car-drive/empresas/edit/' . $empresa->id); ?>" class="btn btn-sm btn-primary">
                            <i class="icon-upload"></i> Gerenciar Documentos
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="documents-gallery" data-entity-id="<?php echo $empresa->id; ?>" data-entity-type="empresa">
                        <div class="loading-documents">
                            <div class="spinner"></div>
                            <p>Carregando documentos...</p>
                        </div>
                        <div class="documents-grid">
                            <!-- Documentos serão carregados via JavaScript -->
                        </div>
                        <div class="no-documents" style="display: none;">
                            <div class="empty-state">
                                <i class="icon-folder-empty"></i>
                                <h4>Nenhum documento enviado</h4>
                                <p>Clique em "Gerenciar Documentos" para fazer upload de arquivos.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($empresa->horario_funcionamento)): ?>
            <!-- Horário de Funcionamento -->
            <div class="card">
                <div class="card-header">
                    <h3>Horário de Funcionamento</h3>
                </div>
                <div class="card-body">
                    <div class="working-hours">
                        <?php echo nl2br(esc_html($empresa->horario_funcionamento)); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="content-col-4">
            <!-- Ações Rápidas -->
            <div class="card quick-actions-card">
                <div class="card-header">
                    <h3>Ações Rápidas</h3>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="<?php echo home_url('/car-drive/motoristas'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-user"></i> VER MOTORISTAS
                            <span class="count-badge"><?php echo intval($motoristas_count); ?></span>
                        </a>
                        
                        <a href="<?php echo home_url('/car-drive/veiculos'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-car"></i> VER VEÍCULOS
                            <span class="count-badge"><?php echo intval($veiculos_count); ?></span>
                        </a>
                        
                        <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-route"></i> VER ROTAS
                            <span class="count-badge"><?php echo intval($rotas_count); ?></span>
                        </a>
                        
                        <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-document"></i> VER ORÇAMENTOS
                            <span class="count-badge">0</span>
                        </a>
                        
                        <hr>
                        
                        <a href="<?php echo home_url('/car-drive/motoristas/create'); ?>" class="btn btn-success">
                            <i class="icon-plus"></i> NOVO MOTORISTA
                        </a>
                        
                        <a href="<?php echo home_url('/car-drive/veiculos/create'); ?>" class="btn btn-success">
                            <i class="icon-plus"></i> NOVO VEÍCULO
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Informações do Sistema -->
            <div class="card">
                <div class="card-header">
                    <h3>Informações do Sistema</h3>
                </div>
                <div class="card-body">
                    <div class="system-info">
                        <div class="info-item">
                            <label>ID:</label>
                            <span><?php echo $empresa->id; ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Criada em:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($empresa->created_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Última atualização:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($empresa->updated_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Status:</label>
                            <span class="<?php echo $empresa->ativo ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $empresa->ativo ? 'Ativa' : 'Inativa'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<style>
/* Cor azul para o terceiro stat (ROTAS) */
.quick-stats .stat-item:nth-child(3) {
    background: linear-gradient(135deg, #56CCF2 0%, #2F80ED 100%);
}

/* === GALERIA DE DOCUMENTOS === */
.documents-card .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

/* === STATUS HEADER === */
.status-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    flex-wrap: wrap;
}

.status-actions {
    display: flex;
    gap: 0.5rem;
}

.badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.badge-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.badge-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover:not(:disabled) {
    background: #218838;
    transform: translateY(-1px);
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover:not(:disabled) {
    background: #e0a800;
    transform: translateY(-1px);
}

/* Responsivo para status header */
@media (max-width: 768px) {
    .status-header {
        flex-direction: column;
        align-items: stretch;
        gap: 0.75rem;
    }
    
    .status-actions {
        justify-content: center;
    }
}

/* Ícones */
.icon-toggle::before { content: "🔄"; }

/* Mensagens de status */
.status-message {
    margin: 1rem 0;
    padding: 0.75rem 1rem;
    border-radius: 0.375rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.documents-actions {
    display: flex;
    gap: 0.5rem;
}

.documents-gallery {
    position: relative;
    min-height: 100px;
}

/* Loading State */
.loading-documents {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    text-align: center;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #007cba;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 1rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Documents Grid */
.documents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

/* Document Item */
.document-item {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
}

.document-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border-color: #007cba;
}

/* Document Preview */
.document-preview {
    width: 100%;
    height: 120px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.document-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.document-item:hover .document-preview img {
    transform: scale(1.05);
}

.document-preview .file-icon {
    font-size: 3rem;
    color: #6c757d;
    opacity: 0.7;
}

/* File Type Icons */
.file-icon.pdf {
    color: #dc3545;
}

.file-icon.image {
    color: #28a745;
}

.file-icon.document {
    color: #007cba;
}

/* Document Info */
.document-info {
    padding: 0.75rem;
    background: white;
}

.document-name {
    font-weight: 500;
    font-size: 0.875rem;
    color: #495057;
    margin-bottom: 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.document-meta {
    font-size: 0.75rem;
    color: #6c757d;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.document-size {
    background: #f8f9fa;
    padding: 0.125rem 0.375rem;
    border-radius: 4px;
    font-size: 0.7rem;
}

/* Document Actions Overlay */
.document-actions {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    display: flex;
    gap: 0.25rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.document-item:hover .document-actions {
    opacity: 1;
}

.action-btn {
    width: 28px;
    height: 28px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.action-btn.preview {
    background: rgba(0, 124, 186, 0.9);
    color: white;
}

.action-btn.preview:hover {
    background: #007cba;
}

.action-btn.download {
    background: rgba(40, 167, 69, 0.9);
    color: white;
}

.action-btn.download:hover {
    background: #28a745;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #6c757d;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state h4 {
    margin-bottom: 0.5rem;
    color: #495057;
}

.empty-state p {
    margin-bottom: 0;
    font-size: 0.875rem;
}

/* Responsive */
@media (max-width: 768px) {
    .documents-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 0.75rem;
    }
    
    .document-preview {
        height: 100px;
    }
    
    .document-info {
        padding: 0.5rem;
    }
    
    .documents-card .card-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .documents-actions {
        justify-content: center;
    }
}

/* Image Modal (para preview em tela cheia) */
.image-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
}

.image-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-modal img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}

.image-modal .close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

.image-modal .close:hover {
    color: #ccc;
}

/* Ícones emoji para compatibilidade */
.icon-folder-empty::before { content: "📁"; }
.icon-upload::before { content: "📤"; }
</style>

<script>
// Adicionar funcionalidade de filtro nas ações rápidas
document.addEventListener('DOMContentLoaded', function() {
    // Adicionar empresa_id como parâmetro nos links quando necessário
    const empresaId = <?php echo $empresa->id; ?>;
    
    // Interceptar cliques nos botões de ação rápida para adicionar filtros
    document.querySelectorAll('.action-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.includes('/motoristas') || href.includes('/veiculos')) {
                e.preventDefault();
                window.location.href = href + '?empresa=' + empresaId;
            }
        });
    });
    
    // === GALERIA DE DOCUMENTOS ===
    const documentsGallery = document.querySelector('.documents-gallery');
    if (documentsGallery) {
        loadDocuments();
    }
    
    // Função para carregar documentos
    function loadDocuments() {
        const entityId = documentsGallery.dataset.entityId;
        const entityType = documentsGallery.dataset.entityType;
        
        // Mostrar loading
        showLoading();
        
        // Fazer requisição AJAX
        jQuery.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_list_documents',
                entity_id: entityId,
                entity_type: entityType,
                nonce: window.carDriveAjax?.nonce || ''
            },
            success: function(response) {
                if (response.success) {
                    renderDocuments(response.data);
                } else {
                    showError('Erro ao carregar documentos: ' + (response.data || 'Erro desconhecido'));
                }
            },
            error: function() {
                showError('Erro de conexão ao carregar documentos');
            }
        });
    }
    
    // Função para mostrar loading
    function showLoading() {
        const loading = documentsGallery.querySelector('.loading-documents');
        const grid = documentsGallery.querySelector('.documents-grid');
        const noDocuments = documentsGallery.querySelector('.no-documents');
        
        loading.style.display = 'flex';
        grid.style.display = 'none';
        noDocuments.style.display = 'none';
    }
    
    // Função para renderizar documentos
    function renderDocuments(documents) {
        const loading = documentsGallery.querySelector('.loading-documents');
        const grid = documentsGallery.querySelector('.documents-grid');
        const noDocuments = documentsGallery.querySelector('.no-documents');
        
        loading.style.display = 'none';
        
        if (!documents || documents.length === 0) {
            grid.style.display = 'none';
            noDocuments.style.display = 'block';
            return;
        }
        
        // Limpar grid
        grid.innerHTML = '';
        
        // Renderizar cada documento
        documents.forEach(function(doc) {
            const docElement = createDocumentElement(doc);
            grid.appendChild(docElement);
        });
        
        grid.style.display = 'grid';
        noDocuments.style.display = 'none';
    }
    
    // Função para criar elemento do documento
    function createDocumentElement(doc) {
        const div = document.createElement('div');
        div.className = 'document-item';
        div.dataset.fileId = doc.id;
        
        const isImage = isImageFile(doc.file_name);
        const isPdf = isPdfFile(doc.file_name);
        
        let previewContent = '';
        if (isImage) {
            previewContent = `<img src="${doc.file_url}" alt="${doc.file_name}" loading="lazy">`;
        } else {
            const iconClass = isPdf ? 'pdf' : 'document';
            const iconSymbol = isPdf ? '📄' : '📁';
            previewContent = `<div class="file-icon ${iconClass}">${iconSymbol}</div>`;
        }
        
        div.innerHTML = `
            <div class="document-preview">
                ${previewContent}
                <div class="document-actions">
                    <button class="action-btn preview" title="Visualizar" onclick="previewDocument('${doc.file_url}', '${doc.file_name}', ${isImage})">
                        👁
                    </button>
                    <button class="action-btn download" title="Download" onclick="downloadDocument('${doc.file_url}', '${doc.file_name}')">
                        💾
                    </button>
                </div>
            </div>
            <div class="document-info">
                <div class="document-name" title="${doc.file_name}">${doc.file_name}</div>
                <div class="document-meta">
                    <span class="document-size">${doc.file_size || '0 B'}</span>
                    <span class="document-date">${formatDate(doc.uploaded_date)}</span>
                </div>
            </div>
        `;
        
        // Adicionar click para preview em imagens
        if (isImage) {
            const img = div.querySelector('img');
            if (img) {
                img.addEventListener('click', function() {
                    showImageModal(doc.file_url, doc.file_name);
                });
            }
        }
        
        return div;
    }
    
    // Função para mostrar erro
    function showError(message) {
        const loading = documentsGallery.querySelector('.loading-documents');
        const grid = documentsGallery.querySelector('.documents-grid');
        const noDocuments = documentsGallery.querySelector('.no-documents');
        
        loading.style.display = 'none';
        grid.style.display = 'none';
        noDocuments.style.display = 'block';
        
        // Atualizar mensagem de erro
        const emptyState = noDocuments.querySelector('.empty-state');
        emptyState.innerHTML = `
            <i class="icon-error">⚠️</i>
            <h4>Erro ao carregar documentos</h4>
            <p>${message}</p>
            <button onclick="location.reload()" class="btn btn-sm btn-primary mt-2">Tentar Novamente</button>
        `;
    }
    
    // Funções utilitárias
    function isImageFile(filename) {
        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        const extension = filename.split('.').pop().toLowerCase();
        return imageExtensions.includes(extension);
    }
    
    function isPdfFile(filename) {
        return filename.toLowerCase().endsWith('.pdf');
    }
    
    function formatDate(dateString) {
        if (!dateString) return '';
        try {
            const date = new Date(dateString);
            return date.toLocaleDateString('pt-BR', { 
                day: '2-digit', 
                month: '2-digit', 
                year: 'numeric' 
            });
        } catch (e) {
            return dateString;
        }
    }
});

// === FUNÇÃO PARA ALTERNAR STATUS DA EMPRESA ===
function toggleEmpresaStatus(empresaId, newStatus) {
    const action = newStatus ? 'ativar' : 'desativar';
    const actionText = newStatus ? 'ativada' : 'desativada';
    
    if (!confirm(`Tem certeza que deseja ${action} esta empresa?`)) {
        return;
    }
    
    // Elementos da interface
    const button = document.getElementById('toggle-status-btn');
    const badge = document.getElementById('status-badge');
    const originalButtonText = button.innerHTML;
    
    // Mostrar loading no botão
    button.disabled = true;
    button.innerHTML = '<i class="icon-loading">⏳</i> Processando...';
    
    // Fazer requisição AJAX
    jQuery.ajax({
        url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
            action: 'car_drive_toggle_empresa_status',
            nonce: window.carDriveAjax?.nonce || '',
            empresa_id: empresaId,
            status: newStatus
        },
        success: function(response) {
            if (response.success) {
                // Atualizar interface
                updateStatusInterface(newStatus, response.data.message);
                
                // Mostrar mensagem de sucesso
                showStatusMessage(response.data.message, 'success');
            } else {
                // Restaurar botão e mostrar erro
                button.disabled = false;
                button.innerHTML = originalButtonText;
                showStatusMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'), 'error');
            }
        },
        error: function(xhr, status, error) {
            // Restaurar botão
            button.disabled = false;
            button.innerHTML = originalButtonText;
            
            // Determinar mensagem de erro
            let errorMessage = 'Erro de conexão';
            if (xhr.status === 403) {
                errorMessage = 'Acesso negado. Verifique suas permissões.';
            } else if (xhr.status === 500) {
                errorMessage = 'Erro interno do servidor';
            }
            
            showStatusMessage(errorMessage, 'error');
        }
    });
}

// Função para atualizar a interface após mudança de status
function updateStatusInterface(newStatus, message) {
    const button = document.getElementById('toggle-status-btn');
    const badge = document.getElementById('status-badge');
    
    if (newStatus) {
        // Empresa ativada
        badge.className = 'badge badge-success';
        badge.innerHTML = '✅ Ativa';
        
        button.className = 'btn btn-sm btn-warning';
        button.innerHTML = '<i class="icon-toggle"></i> Desativar';
        button.title = 'Desativar empresa';
        button.onclick = function() { toggleEmpresaStatus(<?php echo $empresa->id; ?>, 0); };
    } else {
        // Empresa desativada
        badge.className = 'badge badge-danger';
        badge.innerHTML = '❌ Inativa';
        
        button.className = 'btn btn-sm btn-success';
        button.innerHTML = '<i class="icon-toggle"></i> Ativar';
        button.title = 'Ativar empresa';
        button.onclick = function() { toggleEmpresaStatus(<?php echo $empresa->id; ?>, 1); };
    }
    
    button.disabled = false;
}

// Função para mostrar mensagens de status
function showStatusMessage(message, type) {
    // Remover mensagens anteriores
    const existingMessages = document.querySelectorAll('.status-message');
    existingMessages.forEach(msg => msg.remove());
    
    // Definir estilos baseado no tipo
    const styles = {
        success: {
            background: '#d4edda',
            color: '#155724',
            border: '1px solid #c3e6cb',
            icon: '✅'
        },
        error: {
            background: '#f8d7da',
            color: '#721c24',
            border: '1px solid #f5c6cb',
            icon: '❌'
        }
    };
    
    const style = styles[type] || styles.error;
    
    // Criar elemento de mensagem
    const messageDiv = document.createElement('div');
    messageDiv.className = 'status-message';
    messageDiv.style.cssText = `
        margin: 1rem 0;
        padding: 0.75rem 1rem;
        background: ${style.background};
        color: ${style.color};
        border: ${style.border};
        border-radius: 0.375rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        animation: slideDown 0.3s ease;
    `;
    messageDiv.innerHTML = `
        <span style="font-size: 1.2rem;">${style.icon}</span>
        <span>${message}</span>
    `;
    
    // Inserir após o header da página
    const pageHeader = document.querySelector('.page-header');
    pageHeader.parentNode.insertBefore(messageDiv, pageHeader.nextSibling);
    
    // Auto remover após alguns segundos
    const timeout = type === 'success' ? 5000 : 8000;
    setTimeout(() => {
        messageDiv.style.transition = 'opacity 0.3s ease';
        messageDiv.style.opacity = '0';
        setTimeout(() => {
            if (messageDiv.parentNode) {
                messageDiv.parentNode.removeChild(messageDiv);
            }
        }, 300);
    }, timeout);
}

// Funções globais para ações dos documentos
function previewDocument(url, filename, isImage) {
    if (isImage) {
        showImageModal(url, filename);
    } else {
        window.open(url, '_blank');
    }
}

function downloadDocument(url, filename) {
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function showImageModal(url, filename) {
    // Criar modal se não existir
    let modal = document.getElementById('imageModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'imageModal';
        modal.className = 'image-modal';
        modal.innerHTML = `
            <span class="close" onclick="closeImageModal()">&times;</span>
            <img src="" alt="" id="modalImage">
        `;
        document.body.appendChild(modal);
        
        // Fechar modal ao clicar fora da imagem
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeImageModal();
            }
        });
        
        // Fechar modal com ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeImageModal();
            }
        });
    }
    
    // Atualizar imagem
    const modalImage = modal.querySelector('#modalImage');
    modalImage.src = url;
    modalImage.alt = filename;
    
    // Mostrar modal
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}
</script>