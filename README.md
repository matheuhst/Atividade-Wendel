# CLTinder

Sistema local para cadastro e gerenciamento de vagas de emprego.

## Requisitos

- PHP 8.2 ou superior
- Composer
- MySQL e phpMyAdmin (WampServer)

## Como iniciar

1. Inicie o Apache e o MySQL no WampServer.
2. Abra o phpMyAdmin e crie um banco de dados chamado `cltinder`.
3. Selecione esse banco, acesse **Importar** e escolha o arquivo `cltinder.sql`, localizado na pasta do projeto.
4. Na pasta do projeto, instale as dependências:

   ```bash
   composer install

- CI_ENVIRONMENT = development
- app.baseURL = http://localhost:8080/

- database.default.hostname = localhost
- database.default.database = cltinder
- database.default.username = root
- database.default.password =
- database.default.DBDriver = MySQLi
- database.default.port = 3306

- php spark serve

# Acesso inicial
    - Usuário: admin
    - Senha: admin123