<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">Sistema Exemplo</span>
            <nav class="app-nav">
                <span class="user-greeting">Olá, <strong><?php echo service('session')->get('nome') ?></strong></span>
                <a href="<?php echo base_url('logout') ?>" class="btn btn-outline">Sair</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <span class="status-badge">Autenticado</span>
            <h1>Bem-vindo à página inicial!</h1>
            <p>
                Esta é uma página simples de exemplo exibida após a autenticação do usuário.
            </p>

            <ul class="info-list">
                <li><strong>Nome:</strong> Nome do Usuário</li>
                <li><strong>Usuário:</strong> usuario.exemplo</li>
            </ul>
        </section>
    </main>
</body>
</html>