# 🔐 Integração Car Drive + WordPress Users

## ✅ O que foi implementado

### 1. **Handler de Login AJAX**
- Criado arquivo `includes/login-handler.php` com o handler AJAX que estava faltando
- O sistema agora processa corretamente as requisições de login via AJAX
- Integração completa com a classe `CarDriveAuth`

### 2. **Sistema de Capabilities**
O sistema usa 3 níveis de acesso:
- `car_drive_full_access` - Acesso total (empresas, motoristas, veículos, etc.)
- `car_drive_limited_access` - Acesso limitado (sem empresas)
- `car_drive_driver_access` - Apenas visualização (motoristas)

### 3. **Roles Personalizados** (Opcional)
- `car_drive_manager` - Gerente com acesso total
- `car_drive_operator` - Operador com acesso limitado
- `car_drive_driver` - Motorista com acesso básico

## 🚀 Como Usar

### Passo 1: Configurar o Sistema
Acesse: `http://car-drive.local/test-wordpress-login.php`

Clique no botão **"🔧 Configurar Tudo"** para:
- Adicionar capabilities ao role Administrator
- Criar roles personalizados
- Configurar o usuário admin

### Passo 2: Fazer Login
1. Vá para: `http://car-drive.local/car-drive/login`
2. Use suas credenciais do WordPress:
   - **Usuário:** admin (ou qualquer usuário WordPress)
   - **Senha:** sua senha do WordPress

### Passo 3: Gerenciar Usuários

#### Para dar acesso a um usuário existente:
```php
// Via código
$user = get_user_by('login', 'nome_usuario');
$user->add_cap('car_drive_full_access');

// Ou via WordPress Admin
// Vá em Usuários > Editar Usuário > Adicione o role apropriado
```

#### Para criar novos usuários com acesso:
```php
// Criar usuário com role específico
$user_id = wp_create_user('novo_usuario', 'senha123!', 'email@exemplo.com');
$user = new WP_User($user_id);
$user->set_role('car_drive_manager'); // ou outro role
```

## 🔧 Troubleshooting

### Problema: "Usuário não tem permissão para acessar o sistema"
**Solução:** O usuário precisa ter pelo menos uma das capabilities do Car Drive.

Execute isso no functions.php ou via código:
```php
$user = get_user_by('login', 'seu_usuario');
$user->add_cap('car_drive_full_access');
```

### Problema: Login não funciona
1. Verifique se o plugin está ativo
2. Limpe o cache do navegador
3. Verifique o console do navegador para erros JavaScript
4. Acesse `/test-wordpress-login.php` para verificar configurações

### Problema: AJAX retorna erro 400
Certifique-se de que o arquivo `login-handler.php` está sendo incluído:
- Verifique se está em: `includes/login-handler.php`
- Verifique se está sendo incluído em `ajax-handlers.php`

## 📊 Estrutura de Permissões

| Módulo | Full Access | Limited Access | Driver Access |
|--------|-------------|----------------|---------------|
| Dashboard | ✅ | ✅ | ✅ |
| Empresas | ✅ | ❌ | ❌ |
| Motoristas | ✅ | ✅ | 👁️ (só leitura) |
| Veículos | ✅ | ✅ | 👁️ (só leitura) |
| Passageiros | ✅ | ✅ | 👁️ (só leitura) |
| Rotas | ✅ | ✅ | 👁️ (só leitura) |
| Orçamentos | ✅ | ✅ | ❌ |
| Relatórios | ✅ | ✅ | ❌ |

## 🎯 Benefícios da Integração

1. **Gestão Unificada:** Um único sistema de usuários para WordPress e Car Drive
2. **Segurança:** Aproveita toda a segurança do WordPress (senhas, sessões, etc.)
3. **Flexibilidade:** Use roles e capabilities do WordPress
4. **Facilidade:** Não precisa criar sistema de login separado

## 💡 Dicas Extras

### Verificar se usuário tem acesso via código:
```php
if (current_user_can('car_drive_full_access')) {
    // Usuário tem acesso total
}
```

### Shortcode para mostrar status:
```
[car_drive_status]
```

### Hook para verificar acesso:
```php
add_action('template_redirect', function() {
    if (is_page('car-drive') && !current_user_can('car_drive_full_access')) {
        wp_redirect(home_url('/car-drive/login'));
        exit;
    }
});
```

## ✅ Próximos Passos

1. Teste o login com seu usuário admin
2. Configure outros usuários conforme necessário
3. Personalize os níveis de acesso se precisar
4. Considere usar um plugin de gestão de roles como "User Role Editor" para facilitar

---

**Suporte:** Se tiver problemas, verifique os logs em `/wp-content/plugins/car-drive-management/logs/`
