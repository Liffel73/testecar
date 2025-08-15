<?php
$current_user = wp_get_current_user();
$user_profile = CarDriveAuth::get_user_profile($current_user->ID);
?>

<div class="car-drive-perfil">
    <div class="page-header">
        <h1>Meu Perfil</h1>
        <p>Gerencie suas informações pessoais e configurações</p>
    </div>
    
    <div class="content-row">
        <div class="content-col-8">
            <!-- Informações Pessoais -->
            <div class="card">
                <div class="card-header">
                    <h3>Informações Pessoais</h3>
                </div>
                <div class="card-body">
                    <form id="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="display_name">Nome de Exibição</label>
                                <input type="text" id="display_name" name="display_name" 
                                       class="form-control" 
                                       value="<?php echo esc_attr($current_user->display_name); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="user_email">E-mail</label>
                                <input type="email" id="user_email" name="user_email" 
                                       class="form-control" 
                                       value="<?php echo esc_attr($current_user->user_email); ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">Nome</label>
                                <input type="text" id="first_name" name="first_name" 
                                       class="form-control" 
                                       value="<?php echo esc_attr($current_user->first_name); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="last_name">Sobrenome</label>
                                <input type="text" id="last_name" name="last_name" 
                                       class="form-control" 
                                       value="<?php echo esc_attr($current_user->last_name); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Biografia</label>
                            <textarea id="description" name="description" 
                                      class="form-control" rows="4"
                                      placeholder="Conte um pouco sobre você..."><?php echo esc_textarea($current_user->description); ?></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-save"></i> Salvar Alterações
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Alterar Senha -->
            <div class="card">
                <div class="card-header">
                    <h3>Alterar Senha</h3>
                </div>
                <div class="card-body">
                    <form id="password-form">
                        <div class="form-group">
                            <label for="current_password">Senha Atual</label>
                            <input type="password" id="current_password" name="current_password" 
                                   class="form-control" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="new_password">Nova Senha</label>
                                <input type="password" id="new_password" name="new_password" 
                                       class="form-control" required minlength="8">
                                <small class="form-text text-muted">Mínimo 8 caracteres</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirmar Nova Senha</label>
                                <input type="password" id="confirm_password" name="confirm_password" 
                                       class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-warning">
                                <i class="icon-lock"></i> Alterar Senha
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="content-col-4">
            <!-- Informações da Conta -->
            <div class="card">
                <div class="card-header">
                    <h3>Informações da Conta</h3>
                </div>
                <div class="card-body">
                    <div class="account-info">
                        <div class="info-item">
                            <label>Usuário:</label>
                            <span><?php echo esc_html($current_user->user_login); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <label>Perfil Car Drive:</label>
                            <span class="badge badge-info">
                                <?php echo $user_profile ? esc_html($user_profile->profile_name) : 'Nenhum perfil'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <label>Papel WordPress:</label>
                            <span class="badge badge-secondary">
                                <?php 
                                $roles = $current_user->roles;
                                echo !empty($roles) ? esc_html(ucfirst($roles[0])) : 'Nenhum';
                                ?>
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <label>Empresa:</label>
                            <span>
                                <?php 
                                if ($user_profile && $user_profile->empresa_id) {
                                    global $wpdb;
                                    $empresa = $wpdb->get_var($wpdb->prepare(
                                        "SELECT nome_fantasia FROM {$wpdb->prefix}car_drive_empresas WHERE id = %d",
                                        $user_profile->empresa_id
                                    ));
                                    echo $empresa ? esc_html($empresa) : 'N/A';
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <label>Membro desde:</label>
                            <span><?php echo date('d/m/Y', strtotime($current_user->user_registered)); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Preferências -->
            <div class="card">
                <div class="card-header">
                    <h3>Preferências</h3>
                </div>
                <div class="card-body">
                    <form id="preferences-form">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="email_notifications" 
                                       <?php echo get_user_meta($current_user->ID, 'car_drive_email_notifications', true) ? 'checked' : ''; ?>>
                                Receber notificações por e-mail
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="dashboard_auto_refresh" 
                                       <?php echo get_user_meta($current_user->ID, 'car_drive_dashboard_auto_refresh', true) ? 'checked' : ''; ?>>
                                Atualizar dashboard automaticamente
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>Theme:</label>
                            <select name="theme_preference" class="form-control">
                                <option value="light" <?php echo get_user_meta($current_user->ID, 'car_drive_theme', true) === 'light' ? 'selected' : ''; ?>>Claro</option>
                                <option value="dark" <?php echo get_user_meta($current_user->ID, 'car_drive_theme', true) === 'dark' ? 'selected' : ''; ?>>Escuro</option>
                                <option value="auto" <?php echo get_user_meta($current_user->ID, 'car_drive_theme', true) === 'auto' ? 'selected' : ''; ?>>Automático</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-success">
                                <i class="icon-settings"></i> Salvar Preferências
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Estatísticas do Usuário -->
            <?php if ($user_profile && $user_profile->profile_name === 'Motorista'): ?>
            <div class="card">
                <div class="card-header">
                    <h3>Minhas Estatísticas</h3>
                </div>
                <div class="card-body">
                    <div class="user-stats">
                        <div class="stat-item">
                            <h4 id="my-routes">-</h4>
                            <p>Rotas Realizadas</p>
                        </div>
                        
                        <div class="stat-item">
                            <h4 id="my-km">-</h4>
                            <p>KM Percorridos</p>
                        </div>
                        
                        <div class="stat-item">
                            <h4 id="my-rating">-</h4>
                            <p>Avaliação</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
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

.account-info .info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f8f9fa;
}

.account-info .info-item:last-child {
    border-bottom: none;
}

.account-info .info-item label {
    font-weight: 600;
    color: #495057;
    margin: 0;
}

.user-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.user-stats .stat-item:nth-child(3) {
    grid-column: 1 / -1;
}

.stat-item {
    text-align: center;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 6px;
}

.stat-item h4 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #007cba;
    margin: 0;
}

.stat-item p {
    margin: 0.25rem 0 0 0;
    font-size: 0.8rem;
    color: #6c757d;
}

.form-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

.icon-save::before { content: '💾'; }
.icon-lock::before { content: '🔒'; }
.icon-settings::before { content: '⚙️'; }

@media (max-width: 992px) {
    .content-row {
        flex-direction: column;
    }
    
    .content-col-4,
    .content-col-8 {
        flex: none;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    
    // Load user stats if motorista
    <?php if ($user_profile && $user_profile->profile_name === 'Motorista'): ?>
    loadUserStats();
    <?php endif; ?>
    
    // Profile form submission
    $('#profile-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = window.CarDrive.forms.serializeObject(form);
        
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="icon-loading"></i> Salvando...');
        
        window.CarDrive.ajax.request('update_user_profile', formData, {
            success: function(data) {
                window.CarDrive.utils.showSuccess('Perfil atualizado com sucesso!');
            },
            error: function(error) {
                window.CarDrive.utils.showError('Erro ao atualizar perfil: ' + error);
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Password form submission
    $('#password-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = window.CarDrive.forms.serializeObject(form);
        
        // Validate password confirmation
        if (formData.new_password !== formData.confirm_password) {
            window.CarDrive.utils.showError('As senhas não coincidem');
            return;
        }
        
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="icon-loading"></i> Alterando...');
        
        window.CarDrive.ajax.request('change_password', formData, {
            success: function(data) {
                window.CarDrive.utils.showSuccess('Senha alterada com sucesso!');
                form[0].reset();
            },
            error: function(error) {
                window.CarDrive.utils.showError('Erro ao alterar senha: ' + error);
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Preferences form submission
    $('#preferences-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = window.CarDrive.forms.serializeObject(form);
        
        // Convert checkboxes
        formData.email_notifications = form.find('input[name="email_notifications"]').is(':checked') ? 1 : 0;
        formData.dashboard_auto_refresh = form.find('input[name="dashboard_auto_refresh"]').is(':checked') ? 1 : 0;
        
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="icon-loading"></i> Salvando...');
        
        window.CarDrive.ajax.request('update_user_preferences', formData, {
            success: function(data) {
                window.CarDrive.utils.showSuccess('Preferências salvas com sucesso!');
            },
            error: function(error) {
                window.CarDrive.utils.showError('Erro ao salvar preferências: ' + error);
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Password strength indicator
    $('#new_password').on('input', function() {
        var password = $(this).val();
        var strength = getPasswordStrength(password);
        
        $(this).siblings('.password-strength').remove();
        
        if (password.length > 0) {
            var strengthClass = 'weak';
            var strengthText = 'Fraca';
            
            if (strength >= 3) {
                strengthClass = 'strong';
                strengthText = 'Forte';
            } else if (strength >= 2) {
                strengthClass = 'medium';
                strengthText = 'Média';
            }
            
            $(this).after('<small class="password-strength text-' + strengthClass + '">Força: ' + strengthText + '</small>');
        }
    });
    
    function getPasswordStrength(password) {
        var strength = 0;
        
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        return strength;
    }
    
    function loadUserStats() {
        window.CarDrive.ajax.request('get_user_stats', {}, {
            success: function(data) {
                $('#my-routes').text(data.total_routes || 0);
                $('#my-km').text((data.total_km || 0) + ' km');
                $('#my-rating').text(data.average_rating ? data.average_rating.toFixed(1) + '★' : 'N/A');
            }
        });
    }
    
});
</script>
