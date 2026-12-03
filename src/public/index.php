<?php
ob_start();

require_once __DIR__ . '/../core/ErrorHandler.php';
ErrorHandler::register();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../service/MailService.php';
require_once __DIR__ . '/../service/ErrorService.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//

require __DIR__ . '/../core/bootstrap.php';

$rateLimit = new RateLimitService();
$rateLimit->check();

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$router = require __DIR__ . '/../routes/pagesRoutes.php';

$router->run();