<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Candidatura - CLTinder</title>
    <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
</head>
<body>

    <h1>Cadastro de Candidatura</h1>
    <p><?php echo $msg ?></p>
    <form method="POST">
        <label>Candidato:</label>
        <br>
        <select name="id_candidato" required>
            <option value="">Selecione um candidato</option>

            <?php foreach($candidatos as $candidato) : ?>
                <option value="<?php echo $candidato->id ?>"
                    <?php if(($candidatura->id_candidato ?? '') == $candidato->id) echo 'selected' ?>>
                    <?php echo $candidato->nome ?>
                </option>
            <?php endforeach ?>
        </select>
        <br><br>
        <label>Vaga:</label>
        <br>
        <select name="id_vaga" required>
            <option value="">Selecione uma vaga</option>

            <?php foreach($vagas as $vaga) : ?>
                <option value="<?php echo $vaga->id ?>"
                    <?php if(($candidatura->id_vaga ?? '') == $vaga->id) echo 'selected' ?>>
                    <?php echo $vaga->titulo ?>
                </option>
            <?php endforeach ?>
        </select>
        <br><br>
        <label>Data:</label>
        <br>
        <input type="datetime-local" name="data"
            value="<?php echo $candidatura->data ?? '' ?>" required>
        <br><br>
        <label>Status:</label>
        <br>
        <select name="status" required>
            <option value="Pendente"
                <?php if(($candidatura->status ?? '') == 'Pendente') echo 'selected' ?>>
                Pendente
            </option>

            <option value="Aprovada"
                <?php if(($candidatura->status ?? '') == 'Aprovada') echo 'selected' ?>>
                Aprovada
            </option>
            <option value="Rejeitada"
                <?php if(($candidatura->status ?? '') == 'Rejeitada') echo 'selected' ?>>
                Rejeitada
            </option>
        </select>

        <br><br>
        <button type="submit">Salvar</button>
    </form>
    <br>
    <a href="<?php echo base_url('admin/candidaturas') ?>">Voltar</a>
</body>
</html>