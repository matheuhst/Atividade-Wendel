<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas vagas - CLTinder</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <h1>Minhas vagas</h1>
    <p>
    <a href="<?= base_url('empresa/vagas/inserir') ?>">Cadastrar nova vaga</a>
    </p>

    <!-- Exibe uma mensagem temporária enviada pelo Controller. -->
    <?php $msg = service('session')->getFlashdata('msg'); ?>
    <?php if ($msg) : ?>
        <p><?= esc($msg) ?></p>
    <?php endif; ?>

    <p><a href="<?= base_url('empresa') ?>">Voltar ao painel</a></p>
    <!-- Mostra uma mensagem se a empresa ainda não publicou vagas. -->
    <?php if (empty($vagas)) : ?>
        <p>Osh, nem publicou nenhuma ainda louco</p>
    <?php else : ?>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Salário</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- O Controller envia a lista usando a chave "vagas". -->
                <?php foreach ($vagas as $vaga) : ?>
                    <tr>
                        <!-- esc() protege o conteúdo exibido na página. -->
                        <td><?= esc($vaga->id) ?></td>
                        <td><?= esc($vaga->titulo) ?></td>
                        <td><?= esc($vaga->descricao) ?></td>
                        <td>
                            <?php if ($vaga->salario !== null) : ?>
                                R$ <?= esc(number_format((float) $vaga->salario, 2, ',', '.')) ?>
                            <?php else : ?>
                                Tem que ver isso aí KKKKKKKK
                            <?php endif; ?>
                        </td>
                        <td><?= esc($vaga->status) ?></td>
                        <td>
                            <a href="<?= base_url('empresa/vagas/editar/' . $vaga->id) ?>">Editar</a>
                            <form
                                action="<?= base_url('empresa/vagas/excluir/' . $vaga->id) ?>"
                                method="post"
                            > 
                            <?= csrf_field() ?>
                            <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>