<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel da Empresa - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">CLTinder</span>
            <nav class="app-nav" aria-label="Navegação da conta">
                <span class="user-greeting">
                    Olá, <?php echo esc(service('session')->get('nome')) ?>!
                </span>
                <a class="btn btn-outline" href="<?php echo base_url('logout') ?>">Sair</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <h1>Painel da Empresa</h1>

        <div class="painel-layout">
            <section class="dashboard-card painel-conteudo">
                <span class="status-badge">Área da empresa</span>
                <h2>Gerenciamento</h2>
                <p>Gerencie suas vagas e candidaturas por aqui.</p>

                <div class="painel-acoes">
                    <a class="btn" href="<?php echo base_url('empresa/vagas') ?>">
                        Gerenciar vagas
                    </a>
                    <a class="btn btn-secundario" href="<?php echo base_url('empresa/candidaturas') ?>">
                        Gerenciar candidaturas
                    </a>
                </div>
            </section>

            <aside class="painel-imagens" aria-label="Imagens do painel da empresa">
                <figure>
                    <img src="<?php echo base_url('imagens/imagemEmpresa01.jpg') ?>" alt="" loading="lazy">
                </figure>
                <figure>
                    <img src="<?php echo base_url('imagens/imagemEmpresa02.jpg') ?>" alt="" loading="lazy">
                </figure>
                <figure>
                    <img src="<?php echo base_url('imagens/imagemEmpresa03.jpg') ?>" alt="" loading="lazy">
                </figure>
            </aside>
        </div>
    </main>

</body>
</html>