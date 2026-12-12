<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Candidaturas - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <h1>Candidaturas Cadastradas</h1>
    <a href="<?php echo base_url('admin') ?>">Voltar ao painel</a>
    <br><br>
    <a href="<?php echo base_url('admin/candidaturas/inserir') ?>">Nova Candidatura</a>
    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>ID do Candidato</th>
                <th>ID da Vaga</th>
                <th>Data</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($candidaturas as $candidatura) : ?>
                <tr>
                    <td><?php echo $candidatura->id ?></td>
                    <td><?php echo $candidatura->id_candidato ?></td>
                    <td><?php echo $candidatura->id_vaga ?></td>
                    <td><?php echo $candidatura->data ?></td>
                    <td><?php echo $candidatura->status ?></td>
                    <td>
                        <a href="<?php echo base_url('admin/candidaturas/editar/' . $candidatura->id) ?>">Editar</a>

                        <form method="POST" action="<?php echo base_url('admin/candidaturas/excluir/' . $candidatura->id) ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</body>
</html>