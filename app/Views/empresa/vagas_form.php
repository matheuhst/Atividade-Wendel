<?php
// Identifica se o formulário está editando uma vaga existente.
$editando = isset($vaga->id);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editando ? 'Editar vaga' : 'Cadastrar vaga' ?> - CLTinder</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <h1><?= $editando ? 'Editar vaga' : 'Cadastrar vaga' ?></h1>

    <!-- Exibe mensagens de validação ou erro enviadas pelo Controller. -->
    <?php if (!empty($msg)) : ?>
        <p role="alert"><?= esc($msg) ?></p>
    <?php endif; ?>

    <!-- Sem action, o formulário envia os dados para o endereço atual. -->
    <form method="post">
        <?= csrf_field() ?>

        <label for="titulo">Título</label><br>
        <input
            type="text"
            id="titulo"
            name="titulo"
            value="<?= esc($vaga->titulo ?? '') ?>"
            required
        >
        <br><br>

        <label for="descricao">Descrição</label><br>
        <textarea
            id="descricao"
            name="descricao"
            required
        ><?= esc($vaga->descricao ?? '') ?></textarea>
        <br><br>

        <label for="salario">Salário</label><br>
        <input
            type="number"
            id="salario"
            name="salario"
            step="0.01"
            value="<?= esc($vaga->salario ?? '') ?>"
        >
        <br><br>

        <button type="submit">
            <?= $editando ? 'Salvar alterações' : 'Cadastrar vaga' ?>
        </button>
    </form>

    <p><a href="<?= base_url('empresa/vagas') ?>">Voltar para minhas vagas</a></p>
</body>
</html>