<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel do Candidato - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">CLTinder</span>
            <nav class="app-nav" aria-label="Navegação da conta">
                <a class="btn btn-outline" href="<?php echo base_url('logout') ?>">Sair</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <h1>Painel do Candidato</h1>

        <?php if ($candidato) { ?>
            <div class="painel-layout">
                <section class="dashboard-card painel-conteudo">
                    <span class="status-badge">Área do candidato</span>
                    <h2>Meu perfil</h2>

                    <dl class="painel-dados">
                        <dt>Nome</dt>
                        <dd><?php echo esc($candidato->nome) ?></dd>

                        <dt>E-mail</dt>
                        <dd><?php echo esc($candidato->email) ?></dd>

                        <dt>Telefone</dt>
                        <dd><?php echo esc($candidato->telefone) ?></dd>
                    </dl>

                    <h2>Menu</h2>
                    <div class="painel-acoes">
                        <a class="btn" href="<?php echo base_url('/') ?>">
                            Vagas disponíveis
                        </a>
                        <a class="btn btn-secundario" href="<?php echo base_url('candidato/candidaturas') ?>">
                            Minhas candidaturas
                        </a>
                    </div>
                </section>

                <aside class="painel-imagens" aria-label="Imagens do painel do candidato">
                    <figure>
                        <img src="<?php echo base_url('imagens/imagemCandidato01.jpg') ?>" alt="" loading="lazy">
                    </figure>
                    <figure>
                        <img src="<?php echo base_url('imagens/imagemCandidato02.jpg') ?>" alt="" loading="lazy">
                    </figure>
                    <figure>
                        <img src="<?php echo base_url('imagens/imagemCandidato03.jpg') ?>" alt="" loading="lazy">
                    </figure>
                </aside>
            </div>
        <?php } else { ?>
            <section class="dashboard-card">
                <p>Nenhum candidato vinculado a este usuário.</p>
            </section>
        <?php } ?>
    </main>

</body>
</html>