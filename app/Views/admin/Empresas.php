<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Empresas - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>
    <h1>Empresas Cadastradas</h1>

    <?php if (service('session')->getFlashdata('msg')) { ?>
        <p>
            <?php echo esc(service('session')->getFlashdata('msg')) ?>
        </p>
    <?php } ?>

    <a href="<?php echo base_url('admin') ?>">Voltar ao painel</a>
    <br><br>
    <a href="<?php echo base_url('admin/empresas/inserir') ?>">Nova Empresa</a>
    <br><br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CNPJ</th>
                <th>E-mail</th>
                <th>Cidade</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($empresas as $empresa) : ?>
                <tr>
                    <td><?php echo $empresa->id ?></td>
                    <td><?php echo $empresa->nome ?></td>
                    <td><?php echo $empresa->cnpj ?></td>
                    <td><?php echo $empresa->email ?></td>
                    <td><?php echo $empresa->cidade ?></td>
                    <td>
                        <a href="<?php echo base_url('admin/empresas/editar/' . $empresa->id) ?>">Editar</a>
                        <form method="POST" action="<?php echo base_url('admin/empresas/excluir/' . $empresa->id) ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</body>
</html>