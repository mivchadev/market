<?php 

include_once '../../includes/svg/svg-chevron.php';
include_once '../../includes/footer/footer.php';
include_once '../../includes/img/img.php';
include_once '../../includes/button/button.php';
include_once '../../php/controller/product/product.php';

$getProduct = isset($_GET["product"]) ? trim((string)$_GET["product"]) : '';
$verifyGet = preg_match("/^[a-z]+-\d{1,3}$/", $getProduct);

$product = [];
if ($verifyGet) {
    $productModel = new Product();
    $productModel->id = $getProduct;
    $decoded = json_decode($productModel->get(), true);
    if (is_array($decoded) && !isset($decoded['error']) && !empty($decoded['id'])) {
        $product = $decoded;
    }
}

if (empty($product)) {
    header('Location: /planes');
    exit;
}

$productSubName = $product["tool"] ?? "SEO Service";
$productName = $product["id"] ?? "";
$unitValue = (float)$product["value"];
$ivaValue = number_format($unitValue * 0.21, 2, '.', '');
$totalValue = number_format($unitValue * 1.21, 2, '.', '');

$title = "MiProyectoSEO ° Contratar Servicio $productSubName";

$navbar = false;

$packPrefix = explode("-", $productName)[0];
$packToolMap = [
    "loc" => "seo-local",
    "aud" => "auditoria-tecnica",
    "cnt" => "contenidos-keywords",
    "onp" => "optimizacion-onpage",
    "lnk" => "limpieza-enlaces"
];
$iconName = $packToolMap[$packPrefix] ?? "seo-local";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include_once '../../includes/header.php'; ?> 
    <link rel="stylesheet" href="<?= assetUrl('/assets/css/index-product-pay.css') ?>">
</head>
<body>
    <main id="root">
        <nav class="item-navbar">
            <button id="form-back">
                <svg  width="13" height="13" viewBox="0 0 17 17" fill="none">
                    <path d="M10.2224 15.035L4.97058 9.78315L16.6976 9.78315V7.33645L4.97058 7.33645L10.2224 2.08461L8.4926 0.354797L0.287598 8.5598L8.4926 16.7648L10.2224 15.035Z" fill="white"/>
                </svg>
                <span>Volver a servicios</span>
            </button>
        </nav>
        <section class="product-container" id="section" data-form-type="information">
            <article class="product-details">
                <header class="details-title">
                    <h1>Detalles</h1>
                </header>
                <div class="separate"></div>           
                <article class="details-content">
                    <?= Img(
                        "/assets/images/packs/$iconName.svg", 
                        'width="80" height="80"') ?> 
                    <div class="details-product">
                        <span class="details-product-title"><?= $productSubName ?></span>
                        <span class="cant-products">Cant. 1 - <?= $product["value"]?>  EUR c/u</span>
                    </div>
                </article>
                <article class="details-finish">
                    <div>
                        <span>IVA 21%</span>
                        <span id="valueIVA"><?= $ivaValue ?>  EUR</span>
                    </div>
                    <div>
                        <span>Subtotal</span>
                        <span class="subtotal-pay"><?= $product["value"] ?>  EUR</span>
                    </div>
                    <div class="separate"></div>
                    <div>
                        <span>Total</span>
                        <span class="total-pay"><?= $totalValue ?>  EUR</span>
                    </div>
                </article>
            </article>
            <div class="product-content">
                <article class="product-info">
                    <header class="product-top">
                        <span class="subname" data-itemname="<?= $productName?>"><?= $productSubName ?></span>

                        <h1 class="product-title"><?= $product["name"] ?></h1>
                        
                        <?= Img("/assets/images/packs/stars.webp", 'class="image-star"') ?>
                        <span class="price"><?=$product["value"]?> <span> EUR</span></span>
                        <p class="product-description">Potencia el posicionamiento orgánico y la autoridad de tu negocio con nuestro servicio integral de <?=$product["name"]?>. ¡Resultados medibles y optimización continua!</p>
                    </header>
                    <div class="quantity-products">
                        <button type="button" class="btn-subtract" title="restar">
                            <svg width="11" height="3" viewBox="0 0 11 3" fill="none">
                                <path d="M11 0V3H0V0H11Z" fill="#A0A0A0"/>
                            </svg>
                        </button>
                        <span class="quantity">1</span>
                        <button type="button" class="btn-sum" title="sumar">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none">
                                <path d="M14 6.01415V8.47642H0V6.01415H14ZM8.30461 0V15H5.70942V0H8.30461Z" fill="#A0A0A0"/>
                            </svg>
                        </button>
                    </div>
                    <?= Button(null, "Contratar Ahora".Chevron(), 'class="fitContent white" data-buy', "button") ?>
                </article>
                <article class="product-pay">
                    <form id="payment-form">
                        <header class="form-header">        
                            <div class="form-header-row">
                                <h1 id="info-title">Información de Contacto</h1>
                                <button type="button" id="fill-demo-data" class="btn-fill-demo">Rellenar datos demo</button>
                            </div>
                            <div class="separate"></div>
                        </header>
                        <div id="container-inputs">
                            <label for="name">Nombre Completo</label>
                            <input type="text" id="name" placeholder="Escriba su nombre completo" />
                            <label for="company">Nombre De La Empresa - <span>Opcional</span></label>
                            <input type="text" id="company" data-input-type="optional" placeholder="Escriba el nombre de su empresa" />
                            <label for="email">Correo Electrónico</label>
                            <input type="text" id="email" placeholder="ejemplo@ejemplo.com" />
                            <label for="phone">Número de Teléfono</label>
                            <input type="text" id="phone" placeholder="Ejemplo: 34612345678" />
                            <label for="dni">DNI / NIF - <span>Documento o ID fiscal</span></label>
                            <input type="text" id="dni" placeholder="Ejemplo: 12345678Z" />
                            <label for="country">País</label>
                            <?php include_once './country-options.php';?>

                            <label for="city">Región / Provincia</label>
                            <input type="text" id="city" placeholder="Escriba su región o provincia" />
                            <label for="address">Dirección De La Calle</label>
                            <input type="text" id="address" placeholder="Número de la casa y nombre de la calle" />
                            <label for="postalcode">Código Postal</label>
                            <input type="text" id="postalcode" placeholder="Escriba su código postal" />

                            <label for="details">URL - <span>Sitio web o enlace a optimizar</span></label>
                            <input type="url" id="details" placeholder="https://tudominio.com"/>
                            <label for="message"> Mensaje - <span>Información adicional (opcional)</span></label>
                            <input type="text" id="message" data-input-type="optional" placeholder="Escribe un mensaje"/>
                        </div>
                        <div id="payment-element"></div>
                        <div id="payment-message" class="hidden"></div>
                    </form>

                </article>
            </div>
        </section>
    </main>
    <script src="<?= assetUrl('/assets/js/index-product-pay.js') ?>" defer></script>
</body>
</html>
