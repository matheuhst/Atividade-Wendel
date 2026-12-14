<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">CLTinder</span>
            <nav class="app-nav">
                <a class="btn btn-outline" href="<?php echo base_url('admin') ?>">Voltar ao painel</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <h1>Usuários cadastrados</h1>
            <?php $mensagem = service('session')->getFlashdata('msg'); ?>
            <?php if ($mensagem) { ?>
                <p><?php echo esc($mensagem) ?></p>
            <?php } ?>

            <a class="btn" href="<?php echo base_url('admin/usuarios/inserir') ?>">
                Novo usuário
            </a>
            <br><br>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Usuário</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($usuarios)) { ?>
                        <?php foreach ($usuarios as $usuario) { ?>
                            <tr>
                                <td><?php echo esc($usuario->id) ?></td>
                                <td><?php echo esc($usuario->nome) ?></td>
                                <td><?php echo esc($usuario->usuario) ?></td>
                                <td><?php echo esc($usuario->tipo) ?></td>
                                <td>
                                    <a href="<?php echo base_url('admin/usuarios/editar/' . $usuario->id) ?>">
                                        Editar
                                    </a>
                                    <form
                                        method="post"
                                        action="<?php echo base_url('admin/usuarios/excluir/' . $usuario->id) ?>"
                                        onsubmit="return confirm('Tem certeza que deseja excluir esta conta e os dados vinculados?')">
                                        <?php echo csrf_field() ?>
                                        <button type="submit">Excluir</button>
                                    </form>                                    
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5">Nenhum usuário cadastrado.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>