<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($filme->titulo) ?> - MovieMania</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">MovieMania</span>
            <nav class="app-nav">
                <a href="<?= base_url('/') ?>" class="btn btn-outline">Voltar ao Catálogo</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert alert-success mb-16"><?= session()->getFlashdata('msg') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('erro')): ?>
            <div class="alert alert-error mb-16"><?= session()->getFlashdata('erro') ?></div>
        <?php endif; ?>

        <section class="dashboard-card movie-details-card">
            <div class="movie-details-poster-col">
                <?php if (!empty($filme->capa_url)): ?>
                    <img src="<?= esc($filme->capa_url) ?>" alt="<?= esc($filme->titulo) ?>" class="movie-details-poster-img">
                <?php else: ?>
                    <div class="movie-details-poster-placeholder">
                        Sem Capa
                    </div>
                <?php endif; ?>
            </div>

            <div class="movie-details-info-col">
                <span class="status-badge"><?= esc($filme->categoria_nome) ?></span>
                <h1 class="movie-details-title"><?= esc($filme->titulo) ?> (<?= esc($filme->ano_lancamento) ?>)</h1>
                <p class="movie-details-director"><strong>Diretor:</strong> <?= esc($filme->diretor ?: 'Não informado') ?></p>

                <h3 class="movie-details-sinopse-label">Sinopse</h3>
                <p class="movie-details-sinopse-text"><?= nl2br(esc($filme->sinopse ?: 'Nenhuma sinopse cadastrada para este título.')) ?></p>

                <ul class="info-list mb-24">
                    <li><strong>Valor da Diária:</strong> R$ <?= number_format($filme->valor_diaria, 2, ',', '.') ?></li>
                    <li>
                        <strong>Disponibilidade:</strong>
                        <?php if ($filme->estoque > 0): ?>
                            <span class="stock-available">Disponível (<?= $filme->estoque ?> unidade(s) na loja)</span>
                        <?php else: ?>
                            <span class="stock-unavailable">Todas as cópias alugadas no momento</span>
                        <?php endif; ?>
                    </li>
                </ul>

                <?php if ($filme->estoque > 0): ?>
                    <div class="rent-section">
                        <h2 class="rent-section-title">Solicitar Locação</h2>
                        <form method="POST" action="<?= base_url('filme/alugar/' . $filme->id) ?>">
                            <div class="form-group">
                                <label for="cliente_nome">Seu Nome Completo</label>
                                <input type="text" id="cliente_nome" name="cliente_nome" placeholder="Digite seu nome" required>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label for="cliente_telefone">Telefone / WhatsApp</label>
                                    <input type="text" id="cliente_telefone" name="cliente_telefone" placeholder="(11) 99999-9999" required>
                                </div>

                                <div class="form-group">
                                    <label for="data_prevista_devolucao">Data Prevista para Devolução</label>
                                    <input type="date" id="data_prevista_devolucao" name="data_prevista_devolucao" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
                                </div>
                            </div>

                            <p id="resumo_valor" class="rent-summary">
                                Estimativa: 2 diária(s) — Total: R$ <?= number_format($filme->valor_diaria * 2, 2, ',', '.') ?>
                            </p>

                            <button type="submit" class="btn btn-outline">Confirmar Pedido de Locação</button>
                        </form>
                    </div>

                    <script>
                        const inputData = document.getElementById('data_prevista_devolucao');
                        const resumo = document.getElementById('resumo_valor');
                        const valorDiaria = <?= (float) $filme->valor_diaria ?>;

                        inputData.addEventListener('change', () => {
                            const hoje = new Date('<?= date('Y-m-d') ?>T00:00:00');
                            const devolucao = new Date(inputData.value + 'T00:00:00');
                            const diffDias = Math.max(1, Math.round((devolucao - hoje) / (1000 * 60 * 60 * 24)));
                            const total = (diffDias * valorDiaria).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            resumo.textContent = `Estimativa: ${diffDias} diária(s) — Total: R$ ${total}`;
                        });
                    </script>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>