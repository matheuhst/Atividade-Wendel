<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Candidatos - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <h1>Candidatos Cadastrados</h1>

    <?php if (service('session')->getFlashdata('msg')) { ?>
        <p>
            <?php echo esc(service('session')->getFlashdata('msg')) ?>
        </p>
    <?php } ?>  

    <a href="<?php echo base_url('admin') ?>">Voltar ao painel</a>
    <br><br>

    <a href="<?php echo base_url('admin/candidatos/inserir') ?>">Novo Candidato</a>
    <br><br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($candidatos as $candidato) : ?>
                <tr>
                    <td><?php echo $candidato->id ?></td>
                    <td><?php echo $candidato->nome ?></td>
                    <td><?php echo $candidato->email ?></td>
                    <td><?php echo $candidato->telefone ?></td>
                    <td>
                        <a href="<?php echo base_url('admin/candidatos/editar/' . $candidato->id) ?>">Editar</a>

                        <form method="POST" action="<?php echo base_url('admin/candidatos/excluir/' . $candidato->id) ?>">
                        <?php echo csrf_field() ?>    
                        <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</body>
</html>