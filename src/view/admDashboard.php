<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$section = is_string($section ?? null) ? $section : 'overview';
$userName = $user['name'] ?? $user['username'] ?? 'Administrador';
$currentSectionLabel = 'Dashboard';
$labels = [
    'overview' => 'Visão geral',
    'posts' => 'Posts',
    'materials' => 'Materiais',
    'users' => 'Usuários',
    'reports' => 'Denúncias',
];
$currentSectionLabel = $labels[$section] ?? $currentSectionLabel;
$renderActionForm = static function (string $operation, int $id, string $label, string $class = '') use ($escape): void {
    echo '<form class="admin-dashboard__action-form" action="/admin/action" method="post">';
    echo '<input type="hidden" name="csrf" value="' . $escape(CsrfService::token()) . '">';
    echo '<input type="hidden" name="operation" value="' . $escape($operation) . '">';
    echo '<input type="hidden" name="id" value="' . $id . '">';
    echo '<button class="admin-dashboard__action ' . $escape($class) . '" type="submit">'
        . $escape($label) . '</button>';
    echo '</form>';
};
$renderReport = static function (array $report, string $type) use ($escape, $renderActionForm): void {
    $reportId = (int) $report['report_id'];
    $contentId = (int) $report['content_id'];
    $contentPath = $type === 'post' ? '/post/' : '/material/';
    $dismissOperation = $type === 'post' ? 'dismiss_post_report' : 'dismiss_material_report';
    $removeOperation = $type === 'post' ? 'remove_reported_post' : 'remove_reported_material';

    echo '<li class="dashboard-list__item admin-dashboard__item">';
    echo '<div class="dashboard-list__content">';
    echo '<div class="admin-dashboard__item-heading">';
    echo '<h3 class="dashboard-list__title"><a href="' . $escape($contentPath . $contentId) . '">' . $escape($report['content_title']) . '</a></h3>';
    echo '<time class="dashboard-list__date">' . $escape($report['created_at']) . '</time>';
    echo '</div>';
    echo '<p class="dashboard-list__excerpt admin-dashboard__reason">' . nl2br($escape($report['reason'])) . '</p>';
    echo '<p class="dashboard-list__date">Denunciado por @' . $escape($report['reporter_username'])
        . ' · Autor: @' . $escape($report['author_username']) . '</p>';
    echo '<div class="admin-dashboard__actions">';
    $renderActionForm($dismissOperation, $reportId, 'Descartar denúncia');
    $renderActionForm($removeOperation, $contentId, 'Remover conteúdo', 'admin-dashboard__action--danger');
    echo '</div></div></li>';
};
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>Administração — <?= $escape($currentSectionLabel) ?></title>
</head>

<body>
    <?= renderHeader($navItems) ?>

    <main class="dashboard-page admin-dashboard">
        <header class="admin-dashboard__intro">
            <h1 class="dashboard-page__title"><?= $escape($currentSectionLabel) ?></h1>
            <p class="dashboard-page__subtitle">Olá, <?= $escape($userName) ?>. Gerencie o conteúdo e a comunidade Noesis.</p>
        </header>

        <nav class="admin-dashboard__tabs" aria-label="Seções administrativas">
            <?php foreach ($labels as $key => $label): ?>
                <a href="<?= $key === 'overview' ? '/admin' : '/admin/' . $key ?>"
                    <?= $section === $key ? 'aria-current="page"' : '' ?>>
                    <?= $escape($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (!empty($notice)): ?>
            <p class="admin-dashboard__notice" role="status"><?= $escape($notice) ?></p>
        <?php endif; ?>

        <?php if ($section === 'overview'): ?>
            <section class="admin-dashboard__overview" aria-label="Áreas administrativas">
                <?php foreach (['posts', 'materials', 'users', 'reports'] as $key): ?>
                    <a class="dashboard-list__item admin-dashboard__card" href="/admin/<?= $key ?>">
                        <span class="dashboard-list__title"><?= $escape($labels[$key]) ?></span>
                        <span class="dashboard-list__date">Gerenciar <span aria-hidden="true">→</span></span>
                    </a>
                <?php endforeach; ?>
            </section>
            <section class="dashboard-section" aria-labelledby="admin-ai-title">
                <div class="dashboard-section__header">
                    <h2 class="dashboard-section__title" id="admin-ai-title">Assistente de IA</h2>
                    <span><?= $aiEnabled ? 'Ativa' : 'Desabilitada' ?></span>
                </div>
                <form action="/admin/ai" method="post">
                    <input type="hidden" name="csrf" value="<?= $escape(CsrfService::token()) ?>">
                    <input type="hidden" name="enabled" value="<?= $aiEnabled ? '0' : '1' ?>">
                    <button class="admin-dashboard__action" type="submit">
                        <?= $aiEnabled ? 'Desabilitar IA' : 'Habilitar IA' ?>
                    </button>
                </form>
            </section>
        <?php elseif ($section === 'reports'): ?>
            <section class="dashboard-section" aria-labelledby="admin-post-reports">
                <div class="dashboard-section__header">
                    <h2 class="dashboard-section__title" id="admin-post-reports">Denúncias de posts</h2>
                    <span><?= $postReportTotal ?> denúncias</span>
                </div>
                <?php if ($postReports === []): ?>
                    <p class="dashboard-section__empty">Nenhuma denúncia de post.</p>
                <?php else: ?>
                    <ul class="dashboard-list">
                        <?php foreach ($postReports as $report): ?>
                            <?php $renderReport($report, 'post'); ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="dashboard-section" aria-labelledby="admin-material-reports">
                <div class="dashboard-section__header">
                    <h2 class="dashboard-section__title" id="admin-material-reports">Denúncias de materiais</h2>
                    <span><?= $materialReportTotal ?> denúncias</span>
                </div>
                <?php if ($materialReports === []): ?>
                    <p class="dashboard-section__empty">Nenhuma denúncia de material.</p>
                <?php else: ?>
                    <ul class="dashboard-list">
                        <?php foreach ($materialReports as $report): ?>
                            <?php $renderReport($report, 'material'); ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
            <?php if ($totalPages > 1): ?>
                <nav class="pagination admin-dashboard__pagination" aria-label="Paginação">
                    <?php if ($page > 1): ?>
                        <a href="/admin/reports?page=<?= $page - 1 ?>">Anterior</a>
                    <?php endif; ?>
                    <span>Página <?= $page ?> de <?= $totalPages ?></span>
                    <?php if ($page < $totalPages): ?>
                        <a href="/admin/reports?page=<?= $page + 1 ?>">Próxima</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php elseif ($adminItems === []): ?>
            <p class="dashboard-section__empty">Nenhum registro encontrado.</p>
        <?php else: ?>
            <p class="dashboard-list__date admin-dashboard__count"><?= $totalItems ?> registros</p>
            <ul class="dashboard-list">
                <?php foreach ($adminItems as $item): ?>
                    <?php
                    $id = (int) $item['id'];
                    $deleted = !empty($item['deleted_at']);
                    $statusLabel = $deleted
                        ? 'Removido'
                        : ($section === 'posts'
                            ? ($item['status'] === 'archived' ? 'Arquivado' : 'Publicado')
                            : 'Disponível');
                    ?>
                    <li class="dashboard-list__item admin-dashboard__item">
                        <?php if ($section === 'posts' || $section === 'materials'): ?>
                            <?php $contentPath = $section === 'posts' ? '/post/' : '/material/'; ?>
                            <div class="dashboard-list__content">
                            <div class="admin-dashboard__item-heading">
                                <?php if (!$deleted): ?>
                                    <h2 class="dashboard-list__title"><a href="<?= $escape($contentPath . $id) ?>"><?= $escape($item['title']) ?></a></h2>
                                <?php else: ?>
                                    <h2 class="dashboard-list__title"><?= $escape($item['title']) ?></h2>
                                <?php endif; ?>
                                <span class="admin-dashboard__badge"><?= $escape($statusLabel) ?></span>
                            </div>
                            <p class="dashboard-list__date admin-dashboard__meta">
                                <?= $section === 'posts' ? $escape($item['status']) : $escape($item['type']) ?>
                                · @<?= $escape($item['author_username']) ?>
                                · <?= $escape($item['created_at']) ?>
                            </p>
                            <div class="admin-dashboard__actions">
                                <?php if ($deleted): ?>
                                    <?php $renderActionForm($section === 'posts' ? 'restore_post' : 'restore_material', $id, 'Restaurar'); ?>
                                <?php else: ?>
                                    <?php $renderActionForm($section === 'posts' ? 'remove_post' : 'remove_material', $id, 'Remover', 'admin-dashboard__action--danger'); ?>
                                <?php endif; ?>
                            </div>
                            </div>
                        <?php else: ?>
                            <div class="dashboard-list__content">
                            <div class="admin-dashboard__item-heading">
                                <h2 class="dashboard-list__title"><a href="/user/<?= rawurlencode($item['username']) ?>"><?= $escape($item['name']) ?></a></h2>
                                <span class="admin-dashboard__badge">
                                    <?= $item['active'] ? 'Ativo' : 'Desativado' ?>
                                </span>
                            </div>
                            <p class="dashboard-list__date admin-dashboard__meta">
                                @<?= $escape($item['username']) ?> · <?= $escape($item['role']) ?>
                                · <?= $escape($item['created_at']) ?>
                            </p>
                            <?php if ($item['role'] === 'user'): ?>
                                <div class="admin-dashboard__actions">
                                    <?php if ($item['active']): ?>
                                        <?php $renderActionForm('deactivate_user', $id, 'Desativar usuário', 'admin-dashboard__action--danger'); ?>
                                    <?php else: ?>
                                        <?php $renderActionForm('activate_user', $id, 'Reativar usuário'); ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination admin-dashboard__pagination" aria-label="Paginação">
                    <?php if ($page > 1): ?>
                        <a href="/admin/<?= $escape($section) ?>?page=<?= $page - 1 ?>">Anterior</a>
                    <?php endif; ?>
                    <span>Página <?= $page ?> de <?= $totalPages ?></span>
                    <?php if ($page < $totalPages): ?>
                        <a href="/admin/<?= $escape($section) ?>?page=<?= $page + 1 ?>">Próxima</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </main>
    <?= renderFooter() ?>
</body>

</html>
