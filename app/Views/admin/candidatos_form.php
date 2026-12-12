<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Candidato - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>
    <h1>Cadastro de Candidato</h1>
    <p><?php echo $msg ?></p>
    <form method="POST">

        <label>Nome:</label>
        <br>
        <input type="text" name="nome"
            value="<?php echo $candidato->nome ?? '' ?>" required>
        <br><br>

        <label>E-mail:</label>
        <br>
        <input type="email" name="email"
            value="<?php echo $candidato->email ?? '' ?>" required>
        <br><br>

        <label>Telefone:</label>
        <br>
        <input type="text" name="telefone"
            value="<?php echo $candidato->telefone ?? '' ?>" required>
        <br><br>

        <button type="submit">Salvar</button>
    </form>
    <br>

    <a href="<?php echo base_url('admin/candidatos') ?>">Voltar</a>
</body>
</html>