<?php
class ErrorService
{
    public function notify($error, $reference)
    {
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $details = [
            'Referência' => $reference,
            'Horário' => date(DATE_ATOM),
            'Rota' => ($_SERVER['REQUEST_METHOD'] ?? 'CLI') . ' ' . ($requestPath ?: '/'),
            'Erro' => get_class($error) . ': ' . $error->getMessage(),
            'Arquivo' => $error->getFile(),
            'Linha' => $error->getLine(),
        ];

        error_log(sprintf(
            '[%s] %s in %s:%s',
            $reference,
            $details['Erro'],
            $details['Arquivo'],
            $details['Linha']
        ));

        $contact = require __DIR__ . '/../config/contact.php';
        $recipient = $contact['email'] ?? '';
        if (!is_string($recipient) || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }

        $escape = static function ($value) {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $body = '<h2>Erro inesperado no sistema Noesis</h2>';
        foreach ($details as $label => $value) {
            $body .= '<p><strong>' . $escape($label) . ':</strong> ' . $escape($value) . '</p>';
        }

        $mailer = new Mailer();

        return $mailer->send(
            $recipient,
            'Alerta de erro Noesis [' . $reference . ']',
            $body
        );
    }
}