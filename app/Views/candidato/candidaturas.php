<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Minhas Candidaturas</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <h1>Minhas Candidaturas</h1>

    <table border="1">
        <tr>
            <th>Vaga</th>
            <th>Data</th>
            <th>Status</th>
        </tr>

        <?php foreach ($candidaturas as $candidatura) { ?>

            <tr>
                <td><?php echo esc($candidatura->vaga) ?></td>
                <td><?php echo esc($candidatura->data) ?></td>
                <td><?php echo esc($candidatura->status) ?></td>
            </tr>

        <?php } ?>

    </table>

    <?php if (empty($candidaturas)) { ?>
        <p>Nenhuma candidatura encontrada.</p>
    <?php } ?>

    <a href="<?php echo base_url('candidato') ?>">Voltar</a>

</body>
</html>