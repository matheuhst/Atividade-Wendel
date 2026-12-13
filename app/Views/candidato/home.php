<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Candidato - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <h1>Painel do Candidato</h1>

    <?php if ($candidato) { ?>

        <p>Nome: <?php echo esc($candidato->nome) ?></p>
        <p>E-mail: <?php echo esc($candidato->email) ?></p>
        <p>Telefone: <?php echo esc($candidato->telefone) ?></p>

        <h2>Menu</h2>

        <ul>
            <li>
                <a href="<?php echo base_url('/') ?>">
                    Vagas Disponíveis
                </a>
            </li>
            <li>
                <a href="<?php echo base_url('candidato/candidaturas') ?>">
                    Minhas candidaturas
                </a>
            </li>
        </ul>

    <?php } else { ?>

        <p>Nenhum candidato vinculado a este usuario.</p>

    <?php } ?>

    <a href="<?php echo base_url('logout') ?>">Sair</a>

</body>
</html>