<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Candidaturas Recebidas</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <h1>Candidaturas Recebidas</h1>

    <table border="1">
        <tr>
            <th>Candidato</th>
            <th>Vaga</th>
            <th>Data</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($candidaturas as $candidatura) { ?>

            <tr>
                <td><?php echo esc($candidatura->candidato) ?></td>
                <td><?php echo esc($candidatura->vaga) ?></td>
                <td><?php echo esc($candidatura->data) ?></td>
                <td><?php echo esc($candidatura->status) ?></td>

                <td>
                    <?php if ($candidatura->id_candidato !== null) { ?>
                        <form method="post" action="<?php echo base_url('empresa/candidaturas/status/' . $candidatura->id) ?>">
                            <?php echo csrf_field() ?>

                            <button type="submit" name="status" value="Aprovada">
                                Aprovar
                            </button>

                            <button type="submit" name="status" value="Rejeitada">
                                Rejeitar
                            </button>
                        </form>
                    <?php } else { ?>
                        <span>Ações indisponíveis</span>
                    <?php } ?>
                </td>
            </tr>

        <?php } ?>

    </table>

    <?php if (empty($candidaturas)) { ?>
        <p>Nenhuma candidatura recebida.</p>
    <?php } ?>

    <a href="<?php echo base_url('empresa') ?>">Voltar</a>

</body>
</html>