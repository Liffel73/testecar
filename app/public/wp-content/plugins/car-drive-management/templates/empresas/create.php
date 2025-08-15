<?php
$empresa_id = get_query_var('car_drive_id');
$is_edit = !empty($empresa_id);
$empresa = null;

if ($is_edit) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_empresas';
    $empresa = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $empresa_id));
    
    if (!$empresa) {
        wp_die('Empresa não encontrada');
    }
}
?>

<div class="car-drive-empresas">
    <div class="page-header">
        <h1><?php echo $is_edit ? 'Editar Empresa' : 'Nova Empresa'; ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/empresas'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar
            </a>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body">
            <form id="empresa-form" class="car-drive-form">
                <?php if ($is_edit): ?>
                    <input type="hidden" name="id" value="<?php echo $empresa->id; ?>">
                <?php endif; ?>
                
                <div class="form-section">
                    <h3>Dados da Empresa</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                        <label for="razao_social">Razão Social</label>
                        <input type="text" id="razao_social" name="razao_social" 
                        class="form-control"
                        value="<?php echo $is_edit ? esc_attr($empresa->razao_social) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                        <label for="nome_fantasia">Nome Fantasia</label>
                        <input type="text" id="nome_fantasia" name="nome_fantasia" 
                        class="form-control"
                        value="<?php echo $is_edit ? esc_attr($empresa->nome_fantasia) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cnpj">CNPJ</label>
                            <input type="text" id="cnpj" name="cnpj" 
                                   class="form-control" data-mask="cnpj"
                                   value="<?php echo $is_edit ? esc_attr($empresa->cnpj) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="inscricao_estadual">Inscrição Estadual</label>
                            <input type="text" id="inscricao_estadual" name="inscricao_estadual" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($empresa->inscricao_estadual) : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Contato</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telefone">Telefone</label>
                            <input type="text" id="telefone" name="telefone" 
                                   class="form-control" data-mask="phone"
                                   value="<?php echo $is_edit ? esc_attr($empresa->telefone) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($empresa->email) : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Endereço</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                        <label for="cep">CEP</label>
                        <div class="input-group">
                        <input type="text" id="cep" name="cep" 
                            class="form-control" data-mask="cep" data-cep
                                       value="<?php echo $is_edit ? esc_attr($empresa->cep) : ''; ?>">
                            <span class="input-group-text cep-loading" style="display: none;">
                                <i class="spinner-border spinner-border-sm"></i>
                            </span>
                        </div>
                        <small class="form-text text-muted">Digite o CEP para buscar o endereço automaticamente</small>
                    </div>
                        
                        <div class="form-group">
                            <label for="endereco">Endereço</label>
                            <input type="text" id="endereco" name="endereco" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($empresa->endereco) : ''; ?>">
                        </div>
                        
                        <div class="form-group" style="flex: 0 0 150px;">
                            <label for="numero">Número</label>
                            <input type="text" id="numero" name="numero" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($empresa->numero) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="complemento">Complemento</label>
                            <input type="text" id="complemento" name="complemento" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($empresa->complemento) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="bairro">Bairro</label>
                            <input type="text" id="bairro" name="bairro" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($empresa->bairro) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cidade">Cidade</label>
                            <input type="text" id="cidade" name="cidade" 
                                   class="form-control"
                                   value="<?php echo $is_edit ? esc_attr($empresa->cidade) : ''; ?>">
                        </div>
                        
                        <div class="form-group" style="flex: 0 0 100px;">
                            <label for="estado">UF</label>
                            <select id="estado" name="estado" class="form-control">
                                <option value="">UF</option>
                                <option value="AC" <?php echo $is_edit && $empresa->estado === 'AC' ? 'selected' : ''; ?>>AC</option>
                                <option value="AL" <?php echo $is_edit && $empresa->estado === 'AL' ? 'selected' : ''; ?>>AL</option>
                                <option value="AP" <?php echo $is_edit && $empresa->estado === 'AP' ? 'selected' : ''; ?>>AP</option>
                                <option value="AM" <?php echo $is_edit && $empresa->estado === 'AM' ? 'selected' : ''; ?>>AM</option>
                                <option value="BA" <?php echo $is_edit && $empresa->estado === 'BA' ? 'selected' : ''; ?>>BA</option>
                                <option value="CE" <?php echo $is_edit && $empresa->estado === 'CE' ? 'selected' : ''; ?>>CE</option>
                                <option value="DF" <?php echo $is_edit && $empresa->estado === 'DF' ? 'selected' : ''; ?>>DF</option>
                                <option value="ES" <?php echo $is_edit && $empresa->estado === 'ES' ? 'selected' : ''; ?>>ES</option>
                                <option value="GO" <?php echo $is_edit && $empresa->estado === 'GO' ? 'selected' : ''; ?>>GO</option>
                                <option value="MA" <?php echo $is_edit && $empresa->estado === 'MA' ? 'selected' : ''; ?>>MA</option>
                                <option value="MT" <?php echo $is_edit && $empresa->estado === 'MT' ? 'selected' : ''; ?>>MT</option>
                                <option value="MS" <?php echo $is_edit && $empresa->estado === 'MS' ? 'selected' : ''; ?>>MS</option>
                                <option value="MG" <?php echo $is_edit && $empresa->estado === 'MG' ? 'selected' : ''; ?>>MG</option>
                                <option value="PA" <?php echo $is_edit && $empresa->estado === 'PA' ? 'selected' : ''; ?>>PA</option>
                                <option value="PB" <?php echo $is_edit && $empresa->estado === 'PB' ? 'selected' : ''; ?>>PB</option>
                                <option value="PR" <?php echo $is_edit && $empresa->estado === 'PR' ? 'selected' : ''; ?>>PR</option>
                                <option value="PE" <?php echo $is_edit && $empresa->estado === 'PE' ? 'selected' : ''; ?>>PE</option>
                                <option value="PI" <?php echo $is_edit && $empresa->estado === 'PI' ? 'selected' : ''; ?>>PI</option>
                                <option value="RJ" <?php echo $is_edit && $empresa->estado === 'RJ' ? 'selected' : ''; ?>>RJ</option>
                                <option value="RN" <?php echo $is_edit && $empresa->estado === 'RN' ? 'selected' : ''; ?>>RN</option>
                                <option value="RS" <?php echo $is_edit && $empresa->estado === 'RS' ? 'selected' : ''; ?>>RS</option>
                                <option value="RO" <?php echo $is_edit && $empresa->estado === 'RO' ? 'selected' : ''; ?>>RO</option>
                                <option value="RR" <?php echo $is_edit && $empresa->estado === 'RR' ? 'selected' : ''; ?>>RR</option>
                                <option value="SC" <?php echo $is_edit && $empresa->estado === 'SC' ? 'selected' : ''; ?>>SC</option>
                                <option value="SP" <?php echo $is_edit && $empresa->estado === 'SP' ? 'selected' : ''; ?>>SP</option>
                                <option value="SE" <?php echo $is_edit && $empresa->estado === 'SE' ? 'selected' : ''; ?>>SE</option>
                                <option value="TO" <?php echo $is_edit && $empresa->estado === 'TO' ? 'selected' : ''; ?>>TO</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Configurações</h3>
                    
                    <div class="form-group">
                        <label for="horario_funcionamento">Horário de Funcionamento</label>
                        <textarea id="horario_funcionamento" name="horario_funcionamento" 
                                  class="form-control" rows="3"
                                  placeholder="Ex: Segunda a Sexta: 08:00 às 18:00, Sábado: 08:00 às 12:00"><?php echo $is_edit ? esc_textarea($empresa->horario_funcionamento) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" id="ativo" name="ativo" value="1" 
                                   class="form-check-input"
                                   <?php echo (!$is_edit || intval($empresa->ativo) === 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="ativo">
                                Empresa ativa
                            </label>
                            <?php if ($is_edit): ?>
                            <small class="form-text text-muted">
                                Status atual: <?php echo intval($empresa->ativo) === 1 ? 'Ativa' : 'Inativa'; ?>
                                (Valor no banco: <?php echo $empresa->ativo; ?>)
                            </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <?php if ($is_edit): ?>
                <div class="form-section">
                    <h3>Documentos</h3>
                    
                    <div class="file-upload file-upload-documentos" data-entity-id="<?php echo $empresa->id; ?>" data-entity-type="empresa">
                        <div class="upload-area">
                            <input type="file" class="file-input" accept=".pdf,.jpg,.jpeg,.png" multiple>
                            <div class="upload-prompt">
                                <i class="icon-upload"></i>
                                <p>Clique ou arraste arquivos aqui</p>
                                <small>PDF, JPG, PNG - Máx 10MB</small>
                            </div>
                        </div>
                        
                        <div class="uploaded-files mt-3">
                            <!-- Lista de arquivos será carregada via JavaScript -->
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-save"></i> <?php echo $is_edit ? 'Atualizar' : 'Salvar'; ?>
                    </button>
                    <a href="<?php echo home_url('/car-drive/empresas'); ?>" class="btn btn-secondary">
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
    
    // Form submission
    $('#empresa-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = window.CarDrive.forms.serializeObject(form);
        
        // Garantir que os campos existam antes de usar
        formData.cnpj = formData.cnpj || '';
        formData.cpf = formData.cpf || '';
        
        // Remover validação de CNPJ - permitir salvar qualquer valor
        // var cnpj = formData.cnpj.replace(/\D/g, '');
        // if (!window.CarDrive.utils.validateCNPJ(cnpj)) {
        //     window.CarDrive.utils.showError('CNPJ inválido');
        //     $('#cnpj').focus();
        //     return;
        // }
        
        // Convert checkbox to proper value
        formData.ativo = form.find('input[name="ativo"]').is(':checked') ? 1 : 0;
        
        // Show loading
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Salvando...');
        
        window.CarDrive.ajax.request('save_empresa', formData, {
            success: function(data) {
                window.CarDrive.utils.showSuccess(data.message);
                
                // Redirect to list after a short delay
                setTimeout(function() {
                    window.location.href = '<?php echo home_url("/car-drive/empresas"); ?>';
                }, 1500);
            },
            error: function(error) {
                if (typeof error === 'object' && error.errors) {
                    window.CarDrive.forms.showErrors(form, error.errors);
                } else {
                    window.CarDrive.utils.showError(error);
                }
            },
            complete: function() {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // CNPJ validation on blur - REMOVIDO
    // $('#cnpj').on('blur', function() {
    //     var cnpj = $(this).val().replace(/\D/g, '');
    //     if (cnpj.length === 14) {
    //         if (!window.CarDrive.utils.validateCNPJ(cnpj)) {
    //             $(this).addClass('is-invalid');
    //             $(this).after('<div class="invalid-feedback">CNPJ inválido</div>');
    //         } else {
    //             $(this).removeClass('is-invalid');
    //             $(this).siblings('.invalid-feedback').remove();
    //         }
    //     }
    // });
    
});
</script>
