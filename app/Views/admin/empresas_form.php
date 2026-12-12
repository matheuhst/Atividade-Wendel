<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Empresa - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>
    <h1>Cadastro de Empresa</h1>
    <p><?php echo $msg ?></p>
    <form method="POST">
        <label>Nome da Empresa:</label>
        <br>
        <input type="text" name="nome"
            value="<?php echo $empresa->nome ?? '' ?>" required>
        <br><br>

        <label>CNPJ:</label>
        <br>
        <input type="text" name="cnpj"
            value="<?php echo $empresa->cnpj ?? '' ?>" required>
        <br><br>

        <label>E-mail:</label>
        <br>
        <input type="email" name="email"
            value="<?php echo $empresa->email ?? '' ?>" required>
        <br><br>

        <label>Cidade:</label>
        <br>
        <input type="text" name="cidade"
            value="<?php echo $empresa->cidade ?? '' ?>" required>
        <br><br>

        <?php if (empty($empresa->id)) { ?>

        <h2>Dados de acesso</h2>
        <p>
            <label>Usuário</label>
            <input type="text" name="usuario" required>
        </p>
        <p>
            <label>Senha</label>
            <input type="password" name="senha" required>
        </p>
        <?php } ?>

        <button type="submit">Salvar</button>
    </form>
    <br>
    <a href="<?php echo base_url('admin/empresas') ?>">Voltar</a>
</body>
</html>