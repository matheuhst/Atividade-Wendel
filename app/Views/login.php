<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>

<body class="auth-page pagina-login">
    <a class="link-inicio" href="<?= base_url('/') ?>">
        Voltar para a página inicial
    </a>
    <main class="auth-card">
        <header class="auth-header">
            <h1>Entrar</h1>
            <p>Informe suas credenciais para acessar o sistema.</p>
        </header>

        <?php if($msg) : ?>
        <div class="alert alert-error" role="alert">
            <?php echo $msg ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="usuario">Usuário</label>
                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    required
                >
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
        </form>

        <footer class="auth-footer">
            <p>É uma empresa? <a href="<?php echo base_url('cadastrar/empresa') ?>">Cadastre sua empresa</a></p>
            <p>Não possui conta? <a href="<?php echo base_url('cadastrar') ?>">Cadastre-se</a></p>
        </footer>
    </main>
</body>

</html>