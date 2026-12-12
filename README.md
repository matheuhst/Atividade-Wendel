# CLTinder - Sistema de Vagas de Emprego

# ACESSAR O PAINEL ADMINISTRATIVO: 
usuário: admin // senha: admin
Como está mostrado mais abaixo.

## Sobre o projeto

Sistema web desenvolvido em PHP utilizando o framework
CodeIgniter 4, com o objetivo de permitir a publicação
de vagas de emprego e o gerenciamento de candidaturas.

## Tecnologias utilizadas

- PHP
- CodeIgniter 4
- MySQL
- HTML
- CSS
- Composer
- CI4Auth
- WampServer

## Banco de dados

Nome do banco: vagas_emprego

O banco de dados possui cinco tabelas:

- usuarios
- empresas
- candidatos
- vagas
- candidaturas

## Perfis de acesso

### Administrador

- Gerenciar o cadastro de empresas.
- Criar contas de acesso para empresas.
- Gerenciar o cadastro de candidatos.
- Consultar candidaturas.

### Empresa

- Visualizar seus dados cadastrais.
- Publicar e gerenciar suas próprias vagas.
- Consultar candidaturas recebidas.
- Aprovar ou rejeitar candidaturas.

### Candidato

- Realizar seu próprio cadastro.
- Visualizar seus dados cadastrais.
- Consultar vagas disponíveis.
- Solicitar candidaturas.
- Acompanhar o status de suas candidaturas.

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

