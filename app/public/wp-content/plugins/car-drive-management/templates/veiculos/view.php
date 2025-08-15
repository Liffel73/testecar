<?php
/**
 * Template: Visualizar Veículo - CORRIGIDO baseado em Empresas/Motoristas
 */
$veiculo_id = get_query_var('car_drive_id');

if (empty($veiculo_id)) {
    wp_die('ID do veículo não informado');
}

global $wpdb;
$veiculos_table = $wpdb->prefix . 'car_drive_veiculos';
$empresas_table = $wpdb->prefix . 'car_drive_empresas';

$veiculo = $wpdb->get_row($wpdb->prepare(
    "SELECT v.*, e.nome_fantasia as empresa_nome 
     FROM $veiculos_table v 
     LEFT JOIN $empresas_table e ON v.empresa_id = e.id 
     WHERE v.id = %d", 
    $veiculo_id
));

if (!$veiculo) {
    wp_die('Veículo não encontrado');
}

// Verificar vencimento dos documentos
$daysToExpire = null;
$docStatus = 'válidos';
if (!empty($veiculo->documentos_vencimento)) {
    $docDate = new DateTime($veiculo->documentos_vencimento);
    $today = new DateTime();
    $daysToExpire = $today->diff($docDate)->days;
    if ($docDate < $today) {
        $daysToExpire = -$daysToExpire; // Negativo se vencidos
        $docStatus = 'vencidos';
    } elseif ($daysToExpire <= 30) {
        $docStatus = 'vencendo';
    }
}

// Get related data with proper error handling
$rotas_count = 0;
$km_total = 0;

try {
    // Count rotas do veículo
    $table_rotas = $wpdb->prefix . 'car_drive_rotas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
        $rotas_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_rotas WHERE veiculo_id = %d",
            $veiculo_id
        ));
    }
} catch (Exception $e) {
    error_log('Erro ao contar rotas do veículo: ' . $e->getMessage());
}
?>

<div class="car-drive-view-wrapper clearfix">
<div class="car-drive-veiculos">
    <div class="page-header">
        <h1><?php echo esc_html($veiculo->marca . ' ' . $veiculo->modelo); ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/veiculos/edit/' . $veiculo->id); ?>" class="btn btn-warning">
                <i class="icon-edit"></i> EDITAR
            </a>
            <a href="<?php echo home_url('/car-drive/veiculos'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> VOLTAR
            </a>
        </div>
    </div>
    
    <!-- Status Badge -->
    <div class="status-header">
        <span class="badge <?php 
            echo $veiculo->status === 'ativo' ? 'badge-success' : 
                ($veiculo->status === 'manutencao' ? 'badge-warning' : 'badge-danger'); 
        ?>" id="status-badge">
            <?php 
            switch($veiculo->status) {
                case 'ativo': echo '✅ Ativo'; break;
                case 'manutencao': echo '🔧 Em Manutenção'; break;
                case 'inativo': echo '❌ Inativo'; break;
            }
            ?>
        </span>
        
        <?php if ($docStatus === 'vencidos'): ?>
        <span class="badge badge-danger">🚨 Documentos Vencidos</span>
        <?php elseif ($docStatus === 'vencendo'): ?>
        <span class="badge badge-warning">⚠️ Documentos vencem em <?php echo $daysToExpire; ?> dias</span>
        <?php endif; ?>
        
        <div class="status-actions">
            <button onclick="toggleVeiculoStatus(<?php echo $veiculo->id; ?>, '<?php echo getNextVeiculoStatus($veiculo->status); ?>')" 
                    class="btn btn-sm <?php echo getVeiculoStatusButtonClass($veiculo->status); ?>" 
                    id="toggle-status-btn"
                    title="<?php echo getVeiculoStatusButtonTitle($veiculo->status); ?>">
                <i class="icon-toggle"></i> <?php echo getVeiculoStatusButtonText($veiculo->status); ?>
            </button>
        </div>
        
        <small class="text-muted">
            Cadastrado em <?php echo date('d/m/Y \à\s H:i', strtotime($veiculo->created_at)); ?>
        </small>
    </div>
    
    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="stat-item">
            <h3><?php echo intval($rotas_count); ?></h3>
            <p>ROTAS</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $veiculo->capacidade_passageiros; ?></h3>
            <p>PASSAGEIROS</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $veiculo->ano; ?></h3>
            <p>ANO</p>
        </div>
    </div>
    
    <div class="content-row">
        <div class="content-col-8">
            <!-- Dados do Veículo -->
            <div class="card">
                <div class="card-header">
                    <h3>Dados do Veículo</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Placa:</label>
                            <span><strong><?php echo esc_html($veiculo->placa); ?></strong></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Marca/Modelo:</label>
                            <span><?php echo esc_html($veiculo->marca . ' ' . $veiculo->modelo); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Ano:</label>
                            <span><?php echo esc_html($veiculo->ano); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Cor:</label>
                            <span><?php echo esc_html($veiculo->cor); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Chassi:</label>
                            <span><?php echo esc_html($veiculo->chassi); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>RENAVAM:</label>
                            <span><?php echo esc_html($veiculo->renavam); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Características -->
            <div class="card">
                <div class="card-header">
                    <h3>Características</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Capacidade:</label>
                            <span><?php echo esc_html($veiculo->capacidade_passageiros); ?> passageiros</span>
                        </div>
                        
                        <?php if ($veiculo->capacidade_carga): ?>
                        <div class="info-item">
                            <label>Carga:</label>
                            <span><?php echo esc_html($veiculo->capacidade_carga); ?> toneladas</span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="info-item">
                            <label>Combustível:</label>
                            <span><?php echo esc_html($veiculo->tipo_combustivel); ?></span>
                        </div>
                        
                        <?php if ($veiculo->consumo_medio): ?>
                        <div class="info-item">
                            <label>Consumo:</label>
                            <span><?php echo esc_html($veiculo->consumo_medio); ?> km/l</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php if ($veiculo->observacoes): ?>
            <!-- Observações -->
            <div class="card">
                <div class="card-header">
                    <h3>Observações</h3>
                </div>
                <div class="card-body">
                    <div class="observations">
                        <?php echo nl2br(esc_html($veiculo->observacoes)); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="content-col-4">
            <!-- Empresa -->
            <div class="card">
                <div class="card-header">
                    <h3>Empresa</h3>
                </div>
                <div class="card-body">
                    <p><strong><?php echo esc_html($veiculo->empresa_nome ?: 'Não definida'); ?></strong></p>
                    <?php if ($veiculo->empresa_id): ?>
                    <a href="<?php echo home_url('/car-drive/empresas/view/' . $veiculo->empresa_id); ?>" class="btn btn-sm btn-info">
                        Ver Empresa
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Documentação -->
            <div class="card">
                <div class="card-header">
                    <h3>Documentação</h3>
                </div>
                <div class="card-body">
                    <?php if ($veiculo->documentos_vencimento): ?>
                    <div class="doc-info">
                        <label>Vencimento:</label>
                        <span class="<?php echo $docStatus === 'vencidos' ? 'text-danger' : ($docStatus === 'vencendo' ? 'text-warning' : ''); ?>">
                            <?php echo date('d/m/Y', strtotime($veiculo->documentos_vencimento)); ?>
                            <?php if ($docStatus === 'vencidos'): ?>
                                <small class="text-danger">(Vencidos há <?php echo abs($daysToExpire); ?> dias)</small>
                            <?php elseif ($docStatus === 'vencendo'): ?>
                                <small class="text-warning">(Vencem em <?php echo $daysToExpire; ?> dias)</small>
                            <?php endif; ?>
                        </span>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">Nenhuma informação de documentos</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Informações Financeiras -->
            <?php if ($veiculo->data_aquisicao || $veiculo->valor_aquisicao): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Informações Financeiras</h3>
                </div>
                <div class="card-body">
                    <?php if ($veiculo->data_aquisicao): ?>
                    <div class="info-item">
                        <label>Aquisição:</label>
                        <span><?php echo date('d/m/Y', strtotime($veiculo->data_aquisicao)); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($veiculo->valor_aquisicao): ?>
                    <div class="info-item">
                        <label>Valor:</label>
                        <span>R$ <?php echo number_format($veiculo->valor_aquisicao, 2, ',', '.'); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Ações Rápidas -->
            <div class="card quick-actions-card">
                <div class="card-header">
                    <h3>Ações Rápidas</h3>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-route"></i> VER ROTAS
                            <span class="count-badge"><?php echo intval($rotas_count); ?></span>
                        </a>
                        
                        <a href="<?php echo home_url('/car-drive/motoristas'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-driver"></i> VER MOTORISTAS
                            <span class="count-badge">0</span>
                        </a>
                        
                        <hr>
                        
                        <button type="button" class="btn btn-warning" onclick="scheduleMainenance()">
                            <i class="icon-tool"></i> AGENDAR MANUTENÇÃO
                        </button>
                        
                        <a href="<?php echo home_url('/car-drive/rotas/create'); ?>" class="btn btn-success">
                            <i class="icon-plus"></i> NOVA ROTA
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
                            <span><?php echo $veiculo->id; ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Cadastrado em:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($veiculo->created_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Última atualização:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($veiculo->updated_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Status:</label>
                            <span class="<?php 
                                echo $veiculo->status === 'ativo' ? 'text-success' : 
                                    ($veiculo->status === 'manutencao' ? 'text-warning' : 'text-danger'); 
                            ?>">
                                <?php 
                                switch($veiculo->status) {
                                    case 'ativo': echo 'Ativo'; break;
                                    case 'manutencao': echo 'Em Manutenção'; break;
                                    case 'inativo': echo 'Inativo'; break;
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php
// Helper functions for status
function getNextVeiculoStatus($currentStatus) {
    $statusFlow = [
        'ativo' => 'manutencao',
        'manutencao' => 'ativo',
        'inativo' => 'ativo'
    ];
    return $statusFlow[$currentStatus] ?? 'ativo';
}

function getVeiculoStatusButtonClass($status) {
    return [
        'ativo' => 'btn-warning',
        'manutencao' => 'btn-success',
        'inativo' => 'btn-success'
    ][$status] ?? 'btn-success';
}

function getVeiculoStatusButtonTitle($status) {
    return [
        'ativo' => 'Colocar em manutenção',
        'manutencao' => 'Marcar como ativo',
        'inativo' => 'Ativar veículo'
    ][$status] ?? 'Alterar status';
}

function getVeiculoStatusButtonText($status) {
    return [
        'ativo' => 'Manutenção',
        'manutencao' => 'Ativar',
        'inativo' => 'Ativar'
    ][$status] ?? 'Ativar';
}
?>

<style>
/* Reutilizar estilos do módulo motoristas/empresas */
.content-row {
    display: flex;
    gap: 2rem;
}

.content-col-8 {
    flex: 0 0 66.666667%;
}

.content-col-4 {
    flex: 0 0 33.333333%;
}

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

.badge-warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.quick-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.quick-stats .stat-item {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.quick-stats .stat-item h3 {
    font-size: 2rem;
    margin: 0;
    font-weight: 700;
}

.quick-stats .stat-item p {
    margin: 0.5rem 0 0 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.info-item label {
    font-weight: 600;
    color: #495057;
    font-size: 0.9rem;
}

.info-item span {
    color: #212529;
}

.doc-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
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

.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.action-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1rem;
    background: #007cba;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.action-btn:hover {
    background: #005a87;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 124, 186, 0.3);
}

.count-badge {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.text-danger {
    color: #dc3545 !important;
}

.text-warning {
    color: #fd7e14 !important;
}

.text-success {
    color: #28a745 !important;
}

.system-info .info-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f8f9fa;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
}

.system-info .info-item:last-child {
    border-bottom: none;
}

@media (max-width: 992px) {
    .content-row {
        flex-direction: column;
    }
    
    .content-col-4,
    .content-col-8 {
        flex: none;
    }
    
    .quick-stats {
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    }
    
    .status-header {
        flex-direction: column;
        align-items: stretch;
        gap: 0.75rem;
    }
    
    .status-actions {
        justify-content: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}

/* Ícones */
.icon-arrow-left::before { content: "←"; }
.icon-edit::before { content: "✏️"; }
.icon-toggle::before { content: "🔄"; }
.icon-route::before { content: "🗺️"; }
.icon-driver::before { content: "👨‍💼"; }
.icon-tool::before { content: "🔧"; }
.icon-plus::before { content: "➕"; }
</style>

<script>
jQuery(document).ready(function($) {
    
    // Funções específicas do veículo aqui se necessário
    
});

// Função para alternar status do veículo (similar à de motoristas)
function toggleVeiculoStatus(veiculoId, newStatus) {
    const actionText = {
        'ativo': 'ativar',
        'manutencao': 'colocar em manutenção',
        'inativo': 'desativar'
    }[newStatus] || 'alterar status do';
    
    if (!confirm(`Tem certeza que deseja ${actionText} este veículo?`)) {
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
            action: 'car_drive_toggle_veiculo_status',
            nonce: window.carDriveAjax?.nonce || 'test',
            veiculo_id: veiculoId,
            status: newStatus
        },
        success: function(response) {
            if (response.success) {
                // Atualizar interface
                updateVeiculoStatusInterface(newStatus, response.data.message);
                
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

// Funções auxiliares (baseadas no módulo motoristas)
function updateVeiculoStatusInterface(newStatus, message) {
    const button = document.getElementById('toggle-status-btn');
    const badge = document.getElementById('status-badge');
    
    // Atualizar badge
    const statusConfig = {
        'ativo': {
            badgeClass: 'badge badge-success',
            badgeText: '✅ Ativo',
            buttonClass: 'btn btn-sm btn-warning',
            buttonText: '<i class="icon-toggle"></i> Manutenção',
            buttonTitle: 'Colocar em manutenção',
            nextStatus: 'manutencao'
        },
        'manutencao': {
            badgeClass: 'badge badge-warning',
            badgeText: '🔧 Em Manutenção',
            buttonClass: 'btn btn-sm btn-success',
            buttonText: '<i class="icon-toggle"></i> Ativar',
            buttonTitle: 'Marcar como ativo',
            nextStatus: 'ativo'
        },
        'inativo': {
            badgeClass: 'badge badge-danger',
            badgeText: '❌ Inativo',
            buttonClass: 'btn btn-sm btn-success',
            buttonText: '<i class="icon-toggle"></i> Ativar',
            buttonTitle: 'Ativar veículo',
            nextStatus: 'ativo'
        }
    };
    
    const config = statusConfig[newStatus];
    if (config) {
        badge.className = config.badgeClass;
        badge.innerHTML = config.badgeText;
        
        button.className = config.buttonClass;
        button.innerHTML = config.buttonText;
        button.title = config.buttonTitle;
        button.onclick = function() { toggleVeiculoStatus(<?php echo $veiculo->id; ?>, config.nextStatus); };
    }
    
    button.disabled = false;
}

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

function scheduleMainenance() {
    // Redirect to maintenance scheduling ou mostrar modal
    alert('Funcionalidade de agendamento de manutenção será implementada em breve.');
}
</script>
