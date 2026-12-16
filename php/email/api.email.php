<?php

require_once __DIR__ . '/mailer.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido.']);
    exit;
}

$rawBody = file_get_contents('php://input');
$input = json_decode($rawBody ?: '', true);

if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Datos de solicitud inválidos.']);
    exit;
}

global $message_client, $product_paid;
$type = trim((string) ($input['type'] ?? ''));

if ($type !== $message_client && $type !== $product_paid) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Tipo de solicitud inválido.']);
    exit;
}

if ($type === $message_client) {
    $validation = validateContactPayload($input);
    if (!$validation['valid']) {
        http_response_code(400);
        echo json_encode([
            'ok' => false,
            'field' => $validation['field'],
            'error' => $validation['error'],
        ]);
        exit;
    }
}

if (!dispatchAppEmail($input)) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'No se pudo enviar el mensaje en este momento. Inténtalo más tarde.',
    ]);
    exit;
}

echo json_encode(['ok' => true]);
