# EventHub

Plataforma web de gestão de eventos e venda de bilhetes.

Projeto desenvolvido no âmbito da formação Full Stack Web Development — Master D Portugal.

## Tecnologias

- PHP 8+
- MySQL
- PDO
- HTML5
- CSS3
- Bootstrap 5
- JavaScript Vanilla

## Funcionalidades

- Registo e autenticação de clientes.
- Consulta e pesquisa de eventos.
- Gestão de carrinho de compras.
- Compra de bilhetes.
- Histórico de compras.
- Gestão de perfil.
- Formulário de contacto.
- Painel administrativo.
- Gestão de eventos, utilizadores e compras.
- Diferenciação de permissões entre administradores.

## Estrutura do projeto

```text
eventhub/
├── app/
│   ├── config/
│   ├── includes/
│   └── models/
├── database/
│   ├── eventhub_db.sql
│   └── migration_update.sql
├── docs/
│   └── EventHub-Documentacao.md
├── public/
│   ├── admin/
│   └── assets/
└── scripts/
    └── create-first-super-admin.php
```

## Instalação

1. Instalar o XAMPP com PHP e MySQL.
2. Colocar o projeto na pasta `htdocs/eventhub`.
3. Iniciar Apache e MySQL.
4. Criar a base de dados `eventhub_db`.
5. Importar `database/eventhub_db.sql` através do phpMyAdmin.
6. Configurar a ligação à base de dados em `app/config/db.php`.
7. Criar o primeiro superadministrador através do terminal:

```bash
php scripts/create-first-super-admin.php
```

No Windows com XAMPP:

```powershell
C:\xampp\php\php.exe scripts/create-first-super-admin.php
```

O script só permite a configuração inicial quando ainda não existe um utilizador com o perfil `super_admin`.

## Acesso

Depois da instalação, aceder a:

```text
http://localhost/eventhub/public/
```

## Perfis de utilizador

- **Visitante:** consulta eventos e utiliza o formulário de contacto.
- **Cliente:** gere o perfil e realiza compras.
- **Administrador:** gere eventos, compras e mensagens.
- **Superadministrador:** possui também permissões de gestão de utilizadores e administradores.

## Documentação

A documentação técnica e funcional encontra-se em:

`docs/EventHub-Documentacao.md`

## Segurança

- Palavras-passe protegidas com hashing.
- Autenticação baseada em sessões.
- Controlo de acesso por perfil.
- Ligação à base de dados através de PDO.
- Configurações da aplicação separadas da pasta pública.
- Criação inicial do superadministrador através de script exclusivamente CLI.

---

Desenvolvido por Nelson Geovetty Jaime.