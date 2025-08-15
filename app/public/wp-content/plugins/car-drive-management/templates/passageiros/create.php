<?php
/**
 * Template: Criar/Editar Passageiro - CORRIGIDO baseado em Empresas/Motoristas/Veículos
 */
$passageiro_id = get_query_var('car_drive_id');
$is_edit = !empty($passageiro_id);
$passageiro = null;

if ($is_edit) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_passageiros';
    $passageiro = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $passageiro_id));
    
    if (!$passageiro) {
        wp_die('Passageiro não encontrado');
    }
}
?>

<div class="car-drive-passageiros">
    <div class="page-header">
        <h1><?php echo $is_edit ? 'Editar Passageiro' : 'Novo Passageiro'; ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/passageiros'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar
            </a>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body">
            <form id="passageiro-form" class="car-drive-form">
                <?php if ($is_edit): ?>
                    <input type="hidden" name="id" value="<?php echo $passageiro->id; ?>">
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
                            <label for="nome">Nome Completo *</label>
                            <input type="text" id="nome" name="nome" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($passageiro->nome) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="data_nascimento">Data de Nascimento</label>
                            <input type="date" id="data_nascimento" name="data_nascimento" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($passageiro->data_nascimento) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cpf">CPF</label>
                            <input type="text" id="cpf" name="cpf" 
                                   class="form-control" data-mask="cpf"
                                   value="<?php echo $is_edit ? esc_attr($passageiro->cpf) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="telefone">Telefone *</label>
                            <input type="text" id="telefone" name="telefone" 
                                   class="form-control" data-mask="phone" required
                                   value="<?php echo $is_edit ? esc_attr($passageiro->telefone) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($passageiro->email) : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Endereço</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cep">CEP *</label>
                            <div class="input-group">
                                <input type="text" id="cep" name="cep" 
                                       class="form-control" data-mask="cep" data-cep required
                                       value="<?php echo $is_edit ? esc_attr($passageiro->cep) : ''; ?>">
                                <span class="input-group-text cep-loading" style="display: none;">
                                    <i class="spinner-border spinner-border-sm"></i>
                                </span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="endereco">Endereço *</label>
                            <input type="text" id="endereco" name="endereco" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($passageiro->endereco) : ''; ?>">
                        </div>
                        
                        <div class="form-group" style="flex: 0 0 150px;">
                            <label for="numero">Número *</label>
                            <input type="text" id="numero" name="numero" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($passageiro->numero) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="complemento">Complemento</label>
                            <input type="text" id="complemento" name="complemento" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($passageiro->complemento) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="bairro">Bairro *</label>
                            <input type="text" id="bairro" name="bairro" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($passageiro->bairro) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cidade">Cidade *</label>
                            <input type="text" id="cidade" name="cidade" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? esc_attr($passageiro->cidade) : ''; ?>">
                        </div>
                        
                        <div class="form-group" style="flex: 0 0 100px;">
                            <label for="estado">UF *</label>
                            <select id="estado" name="estado" class="form-control" required>
                                <option value="">UF</option>
                                <option value="AC" <?php echo $is_edit && $passageiro->estado === 'AC' ? 'selected' : ''; ?>>AC</option>
                                <option value="AL" <?php echo $is_edit && $passageiro->estado === 'AL' ? 'selected' : ''; ?>>AL</option>
                                <option value="AP" <?php echo $is_edit && $passageiro->estado === 'AP' ? 'selected' : ''; ?>>AP</option>
                                <option value="AM" <?php echo $is_edit && $passageiro->estado === 'AM' ? 'selected' : ''; ?>>AM</option>
                                <option value="BA" <?php echo $is_edit && $passageiro->estado === 'BA' ? 'selected' : ''; ?>>BA</option>
                                <option value="CE" <?php echo $is_edit && $passageiro->estado === 'CE' ? 'selected' : ''; ?>>CE</option>
                                <option value="DF" <?php echo $is_edit && $passageiro->estado === 'DF' ? 'selected' : ''; ?>>DF</option>
                                <option value="ES" <?php echo $is_edit && $passageiro->estado === 'ES' ? 'selected' : ''; ?>>ES</option>
                                <option value="GO" <?php echo $is_edit && $passageiro->estado === 'GO' ? 'selected' : ''; ?>>GO</option>
                                <option value="MA" <?php echo $is_edit && $passageiro->estado === 'MA' ? 'selected' : ''; ?>>MA</option>
                                <option value="MT" <?php echo $is_edit && $passageiro->estado === 'MT' ? 'selected' : ''; ?>>MT</option>
                                <option value="MS" <?php echo $is_edit && $passageiro->estado === 'MS' ? 'selected' : ''; ?>>MS</option>
                                <option value="MG" <?php echo $is_edit && $passageiro->estado === 'MG' ? 'selected' : ''; ?>>MG</option>
                                <option value="PA" <?php echo $is_edit && $passageiro->estado === 'PA' ? 'selected' : ''; ?>>PA</option>
                                <option value="PB" <?php echo $is_edit && $passageiro->estado === 'PB' ? 'selected' : ''; ?>>PB</option>
                                <option value="PR" <?php echo $is_edit && $passageiro->estado === 'PR' ? 'selected' : ''; ?>>PR</option>
                                <option value="PE" <?php echo $is_edit && $passageiro->estado === 'PE' ? 'selected' : ''; ?>>PE</option>
                                <option value="PI" <?php echo $is_edit && $passageiro->estado === 'PI' ? 'selected' : ''; ?>>PI</option>
                                <option value="RJ" <?php echo $is_edit && $passageiro->estado === 'RJ' ? 'selected' : ''; ?>>RJ</option>
                                <option value="RN" <?php echo $is_edit && $passageiro->estado === 'RN' ? 'selected' : ''; ?>>RN</option>
                                <option value="RS" <?php echo $is_edit && $passageiro->estado === 'RS' ? 'selected' : ''; ?>>RS</option>
                                <option value="RO" <?php echo $is_edit && $passageiro->estado === 'RO' ? 'selected' : ''; ?>>RO</option>
                                <option value="RR" <?php echo $is_edit && $passageiro->estado === 'RR' ? 'selected' : ''; ?>>RR</option>
                                <option value="SC" <?php echo $is_edit && $passageiro->estado === 'SC' ? 'selected' : ''; ?>>SC</option>
                                <option value="SP" <?php echo $is_edit && $passageiro->estado === 'SP' ? 'selected' : ''; ?>>SP</option>
                                <option value="SE" <?php echo $is_edit && $passageiro->estado === 'SE' ? 'selected' : ''; ?>>SE</option>
                                <option value="TO" <?php echo $is_edit && $passageiro->estado === 'TO' ? 'selected' : ''; ?>>TO</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Configurações</h3>
                    
                    <div class="form-group">
                        <label for="observacoes">Observações</label>
                        <textarea id="observacoes" name="observacoes" 
                                  class="form-control" rows="3"
                                  placeholder="Informações adicionais sobre o passageiro"><?php echo $is_edit ? esc_textarea($passageiro->observacoes) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" id="ativo" name="ativo" value="1" 
                                   class="form-check-input"
                                   <?php echo (!$is_edit || intval($passageiro->ativo) === 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="ativo">
                                Passageiro ativo
                            </label>
                            <?php if ($is_edit): ?>
                            <small class="form-text text-muted">
                                Status atual: <?php echo intval($passageiro->ativo) === 1 ? 'Ativo' : 'Inativo'; ?>
                            </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-save"></i> <?php echo $is_edit ? 'Atualizar' : 'Salvar'; ?>
                    </button>
                    <a href="<?php echo home_url('/car-drive/passageiros'); ?>" class="btn btn-secondary">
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
                        const isSelected = <?php echo $is_edit ? $passageiro->empresa_id : 0; ?> == empresa.id;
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
    $('#passageiro-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData();
        
        // Serializar campos do formulário
        $(this).find('input, select, textarea').each(function() {
            var field = $(this);
            var name = field.attr('name');
            var value = field.val();
            
            if (name) {
                if (field.attr('type') === 'checkbox') {
                    formData.append(name, field.is(':checked') ? 1 : 0);
                } else {
                    formData.append(name, value || '');
                }
            }
        });
        
        // Garantir que os campos existam
        if (!formData.has('empresa_id')) formData.append('empresa_id', '');
        if (!formData.has('nome')) formData.append('nome', '');
        if (!formData.has('telefone')) formData.append('telefone', '');
        
        // Show loading
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Salvando...');
        
        // AJAX usando FormData convertido para objeto simples
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_save_passageiro',
                nonce: window.carDriveAjax?.nonce || 'test',
                id: formData.get('id') || '',
                empresa_id: formData.get('empresa_id'),
                nome: formData.get('nome'),
                data_nascimento: formData.get('data_nascimento'),
                cpf: formData.get('cpf'),
                telefone: formData.get('telefone'),
                email: formData.get('email'),
                cep: formData.get('cep'),
                endereco: formData.get('endereco'),
                numero: formData.get('numero'),
                complemento: formData.get('complemento'),
                bairro: formData.get('bairro'),
                cidade: formData.get('cidade'),
                estado: formData.get('estado'),
                observacoes: formData.get('observacoes'),
                ativo: formData.get('ativo')
            },
            success: function(response) {
                console.log('Save Passageiro Response:', response);
                
                if (response.success) {
                    showSuccessMessage(response.data.message);
                    
                    // Redirect to list after a short delay
                    setTimeout(function() {
                        window.location.href = '<?php echo home_url("/car-drive/passageiros"); ?>';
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
                console.error('Save Passageiro Error:', {xhr, status, error});
                showErrorMessage('Erro de conexão. Tente novamente.');
            },
            complete: function() {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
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

// Busca de CEP (reaproveitar funcionalidade dos módulos anteriores)
$(document).on('blur', 'input[data-cep]', function() {
    var cep = $(this).val().replace(/\D/g, '');
    
    if (cep.length === 8) {
        $('.cep-loading').show();
        
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_buscar_cep',
                cep: cep,
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                if (response.success) {
                    $('#endereco').val(response.data.endereco);
                    $('#bairro').val(response.data.bairro);
                    $('#cidade').val(response.data.cidade);
                    $('#estado').val(response.data.estado);
                }
            },
            complete: function() {
                $('.cep-loading').hide();
            }
        });
    }
});
</script>
