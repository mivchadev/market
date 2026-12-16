<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!empty($_SESSION['id_client']) && !empty($_SESSION['client_name'])) {
        header('Location: /panel-cliente');
        exit;
    }

    include_once __DIR__ ."/../../includes/button/button.php";
    include_once __DIR__ ."/../../includes/svg/svg-chevron.php";
    include_once __DIR__ ."/../../includes/navbar/navbar.php";
    include_once __DIR__ ."/../../includes/footer/footer.php";

    $hasDemoGuestAccess = !empty($_SESSION['DEMO_GUEST_CLIENT']['client_id']) && !empty($_SESSION['DEMO_PRODUCT_IDS']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php $title = 'MiProyectoSEO ° Área de Clientes'; include_once __DIR__.'/../../includes/header.php' ?>
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/area-clientes/index.css') ?>">
    <script src="<?= assetUrl('/assets/js/area-clients/index.js') ?>" defer></script>
</head>
<body>
    <?=Navbar()?>
    <main id="root">
            <section class="sec__form" id="form" data-type="login">
                <span class="name">MiProyectoSEO</span>
                <h1 id="title">Inicio Sesión</h1>
                <div id="container-inputs"></div>
                <?= Button(null, '¿No tienes una cuenta? <span>Regístrate</span>', 'class="link" id="change"', 'button')?>
                <?= Button(null, 'Ingresar'.Chevron(), 'class="fitContent purple" id="submit"', 'button')?>
                <?php if ($hasDemoGuestAccess): ?>
                    <div class="demo-session-notice">
                        <span class="demo-session-notice__badge">
                            <span class="demo-session-notice__dot" aria-hidden="true"></span>
                            Compra demo registrada
                        </span>
                        <span class="demo-session-notice__desc">
                            Inicia sesión o regístrate para guardarla en tu cuenta, o accede ahora como cliente demo.
                        </span>
                        <?= Button(null, 'Ver compra demo en el panel'.Chevron(), 'class="fitContent btnLine" id="demo-access-btn"', 'button')?>
                    </div>
                <?php endif; ?>
            </section>    
    </main>
    <?=Footer()?>
</body>
</html>
