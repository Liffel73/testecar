<?php
/**
 * Template: Criar/Editar Veículo - CORRIGIDO baseado em Empresas/Motoristas
 */
$veiculo_id = get_query_var('car_drive_id');
$is_edit = !empty($veiculo_id);
$veiculo = null;

if ($is_edit) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_veiculos';
    $veiculo = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $veiculo_id));
    
    if (!$veiculo) {
        wp_die('Veículo não encontrado');
    }
}
?>

<div class="car-drive-veiculos">
    <div class="page-header">
        <h1><?php echo $is_edit ? 'Editar Veículo' : 'Novo Veículo'; ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/veiculos'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar
            </a>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body">
            <form id="veiculo-form" class="car-drive-form">
                <?php if ($is_edit): ?>
                    <input type="hidden" name="id" value="<?php echo $veiculo->id; ?>">
                <?php endif; ?>
                
                <div class="form-section">
                    <h3>Dados Básicos</h3>
                    
                    <div class="form-group">
                        <label for="empresa_id">Empresa *</label>
                        <select id="empresa_id" name="empresa_id" class="form-control" required>
                            <option value="">Selecione uma empresa</option>
                            <!-- Empresas serão carregadas via AJAX -->
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="marca">Marca *</label>
                            <input type="text" id="marca" name="marca" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($veiculo->marca) : ''; ?>"
                                   placeholder="Ex: Ford, Volkswagen, Mercedes">
                        </div>
                        
                        <div class="form-group">
                            <label for="modelo">Modelo *</label>
                            <input type="text" id="modelo" name="modelo" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($veiculo->modelo) : ''; ?>"
                                   placeholder="Ex: Transit, Sprinter">
                        </div>
                        
                        <div class="form-group">
                            <label for="ano">Ano *</label>
                            <input type="number" id="ano" name="ano" 
                                   class="form-control" required
                                   min="1950" max="<?php echo date('Y') + 1; ?>"
                                   value="<?php echo $is_edit ? esc_attr($veiculo->ano) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="placa">Placa *</label>
                            <input type="text" id="placa" name="placa" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($veiculo->placa) : ''; ?>"
                                   placeholder="ABC-1234 ou ABC1D23">
                        </div>
                        
                        <div class="form-group">
                            <label for="chassi">Chassi *</label>
                            <input type="text" id="chassi" name="chassi" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($veiculo->chassi) : ''; ?>"
                                   placeholder="17 caracteres">
                        </div>
                        
                        <div class="form-group">
                            <label for="renavam">RENAVAM *</label>
                            <input type="text" id="renavam" name="renavam" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($veiculo->renavam) : ''; ?>"
                                   placeholder="11 dígitos">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Características</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cor">Cor *</label>
                            <input type="text" id="cor" name="cor" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($veiculo->cor) : ''; ?>"
                                   placeholder="Ex: Branco, Azul">
                        </div>
                        
                        <div class="form-group">
                            <label for="capacidade_passageiros">Capacidade Passageiros *</label>
                            <input type="number" id="capacidade_passageiros" name="capacidade_passageiros" 
                                   class="form-control" required
                                   min="1" max="100"
                                   value="<?php echo $is_edit ? esc_attr($veiculo->capacidade_passageiros) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="capacidade_carga">Capacidade Carga (ton)</label>
                            <input type="number" id="capacidade_carga" name="capacidade_carga" 
                                   class="form-control" step="0.01"
                                   value="<?php echo $is_edit ? esc_attr($veiculo->capacidade_carga) : ''; ?>"
                                   placeholder="Ex: 2.5">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tipo_combustivel">Combustível *</label>
                            <select id="tipo_combustivel" name="tipo_combustivel" class="form-control" required>
                                <option value="">Selecione</option>
                                <option value="Gasolina" <?php echo $is_edit && $veiculo->tipo_combustivel === 'Gasolina' ? 'selected' : ''; ?>>Gasolina</option>
                                <option value="Etanol" <?php echo $is_edit && $veiculo->tipo_combustivel === 'Etanol' ? 'selected' : ''; ?>>Etanol</option>
                                <option value="Flex" <?php echo $is_edit && $veiculo->tipo_combustivel === 'Flex' ? 'selected' : ''; ?>>Flex</option>
                                <option value="Diesel" <?php echo $is_edit && $veiculo->tipo_combustivel === 'Diesel' ? 'selected' : ''; ?>>Diesel</option>
                                <option value="GNV" <?php echo $is_edit && $veiculo->tipo_combustivel === 'GNV' ? 'selected' : ''; ?>>GNV</option>
                                <option value="Elétrico" <?php echo $is_edit && $veiculo->tipo_combustivel === 'Elétrico' ? 'selected' : ''; ?>>Elétrico</option>
                                <option value="Híbrido" <?php echo $is_edit && $veiculo->tipo_combustivel === 'Híbrido' ? 'selected' : ''; ?>>Híbrido</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="consumo_medio">Consumo Médio (km/l)</label>
                            <input type="number" id="consumo_medio" name="consumo_medio" 
                                   class="form-control" step="0.1"
                                   value="<?php echo $is_edit ? esc_attr($veiculo->consumo_medio) : ''; ?>"
                                   placeholder="Ex: 12.5">
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="ativo" <?php echo (!$is_edit || $veiculo->status === 'ativo') ? 'selected' : ''; ?>>Ativo</option>
                                <option value="manutencao" <?php echo $is_edit && $veiculo->status === 'manutencao' ? 'selected' : ''; ?>>Em Manutenção</option>
                                <option value="inativo" <?php echo $is_edit && $veiculo->status === 'inativo' ? 'selected' : ''; ?>>Inativo</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Informações Adicionais</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="data_aquisicao">Data de Aquisição</label>
                            <input type="date" id="data_aquisicao" name="data_aquisicao" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($veiculo->data_aquisicao) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="valor_aquisicao">Valor Aquisição (R$)</label>
                            <input type="number" id="valor_aquisicao" name="valor_aquisicao" 
                                   class="form-control" step="0.01"
                                   value="<?php echo $is_edit ? esc_attr($veiculo->valor_aquisicao) : ''; ?>"
                                   placeholder="Ex: 85000.00">
                        </div>
                        
                        <div class="form-group">
                            <label for="documentos_vencimento">Vencimento Documentos</label>
                            <input type="date" id="documentos_vencimento" name="documentos_vencimento" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($veiculo->documentos_vencimento) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="observacoes">Observações</label>
                        <textarea id="observacoes" name="observacoes" 
                                  class="form-control" rows="3"
                                  placeholder="Informações adicionais sobre o veículo"><?php echo $is_edit ? esc_textarea($veiculo->observacoes) : ''; ?></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-save"></i> <?php echo $is_edit ? 'Atualizar' : 'Salvar'; ?>
                    </button>
                    <a href="<?php echo home_url('/car-drive/veiculos'); ?>" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.form-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.form-section:last-of-type {
    border-bottom: none;
}

.form-section h3 {
    color: #495057;
    font-size: 1.2rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #007cba;
}

.form-actions {
    padding-top: 2rem;
    border-top: 1px solid #e9ecef;
    text-align: right;
}

.form-actions .btn {
    margin-left: 0.5rem;
}
</style>

<script>
jQuery(document).ready(function($) {
    
    // Carregar empresas para o select
    loadEmpresasSelect();
    
    function loadEmpresasSelect() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_empresas',
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                if (response.success && response.data) {
                    const empresaSelect = $('#empresa_id');
                    response.data.forEach(function(empresa) {
                        const isSelected = <?php echo $is_edit ? $veiculo->empresa_id : 0; ?> == empresa.id;
                        empresaSelect.append(`<option value="${empresa.id}" ${isSelected ? 'selected' : ''}>${empresa.nome || empresa.nome_fantasia}</option>`);
                    });
                }
            },
            error: function() {
                console.error('Erro ao carregar empresas');
            }
        });
    }
    
    // Form submission
    $('#veiculo-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData();
        
        // Serializar campos do formulário
        $(this).find('input, select, textarea').each(function() {
            var field = $(this);
            var name = field.attr('name');
            var value = field.val();
            
            if (name) {
                formData.append(name, value || '');
            }
        });
        
        // Garantir que os campos obrigatórios existam
        if (!formData.has('empresa_id')) formData.append('empresa_id', '');
        if (!formData.has('marca')) formData.append('marca', '');
        if (!formData.has('modelo')) formData.append('modelo', '');
        if (!formData.has('placa')) formData.append('placa', '');
        if (!formData.has('chassi')) formData.append('chassi', '');
        if (!formData.has('renavam')) formData.append('renavam', '');
        if (!formData.has('cor')) formData.append('cor', '');
        if (!formData.has('capacidade_passageiros')) formData.append('capacidade_passageiros', '');
        if (!formData.has('tipo_combustivel')) formData.append('tipo_combustivel', '');
        
        // Show loading
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Salvando...');
        
        // AJAX usando FormData convertido para objeto simples
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_save_veiculo',
                nonce: window.carDriveAjax?.nonce || 'test',
                id: formData.get('id') || '',
                empresa_id: formData.get('empresa_id'),
                marca: formData.get('marca'),
                modelo: formData.get('modelo'),
                ano: formData.get('ano'),
                placa: formData.get('placa'),
                chassi: formData.get('chassi'),
                renavam: formData.get('renavam'),
                cor: formData.get('cor'),
                capacidade_passageiros: formData.get('capacidade_passageiros'),
                capacidade_carga: formData.get('capacidade_carga'),
                tipo_combustivel: formData.get('tipo_combustivel'),
                consumo_medio: formData.get('consumo_medio'),
                status: formData.get('status'),
                data_aquisicao: formData.get('data_aquisicao'),
                valor_aquisicao: formData.get('valor_aquisicao'),
                documentos_vencimento: formData.get('documentos_vencimento'),
                observacoes: formData.get('observacoes')
            },
            success: function(response) {
                console.log('Save Veículo Response:', response);
                
                if (response.success) {
                    showSuccessMessage(response.data.message);
                    
                    // Redirect to list after a short delay
                    setTimeout(function() {
                        window.location.href = '<?php echo home_url("/car-drive/veiculos"); ?>';
                    }, 1500);
                } else {
                    if (response.data && response.data.errors) {
                        showFormErrors(response.data.errors);
                    } else {
                        showErrorMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'));
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Save Veículo Error:', {xhr, status, error});
                showErrorMessage('Erro de conexão. Tente novamente.');
            },
            complete: function() {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // Formatação de placa
    $('#placa').on('input', function() {
        var value = $(this).val().toUpperCase().replace(/[^A-Z0-9]/g, '');
        
        if (value.length <= 7) {
            if (value.length === 7) {
                // Verificar formato novo (ABC1D23) ou antigo (ABC1234)
                if (/^[A-Z]{3}[0-9][A-Z][0-9]{2}$/.test(value)) {
                    $(this).val(value); // Novo formato sem hífen
                } else if (/^[A-Z]{3}[0-9]{4}$/.test(value)) {
                    $(this).val(value.substring(0, 3) + '-' + value.substring(3)); // Formato antigo com hífen
                }
            } else {
                $(this).val(value);
            }
        }
    });
    
    // Formatação de chassi (apenas maiúsculas e números)
    $('#chassi').on('input', function() {
        var value = $(this).val().toUpperCase().replace(/[^A-Z0-9]/g, '');
        $(this).val(value.substring(0, 17)); // Limite de 17 caracteres
    });
    
    // Formatação de RENAVAM (apenas números)
    $('#renavam').on('input', function() {
        var value = $(this).val().replace(/\D/g, '');
        $(this).val(value.substring(0, 11)); // Limite de 11 dígitos
    });
    
    // Funções para mostrar mensagens
    function showSuccessMessage(message) {
        $('.status-message').remove();
        const alertHtml = `
            <div class="status-message alert alert-success" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 0.375rem;">
                ✅ ${message}
            </div>
        `;
        $('.page-header').after(alertHtml);
        
        setTimeout(() => $('.status-message').fadeOut(), 5000);
    }
    
    function showErrorMessage(message) {
        $('.status-message').remove();
        const alertHtml = `
            <div class="status-message alert alert-danger" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 0.375rem;">
                ❌ ${message}
            </div>
        `;
        $('.page-header').after(alertHtml);
        
        setTimeout(() => $('.status-message').fadeOut(), 8000);
    }
    
    function showFormErrors(errors) {
        $('.form-error').remove();
        
        Object.keys(errors).forEach(function(field) {
            const fieldElement = $(`#${field}`);
            if (fieldElement.length) {
                fieldElement.addClass('is-invalid');
                fieldElement.after(`<div class="form-error invalid-feedback">${errors[field]}</div>`);
            }
        });
        
        showErrorMessage('Por favor, corrija os erros no formulário.');
    }
});
</script>
