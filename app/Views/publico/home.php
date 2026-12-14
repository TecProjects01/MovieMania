<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieMania - Catálogo</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">MovieMania</span>
            <nav class="app-nav">
                <a href="<?= base_url('login') ?>" class="btn btn-outline">Área Admin</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <div class="section-header-wrap">
                <div>
                    <h1>Catálogo de Filmes</h1>
                </div>

                <form method="GET" action="<?= base_url('/') ?>" class="filter-form">
                    <select name="categoria" onchange="this.form.submit()" class="filter-select">
                        <option value="">Todas as categorias</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat->id ?>" <?= ($categoria_atual == $cat->id) ? 'selected' : '' ?>>
                                <?= esc($cat->nome) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <?php if (empty($filmes)): ?>
                <div class="alert alert-info">Sem filmes com essa categoria.</div>
            <?php else: ?>
                <div class="movies-grid">
                    <?php foreach ($filmes as $filme): ?>
                        <div class="movie-card">
                            <div>
                                <?php if (!empty($filme->capa_url)): ?>
                                    <img src="<?= esc($filme->capa_url) ?>" alt="<?= esc($filme->titulo) ?>" class="movie-card-poster">
                                <?php else: ?>
                                    <div class="movie-card-placeholder">
                                        Sem Capa
                                    </div>
                                <?php endif; ?>

                                <div class="movie-card-body">
                                    <span class="movie-card-badge">
                                        <?= esc($filme->categoria_nome) ?>
                                    </span>
                                    <h3 class="movie-card-title"><?= esc($filme->titulo) ?></h3>
                                    <p class="movie-card-meta"><?= esc($filme->ano_lancamento) ?> • Dir. <?= esc($filme->diretor ?: 'N/I') ?></p>
                                </div>
                            </div>

                            <div class="movie-card-footer">
                                <div>
                                    <strong class="movie-card-price">R$ <?= number_format($filme->valor_diaria, 2, ',', '.') ?>/dia</strong>
                                    <div class="<?= $filme->estoque > 0 ? 'movie-card-stock-ok' : 'movie-card-stock-out' ?>">
                                        <?= $filme->estoque > 0 ? $filme->estoque . ' disponível(is)' : 'Indisponível' ?>
                                    </div>
                                </div>
                                <a href="<?= base_url('filme/' . $filme->id) ?>" class="btn btn-outline btn-card">Detalhes</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>