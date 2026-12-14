<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">CLTinder</span>
            <nav class="app-nav">
                <span class="user-greeting">Olá, <strong><?php echo service('session')->get('nome') ?></strong></span>
                <a href="<?php echo base_url('logout') ?>" class="btn btn-outline">Sair</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <span class="status-badge">Autenticado</span>

            <h1>Painel Administrativo</h1>

            <p>Gerenciamento de usuários e candidaturas.</p>

            <hr>

            <h2>Menu</h2>

            <ul>
                <li><a href="<?php echo base_url('admin/empresas') ?>">Empresas</a></li>
                <li><a href="<?php echo base_url('admin/candidatos') ?>">Candidatos</a></li>
                <li><a href="<?php echo base_url('admin/candidaturas') ?>">Candidaturas</a></li>
                <li><a href="<?php echo base_url('admin/usuarios') ?>">Usuários</a></li>            
            </ul>
        </section>
    </main>
</body>
</html>