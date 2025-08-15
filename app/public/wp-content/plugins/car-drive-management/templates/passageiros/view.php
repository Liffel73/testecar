<?php
/**
 * Template: Visualizar Passageiro - CRIADO baseado em Empresas/Motoristas/Veículos
 */
$passageiro_id = get_query_var('car_drive_id');

if (empty($passageiro_id)) {
    wp_die('ID do passageiro não informado');
}

global $wpdb;
$passageiros_table = $wpdb->prefix . 'car_drive_passageiros';
$empresas_table = $wpdb->prefix . 'car_drive_empresas';

$passageiro = $wpdb->get_row($wpdb->prepare(
    "SELECT p.*, e.nome_fantasia as empresa_nome 
     FROM $passageiros_table p 
     LEFT JOIN $empresas_table e ON p.empresa_id = e.id 
     WHERE p.id = %d", 
    $passageiro_id
));

if (!$passageiro) {
    wp_die('Passageiro não encontrado');
}

// Calcular idade
$age = null;
if (!empty($passageiro->data_nascimento)) {
    $birthDate = new DateTime($passageiro->data_nascimento);
    $age = $birthDate->diff(new DateTime())->y;
}

// Get related data with proper error handling
$rotas_count = 0;

try {
    // Count rotas do passageiro
    $table_rotas = $wpdb->prefix . 'car_drive_rotas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
        $rotas_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_rotas WHERE passageiro_id = %d",
            $passageiro_id
        ));
    }
} catch (Exception $e) {
    error_log('Erro ao contar rotas do passageiro: ' . $e->getMessage());
}
?>

<div class="car-drive-view-wrapper clearfix">
<div class="car-drive-passageiros">
    <div class="page-header">
        <h1><?php echo esc_html($passageiro->nome); ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/passageiros/edit/' . $passageiro->id); ?>" class="btn btn-warning">
                <i class="icon-edit"></i> EDITAR
            </a>
            <a href="<?php echo home_url('/car-drive/passageiros'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> VOLTAR
            </a>
        </div>
    </div>
    
    <!-- Status Badge -->
    <div class="status-header">
        <span class="badge <?php echo $passageiro->ativo ? 'badge-success' : 'badge-danger'; ?>" id="status-badge">
            <?php echo $passageiro->ativo ? '✅ Ativo' : '❌ Inativo'; ?>
        </span>
        
        <div class="status-actions">
            <button onclick="togglePassageiroStatus(<?php echo $passageiro->id; ?>, <?php echo $passageiro->ativo ? 0 : 1; ?>)" 
                    class="btn btn-sm <?php echo $passageiro->ativo ? 'btn-warning' : 'btn-success'; ?>" 
                    id="toggle-status-btn"
                    title="<?php echo $passageiro->ativo ? 'Desativar passageiro' : 'Ativar passageiro'; ?>">
                <i class="icon-toggle"></i> <?php echo $passageiro->ativo ? 'Desativar' : 'Ativar'; ?>
            </button>
        </div>
        
        <small class="text-muted">
            Cadastrado em <?php echo date('d/m/Y \à\s H:i', strtotime($passageiro->created_at)); ?>
        </small>
    </div>
    
    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="stat-item">
            <h3><?php echo intval($rotas_count); ?></h3>
            <p>VIAGENS</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $age ? $age : '-'; ?></h3>
            <p>IDADE</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $passageiro->cidade ?: '-'; ?></h3>
            <p>CIDADE</p>
        </div>
    </div>
    
    <div class="content-row">
        <div class="content-col-8">
            <!-- Dados Pessoais -->
            <div class="card">
                <div class="card-header">
                    <h3>Dados Pessoais</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Nome Completo:</label>
                            <span><?php echo esc_html($passageiro->nome); ?></span>
                        </div>
                        
                        <?php if (!empty($passageiro->cpf)): ?>
                        <div class="info-item">
                            <label>CPF:</label>
                            <span><?php echo esc_html($passageiro->cpf); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($passageiro->data_nascimento)): ?>
                        <div class="info-item">
                            <label>Data de Nascimento:</label>
                            <span><?php echo date('d/m/Y', strtotime($passageiro->data_nascimento)); ?> <?php echo $age ? "({$age} anos)" : ''; ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="info-item">
                            <label>Empresa:</label>
                            <span><?php echo esc_html($passageiro->empresa_nome ?: 'Não definida'); ?></span>
                        </div>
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
                                <?php if (!empty($passageiro->telefone)): ?>
                                    <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $passageiro->telefone); ?>">
                                        <?php echo esc_html($passageiro->telefone); ?>
                                    </a>
                                <?php else: ?>
                                    <em>Não informado</em>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <label>E-mail:</label>
                            <span>
                                <?php if (!empty($passageiro->email)): ?>
                                    <a href="mailto:<?php echo esc_attr($passageiro->email); ?>">
                                        <?php echo esc_html($passageiro->email); ?>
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
            <?php if (!empty($passageiro->endereco) || !empty($passageiro->cidade)): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Endereço</h3>
                </div>
                <div class="card-body">
                    <div class="address-info">
                        <?php if (!empty($passageiro->endereco)): ?>
                        <p>
                            <?php echo esc_html($passageiro->endereco); ?>
                            <?php if (!empty($passageiro->numero)): ?>
                                , <?php echo esc_html($passageiro->numero); ?>
                            <?php endif; ?>
                            <?php if (!empty($passageiro->complemento)): ?>
                                - <?php echo esc_html($passageiro->complemento); ?>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($passageiro->bairro) || !empty($passageiro->cidade)): ?>
                        <p>
                            <?php if (!empty($passageiro->bairro)): ?>
                                <?php echo esc_html($passageiro->bairro); ?>
                                <?php if (!empty($passageiro->cidade)): ?> - <?php endif; ?>
                            <?php endif; ?>
                            <?php if (!empty($passageiro->cidade)): ?>
                                <?php echo esc_html($passageiro->cidade); ?>
                                <?php if (!empty($passageiro->estado)): ?>/<?php echo esc_html($passageiro->estado); ?><?php endif; ?>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($passageiro->cep)): ?>
                        <p>CEP: <?php echo esc_html($passageiro->cep); ?></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($passageiro->endereco) && !empty($passageiro->cidade)): ?>
                        <div class="address-actions">
                            <a href="https://www.google.com/maps/search/?api=1&query=<?php 
                                echo urlencode($passageiro->endereco . ', ' . $passageiro->numero . ', ' . $passageiro->bairro . ', ' . $passageiro->cidade . '/' . $passageiro->estado); 
                            ?>" target="_blank" class="btn btn-sm btn-info">
                                <i class="icon-map"></i> Ver no Mapa
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($passageiro->observacoes)): ?>
            <!-- Observações -->
            <div class="card">
                <div class="card-header">
                    <h3>Observações</h3>
                </div>
                <div class="card-body">
                    <div class="observations">
                        <?php echo nl2br(esc_html($passageiro->observacoes)); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="content-col-4">
            <!-- Empresa -->
            <?php if ($passageiro->empresa_id): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Empresa</h3>
                </div>
                <div class="card-body">
                    <p><strong><?php echo esc_html($passageiro->empresa_nome ?: 'Não definida'); ?></strong></p>
                    <a href="<?php echo home_url('/car-drive/empresas/view/' . $passageiro->empresa_id); ?>" class="btn btn-sm btn-info">
                        Ver Empresa
                    </a>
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
                            <i class="icon-route"></i> VER VIAGENS
                            <span class="count-badge"><?php echo intval($rotas_count); ?></span>
                        </a>
                        
                        <hr>
                        
                        <a href="<?php echo home_url('/car-drive/rotas/create'); ?>" class="btn btn-success">
                            <i class="icon-plus"></i> NOVA VIAGEM
                        </a>
                        
                        <?php if (!empty($passageiro->telefone)): ?>
                        <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $passageiro->telefone); ?>" 
                           class="btn btn-info">
                            <i class="icon-phone"></i> LIGAR
                        </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($passageiro->email)): ?>
                        <a href="mailto:<?php echo esc_attr($passageiro->email); ?>" 
                           class="btn btn-secondary">
                            <i class="icon-email"></i> E-MAIL
                        </a>
                        <?php endif; ?>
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
                            <span><?php echo $passageiro->id; ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Cadastrado em:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($passageiro->created_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Última atualização:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($passageiro->updated_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Status:</label>
                            <span class="<?php echo $passageiro->ativo ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $passageiro->ativo ? 'Ativo' : 'Inativo'; ?>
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
/* Reutilizar estilos dos módulos anteriores com cores específicas para passageiros */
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

.quick-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.quick-stats .stat-item {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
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

/* Ícones específicos para passageiros */
.icon-arrow-left::before { content: "←"; }
.icon-edit::before { content: "✏️"; }
.icon-toggle::before { content: "🔄"; }
.icon-route::before { content: "🗺️"; }
.icon-plus::before { content: "➕"; }
.icon-phone::before { content: "📞"; }
.icon-email::before { content: "📧"; }
.icon-map::before { content: "🗺️"; }
</style>

<script>
jQuery(document).ready(function($) {
    
    // Funções específicas do passageiro aqui se necessário
    
});

// Função para alternar status do passageiro (similar aos outros módulos)
function togglePassageiroStatus(passageiroId, newStatus) {
    const action = newStatus ? 'ativar' : 'desativar';
    const actionText = newStatus ? 'ativado' : 'desativado';
    
    if (!confirm(`Tem certeza que deseja ${action} este passageiro?`)) {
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
            action: 'car_drive_toggle_passageiro_status',
            nonce: window.carDriveAjax?.nonce || 'test',
            passageiro_id: passageiroId,
            status: newStatus
        },
        success: function(response) {
            if (response.success) {
                // Atualizar interface
                updatePassageiroStatusInterface(newStatus, response.data.message);
                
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

// Funções auxiliares (baseadas nos módulos anteriores)
function updatePassageiroStatusInterface(newStatus, message) {
    const button = document.getElementById('toggle-status-btn');
    const badge = document.getElementById('status-badge');
    
    if (newStatus) {
        // Passageiro ativado
        badge.className = 'badge badge-success';
        badge.innerHTML = '✅ Ativo';
        
        button.className = 'btn btn-sm btn-warning';
        button.innerHTML = '<i class="icon-toggle"></i> Desativar';
        button.title = 'Desativar passageiro';
        button.onclick = function() { togglePassageiroStatus(<?php echo $passageiro->id; ?>, 0); };
    } else {
        // Passageiro desativado
        badge.className = 'badge badge-danger';
        badge.innerHTML = '❌ Inativo';
        
        button.className = 'btn btn-sm btn-success';
        button.innerHTML = '<i class="icon-toggle"></i> Ativar';
        button.title = 'Ativar passageiro';
        button.onclick = function() { togglePassageiroStatus(<?php echo $passageiro->id; ?>, 1); };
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
</script>
