<?php

function Home() {

    include_once __DIR__.'/svg-banner.php';
    $banner_container = "";

    foreach($banner_logos as $key => $value) {
        $banner_container .= '<div class="bnnr-item">'.$value.'</div>';
    }

    return '
        <section class="home">
            <div class="container">
                <div class="content" >
                    <header class="title">
                        <h1>Servicios Integrales de Posicionamiento SEO</h1>
                    </header>
                    <div class="description">
                        <span>Tu Éxito es Nuestra Prioridad, Maximizamos tu</span>
                        <span>Visibilidad en Motores de Búsqueda para Alcanzar tus Metas</span>
                    </div>
                    <div class="content-btns">
                    '.Button("#packs", "Ver Planes".Chevron(), 'class="purple large"').'
                    </div>
                </div>
            </div>
            <div class="ellipse-blue-home" aria-hidden="true">
                <canvas class="home-canvas" id="home-canvas"></canvas>
            </div>
        </section>
        <div class="banner">
            <div class="bnnr-slider-wrapper">
                <div class="bnnr-container" id="bnnrmove">
                    '.$banner_container.'
                </div>
            </div>
        </div>
    ';
}
