<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>Noesis - Denúncia</title>
</head>

<body>
    <?= renderHeader($navItems) ?>
    <main>
        <?php if (!empty($notice['message'])): ?>
            <?php $noticeType = ($notice['type'] ?? '') === 'success' ? 'success' : 'error'; ?>
            <p class="report-notice report-notice--<?= $noticeType ?>"
                role="<?= $noticeType === 'error' ? 'alert' : 'status' ?>">
                <?= htmlspecialchars($notice['message'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($type === 'material'): ?>
            <?= reportMaterial($material, $author, $categories, $old ?? []) ?>
        <?php elseif ($type === 'post'): ?>
            <?= reportPost($post, $author, $categories, $old ?? []) ?>
        <?php elseif ($type === 'user'): ?>
            <?= reportUser($user) ?>
        <?php endif; ?>
    </main>
    <?= renderFooter() ?>
    <?= renderVLibras() ?>
</body>

</html>

<?php
function renderReportForm($type, $contentId, $categories, $old = [])
{
    $escapedType = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');
    $csrfToken = htmlspecialchars(CsrfService::token(), ENT_QUOTES, 'UTF-8');
    $categoryOptions = '';

    foreach ($categories as $value => $label) {
        $selected = ($old['category'] ?? '') === (string) $value ? ' selected' : '';
        $value = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
        $label = htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8');
        $categoryOptions .= "<option value='{$value}'{$selected}>{$label}</option>";
    }

    $description = htmlspecialchars($old['reason'] ?? '', ENT_QUOTES, 'UTF-8');
    $categoryId = "report-category-{$escapedType}";
    $reasonId = "report-reason-{$escapedType}";

    return "
        <form class='report-form' action='/report' method='POST'>
            <input type='hidden' name='csrf' value='{$csrfToken}'>
            <input type='hidden' name='type' value='{$escapedType}'>
            <input type='hidden' name='content_id' value='{$contentId}'>

            <label class='report-form-label' for='{$categoryId}'>Motivo da denúncia</label>
            <select class='report-select' id='{$categoryId}' name='category' required>
                <option value=''>Selecione uma categoria</option>
                {$categoryOptions}
            </select>

            <label class='report-form-label' for='{$reasonId}'>Descreva o que aconteceu</label>
            <textarea class='report-input report-textarea' id='{$reasonId}' name='reason'
                maxlength='2000' rows='5' required>{$description}</textarea>

            <button class='report-submit' type='submit'>Enviar denúncia</button>
        </form>
    ";
}

function reportMaterial($material, $author, $categories, $old = [])
{
    $materialId = (int) $material['id'];
    $title = htmlspecialchars($material['title'] ?? '', ENT_QUOTES, 'UTF-8');
    $imageUrl = htmlspecialchars($material['image'] ?? '', ENT_QUOTES, 'UTF-8');
    $description = nl2br(htmlspecialchars($material['description'] ?? '', ENT_QUOTES, 'UTF-8'));
    $materialUrl = htmlspecialchars($material['url'] ?? '', ENT_QUOTES, 'UTF-8');
    $authorImage = htmlspecialchars($author['image_url'] ?? '', ENT_QUOTES, 'UTF-8');
    $authorName = htmlspecialchars($author['username'] ?? '', ENT_QUOTES, 'UTF-8');
    $authorPath = rawurlencode($author['username'] ?? '');
    $image = $imageUrl !== ''
        ? "<img class='report-image' src='{$imageUrl}' alt='{$title}'>"
        : '';
    $externalLink = $materialUrl !== ''
        ? "<a class='report-action' href='{$materialUrl}' target='_blank' rel='noopener noreferrer' title='Abrir material'>Abrir material</a>"
        : '';
    $authorPhoto = $authorImage !== ''
        ? "<img class='report-author-image' src='{$authorImage}' alt=''>"
        : '';

    return "
        <article class='report-content' id='material-{$materialId}'>
            <h1 class='report-heading'>Denúncia de material</h1>
            <div class='report-body'>
                <h2 class='report-title'>{$title}</h2>
                <a class='report-card' href='/material/{$materialId}'>
                    {$image}
                    <p class='report-description'>{$description}</p>
                </a>
            </div>
            <div class='report-footer'>
                <div class='report-actions'>{$externalLink}</div>
                <div class='report-author'>
                    {$authorPhoto}
                    <a href='/user/{$authorPath}' class='report-author-name'>@{$authorName}</a>
                </div>
            </div>
            " . renderReportForm('material', $materialId, $categories, $old) . "
        </article>
    ";
}

function reportPost($post, $author, $categories, $old = [])
{
    $postId = (int) ($post['id'] ?? 0);
    $title = htmlspecialchars($post['title'] ?? '', ENT_QUOTES, 'UTF-8');
    $imageUrl = htmlspecialchars($post['image'] ?? '', ENT_QUOTES, 'UTF-8');
    $body = nl2br(htmlspecialchars($post['body'] ?? '', ENT_QUOTES, 'UTF-8'));
    $authorImage = htmlspecialchars($author['image_url'] ?? '', ENT_QUOTES, 'UTF-8');
    $authorName = htmlspecialchars($author['username'] ?? '', ENT_QUOTES, 'UTF-8');
    $authorPath = rawurlencode($author['username'] ?? '');
    $image = $imageUrl !== ''
        ? "<img class='report-image' src='{$imageUrl}' alt='{$title}'>"
        : '';
    $authorPhoto = $authorImage !== ''
        ? "<img class='report-author-image' src='{$authorImage}' alt=''>"
        : '';

    return "
        <article class='report-content' id='post-{$postId}'>
            <h1 class='report-heading'>Denúncia de post</h1>
            <a class='report-card' href='/post/{$postId}'>
                <div class='report-body'>
                    <h2 class='report-title'>{$title}</h2>
                    {$image}
                    <p class='report-description'>{$body}</p>
                </div>
            </a>
            <div class='report-footer'>
                <div class='report-author'>
                    {$authorPhoto}
                    <a href='/user/{$authorPath}' class='report-author-name'>@{$authorName}</a>
                </div>
            </div>
            " . renderReportForm('post', $postId, $categories, $old) . "
        </article>
    ";
}

function reportUser($user)
{
    $username = htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8');
    $usernamePath = rawurlencode($user['username'] ?? '');
    $imageUrl = htmlspecialchars($user['image_url'] ?? '', ENT_QUOTES, 'UTF-8');
    $bio = nl2br(htmlspecialchars($user['bio'] ?? 'Este usuário não possui biografia.', ENT_QUOTES, 'UTF-8'));
    $image = $imageUrl !== ''
        ? "<img class='report-image report-user-image' src='{$imageUrl}' alt=''>"
        : '';

    return "
        <article class='report-content'>
            <h1 class='report-heading'>Denúncia de usuário</h1>
            <a class='report-card' href='/user/{$usernamePath}'>
                <div class='report-body'>
                    {$image}
                    <h2 class='report-title'>@{$username}</h2>
                    <p class='report-description'>{$bio}</p>
                </div>
            </a>
            <p class='report-unavailable'>Denúncias de perfis ainda não estão disponíveis.</p>
        </article>
    ";
}
