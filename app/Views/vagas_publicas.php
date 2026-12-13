<?php $tipoUsuario = service('session')->get('tipo'); ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vagas abertas - CLTinder</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <h1>Vagas abertas</h1>
    <?php
    $rotaPainel = match ($tipoUsuario) {
        'admin' => 'admin',
        'empresa' => 'empresa',
        'candidato' => 'candidato',
        default => null,
    };
    ?>

    <?php if (empty($tipoUsuario)) : ?>
        <section class="acoes-acesso">
            <p>Para se candidatar, entre ou crie uma conta de candidato.</p>

        <div class="botoes-acesso">
            <a class="btn" href="<?= base_url('login') ?>">Entrar</a>
            <a class="btn botao-cadastro" href="<?= base_url('cadastrar') ?>">
                Cadastrar
            </a>
        </div>
    </section>
<?php elseif ($rotaPainel !== null) : ?>
    <section class="acoes-acesso">
        <div class="botoes-acesso">
            <a class="btn" href="<?= base_url($rotaPainel) ?>">
                Voltar ao meu painel
            </a>
        </div>
    </section>
<?php endif; ?>

    <?php if (empty($vagas)) : ?>
        <p>Não há vagas abertas no momento.</p>
    <?php else : ?>
        <?php foreach ($vagas as $vaga) : ?>
            <article>
                <h2><?= esc($vaga->titulo) ?></h2>
                <p><?= esc($vaga->descricao) ?></p>

                <p>
                    Salário:
                    <?php if ($vaga->salario !== null) : ?>
                        R$ <?= esc(number_format((float) $vaga->salario, 2, ',', '.')) ?>
                    <?php else : ?>
                        A combinar
                    <?php endif; ?>
                </p>

                <?php if ($tipoUsuario === 'candidato') : ?>
                    <form
                        action="<?= base_url('candidato/candidaturas/solicitar/' . $vaga->id) ?>"
                        method="post"
                    >
                        <?= csrf_field() ?>
                        <button type="submit">Candidatar-se</button>
                    </form>
                <?php endif; ?>
            </article>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>