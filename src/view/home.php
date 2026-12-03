<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/modules/home.css">
    <title>Noesis</title>
</head>

<body>
    <?= renderHeader($navItems) ?>

    <main class="home-page">
        <section class="home-section" aria-labelledby="home-posts-title">
            <header class="home-section__header">
                <h1 id="home-posts-title">Posts recentes</h1>
                <a class="home-section__link" href="/posts">Ver todos os posts</a>
            </header>

            <div class="feed">
                <?php if (!$posts): ?>
                    <p class="feed-empty">Nenhum post publicado ainda.</p>
                <?php endif; ?>

                <?php foreach ($posts as $postView): ?>
                    <?= renderPost($postView) ?>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="home-section" aria-labelledby="home-materials-title">
            <header class="home-section__header">
                <h2 id="home-materials-title">Materiais recentes</h2>
                <a class="home-section__link" href="/materials">Ver todos os materiais</a>
            </header>

            <div class="feed">
                <?php if (!$materials): ?>
                    <p class="feed-empty">Nenhum material publicado ainda.</p>
                <?php endif; ?>

                <?php foreach ($materials as $materialView): ?>
                    <?= renderMaterial($materialView) ?>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="home-pagination">
            <?php if ($totalPages > 1): ?>
                <section class="home-pagination__group" aria-labelledby="home-posts-pagination-title">
                    <h2 class="home-pagination__title" id="home-posts-pagination-title">Posts</h2>
                    <nav class="pagination" aria-label="Paginação dos posts">
                        <?php if ($page > 0): ?>
                            <a href="/?page=<?= $page - 1 ?>&materials_page=<?= $materialsPage ?>">Anterior</a>
                        <?php endif; ?>

                        <?php for ($i = 0; $i < $totalPages; $i++): ?>
                            <a href="/?page=<?= $i ?>&materials_page=<?= $materialsPage ?>"
                                class="<?= $i === $page ? 'active' : '' ?>"
                                <?= $i === $page ? 'aria-current="page"' : '' ?>>
                                <?= $i + 1 ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages - 1): ?>
                            <a href="/?page=<?= $page + 1 ?>&materials_page=<?= $materialsPage ?>">Próxima</a>
                        <?php endif; ?>
                    </nav>
                </section>
            <?php endif; ?>

            <?php if ($materialsTotalPages > 1): ?>
                <section class="home-pagination__group" aria-labelledby="home-materials-pagination-title">
                    <h2 class="home-pagination__title" id="home-materials-pagination-title">Materiais</h2>
                    <nav class="pagination" aria-label="Paginação dos materiais">
                        <?php if ($materialsPage > 0): ?>
                            <a href="/?page=<?= $page ?>&materials_page=<?= $materialsPage - 1 ?>">Anterior</a>
                        <?php endif; ?>

                        <?php for ($i = 0; $i < $materialsTotalPages; $i++): ?>
                            <a href="/?page=<?= $page ?>&materials_page=<?= $i ?>"
                                class="<?= $i === $materialsPage ? 'active' : '' ?>"
                                <?= $i === $materialsPage ? 'aria-current="page"' : '' ?>>
                                <?= $i + 1 ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($materialsPage < $materialsTotalPages - 1): ?>
                            <a href="/?page=<?= $page ?>&materials_page=<?= $materialsPage + 1 ?>">Próxima</a>
                        <?php endif; ?>
                    </nav>
                </section>
            <?php endif; ?>
        </div>
    </main>
    <?= renderFooter() ?>
    <?= renderVLibras() ?>

</body>

</html>