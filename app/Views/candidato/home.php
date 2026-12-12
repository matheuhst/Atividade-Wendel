<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Candidato - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <h1>Painel do Candidato</h1>

    <p>Olá, <?php echo esc(service('session')->get('nome')) ?>!</p>

    <h2>Menu</h2>

    <ul>
        <li>Vagas disponíveis</li>
        <li>Minhas candidaturas</li>
    </ul>

    <a href="<?php echo base_url('logout') ?>">Sair</a>

</body>
</html>