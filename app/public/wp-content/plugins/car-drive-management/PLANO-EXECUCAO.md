# Plano de Execução – Car Drive Management

Este documento guia a sequência de melhorias e testes para levar o sistema ao padrão de produção, com passos curtos e verificáveis.

## Convenções
- Sempre testar em aba logada como admin.
- Em dev, o AJAX aceita nonce `test`. No console, use: `window.carDriveAjax?.nonce || 'test'`.
- URLs principais:
  - Dashboard: `/car-drive/dashboard`
  - Empresas: `/car-drive/empresas`
  - Motoristas: `/car-drive/motoristas`
  - Veículos: `/car-drive/veiculos`
  - Passageiros: `/car-drive/passageiros`
  - Rotas: `/car-drive/rotas`

---

## Fase 1 — Organização e Padronização (prioridade alta)

- [x] Criar pasta `dev/` para armazenar scripts de teste/correção temporários
- [x] Mover arquivos de correção/backup/diagnóstico para `dev/` (ou remover se obsoletos)
  - Sugeridos: `diagnostico-*.php`, `debug-*.php`, `teste-*.php`, `DIAGNOSTICO-*.php`
  - Ex.: `diagnostico-page-not-found.php`, `diagnostico-status.php`, `DIAGNOSTICO-TOGGLE-ROTAS.php`, `debug-mobile-menu.php`, `teste-ajax-400.php`
- [x] Padronizar handlers AJAX (nonce/perm/códigos de retorno):
  - Padrão: `wp_send_json_success({ ... })` e `wp_send_json_error(message|{errors})`
  - Verificação de `nonce` (aceita `test` em dev)
  - Checagem de capabilities centralizada (admin ou perfis do sistema)
- [x] Corrigir assets com MIME errado (CSS/JS retornando HTML/404)
  - Conferir paths em `car-drive-management.php` (enqueue) e existência dos arquivos em `assets/`
  - Verificar regras de 404/redirect (Nginx/Apache) que retornam HTML para `.css`
  - Estado atual: desabilitado `menu-desktop-fix.css` no enqueue

### Testes
- [x] Abrir Dashboard sem erros de console
- [x] Acessar páginas listadas acima e confirmar ausência de 404 em assets

---

## Fase 2 — Migração de Veículos (compatibilizar schema) (prioridade alta)

Objetivo: unificar campos legados e atuais. Há ambientes com `capacidade` (legado) e outros com `capacidade_passageiros`, `capacidade_carga`, etc.

- [x] Criar rotina de migração (PHP) que:
  - Detecta colunas com `SHOW COLUMNS` e cria as ausentes (`ALTER TABLE`)
  - Mapeia `capacidade` → `capacidade_passageiros` quando necessário
  - Garante presença de `status` (`ativo|manutencao|inativo`)
- [x] Expor endpoint Admin `car_drive_migrate_veiculos_schema` e atalho `?car_drive_migrate_veiculos=1`
- [ ] Atualizar seed/teste para usar o mapeamento dinâmico (feito)

### Testes
1) Popular dados (se necessário):
   - GET: `/?car_drive_seed=1`
2) Executar migração:
   - [ ] GET: `/?car_drive_migrate_veiculos=1` (logado admin)
   - [ ] Console/Network mostra sucesso (200 com JSON se via AJAX)
3) Abrir `/car-drive/veiculos` e validar:
   - [ ] 5 veículos listados (seeds)
   - [ ] Colunas e status exibidos corretamente

---

## Fase 3 — Dashboard Real (prioridade média)

- [x] Garantir contadores reais via `car_drive_get_dashboard_data`:
  - Empresas ativas
  - Motoristas ativos
  - Veículos (definir: contar todos ou só ativos; hoje: ativos)
  - Rotas em `agendada|em_andamento`
- [x] Gráficos:
  - Receitas – últimos 30 dias (tabela `car_drive_orcamentos`) – exibir 0 se não houver dados
  - Status dos veículos – ativos/manutenção/inativos
- [x] Atividades recentes – últimas rotas e veículos em manutenção (lista server-side + endpoint pronto)
- [x] Placeholders legíveis quando não houver dados

### Testes
- [x] Abrir `/car-drive/dashboard` e conferir:
  - Contadores diferentes de “-”
  - Sem alertas visuais no topo do dashboard
  - Placeholders somem e “Rotas Recentes” lista as últimas 5 rotas (com paradas)

---

## Fase 4 — Orçamentos (skeleton → completo) (prioridade alta)

- [ ] Tabelas: `car_drive_orcamentos`, `car_drive_orcamento_items` (já há base em `class-database.php`)
- [ ] Handlers AJAX: CRUD + cálculo automático (distância/tempo, margem, impostos)
- [ ] UI: criação/edição com itens, resumo, conversão de orçamento → rota
- [ ] Geração de PDF (ex.: dompdf)

### Testes
- [ ] Criar orçamento
- [ ] Aprovar → rota criada
- [ ] Gerar PDF

---

## Fase 5 — E-mails (prioridade média)

- [ ] Configuração SMTP em settings
- [ ] Templates: nova rota, orçamento aprovado, alertas de vencimento
- [ ] Log de e-mails (tabela simples) + reenvio

### Testes
- [ ] Enviar/receber e-mail de orçamento aprovado
- [ ] Conferir log de e-mails

---

## Fase 6 — Melhorias opcionais (PWA, WhatsApp, Analytics) (prioridade baixa)

- PWA: manifest + SW com cache offline das páginas-chave
- WhatsApp: deep link para envio de links de rota/orçamento
- Analytics: painéis de ocupação, receita/km, SLAs e exportações

---

## Anexos – Snippets Úteis

### Teste AJAX (debug)
```js
// Debug de conectividade
jQuery.post('/wp-admin/admin-ajax.php', {
  action: 'car_drive_debug',
  nonce: window.carDriveAjax?.nonce || 'test'
}, console.log);
```

### Seed de testes
- GET: `/?car_drive_seed=1`

---

## Checklist de Conclusão
- [ ] Dashboard com contadores e gráficos reais
- [ ] Veículos migrados (schema unificado) e listagem consistente
- [ ] Handlers AJAX padronizados (nonce/perm/retornos)
- [ ] Estrutura do plugin limpa (sem arquivos temporários no root)
- [ ] Orçamentos + PDFs em produção
- [ ] E-mails transacionais funcionando (SMTP + logs)

---

Caso queira, podemos executar agora a Fase 2 (Migração de Veículos) e, em seguida, a Fase 3 (Dashboard) diretamente no código.

