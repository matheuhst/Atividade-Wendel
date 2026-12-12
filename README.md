# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Configuração do projeto

1. Clonar o repositório.
2. Abrir o projeto no VS Code.
3. Instalar as dependências utilizando:

```bash
composer install
```

4. Criar o banco de dados vagas_emprego no phpMyAdmin.
5. Importar o arquivo vagas_emprego.sql.
6. Criar o arquivo .env com base no arquivo env.
7. Configurar a conexão com o banco de dados.

Exemplo de configuração do arquivo .env:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = vagas_emprego
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
```

A configuração acima considera uma instalação local
do WampServer com suas credenciais padrão.

## Cadastro inicial do administrador

Para o primeiro acesso, é necessário cadastrar um
administrador na tabela usuarios pelo phpMyAdmin.

Primeiramente, gerar o hash da senha utilizando o
seguinte comando no terminal Git Bash:

```bash
php -r 'echo password_hash("SuaSenhaLocal123", PASSWORD_DEFAULT), PHP_EOL;'
```

A senha apresentada é apenas um exemplo para testes
locais e pode ser substituída.

Depois, inserir um registro na tabela usuarios:

| Campo | Valor |
|-------|-------|
| id | Automático |
| nome | Administrador |
| usuario | admin |
| senha | Hash gerado pelo PHP |
| tipo | admin |

Não é necessário vincular o administrador a nenhuma
empresa ou candidato.

## Executar o projeto

Na raiz do projeto, executar:

```bash
php spark serve
```

Endereço do sistema:

http://localhost:8080/

Endereço de login:

http://localhost:8080/login

### Acesso administrativo

Usuário: admin

Senha: admin

As contas de empresas são criadas pelo administrador.
As contas de candidatos são criadas pelo formulário
público de cadastro.

## Validações e controle de acesso

- Armazenamento de senhas utilizando hash.
- Controle de acesso por perfil de usuário.
- Proteção das rotas administrativas.
- Relacionamento entre usuários, empresas e candidatos.
- Restrição de candidaturas duplicadas.
- Consulta de candidaturas conforme o usuário autenticado.
- Proteção dos vínculos cadastrais durante edição e exclusão.

## Situação do desenvolvimento

Autenticação, cadastros, relacionamentos e painéis
implementados.

O módulo de candidaturas está desenvolvido, aguardando
os testes completos de integração.

O módulo de vagas encontra-se em desenvolvimento e
será integrado posteriormente.

