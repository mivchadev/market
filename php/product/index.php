<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../controller/product/product.php';

$rawBody = file_get_contents('php://input');
$input = json_decode($rawBody ?: '', true);
$id = is_array($input) && isset($input['id']) ? trim((string) $input['id']) : '';

if ($id === '' || !preg_match('/^[a-z]+-\d{1,3}$/', $id)) {
    http_response_code(404);
    echo json_encode(['error' => 404]);
    exit;
}

$product = new Product();
$product->id = $id;
$resp = $product->get();
$decoded = json_decode($resp, true);

if (!is_array($decoded) || isset($decoded['error'])) {
    http_response_code(404);
    echo json_encode(['error' => 404]);
    exit;
}

echo $resp;