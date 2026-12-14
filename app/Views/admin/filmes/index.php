<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Filmes - Admin</title>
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
                <a href="<?= base_url('logout') ?>" class="btn btn-outline">Sair</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <div class="section-header">
                <h1>Filmes Cadastrados</h1>
                <a href="<?= base_url('admin/filmes/criar') ?>" class="btn btn-outline">+ Novo Filme</a>
            </div>

            <?php if (session()->getFlashdata('msg')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('msg') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('erro')): ?>
                <div class="alert alert-error"><?= session()->getFlashdata('erro') ?></div>
            <?php endif; ?>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Categoria</th>
                        <th>Ano</th>
                        <th>Diária</th>
                        <th>Estoque</th>
                        <th class="text-right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filmes as $filme): ?>
                        <tr>
                            <td><strong><?= esc($filme->titulo) ?></strong></td>
                            <td><?= esc($filme->categoria_nome) ?></td>
                            <td><?= esc($filme->ano_lancamento) ?></td>
                            <td>R$ <?= number_format($filme->valor_diaria, 2, ',', '.') ?></td>
                            <td><?= $filme->estoque ?> un.</td>
                            <td class="text-right">
                                <a href="<?= base_url('admin/filmes/editar/' . $filme->id) ?>" class="btn btn-outline btn-table">Editar</a>
                                <a href="<?= base_url('admin/filmes/excluir/' . $filme->id) ?>" class="btn btn-outline btn-table-danger" onclick="return confirm('Deseja excluir este filme?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>