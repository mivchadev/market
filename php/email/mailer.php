<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../global-var-email.php';

function smtpReadResponse($socket): string {
    $response = '';
    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    return $response;
}

function smtpCommand($socket, string $command, int $expectedCode): bool {
    fwrite($socket, $command . "\r\n");
    $resp = smtpReadResponse($socket);
    return (int) substr($resp, 0, 3) === $expectedCode;
}

function sendMailpitEmail(
    string $to,
    string $subject,
    string $htmlBody,
    string $replyToEmail = '',
    string $replyToName = ''
): bool {
    Connection::loadEnv();

    $host = getenv('MAIL_HOST') ?: ($_ENV['MAIL_HOST'] ?? '127.0.0.1');
    $port = (int) (getenv('MAIL_PORT') ?: ($_ENV['MAIL_PORT'] ?? 1025));
    $fromEmail = getenv('MAIL_FROM_EMAIL') ?: ($_ENV['MAIL_FROM_EMAIL'] ?? 'info@miproyectoseo.com');
    $fromName = getenv('MAIL_FROM_NAME') ?: ($_ENV['MAIL_FROM_NAME'] ?? 'MiProyectoSEO');

    $socket = @stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, 5);
    if (!$socket) {
        return false;
    }

    stream_set_timeout($socket, 5);

    try {
        $greeting = smtpReadResponse($socket);
        if ((int) substr($greeting, 0, 3) !== 220) {
            return false;
        }

        if (!smtpCommand($socket, 'EHLO localhost', 250)) {
            return false;
        }
        if (!smtpCommand($socket, "MAIL FROM:<{$fromEmail}>", 250)) {
            return false;
        }
        if (!smtpCommand($socket, "RCPT TO:<{$to}>", 250)) {
            return false;
        }
        if (!smtpCommand($socket, 'DATA', 354)) {
            return false;
        }

        $safeFromName = str_replace(["\r", "\n"], '', $fromName);
        $safeSubject = '=?UTF-8?B?' . base64_encode(str_replace(["\r", "\n"], '', $subject)) . '?=';
        $headers = [
            'Date: ' . date('r'),
            'From: =?UTF-8?B?' . base64_encode($safeFromName) . "?= <{$fromEmail}>",
            "To: <{$to}>",
            "Subject: {$safeSubject}",
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];

        if ($replyToEmail !== '' && filter_var($replyToEmail, FILTER_VALIDATE_EMAIL)) {
            $safeReplyName = str_replace(["\r", "\n"], '', $replyToName);
            $replyHeader = $safeReplyName !== ''
                ? 'Reply-To: =?UTF-8?B?' . base64_encode($safeReplyName) . "?= <{$replyToEmail}>"
                : "Reply-To: <{$replyToEmail}>";
            $headers[] = $replyHeader;
        }

        $normalizedBody = str_replace(["\r\n", "\r"], "\n", $htmlBody);
        $normalizedBody = str_replace("\n", "\r\n", $normalizedBody);
        $normalizedBody = preg_replace('/^\./m', '..', $normalizedBody);

        $message = implode("\r\n", $headers) . "\r\n\r\n" . $normalizedBody . "\r\n.";

        if (!smtpCommand($socket, $message, 250)) {
            return false;
        }

        smtpCommand($socket, 'QUIT', 221);
        return true;
    } finally {
        fclose($socket);
    }
}

function validateContactPayload(array $data): array {
    $rawName = preg_replace('/\s+/u', ' ', trim((string) ($data['name'] ?? '')));
    $rawEmail = trim((string) ($data['email'] ?? ''));
    $rawPhone = trim((string) ($data['phone'] ?? ''));
    $rawDetails = trim((string) ($data['details'] ?? ''));

    $nameLen = mb_strlen($rawName, 'UTF-8');
    if ($rawName === '') {
        return ['valid' => false, 'field' => 'name', 'error' => '¡Completa el campo vacío!'];
    }
    if ($nameLen < 3 || $nameLen > 60 || !preg_match('/^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü]+(?:[\s\'-][a-zA-ZÑñÁáÉéÍíÓóÚúÜü]+)*$/u', $rawName)) {
        return ['valid' => false, 'field' => 'name', 'error' => 'Nombre inválido (3 a 60 letras). Ejemplo: Jorge Vera'];
    }

    if ($rawEmail === '') {
        return ['valid' => false, 'field' => 'email', 'error' => '¡Completa el campo vacío!'];
    }
    if (strlen($rawEmail) > 254 || !filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'field' => 'email', 'error' => 'Ingresa un correo electrónico válido.'];
    }

    if ($rawPhone === '') {
        return ['valid' => false, 'field' => 'phone', 'error' => '¡Completa el campo vacío!'];
    }
    $cleanPhone = preg_replace('/[^0-9+\-\s]/', '', $rawPhone);
    $phoneDigits = preg_replace('/\D/', '', $cleanPhone);
    if ($cleanPhone !== $rawPhone || !preg_match('/^\+?[0-9\s-]+$/', $rawPhone) || strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
        return ['valid' => false, 'field' => 'phone', 'error' => 'Teléfono inválido (7 a 15 dígitos). Ejemplo: +34 612 345 678'];
    }

    if ($rawDetails === '') {
        return ['valid' => false, 'field' => 'details', 'error' => '¡Completa el campo vacío!'];
    }
    $detailsLen = mb_strlen($rawDetails, 'UTF-8');
    if ($detailsLen < 10 || $detailsLen > 2000 || !preg_match('/[a-zA-Z0-9ÑñÁáÉéÍíÓóÚúÜü]/u', $rawDetails)) {
        return ['valid' => false, 'field' => 'details', 'error' => 'El mensaje debe tener entre 10 y 2000 caracteres.'];
    }

    return [
        'valid' => true,
        'field' => null,
        'error' => null,
        'clean' => [
            'name' => $rawName,
            'email' => $rawEmail,
            'phone' => $cleanPhone,
            'details' => $rawDetails,
        ],
    ];
}

function dispatchAppEmail(array $data): bool {
    global $product_paid, $message_client;

    Connection::loadEnv();
    $contactEmail = getenv('CONTACT_EMAIL') ?: ($_ENV['CONTACT_EMAIL'] ?? 'info@miproyectoseo.com');

    $type = trim((string) ($data['type'] ?? ''));
    $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

    if ($type === $message_client) {
        $validation = validateContactPayload($data);
        if (!$validation['valid']) {
            return false;
        }

        $clean = $validation['clean'];
        $name = $esc($clean['name']);
        $email = $esc($clean['email']);
        $phone = $esc($clean['phone']);
        $details = nl2br($esc($clean['details']));

        $html = "
            <h2>Nuevo mensaje de contacto</h2>
            <p><strong>Nombre:</strong> {$name}</p>
            <p><strong>Correo:</strong> {$email}</p>
            <p><strong>Teléfono:</strong> {$phone}</p>
            <p><strong>Mensaje:</strong><br>{$details}</p>
        ";

        return sendMailpitEmail(
            $contactEmail,
            "Nuevo mensaje de contacto - {$clean['name']}",
            $html,
            $clean['email'],
            $clean['name']
        );
    }

    $rawName = trim((string) ($data['name'] ?? ''));
    $rawEmail = trim((string) ($data['email'] ?? ''));
    $rawPhone = preg_replace('/[^0-9+\-\s]/', '', (string) ($data['phone'] ?? ''));
    $phoneDigits = preg_replace('/\D/', '', $rawPhone);

    if ($rawName === '' || !filter_var($rawEmail, FILTER_VALIDATE_EMAIL) || strlen($phoneDigits) < 5) {
        return false;
    }

    $name = $esc($rawName);
    $email = $esc($rawEmail);
    $phone = $esc($rawPhone);

    if ($type === $product_paid) {
        $productName = $esc((string) ($data['product_name'] ?? ''));
        $productPrice = $esc((string) ($data['product_price'] ?? ''));
        $productQuantity = $esc((string) ($data['product_quantity'] ?? ''));

        if ($productName === '' || $productPrice === '' || $productQuantity === '') {
            return false;
        }

        $company = $esc((string) ($data['company'] ?? '-'));
        $dni = $esc((string) ($data['dni'] ?? '-'));
        $country = $esc((string) ($data['country'] ?? '-'));
        $city = $esc((string) ($data['city'] ?? '-'));
        $postalcode = $esc((string) ($data['postalcode'] ?? '-'));
        $address = $esc((string) ($data['address'] ?? '-'));
        $details = $esc((string) ($data['details'] ?? '-'));
        $message = nl2br($esc((string) ($data['message'] ?? '-')));

        $html = "
            <h2>Nuevo servicio SEO contratado</h2>
            <p><strong>Empresa:</strong> {$company}</p>
            <p><strong>Nombre:</strong> {$name}</p>
            <p><strong>Correo:</strong> {$email}</p>
            <p><strong>Teléfono:</strong> {$phone}</p>
            <p><strong>DNI / NIF:</strong> {$dni}</p>
            <p><strong>País:</strong> {$country}</p>
            <p><strong>Región / Provincia:</strong> {$city}</p>
            <p><strong>Código Postal:</strong> {$postalcode}</p>
            <p><strong>Dirección:</strong> {$address}</p>
            <p><strong>URL del sitio:</strong> {$details}</p>
            <p><strong>Mensaje adicional:</strong> {$message}</p>
            <hr>
            <h3>Servicio contratado</h3>
            <p><strong>Servicio:</strong> {$productName}</p>
            <p><strong>Cantidad:</strong> {$productQuantity}</p>
            <p><strong>Total pagado:</strong> {$productPrice} EUR</p>
        ";

        $sentSupport = sendMailpitEmail(
            $contactEmail,
            "Nuevo servicio contratado - {$data['product_name']}",
            $html,
            $rawEmail,
            $rawName
        );

        $clientHtml = "
            <h2>¡Gracias por contratar con MiProyectoSEO, {$name}!</h2>
            <p>Hemos recibido tu solicitud correctamente. Aquí tienes el resumen de tu pedido:</p>
            <p><strong>Servicio:</strong> {$productName}</p>
            <p><strong>Cantidad:</strong> {$productQuantity}</p>
            <p><strong>Total pagado:</strong> {$productPrice} EUR</p>
            <p>Nos pondremos en contacto contigo pronto para comenzar la optimización.</p>
        ";

        $sentClient = sendMailpitEmail(
            $rawEmail,
            "Confirmación de servicio contratado - MiProyectoSEO",
            $clientHtml
        );

        return $sentSupport && $sentClient;
    }

    return false;
}
