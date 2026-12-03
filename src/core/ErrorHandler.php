<?php
class ErrorHandler
{
    private static $handling = false;
    private static $reference = '';
    private static $supportNotified = false;

    public static function register()
    {
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);

        set_error_handler([self::class, 'handlePhpError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function handlePhpError($severity, $message, $file, $line)
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }

        throw new ErrorException($message, 0, $severity, $file, $line);
    }

    public static function handleException($error)
    {
        self::renderError($error);
    }

    public static function handleShutdown()
    {
        if (self::$handling) {
            return;
        }

        $error = error_get_last();
        $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR, E_RECOVERABLE_ERROR];
        if (!$error || !in_array($error['type'], $fatalTypes, true)) {
            return;
        }

        self::renderError(new ErrorException(
            $error['message'],
            0,
            $error['type'],
            $error['file'],
            $error['line']
        ));
    }

    private static function renderError($error)
    {
        if (self::$handling) {
            self::renderFallback();
            return;
        }

        self::$handling = true;
        self::$reference = strtoupper(substr(hash('sha256', uniqid('', true)), 0, 12));
        self::$supportNotified = false;

        try {
            if (class_exists('ErrorService') && class_exists('Mailer')) {
                self::$supportNotified = (new ErrorService())->notify($error, self::$reference);
            } else {
                error_log(sprintf(
                    '[%s] %s: %s in %s:%s',
                    self::$reference,
                    get_class($error),
                    $error->getMessage(),
                    $error->getFile(),
                    $error->getLine()
                ));
            }
        } catch (Throwable $notificationError) {
            error_log(sprintf(
                '[%s] Support notification failed: %s',
                self::$reference,
                get_class($notificationError)
            ));
        }

        if (!self::$supportNotified) {
            error_log('[' . self::$reference . '] Support notification was not sent.');
        }

        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=UTF-8');
        }

        try {
            if (ob_get_level() > 0) {
                ob_clean();
            }
            $errorReference = self::$reference;
            $supportNotified = self::$supportNotified;
            require __DIR__ . '/../view/error.php';
        } catch (Throwable $renderError) {
            error_log(sprintf(
                '[%s] Error screen rendering failed: %s',
                self::$reference,
                get_class($renderError)
            ));
            self::renderFallback();
        }

        exit;
    }

    private static function renderFallback()
    {
        if (ob_get_level() > 0) {
            @ob_clean();
        }

        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=UTF-8');
        }

        echo '<!doctype html><html lang="pt-br"><meta charset="utf-8"><title>Erro</title>'
            . '<h1>Ocorreu um erro inesperado.</h1>'
            . '<p>Referência: ' . htmlspecialchars(self::$reference, ENT_QUOTES, 'UTF-8') . '</p>'
            . '<p>Entre em contato com o suporte e informe esta referência.</p></html>';
    }
}
