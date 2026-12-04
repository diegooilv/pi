<?php
$username = $old['username'] ?? $user['username'] ?? '';
$bio = $old['bio'] ?? $user['bio'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar perfil</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <?= renderHeader($navItems) ?>
    <main class="signup profile-edit">
        <h1>Editar perfil</h1>
        <p><a href="/profile">Voltar ao perfil</a></p>

        <?php if (!empty($errors)): ?>
            <div class="signup__error" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="signup__form" action="/profile/edit" method="POST" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(CsrfService::token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="signup__field">
                <label for="username">Usuário (@)</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= htmlspecialchars((string) $username, ENT_QUOTES, 'UTF-8') ?>"
                    required
                    maxlength="50"
                    pattern="[A-Za-z0-9_]{1,50}"
                    autocomplete="username">
                <small>Use letras, números ou _, sem digitar o @.</small>
            </div>

            <div class="signup__field">
                <label for="bio">Bio</label>
                <textarea id="bio" name="bio" maxlength="300"><?= htmlspecialchars((string) $bio, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="signup__field">
                <label for="image">Foto de perfil</label>
                <div class="signup__image-wrapper">
                    <?php if (!empty($user['image_url'])): ?>
                        <img
                            class="user-profile__avatar"
                            src="<?= htmlspecialchars($user['image_url'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="Foto de perfil atual">
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

            <button class="profile-edit__submit-button" type="submit">Salvar alterações</button>
        </form>
    </main>
    <?= renderFooter() ?>
    <?= renderVLibras() ?>
</body>

</html>
