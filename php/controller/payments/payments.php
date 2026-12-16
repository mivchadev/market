<?php

include_once __DIR__.'/../product/product.php';

class PayMents extends Product {
    private $client;
    private $product;

    public function __construct()
    {
        parent::__construct();
    }

    protected function getProductPrice(array $items): int {
        $item = $items[0] ?? null;
        if (!$item || empty($item->id)) {
            throw new Exception('Producto inválido');
        }
        $parent = new parent();
        $parent->id = $item->id;
        $getProduct = json_decode($parent->get());

        if (!$getProduct || isset($getProduct->error) || empty($getProduct->value)) {
            throw new Exception('Producto no encontrado');
        }

        $quantity = max(1, min(25, intval($item->quantity ?? 1)));
        $unitValue = floatval($getProduct->value);
        $subtotal = $unitValue * $quantity;
        $iva = $subtotal * 0.21;
        $finallyPrice = $subtotal + $iva;
        $amountCents = (int) round($finallyPrice * 100);

        $this->product = [
            'id' => $getProduct->id,
            'name' => $getProduct->name,
            'tool' => $getProduct->tool,
            'unit_value' => number_format($unitValue, 2, '.', ''),
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'iva' => number_format($iva, 2, '.', ''),
            'total' => number_format($finallyPrice, 2, '.', ''),
            'quantity' => $quantity,
        ];

        return $amountCents;
    }

    public function connect(): string {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $json = file_get_contents('php://input');
            $jsonObj = json_decode($json ?: '');

            if (!is_object($jsonObj)) {
                http_response_code(400);
                return json_encode(['error' => 'Solicitud inválida']);
            }

            if (isset($jsonObj->action) && $jsonObj->action === 'confirm_demo') {
                return $this->confirmDemo($jsonObj);
            }

            if (empty($jsonObj->items) || !is_array($jsonObj->items) || count($jsonObj->items) < 2) {
                http_response_code(400);
                return json_encode(['error' => 'Datos de compra incompletos']);
            }

            $items = $jsonObj->items;
            $price = $this->getProductPrice($items);

            $this->verifyUserData($items[1]);
            $this->client = $items[1];
            $this->createUser();

            $paymentId = 'demo_' . bin2hex(random_bytes(8));
            $demoToken = bin2hex(random_bytes(16));

            $_SESSION['DEMO_PAYMENT'] = [
                'id' => $paymentId,
                'token' => $demoToken,
                'status' => 'pending',
                'amount_cents' => $price,
                'currency' => 'eur',
                'method' => 'card',
                'created_at' => date('c'),
            ];

            return json_encode([
                'mode' => 'demo',
                'paymentId' => $paymentId,
                'demoToken' => $demoToken,
                'summary' => $this->product,
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            return json_encode(['error' => $e->getMessage()]);
        }
    }

    private function confirmDemo(object $payload): string {
        $demoSession = $_SESSION['DEMO_PAYMENT'] ?? null;
        $clientSession = $_SESSION['CLIENT'] ?? null;
        $productSession = $_SESSION['CLIENT_PRODUCT'] ?? null;

        if (!is_array($demoSession) || !is_array($clientSession) || !is_array($productSession)) {
            http_response_code(400);
            return json_encode(['error' => 'La sesión de pago demo ha expirado. Vuelve a intentarlo.']);
        }

        $token = (string) ($payload->demoToken ?? '');
        if ($token === '' || !hash_equals((string) ($demoSession['token'] ?? ''), $token)) {
            http_response_code(403);
            return json_encode(['error' => 'Token de pago demo inválido.']);
        }

        $method = (string) ($payload->method ?? 'card');
        if (!in_array($method, ['card', 'transfer'], true)) {
            $method = 'card';
        }

        $outcome = (string) ($payload->outcome ?? 'succeeded');
        if (!in_array($outcome, ['succeeded', 'processing', 'requires_payment_method'], true)) {
            $outcome = 'succeeded';
        }

        $_SESSION['DEMO_PAYMENT']['method'] = $method;
        $_SESSION['DEMO_PAYMENT']['status'] = $outcome;

        if ($outcome === 'requires_payment_method') {
            return json_encode([
                'mode' => 'demo',
                'status' => 'requires_payment_method',
                'paymentId' => $demoSession['id'],
                'error' => [
                    'type' => 'card_error',
                    'message' => 'Pago demo rechazado (simulación). Cambia el resultado simulado o inténtalo de nuevo.',
                ],
            ]);
        }

        $redirectUrl = '/checkout?demo_payment=' . urlencode((string) $demoSession['id']) . '&status=' . urlencode($outcome);

        $orderHandler = new parent();
        $orderHandler->recordDemoOrder($clientSession, $productSession);
        $_SESSION['DEMO_PAYMENT']['persisted'] = true;

        return json_encode([
            'mode' => 'demo',
            'status' => $outcome,
            'paymentId' => $demoSession['id'],
            'redirectUrl' => $redirectUrl,
        ]);
    }

    public function createUser() {
        try {
            $client = $this->client;
            $product = $this->product;

            $arry = [];
            foreach ($client as $key => $value) {
                $prefixedKey = 'client_' . $key;
                $arry[$prefixedKey] = is_string($value) ? trim($value) : $value;
            }

            if (isset($arry['client_email'])) {
                $arry['client_email'] = strtolower((string) $arry['client_email']);
            }

            require_once __DIR__.'/../../lib/create_id.php';
            $id = new createID();

            $client_id = null;
            $conn = parent::conexion();

            if (!empty($_SESSION['id_client']) && $conn) {
                $stmtSession = $conn->prepare('SELECT client_id FROM clients WHERE client_id = ? LIMIT 1');
                if ($stmtSession->execute([(string) $_SESSION['id_client']])) {
                    $sessionRow = $stmtSession->fetchObject();
                    if ($sessionRow && !empty($sessionRow->client_id)) {
                        $client_id = $sessionRow->client_id;
                    }
                }
            }

            if (!$client_id && $conn && !empty($arry['client_email'])) {
                $stmt = $conn->prepare('SELECT client_id FROM clients WHERE client_email = ? LIMIT 1');
                if ($stmt->execute([$arry['client_email']])) {
                    $result = $stmt->fetchObject();
                    if ($result && !empty($result->client_id)) {
                        $client_id = $result->client_id;
                    }
                }
            }

            $product['product_id'] = $id->session();
            $arry['client_id'] = is_string($client_id) && $client_id !== '' ? $client_id : $id->session();

            $_SESSION['CLIENT'] = $arry;
            $_SESSION['CLIENT_PRODUCT'] = $product;
        } catch (Exception $e) {
            http_response_code(500);
            return json_encode(['error' => $e->getMessage()]);
        }
    }

    private function isBlank($value): bool {
        return preg_replace('/\s*/', '', (string) $value) === '';
    }

    private function verifyUserData($client) {
        $preg_match = [
            'name' => '/^([a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]{3,60})+$/u',
            'email' => function($email) {
                return (bool) filter_var(trim((string) $email), FILTER_VALIDATE_EMAIL);
            },
            'company' => function($value) {
                if (!empty($value) && !$this->isBlank($value)) {
                    return (bool) preg_match('/^[a-zA-Z0-9ÑñÁáÉéÍíÓóÚúÜü._\s-]+$/u', (string) $value);
                }
                return true;
            },
            'phone' => '/^([0-9]{5,14})$/',
            'country' => '/^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü()\s,.-]+$/u',
            'details' => '/^(https?:\/\/)[^\s\/$.?#].[^\s]*$/i',
            'dni' => function ($dni) {
                $dni = strtoupper(trim((string) $dni));
                if ($this->isBlank($dni)) {
                    return false;
                }
                return (bool) preg_match('/^[A-Z0-9\-]{5,20}$/', $dni);
            },
            'city' => '/^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s.-]{2,60}$/u',
            'address' => '/^[a-zA-Z0-9ÑñÁáÉéÍíÓóÚúÜü\s.,#ºª\-\/]{3,120}$/u',
            'postalcode' => '/^[A-Za-z0-9\-\s]{3,20}$/',
            'message' => function () { return true; }
        ];

        $client = (array) $client;

        foreach ($preg_match as $key => $rule) {
            $val = trim((string) ($client[$key] ?? ''));
            $valid = is_callable($rule) ? $rule($val) : preg_match($rule, $val);
            if (!$valid) {
                die(json_encode(['error' => ['input' => $key, 'msg' => 'ERROR_INPUT']]));
            }
        }
    }
}
