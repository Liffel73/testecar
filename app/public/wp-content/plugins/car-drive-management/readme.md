# Car Drive Management System

Sistema completo de gestão de rotas, motoristas, veículos, clientes e orçamentos com dashboard frontend para WordPress.

## 📋 Informações do Plugin

- **Nome:** Car Drive Management System
- **Versão:** 2.0.0
- **Autor:** Car Drive Team
- **Licença:** GPL v2 or later
- **Requisitos Mínimos:**
  - PHP: 7.4+
  - WordPress: 5.0+
  - MySQL: 5.6+

## 🚀 Funcionalidades Principais

### 1. **Sistema de Autenticação e Permissões**
- Login customizado sem necessidade de acesso ao wp-admin
- Sistema de roles e permissões específicos
- Controle de acesso por perfil (Admin, Gerente, Funcionário, Motorista)
- Rate limiting para prevenir ataques de força bruta
- Log de eventos de segurança

### 2. **Gestão de Empresas**
- Cadastro completo com dados empresariais
- Validação de CNPJ
- Controle de status (ativo/inativo)
- Horários de funcionamento
- Integração com sistema de endereços

### 3. **Gestão de Motoristas**
- Cadastro com dados pessoais e profissionais
- Upload de documentos (CNH, certificados)
- Histórico de viagens
- Integração com sistema de usuários WordPress
- Controle de disponibilidade

### 4. **Gestão de Veículos**
- Cadastro completo de frota
- Controle de manutenções
- Histórico de quilometragem
- Status do veículo (ativo, manutenção, inativo)
- Associação com motoristas

### 5. **Gestão de Rotas**
- Criação de rotas com múltiplas paradas
- Cálculo automático de distâncias
- Estimativa de tempo de viagem
- Status da rota (agendada, em andamento, concluída)
- Integração com mapas

### 6. **Gestão de Passageiros**
- Cadastro de clientes/passageiros
- Histórico de viagens
- Preferências e observações
- Sistema de avaliações

### 7. **Sistema de Orçamentos**
- Criação de orçamentos detalhados
- Múltiplos itens por orçamento
- Cálculo automático de valores
- Status do orçamento (pendente, aprovado, rejeitado)
- Conversão para rota

### 8. **Dashboard e Relatórios**
- Dashboard com estatísticas em tempo real
- Relatórios customizáveis
- Gráficos e visualizações de dados
- Exportação de dados (CSV, PDF)
- Métricas de performance

### 9. **Sistema de Cache e Performance**
- Cache inteligente de consultas
- Otimização de queries do banco
- Compressão de assets
- Lazy loading de recursos

### 10. **Interface Responsiva**
- Design totalmente responsivo
- Menu mobile otimizado
- PWA Ready (Progressive Web App)
- Suporte offline básico

## 📁 Estrutura de Arquivos

```
car-drive-management/
├── assets/
│   ├── css/
│   │   ├── main.css
│   │   ├── dashboard.css
│   │   ├── admin.css
│   │   └── menu-desktop-fix.css
│   └── js/
│       ├── main.js
│       ├── dashboard.js
│       ├── maps.js
│       ├── analytics.js
│       └── mobile-*.js
├── includes/
│   ├── class-ajax-handler.php
│   ├── class-auth.php
│   ├── class-backup.php
│   ├── class-cache.php
│   ├── class-database.php
│   ├── class-error-handler.php
│   ├── class-frontend.php
│   ├── class-installer.php
│   ├── class-permissions.php
│   ├── class-validator.php
│   └── [handlers e utilitários]
├── templates/
│   ├── dashboard.php
│   ├── login.php
│   ├── empresas/
│   ├── motoristas/
│   ├── veiculos/
│   ├── rotas/
│   ├── passageiros/
│   └── orcamentos/
├── logs/
├── backups/
└── car-drive-management.php
```

## 🗄️ Estrutura do Banco de Dados

### Tabelas Principais:
- `wp_car_drive_profiles` - Perfis de usuário
- `wp_car_drive_empresas` - Empresas cadastradas
- `wp_car_drive_motoristas` - Motoristas
- `wp_car_drive_veiculos` - Veículos da frota
- `wp_car_drive_passageiros` - Passageiros/Clientes
- `wp_car_drive_rotas` - Rotas criadas
- `wp_car_drive_paradas` - Paradas das rotas
- `wp_car_drive_manutencoes` - Manutenções de veículos
- `wp_car_drive_orcamentos` - Orçamentos
- `wp_car_drive_orcamento_items` - Itens dos orçamentos
- `wp_car_drive_user_profiles` - Perfis de usuário estendidos

### Tabelas de Relacionamento:
- `wp_car_drive_motorista_veiculo` - Associação motorista-veículo
- `wp_car_drive_rota_passageiro` - Passageiros por rota

## 🔧 Classes Principais

### **CarDriveManagement**
Classe principal do plugin que gerencia:
- Inicialização do sistema
- Hooks e filtros WordPress
- Carregamento de dependências
- Ativação/desativação do plugin

### **CarDriveDatabase**
Gerencia todas as operações de banco de dados:
- Criação e atualização de tabelas
- Queries otimizadas
- Migrações de dados

### **CarDriveAuth**
Sistema de autenticação:
- Login/logout de usuários
- Verificação de permissões
- Tokens de segurança
- Rate limiting

### **CarDriveCache**
Sistema de cache:
- Cache de queries
- Cache de objetos
- Limpeza automática
- Estatísticas de uso

### **CarDriveFrontend**
Gerencia o frontend:
- Roteamento de páginas
- Carregamento de templates
- Enqueue de scripts/styles

### **CarDriveAjaxHandler**
Processa requisições AJAX:
- CRUD operations
- Validação de dados
- Respostas JSON

### **CarDriveErrorHandler**
Sistema de logs e erros:
- Log de erros
- Log de eventos
- Debug e troubleshooting
- Performance tracking

### **CarDriveValidator**
Validação de dados:
- Sanitização de inputs
- Validação de formatos
- Verificação de regras de negócio

### **CarDriveBackup**
Sistema de backup:
- Backup automático
- Restauração de dados
- Exportação de dados

### **CarDriveInstaller**
Instalação e atualização:
- Criação inicial do banco
- Atualizações de versão
- Dados padrão

## 🎯 Endpoints AJAX

### Empresas
- `car_drive_get_empresas` - Listar empresas
- `car_drive_save_empresa` - Salvar empresa
- `car_drive_delete_empresa` - Deletar empresa

### Motoristas
- `car_drive_get_motoristas` - Listar motoristas
- `car_drive_save_motorista` - Salvar motorista
- `car_drive_delete_motorista` - Deletar motorista

### Veículos
- `car_drive_get_veiculos` - Listar veículos
- `car_drive_save_veiculo` - Salvar veículo
- `car_drive_delete_veiculo` - Deletar veículo

### Rotas
- `car_drive_get_rotas` - Listar rotas
- `car_drive_save_rota` - Salvar rota
- `car_drive_delete_rota` - Deletar rota
- `car_drive_update_status_rota` - Atualizar status

### Dashboard
- `car_drive_get_dashboard_data` - Dados do dashboard
- `car_drive_get_stats` - Estatísticas gerais
- `car_drive_get_chart_data` - Dados para gráficos

### Sistema
- `car_drive_login` - Login de usuário
- `car_drive_logout` - Logout
- `car_drive_check_auth` - Verificar autenticação
- `car_drive_clear_cache` - Limpar cache

## 🔒 Segurança

- **Nonces:** Todos os formulários e requisições AJAX usam nonces WordPress
- **Sanitização:** Todos os inputs são sanitizados antes do processamento
- **Escape:** Outputs são escapados apropriadamente
- **SQL:** Uso de prepared statements para prevenir SQL injection
- **XSS:** Proteção contra cross-site scripting
- **CSRF:** Proteção contra cross-site request forgery
- **Rate Limiting:** Limite de tentativas de login

## 📱 Recursos Mobile

- Menu hambúrguer responsivo
- Touch gestures suportados
- Viewport otimizado
- Performance otimizada para dispositivos móveis
- Offline básico com service worker

## ⚙️ Configurações

### Hooks Disponíveis

**Actions:**
- `car_drive_before_save_empresa`
- `car_drive_after_save_empresa`
- `car_drive_before_delete_empresa`
- `car_drive_after_dashboard_load`

**Filters:**
- `car_drive_empresa_data`
- `car_drive_dashboard_stats`
- `car_drive_menu_items`
- `car_drive_user_permissions`

### Shortcodes
- `[car_drive_login]` - Formulário de login
- `[car_drive_dashboard]` - Dashboard público
- `[car_drive_rotas]` - Lista de rotas públicas

## 🛠️ Instalação

1. Faça upload da pasta `car-drive-management` para `/wp-content/plugins/`
2. Ative o plugin através do menu 'Plugins' no WordPress
3. O plugin criará automaticamente as tabelas necessárias
4. Acesse `/car-drive` para acessar o sistema

## 🔄 Atualizações

O sistema verifica automaticamente por atualizações de banco de dados e realiza as migrações necessárias.

## 📝 Logs e Debug

- Logs são armazenados em `/logs/`
- Ative `WP_DEBUG` para logs detalhados
- Sistema de logs com níveis: INFO, WARNING, ERROR, CRITICAL

## 🤝 Suporte

Para suporte, documentação adicional ou reportar bugs, acesse o painel administrativo do plugin em WordPress Admin > Car Drive.

## 📄 Licença

Este plugin é distribuído sob a licença GPL v2 ou posterior.