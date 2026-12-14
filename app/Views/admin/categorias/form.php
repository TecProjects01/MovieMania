<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Categoria - Admin</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">Admin | MovieMania</span>
            <nav class="app-nav">
                <a href="<?= base_url('admin/categorias') ?>" class="btn btn-outline">Voltar</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <h1><?= isset($categoria) ? 'Editar Categoria' : 'Nova Categoria' ?></h1>

            <form method="POST">
                <div class="form-group">
                    <label for="nome">Nome da Categoria</label>
                    <input type="text" id="nome" name="nome" value="<?= esc($categoria->nome ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <input type="text" id="descricao" name="descricao" value="<?= esc($categoria->descricao ?? '') ?>">
                </div>

                <button type="submit" class="btn btn-outline">Salvar</button>
            </form>
        </section>
    </main>
</body>
</html>