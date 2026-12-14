<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="style.css">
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
                    placeholder="Digite seu nome completo"
                    required
                >
            </div>

            <div class="form-group">
                <label for="usuario">Usuário</label>
                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    placeholder="Escolha um nome de usuário"
                    required
                >
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Crie uma senha"
                    required
                >
            </div>

            <button type="submit" class="btn btn-outline btn-block">Cadastrar</button>
        </form>

        <footer class="auth-footer">
            <p>Já possui conta? <a href="<?php echo base_url('login') ?>">Voltar para o login</a></p>
            <a href="<?= base_url('/') ?>" class="btn btn-below">Catálogo</a>
        </footer>
    </main>
</body>
</html>
