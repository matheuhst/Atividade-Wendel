<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel da Empresa - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>
    <h1>Painel da Empresa</h1>
    <p>Olá, <?php echo esc(service('session')->get('nome')) ?>!</p>

    <h2>Gerenciamento</h2>

    <ul>
        <li>
            <a href="<?php echo base_url('empresa/vagas') ?>">
                 Gerenciar Vagas
            </a>    
        </li>
        <li>
            <a href="<?php echo base_url('empresa/candidaturas') ?>">
                Gerenciar candidaturas
            </a>
        </li>
    </ul>
    <a href="<?php echo base_url('logout') ?>">Sair</a>

</body>
</html>