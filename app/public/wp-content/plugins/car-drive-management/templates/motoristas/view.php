<?php
/**
 * Template: Visualizar Motorista - CORRIGIDO COM PADRÃO VISUAL DE EMPRESAS
 */
$motorista_id = get_query_var('car_drive_id');

if (empty($motorista_id)) {
    wp_die('ID do motorista não informado');
}

global $wpdb;
$motoristas_table = $wpdb->prefix . 'car_drive_motoristas';
$empresas_table = $wpdb->prefix . 'car_drive_empresas';

$motorista = $wpdb->get_row($wpdb->prepare(
    "SELECT m.*, e.nome_fantasia as empresa_nome 
     FROM $motoristas_table m 
     LEFT JOIN $empresas_table e ON m.empresa_id = e.id 
     WHERE m.id = %d", 
    $motorista_id
));

if (!$motorista) {
    wp_die('Motorista não encontrado');
}

// Função helper para verificar se uma propriedade existe e não está vazia
function getSafeProperty($object, $property, $default = '') {
    return (isset($object->$property) && !empty($object->$property)) ? $object->$property : $default;
}

// Verificar vencimento da CNH
$daysToExpire = null;
$cnhStatus = 'válida';
$data_vencimento_cnh = getSafeProperty($motorista, 'data_vencimento_cnh');
if (!empty($data_vencimento_cnh)) {
    $cnhDate = new DateTime($data_vencimento_cnh);
    $today = new DateTime();
    $daysToExpire = $today->diff($cnhDate)->days;
    if ($cnhDate < $today) {
        $daysToExpire = -$daysToExpire; // Negativo se vencida
        $cnhStatus = 'vencida';
    } elseif ($daysToExpire <= 30) {
        $cnhStatus = 'vencendo';
    }
}

// Calcular idade
$age = null;
$data_nascimento = getSafeProperty($motorista, 'data_nascimento');
if (!empty($data_nascimento)) {
    $birthDate = new DateTime($data_nascimento);
    $age = $birthDate->diff(new DateTime())->y;
}

// Get related data with proper error handling
$rotas_count = 0;
$veiculos_count = 0;

try {
    // Count rotas do motorista
    $table_rotas = $wpdb->prefix . 'car_drive_rotas';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_rotas'") === $table_rotas) {
        $rotas_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_rotas WHERE motorista_id = %d",
            $motorista_id
        ));
    }
    
    // Count veículos da mesma empresa
    $table_veiculos = $wpdb->prefix . 'car_drive_veiculos';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_veiculos'") === $table_veiculos && $motorista->empresa_id) {
        $veiculos_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_veiculos WHERE empresa_id = %d AND status = 'ativo'",
            $motorista->empresa_id
        ));
    }
} catch (Exception $e) {
    error_log('Erro ao contar rotas do motorista: ' . $e->getMessage());
}

// Garantir propriedades obrigatórias com valores padrão
$motorista->nome = getSafeProperty($motorista, 'nome', 'Nome não informado');
$motorista->ativo = intval(getSafeProperty($motorista, 'ativo', 1));
$motorista->created_at = getSafeProperty($motorista, 'created_at', date('Y-m-d H:i:s'));
$motorista->updated_at = getSafeProperty($motorista, 'updated_at', date('Y-m-d H:i:s'));
?>

<div class="car-drive-view-wrapper clearfix">
<div class="car-drive-motoristas">
    <div class="page-header">
        <h1><?php echo esc_html($motorista->nome); ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/motoristas/edit/' . $motorista->id); ?>" class="btn btn-warning">
                <i class="icon-edit"></i> EDITAR
            </a>
            <a href="<?php echo home_url('/car-drive/motoristas'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> VOLTAR
            </a>
        </div>
    </div>
    
    <!-- Status Badge -->
    <div class="status-header">
        <span class="badge <?php echo $motorista->ativo ? 'badge-success' : 'badge-danger'; ?>" id="status-badge">
            <?php echo $motorista->ativo ? '✅ Ativo' : '❌ Inativo'; ?>
        </span>
        
        <?php if ($cnhStatus === 'vencida'): ?>
        <span class="badge badge-danger">🚨 CNH Vencida</span>
        <?php elseif ($cnhStatus === 'vencendo'): ?>
        <span class="badge badge-warning">⚠️ CNH vence em <?php echo $daysToExpire; ?> dias</span>
        <?php endif; ?>
        
        <div class="status-actions">
            <button onclick="toggleMotoristaStatus(<?php echo $motorista->id; ?>, <?php echo $motorista->ativo ? 0 : 1; ?>)" 
                    class="btn btn-sm <?php echo $motorista->ativo ? 'btn-warning' : 'btn-success'; ?>" 
                    id="toggle-status-btn"
                    title="<?php echo $motorista->ativo ? 'Desativar motorista' : 'Ativar motorista'; ?>">
                <i class="icon-toggle"></i> <?php echo $motorista->ativo ? 'Desativar' : 'Ativar'; ?>
            </button>
        </div>
        
        <small class="text-muted">
            Cadastrado em <?php echo date('d/m/Y \à\s H:i', strtotime($motorista->created_at)); ?>
        </small>
    </div>
    
    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="stat-item">
            <h3><?php echo intval($rotas_count); ?></h3>
            <p>ROTAS</p>
        </div>
        <div class="stat-item">
            <h3><?php echo $age ?: '-'; ?></h3>
            <p>IDADE</p>
        </div>
        <div class="stat-item">
            <h3><?php echo getSafeProperty($motorista, 'categoria_cnh', '-'); ?></h3>
            <p>CNH</p>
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
                            <span><?php echo esc_html($motorista->nome); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>CPF:</label>
                            <span><?php echo esc_html(getSafeProperty($motorista, 'cpf', 'Não informado')); ?></span>
                        </div>
                        
                        <?php if (!empty($data_nascimento)): ?>
                        <div class="info-item">
                            <label>Data de Nascimento:</label>
                            <span><?php echo date('d/m/Y', strtotime($data_nascimento)); ?> <?php echo $age ? "({$age} anos)" : ''; ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="info-item">
                            <label>Empresa:</label>
                            <span><?php echo esc_html(getSafeProperty($motorista, 'empresa_nome', 'Não definida')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Documentos -->
            <div class="card">
                <div class="card-header">
                    <h3>Documentos</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>CNH:</label>
                            <span><?php echo esc_html(getSafeProperty($motorista, 'cnh', 'Não informado')); ?></span>
                        </div>
                        
                        <?php $categoria_cnh = getSafeProperty($motorista, 'categoria_cnh'); ?>
                        <?php if (!empty($categoria_cnh)): ?>
                        <div class="info-item">
                            <label>Categoria:</label>
                            <span><?php echo esc_html($categoria_cnh); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($data_vencimento_cnh)): ?>
                        <div class="info-item">
                            <label>Vencimento da CNH:</label>
                            <span class="<?php echo $cnhStatus === 'vencida' ? 'text-danger' : ($cnhStatus === 'vencendo' ? 'text-warning' : ''); ?>">
                                <?php echo date('d/m/Y', strtotime($data_vencimento_cnh)); ?>
                                <?php if ($cnhStatus === 'vencida'): ?>
                                    <small class="text-danger">(Vencida há <?php echo abs($daysToExpire); ?> dias)</small>
                                <?php elseif ($cnhStatus === 'vencendo'): ?>
                                    <small class="text-warning">(Vence em <?php echo $daysToExpire; ?> dias)</small>
                                <?php endif; ?>
                            </span>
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
                                <?php $telefone = getSafeProperty($motorista, 'telefone'); ?>
                                <?php if (!empty($telefone)): ?>
                                    <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $telefone); ?>">
                                        <?php echo esc_html($telefone); ?>
                                    </a>
                                <?php else: ?>
                                    <em>Não informado</em>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <label>E-mail:</label>
                            <span>
                                <?php $email = getSafeProperty($motorista, 'email'); ?>
                                <?php if (!empty($email)): ?>
                                    <a href="mailto:<?php echo esc_attr($email); ?>">
                                        <?php echo esc_html($email); ?>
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
            <?php 
            $endereco = getSafeProperty($motorista, 'endereco');
            $cidade = getSafeProperty($motorista, 'cidade');
            ?>
            <?php if (!empty($endereco) || !empty($cidade)): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Endereço</h3>
                </div>
                <div class="card-body">
                    <div class="address-info">
                        <?php if (!empty($endereco)): ?>
                        <p>
                            <?php echo esc_html($endereco); ?>
                            <?php 
                            $numero = getSafeProperty($motorista, 'numero');
                            if (!empty($numero)): 
                            ?>
                                , <?php echo esc_html($numero); ?>
                            <?php endif; ?>
                            <?php 
                            $complemento = getSafeProperty($motorista, 'complemento');
                            if (!empty($complemento)): 
                            ?>
                                - <?php echo esc_html($complemento); ?>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php 
                        $bairro = getSafeProperty($motorista, 'bairro');
                        ?>
                        <?php if (!empty($bairro) || !empty($cidade)): ?>
                        <p>
                            <?php if (!empty($bairro)): ?>
                                <?php echo esc_html($bairro); ?>
                                <?php if (!empty($cidade)): ?> - <?php endif; ?>
                            <?php endif; ?>
                            <?php if (!empty($cidade)): ?>
                                <?php echo esc_html($cidade); ?>
                                <?php 
                                $estado = getSafeProperty($motorista, 'estado');
                                if (!empty($estado)): 
                                ?>
                                    /<?php echo esc_html($estado); ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php 
                        $cep = getSafeProperty($motorista, 'cep');
                        if (!empty($cep)): 
                        ?>
                        <p>CEP: <?php echo esc_html($cep); ?></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($endereco) && !empty($cidade)): ?>
                        <div class="address-actions">
                            <a href="https://www.google.com/maps/search/?api=1&query=<?php 
                                echo urlencode($endereco . ', ' . $numero . ', ' . $bairro . ', ' . $cidade . '/' . $estado); 
                            ?>" target="_blank" class="btn btn-sm btn-info">
                                <i class="icon-map"></i> Ver no Mapa
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php 
            $observacoes = getSafeProperty($motorista, 'observacoes');
            if (!empty($observacoes)): 
            ?>
            <!-- Observações -->
            <div class="card">
                <div class="card-header">
                    <h3>Observações</h3>
                </div>
                <div class="card-body">
                    <div class="observations">
                        <?php echo nl2br(esc_html($observacoes)); ?>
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
                        <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-route"></i> VER ROTAS
                            <span class="count-badge"><?php echo intval($rotas_count); ?></span>
                        </a>
                        
                        <a href="<?php echo home_url('/car-drive/veiculos'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-car"></i> VER VEÍCULOS
                            <span class="count-badge"><?php echo intval($veiculos_count); ?></span>
                        </a>
                        
                        <?php if ($motorista->empresa_id): ?>
                        <a href="<?php echo home_url('/car-drive/empresas/view/' . $motorista->empresa_id); ?>" class="btn btn-primary action-btn">
                            <i class="icon-building"></i> VER EMPRESA
                            <span class="count-badge">1</span>
                        </a>
                        <?php endif; ?>
                        
                        <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" class="btn btn-primary action-btn">
                            <i class="icon-document"></i> VER ORÇAMENTOS
                            <span class="count-badge">0</span>
                        </a>
                        
                        <hr>
                        
                        <a href="<?php echo home_url('/car-drive/rotas/create'); ?>" class="btn btn-success">
                            <i class="icon-plus"></i> NOVA ROTA
                        </a>
                        
                        <?php if (!empty($telefone)): ?>
                        <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $telefone); ?>" 
                           class="btn btn-info">
                            <i class="icon-phone"></i> LIGAR
                        </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($email)): ?>
                        <a href="mailto:<?php echo esc_attr($email); ?>" 
                           class="btn btn-secondary">
                            <i class="icon-email"></i> E-MAIL
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Empresa -->
            <?php $empresa_id = getSafeProperty($motorista, 'empresa_id'); ?>
            <?php if ($empresa_id): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Empresa</h3>
                </div>
                <div class="card-body">
                    <p><strong><?php echo esc_html(getSafeProperty($motorista, 'empresa_nome', 'Não definida')); ?></strong></p>
                    <a href="<?php echo home_url('/car-drive/empresas/view/' . $empresa_id); ?>" class="btn btn-sm btn-info">
                        Ver Empresa
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Informações do Sistema -->
            <div class="card">
                <div class="card-header">
                    <h3>Informações do Sistema</h3>
                </div>
                <div class="card-body">
                    <div class="system-info">
                        <div class="info-item">
                            <label>ID:</label>
                            <span><?php echo $motorista->id; ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Cadastrado em:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($motorista->created_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Última atualização:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($motorista->updated_at)); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Status:</label>
                            <span class="<?php echo $motorista->ativo ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $motorista->ativo ? 'Ativo' : 'Inativo'; ?>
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
/* === CORES ESPECÍFICAS PARA MOTORISTAS === */
.quick-stats .stat-item {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Cor diferente para o terceiro stat (CNH) */
.quick-stats .stat-item:nth-child(3) {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

/* === REUTILIZAR ESTILOS DO MÓDULO EMPRESAS === */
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

/* === AÇÕES RÁPIDAS (IGUAL A EMPRESAS) === */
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
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}

/* Ícones específicos para motoristas */
.icon-arrow-left::before { content: "←"; }
.icon-edit::before { content: "✏️"; }
.icon-toggle::before { content: "🔄"; }
.icon-route::before { content: "🗺️"; }
.icon-car::before { content: "🚗"; }
.icon-building::before { content: "🏢"; }
.icon-document::before { content: "📄"; }
.icon-plus::before { content: "➕"; }
.icon-phone::before { content: "📞"; }
.icon-email::before { content: "📧"; }
.icon-map::before { content: "🗺️"; }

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
</style>

<script>
jQuery(document).ready(function($) {
    
    // Adicionar filtros nos links de ações rápidas quando necessário
    const motoristaEmpresaId = <?php echo intval($motorista->empresa_id); ?>;
    
    // Interceptar cliques nos botões de ação rápida para adicionar filtros
    document.querySelectorAll('.action-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (motoristaEmpresaId && (href.includes('/veiculos') || href.includes('/rotas'))) {
                e.preventDefault();
                window.location.href = href + '?empresa=' + motoristaEmpresaId;
            }
        });
    });
    
});

// Função para alternar status do motorista (igual aos outros módulos)
function toggleMotoristaStatus(motoristaId, newStatus) {
    const action = newStatus ? 'ativar' : 'desativar';
    const actionText = newStatus ? 'ativado' : 'desativado';
    
    if (!confirm(`Tem certeza que deseja ${action} este motorista?`)) {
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
            action: 'car_drive_toggle_motorista_status',
            nonce: window.carDriveAjax?.nonce || 'test',
            motorista_id: motoristaId,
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

// Funções auxiliares (baseadas no módulo empresas)
function updateStatusInterface(newStatus, message) {
    const button = document.getElementById('toggle-status-btn');
    const badge = document.getElementById('status-badge');
    
    if (newStatus) {
        // Motorista ativado
        badge.className = 'badge badge-success';
        badge.innerHTML = '✅ Ativo';
        
        button.className = 'btn btn-sm btn-warning';
        button.innerHTML = '<i class="icon-toggle"></i> Desativar';
        button.title = 'Desativar motorista';
        button.onclick = function() { toggleMotoristaStatus(<?php echo $motorista->id; ?>, 0); };
    } else {
        // Motorista desativado
        badge.className = 'badge badge-danger';
        badge.innerHTML = '❌ Inativo';
        
        button.className = 'btn btn-sm btn-success';
        button.innerHTML = '<i class="icon-toggle"></i> Ativar';
        button.title = 'Ativar motorista';
        button.onclick = function() { toggleMotoristaStatus(<?php echo $motorista->id; ?>, 1); };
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
