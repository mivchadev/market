<?php

require_once __DIR__ . '/../../config/config.php';

class Product extends Connection {
    public $id;
    public $client_id;
    public $product_name;
    public $tool;
    public $quantity;
    public $amount_paid;
    protected $conn;

    public function __construct() {
        parent::__construct();
        $this->conn = parent::conexion();
    }

    public function get(): string {
        $id = is_string($this->id) ? trim($this->id) : '';
        if ($id === '' || !str_contains($id, '-')) {
            return json_encode(['error' => 404]);
        }

        $prefix = explode('-', $id, 2)[0];

        try {
            $prices = null;
            $tool = null;

            if ($this->conn) {
                $sql = $this->conn->prepare('SELECT title, namePack, prices FROM packs WHERE subname = ? LIMIT 1');
                $sql->execute([$prefix]);
                $fetch = $sql->fetch(PDO::FETCH_ASSOC);

                if ($fetch) {
                    $decoded = json_decode($fetch['prices'], true);
                    $prices = $decoded['prices'] ?? null;
                    $tool = $fetch['title'];
                }
            }

            if (!is_array($prices)) {
                $jsonPath = __DIR__ . '/../../../assets/json/packs.json';
                if (is_file($jsonPath)) {
                    $allPacks = json_decode(file_get_contents($jsonPath), true);
                    if (is_array($allPacks)) {
                        foreach ($allPacks as $pack) {
                            foreach ($pack['prices'] ?? [] as $priceItem) {
                                if (($priceItem['name'] ?? '') === $id) {
                                    $prices = $pack['prices'];
                                    $tool = $pack['title'] ?? ucfirst($pack['name']);
                                    break 2;
                                }
                            }
                        }
                    }
                }
            }

            if (!is_array($prices)) {
                return json_encode(['error' => 404]);
            }

            $selected = null;
            foreach ($prices as $item) {
                if (($item['name'] ?? '') === $id) {
                    $selected = $item;
                    break;
                }
            }

            if (!$selected) {
                return json_encode(['error' => 404]);
            }

            $quantity = (int) $selected['quantity'];
            $productName = $tool . ' (Pack ' . $quantity . ' Optimizaciones)';

            return json_encode([
                'id' => $id,
                'tool' => $tool,
                'name' => $productName,
                'quantity' => $quantity,
                'value' => number_format((float) $selected['value'], 2, '.', ''),
                'before' => $selected['before'] ?? null,
            ]);
        } catch (Exception $e) {
            return json_encode(['error' => 404]);
        }
    }

    public function getAll(): array {
        try {
            if ($this->conn) {
                $sql = $this->conn->prepare('SELECT title, namePack, prices FROM packs ORDER BY id ASC');
                $sql->execute();
                $fetch = $sql->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($fetch)) {
                    return $fetch;
                }
            }
        } catch (Exception $e) {
            // fallback al archivo json
        }

        $jsonPath = __DIR__ . '/../../../assets/json/packs.json';
        if (is_file($jsonPath)) {
            $data = json_decode(file_get_contents($jsonPath), true);
            $formatted = [];
            if (is_array($data)) {
                foreach ($data as $item) {
                    $formatted[] = [
                        'title' => $item['title'],
                        'namePack' => $item['name'],
                        'prices' => json_encode(['prices' => $item['prices']]),
                    ];
                }
            }
            return $formatted;
        }

        return [];
    }

    public function verifyProductPaid(): bool {
        if (!$this->conn || empty($this->id)) {
            return false;
        }
        $sql = $this->conn->prepare('SELECT 1 FROM products_paids WHERE product_id = ? LIMIT 1');
        $sql->execute([$this->id]);

        return (bool) $sql->fetchColumn();
    }

    public function getAllProductPaid(): array {
        if (!$this->conn || empty($this->client_id)) {
            return [];
        }
        try {
            $sql = $this->conn->prepare('SELECT * FROM products_paids WHERE product_client_id = ? ORDER BY created_at DESC');
            $sql->execute([$this->client_id]);

            return $sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function save(): string {
        if (!$this->conn) {
            return 'error';
        }
        try {
            if ($this->verifyProductPaid()) {
                return 'El producto pagado ya existe.';
            }

            $sql = $this->conn->prepare(
                'INSERT INTO products_paids(product_id, product_client_id, product_name, product_tool, product_selected_quantity, product_amount_paid) VALUES (?,?,?,?,?,?)'
            );
            if ($sql->execute([
                $this->id,
                $this->client_id,
                $this->product_name,
                $this->tool,
                $this->quantity,
                $this->amount_paid,
            ])) {
                return 'success';
            }

            return 'error';
        } catch (PDOException $e) {
            return 'error';
        }
    }

    /**
     * Persists a confirmed demo order idempotently and tracks guest demo orders in session.
     */
    public function recordDemoOrder(array &$client, array $product): bool {
        if (empty($product['product_id']) || empty($client['client_id'])) {
            return false;
        }

        require_once __DIR__ . '/../user/user.php';
        $user = new User();
        $resolvedClientId = $user->ensureClientExists($client);
        if ($resolvedClientId !== null) {
            $client['client_id'] = $resolvedClientId;
            if (isset($_SESSION['CLIENT']) && is_array($_SESSION['CLIENT'])) {
                $_SESSION['CLIENT']['client_id'] = $resolvedClientId;
            }
        }

        $this->id = $product['product_id'];
        $this->client_id = $client['client_id'];
        $this->product_name = $product['name'] ?? '';
        $this->tool = $product['tool'] ?? '';
        $this->amount_paid = $product['total'] ?? '0.00';
        $this->quantity = $product['quantity'] ?? 1;

        $newlySaved = false;
        if (!$this->verifyProductPaid()) {
            $newlySaved = ($this->save() === 'success');
        }

        if (empty($_SESSION['id_client']) && ($newlySaved || $this->verifyProductPaid())) {
            $demoIds = $_SESSION['DEMO_PRODUCT_IDS'] ?? [];
            if (!is_array($demoIds)) {
                $demoIds = [];
            }
            if (!in_array((string) $this->id, $demoIds, true)) {
                $demoIds[] = (string) $this->id;
            }
            $_SESSION['DEMO_PRODUCT_IDS'] = $demoIds;

            if ($user->isGuestClient((string) $this->client_id)) {
                $_SESSION['DEMO_GUEST_CLIENT'] = [
                    'client_id' => (string) $this->client_id,
                    'client_name' => (string) ($client['client_name'] ?? 'Cliente Demo'),
                    'client_email' => (string) ($client['client_email'] ?? ''),
                ];
            } else {
                unset($_SESSION['DEMO_GUEST_CLIENT']);
            }
        }

        return $newlySaved;
    }
}
