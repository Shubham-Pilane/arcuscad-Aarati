<?php
/**
 * Lightweight SMTP mailer for ArcusCAD contact form submissions.
 * Reads server-only credentials from includes/mail_config.php when present.
 */

$mailConfigFile = __DIR__ . '/mail_config.php';
if (file_exists($mailConfigFile)) {
    require_once $mailConfigFile;
}

/**
 * Reads a single-line or multi-line SMTP server response and verifies its status code.
 */
function smtpReadResponse($socket, array $expectedCodes) {
    $response = '';
    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;
        // Multi-line SMTP responses have '-' at index 3; final line has ' '
        if (strlen($line) < 4 || $line[3] === ' ') {
            break;
        }
    }
    $code = (int) substr($response, 0, 3);
    if (!in_array($code, $expectedCodes, true)) {
        throw new RuntimeException("Unexpected SMTP response ({$code}): " . trim($response));
    }
    return $response;
}

/**
 * Sends a command over an open SMTP socket and asserts the expected response code(s).
 */
function smtpCommand($socket, $command, array $expectedCodes) {
    fwrite($socket, $command . "\r\n");
    return smtpReadResponse($socket, $expectedCodes);
}

/**
 * Sends a plain-text email using authenticated SMTP if configured, otherwise PHP mail().
 */
function sendInquiryEmail($to, $subject, $body, $replyToEmail, $replyToName = '') {
    if (!defined('SMTP_HOST') || !defined('SMTP_USER') || !defined('SMTP_PASS') || SMTP_PASS === '') {
        $from = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'webmaster@arcuscad.com';
        $headers = "From: {$from}\r\n"
                 . "Reply-To: {$replyToEmail}\r\n"
                 . "Content-Type: text/plain; charset=UTF-8\r\n"
                 . "X-Mailer: PHP/" . phpversion();
        return @mail($to, $subject, $body, $headers);
    }

    $host = SMTP_HOST;
    $port = defined('SMTP_PORT') ? (int) SMTP_PORT : 465;
    $user = SMTP_USER;
    $pass = SMTP_PASS;
    $fromEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : $user;
    $fromName = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'ArcusCAD Website';
    $recipient = defined('MAIL_TO_EMAIL') && MAIL_TO_EMAIL !== '' ? MAIL_TO_EMAIL : $to;
    $encryption = defined('SMTP_ENCRYPTION') ? strtolower(SMTP_ENCRYPTION) : ($port === 465 ? 'ssl' : 'tls');

    $transport = ($encryption === 'ssl') ? "ssl://{$host}:{$port}" : "tcp://{$host}:{$port}";
    $socket = @stream_socket_client($transport, $errno, $errstr, 15, STREAM_CLIENT_CONNECT);
    if (!$socket) {
        error_log("SMTP connection failed ({$errno}): {$errstr}");
        return false;
    }

    stream_set_timeout($socket, 15);

    try {
        smtpReadResponse($socket, [220]);
        $ehloHost = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.-]/', '', $_SERVER['HTTP_HOST']) : 'arcuscad.com';
        smtpCommand($socket, "EHLO {$ehloHost}", [250]);

        if ($encryption === 'tls') {
            smtpCommand($socket, "STARTTLS", [220]);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new RuntimeException('Failed to enable TLS encryption on SMTP socket.');
            }
            smtpCommand($socket, "EHLO {$ehloHost}", [250]);
        }

        smtpCommand($socket, "AUTH LOGIN", [334]);
        smtpCommand($socket, base64_encode($user), [334]);
        smtpCommand($socket, base64_encode($pass), [235]);

        smtpCommand($socket, "MAIL FROM:<{$fromEmail}>", [250]);
        smtpCommand($socket, "RCPT TO:<{$recipient}>", [250, 251]);
        smtpCommand($socket, "DATA", [354]);

        $cleanSubject = str_replace(["\r", "\n"], '', $subject);
        $cleanReplyTo = filter_var($replyToEmail, FILTER_SANITIZE_EMAIL);
        $cleanReplyName = str_replace(["\r", "\n", '"'], '', $replyToName);
        $replyHeader = $cleanReplyName !== '' ? "\"{$cleanReplyName}\" <{$cleanReplyTo}>" : $cleanReplyTo;

        $headers = [
            "Date: " . date('r'),
            "From: \"{$fromName}\" <{$fromEmail}>",
            "To: <{$recipient}>",
            "Reply-To: {$replyHeader}",
            "Subject: =?UTF-8?B?" . base64_encode($cleanSubject) . "?=",
            "Message-ID: <" . bin2hex(random_bytes(12)) . "@arcuscad.com>",
            "MIME-Version: 1.0",
            "Content-Type: text/plain; charset=UTF-8",
            "Content-Transfer-Encoding: 8bit",
        ];

        // Normalize CRLF and dot-stuff lines starting with '.' per RFC 5321
        $normalizedBody = str_replace(["\r\n", "\r"], "\n", $body);
        $normalizedBody = preg_replace('/^\./m', '..', $normalizedBody);
        $normalizedBody = str_replace("\n", "\r\n", $normalizedBody);

        $message = implode("\r\n", $headers) . "\r\n\r\n" . $normalizedBody . "\r\n.";
        fwrite($socket, $message . "\r\n");
        smtpReadResponse($socket, [250]);

        smtpCommand($socket, "QUIT", [221]);
        fclose($socket);
        return true;
    } catch (Throwable $e) {
        error_log("SMTP send failed: " . $e->getMessage());
        if (is_resource($socket)) {
            fclose($socket);
        }
        return false;
    }
}
