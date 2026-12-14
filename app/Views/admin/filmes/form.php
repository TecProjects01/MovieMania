<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Filme - Admin</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">Admin | MovieMania</span>
            <nav class="app-nav">
                <a href="<?= base_url('admin/filmes') ?>" class="btn btn-outline">Voltar</a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <h1><?= isset($filme) ? 'Editar Filme' : 'Novo Filme' ?></h1>
            <p class="mb-16">Preencha os dados do filme abaixo.</p>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo" value="<?= esc($filme->titulo ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoria</label>
                    <select id="categoria_id" name="categoria_id" class="form-control-field" required>
                        <option value="">Selecione uma categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat->id ?>" <?= (isset($filme) && $filme->categoria_id == $cat->id) ? 'selected' : '' ?>>
                                <?= esc($cat->nome) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="diretor">Diretor</label>
                        <input type="text" id="diretor" name="diretor" value="<?= esc($filme->diretor ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="ano_lancamento">Ano de Lançamento</label>
                        <input type="number" id="ano_lancamento" name="ano_lancamento" min="1900" max="2030" value="<?= esc($filme->ano_lancamento ?? date('Y')) ?>" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="valor_diaria">Valor da Diária (R$)</label>
                        <input type="number" step="0.01" id="valor_diaria" name="valor_diaria" value="<?= esc($filme->valor_diaria ?? '5.00') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="estoque">Quantidade em Estoque</label>
                        <input type="number" id="estoque" name="estoque" min="0" value="<?= esc($filme->estoque ?? '1') ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="capa_arquivo">Capa do Filme (Upload de imagem)</label>
                    <input type="file" id="capa_arquivo" name="capa_arquivo" accept="image/*">
                </div>

                <div class="form-group">
                    <label for="capa_url">Ou cole a URL da imagem da capa</label>
                    <input type="url" id="capa_url" name="capa_url" placeholder="https://..." value="<?= esc($filme->capa_url ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="sinopse">Sinopse</label>
                    <textarea id="sinopse" name="sinopse" rows="4" class="form-control-field"><?= esc($filme->sinopse ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-outline">Salvar Filme</button>
            </form>
        </section>
    </main>
</body>
</html>