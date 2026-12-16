<?php

include_once __DIR__ . '/../includes/navbar/navbar.php';
include_once __DIR__ . '/../includes/footer/footer.php';
include_once __DIR__ . '/../includes/button/button.php';
include_once __DIR__ . '/../includes/svg/svg-chevron.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php $title = "MiProyectoSEO ° Contacto"; include_once __DIR__ . '/../includes/header.php'; ?>
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/index-contact.css') ?>">
</head>
<body>
    <?= Navbar() ?>
    <main id="root">
    
        <section class="contact">
            <header class="title">
                <h1>Contáctate con Nosotros</h1>
                <span>Cuéntanos sobre tu proyecto SEO y te responderemos a la brevedad.</span>
            </header>
            <article class="content">
                <label for="name">Nombre</label>
                <input type="text" id="name" name="name" autocomplete="name" maxlength="60" placeholder="Ej. Jorge Vera" required>
                <label for="email">Correo</label>
                <input type="email" id="email" name="email" autocomplete="email" inputmode="email" maxlength="254" placeholder="ejemplo@correo.com" required>
                <label for="phone">Teléfono</label>
                <input type="tel" id="phone" name="phone" autocomplete="tel" inputmode="tel" maxlength="20" placeholder="Ej. +34 612 345 678" required>
                <label for="details">Mensaje <span class="field-meta" id="details-counter">0 / 2000</span></label>
                <textarea id="details" name="details" minlength="10" maxlength="2000" rows="4" placeholder="Cuéntanos qué necesitas (mínimo 10 caracteres)..." required></textarea>
            </article>
            <?= Button(null, 'Enviar' . Chevron(), 'class="fitContent purple" id="sendMessage" type="button" disabled', 'button') ?>
        </section>
    
    </main>
    <?= Footer() ?>
    <script src="<?= assetUrl('/assets/js/email/email.js') ?>" defer></script>
</body>
</html>
