# EventHub — Documentação do Projeto

Projeto Final — Formação Web Development, Master D Portugal

## 1. Visão Geral

EventHub é uma plataforma web para gestão de eventos e venda de bilhetes, desenvolvida em PHP puro (sem frameworks), com PDO/MySQL, HTML5, CSS3, Bootstrap 5 e JavaScript Vanilla.

A aplicação suporta três perfis de utilizador com controlo de acesso por sessão e por role:

- **Visitante** — navega e pesquisa eventos sem autenticação e pode enviar mensagens através do formulário de contacto.
- **Cliente** — regista-se, compra bilhetes, consulta o histórico de compras e gere o perfil.
- **Administrador** — gere eventos, compras e mensagens de contacto através de um painel dedicado.
- **Superadministrador** — tem acesso total, incluindo a gestão de utilizadores e a criação de administradores secundários.

## 2. Requisitos e Instalação (XAMPP)

### Requisitos

- XAMPP (PHP 8+ e MySQL 8+).
- Navegador web atualizado.

### Passos de instalação

1. Copiar a pasta do projeto para `htdocs/eventhub` dentro da instalação do XAMPP.
2. Iniciar os módulos Apache e MySQL no painel de controlo do XAMPP.
3. Criar a base de dados através do phpMyAdmin e importar o ficheiro `database/eventhub_db.sql`.
4. Se estiver a atualizar uma base de dados já existente (versão anterior), importar também `database/migration_update.sql`.
5. Confirmar as credenciais de ligação em `app/config/db.php`.
6. Criar a primeira conta de superadministrador através do procedimento de configuração inicial disponibilizado no projeto.
7. Aceder à aplicação através do URL base configurado em `app/config/config.php`: `http://localhost/eventhub/public/`.

## 3. Configuração do Administrador

O EventHub não disponibiliza credenciais administrativas predefinidas.

Numa instalação nova, depois de criar a base de dados e importar o ficheiro `database/eventhub_db.sql`, o primeiro superadministrador deve ser criado através do script de configuração inicial.

Na raiz do projeto, executa:

```bash
php scripts/create-first-super-admin.php
```

Em ambientes Windows com XAMPP, também podes executar:

```powershell
C:\xampp\php\php.exe scripts/create-first-super-admin.php
```

O script solicita o nome, o email e uma palavra-passe, criando a primeira conta com o perfil `super_admin`.

Por segurança, o procedimento só pode ser executado através da linha de comandos e deixa de estar disponível quando já existe um superadministrador.

## 4. Estrutura de Pastas

```text
eventhub/
├── public/                 (document root — ponto de entrada da aplicação)
│   ├── index.php, events.php, event-details.php
│   ├── login.php, register.php, logout.php
│   ├── cart.php, cart-add.php, cart-remove.php
│   ├── checkout.php, purchase-history.php, profile.php
│   ├── contact.php
│   └── admin/              (dashboard, eventos, utilizadores, compras, mensagens)
├── app/
│   ├── config/             (config.php, db.php — ligação PDO)
│   ├── models/             (User, Event, Cart, Purchase, Message, ...)
│   └── includes/           (auth.php, navbar.php, ...)
├── database/
│   ├── eventhub_db.sql
│   └── migration_update.sql
└── docs/
    └── EventHub-Documentacao.md
```

A separação entre `public/` (document root do servidor web) e `app/config` (fora do alcance público) evita o acesso direto a ficheiros de configuração e modelos.

## 5. Funcionalidades

### 5.1 Autenticação

- Registo e login de clientes.
- Gestão de sessões e recuperação de sessões antigas ou incompletas.
- Controlo de acesso baseado nos perfis de utilizador.

### 5.2 Eventos

- Listagem pública com pesquisa por título e data.
- Página de detalhes com lugares disponíveis calculados em tempo real.
- Desativação automática do formulário de compra quando o evento esgota.

### 5.3 Carrinho e Checkout

- Atualização de quantidades e cálculo automático do total.
- Controlo da disponibilidade real de lugares.
- Checkout com transação e registo do preço e título do evento no momento da compra.
- Histórico de compras detalhado.

### 5.4 Perfil

- Edição de nome e telefone.
- Alteração segura da palavra-passe, com validação obrigatória da palavra-passe atual.
- Resumo das últimas compras com acesso ao histórico completo.

### 5.5 Contacto

- Formulário público de contacto que guarda as mensagens na base de dados.
- Painel administrativo com listagem, marcação como lida e eliminação de mensagens.

### 5.6 Painel de Administração

- Dashboard com estatísticas e últimas compras.
- Gestão de eventos: criar, editar, cancelar, reativar, eliminar logicamente e carregar imagens.
- Gestão de utilizadores: consultar, editar e gerir contas.
- Gestão de compras: consulta de compras e alteração de estado.
- Gestão de mensagens de contacto.

### 5.7 Perfis de Administrador

- **super_admin:** acesso total, incluindo gestão de utilizadores e criação de administradores secundários.
- **admin:** acesso ao dashboard, eventos, compras e mensagens, sem acesso à gestão de utilizadores.

## 6. Tecnologias Utilizadas

- PHP 8+ com PDO (sem frameworks).
- MySQL 8+.
- HTML5, CSS3 e Bootstrap 5.
- JavaScript Vanilla.

## 7. Notas Finais

Este documento acompanha a entrega do projeto final EventHub e resume a instalação, o acesso administrativo, a estrutura de código e as funcionalidades implementadas no âmbito da formação Web Development (Master D Portugal).