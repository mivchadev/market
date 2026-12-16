<?php 

function Products() {
    
    include __DIR__.'/../../../php/controller/product/product.php';

    $packs = new Product();
    $packsJSON = $packs->getAll();

    $svgLeft = '
    <svg width="22" height="22" viewBox="0 0 17 17" fill="none">
        <path d="M10.2224 15.035L4.97058 9.78315H16.6976V7.33645H4.97058L10.2224 2.08461L8.4926 0.354797L0.287598 8.5598L8.4926 16.7648L10.2224 15.035Z" fill="white"/>
    </svg>';

    $svgRight = '
    <svg width="22" height="22" viewBox="0 0 17 17" fill="none">
        <path d="M6.76278 2.08461L12.0146 7.33645L0.287598 7.33645L0.287598 9.78315L12.0146 9.78315L6.76278 15.035L8.4926 16.7648L16.6976 8.5598L8.4926 0.354797L6.76278 2.08461Z" fill="white"/>
    </svg>
    ';

    function CreateProductItem(string $name, array $prices) {

        $container = "";
        $symbol = "€";
        
        foreach($prices as $key) {
            $itemCode = $key->name;
            $quantity = $key->quantity;
            $value = $key->value;
            $before = $key->before;

            $beforeText = !empty($before)
                ? (str_contains((string)$before, $symbol) ? $before : $before . $symbol)
                : '';
            $beforeHtml = $beforeText !== '' ? '<span class="price-before">' . $beforeText . '</span>' : '';

            $container .= '
                <article class="product-item-pack">
                    <div class="item-pack-container">
                        <div class="item-pack-image">
                            '.Img(
                                "/assets/images/packs/$name.svg", 
                                'width="96" height="96"'
                            ).'
                        </div>
                        <h1 class="item-pack-title">'.$quantity.' '. ($name == "limpieza-enlaces" ? ($quantity > 1 ? "Auditorías de Penalización" : "Auditoría de Penalización") : "Acciones de Optimización").'</h1>
                        '.PackFeature($name).'
                        <div class="item-pack-price">
                            '.$beforeHtml.'
                            <span class="price-current">'.$value.'<span>'.$symbol.' / Pago único</span></span>
                        </div>
                        <div class="item-pack-separate"></div>
                        '.Button(
                            "/contratar/servicio/$itemCode", 
                            "Contratar".Chevron(), 
                            'class="item-pack-btn fitContent white"'
                        ).'
                    </div>
                </article>
            ';
        }

        return $container;
    }

    $container = "";

    foreach($packsJSON as $key) {
        $decodedPrices = json_decode($key["prices"]);
        $pricesList = isset($decodedPrices->prices) ? (array)$decodedPrices->prices : [];
        $container .= '
            <div class="product__item" id="'.$key["namePack"].'">
                <header class="product-item__title">
                    <h1>'.$key["title"].'</h1>
                </header>
                <div class="product-item__content active-right">
                    <div class="product-item-container">
                        '.CreateProductItem($key["namePack"], $pricesList).'
                    </div>
                    <div class="slider-buttons">
                        '.Button(null,
                        $svgLeft,
                        'class="slider-btn btn-left" data-visibility="medium"',
                        "div"
                        ).'
                        '.Button(null,
                        $svgRight,
                        'class="slider-btn btn-right" data-visibility="high"',
                        "div"
                        ).'
                    </div>
                </div>
            </div>
        ';
    }

    return '
        <section class="products">
            <div class="products__container">
                '.$container.'
            </div>
        </section>
    ';
}
