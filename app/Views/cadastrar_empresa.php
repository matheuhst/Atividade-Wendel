<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Empresa - CLTinder</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>

<body class="auth-page">
    <main class="auth-card">
        <header class="auth-header">
            <h1>Cadastrar empresa</h1>
            <p>Preencha os dados da empresa e da conta de acesso (nickname e senha pra acessar sua área no site).</p>
        </header>

        <?php if (!empty($msg)) : ?>
            <div class="alert alert-error" role="alert">
                <?= esc($msg) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nome">Nome da empresa</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= esc($empresa->nome ?? '') ?>"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label for="cnpj">CNPJ</label>
                <input
                    type="text"
                    id="cnpj"
                    name="cnpj"
                    value="<?= esc($empresa->cnpj ?? '') ?>"
                    maxlength="18"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= esc($empresa->email ?? '') ?>"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label for="cidade">Cidade</label>
                <input
                    type="text"
                    id="cidade"
                    name="cidade"
                    value="<?= esc($empresa->cidade ?? '') ?>"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="usuario">Nome de usuário</label>
                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    value="<?= esc($usuario ?? '') ?>"
                    minlength="3"
                    maxlength="50"
                    required
                >
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Cadastrar empresa
            </button>
        </form>

        <footer class="auth-footer">
            <p>Já possui uma conta? <a href="<?= base_url('login') ?>">Entrar</a></p>
            <p><a href="<?= base_url('/') ?>">Voltar para a página inicial</a></p>
        </footer>
    </main>
</body>
</html>