<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Locações - Admin</title>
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
            <div class="mb-16">
                <h1>Locações Solicitadas</h1>
            </div>

            <?php if (session()->getFlashdata('msg')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('msg') ?></div>
            <?php endif; ?>

            <?php if (empty($locacoes)): ?>
                <div class="alert alert-info">Nenhuma locação registrada até o momento.</div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Filme</th>
                            <th>Cliente</th>
                            <th>Data Pedido</th>
                            <th>Prev. Devolução</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-right">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($locacoes as $loc): ?>
                            <tr>
                                <td><strong><?= esc($loc->filme_titulo) ?></strong></td>
                                <td>
                                    <?= esc($loc->cliente_nome) ?>
                                    <div class="sub-text"><?= esc($loc->cliente_telefone) ?></div>
                                </td>
                                <td><?= date('d/m/Y', strtotime($loc->data_locacao)) ?></td>
                                <td><?= date('d/m/Y', strtotime($loc->data_prevista_devolucao)) ?></td>
                                <td>R$ <?= number_format($loc->valor_total, 2, ',', '.') ?></td>
                                <td>
                                    <?php if ($loc->status === 'devolvida'): ?>
                                        <span class="status-devolvida">Devolvida</span>
                                    <?php else: ?>
                                        <span class="status-ativa">Ativa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right">
                                    <?php if ($loc->status !== 'devolvida'): ?>
                                        <a href="<?= base_url('admin/locacoes/devolver/' . $loc->id) ?>" class="btn btn-outline btn-table" onclick="return confirm('Confirmar devolução deste filme e repor o estoque?')">Confirmar Devolução</a>
                                    <?php else: ?>
                                        <span class="sub-text">
                                            Devolvido em <?= date('d/m/Y', strtotime($loc->data_devolucao_real)) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>