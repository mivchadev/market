<?php

function Packs()
{
    include_once './includes/pack-features/pack-features.php';

    function CreateListItem(string $prices)
    {
        $container = "";
        $pricesData = json_decode($prices, true);

        if (is_array($pricesData)) {
            if (isset($pricesData['prices']) && is_array($pricesData['prices'])) {
                foreach ($pricesData['prices'] as $item) {
                    $label = isset($item['quantity']) ? 'Pack ' . $item['quantity'] : 'Plan';
                    $symbol = $item['symbol'] ?? '€';
                    $value = $item['value'] ?? '';
                    $before = $item['before'] ?? '';

                    $container .= '
                    <li class="listItem">
                        <div>
                            <span class="quantity"> ' . $label . ' </span>
                            <span class="value">
                                ' . (!empty($before) ? '<span class="discount"> ' . $before . ' </span>' : '') . '
                                ' . $value . '
                                <span class="symbol"> ' . $symbol . ' </span>
                            </span>
                        </div>
                        <div class="separator"></div>
                    </li>';
                }
                return $container;
            }

            foreach ($pricesData as $period => $key) {
                if (!is_array($key)) {
                    continue;
                }
                $label = ($period === 'mes') ? 'Mensual' : (($period === 'anual') ? 'Anual' : ucfirst($period));

                $symbol = $key["symbol"] ?? '€';
                $value = $key["value"] ?? '';
                $before = $key["beforeValue"] ?? '';

                $container .= '
                <li class="listItem">
                    <div>
                        <span class="quantity"> ' . $label . ' </span>
                        <span class="value">
                            ' . (!empty($before) ? '<span class="discount"> ' . $before . ' </span>' : '') . '

                            ' . $value . '

                            <span class="symbol"> ' . $symbol . ' </span>
                        </span>
                    </div>
                    <div class="separator"></div>
                </li>';
            }
        }
        return $container;
    }

    if (!function_exists('PackItem')) {
        function PackItem()
        {
            $packs = [
                [
                    "namePack" => "basico",
                    "title" => "Plan Básico",
                    "target" => "seo-local",
                    "prices" => json_encode([
                        "mes" => ["value" => "149", "beforeValue" => "190", "symbol" => "€"],
                        "anual" => ["value" => "1.490", "beforeValue" => "1.788", "symbol" => "€"],
                    ]),
                ],
                [
                    "namePack" => "pro",
                    "title" => "Plan Profesional",
                    "target" => "auditoria-tecnica",
                    "prices" => json_encode([
                        "mes" => ["value" => "299", "beforeValue" => "360", "symbol" => "€"],
                        "anual" => ["value" => "2.990", "beforeValue" => "3.588", "symbol" => "€"],
                    ]),
                ],
                [
                    "namePack" => "enterprise",
                    "title" => "Plan Enterprise",
                    "target" => "contenidos-keywords",
                    "prices" => json_encode([
                        "mes" => ["value" => "549", "beforeValue" => "650", "symbol" => "€"],
                        "anual" => ["value" => "5.490", "beforeValue" => "6.588", "symbol" => "€"],
                    ]),
                ],
            ];

            $count = 0;
            $container = "";

            foreach ($packs as $key) {
                $name = $key["namePack"];
                $title = $key["title"];
                $prices = $key["prices"];
                $target = $key["target"] ?? $name;

                $bestSelling = ($count === 1);

                $container .= '
                <article class="pack ' . ($bestSelling ? "bestSelling" : "") . '">
                    <div>
                        <header class="pack_header">
                            <h1 class="title"> ' . $title . ' </h1>
                            <div class="separator"></div>
                        </header>
                        <ul class="prices">
                            ' . CreateListItem($prices) . '
                        </ul>
                    </div>
                    <div>
                        ' . PackFeature($name) . '
                        <div class="separator"></div>
                        <div class="button">
                            ' . Button(
                                "/planes#" . $target,
                                "Comenzar" . Chevron(),
                                'class="fitContent ' . ($bestSelling ? "purple" : "white") . '"'
                            ) . '
                        </div>
                    </div>
                </article>';

                $count += 1;
            }

            return $container;
        }
    }

    return '
        <section class="packs_container" id="packs">
            <div class="container">
                <header class="header">
                    <h1>Conoce Nuestros Planes SEO</h1>
                    <p>Descubre todas las soluciones estratégicas que ofrecemos y encuentra el plan ideal para escalar en buscadores.</p>
                </header>
                <div class="content">
                    ' . PackItem() . '
                </div>
            </div>
        </section>
    ';
}
