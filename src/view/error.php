<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/modules/error.css">
    <title>Noesis - Erro</title>
</head>

<body>
    <main class="server-error">
        <section class="server-error__card" aria-labelledby="server-error-title">
            <div class="server-error__brand" aria-label="Noesis">
                <span class="server-error__brand-name">Noesis</span>
            </div>

            <div class="server-error__icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" focusable="false">
                    <path d="M24 5 44 40H4L24 5Z"></path>
                    <path d="M24 17v11"></path>
                    <circle cx="24" cy="34" r="1.5"></circle>
                </svg>
            </div>

            <p class="server-error__code">Erro 500 </p>
            <h1 id="server-error-title">Não foi possível concluir sua solicitação</h1>
            <p class="server-error__description">
                Ocorreu um problema ao processar seu pedido. Tente novamente em alguns instantes.
            </p>

            <?php if ($supportNotified): ?>
                <p class="server-error__notice server-error__notice--sent" role="status">
                    <span class="server-error__notice-icon" aria-hidden="true">✓</span>
                    <span>Nossa equipe de suporte recebeu um alerta sobre o erro.</span>
                </p>
            <?php else: ?>
                <p class="server-error__notice server-error__notice--failed" role="alert">
                    <span class="server-error__notice-icon" aria-hidden="true">!</span>
                    <span>Não foi possível avisar o suporte automaticamente. Entre em contato e informe o código abaixo.</span>
                </p>
            <?php endif; ?>

            <p class="server-error__reference">
                <span>Código de referência</span>
                <strong><?= htmlspecialchars($errorReference, ENT_QUOTES, 'UTF-8') ?></strong>
            </p>
            <p class="server-error__hint">Guarde esse código para facilitar o atendimento.</p>

            <div class="server-error__actions">
                <a class="server-error__button server-error__button--primary" href="/">Voltar ao início</a>
                <a class="server-error__button server-error__button--secondary" href="/contact">Falar com suporte</a>
            </div>
        </section>
       
    </main>
       <?= renderFooter() ?>
    <?= renderVLibras() ?>
</body>

</html>
