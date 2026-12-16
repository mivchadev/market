<?php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../lib/create_id.php';

class User extends Connection {
  public $id = '';
  public $name = '';
  public $email = '';
  public $phone = '';
  public $country = '';
  public $password = '';
  public $registered = 0;
  protected $conn;

  public function __construct() {
    parent::__construct();
    $this->conn = parent::conexion();
    $id = new createID();
    $this->id = $id->session();
  }

  public function login(): string {
    if (!$this->conn) {
      return 'Error de conexión con la base de datos.';
    }

    $email = strtolower(trim((string) $this->email));
    $stmt = $this->conn->prepare('SELECT client_id, client_name, client_password, client_registered FROM clients WHERE client_email = ? LIMIT 1');
    $stmt->execute([$email]);
    $fetch = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$fetch) {
      return '¡El correo ingresado no existe!';
    }

    if ((int) $fetch->client_registered !== 1 || empty($fetch->client_password)) {
      return 'Este correo aún no tiene una cuenta registrada. Regístrate para acceder.';
    }

    if (password_verify((string) $this->password, $fetch->client_password)) {
      $_SESSION['id_client'] = $fetch->client_id;
      $_SESSION['client_name'] = $fetch->client_name;
      $this->claimSessionDemoOrders((string) $fetch->client_id);
      return 'success';
    }

    return 'Contraseña incorrecta.';
  }

  public function save(): string {
    if (!$this->conn) {
      return 'Error de conexión con la base de datos.';
    }

    $email = strtolower(trim((string) $this->email));
    $stmt = $this->conn->prepare('SELECT client_id, client_name, client_registered FROM clients WHERE client_email = ? LIMIT 1');
    $stmt->execute([$email]);
    $existing = $stmt->fetch(PDO::FETCH_OBJ);

    $hashedPassword = password_hash((string) $this->password, PASSWORD_DEFAULT);
    $this->email = $email;
    $this->password = $hashedPassword;
    $this->registered = 1;

    if ($existing) {
      if ((int) $existing->client_registered === 1) {
        return 'Usuario ya registrado';
      }

      $this->id = $existing->client_id;
      if ($this->update() === 'success') {
        $_SESSION['id_client'] = $this->id;
        $_SESSION['client_name'] = $this->name;
        $this->claimSessionDemoOrders((string) $this->id);
        return 'success';
      }

      return 'No se pudo completar el registro.';
    }

    $stmtInsert = $this->conn->prepare(
      'INSERT INTO clients(client_id, client_name, client_email, client_phone, client_country, client_password, client_registered) VALUES(?,?,?,?,?,?,?)'
    );

    if ($stmtInsert->execute([
      $this->id,
      $this->name,
      $this->email,
      $this->phone,
      $this->country,
      $this->password,
      $this->registered,
    ])) {
      $_SESSION['id_client'] = $this->id;
      $_SESSION['client_name'] = $this->name;
      $this->claimSessionDemoOrders((string) $this->id);
      return 'success';
    }

    return 'No se pudo registrar el usuario.';
  }

  public function update(): string {
    if (!$this->conn) {
      return 'error';
    }

    $stmt = $this->conn->prepare(
      "UPDATE clients SET client_name = ?, client_email = ?, client_phone = ?, client_country = COALESCE(NULLIF(?, ''), client_country), client_password = ?, client_registered = ? WHERE client_id = ?"
    );

    $ok = $stmt->execute([
      $this->name,
      $this->email,
      $this->phone,
      $this->country,
      $this->password,
      $this->registered,
      $this->id,
    ]);

    return $ok ? 'success' : 'error';
  }

  public function getProfileById(string $clientId): ?array {
    if (!$this->conn || $clientId === '') {
      return null;
    }

    try {
      $stmt = $this->conn->prepare(
        'SELECT client_id, client_name, client_email, client_phone, client_country, client_registered, created_at FROM clients WHERE client_id = ? LIMIT 1'
      );
      $stmt->execute([$clientId]);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      return $row ?: null;
    } catch (PDOException $e) {
      return null;
    }
  }

  /**
   * Ensures a client record exists for checkout and returns the resolved client_id.
   */
  public function ensureClientExists(array $client): ?string {
    if (!$this->conn || empty($client['client_id']) || empty($client['client_email'])) {
      return null;
    }

    $clientId = trim((string) $client['client_id']);
    $email = strtolower(trim((string) $client['client_email']));

    try {
      $checkById = $this->conn->prepare('SELECT client_id FROM clients WHERE client_id = ? LIMIT 1');
      $checkById->execute([$clientId]);
      if ($row = $checkById->fetch(PDO::FETCH_ASSOC)) {
        return (string) $row['client_id'];
      }

      $checkByEmail = $this->conn->prepare('SELECT client_id FROM clients WHERE client_email = ? LIMIT 1');
      $checkByEmail->execute([$email]);
      if ($row = $checkByEmail->fetch(PDO::FETCH_ASSOC)) {
        return (string) $row['client_id'];
      }

      $insert = $this->conn->prepare(
        'INSERT INTO clients (client_id, client_name, client_email, client_phone, client_country, client_password, client_registered) VALUES (?, ?, ?, ?, ?, ?, 0)'
      );
      $insert->execute([
        $clientId,
        $client['client_name'] ?? '',
        $email,
        (string) ($client['client_phone'] ?? ''),
        (string) ($client['client_country'] ?? ''),
        '',
      ]);

      return $clientId;
    } catch (PDOException $e) {
      return null;
    }
  }

  /**
   * Checks whether a client_id corresponds to an unregistered guest/demo record.
   */
  public function isGuestClient(string $clientId): bool {
    if (!$this->conn || $clientId === '') {
      return false;
    }

    try {
      $stmt = $this->conn->prepare('SELECT client_registered FROM clients WHERE client_id = ? LIMIT 1');
      $stmt->execute([$clientId]);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      return $row && (int) $row['client_registered'] === 0;
    } catch (PDOException $e) {
      return false;
    }
  }

  /**
   * Reassigns demo orders created in the current session from guest records to the authenticated client.
   */
  public function claimSessionDemoOrders(string $targetClientId): void {
    $productIds = $_SESSION['DEMO_PRODUCT_IDS'] ?? [];
    if (!$this->conn || $targetClientId === '' || !is_array($productIds) || empty($productIds)) {
      return;
    }

    $cleanIds = array_values(array_unique(array_filter(array_map('strval', $productIds), static fn($v) => $v !== '')));
    if (empty($cleanIds)) {
      return;
    }

    try {
      $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
      $sql = "UPDATE products_paids p
              INNER JOIN clients c ON c.client_id = p.product_client_id
              SET p.product_client_id = ?
              WHERE p.product_id IN ($placeholders)
                AND c.client_registered = 0";
      $stmt = $this->conn->prepare($sql);
      $stmt->execute(array_merge([$targetClientId], $cleanIds));
      unset($_SESSION['DEMO_PRODUCT_IDS'], $_SESSION['DEMO_GUEST_CLIENT']);
    } catch (PDOException $e) {
      // Non-fatal: keep session intact if DB update fails
    }
  }
}
