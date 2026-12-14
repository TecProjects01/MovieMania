<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - MovieMania</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">Admin | MovieMania</span>
            <nav class="app-nav">
                <a href="<?= base_url('admin') ?>" class="btn btn-outline">Início</a>
                <a href="<?= base_url('admin/filmes') ?>" class="btn btn-outline">Filmes</a>
                <a href="<?= base_url('admin/categorias') ?>" class="btn btn-outline">Categorias</a>
                <a href="<?= base_url('admin/locacoes') ?>" class="btn btn-outline">Locações</a>
                <span class="user-greeting">Olá, <strong><?= service('session')->get('nome') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline">Sair</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <span class="status-badge">Administrador Autenticado</span>
            <h1>Painel de Gerenciamento</h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Filmes Cadastrados</span>
                    <h2 class="stat-value-primary"><?= $total_filmes ?? 0 ?></h2>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Categorias</span>
                    <h2 class="stat-value-primary"><?= $total_categorias ?? 0 ?></h2>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Locações Ativas</span>
                    <h2 class="stat-value-success"><?= $locacoes_ativas ?? 0 ?></h2>
                </div>
            </div>
        </section>
    </main>
</body>
</html>