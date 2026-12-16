<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../controller/user/user.php';

$rawBody = file_get_contents('php://input');
$input = json_decode($rawBody ?: '', true);

if (!is_array($input) || empty($input['type'])) {
    die('Solicitud inválida.');
}

$type = trim((string) $input['type']);

if ($type === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
    die('success');
}

if ($type === 'demo_access') {
    $guestClient = $_SESSION['DEMO_GUEST_CLIENT'] ?? null;
    $guestClientId = is_array($guestClient) ? trim((string) ($guestClient['client_id'] ?? '')) : '';

    if ($guestClientId === '') {
        die('No hay una compra demo activa en esta sesión.');
    }

    $user = new User();
    if (!$user->isGuestClient($guestClientId)) {
        die('Esta cuenta requiere iniciar sesión con contraseña.');
    }

    $profile = $user->getProfileById($guestClientId);
    $_SESSION['id_client'] = $guestClientId;
    $_SESSION['client_name'] = (string) ($profile['client_name'] ?? $guestClient['client_name'] ?? 'Cliente Demo');
    die('success');
}

$email = isset($input['email']) ? trim((string) $input['email']) : '';
$password = isset($input['pass']) ? (string) $input['pass'] : '';

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Correo ingresado inválido.');
}

if (strlen($password) < 8 || strlen($password) > 200) {
    die('La contraseña debe tener al menos 8 caracteres.');
}

$user = new User();

if ($type === 'login') {
    $user->email = $email;
    $user->password = $password;
    echo $user->login();
    exit;
}

if ($type === 'register') {
    $name = isset($input['name']) ? trim((string) $input['name']) : '';
    $phone = isset($input['phone']) ? trim((string) $input['phone']) : '';

    if ($name === '' || $phone === '') {
        die('¡Completa todos los campos!');
    }

    $validName = preg_match('/^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]{3,60}$/u', $name);
    $validPhone = preg_match('/^[0-9]{5,14}$/', $phone);

    if (!$validName || !$validPhone) {
        die('Nombre o teléfono inválido.');
    }

    $user->name = $name;
    $user->phone = $phone;
    $user->email = $email;
    $user->password = $password;
    echo $user->save();
    exit;
}

echo 'Acción no válida.';
