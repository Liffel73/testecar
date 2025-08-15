<div class="car-drive-login">
    <div class="login-container">
        <div class="login-header">
            <h1>Car Drive Management</h1>
            <p>Sistema de Gestão de Transportes</p>
        </div>
        
        <form id="car-drive-login-form" class="login-form">
            <div class="form-group">
                <label for="username">Usuário</label>
                <input type="text" id="username" name="username" class="form-control" required autocomplete="username">
                <div class="invalid-feedback"></div>
            </div>
            
            <div class="form-group">
                <label for="password">Senha</label>
                <div class="password-input-group">
                    <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <span class="show-text">Mostrar</span>
                        <span class="hide-text" style="display:none;">Ocultar</span>
                    </button>
                </div>
                <div class="invalid-feedback"></div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" id="remember"> 
                    <span class="checkmark"></span>
                    Lembrar de mim
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <span class="btn-text">Entrar</span>
                <span class="btn-loading" style="display:none;">
                    <span class="spinner"></span>
                    Entrando...
                </span>
            </button>
            
            <div class="login-links">
                <a href="#" onclick="showForgotPassword()">Esqueceu a senha?</a>
            </div>
        </form>
        
        <div id="login-message" class="message"></div>
        
        <!-- Forgot Password Modal -->
        <div id="forgot-password-modal" class="modal" style="display:none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Recuperar Senha</h3>
                    <button type="button" class="modal-close" onclick="closeForgotPasswordModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="forgot-password-form">
                        <div class="form-group">
                            <label for="reset-email">E-mail ou nome de usuário</label>
                            <input type="text" id="reset-email" name="user_login" class="form-control" required>
                            <small>Digite seu e-mail ou nome de usuário para receber as instruções de recuperação.</small>
                        </div>
                        <button type="submit" class="btn btn-primary">Enviar Instruções</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Login Styles */
.car-drive-login {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    padding: 40px;
    width: 100%;
    max-width: 420px;
    position: relative;
}

.login-header {
    text-align: center;
    margin-bottom: 30px;
}

.login-header h1 {
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 2rem;
    font-weight: 600;
}

.login-header p {
    color: #7f8c8d;
    font-size: 0.95rem;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #34495e;
    font-weight: 500;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e1e8ed;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-control.is-invalid {
    border-color: #e74c3c;
}

.invalid-feedback {
    color: #e74c3c;
    font-size: 0.875rem;
    margin-top: 5px;
    display: none;
}

.form-control.is-invalid + .invalid-feedback {
    display: block;
}

.password-input-group {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #7f8c8d;
    cursor: pointer;
    font-size: 0.875rem;
    padding: 4px 8px;
}

.password-toggle:hover {
    color: #34495e;
}

.checkbox-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 0.95rem;
    color: #34495e;
}

.checkbox-label input[type="checkbox"] {
    margin-right: 8px;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.btn-block {
    width: 100%;
}

.btn-loading {
    display: flex;
    align-items: center;
    justify-content: center;
}

.spinner {
    width: 16px;
    height: 16px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 8px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.login-links {
    text-align: center;
    margin-top: 20px;
}

.login-links a {
    color: #667eea;
    text-decoration: none;
    font-size: 0.95rem;
}

.login-links a:hover {
    text-decoration: underline;
}

.message {
    margin-top: 20px;
}

.alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    border-left: 4px solid;
}

.alert-success {
    background-color: #d4edda;
    border-color: #27ae60;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #e74c3c;
    color: #721c24;
}

.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: white;
    border-radius: 12px;
    padding: 30px;
    width: 90%;
    max-width: 400px;
    position: relative;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #7f8c8d;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-close:hover {
    color: #34495e;
}

@media (max-width: 480px) {
    .login-container {
        padding: 30px 20px;
        margin: 10px;
    }
    
    .login-header h1 {
        font-size: 1.5rem;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    
    // Get WordPress AJAX data from localized script
    var ajaxUrl = window.carDriveAjax ? window.carDriveAjax.ajax_url : '/wp-admin/admin-ajax.php';
    var homeUrl = window.carDriveAjax ? window.carDriveAjax.plugin_url.replace('/wp-content/plugins/car-drive-management/', '') : '';
    
    // Login form submission
    $('#car-drive-login-form').on('submit', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $submitBtn = $form.find('button[type="submit"]');
        var $username = $('#username');
        var $password = $('#password');
        var $remember = $('#remember');
        
        // Clear previous errors
        clearFormErrors($form);
        
        // Basic validation
        var isValid = true;
        
        if (!$username.val().trim()) {
            showFieldError($username, 'Nome de usuário é obrigatório');
            isValid = false;
        }
        
        if (!$password.val()) {
            showFieldError($password, 'Senha é obrigatória');
            isValid = false;
        }
        
        if (!isValid) {
            return;
        }
        
        // Show loading state
        $submitBtn.prop('disabled', true);
        $submitBtn.find('.btn-text').hide();
        $submitBtn.find('.btn-loading').show();
        
        // Perform login request
        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: {
                action: 'car_drive_login',
                username: $username.val().trim(),
                password: $password.val(),
                remember: $remember.is(':checked') ? 1 : 0
                // Removido o nonce para simplificar o login
            },
            success: function(response) {
                if (response.success) {
                    showMessage('Login realizado com sucesso! Redirecionando...', 'success');
                    
                    // Redirect after success
                    setTimeout(function() {
                        var redirectUrl = response.data && response.data.redirect 
                            ? response.data.redirect 
                            : homeUrl + '/car-drive/dashboard';
                        window.location.href = redirectUrl;
                    }, 1500);
                } else {
                    var errorMessage = response.data || 'Erro no login. Verifique suas credenciais.';
                    showMessage(errorMessage, 'error');
                    resetLoginButton($submitBtn);
                }
            },
            error: function(xhr, status, error) {
                console.error('Login AJAX Error:', error);
                showMessage('Erro de conexão. Tente novamente.', 'error');
                resetLoginButton($submitBtn);
            }
        });
    });
    
    // Forgot password form
    $('#forgot-password-form').on('submit', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $email = $('#reset-email');
        var $submitBtn = $form.find('button[type="submit"]');
        
        if (!$email.val().trim()) {
            showFieldError($email, 'E-mail é obrigatório');
            return;
        }
        
        $submitBtn.prop('disabled', true).text('Enviando...');
        
        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: {
                action: 'wp_ajax_nopriv_lostpassword',
                user_login: $email.val().trim()
            },
            success: function(response) {
                showMessage('Instruções enviadas para seu e-mail!', 'success');
                closeForgotPasswordModal();
                $submitBtn.prop('disabled', false).text('Enviar Instruções');
            },
            error: function() {
                showMessage('Erro ao enviar instruções. Tente novamente.', 'error');
                $submitBtn.prop('disabled', false).text('Enviar Instruções');
            }
        });
    });
    
    // Helper functions
    function showMessage(message, type) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var alertHtml = '<div class="alert ' + alertClass + '">' + message + '</div>';
        
        $('#login-message').html(alertHtml);
        
        // Auto remove success messages
        if (type === 'success') {
            setTimeout(function() {
                $('#login-message').fadeOut();
            }, 3000);
        }
    }
    
    function showFieldError($field, message) {
        $field.addClass('is-invalid');
        $field.siblings('.invalid-feedback').text(message).show();
    }
    
    function clearFormErrors($form) {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').hide();
        $('#login-message').empty();
    }
    
    function resetLoginButton($btn) {
        $btn.prop('disabled', false);
        $btn.find('.btn-text').show();
        $btn.find('.btn-loading').hide();
    }
    
    // Auto-focus first input
    $('#username').focus();
    
    // Enter key support for forms
    $(document).on('keypress', function(e) {
        if (e.which === 13 && $('#car-drive-login-form').is(':visible')) {
            $('#car-drive-login-form').submit();
        }
    });
});

// Password toggle functionality
function togglePassword() {
    var passwordInput = document.getElementById('password');
    var showText = document.querySelector('.password-toggle .show-text');
    var hideText = document.querySelector('.password-toggle .hide-text');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        showText.style.display = 'none';
        hideText.style.display = 'inline';
    } else {
        passwordInput.type = 'password';
        showText.style.display = 'inline';
        hideText.style.display = 'none';
    }
}

// Forgot password modal functions
function showForgotPassword() {
    document.getElementById('forgot-password-modal').style.display = 'flex';
    document.getElementById('reset-email').focus();
}

function closeForgotPasswordModal() {
    document.getElementById('forgot-password-modal').style.display = 'none';
    document.getElementById('forgot-password-form').reset();
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    var modal = document.getElementById('forgot-password-modal');
    if (e.target === modal) {
        closeForgotPasswordModal();
    }
});
</script>
