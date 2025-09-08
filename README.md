# Sistema de Pagamento com QRCode

## 📌 1. Visão Geral do Sistema
**Objetivo**: Permitir pagamentos via QRCode, com suporte a depósitos, saques, geração de cartões virtuais, comprovantes com UUID e rastreabilidade completa.

**Arquitetura sugerida**:  
- Monolítica modular ou microserviços simples em **PHP puro**  
- Camadas:  
  - **Apresentação (Controller)**  
  - **Domínio (Regras de Negócio)**  
  - **Dados (Persistência)**  

**Principais entidades:**
- Usuário (cliente, admin)  
- Conta/Saldo  
- Transação (depósito, saque, pagamento, estorno, transferência)  
- QRCode (dados, valor, origem/destino)  
- Comprovante (UUID, tipo, data, status)  
- Cartão Virtual (número tokenizado, CVV, validade, titular, saldo)  
- Log de Eventos (auditoria)  

---

## 📌 2. Rotas Principais (APIs)

### 🔹 Criação de QRCode de Pagamento
**Endpoint:** `POST /api/qrcode/create`  
**Entrada:**
- valor *(decimal, obrigatório)*  
- moeda *(string, opcional, padrão BRL)*  
- descricao *(string, opcional)*  
- ordem_id ou referencia *(string)*  
- expiracao *(inteiro, minutos, opcional)*  

**Saída:**
- qrcode_id *(UUID)*  
- qr_data *(conteúdo para codificação)*  
- payload_hash ou signature *(opcional)*  
- valor, moeda, descricao, expiracao  

---

### 🔹 Execução de Pagamento via QRCode
**Endpoint:** `POST /api/qrcode/pay`  
**Entrada:**
- qr_data ou qrcode_id  
- pagador_id  
- preferencia_pagamento *(saldo, cartão, transferência)*  
- descricao *(opcional)*  

**Saída:**
- transacao_id *(UUID)*  
- status *(pendente, concluído, falha)*  
- horário, valor, moeda  

---

### 🔹 Comprovante com UUID
**Endpoint:** `GET /api/receipts/{uuid}`  
**Entrada:** uuid *(path)*  
**Saída:**
- tipo, data/hora, valor, moeda, status  
- emissores/destinatários  
- formato JSON ou PDF  

---

### 🔹 Depósito
**Endpoint:** `POST /api/deposit`  
**Entrada:**
- usuario_id ou conta_id  
- valor  
- descricao *(opcional)*  

**Saída:**
- transacao_id, novo_saldo, status  

---

### 🔹 Saque
**Endpoint:** `POST /api/withdraw`  
**Entrada:**
- usuario_id ou conta_id  
- valor  
- destino *(PIX/TED, conta externa)*  

**Saída:**
- transacao_id, novo_saldo, status  

---

### 🔹 Geração de Cartão Virtual
**Endpoint:** `POST /api/card/create`  
**Entrada:**
- usuario_id ou conta_id  
- limite *(opcional)*  
- descricao *(opcional)*  

**Saída:**
- card_id, numero_token, validade, cvv_token, saldo_associado  

---

### 🔹 Rotas Administrativas (Opcional)
- Listar transações: `GET /api/transactions`  
- Obter usuário/conta: `GET /api/users/{id}`  
- Estorno de transação: `POST /api/transactions/{id}/refund`  

---

## 📌 3. Modelo de Dados (Esboço)

### Usuários
- id *(UUID)*  
- nome, email, senha_hash  
- criado_em, atualizado_em  

### Contas
- id *(UUID)*  
- usuario_id *(FK)*  
- saldo, moeda, timestamps  

### Transações
- id *(UUID)*  
- tipo *(DEPOSIT, WITHDRAW, QR_PAY, PURCHASE, REFUND, TRANSFER)*  
- origem_conta_id *(FK)*  
- destino_conta_id *(FK opcional)*  
- valor, moeda, descricao, status, criado_em  
- comprovante_id *(FK)*  

### QRCodes
- id *(UUID)*  
- payload, valor, moeda, descricao  
- expira_em, criado_em, status  

### Comprovantes
- id *(UUID)*  
- transacao_id *(FK)*  
- tipo *(PAYMENT, DEPOSIT, WITHDRAW)*  
- criado_em, url_pdf *(opcional)*  

### Cartões
- id *(UUID)*  
- usuario_id  
- numero_token, cvv_token, validade  
- status *(ATIVO, BLOQUEADO)*  

### Logs de Auditoria
- id *(UUID)*  
- usuario_id, acao, detalhe  
- created_at  

---

## 📌 4. Considerações de Segurança
- **Autenticação/Autorização**: JWT ou sessão segura; RBAC simples  
- **Proteção de Dados**:  
  - Senhas com **bcrypt/argon2**  
  - Tokenização de cartões  
  - Criptografia de payloads sensíveis (QR, CVV)  
- **Integridade**:  
  - Validação de inputs  
  - Assinaturas para payloads  
  - Controle de TTL em QRCodes  
- **Auditoria**:  
  - Logs de todas as ações críticas  
  - Rastreamento detalhado de transações  
- **Conformidade**:  
  - LGPD (dados pessoais)  
  - Evitar dados sensíveis em logs  

---

## 📌 5. Boas Práticas em PHP Puro
**Estrutura sugerida:**
/src
/Controller
/Service
/Repository
/Model
/Util
/config
/public


**Padrões:**
- MVC simples ou Arquitetura Hexagonal  
- Injeção de dependência manual  
- Repositórios para acesso ao DB  
- Validação centralizada  
- Serviços de transação com **BEGIN/COMMIT/ROLLBACK**  

**Extras:**
- UUID v4 com `bin2hex(random_bytes(16))`  
- QRCode: gerar `qr_data` e usar biblioteca PHP para imagem se necessário  

---

📖 **Resumo**: Este sistema fornece uma base modular para pagamentos via QRCode em PHP puro, com suporte a depósitos, saques, cartões virtuais e auditoria, seguindo boas práticas de segurança, rastreabilidade e arquitetura limpa.
