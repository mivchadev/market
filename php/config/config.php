<?php

class Connection {
  protected string $DRIVER;
  protected string $HOST;
  protected string $USER;
  protected string $PASSWORD;
  protected string $DBNAME;
  protected string $CHARSET;

  public function __construct() {
    self::loadEnv();
    $this->DRIVER = $this->env('DB_DRIVER', 'mysql');
    $this->HOST = $this->env('DB_HOST', 'localhost');
    $this->USER = $this->env('DB_USER', 'root');
    $this->PASSWORD = $this->env('DB_PASSWORD', '');
    $this->DBNAME = $this->env('DB_NAME', 'market_db');
    $this->CHARSET = $this->env('DB_CHARSET', 'utf8mb4');
  }

  public static function loadEnv(): void {
    static $loaded = false;
    if ($loaded) {
      return;
    }
    $loaded = true;

    $envPath = __DIR__ . '/../.env';
    if (!is_file($envPath)) {
      return;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
      return;
    }

    foreach ($lines as $line) {
      $line = trim($line);
      if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
        continue;
      }
      [$key, $value] = explode('=', $line, 2);
      $key = trim($key);
      $value = trim($value);
      if ($key !== '' && getenv($key) === false && !isset($_ENV[$key])) {
        $_ENV[$key] = $value;
        putenv("$key=$value");
      }
    }
  }

  protected function env(string $key, string $default = ''): string {
    $val = getenv($key);
    if ($val !== false) {
      return $val;
    }
    return $_ENV[$key] ?? $default;
  }

  protected function conexion(): ?PDO {
    try {
      $dsn = "{$this->DRIVER}:host={$this->HOST};dbname={$this->DBNAME};charset={$this->CHARSET}";
      return new PDO($dsn, $this->USER, $this->PASSWORD, [
        PDO::ATTR_TIMEOUT => 2,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      ]);
    } catch (PDOException $error) {
      return null;
    }
  }
}
