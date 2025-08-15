# Como Usar o Car Drive Management System

## 🚀 Acesso ao Sistema

### Página Principal (Raiz)
Agora quando você acessar `http://car-drive.local`, será automaticamente redirecionado para o dashboard do sistema.

### URLs Diretas
- **Dashboard**: `http://car-drive.local/car-drive/dashboard`
- **Empresas**: `http://car-drive.local/car-drive/empresas`
- **Motoristas**: `http://car-drive.local/car-drive/motoristas`
- **Veículos**: `http://car-drive.local/car-drive/veiculos`
- **Passageiros**: `http://car-drive.local/car-drive/passageiros`
- **Rotas**: `http://car-drive.local/car-drive/rotas`
- **Orçamentos**: `http://car-drive.local/car-drive/orcamentos`
- **Relatórios**: `http://car-drive.local/car-drive/relatorios`
- **Perfil**: `http://car-drive.local/car-drive/perfil`

## 👤 Primeiro Acesso

### 1. Criar Usuário Administrador
1. Vá para **WordPress Admin** (`http://car-drive.local/wp-admin`)
2. **Usuários > Adicionar Novo**
3. Crie um usuário com role **Administrador**
4. Ou use um usuário existente

### 2. Atribuir Permissões
O sistema automaticamente adiciona as capabilities necessárias ao role de Administrador.

### 3. Acessar o Sistema
1. Acesse `http://car-drive.local`
2. Você será redirecionado para o dashboard
3. Faça login com suas credenciais do WordPress

## 🏢 Configuração Inicial

### 1. Empresas
- Acesse **Empresas** no menu
- Adicione sua empresa com dados completos
- Esta será a empresa principal do sistema

### 2. Perfis de Usuário
O sistema já cria automaticamente:
- **Administrador**: Acesso total
- **Gerente**: Gerenciamento de operações
- **Motorista**: Acesso limitado

### 3. Usuários
- Crie usuários no WordPress Admin
- Atribua os roles apropriados
- Configure perfis específicos no sistema

## 📊 Funcionalidades Principais

### Dashboard
- Visão geral do sistema
- Estatísticas de empresas, motoristas, veículos
- Gráficos de receitas e status de veículos
- Rotas recentes

### Gestão de Empresas
- Cadastro completo de empresas
- Dados fiscais e de contato
- Horários de funcionamento

### Gestão de Motoristas
- Cadastro de motoristas
- Vínculo com empresas
- Dados da CNH e documentos

### Gestão de Veículos
- Cadastro de veículos
- Informações técnicas
- Status (ativo, manutenção, inativo)

### Gestão de Passageiros
- Cadastro de passageiros
- Importação em massa via CSV
- Dados de contato e endereço

### Gestão de Rotas
- Criação de rotas
- Associação de motoristas e veículos
- Cálculo de distâncias (integração Google Maps)

### Orçamentos
- Criação de orçamentos
- Aprovação e status
- Exportação para PDF

### Relatórios
- Relatórios financeiros
- Relatórios de rotas
- Relatórios de veículos

## 🔧 Configurações Avançadas

### Permissões
- **Administrador**: Acesso total a todos os módulos
- **Gerente**: Pode gerenciar operações, mas não deletar
- **Motorista**: Apenas visualização de rotas e passageiros

### Integração Google Maps
Para usar o cálculo de distâncias:
1. Obtenha uma API Key do Google Maps
2. Configure no arquivo de configuração
3. As rotas calcularão automaticamente distâncias

### Backup e Manutenção
- Faça backup regular do banco de dados
- Monitore os logs do sistema
- Mantenha o WordPress e plugins atualizados

## 🆘 Suporte

### Problemas Comuns
1. **Erro de permissão**: Verifique se o usuário tem o role correto
2. **Página não encontrada**: Ative as regras de rewrite no WordPress
3. **Erro de banco**: Verifique se as tabelas foram criadas

### Logs de Erro
- Ative o debug no `wp-config.php`
- Verifique os logs do WordPress
- Use o arquivo `debug.php` para diagnóstico

## 📱 Interface Responsiva

O sistema é totalmente responsivo e funciona em:
- ✅ Desktop
- ✅ Tablet
- ✅ Smartphone

## 🔄 Atualizações

Para atualizar o sistema:
1. Faça backup do banco de dados
2. Substitua os arquivos do plugin
3. Ative o plugin novamente
4. Verifique se tudo está funcionando

---

**Sistema Car Drive Management** - Adaptação de Laravel para WordPress 