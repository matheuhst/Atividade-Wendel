<?php
$modoEdicao = $modoEdicao ?? false;
$usuarioId = $usuarioId ?? null;
$perfilVinculado = $perfilVinculado ?? false;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $modoEdicao ? 'Editar usuário' : 'Novo usuário' ?> - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">CLTinder</span>
            <nav class="app-nav">
                <a class="btn btn-outline" href="<?php echo base_url('admin/usuarios') ?>">
                    Voltar aos usuários
                </a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <h1><?php echo $modoEdicao ? 'Editar usuário' : 'Novo usuário' ?></h1>

            <?php if ($msg !== '') { ?>
                <p><?php echo esc($msg) ?></p>
            <?php } ?>

            <form
                method="post"
                action="<?php echo $modoEdicao
                    ? base_url('admin/usuarios/editar/' . $usuarioId)
                    : base_url('admin/usuarios/inserir') ?>"
            >
                <?php echo csrf_field() ?>

                <label for="nome">Nome</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    minlength="3"
                    value="<?php echo esc($formulario->nome ?? '') ?>"
                    required
                >

                <label for="usuario">Nome de usuário</label>
                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    minlength="3"
                    value="<?php echo esc($formulario->usuario ?? '') ?>"
                    required
                >

                <label for="senha">
                    <?php echo $modoEdicao ? 'Nova senha (deixe vazia para manter a atual)' : 'Senha' ?>
                </label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    minlength="8"
                    <?php echo $modoEdicao ? '' : 'required' ?>
                >

                <?php if ($modoEdicao) { ?>
                    <p>
                        Tipo:
                        <strong><?php echo esc($formulario->tipo) ?></strong>
                        (não pode ser alterado)
                    </p>
                <?php } else { ?>
                    <label for="tipo">Tipo de usuário</label>
                    <select id="tipo" name="tipo" required>
                        <option value="">Selecione</option>
                        <option value="admin" <?php echo (($formulario->tipo ?? '') === 'admin') ? 'selected' : '' ?>>
                            Admin
                        </option>
                        <option value="empresa" <?php echo (($formulario->tipo ?? '') === 'empresa') ? 'selected' : '' ?>>
                            Empresa
                        </option>
                        <option value="candidato" <?php echo (($formulario->tipo ?? '') === 'candidato') ? 'selected' : '' ?>>
                            Candidato
                        </option>
                    </select>
                <?php } ?>

                <?php if (!$modoEdicao || (($formulario->tipo ?? '') === 'candidato' && $perfilVinculado)) { ?>
                    <fieldset>
                        <legend>Dados do candidato</legend>

                        <label for="email_candidato">E-mail do candidato</label>
                        <input
                            type="email"
                            id="email_candidato"
                            name="email_candidato"
                            value="<?php echo esc($formulario->email_candidato ?? '') ?>"
                        >

                        <label for="telefone">Telefone</label>
                        <input
                            type="text"
                            id="telefone"
                            name="telefone"
                            value="<?php echo esc($formulario->telefone ?? '') ?>"
                        >
                    </fieldset>
                <?php } ?>

                <?php if (!$modoEdicao || (($formulario->tipo ?? '') === 'empresa' && $perfilVinculado)) { ?>
                    <fieldset>
                        <legend>Dados da empresa</legend>

                        <label for="cnpj">CNPJ</label>
                        <input
                            type="text"
                            id="cnpj"
                            name="cnpj"
                            value="<?php echo esc($formulario->cnpj ?? '') ?>"
                        >

                        <label for="email_empresa">E-mail da empresa</label>
                        <input
                            type="email"
                            id="email_empresa"
                            name="email_empresa"
                            value="<?php echo esc($formulario->email_empresa ?? '') ?>"
                        >

                        <label for="cidade">Cidade</label>
                        <input
                            type="text"
                            id="cidade"
                            name="cidade"
                            value="<?php echo esc($formulario->cidade ?? '') ?>"
                        >
                    </fieldset>
                <?php } ?>

                <?php if ($modoEdicao && in_array($formulario->tipo ?? '', ['empresa', 'candidato'], true) && !$perfilVinculado) { ?>
                    <p>Esta conta não tem perfil vinculado; somente os dados da conta serão editados.</p>
                <?php } ?>

                <button type="submit">
                    <?php echo $modoEdicao ? 'Salvar alterações' : 'Cadastrar usuário' ?>
                </button>
            </form>
        </section>
    </main>
</body>
</html>