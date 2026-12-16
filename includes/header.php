<meta charset="UTF-8">
<meta name="theme-color" content="#0F1117" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Impulsa la visibilidad y el crecimiento orgánico de tu negocio con nuestros servicios integrales de SEO: Auditoría SEO, SEO Local, Estrategia de Contenidos, Optimización On-Page y Análisis Técnico. Mejora tu posicionamiento en buscadores y atrae clientes cualificados hoy mismo.">
<title><?= $title ?></title>
<style>
    @font-face {
        font-family: "Poppins";
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: url(/assets/fonts/poppins/bold/Poppins.woff2) format('woff2');
    }
    @font-face {
        font-family: "Poppins";
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: url(/assets/fonts/poppins/medium/Poppins.woff2) format('woff2');
    }
    @font-face {
        font-family: "Roboto";
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: url(/assets/fonts/roboto/medium/Roboto.woff2) format('woff2');
    }
</style>
<?php
if (!function_exists('assetUrl')) {
    function assetUrl(string $path): string {
        $fullPath = __DIR__ . '/..' . $path;
        return file_exists($fullPath) ? $path . '?v=' . filemtime($fullPath) : $path;
    }
}
?>
<link rel="stylesheet" href="<?= assetUrl('/assets/css/global.css') ?>">
<link rel="stylesheet" href="<?= assetUrl('/assets/css/include.css') ?>">
<script src="<?= assetUrl('/assets/js/global.js') ?>"></script>
<?php 

 if(isset($navbar) ? $navbar : true): ?>
    <script src="<?= assetUrl('/assets/js/index-navbar.js') ?>" defer></script>
<?php endif; ?>
