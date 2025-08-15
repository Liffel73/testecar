<?php
/**
 * Template: Visualizar Rota - Sistema Simples de Controle
 */
$rota_id = get_query_var('car_drive_id');

if (empty($rota_id)) {
    wp_die('ID da rota não informado');
}

global $wpdb;
$rotas_table = $wpdb->prefix . 'car_drive_rotas';
$motoristas_table = $wpdb->prefix . 'car_drive_motoristas';

// Buscar rota com dados do motorista
$rota = $wpdb->get_row($wpdb->prepare("
    SELECT r.*, m.nome as motorista_nome, m.telefone as motorista_telefone 
    FROM $rotas_table r 
    LEFT JOIN $motoristas_table m ON r.motorista_id = m.id 
    WHERE r.id = %d
", $rota_id));

if (!$rota) {
    wp_die('Rota não encontrada');
}

// Função para formatar status
function get_status_badge($status) {
    $configs = [
        'pendente' => ['text' => 'Pendente', 'class' => 'pendente', 'icon' => '⏳'],
        'concluida' => ['text' => 'Concluída', 'class' => 'concluida', 'icon' => '✅'],
        'cancelada' => ['text' => 'Cancelada', 'class' => 'cancelada', 'icon' => '❌']
    ];
    
    $config = $configs[$status] ?? $configs['pendente'];
    return "<span class=\"status status-{$config['class']}\">{$config['icon']} {$config['text']}</span>";
}
?>

<div class="car-drive-rotas">
    <div class="page-header">
        <h1>Rota #<?php echo $rota->id; ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar à Lista
            </a>
            <a href="<?php echo home_url('/car-drive/rotas/edit/' . $rota->id); ?>" class="btn btn-warning">
                <i class="icon-edit"></i> Editar Rota
            </a>
            <?php if ($rota->motorista_id): ?>
            <button onclick="showLinkMotorista('<?php echo esc_js($rota->origem); ?>', '<?php echo esc_js($rota->destino); ?>', '<?php echo esc_js($rota->motorista_nome); ?>')" 
                    class="btn btn-info">
                <i class="icon-map"></i> Link para Motorista
            </button>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="rota-details">
        <!-- Card de Status -->
        <div class="detail-section status-section">
            <div class="status-card status-card-<?php echo $rota->status; ?>">
                <div class="status-info">
                    <h2>Status da Rota</h2>
                    <?php echo get_status_badge($rota->status); ?>
                </div>
                <div class="status-actions">
                    <?php if ($rota->status === 'pendente'): ?>
                        <button onclick="toggleRotaStatus(<?php echo $rota->id; ?>, 'concluida')" 
                                class="btn btn-success">
                            ✅ Marcar como Concluída
                        </button>
                        <button onclick="toggleRotaStatus(<?php echo $rota->id; ?>, 'cancelada')" 
                                class="btn btn-danger">
                            ❌ Cancelar Rota
                        </button>
                    <?php elseif ($rota->status === 'cancelada'): ?>
                        <button onclick="toggleRotaStatus(<?php echo $rota->id; ?>, 'pendente')" 
                                class="btn btn-warning">
                            ⏳ Voltar para Pendente
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Informações da Rota -->
        <div class="detail-section">
            <h3>📍 Informações da Rota</h3>
            <div class="info-grid">
                <div class="info-card origem-info">
                    <h4>🟢 Local de Saída</h4>
                    <p class="endereco"><?php echo esc_html($rota->origem); ?></p>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($rota->origem); ?>" 
                       target="_blank" class="btn btn-sm btn-outline">
                        📍 Ver no Mapa
                    </a>
                </div>
                
                <div class="rota-arrow">→</div>
                
                <div class="info-card destino-info">
                    <h4>🔴 Local de Chegada</h4>
                    <p class="endereco"><?php echo esc_html($rota->destino); ?></p>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($rota->destino); ?>" 
                       target="_blank" class="btn btn-sm btn-outline">
                        📍 Ver no Mapa
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Detalhes da Corrida -->
        <div class="detail-section">
            <h3>🚗 Detalhes da Corrida</h3>
            <div class="details-grid">
                <div class="detail-item">
                    <label>Data e Horário:</label>
                    <span class="value">
                        <?php echo date('d/m/Y H:i', strtotime($rota->data_hora)); ?>
                    </span>
                </div>
                
                <div class="detail-item">
                    <label>Valor:</label>
                    <span class="value valor-destaque">
                        <?php echo 'R$ ' . number_format($rota->valor, 2, ',', '.'); ?>
                    </span>
                </div>
                
                <div class="detail-item">
                    <label>Motorista:</label>
                    <span class="value">
                        <?php if ($rota->motorista_nome): ?>
                            <strong><?php echo esc_html($rota->motorista_nome); ?></strong>
                            <?php if ($rota->motorista_telefone): ?>
                                <br><small>📞 <?php echo esc_html($rota->motorista_telefone); ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <em>🕐 A definir</em>
                        <?php endif; ?>
                    </span>
                </div>
                
                <div class="detail-item">
                    <label>Criada em:</label>
                    <span class="value">
                        <?php echo date('d/m/Y H:i', strtotime($rota->created_at)); ?>
                    </span>
                </div>
                
                <?php if ($rota->updated_at && $rota->updated_at !== $rota->created_at): ?>
                <div class="detail-item">
                    <label>Última atualização:</label>
                    <span class="value">
                        <?php echo date('d/m/Y H:i', strtotime($rota->updated_at)); ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Observações -->
        <?php if (!empty($rota->observacoes)): ?>
        <div class="detail-section">
            <h3>📝 Observações</h3>
            <div class="observacoes-card">
                <?php echo nl2br(esc_html($rota->observacoes)); ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Links de Navegação -->
        <?php if ($rota->motorista_id): ?>
        <div class="detail-section">
            <h3>📱 Links para Navegação</h3>
            <div class="navigation-links">
                <a href="https://www.google.com/maps/dir/<?php echo urlencode($rota->origem); ?>/<?php echo urlencode($rota->destino); ?>" 
                   target="_blank" class="nav-link google-maps">
                    <div class="nav-icon">🗺️</div>
                    <div class="nav-info">
                        <strong>Google Maps</strong>
                        <small>Abrir rota completa</small>
                    </div>
                </a>
                
                <a href="https://waze.com/ul?ll=<?php echo urlencode($rota->origem); ?>&navigate=yes&to=<?php echo urlencode($rota->destino); ?>" 
                   target="_blank" class="nav-link waze">
                    <div class="nav-icon">🚗</div>
                    <div class="nav-info">
                        <strong>Waze</strong>
                        <small>Iniciar navegação</small>
                    </div>
                </a>
                
                <button onclick="copyNavigationLinks()" class="nav-link copy-links">
                    <div class="nav-icon">📋</div>
                    <div class="nav-info">
                        <strong>Copiar Links</strong>
                        <small>Para envio manual</small>
                    </div>
                </button>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal para Link do Motorista (Reutilizar do list.php) -->
<div id="modal-link-motorista" class="modal" style="display: none;">
    <div class="modal-backdrop"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3>Link para Motorista</h3>
            <button type="button" class="modal-close" onclick="closeModalLink()">&times;</button>
        </div>
        <div class="modal-body">
            <p><strong>Rota:</strong> <span id="modal-rota-info"></span></p>
            <div class="link-options">
                <div class="link-group">
                    <label>Google Maps:</label>
                    <div class="link-input-group">
                        <input type="text" id="link-google-maps" readonly class="form-control">
                        <button onclick="copyLink('link-google-maps')" class="btn btn-copy">📋</button>
                    </div>
                </div>
                <div class="link-group">
                    <label>Waze:</label>
                    <div class="link-input-group">
                        <input type="text" id="link-waze" readonly class="form-control">
                        <button onclick="copyLink('link-waze')" class="btn btn-copy">📋</button>
                    </div>
                </div>
            </div>
            <div class="modal-actions">
                <button onclick="openLink('google')" class="btn btn-primary">📱 Abrir Google Maps</button>
                <button onclick="openLink('waze')" class="btn btn-secondary">🚗 Abrir Waze</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Estilos específicos para visualização */
.rota-details {
    max-width: 1000px;
    margin: 0 auto;
}

.detail-section {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.detail-section h3 {
    color: #495057;
    font-size: 1.3rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #667eea;
}

/* Status Card */
.status-section {
    padding: 0;
    overflow: hidden;
}

.status-card {
    padding: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}

.status-card-pendente {
    background: linear-gradient(135deg, #ffa726 0%, #ff9800 100%);
}

.status-card-concluida {
    background: linear-gradient(135deg, #66bb6a 0%, #4caf50 100%);
}

.status-card-cancelada {
    background: linear-gradient(135deg, #ef5350 0%, #f44336 100%);
}

.status-info h2 {
    color: white;
    margin: 0 0 1rem 0;
    font-size: 1.5rem;
}

.status-actions {
    display: flex;
    gap: 1rem;
}

.status-actions .btn {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
    padding: 0.75rem 1.5rem;
}

.status-actions .btn:hover {
    background: rgba(255,255,255,0.3);
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 2rem;
    align-items: start;
}

.info-card {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
}

.origem-info {
    border-left: 4px solid #28a745;
}

.destino-info {
    border-left: 4px solid #dc3545;
}

.info-card h4 {
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.origem-info h4 {
    color: #28a745;
}

.destino-info h4 {
    color: #dc3545;
}

.endereco {
    margin-bottom: 1rem;
    line-height: 1.6;
    font-weight: 500;
}

.rota-arrow {
    font-size: 2.5rem;
    color: #667eea;
    font-weight: bold;
    text-align: center;
    align-self: center;
}

/* Details Grid */
.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.detail-item {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.detail-item label {
    display: block;
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.detail-item .value {
    font-size: 1.1rem;
    color: #212529;
}

.valor-destaque {
    font-size: 1.5rem !important;
    font-weight: bold !important;
    color: #28a745 !important;
}

/* Observações */
.observacoes-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1.5rem;
    border-left: 4px solid #17a2b8;
    line-height: 1.6;
}

/* Navigation Links */
.navigation-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: #495057;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.nav-link:hover {
    background: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-decoration: none;
    color: #495057;
}

.google-maps:hover {
    border-color: #4285f4;
}

.waze:hover {
    border-color: #33ccff;
}

.copy-links:hover {
    border-color: #6c757d;
}

.nav-icon {
    font-size: 2rem;
    opacity: 0.8;
}

.nav-info strong {
    display: block;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}

.nav-info small {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Page Actions */
.page-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

/* Responsive */
@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .rota-arrow {
        display: none;
    }
    
    .details-grid {
        grid-template-columns: 1fr;
    }
    
    .status-card {
        flex-direction: column;
        gap: 1.5rem;
        text-align: center;
    }
    
    .status-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .page-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .navigation-links {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// JavaScript específico para visualização
jQuery(document).ready(function($) {
    
    // Garantir que carDriveAjax existe
    if (typeof window.carDriveAjax === 'undefined') {
        window.carDriveAjax = {
            ajax_url: '/wp-admin/admin-ajax.php',
            nonce: 'test'
        };
    }
    
    console.log('🗺️ Visualização de rota carregada');
});

// Toggle Status da Rota (reutilizar função do list.php)
function toggleRotaStatus(rotaId, newStatus) {
    const actionText = {
        'pendente': 'retornar para pendente',
        'concluida': 'marcar como concluída',
        'cancelada': 'cancelar'
    }[newStatus] || 'alterar status da';
    
    if (!confirm(`Tem certeza que deseja ${actionText} esta rota?`)) {
        return;
    }
    
    jQuery.ajax({
        url: window.carDriveAjax.ajax_url,
        type: 'POST',
        data: {
            action: 'car_drive_toggle_rota_status',
            nonce: window.carDriveAjax.nonce,
            rota_id: rotaId,
            status: newStatus
        },
        success: function(response) {
            if (response.success) {
                showSuccessMessage(response.data.message);
                // Recarregar página após sucesso
                setTimeout(function() {
                    location.reload();
                }, 1500);
            } else {
                showErrorMessage('Erro: ' + (response.data?.message || 'Erro desconhecido'));
            }
        },
        error: function() {
            showErrorMessage('Erro de conexão');
        }
    });
}

// Mostrar modal de links
function showLinkMotorista(origem, destino, motoristaNome) {
    const googleMapsLink = `https://www.google.com/maps/dir/${encodeURIComponent(origem)}/${encodeURIComponent(destino)}`;
    const wazeLink = `https://waze.com/ul?ll=${encodeURIComponent(origem)}&navigate=yes&to=${encodeURIComponent(destino)}`;
    
    jQuery('#modal-rota-info').text(`${origem} → ${destino} (${motoristaNome})`);
    jQuery('#link-google-maps').val(googleMapsLink);
    jQuery('#link-waze').val(wazeLink);
    
    window.currentGoogleLink = googleMapsLink;
    window.currentWazeLink = wazeLink;
    
    jQuery('#modal-link-motorista').show();
}

function closeModalLink() {
    jQuery('#modal-link-motorista').hide();
}

function copyLink(inputId) {
    const input = document.getElementById(inputId);
    input.select();
    input.setSelectionRange(0, 99999);
    
    try {
        document.execCommand('copy');
        showSuccessMessage('Link copiado para a área de transferência!');
    } catch (err) {
        showErrorMessage('Erro ao copiar link. Tente selecionar manualmente.');
    }
}

function openLink(type) {
    const link = type === 'google' ? window.currentGoogleLink : window.currentWazeLink;
    if (link) {
        window.open(link, '_blank');
    }
}

// Copiar todos os links de navegação
function copyNavigationLinks() {
    const origem = '<?php echo esc_js($rota->origem); ?>';
    const destino = '<?php echo esc_js($rota->destino); ?>';
    
    const googleMapsLink = `https://www.google.com/maps/dir/${encodeURIComponent(origem)}/${encodeURIComponent(destino)}`;
    const wazeLink = `https://waze.com/ul?ll=${encodeURIComponent(origem)}&navigate=yes&to=${encodeURIComponent(destino)}`;
    
    const message = `🗺️ Links de navegação para a rota:\n\n📍 Origem: ${origem}\n🎯 Destino: ${destino}\n\n🔗 Google Maps:\n${googleMapsLink}\n\n🔗 Waze:\n${wazeLink}`;
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(message).then(function() {
            showSuccessMessage('Links copiados para envio!');
        });
    } else {
        // Fallback
        const textArea = document.createElement('textarea');
        textArea.value = message;
        document.body.appendChild(textArea);
        textArea.select();
        
        try {
            document.execCommand('copy');
            showSuccessMessage('Links copiados para envio!');
        } catch (err) {
            prompt('Copie os links abaixo:', message);
        }
        
        document.body.removeChild(textArea);
    }
}

// Funções de mensagens
function showSuccessMessage(message) {
    jQuery('.status-message').remove();
    const alertHtml = `
        <div class="status-message alert alert-success" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 0.375rem;">
            ✅ ${message}
        </div>
    `;
    jQuery('.page-header').after(alertHtml);
    setTimeout(() => jQuery('.status-message').fadeOut(), 5000);
}

function showErrorMessage(message) {
    jQuery('.status-message').remove();
    const alertHtml = `
        <div class="status-message alert alert-danger" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 0.375rem;">
            ❌ ${message}
        </div>
    `;
    jQuery('.page-header').after(alertHtml);
    setTimeout(() => jQuery('.status-message').fadeOut(), 8000);
}

// Fechar modal clicando no backdrop
jQuery(document).on('click', '.modal-backdrop', function() {
    closeModalLink();
});
</script>
