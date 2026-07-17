<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/phpmailer/src/Exception.php';
require_once __DIR__ . '/vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Envoie un email de notification. Retourne true si l'envoi a réussi.
 * Utilise SMTP (PHPMailer) si configuré dans config.php, sinon mail() natif.
 */
function send_notification(string $subject, string $body, ?string $replyTo = null): bool {
    if (SMTP_ENABLED && SMTP_USER !== '' && SMTP_PASS !== '') {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = 'tls';
            $mail->Port       = SMTP_PORT;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom(SMTP_USER, 'AimeNganomo Services');
            $mail->addAddress(NOTIFY_EMAIL);
            if ($replyTo) {
                $mail->addReplyTo($replyTo);
            }
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->send();
            return true;
        } catch (PHPMailerException $e) {
            error_log('Erreur envoi email SMTP: ' . $mail->ErrorInfo);
            return false;
        }
    }

    // Repli : mail() natif (moins fiable sur hébergement mutualisé gratuit)
    $headers = "From: no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'aime-nganomo.42web.io') . "\r\n";
    if ($replyTo) {
        $headers .= "Reply-To: " . $replyTo . "\r\n";
    }
    return @mail(NOTIFY_EMAIL, $subject, $body, $headers);
}
