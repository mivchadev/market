<?php

ini_set("memory_limit", "2048M");

// components
include_once "./includes/navbar/navbar.php";
include_once "./includes/footer/footer.php";
include_once "./includes/box/box.php";
include_once "./includes/offer/offer.php";
include_once "./includes/packs/packs.php";

// layouts
include_once "./layouts/home/start/home.php";
include_once "./layouts/home/about/about.php";
include_once "./layouts/home/warranty/warranty.php";
include_once "./layouts/home/tools/tools.php";
include_once "./layouts/home/figures/figures.php";
include_once "./layouts/home/contact/contact.php";

$title = "MiProyectoSEO - Agencia de Posicionamiento y Servicios SEO";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include_once "./includes/header.php"; ?>
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/index-home.css') ?>">
    <style>
        .contact-fab {
            right: 40px;
            bottom: 40px;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--color-purple);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
            position: fixed;
            z-index: 200;
            transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }
        .contact-fab:hover {
            transform: translateY(-2px);
            background: var(--color-purple-hover);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.42);
        }
    </style>
    <script src="<?= assetUrl('/assets/js/index-home.js') ?>" defer></script>
</head>
<body>

    <main id="root">
        <?= Navbar() .
          Home() .
          About() .
          Warranty() .
          Tools() .
          Figures() .
          Packs() .
          Contact() .
          Footer() ?>
        <a class="contact-fab" href="/contacto" aria-label="Contacto directo" title="Contáctanos">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none">
                <path d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2Z" fill="#FFFFFF"/>
            </svg>
        </a>
        <?php include "./includes/script-offer.php"; ?>
    </main>
</body>
</html>
