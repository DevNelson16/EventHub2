<?php

declare(strict_types=1);

class Mailer
{

    public static function send(string $to, string $subject, string $htmlBody): bool
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: EventHub <' . ADMIN_EMAIL . '>',
            'Reply-To: ' . ADMIN_EMAIL,
            'X-Mailer: PHP/' . phpversion(),
        ];

        $ok = @mail($to, $subject, $htmlBody, implode("\r\n", $headers));

        if ($ok) {
            error_log("Mailer: email '{$subject}' enviado para {$to}.");
        } else {
            error_log("Mailer: FALHA ao enviar email '{$subject}' para {$to}. " .
                'Verifica a configuração de SMTP do XAMPP (php.ini / sendmail.ini).');
        }

        return $ok;
    }


    public static function wrapLayout(string $title, string $innerHtml): string
    {
        $safeTitle = htmlspecialchars($title, ENT_QUOTES);
        return <<<HTML
        <!DOCTYPE html>
        <html lang="pt">
        <head><meta charset="UTF-8"><title>{$safeTitle}</title></head>
        <body style="font-family: Arial, Helvetica, sans-serif; background:#f4f4f4; padding:24px; margin:0;">
            <div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.1);">
                <div style="background:#212529; color:#fff; padding:16px 24px;">
                    <strong style="font-size:18px;">EventHub</strong>
                </div>
                <div style="padding:24px; color:#212529; line-height:1.5;">
                    {$innerHtml}
                </div>
                <div style="padding:16px 24px; background:#f8f9fa; color:#6c757d; font-size:12px;">
                    EventHub — Sistema de Gestão de Eventos e Bilhetes
                </div>
            </div>
        </body>
        </html>
        HTML;
    }
}
