<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Locação - Admin</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">Admin | MovieMania</span>
            <nav class="app-nav">
                <a href="<?= base_url('admin/locacoes') ?>" class="btn btn-outline">Voltar</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <h1>Nova Locação</h1>

            <?php if (session()->getFlashdata('erro')): ?>
                <div class="alert alert-error"><?= session()->getFlashdata('erro') ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="filme_id">Filme Disponível</label>
                    <select id="filme_id" name="filme_id" class="form-control-field" required>
                        <option value="">Selecione um filme</option>
                        <?php foreach ($filmes as $filme): ?>
                            <option value="<?= $filme->id ?>">
                                <?= esc($filme->titulo) ?> — R$ <?= number_format($filme->valor_diaria, 2, ',', '.') ?>/dia (Estoque: <?= $filme->estoque ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cliente_nome">Nome do Cliente</label>
                    <input type="text" id="cliente_nome" name="cliente_nome" required>
                </div>

                <div class="form-group">
                    <label for="cliente_telefone">Telefone / WhatsApp</label>
                    <input type="text" id="cliente_telefone" name="cliente_telefone" placeholder="(11) 99999-9999">
                </div>

                <div class="form-group">
                    <label for="data_prevista_devolucao">Data Prevista para Devolução</label>
                    <input type="date" id="data_prevista_devolucao" name="data_prevista_devolucao" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
                </div>

                <button type="submit" class="btn btn-outline">Registrar Locação</button>
            </form>
        </section>
    </main>
</body>
</html>