<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body class="auth-page">
    <main class="auth-card">
        <header class="auth-header">
            <h1>Criar Conta</h1>
            <p>Preencha os campos abaixo para se cadastrar.</p>
        </header>
        <?php if($msg) : ?>
        <div class="alert alert-error" role="alert">
            <?php echo $msg ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    required
                >
            </div>

            <p>
                <label>E-mail</label>
                <input type="email" name="email" required>
            </p>

            <p>
                <label>Telefone</label>
                <input type="text" name="telefone" required>
            </p>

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

            <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
        </form>

        <footer class="auth-footer">
            <p>Já possui uma conta? <a href="<?php echo base_url('login') ?>">Voltar para o login</a></p>
        </footer>
    </main>
</body>
</html>