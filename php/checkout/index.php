<?php 

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../global-var-email.php';
require_once __DIR__ . '/../email/mailer.php';
require_once __DIR__ . '/../controller/product/product.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$client = $_SESSION['CLIENT'] ?? null;
$productSession = $_SESSION['CLIENT_PRODUCT'] ?? null;
$demoPayment = $_SESSION['DEMO_PAYMENT'] ?? null;

if (!is_array($client) || !is_array($productSession) || empty($productSession['product_id'])) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'No hay orden activa en sesión']);
    die();
}

if (is_array($demoPayment) && !in_array($demoPayment['status'] ?? '', ['succeeded', 'processing'], true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'El pago demo aún no ha sido confirmado']);
    die();
}

$product = (object) $productSession;
$propsEmail = [
    'type' => $product_paid,
    'product_name' => $product->name ?? '',
    'product_price' => $product->total ?? '',
    'product_quantity' => $product->quantity ?? '',
];

foreach ($client as $key => $value) {
    $cleanKey = preg_replace('/^client_/', '', $key);
    $propsEmail[$cleanKey] = $value;
}

$setproduct = new Product();
$saved = $setproduct->recordDemoOrder($client, $productSession);

if (empty($_SESSION['DEMO_PAYMENT']['email_sent']) && ($saved || $setproduct->verifyProductPaid())) {
    dispatchAppEmail($propsEmail);
    if (isset($_SESSION['DEMO_PAYMENT']) && is_array($_SESSION['DEMO_PAYMENT'])) {
        $_SESSION['DEMO_PAYMENT']['email_sent'] = true;
    }
}

echo json_encode([
    'ok' => true,
    'saved' => $saved,
    'status' => $demoPayment['status'] ?? 'succeeded',
    'order' => [
        'payment_id' => $demoPayment['id'] ?? $product->product_id,
        'method' => $demoPayment['method'] ?? 'card',
        'product_id' => $product->product_id,
        'name' => $product->name ?? '',
        'tool' => $product->tool ?? '',
        'quantity' => $product->quantity ?? 1,
        'total' => $product->total ?? '0.00',
        'client_name' => $client['client_name'] ?? '',
        'client_email' => $client['client_email'] ?? '',
    ],
]);
