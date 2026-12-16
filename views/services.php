<?php 

ini_set('memory_limit', '2048M');
include_once '../includes/img/img.php';
include_once '../includes/button/button.php';
include_once '../includes/svg/svg-chevron.php';
include_once '../includes/navbar/navbar.php';
include_once '../includes/footer/footer.php';
include_once '../includes/box/box.php';
include_once '../includes/offer/offer.php';
include_once '../includes/pack-features/pack-features.php';

include_once '../layouts/services/start/home.php';
include_once '../layouts/services/products/products.php';
include_once '../layouts/services/custom/custom.php';
$title = "MiProyectoSEO ° Servicios SEO";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include_once '../includes/header.php' ?>  
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/index-services.css') ?>">
</head>
<body>

    <main id="root">
    <?php 
    
    echo 
    Navbar()
    .Home()
    .Products()
    .Custom()
    .Footer();
    
    ?> 
    </main>
    <?php include '../includes/script-offer.php' ?>
    <script src="<?= assetUrl('/assets/js/index-services.js') ?>"></script>
</body>
</html>
